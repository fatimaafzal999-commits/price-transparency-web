@extends('layouts.app')

@section('content')
    <section class="login-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card cstm-card mt-cstm">

                        <div class="card-body">
                            <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a></div>
                            <h1 class="text-center text-danger mt-5">500</h1>
                            <h3 class="text-center text-danger">Something went wrong.</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
