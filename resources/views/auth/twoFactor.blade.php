@extends('layouts.app-wo-header')

@section('content')
        <section class="login-bg">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-5">
                        <div class="card cstm-card mt-cstm">

                            <div class="card-body">
                                <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>

                                <form action="{{ route('verify.store') }}" method="post" autocomplete="off">
                                    @csrf
                                    <div class="text-center">
                                        <h4 class="client-portal mt-2 font-weight-bold">Price Transparency</h4>
                                        <p class="text-muted">
                                            You have received an email which contains two factor login code.
                                            If you haven't received it, press <a href="{{ route('verify.resend') }}">here</a>.
                                        </p>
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
                                    <br>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fa fa-lock"></i>
                        </span>
                                        </div>
                                        <input name="two_factor_code" type="text"
                                               class="form-control{{ $errors->has('two_factor_code') ? ' is-invalid' : '' }}"
                                               required autofocus placeholder="Two Factor Code">
                                        @if($errors->has('two_factor_code'))
                                            <div class="invalid-feedback">
                                                {{ $errors->first('two_factor_code') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 text-center">

                                            <button type="submit" class="btn btn-primary mb-3 w-100 mt-4">
                                                {{ __('Verify') }}
                                            </button>
                                            <p class="text-center"><strong>OR</strong></p>
                                            <a href="{{ route('logout') }}"
                                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                {{ __('Logout') }}
                                            </a>
                                        </div>
                                    </div>
                                </form>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection