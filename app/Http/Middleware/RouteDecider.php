<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RouteDecider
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
        $role = $request->route('role') ?? '';

        if ($role == 'admin') 
            $role = 'administrator';
        
        if (auth()->user()->roles->where('name', $role)->count() <= 0) {
            $myRole = auth()->user()->roles->first()->name ?? 'default';
            $role = $role == 'administrator' ? 'admin' : $role;
            $route = $request->path();

            // dd($role, $myRole, $route);

            $route = str_replace($role, $myRole, $route);


            return redirect($route);
        }

        return $next($request);
    }
}
