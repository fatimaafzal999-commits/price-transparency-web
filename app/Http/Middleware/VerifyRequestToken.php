<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use App\Helpers\User;
use Illuminate\Support\Facades\Redis;

class VerifyRequestToken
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
        if (!Redis::exists('apiToken')) {
            User::generateApiToken();
        } 
        return $next($request);
    }
}
