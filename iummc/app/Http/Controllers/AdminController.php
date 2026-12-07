<?php

    namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    //Dashboard home - stats overview

public function dashboard(Request $request): View
{
     //Total counts
$stats = [

        'users'        => User::count(),
        'active_users' => User::where('is_active', true)->count(),
        'posts'        => Post::count(),
        'published'    => Post::where('status', 'published')->count(),
        'hidden_posts' => Post::where('status', 'hidden')->count(),
        'comments'     => Comment::count(),
        'likes'        => Like::count(),
        'pending_reports' => Report::where('status','pending')->count(),
];

//Recent signups (last 30 days)
$stats['signups_30d'] = User::where('created_at', '>=', now()->subDays(30))->count();

//Activity counts (last 7 days)
$stats['posts_7d'] = Post::where('created_at','>=', now()->subDays(7))->count();
$stats['comments_7d'] = Comment::where('created_at','>=', now()->subDays(7))->count();

//Recents users (latest 8)
$recentUsers = User::query()
  ->with('university')
  ->orderByDesc('created_at')
  ->take(8)
  ->get();

//Recents posts (latest 8, published or hidden)
$recentPosts = Post::query()
 ->with(['user.profile','categories'])
 ->orderByDesc('created_at')
 ->take(8)
 ->get();

//Pending reports (latest 5)
$pendingReports = Report::query()
 ->where('status', 'pending')
 ->with(['reporter.profile','reportable'])
 ->orderByDesc('created_at')
 ->take(5)
 ->get();

// Activity chart data (last 7 days posts per day)
$chart = $this->getActivityChart(7);

return view('admin.dashboard',compact(
'stats',
'recentUsers',
'recentPosts',
'pendingReports',
'chart'
));
}

//Activity chart: posts created per day for the last N days

protected function getActivityChart(int $days): array
{
$labels = [];
$data = [];

for ($i = $days - 1; $i >= 0; $i--){
 $date = now()->subDays($i)->startOfDay();
 $labels[] = $date->format('M j');


$count = Post::whereDate('created_at', $date->toDateString())->count();
$data[] = $count;
}

return ['labels' => $labels, 'data' => $data];
}
}



