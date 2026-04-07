@extends('layouts.app-wo-header')


@section('content')
    <section class="login-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card cstm-card mt-5">
                        <div class="card-body">
    <div class="row w-100 mx-0">
        <div class="col-lg-12 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 ">

                <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>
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
                {{ Form::open(['route' => 'registerAdminUser', 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post', 'id' => 'create-corporateclient']) }}
                <input type="hidden" name="token" value="{{ request()->segment(count(request()->segments())) }}">

                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="text-center">Admin User Setup</h3>
                    </div>
                    <div class="form-group cstm-form-group col-sm-12">
                        {{ Form::text('first_name', null, ['class' => 'form-control cstm-control box-size', 'placeholder' => 'First Name', 'required' => 'required']) }}
                        {{ Form::label('name', 'First Name*', ['class' => 'control-label text-label required']) }}

                    </div><!--form control-->

                    <div class="form-group cstm-form-group col-sm-12">
                        {{ Form::text('last_name', null, ['class' => 'form-control cstm-control box-size', 'placeholder' => 'Last Name', 'required' => 'required']) }}
                        {{ Form::label('name', 'Last Name*', ['class' => 'control-label text-label required']) }}

                    </div><!--form control-->


                    <div class="form-group cstm-form-group col-sm-12">
                        {{ Form::text('email', null, ['class' => 'form-control cstm-control box-size', 'placeholder' => 'Email', 'required' => 'required']) }}
                        {{ Form::label('name', 'Email*', ['class' => 'control-label text-label required']) }}

                    </div><!--form control-->

                </div>


                {{ Form::submit('Complete Registration', ['class' => 'login-btn btn btn-primary w-100 mt-4',]) }}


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