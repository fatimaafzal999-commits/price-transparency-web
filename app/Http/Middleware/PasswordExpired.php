<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use Carbon\Carbon;

class PasswordExpired
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(env('PASSWORD_EXPIRY_DAYS')){
            $user = $request->user();
            $password_changed_at = new Carbon($user->password_changed_at ?? $user->created_at);
            if (Carbon::now()->diffInDays($password_changed_at) >= env('PASSWORD_EXPIRY_DAYS')) {
                return redirect('password/change?expired=true');
            }
        }

        return $next($request);
    }
}
