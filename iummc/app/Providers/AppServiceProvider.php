<?php

namespace App\Providers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //Generic Ajax actions: likes, saves,hides, follows,notification
RateLimiter::for('auth', function (Request $request){
return Limit::perMinute(10)->by($request->ip());
    });

//Search (autocomplete and full search)
RateLimiter::for('search', function (Request $request){
return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());

});

//Post creation (Heavy, spam-prone)
RateLimiter::for('post', function (Request $request){
return Limit::perHour(20)->by($request->user()?->id
?: $request->ip());
});

//Messaging (allows conversation but blocks spam)
RateLimiter::for('message', function (Request $request){
return Limit::perHour(120)->by($request->user()?->id ?: $request->ip());
});

//Admin desctructive actions (lock user, hide post, action report)
RateLimiter::for('admin', function (Request $request){
return Limit::perHour(60)->by($request->user()?->id ?: $request->ip());
});

}
}















