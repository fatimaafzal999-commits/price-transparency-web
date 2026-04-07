<?php

namespace App\Http\Controllers;

use Hash;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Models\PasswordHistory;

class ExpiredPasswordController extends Controller
{
    public function index()
    {
        return view('auth.expired-password');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string',
            'password_confirmation' => 'same:password'
        ]);

        $user = auth()->user();

        $plainPassword = $request->get('current_password');

        // dd(Hash::check($request->get('current_password'), $user->password));
        // Checking current password
        if (!Hash::check($plainPassword, $user->password)) {
            return redirect()->back()->withErrors(['status' => 'Current password is not correct']);
        }

        $passwordHistories = $user->passwordHistories()->take(env('PASSWORD_HISTORY_NUM'))->get();
        foreach($passwordHistories as $passwordHistory){
            if (Hash::check($request->get('password'), $passwordHistory->password)) {
                // The passwords matches
                return redirect()->back()->withErrors([
                    "message" => "Your new password can not be same as any of your recent passwords. Please choose a new password."
                ]);
            }
        }

        $request->user()->update([
            'password' => bcrypt($request->password),
            'password_changed_at' => Carbon::now()->toDateTimeString()
        ]);


        //For Maintain password history
        PasswordHistory::create([
            'user_id' => $user->id,
            'password' => Hash::make($request->password)
        ]);

        return redirect('/')->with([
            'status' => 'success',
            'message' => 'Password changed successfully'
        ]);
    }

}
