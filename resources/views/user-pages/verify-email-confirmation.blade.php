@extends('layouts.app-wo-header')

@section('content')


    <div class="row w-100 mx-0">
        <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5">

                <div class="text-center">
                    <img style="width: 80px;" src="{{ asset('img/backend/logo-white.svg') }}" alt="logo"/>
                </div>
                @include('includes.partials.messages')

                @if($errors->any())
                @foreach($errors->all() as $err)
                <div class="alert alert-danger" role="alert">
                    <strong>Validation Error: </strong> {{ $err }}
                </div>
                @endforeach
                @endif
                {{ Form::open(['route' => 'verify-password', 'class' => 'form-horizontal']) }}



                <div class="form-group">
                    {{ Form::label('password', trans('validation.attributes.frontend.register-user.password'), ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::input('password', 'password', null, ['class' => 'form-control', 'placeholder' => trans('validation.attributes.frontend.register-user.password')]) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

                <div class="form-group">
                    {{ Form::label('confirm password', trans('validation.attributes.frontend.register-user.password'), ['class' => 'col-md-12 control-label']) }}
                    <div class="col-md-12">
                        {{ Form::input('password', 'c_password', null, ['class' => 'form-control', 'placeholder' => 'confirm password']) }}
                    </div><!--col-md-6-->
                </div><!--form-group-->

                <div class="form-group">
                    <div class="col-md-12 col-md-offset-4">
                        {{ Form::submit(trans('labels.frontend.auth.login_button'), ['class' => 'btn btn-primary', 'style' => 'margin-right:15px']) }}
  </div><!--col-md-6-->
                </div><!--form-group-->

                {{ Form::close() }}
            </div>
        </div>
    </div>


@endsection