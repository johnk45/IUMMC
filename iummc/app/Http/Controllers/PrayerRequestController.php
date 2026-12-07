<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\PrayerRequestReceived;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrayerRequestController extends Controller
{
    public function store(Request $request, User $user): JsonResponse
    {
        $sender = $request->user();

        if ($sender->is($user)) {
            return response()->json(['error' => 'You cannot send a prayer request to yourself.'], 422);
        }

        if (! $user->is_active) {
            return response()->json(['error' => 'This member cannot receive prayer requests.'], 404);
        }

        $validated = $request->validate([
            'request' => ['required', 'string', 'max:2000'],
        ]);

        $user->notify(new PrayerRequestReceived($sender, trim($validated['request'])));

        return response()->json(['success' => true], 201);
    }
}
