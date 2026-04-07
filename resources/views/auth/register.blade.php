@extends('layouts.app')

@section('content')
    <section class="login-bg">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card cstm-card mt-cstm">

                <div class="card-body">
                    {{--<div class="bg-white text-center">{{ __('Register') }}</div>--}}
                    <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group cstm-form-group ">

                                <input id="first_name" type="text" class="form-control cstm-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name') }}" required autocomplete="first_name" autofocus>
                            <label for="first_name" class=" col-form-label text-label">{{ __('First Name') }}</label>
                                @error('first_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                        </div>

                        <div class="form-group cstm-form-group">

                                <input id="last_name" type="text" class="form-control cstm-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" required autocomplete="last_name" autofocus>
                            <label for="last_name" class=" col-form-label text-label">{{ __('Last Name') }}</label>
                                @error('last_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                        </div>

                        <div class="form-group cstm-form-group">

                                <input id="email" type="email" class="form-control cstm-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                                <label for="email" class="text-label col-form-label">{{ __('E-Mail Address') }}</label>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                        </div>

                        <div class="form-group cstm-form-group">

                            <input id="password" type="password" class="form-control cstm-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                            <label for="password" class="text-label col-form-label">{{ __('Password') }}</label>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                        </div>

                        <div class="form-group cstm-form-group">

                            <input id="password-confirm" type="password" class="form-control cstm-control" name="password_confirmation" required autocomplete="new-password">
                            <label for="password-confirm" class="text-label col-form-label">{{ __('Confirm Password') }}</label>

                        </div>

                        <div class="form-group row">
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-primary mb-3 w-100 mt-4">
                                    {{ __('Register') }}
                                </button>

                                <p class="text-center"><strong>OR</strong></p>
                                <a href="{{ url('login') }}" class="btn  btn-sign-in w-100 mt-1">
                                    {{ __('Login') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    </section>
@endsection
