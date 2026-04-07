@extends('layouts.app-wo-header')

@section('content')
    <section class="login-bg h-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card cstm-card mt-5">
                        <div class="card-body">
    <div class="row w-100 mx-0">
        <div class="col-lg-12 mx-auto">
            <div class="auth-form-light text-left py-5">

                <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>

                <div class="text-center">
                    <h4 class="client-portal mt-2 font-weight-bold">Price Transparency</h4>
                </div>
                <br>
                @if(session()->has('success'))
                    <p class="alert alert-info" style="display: block !important;">
                        {{ session()->get('success') }}
                    </p>
                @elseif(session()->has('error'))
                    <p class="alert alert-danger" style="display: block !important;">
                        {{ session()->get('error') }}
                    </p>
                @endif

                @if($errors->any())
                @foreach($errors->all() as $err)
                <div class="alert alert-danger" role="alert">
                    {{ $err }}
                </div>
                @endforeach
                @endif
                {{ Form::open(['route' => 'changePassword', 'class' => 'form-horizontal']) }}
                <input type="hidden" name="token" value="{{ request()->segment(count(request()->segments())) }}">


                    <div class="col-md-12">
                        <div class="form-group cstm-form-group mt-4">
                        {{ Form::input('text', 'email', $user->email, ['class' => 'form-control cstm-control', 'readonly','placeholder' => 'Email']) }}
                        {{ Form::label('email', 'Email', ['class' => ' text-label login-labels control-label']) }}

                    </div><!--col-md-6-->
                </div><!--form-group-->



                 
                    <div class="col-md-12">
                        <div class="form-group cstm-form-group">
                        {{ Form::input('password', 'password', null, ['class' => 'form-control cstm-control','required','title' => 'Minimum eight characters, at least one uppercase letter, one lowercase letter, one number and one special character' ,'pattern' => '^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$' ]) }}
                        {{ Form::label('password1', 'New Password', ['class' => 'text-label login-labels control-label']) }}

                    </div><!--col-md-6-->
                </div><!--form-group-->


                    <div class="col-md-12">
                        <div class="form-group cstm-form-group">
                        {{ Form::input('password', 'confirm_password', null, ['class' => 'form-control cstm-control','required']) }}

                        {{ Form::label('confirm_password', 'Confirm Password', ['class' => 'text-label login-labels control-label']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->




                    <div class="col-md-12">
                        <div class="form-group mt-5">
                        {{ Form::submit('Complete Registration', ['class' => 'login-btn btn btn-primary w-100 mt-4',]) }}

                    </div><!--col-md-6-->
                </div><!--form-group-->

                {{ Form::close() }}
            </div>
        </div>
    </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection