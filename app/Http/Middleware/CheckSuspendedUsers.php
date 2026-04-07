<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use Toastr;

class CheckSuspendedUsers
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
        if (auth()->check() && auth()->user()->status == 0) {
            auth()->logout();

            Toastr::error('Your Account has been suspended');
            return redirect()->route('login')->with([
                'status' => 'error',
                'message' => 'Your account has been suspended!'
            ]);
        }

        return $next($request);
    }
}
