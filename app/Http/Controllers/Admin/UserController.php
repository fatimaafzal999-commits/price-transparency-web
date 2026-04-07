<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Role;
use App\Models\Person;

use App\Mail\UserAccount;
use App\Mail\VerifyEmail;

use Str;
use Hash;
use Mail;
use Toastr;
use DB;

class UserController extends Controller
{

    public function index()
	{
		if (!auth()->user()->isAbleTo('users-read')){
			abort(404);
        }

        $users = User::all();
		$roles = Role::all();

		return view('admin.user.index')->with([
            'users' => $users,
			'roles' => $roles
        ]);
	}

	public function agents()
	{
		if (!auth()->user()->isAbleTo('users-read')){
			abort(404);
        }

        $users = User::whereRoleIs('agent')->get();

		return view('admin.agents.index')->with([
            'users' => $users
        ]);
	}


	public function create()
	{
		if (!auth()->user()->isAbleTo('users-create')){
			abort(404);
        }

		$roles = Role::all();

		return view('admin.user.create')->with([
			'roles' => $roles
		]);
	}

	public function edit(Request $request)
	{
        $id = $request->route('id');

		if (!auth()->user()->isAbleTo('users-update')){
			abort(404);
        }

		try {
			$userRec = User::findOrFail($id);
		} catch (\Throwable $th) {
			abort(404);
		}
		return view('admin.user.edit')->with([
			'userRec' => $userRec
		]);
	}

	public function submit(Request $request)
	{
		if (!auth()->user()->isAbleTo('users-create')) {
			abort(404);
        }

		$request->validate([
            'first_name' => 'required|string',
			'last_name' => 'nullable|string',
            'email' => 'required|unique:users,email',
        ]);

		$randomPass = \Str::random(20);
		$confirmation_code = md5(uniqid(random_int(0,99999)));


		DB::beginTransaction();
		try {

			$person = Person::create([
				'first_name' => $request->first_name,
				'last_name' => $request->last_name,
				'email' => $request->email,
				'phone' => null
			]);

			$user = User::create([
				'first_name' => $request->first_name,
				'last_name' => $request->last_name,
				'email' => $request->email,
				'password' => null,
				'confirmation_code' => $confirmation_code,
				'confirmed' => true,
				'person_id' => $person->id,
				'created_by' => 0
			]);


			$user->attachRole($request->role);
			DB::commit();

		} catch (\Throwable $th) {
			DB::rollback();
			throw $th;
		}

		$sendEmail = new VerifyEmail($user);
		Mail::to($user->email)->send($sendEmail);

		// Mail::to($user->email)->queue(new UserAccount($user, $randomPass));

		Toastr::success('An Inventation has been successfully sent to user', 'Success');
        return redirect()->back();
	}

	public function update(Request $request)
	{
		if (!auth()->user()->isAbleTo('users-update')){
			abort(404);
        }
		try {
			$user = User::find($request->id);
		} catch (\Throwable $th) {
			abort(404);
		}
		$user->first_name = $request->first_name;
		$user->last_name = $request->last_name;
		$user->save();

		Toastr::success('User record updated successfully', 'Success');
		return redirect()->back();
	}

	public function delete(Request $request)
	{
        $id = $request->route('id');

		if (!auth()->user()->isAbleTo('users-delete')){
			abort(404);
        }

		try {
			User::destroy($id);
		} catch (\Throwable $th) {
            Toastr::danger('Cannot delete user record. Please, try again later', 'Action Abort');
		    return redirect()->back();
		}
		Toastr::success('user record deleted successfully', 'Success');
		return redirect()->back();
    }

	public function changeStatus(Request $request)
	{
        $userId = $request->route('userId');
        $status = $request->route('status');

		if (!auth()->user()->isAbleTo('users-update')){
			abort(404);
        }

		try {
			$user = User::findOrFail($userId);
			$user->status = $status;
			$user->save();
		} catch (\Throwable $th) {
			return response()->json([
				'status' => 500,
				'message' => 'something went wrong...'
			]);
		}
		return response()->json([
			'status' => 200,
			'message' => 'Status has been changed successfully'
		], 200);

	}
}
