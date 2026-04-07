@extends('layouts.app')

@section('content')

<section class="login-bg profile-sec">
    <div class="container pt-10">
            <div class="main-body">
                <div class="row gutters-sm justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                
                            <div class="bg-white text-center"><a href="{{ url('') }}" ><img alt="" src="{{ asset('html/assets/img/logo.svg') }}"></a>
                                <h4 class="mt-3">Password Reset</h4>
                            </div>
                                <form method="POST" action="{{ route('password.post_expired') }}" id="loginForm" name="loginForm" class="px-4 py-3">

                                    <div class="row">
                                    <div class="col-md-12">
                                      @if($errors->any())
                                      @foreach($errors->all() as $error)
                                      <div class="alert alert-danger" role="alert">
                                        <strong>Validation Error: </strong> {{ $error }}
                                      </div>
                                      @endforeach
                                      @endif
                                    </div>
                                  </div>

                                    @if (request()->get('expired') == 'true')
                                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                      </button>
                                      <strong>NOTE:</strong> Your password has been expired. Please, change your password!
                                    </div>

                                    <script>
                                      $(".alert").alert();
                                    </script>
                                    @endif

                                    <div class="row">
                                        @csrf
                                        <div class="col-md-12">
                                            <div class="form-group cstm-form-group">
                                                <input type="password" name="current_password"  class="form-control cstm-form-control">
                                                <label class="dropdown-cstm-label">Current Password</label>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <hr>
                                        </div>
                                    </div>


                                    <div class="row">
                                        @csrf
                                        <div class="col-md-12">
                                            <div class="form-group cstm-form-group">
                                                <input type="password" name="password"  class="form-control cstm-form-control">
                                                <label class="dropdown-cstm-label">New Password</label>
                                            </div>
                                        </div>

                                    </div>


                                    <div class="row">
                                        @csrf
                                        <div class="col-md-12">
                                            <div class="form-group cstm-form-group">
                                                <input type="password" name="password_confirmation"  class="form-control cstm-form-control">
                                                <label class="dropdown-cstm-label">Confirm Password</label>
                                            </div>
                                        </div>

                                    </div>


                                    <div>
                                        <button type="submit" class="btn btn-sign-in">Change Password</button>
                                    </div>
                                </form>

                            </div>

                    </div>
                </div>

            </div>
    </div>
</section>


@endsection
