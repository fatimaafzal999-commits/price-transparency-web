<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Person;

use App\Mail\VerifyEmail;

use DB;
use Mews\Captcha\Facades\Captcha;
use Validator;
use Mail;


class InitController extends Controller
{
    public function createConfigApp()
    {
        if (User::whereRoleIs('administrator')->count() == 0) {
            return view('user-pages.config-app');
        }
        return abort(404);
    }

    public function registerAdminUserOnLocal(Request $request)
    {

        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|max:256',
                'last_name' => 'required|max:256',
                'email' => 'required|email|unique:users',
            ]);

            if ($validator->fails()) {
                $errorString = implode(" <br> ", $validator->messages()->all());
                return back()->withErrors([$errorString])->withInput();
            }

            $input = $request->all();
            $confirmation_code = md5(uniqid(random_int(0,99999)));

            $person = Person::create([
                'first_name' => $input['first_name'],
                'last_name' => $input['last_name'],
                'email' => $input['email'],
                'phone' => null
            ]);

            $user = User::create([
                'first_name' => $input['first_name'],
                'last_name' => $input['last_name'],
                'email' => $input['email'],
                'password' => null,
                'confirmation_code' => $confirmation_code,
                'confirmed' => true,
                'person_id' => $person->id,
                'created_by' => 0
            ]);

            $user->attachRole('administrator');

            DB::commit();
            $sendEmail = new VerifyEmail($user);
            Mail::to($user->email)->send($sendEmail);

            return view('user-pages.app-config-message');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }


    public function verifyEmail($code){
        $user = User::where('confirmation_code', $code)->first();
        if($user){
            return view('user-pages.welcome-page',compact('user'));
        }else{
            abort(401);
        }

    }

    public function verifyPassword(Request $request){
        abort(401);
    }

    public function resendActivationEmail(Request $request){
        try{
            $user = User::findorfail($request->get('id'));
            if(is_null($user)){
                abort(401);
            }

            if($user->confirmed == 1){
                return back()->with('flash_warning','This user account is already activated.');
            }

            $user->update(['confirmation_code' => md5(uniqid(random_int(0,99999), true))]);
            $sendEmail = new VerifyEmail($user);
            Mail::to($user->email)->send($sendEmail);
            return back()->with('flash_success','Resend activation email has been sent.');
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return back()->with('flash_error','Resend activation email failed.');
        }
    }

    public function resendInviteEmail(Request $request){
        try{
            $user = User::findorfail($request->get('id'));
            if(is_null($user)){
                abort(401);
            }

            $password = 'A'.substr($user->person->first_name, 0, 1).substr($user->person->last_name, 0, 1).random_int(100000,999999);
            $user->status =  1;
            $user->password =  bcrypt($password);
            $user->confirmation_code =  null;
            $user->confirmed =  1;
            $user->save();
            $sendEmail = new SendAccountCreatedEmail($user, $password);
            Mail::to($user->email)->send($sendEmail);
            return back()->with('flash_success','Resend invitation email has been sent.');
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return back()->with('flash_error','Resend activation email failed.');
        }
    }

    public function refreshCaptcha()
    {
        $captcha = base64_encode(captcha('math')->getContent());
        return response()->json([
            'captcha' => "data:image/png;base64, $captcha"
        ]);
    }


}
