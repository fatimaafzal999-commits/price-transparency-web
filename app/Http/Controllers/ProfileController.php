<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth;
use Hash;
use Session;
use Toastr;
use Carbon\Carbon;

use App\Rules\PhoneNumber;

use App\Repository\Profile;

class ProfileController extends Controller
{

    protected $profile;
    public function __construct(Profile $profile)
    {
        $this->profile = $profile;
    }
    //change [pass]
    public function changePassword(){
        return view('admin.changePassword');
    }

    public function changePasswordSubmit(Request $request){
        $currUser = Auth::user();

        $messages = [
            'confirmPassword.same' => 'New password and password for confirmation must match'
        ];

        $request->validate([
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string',
            'confirmPassword' => 'required|same:newPassword'
        ], $messages);

        $currentPassword = $currUser->password;

        if(Hash::check($request['currentPassword'], $currentPassword)){
            $currUser->password = Hash::make($request->newPassword);
        }
        else{
            Session::flash('error','Please, enter correct password');
            Toastr::error('Please, enter correct password');
            return redirect()->back();
        }

        $currUser->password_changed_at = Carbon::now();
        $currUser->save();

        if (auth()->user()->hasRole('administrator')) {
            Toastr::success('Password is successfully changed');
            auth()->logout();
            return redirect()->route('login');
        }

        Toastr::success('Password is successfully changed');
        Session::flash('success','Password is changed successfully');
        return redirect()->back();
    }

    public function index()
    {
        return view('pages.profile');
    }

    public function update(Request $request) 
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'phone_number' => ['nullable', new PhoneNumber],
        ]);

        if (auth()->check()) {
            $this->profile->update($request);
            Toastr::success('Profile has been updated successfully');
            return redirect()->back();
        }

        Toastr::error('something went wrong...');
        return redirect()->back();
 
    }

    public function profile(Request $request) 
    {
        $request->validate([
            'picture' => 'nullable|mimes:jpg,jpeg,png'
        ]);

        if (auth()->check()) {
            $this->profile->saveProfile($request);
            Toastr::success('Profile has been updated successfully');
            return redirect()->back();
        }

        Toastr::error('something went wrong...');
        return redirect()->back();
 
    }


}
