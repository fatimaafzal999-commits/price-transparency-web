<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use Cookie;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Auth;

class SessionTimeout
{
    /**
     * @var Store
     */
    protected $session;

    /**
     * @var mixed
     */
    protected $timeout;

    /**
     * @param Store $session
     */
    public function __construct(Store $session)
    {
        $this->session = $session;
        $this->timeout = config('session.timeout');
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        //Cookie Name for when 'remember me' is checked
        $remember_cookie = Auth::guard()->getRecallerName();

        //Add url based on role
        if (!Cookie::has($remember_cookie) && config('session.timeout_status')) {
            $isLoggedIn = $request->path() != '/logout';

            if (!session('lastActivityTime')) {
                $this->session->put('lastActivityTime', time());
            }
            elseif (time() - $this->session->get('lastActivityTime') > $this->timeout) {
                $this->session->forget('lastActivityTime');
                $cookie = cookie('intend', $isLoggedIn ? url()->current() : session()->get('route'));
                $email = $request->user()->email;
                access()->logout();
                //Invalidating Current Session From Database Too
                $request->session()->invalidate();

                return redirect()->route(session()->get('route'))->withFlashWarning(trans('strings.backend.general.timeout').$this->timeout / 60 .trans('strings.backend.general.minutes'))->withInput(compact('email'))->withCookie($cookie);
            }

            $isLoggedIn ? $this->session->put('lastActivityTime', time()) : $this->session->forget('lastActivityTime');
        }


        return $next($request);
    }
}
