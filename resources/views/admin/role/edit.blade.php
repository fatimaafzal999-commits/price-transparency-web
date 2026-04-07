@extends('admin.layout')
{{-- This page shows create page of roles  --}}
{{-- tihs page's parent is layout > master  --}}
{{-- we use @ for blade syntax and $ for php  --}}
@section('title', 'Role Edit - Admin Panel')
@section('content')


<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card mt-4">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <h4>Edit {{ $role->display_name ?? '' }}</h4>
                    </div>
                    <div class="col-md-4 text-center">
                     
                    </div>
                    <div class="col-md-4">
                        <a href="{{ URL::to('admin/role') }}" class="btn btn-primary btn-sm" style="float: right;">
                            Back
                        </a>
                        {{-- back button  --}}
                    </div>
                </div>
                {{-- creating form to submit data of role to controller  --}}
                <form id="mainFromCreate" action="{{ URL::to('admin/role/update') }} " method="post">
                    @csrf 
                    <input type="hidden" name="id" value="{{ $role->id }}"> 
                    <input type="hidden" name="redirect_to" value="{{ URL::to('admin/role') }} ">
                
                    {{-- first row  --}}
                    <div class="form-row">

                        {{-- registration number of role html field  --}}
                        <div class="form-group col-md-4">
                            <label>Display Name</label>
                            <input type="text" name="display_name" class="form-control form-control-sm" value="{{ $role->display_name }}" required>

                        </div>

                        {{-- contact_no of role html field  --}}
                        <div class="form-group col-md-4">
                            <label>Name</label>
                            <input type="text"  class="form-control form-control-sm" value="{{ $role->name }}" disabled>

                        </div>

                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>
                                Attach Permissions to {{ $role->display_name }} &bull; 
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#newPermission">Create a new permission?</a>
                            </h5>
                            
                            
                        </div>
                    </div>
                    <div class="row mt-2">
                        @foreach($permissions as $perm)
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox custom-checkbox-outline custom-checkbox-primary mb-3">
                                <input type="checkbox" class="custom-control-input" name="perms[]" id="perm{{ $perm->id }}" value="{{ $perm->id }}"
                                {{ $role->permissions->where('id', $perm->id)->count() > 0 ? 'checked' : '' }}>

                                <label class="custom-control-label" for="perm{{ $perm->id }}">
                                    {{ $perm->display_name }}
                                </label>

                            </div>
                        </div>
                        @endforeach
                    </div>

                    <input type="hidden" name="redirect_to" value="{{ URL::to('admin/role/edit', $role->id) }}">

                    {{-- saving form data to controller  --}}
                    <button type="submit" class="btn btn-primary mt-3">
                        Update Role 
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="newPermission" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create a new Permission</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
            </div>
            <div class="modal-body">
                <form id="newForm" action="{{ URL::to('admin/permission/submit') }}" method="post">
                    @csrf 
                    <input type="hidden" name="redirect_to" value="{{ URL::to('admin/role/edit', $role->id) }}"> 
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label>Display Name</label>
                            <input type="text" id="p_display_name" name="display_name" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label>Name</label>
                            <input type="text" id="p_name" name="name" class="form-control form-control-sm">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        Add new Permission
                    </button>
                </form>
            </div>
           
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function(){
        $('#p_display_name').on('keyup', function(){
            let name = $('#p_display_name').val().toLowerCase().replace(' ', '-');
            $('#p_name').val(name);
        });
    });
</script>
@endpush
