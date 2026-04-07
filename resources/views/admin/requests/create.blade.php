@extends('admin.layout')

@section('title', 'Create New Request')

@section('content')

<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card mt-4">
                
                <div class="card-body">
                    <a style="float: right;" href="{{ URL::to(routeDecider().'/user') }}" class="btn btn-primary btn-sm">Back</a>
                    <h4>Create New User</h4>
                    
                    <form action="{{ URL::to(routeDecider().'/user/submit') }}" method="post">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-row">
                            @csrf
                            <div class="form-group col-md-6">
                                <label>Name</label>
                                <input type="text" class="form-control form-control-sm" name="name" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="email" class="form-control form-control-sm" name="email" required>
                            </div>
                        </div>
                        <div class="form-row">

                            <div class="form-group col-md-12">
                                <label>User Type</label>
                                <select class="custom-select form-control-sm" name="role" oninvalid="this.setCustomValidity('Please, select the user type')" required>
                                    <option value=""> Select </option>
                                    @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->display_name ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                <span class="sr-only">Close</span>
                            </button>
                            <strong>NOTE:</strong> User's password will be computer generated and will be e-mailed to user.
                        </div>

                        <button style="float: right;" type="submit" class="btn btn-success btn-sm">Create User</button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
