<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [App\Http\Controllers\FeedController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Posts
    Route::post('/posts', [App\Http\Controllers\FeedController::class, 'store'])->name('posts.store');
    Route::post('/posts/{post}/like', [App\Http\Controllers\LikeController::class, 'toggle'])->middleware('throttle:api')->name('posts.like');
    Route::post('/posts/{post}/save', [App\Http\Controllers\PostActionController::class, 'toggleSave'])->middleware('throttle:api')->name('posts.save');
    Route::post('/posts/{post}/hide', [App\Http\Controllers\PostActionController::class, 'toggleHide'])->middleware('throttle:api')->name('posts.hide');
    Route::post('/posts/{post}/report', [App\Http\Controllers\PostActionController::class, 'report'])->middleware('throttle:api')->name('posts.report');
    Route::delete('/posts/{post}/delete', [App\Http\Controllers\PostActionController::class, 'destroy'])->middleware('throttle:api')->name('posts.delete');
    Route::get('/posts/{post}/save-status', [App\Http\Controllers\PostActionController::class, 'saveStatus'])->middleware('throttle:api')->name('posts.saveStatus');

    // Comments
    Route::get('/posts/{post}/comments', [App\Http\Controllers\CommentController::class, 'index'])->middleware('throttle:api')->name('comments.index');
    Route::post('/posts/{post}/comments', [App\Http\Controllers\CommentController::class, 'store'])->middleware('throttle:api')->name('comments.store');
    Route::delete('/comments/{comment}', [App\Http\Controllers\CommentController::class, 'destroy'])->middleware('throttle:api')->name('comments.destroy');

    // Profiles
    Route::get('/friends', function (\Illuminate\Http\Request $request) {
        return redirect()->route('profile.show', [
            'user' => $request->user(),
            'tab' => 'friends',
        ]);
    })->name('friends.index');
    Route::get('/u/{user}', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/u/{user}/photos', [App\Http\Controllers\ProfileController::class, 'photos'])->name('profile.photos');
    Route::get('/u/{user}/friends', [App\Http\Controllers\ProfileController::class, 'friends'])->name('profile.friends');
    Route::get('/u/{user}/friend-status', [App\Http\Controllers\ProfileController::class, 'friendStatus'])->name('profile.friendStatus');
    Route::post('/u/{user}/follow', [App\Http\Controllers\FollowController::class, 'toggle'])->name('follow.toggle');

    // Own profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('/profile/cover', [App\Http\Controllers\ProfileController::class, 'updateCover'])->name('profile.cover');

    // Notifications
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/dropdown', [App\Http\Controllers\NotificationController::class, 'dropdown'])->name('notifications.dropdown');
    Route::get('/notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'unreadCount'])->name('notifications.unread');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    // Events (public)
    Route::get('/events', [App\Http\Controllers\EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [App\Http\Controllers\EventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/rsvp', [App\Http\Controllers\EventController::class, 'rsvp'])->name('events.rsvp');


    // Messages
    Route::get('/messages', [App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/unread-count', [App\Http\Controllers\MessageController::class, 'unreadCount'])->name('messages.unread');
    Route::get('/messages/{conversation}', [App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}/send', [App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/start/{user}', [App\Http\Controllers\MessageController::class, 'start'])->name('messages.start');
    Route::get('/messages/{conversation}/new', [App\Http\Controllers\MessageController::class, 'newMessages'])->name('messages.new');

    // Search
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'index'])->name('search');
    Route::get('/search/people', [App\Http\Controllers\SearchController::class, 'people'])->name('search.people');
    Route::get('/search/posts', [App\Http\Controllers\SearchController::class, 'posts'])->name('search.posts');
    Route::get('/search/universities', [App\Http\Controllers\SearchController::class, 'universities'])->name('search.universities');
    Route::get('/api/search/autocomplete', [App\Http\Controllers\SearchController::class, 'autocomplete'])->name('search.autocomplete');

    // User search API (for messaging)
    Route::get('/api/users/search', function (\Illuminate\Http\Request $request) {
        $q = trim($request->query('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['users' => []]);
        }
        $users = \App\Models\User::query()
            ->active()
            ->where('id', '!=', $request->user()->id)
            ->where(function ($query) use ($q) {
                $query->where('full_name', 'LIKE', "%{$q}%")
                      ->orWhere('name', 'LIKE', "%{$q}%");
            })
            ->with('profile', 'university')
            ->take(10)
            ->get()
            ->map(function ($u) {
                return [
                    'id'         => $u->id,
                    'name'       => $u->full_name ?? $u->name,
                    'initial'    => strtoupper(substr($u->full_name ?? $u->name, 0, 1)),
                    'avatar_url' => $u->profile?->profile_photo
                        ? \Storage::disk('public')->url($u->profile->profile_photo)
                        : null,
                    'university' => $u->university?->short_name ?? $u->university?->name ?? null,
                ];
            });
        return response()->json(['users' => $users]);
    })->name('api.users.search');
});

/*
|--------------------------------------------------------------------------
| Admin routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users
    Route::get('/users', [App\Http\Controllers\AdminUserController::class, 'index'])->name('admin.users');
    Route::get('/users/{user}', [App\Http\Controllers\AdminUserController::class, 'show'])->name('admin.users.show');
    Route::post('/users/{user}/lock', [App\Http\Controllers\AdminUserController::class, 'lock'])->name('admin.users.lock');
    Route::post('/users/{user}/unlock', [App\Http\Controllers\AdminUserController::class, 'unlock'])->name('admin.users.unlock');
    Route::post('/users/{user}/verify', [App\Http\Controllers\AdminUserController::class, 'toggleVerify'])->name('admin.users.verify');
    Route::post('/users/{user}/active', [App\Http\Controllers\AdminUserController::class, 'toggleActive'])->name('admin.users.active');

    // Events
    Route::get('/events', [App\Http\Controllers\AdminEventController::class, 'index'])->name('admin.events');
    Route::get('/events/create', [App\Http\Controllers\AdminEventController::class, 'create'])->name('admin.events.create');
    Route::post('/events', [App\Http\Controllers\AdminEventController::class, 'store'])->name('admin.events.store');
    Route::get('/events/{event}/edit', [App\Http\Controllers\AdminEventController::class, 'edit'])->name('admin.events.edit');
    Route::patch('/events/{event}', [App\Http\Controllers\AdminEventController::class, 'update'])->name('admin.events.update');
    Route::delete('/events/{event}', [App\Http\Controllers\AdminEventController::class, 'destroy'])->name('admin.events.destroy');


    // Posts
    Route::get('/posts', [App\Http\Controllers\AdminPostController::class, 'index'])->name('admin.posts');
    Route::get('/posts/{post}', [App\Http\Controllers\AdminPostController::class, 'show'])->name('admin.posts.show');
    Route::post('/posts/{post}/hide', [App\Http\Controllers\AdminPostController::class, 'hide'])->name('admin.posts.hide');
    Route::post('/posts/{post}/unhide', [App\Http\Controllers\AdminPostController::class, 'unhide'])->name('admin.posts.unhide');
    Route::delete('/posts/{post}', [App\Http\Controllers\AdminPostController::class, 'destroy'])->name('admin.posts.destroy');

    // Reports
    Route::get('/reports', [App\Http\Controllers\AdminReportController::class, 'index'])->name('admin.reports');
    Route::get('/reports/{report}', [App\Http\Controllers\AdminReportController::class, 'show'])->name('admin.reports.show');
    Route::post('/reports/{report}/reviewed', [App\Http\Controllers\AdminReportController::class, 'markReviewed'])->name('admin.reports.reviewed');
    Route::post('/reports/{report}/dismiss', [App\Http\Controllers\AdminReportController::class, 'dismiss'])->name('admin.reports.dismiss');
    Route::post('/reports/{report}/action', [App\Http\Controllers\AdminReportController::class, 'action'])->name('admin.reports.action');


  

});

/*
|--------------------------------------------------------------------------
| Auth scaffolding
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';