<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EventController extends Controller
{
//List all published events

public function index(Request $request): View
{
$user = $request->user();
$tab = $request->query('tab','upcoming');

$query = Event::query()
->published()
->with(['organizer.profile','organizer.university']);

if ($tab == 'past'){
$events = $query->past()->paginate(12);
}
else
{
$events = $query->upcoming()->paginate(12);
}

//Featured events always shown first if any
$featured = Event::query()
->published()
->featured()
->upcoming()
->with(['organizer.profile'])
->take(3)
->get();

$upcomingMissions = Event::query()
->published()
->upcoming()
->take(2)
->get();

$followingIds = $user->following()
->select('users.id');
$followerIds = $user->followers()
->select('users.id');

$studentsToConnect = User::query()
->active()
->where('role', 'student')
->whereNotNull('university_id')
->where('id', '!=', $user->id)
->whereNotIn('id', $followingIds)
->whereNotIn('id', $followerIds)
->with(['profile', 'university'])
->inRandomOrder()
->take(2)
->get();

return view('events.index', compact('events','featured','tab','upcomingMissions','studentsToConnect'));
}


//Show one event
public function show(Request $request, Event $event): View
{
if($event->status === 'draft' && $request->user()?->id !== $event->organizer_id){
abort(404);
}
$event->load(['organizer.profile','organizer.university']);

$user = $request->user();
$userRsvp = $event->userRsvp($user);

//Attendees: going + interested (limit 10)
$going = $event->rsvps()
        ->where('status','going')
        ->with('user.profile','user.university')
        ->take(10)
        ->get();

//counts
$counts = [
'going' => $event->rsvps()->where('status','going')->count(),
'interested' => $event->rsvps()->where('status','interested')->count(),
];

return view('events.show', compact(
'event',
'userRsvp',
'going',
'counts'
));
}

//Toggle RSVP status via AJAX

public function rsvp(Request $request, Event $event): JsonResponse
{
$request->validate([
'status' => ['required','in:going,interested,not_going'],
]);

$user = $request->user();
$newStatus = $request->input('status');

if($event->status !== 'polished'){
return response()->json(['error'=> 'This event is not open for RSVPs'], 422);
}
//Capcity check for 'going'
if($newStatus === 'going' && $event->isFull()){
$existing = EventRsvp::where('event_id',$event->id)
           ->where('user_id',$user->id)
           ->where('status','going')
           ->exists();

if (! $existing){
return response()->json(['error' => 'This event is full.'], 422);
}
}

$result = DB::transaction(function () use ($event, $user, $newStatus){
$rsvp = EventRsvp::where('event_id',$event->id)
->where('user_id',$user->id)
->first();

$wasGoing = $rsvp && $rsvp->status === 'going';

if($rsvp){
if($rsvp->status === $newStatus){
//Same status clicked again ->remove rsvp

$rsvp->delete();
$rsvp = null;
}else{
$rsvp->update(['status' => $newStatus]);
}
}
else{
$rsvp = EventRsvp::create([
'event_id' => $event->id,
'user_id' => $user->id,
'status' => $newStatus,
]);
}

//Recompute rsvp_count for this event
$goingCount = EventRsvp::where('event_id',$event->id)
->where('status','going')
->count();

$event->update(['rsvp_count' => $goingCount]);

return[
'status' => $rsvp?->status,
'is_going' => $rsvp?->status === 'going',
'is_interested' => $rsvp->status === 'interested',
'is_none' => $rsvp === null,
'going_count' => $goingCount,
'interested_count' => EventRsvp::where('event_id', $event_id)
->where('status','interested')
->count(),
];
});

return response()->json($result);
}
}
