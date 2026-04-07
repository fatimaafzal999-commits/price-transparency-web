@extends('layouts.app')

@section('content')
    <section class="login-bg">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card cstm-card mt-cstm">
                {{--<div class="card-header">{{ __('Reset Password') }}</div>--}}

                <div class="card-body">
                    <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group cstm-form-group">


                            <input id="email" type="email" class="form-control cstm-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                            <label for="email" class=" col-form-label text-label">{{ __('E-Mail Address') }}</label>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                        <div class="form-group cstm-form-group">


                                <input id="password" type="password" class="form-control cstm-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                               <label for="password" class=" col-form-label text-label">{{ __('Password') }}</label>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                        </div>

                        <div class="form-group cstm-form-group">

                                <input id="password-confirm" type="password" class="form-control cstm-control" name="password_confirmation" required autocomplete="new-password">
                            <label for="password-confirm" class=" col-form-label text-label">{{ __('Confirm Password') }}</label>

                        </div>

                        <div class="form-group row mb-0 text-center">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary mt-4 w-100">
                                    {{ __('Reset Password') }}
                                </button>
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
