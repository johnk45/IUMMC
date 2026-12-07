<?php

namespace App\Http\Middleware;


use App\Models\AccountLock;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class checkAccountLock
{
    /**
     * Block locked users from accessing the app
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

if(! $user){
return $next($request);

    }

//Super admins can never be locked (defense in depth)
if($user->role === 'super_admin'){
      return $next($request);
}

//Check for an active lock
$activeLock = AccountLock::query()
    ->where('user_id', $user->id)
    ->where('is_active', true)
    ->where('expires_at', '>', now())
    ->first();

if($activeLock){
//Log the user out of the sport
Auth::logout();

$request->session()->invalidate();
$request->session()->regenerateToken();

$message = sprintf(
'Your account has been locked until %s: Reason: %s',
$activeLock->expires_at->format('M j, Y g:i A'),
$activeLock->reason
);

return redirect()
 ->route('login')
 ->withErrors(['email' => $message]);
}

return $next($request);
}

}
