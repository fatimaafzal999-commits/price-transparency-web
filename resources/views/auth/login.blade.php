@extends('layouts.app')

@section('content')
    <section class="login-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card cstm-card mt-cstm login-panel">

                        <div class="card-body">
                            <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>

                            <form method="POST" action="{{ route('login') }}" autocomplete="off" class="login-form">
                                @csrf

                                <div class="form-group cstm-form-group ">
                                    <input id="email" type="email" class="form-control cstm-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="false" autofocus>
                                    <label for="email" class="col-form-label text-label">{{ __('E-Mail Address') }}</label>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror

                                </div>

                                <div class="form-group cstm-form-group ">

                                    <input id="password" type="password" class="form-control cstm-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                    <label for="password" class="col-form-label text-label">{{ __('Password') }}</label>

                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                </div>

                                <label class="col-form-label text-label">{{ __('Captcha') }}</label>
                                <div class="form-group cstm-form-group">

                                    <div class="col-md-12 captch-flex">
                                        <span class="captcha-image">
                                            <img src="data:image/png;base64,{!! base64_encode(captcha('math')->getContent()) !!}">
                                        </span>
                                        
                                        <button type="button" class="btn btn-success refresh-button"><i class="fa fa-refresh" aria-hidden="true"></i></button>
                                        <input id="captcha" type="text" class="form-control @error('captcha') is-invalid @enderror" name="captcha" required>
                                    </div>
                                    @error('captcha')
                                    <span class="invalid-feedback captcha-error d-block mb-1 text-right" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                            <label class="form-check-label text-label" for="remember">
                                                {{ __('Remember Me') }}
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 text-right">


                                        @if (Route::has('password.request'))
                                            <a class="btn btn-link text-label" href="{{ route('password.request') }}">
                                                {{ __('Forgot Your Password?') }}
                                            </a>
                                        @endif

                                    </div>
                                    <div class="col-md-12 text-center">

                                        <button type="submit" class="btn btn-primary mb-3 w-100 mt-4">
                                            {{ __('Login') }}
                                        </button>

                                        <p class="text-center"><strong>OR</strong></p>
                                        <a href="{{ url('register') }}" class="btn btn-sign-in w-100 mt-1">
                                            {{ __('Register') }}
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

@push('script')
<script type="text/javascript">
    $(document).ready(function() {
        $('.refresh-button').click(function() {
            $.ajax({
                type: 'get',
                url: '{{ route('refreshCaptcha') }}',
                success:function(data) {
                    $('.captcha-image img').attr('src',data.captcha);
                }
            });
        });
    });
</script>
@endpush