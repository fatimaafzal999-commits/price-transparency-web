@extends('admin.layout')
{{-- This page shows create page of roles  --}}
{{-- tihs page's parent is layout > master  --}}
{{-- we use @ for blade syntax and $ for php  --}}
@section('title', 'Role Create - Admin Panel')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-12 pt-2">
        <div class="card mt-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <h4>Role Create</h4>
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
                <form id="mainFromCreate" action="{{ URL::to('admin/role/submit') }} " method="post">
                    @csrf 
                    <input type="hidden" name="redirect_to" value="{{ URL::to('admin/role') }} ">
                
                    {{-- first row  --}}
                    <div class="form-row">

                        {{-- registration number of role html field  --}}
                        <div class="form-group col-md-6">
                            <label>Display Name</label>
                            <input type="text" name="display_name" id="dname" class="form-control form-control-sm" required>
                        </div>

                        {{-- contact_no of role html field  --}}
                        <div class="form-group col-md-6">
                            <label>Name</label>
                            <input type="text" id="name" name="name" class="form-control form-control-sm" required>
                        </div>

                    </div>

     

                    {{-- saving form data to controller  --}}
                    <button type="submit" class="btn btn-primary btn-sm" style="float: right;">
                        Create Role 
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    $(document).ready(function(){
        $('#dname').on('keyup', function(){
            let name = $('#dname').val().toLowerCase().replace(' ', '-');
            $('#name').val(name);
        });
    });
</script>
@endpush
@endsection
