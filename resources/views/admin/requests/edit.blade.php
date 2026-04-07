@extends('admin.layout')

@section('title', 'Edit Request')

@section('content')

<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card mt-4">
                <div class="card-body">
                    <a style="float: right;" href="{{ URL::to(routeDecider().'/user') }}" class="btn btn-primary btn-sm">Back</a>
                    <h4>Update User</h4>
                    <form action="{{ URL::to(routeDecider().'/user/update') }}" method="post">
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
                            <input type="hidden" name="id" value="{{$userRec->id}}">
                            <div class="form-group col-md-6">
                                <label>Name</label>
                                <input type="text" class="form-control form-control-sm" name="name" value="{{$userRec->name}}" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="text" class="form-control form-control-sm" value="{{$userRec->email}}" disabled>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-3">
                                <div class="form-check">
                                    <label class="form-check-label">
                                      <input type="checkbox" class="form-check-input" name="status" {{ $userRec->status ? 'checked' : '' }} >
                                      Active
                                    </label>
                                </div>
                            </div>
                        </div>
                      

                        <button style="float: right;" type="submit" class="btn btn-success btn-sm">
                            Update User
                        </button>

                    </form>

                </div>

              

            </div>
        </div>
    </div>
</div>

@endsection
