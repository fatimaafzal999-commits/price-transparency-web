<?php

namespace App\Http\Controllers;

use App\Notifications\TwoFactorCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TwoFactorController extends Controller
{
    //
    public function index()
    {
        return view('auth.twoFactor');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'two_factor_code' => 'integer|required',
            ]);

            $user = auth()->user();


            if ($request->input('two_factor_code') == $user->two_factor_code) {
                if ($user->two_factor_expires_at->lt(now())) {
                    $user->resetTwoFactorCode();
                    auth()->logout();

                    return redirect()->route('login')
                        ->with(['error' => 'The two factor code has expired. Please login again.']);
                }

                $user->resetTwoFactorCode();
                session()->put('twoFactor', true);

                //logical
                // return redirect()->route('admin.dashboard');
                if($user->hasRole('administrator')) {
                    session(['type' => 'admin']);
                    return redirect()->route('admin.dashboard', 'admin');
                }
                else if ($user->hasRole('agent')) {
                    session(['type' => 'agent']);
                    return redirect()->route('admin.dashboard', 'agent');
                }
                else if($user->hasRole('patient')) {
                    return redirect('/');
                }
            }

            return redirect()->back()
                ->with(['error' =>
                    'The two factor code you have entered does not match.']);
        }catch (\Exception $exception){
            auth()->logout();
            return redirect()->route('login')
                ->with(['error' => 'Something went wrong.']);
        }
    }

    public function resend()
    {
        try {
            $user = auth()->user();
            $user->generateTwoFactorCode();
            $user->notify(new TwoFactorCode());
            return redirect()->back()->with(['success' => 'The two factor code has been sent again.']);
        }catch (\Exception $exception){
            access()->logout();
            return redirect()->back()->with(['error' => 'Something went wrong.']);
        }
    }
}
