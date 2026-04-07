@extends('layouts.app')

@section('content')
    <section class="login-bg">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card cstm-card mt-cstm">
                {{--<div class="card-header">{{ __('Confirm Password') }}</div>--}}

                <div class="card-body">
                    <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>

                    {{ __('Please confirm your password before continuing.') }}

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="form-group cstm-form-group">

                            <input id="password" type="password" class="form-control cstm-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                            <label for="password" class="text-label col-form-label">{{ __('Password') }}</label>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                        </div>

                        <div class="form-group row mb-0 text-center">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary w-100 mt-4">
                                    {{ __('Confirm Password') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link w-100 mt-4" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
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
