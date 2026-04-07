@extends('admin.layout')

@section('title', 'Users Listing - Admin Panel')

@push('style')
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center mt-4 pt-3">
        <div class="col-md-12">
            @if ($errors->any())
            @foreach ($errors->all() as $error)

            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    <span class="sr-only">Close</span>
                </button>
                {{ $error }}
            </div>
            @endforeach
            @endif
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card cstm-card mt-4">

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3 text-left">
                            <div class="btn-group">
                                @if(auth()->user()->isAbleTo('users-create'))

                                  <a href="javascript:void(0)" data-toggle="modal" data-target="#inviteUser" class="btn btn-sign-in btn-sm">Invite User</a>


                                  <!-- Modal -->
                                  <div class="modal fade" id="inviteUser" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                      <div class="modal-dialog cstm-card" role="document">
                                          <div class="modal-content">
                                              <div class="modal-header">
                                                  <h5 class="modal-title">Invite Users</h5>
                                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                          <span aria-hidden="true">&times;</span>
                                                      </button>
                                              </div>
                                              <div class="modal-body">
                                                <form action="{{ URL::to('/admin/user/submit') }}" method="post">

                                                    <div class="form-row">
                                                        @csrf
                                                        <div class="form-group cstm-form-group col-md-12">

                                                            <input type="text" class="form-control cstm-control" name="first_name" placeholder="First Name" required>
                                                            <label class="text-label">First Name</label>
                                                        </div>
                                                        <div class="form-group cstm-form-group col-md-12">

                                                            <input type="text" class="form-control cstm-control" name="last_name" placeholder="Last Name" required>
                                                            <label class="text-label">Last Name</label>
                                                        </div>
                                                        <div class="form-group cstm-form-group col-md-12">

                                                            <input type="email" class="form-control cstm-control" name="email" placeholder="Email" required>
                                                            <label class="text-label">Email</label>
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group cstm-form-group col-md-12">

                                                            <select class="user-custom-select form-control" name="role" oninvalid="this.setCustomValidity('Please, select the user type')" required>
                                                                @foreach($roles->where('name', '<>', 'patient') as $role)
                                                                <option value="{{ $role->name }}" {{ $role->name == 'agent' ? 'selected' : '' }} >{{ $role->display_name ?? '' }}</option>
                                                                @endforeach
                                                            </select>
                                                            <label class="text-label">User Type</label>
                                                        </div>
                                                    </div>

                                                    <button style="float: right;" type="submit" class="btn btn-sign-in mt-3">Send Invititation</button>

                                                </form>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                        </div>
                        <div class="col-md-3">
                          <a style="float: right;" href="{{ URL::to('/admin/dashboard') }}" class="btn btn-primary btn-sm">Back</a>

                        </div>
                    </div>

                    <h4>Invited Users</h4>
                    <div class="table-responsive">
                    <table id="userTable1" class="table  agents-table table-default">
                        <thead>
                            <tr>
                                <th scope="firstname">First Name</th>
                                <th scope="lastname">Last Name</th>
                                <th scope="email">Email</th>
                                <th scope="userType">User Type</th>
                                <th scope="datetime">Invitation date/time</th>
                                <th scope="action">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users->where('confirmation_code', '<>', null) as $user)
                            <tr>

                                <td>{{ $user->first_name }} </td>
                                <td>{{ $user->last_name }} </td>

                                <td>{{ $user->email }} </td>
                                <td>{{ $user->roles->first()->name ?? '' }} </td>
                                <td>{{ $user->created_at }} </td>
                                <td>

                                    @if(auth()->user()->isAbleTo('users-delete'))
                                    <a href="{{ URL::to('/admin/user/delete', $user->id) }}" class="btn btn-link text-danger btn-sm">
                                        <i class="fa fa-lg fa-times"></i> Cancel Invitation
                                    </a>
                                    @endif

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                    <h4>Users List</h4>
                    <div class="table-responsive">
                    <table id="userTable2" class="table table-default agents-table ">
                        <thead>
                            <tr>
                                <th scope="fullname">Full Name</th>
                                <th scope="email">Email</th>
                                <th scope="userType">User Type</th>
                                <th scope="status">Status</th>
                                <th scope="action">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users->where('confirmation_code', null) as $user)
                            <tr>
                                <td>
                                    @if($user->picture)
                                    <img src="{{ URL::to($user->picture) }}" width="30px">
                                    @else
                                    <img src="{{ URL::to('html/assets/img/photo.svg') }}" width="30px" alt="">
                                    @endif
                                 &nbsp;
                                 {{ $user->first_name }} {{ $user->last_name }}
                                </td>
                                <td>
                                    @if(!is_null($user->email_verified_at))
                                    <span data-feather="check-circle" class="text-success"></span>
                                    @endif
                                    {{ $user->email }}
                                </td>
                                <td>{{ $user->roles->first()->name ?? '' }} </td>
                                <td>
                                    @if (auth()->user()->hasRole('administrator') && auth()->user()->id != $user->id)
                                    <input type="checkbox" onchange="changeStatus(this,{{ $user->id }});" {{ $user->status ? 'checked' : '' }} data-toggle="toggle" data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger">
                                    @endif
                                </td>
                                <td>
                                    @if(auth()->user()->isAbleTo('users-update'))
                                    <a title="Edit User" href="{{ URL::to('admin/user/edit', $user->id) }}" class="btn btn-link text-primary btn-sm">
                                        <i class="far fa-edit fa-lg"></i>
                                    </a>
                                    @endif
                                    @if(auth()->user()->isAbleTo('users-delete'))
                                    <a title="Delete User" href="{{ URL::to('admin/user/delete', $user->id) }}" class="btn btn-link text-danger btn-sm">
                                        <i class="fa fa-trash fa-lg"></i>
                                    </a>
                                    @endif

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js" integrity="sha384-Q9RsZ4GMzjlu4FFkJw4No9Hvvm958HqHmXI9nqo5Np2dA/uOVBvKVxAvlBQrDhk4" crossorigin="anonymous"></script>
<script>

    function changeStatus(ele, userId) {
        let status = 0;
        if(ele.checked) {
            status = 1;
        }

        $.get(`{{ URL::to('admin/user/status') }}/${userId}/${status}`, function(response){
            if (response.status == 200)
                toastr.success(response.message);
            else if (response.status == 500)
                toastr.error(response.message);
        });
    }

</script>
@endpush
