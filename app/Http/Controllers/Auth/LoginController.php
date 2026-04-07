<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Foundation\Auth\RedirectsUsers;

use App\Notifications\TwoFactorCode;
use Illuminate\Validation\ValidationException;

use Illuminate\Http\Request;

use App\Models\User;

use Carbon\Carbon;

use Validator;

use Toastr;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers, RedirectsUsers;

    protected $maxAttempts = 5;
    protected $decayMinutes = 2;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';
    protected $twoFactorAuth = 'false';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->twoFactorAuth = env('TWO_FACTOR_AUTH', 'false');
    }

    public function authenticated($request, $user)
    {
        if ($this->twoFactorAuth == 'true') {
            $user->generateTwoFactorCode();
            $user->notify(new TwoFactorCode());
            $this->redirectTo = 'verify';
            return redirect()->route('verify.index');
        }

        return redirect()->route('homepage');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required',
            'password' => 'min:12|required_with:confirm_password|same:confirm_password|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/'
        ], [
            'password.regex' => 'Password must be minimum 12 characters, at least one uppercase letter, one lowercase letter, one number and one special character',
            'password.min' => 'Password must be minimum 12 characters, at least one uppercase letter, one lowercase letter, one number and one special character',
            'password.required_with' => 'Password field is required',
            'password.same' => 'Password must be same as confirm password!'

        ]);

        try {


            $user = User::where('confirmation_code', $request->get('token'))->first();

            if (is_null($user)) {
                return abort(401);
            }

            $user->email_verified_at = Carbon::now();
            $user->save();

            $user->fill([
                'password' => bcrypt($request->password),
                'confirmation_code' => null,
                'confirmed' => 1,
                'status' => 1
            ])->update();


            Toastr::success('Your registration is complete successfully. Please, login to continue.', 'Registration Done');
            return redirect('login');
        }catch (\Exception $exception){
            abort(500);
        }
    }

    public function redirectPath()
    {
        return '/';
    }

    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'captcha' => 'required|captcha:'. request('captcha').',math'
        ], [
            'captcha.captcha' => 'Invalid Captcha!'
        ]);
    
    }

}
