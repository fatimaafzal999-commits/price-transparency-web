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
                <div class="bg-white text-center"><a href="{{ URL::to('/') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>
                <div class="text-center">
                    <h4 class="client-portal text-info mt-2 font-weight-bold">Price Transparency</h4>
                </div>
                <br>
                <p class="alert alert-info" >
                    Application configured successfully and activation email has been sent.
                </p>
                @if(session()->has('error'))
                    <p class="alert alert-danger">
                        {{ session()->get('error') }}
                    </p>
                @endif
                

            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <a href="{{ route('login') }} " class="btn btn-primary">
                Login
            </a>
        </div>
    </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
