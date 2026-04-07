@extends('admin.layout')


@php 
    $title = 'Admin Panel - Change Password';
    if (auth()->user()->hasRole('agent')) 
        $title = 'Agent Portal - Change Password';

@endphp 

@section('title', $title)

@section('content')
    <section class="login-bg">
<div class="container-fluid mt-4 pt-2">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card cstm-card mt-cstm">

                <div class="card-body">
                    <a style="float: right;" href="{{ URL::to('/') }}" class="btn btn-primary btn-sm">Back</a>
                    <h4>Change Password</h4>

                    <div id="alerts"></div>

                    <form action="{{ URL::to('update-password') }}" class="mt-4 pt-3" method="post">
                        <div class="form-row">
                            <div class="form-group cstm-form-group col-md-12">
                            @csrf
                                <input type="password" name="currentPassword" class="form-control cstm-control form-control-sm">
                                <label class="text-label">Current Password</label>

                            @if($errors->has('currentPassword'))
                                <div class="text-danger small">
                                    <strong>{{ $errors->first('currentPassword') }} </strong>
                                </div>
                                @endif
                            </div>
                        </div>
                        <hr>
                        <div class="form-row">
                            <div class="form-group cstm-form-group col-md-12">
                                <input type="password" id="newPassword" name="newPassword" class="form-control cstm-control form-control-sm">
                                <label class="text-label">New Password</label>

                            @if($errors->has('newPassword'))
                                <div class="text-danger small">
                                    <strong>{{ $errors->first('newPassword') }} </strong>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group cstm-form-group col-md-12">
                                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control cstm-control form-control-sm">

                                <label class="text-label">Confirm Password</label>
                            @if($errors->has('confirmPassword'))
                                <div class="text-danger small">
                                    <strong>{{ $errors->first('confirmPassword') }} </strong>
                                </div>
                                @endif
                                <span class="text-danger small" id="errorConfirmPassword">

                                </span>
                            </div>
                        </div>
                        <button type="submit" style="float: right;" class="btn btn-success btn-sm w-100 mt-4">Change Password</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
    </section>
@endsection
