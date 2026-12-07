<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
//Only allow users with admin or moderator roles

public function handle(Request $request, Closure $next): Response
{
$user = $request->user();

if(! $user){
return redirect()->route('login');
}
if(! in_array($user->role, ['super_admin', 'content_manager'], true))
{
abort(403, 'You do not have access to the admin area.');
}
return $next($request);
}

}