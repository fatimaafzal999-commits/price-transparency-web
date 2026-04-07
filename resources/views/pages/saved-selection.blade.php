@extends('layout.app')

@push('style')
<style>
    #mytable_paginate {
        margin: 10px;
    }

    .table td.line, 
    .table th.line {
        border-right: 1px solid rgb(219, 219, 219) !important;
    }

    .table-border {
        border: 1px solid rgb(219, 219, 219) !important;
    }

    .table td.left-line, 
    .table th.left-line {
        border-right: 1px solid rgb(219, 219, 219) !important;
    }

    .w-10 {
        width: 13% !important;
    }

    .my-files-table thead {
        background: none !important;
    }

    #newListModal, #editListModal {
        margin-top: 100px;
    }

    .dropdown-toggle::after {
        display: none;
    }
    
    .dropdown-item:hover {
        font-family: Montserrat, sans-serif;
        font-style: normal;
        font-weight: 500;
        font-size: 14px;
        line-height: 18px;
        letter-spacing: 0.1px;
        color: #007eff;
        text-decoration: none;
        background: #f5faff;
    }
    .dropdown-item {
        font-family: Montserrat, sans-serif;
        font-style: normal;
        font-weight: 500;
        font-size: 14px;
        line-height: 18px;
        letter-spacing: 0.1px;
        text-decoration: none;
    }

    .table-responsive {
        overflow-x: hidden !important;
    }

    .mh-600 {
        min-height: 600px !important;
    }

    .list-active {
        background-color: aliceblue;
    }

    .list-active a{
        color: #1d56bb !important;
        font-weight: bold;
    }

    .f9-rad-10 {
        background-color: #f9f9f9 !important;
        border-radius: 10px;
    }

    .overflowed-table {
        display: block;
        max-height: 500px;
        overflow-y: scroll;
    }

    .hard-width th, .hard-width td {
     
        
    }

    .table-lists {
        max-height: 585px !important;
    }

    .table-lists tr td {
        padding: 15px 0;
        padding-left: 0px;
        font-family: Montserrat, sans-serif;
        font-style: normal;
        font-weight: normal;
        font-size: 14px;
        line-height: 22px;
        letter-spacing: 0.1px;
        color: #52575c;
    }

    .mw-200 {
        max-width: 200px !important;
    }

</style>
@endpush

@section('content')
<section class="login-bg">
    <div class="container-fluid pt-5">
        <div class="row m-0">
            <div class="col-md-12">
                <div>
                    <div class="myfile-head text-center mb-4 pt-5">
                        Saved Selection 
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <form action="{{ route('ss.delete') }}" method="post">
                    @csrf
                    <div class="row m-0">
                        <div class="col-md-7 p-0">
                            <div class="row">
                                <div class="tab mt-4 mb-1">
                                    <ul class="nav saved-section-tabs search-tabs nav-pills nav-fill justify-content-center" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link {{ (request()->get('t') == 'doctor' || !request()->get('t')) ? 'active' : '' }}" id="pills-home-tab" data-toggle="pill" href="#swab-testing" role="tab" aria-controls="pills-home" aria-selected="true">DOCTORS</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link {{ request()->get('t') == 'procedure' ? 'active' : '' }}" id="pills-profile-tab" data-toggle="pill" href="#antibody-testing" role="tab" aria-controls="pills-profile" aria-selected="false">PROCEDURES</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link {{ request()->get('t') == 'hospital' ? 'active' : '' }}" id="pills-hospital-tab" data-toggle="pill" href="#hospital-tab" role="tab" aria-controls="pills-hospital" aria-selected="false">HOSPITALS</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link {{ request()->get('t') == 'medication' ? 'active' : '' }}" id="pills-medication-tab" data-toggle="pill" href="#medication-tab" role="tab" aria-controls="pills-medication" aria-selected="false">MEDICATIONS</a>
                                        </li>
        
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link {{ request()->get('t') == 'shoppinglist' ? 'active' : '' }}" id="pills-shoppinglist-tab" data-toggle="pill" href="#shoppinglist-tab" role="tab" aria-controls="pills-shoppinglist" aria-selected="false">SHOPPING LISTS</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 text-right p-0 mt-3 row justify-content-end">
                            <a href="javascript:void(0)" class="btn rem-btn pb-0 {{ request()->get('t') != 'shoppinglist' ? 'd-none' : '' }}" id="addNewList" data-toggle="modal" data-target="#newListModal">
                                New List
                            </a>

                            @php 
                                $allowedBtnInList = ['shoppinglist', 'hospital', 'doctor', ''];
                            @endphp 
                            <div class="dropdown {{ in_array(request()->get('t'), $allowedBtnInList) ? 'd-none' : 'show' }}">
                                <a href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn rem-btn pb-0 dropdown-toggle" id="addToList">
                                    Add to list...
                                </a>
                                
                              
                                <div class="dropdown-menu" aria-labelledby="addToList">
                                    @foreach ($savedLists as $savedList)
                                    <a class="dropdown-item addToListFunction" href="javascript:void(0)" data-id="{{ Crypt::encrypt($savedList->id) }}">
                                        {{ $savedList->name }}
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            
                            <button type="submit" class="btn rem-btn pb-0">Remove Selected</button>
                        </div>
                    </div>
        
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade mt-2 {{ (request()->get('t') == 'doctor' || !request()->get('t')) ? 'show active' : '' }} " role="tabpanel" aria-labelledby="pills-home-tab" id="swab-testing">
                            <div class="row">
                                <div class="col-md-12 bg-white rounded mb-200 mbc-100">
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 p-0">
        
                                            <div class="table-responsive">
                                                <table id="mytable" class="table my-files-table saved-selection table-bordered table-striped mt-0">
                                                    <thead>
                                                    <tr>
                                                        <th scope="checkbox" class="check-col pr-0">
                                                            <div class="form-check pl-2 pr-2 doctor-checkall">
                                                                <input  type="checkbox" value="" id="flexCheckDefault" >
                                                            </div>
                                                        </th>
                                                        <th scope="name">Name</th>
                                                        <th scope="speciality">Speciality</th>
                                                        <th scope="address">Address</th>
                                                        <th scope="phone_no">Phone Number</th>
                                                        <th scope="notes">Notes</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(!is_null($savedDoctors))
                                                        @foreach($savedDoctors as $doctor)
                                                        @php
                                                            $doctorData = json_decode($doctor->item_data);
                                                            // dd($doctorData);
                                                        @endphp
                                                        @if(!is_null($doctorData))
                                                        <tr>
                                                            <td><div class="form-check pl-2 pr-2">
                                                                    <input class="doctor-check" type="checkbox"  name="item[]" value="{{ $doctor->id }}">
                                                                </div></td>
                                                            <td class="color-primary">
                                                                <a href="javascript:void(0)" onclick="openDoctorPanel({{ $doctorData->id }})">
                                                                {{ $doctorData->name }}
                                                                </a>
                                                            </td>
                                                            <td>
                                                                @foreach($doctorData->specialities as $spec)
                                                                {{ $spec }}
                                                                @endforeach
                                                            </td>
                                                            <td>{{ $doctorData->address }}</td>
                                                            <td>{{ $doctorData->phone }}</td>
                                                            <td class="mw-200 p-2">
                                                                @if ($doctor->notes)
                                                                {{ $doctor->notes }} <br>
                                                                <a  title="Edit Notes" href="javascript:void(0)" onclick="saveNotes('{{ encrypt($doctor->id) }}','doctor');">
                                                                    <i class="fa fa-edit fa-2x"></i>
                                                                </a>
                                                                <a class="ml-2" title="Delete Note" href="{{ URL::to('saved-selection/note/delete', Crypt::encrypt($doctor->id)) }}">
                                                                    <i class="fa fa-trash fa-2x text-danger"></i>
                                                                </a>
                                                                @else
                                                                <a  title="Add Notes" href="javascript:void(0)" onclick="saveNotes('{{ encrypt($doctor->id) }}','doctor');">
                                                                    <i class="fa fa-edit fa-2x"></i>
                                                                </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        @endforeach
                                                        @endif
        
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
        
                                </div>
                            </div>
                        </div>
        
                        <div class="tab-pane fade mt-2 {{ request()->get('t') == 'procedure' ? 'show active' : '' }}" id="antibody-testing" role="tabpanel" aria-labelledby="pills-profile-tab">
                            <div class="row">
                                <div class="col-md-12 bg-white rounded mb-200">
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 p-0">
                                            <div class="table-responsive">
                                                <table id="mytable" class="table my-files-table saved-selection table-bordered table-striped mt-0">
                                                    <thead>
                                                    <tr>
                                                        <th scope="check" class="check-col pr-0">
                                                            <div class="form-check pl-2 pr-2 procedure-checkall">
                                                                <input  type="checkbox" value="" id="flexCheckDefault" >
                                                            </div>
                                                        </th>
                                                        <th scope="procedurex">Procedure</th>
                                                        <th scope="facilitys">Facility</th>
                                                        <th scope="addresss">Address</th>
                                                        <th scope="phone_nos">Phone Number</th>
                                                        <th scope="notess">Notes</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(!is_null($savedProcedures))
                                                        @foreach($savedProcedures as $p)
                                                        @php
                                                            $procedure = json_decode($p->item_data);
                                                        @endphp
                                                        @if(!is_null($procedure))
                                                        <tr>
                                                            <td><div class="form-check pl-2 pr-2">
                                                                    <input class="procedure-check"  type="checkbox" name="item[]" value="{{ $p->id }}" >
                                                                </div>
                                                            </td>
                                                            <td class="color-primary">
                                                                <a href="javascript:void(0)" onclick="openProcedurePanel({{  $procedure->id ?? '' }})">
                                                                {{ $procedure->description ?? '' }}
                                                                </a>
                                                            </td>
                                                            <td>
                                                                <a href="{{ URL::to('clinics', $procedure->facility_id ?? '') }}">
                                                                    {{ $procedure->facility_name ?? ''}}
                                                                </a>
                                                            </td>
                                                            <td>{{ $procedure->address ?? '' }}</td>
                                                            <td>{{ $procedure->phone ?? ''}}</td>
                                                            <td class="mw-200 p-2">
                                                                @if ($p->notes)
                                                                {{ $p->notes }} <br>
                                                                <a  title="Edit Notes" href="javascript:void(0)" onclick="saveNotes('{{ encrypt($p->id) }}','procedure');">
                                                                    <i class="fa fa-edit fa-2x"></i>
                                                                </a>
                                                                <a class="ml-2" title="Delete Note" href="{{ URL::to('saved-selection/note/delete', Crypt::encrypt($p->id)) }}">
                                                                    <i class="fa fa-trash fa-2x text-danger"></i>
                                                                </a>
                                                                @else
                                                                <a  title="Add Notes" href="javascript:void(0)" onclick="saveNotes('{{ encrypt($p->id) }}','procedure');">
                                                                    <i class="fa fa-edit fa-2x"></i>
                                                                </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        @endforeach
                                                        @endif
        
                                                    </tbody>
                                                </table>
                                            </div>
                                            {{--<button  class="btn myfile-btn dlt-btn" type="submit">Delete Selected</button>--}}
                                        </div>
                                    </div>
        
                                </div>
                            </div>
                        </div>
        
                        <div class="tab-pane fade mt-2 {{ request()->get('t') == 'hospital' ? 'show active' : '' }}" id="hospital-tab" role="tabpanel" aria-labelledby="pills-hospital-tab">
                            <div class="row">
                                <div class="col-md-12 bg-white rounded mb-200">
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 p-0">
                                            <div class="table-responsive">
                                                <table id="mytable" class="table my-files-table saved-selection table-bordered table-striped mt-0">
                                                    <thead>
                                                    <tr>
                                                        <th scope="check" class="check-col pr-0">
                                                            <div class="form-check pl-2 pr-2 hospital-checkall">
                                                                <input  type="checkbox" value="" id="flexCheckDefault" >
                                                            </div>
                                                        </th>
                                                        <th scope="facilitys">Facility</th>
                                                        <th scope="addresss">Address</th>
                                                        <th scope="phone_nos">Phone Number</th>
                                                        <th scope="notess">Notes</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(!is_null($savedHospitals))
                                                        @foreach($savedHospitals as $h)
                                                        @php
                                                            $hospital = json_decode($h->item_data);
                                                        @endphp
                                                        @if(!is_null($hospital))
                                                        <tr>
                                                            <td><div class="form-check pl-2 pr-2">
                                                                    <input class="hospital-check"  type="checkbox" name="item[]" value="{{ $h->id }}" >
                                                                </div>
                                                            </td>
                                                        
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="openHospitalPanel({{  $hospital->facility_id ?? '' }})">
                                                                    {{ $hospital->facility_name ?? ''}}
                                                                </a>
                                                            </td>
                                                            <td>{{ $hospital->address ?? '' }}</td>
                                                            <td>{{ $hospital->phone_number ?? ''}}</td>
                                                            <td class="mw-200 p-2">
                                                                @if ($h->notes)
                                                                {{ $h->notes }} <br>
                                                                <a  title="Edit Notes" href="javascript:void(0)" onclick="saveNotes('{{ encrypt($h->id) }}','hospital');">
                                                                    <i class="fa fa-edit fa-2x"></i>
                                                                </a>
                                                                <a class="ml-2" title="Delete Note" href="{{ URL::to('saved-selection/note/delete', Crypt::encrypt($h->id)) }}">
                                                                    <i class="fa fa-trash fa-2x text-danger"></i>
                                                                </a>
                                                                @else
                                                                <a  title="Add Notes" href="javascript:void(0)" onclick="saveNotes('{{ encrypt($h->id) }}','hospital');">
                                                                    <i class="fa fa-edit fa-2x"></i>
                                                                </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        @endforeach
                                                        @endif
        
                                                    </tbody>
                                                </table>
                                            </div>
                                            {{--<button  class="btn myfile-btn dlt-btn" type="submit">Delete Selected</button>--}}
                                        </div>
                                    </div>
        
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade mt-2 {{ request()->get('t') == 'medication' ? 'show active' : '' }}" id="medication-tab" role="tabpanel" aria-labelledby="pills-medication-tab">
                            <div class="row">
                                <div class="col-md-12 bg-white rounded mb-200">
                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 p-0">
                                            <div class="table-responsive">
                                                <table id="mytable" class="table my-files-table saved-selection table-bordered table-striped mt-0">
                                                    <thead>
                                                    <tr>
                                                        <th scope="check" class="check-col pr-0">
                                                            <div class="form-check pl-2 pr-2 medication-checkall">
                                                                <input  type="checkbox" value="" id="flexCheckDefault" >
                                                            </div>
                                                        </th>
                                                        <th scope="pname">Proprietary Name</th>
                                                        <th scope="npname">Non Proprietary Name</th>
                                                        <th scope="substance">Substance</th>
                                                        <th scope="route">Route</th>
                                                        <th scope="strength">Strength</th>
                                                        <th scope="notess">Notes</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if(!is_null($savedMedications))
                                                        @foreach($savedMedications as $m)
                                                        @php
                                                            $medication = json_decode($m->item_data);
                                                        @endphp
                                                        @if(!is_null($medication))
                                                        <tr>
                                                            <td><div class="form-check pl-2 pr-2">
                                                                    <input class="medication-check"  type="checkbox" name="item[]" value="{{ $m->id }}" >
                                                                </div>
                                                            </td>
                                                        
                                                            <td>
                                                                <a href="javascript:void(0)" onclick="openMedicationPanel(`{{  $medication->id ?? '' }}`)">
                                                                {{ $medication->proprietary_name ?? ''}}
                                                                </a>
                                                            </td>
                                                            <td>{{ $medication->non_proprietary_name ?? ''}}</td>
                                                            
                                                            <td>{{ $medication->substance_name ?? ''}}</td>
                                                            <td>{{ $medication->route_name ?? ''}}</td>
        
                                                            <td>{{ $medication->active_numerator_strength ?? ''}} {{ $medication->active_ingred_unit ?? ''}}</td>
        
                                                            <td class="mw-200 p-2">
                                                                @if ($m->notes)
                                                                {{ $m->notes }} <br>
                                                                <a  title="Edit Notes" href="javascript:void(0)" onclick="saveNotes('{{ encrypt($m->id) }}','medication');">
                                                                    <i class="fa fa-edit fa-2x"></i>
                                                                </a>
                                                                <a class="ml-2" title="Delete Note" href="{{ URL::to('saved-selection/note/delete', Crypt::encrypt($m->id)) }}">
                                                                    <i class="fa fa-trash fa-2x text-danger"></i>
                                                                </a>
                                                                @else
                                                                <a  title="Add Notes" href="javascript:void(0)" onclick="saveNotes('{{ encrypt($m->id) }}','medication');">
                                                                    <i class="fa fa-edit fa-2x"></i>
                                                                </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        @endforeach
                                                        @endif
        
                                                    </tbody>
                                                </table>
                                            </div>
                                            {{--<button  class="btn myfile-btn dlt-btn" type="submit">Delete Selected</button>--}}
                                        </div>
                                    </div>
        
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade mt-2 {{ request()->get('t') == 'shoppinglist' ? 'show active' : '' }}" id="shoppinglist-tab" role="tabpanel" aria-labelledby="pills-shoppinglist-tab">
                            <div class="row">
                                <div class="col-md-12 bg-white rounded mb-200">
                                    <div class="card mh-600">
                                        <div class="card-body p-0 pb-3">
                                            <div class="row">
                                                <div class="col-md-3 p-0">
                                                    <div class="card">
                                                        <div class="card-body pt-4">
                                                            <div class="table-responsive">
                                                                <input type="hidden" name="type" id="hiddenShoppingList" value="{{ request()->get('t') }}">
                                                                <table class="table table-default table-lists overflowed-table">
                                                                    <thead class="pb-3">
                                                                        <tr class="text-center">
                                                                            <th scope="check" class="check-col pr-0 w-10 line">
                                                                                <div class="form-check pl-2 pr-2 shoppinglist-checkall">
                                                                                    <input  type="checkbox" value="" id="flexCheckDefault" >
                                                                                </div>
                                                                            </th>
                                                                            <th scope="listname" class="text-left pl-4">List Name</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($savedLists as $key => $savedList)
                                                                        <tr>
                                                                            <td class="w-10 text-center line">
                                                                                <div class="form-check pl-2 pr-2">
                                                                                    <input class="shoppinglist-check"  type="checkbox" name="item[]" value="{{ Crypt::encrypt($savedList->id) }}">
                                                                                </div>
                                                                            </td>
                                                                            <td class="text-left pl-4 {{ $loop->last ? 'list-active' : '' }}">
                                                                                <a href="javascript:void(0)" class="showListItems" data-id="{{ Crypt::encrypt($savedList->id) }}">
                                                                                    {{ $savedList->name }}
                                                                                </a>
                                                                            </td>
        
                                                                        </tr>
                                                                        @endforeach
                                                                     
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-9" id="saveListItem">
                                                    @php 
                                                        $list = $savedLists->first();
                                                    @endphp 
                                                    @if (!is_null($list))
                                                    @include('pages._partials.save-list-item', [
                                                        'list' => $list
                                                    ])
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </form>
            </div>
        </div>
      
    </div>
</section>

<!-- Modal -->
<div class="modal fade" style="margin-top: 120px;" id="notesModal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Notes
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ URL::to('saved-selection/notes') }}" method="post">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <textarea name="notes" id="notes" rows="5" class="form-control"></textarea>
                        </div>
                    </div>
                    <input type="hidden" name="id" id="notesId">
                    <input type="hidden" name="type" id="notesType">
                    <div class="form-row text-right">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-sign-in">
                                Save
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newListModal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
            <div class="modal-body">
                {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button> --}}

                <form action="{{ URL::to('list/submit') }}" class="mt-4" method="post">
                    @csrf 
                    <div class="form-row">
                        <div class="form-group col-md-10 text-left">
                            <label>List Name</label>
                            <input type="text" name="listName" class="form-control ">
                        </div>
                        <div class="form-group col-md-2 mt-3 pt-3">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editListModal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
            <div class="modal-body">

                <form action="{{ URL::to('list/update') }}" class="mt-4" method="post">
                    @csrf 
                    <input type="hidden" name="listId" id="editListIdx" value="">
                    <div class="form-row">
                        <div class="form-group col-md-10 text-left">
                            <label>List Name</label>
                            <input type="text" id="editListName" name="listName" class="form-control">
                        </div>
                        <div class="form-group col-md-2 mt-3 pt-3">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="panels selection-panel popup-none">
<div class="doctor-panel popup-none">
    ....
</div>

<div class="hospital-panel popup-none">
    ....
</div>
</div>

<form id="itemsDeleteForm" action="{{ URL::to('list/items/delete') }}" method="post">
    @csrf 
</form>

@endsection

@section('script')
    <script src="{{ asset('html/assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/printThis.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js" integrity="sha384-bX64nQ/u/Jovgh0rdhdtHy2BMWv9TOOds6b4reiVcJ0KcA76JdIxmwar1pN2NsUj" crossorigin="anonymous"></script>
    <script>
        function getFile() {
            document.getElementById("upfile").click();
        }

        function sub(obj) {
            var file = obj.value;
            var fileName = file.split("\\");
            document.getElementById("yourBtn").innerHTML = fileName[fileName.length - 1];
            // document.myForm.submit();
            event.preventDefault();
        }

        function openDoctorPanel(id) {
            $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
            $('.doctor-panel').removeClass('popup-none').addClass('popup-block');

            $('body').addClass('loader');

            $.ajax({
                /* the route pointing to the post function */
                url: "{{ url('doctors') }}/"+id+"?like=false",
                type: 'GET',
                dataType: 'JSON',
                success: function (response) {
                    // console.log(response);
                    if(response.status == false){
                        toastr.error(response.message);
                        $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                        // $('.doctor-panel').html(response.message);
                        return false;
                    }
                    $('.doctor-panel').html(response.data.view);


                },
                complete: function (response) {
                    $('body').removeClass('loader');
                }
            });
        }

        function openProcedurePanel(id) {

            $('body').addClass('loader');
            $.ajax({
                /* the route pointing to the post function */
                url: "{{ url('procedures-details') }}/"+id+"?like=false",
                type: 'GET',
                dataType: 'JSON',
                success: function (response) {
                    // console.log(response);

                    if(response.status == false){
                        toastr.error(response.message);
                        return false;
                    }

                    $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                    $('.hospital-panel').removeClass('popup-none').addClass('popup-block');
                    $('.selection-panel').removeClass('popup-none').addClass('popup-block');


                    $('.hospital-panel').html(response.data);

                },
                complete: function (response) {
                        $('body').removeClass('loader');
                }
            });
        }


        function openHospitalPanel(id) {
            $('body').addClass('loader');
            $.ajax({
                /* the route pointing to the post function */
                url: `{{ url('/elasticsearch/hospital/find') }}/${id}?like=false`,
                type: 'GET',
                dataType: 'JSON',
                success: function (response) {
                    // console.log(response);

                    if(response.status == false){
                        toastr.error(response.message);
                        return false;
                    }

                    $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                    $('.hospital-panel').removeClass('popup-none').addClass('popup-block');
                    $('.selection-panel').removeClass('popup-none').addClass('popup-block');


                    $('.hospital-panel').html(response.data);

                },
                complete: function (response) {
                        $('body').removeClass('loader');
                }
            });
        }

        function openMedicationPanel(id) {
            $('body').addClass('loader');
            $.ajax({
                /* the route pointing to the post function */
                url: `{{ url('medication/find') }}/${id}?like=false`,
                type: 'GET',
                dataType: 'JSON',
                success: function (response) {
                    // console.log(response);

                    if(response.status == false){
                        toastr.error(response.message);
                        return false;
                    }

                    $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                    $('.hospital-panel').removeClass('popup-none').addClass('popup-block');
                    $('.selection-panel').removeClass('popup-none').addClass('popup-block');


                    $('.hospital-panel').html(response.data);

                },
                complete: function (response) {
                        $('body').removeClass('loader');
                }
            });
        }


        function saveNotes(id, notes, type) {
            $.post(`{{URL::to('saved-selection/note')}}`,{
                id:id,
                "_token": "{{ csrf_token() }}",
            }, function(response) {
                console.log(response);
                $('#notesId').val(id);
                $('#notes').text(response.notes);
                $('#notesType').val(type);
                $('#notesModal').modal('show');
            });
        }

        function loadListItems(id)
        {
            let url = `{{ URL::to('list/items') }}/${id}`;
            $.get(url, function(res) {
                $('#saveListItem').html(res.result);
                $('table.list-items-table').DataTable({
                    searching: false,
                    bLengthChange: false,
                    bInfo: false,
                    paging: false,
                    "autoWidth": false,
                    "columns":[
                        {
                            "width": "2%",
                            "sortable": false
                        },
                        {
                        "width": "40%",
                            "sortable": true
                        },
                        {    "width": "10%",
                            "sortable": true
                        },
                        {     "width": "40%",
                            "sortable": true
                        },
                        {    "width": "10%",
                            "sortable": true
                        }
                    ]
                });

            });
        }

        // function addToList(listId) {
        //     let tab = $('.nav-pills .nav-item .active').text();
        //     if (tab == 'MEDICATION') {
        //         let tmp = $(".medication-check :checked");

        //         console.log(tmp);
        //     }
        // }

        $(document).on('click', '#removeSelectedItems', function(){
            let items = [];

            let cb = $('.shoppinglistitem-check:checked');
            cb.map((key, element) => {
                items.push(element.value);
            });

            if (items.length <= 0) {
                toastr.error("Please, select some items to delete");
                return false;
            }


            // console.log(items);

            let url = "{{ URL::to('list/items/delete') }}";
            let token = "{{ csrf_token() }}";

            let data = {
                items: items,
                _token: token
            };

            $.post(url, data, function(res) {
                if (res.message != undefined) {
                    toastr.success(res.message);
                }
            }).fail(function(res) {
                if (res.responseJSON.message != undefined) {
                    toastr.error(res.responseJSON.message);
                }
            }).always(function() {
                location.reload();
            });
            
        });

        $(document).on('click', '#printListTable', function() {
            let listTableTitle = $('#listTableTitle').text();
            listTableTitle = `<div class="text-center mt-4">
                                <h4>${listTableTitle}</h4>
                            </div>`;
            $('#listTable').printThis({
                header: listTableTitle
            });
        });

        $(document).on('click', '#editNewList', function() {
            let $this = $(this);
            var listId = $this.data('id');
            // let url = `{{ URL::to('list/find') }}/${listId}`;

            // $.get(url, function(res) {
                $('#editListName').val($this.data('name'));
                $('#editListIdx').val(listId);

            // });
        });

        $(document).on('click', '.item-cost', function () {  
            console.log(priceArr);
        });



        $(document).ready(function() {

            // Save list item first time loading datatabe.
            $('table.list-items-table').DataTable({
                searching: false,
                bLengthChange: false,
                bInfo: false,
                paging: false,
                "autoWidth": false,
                "columns":[
                    {
                        "width": "2%",
                        "sortable": false
                    },
                    {
                    "width": "40%",
                        "sortable": true
                    },
                    {    "width": "10%",
                        "sortable": true
                    },
                    {     "width": "40%",
                        "sortable": true
                    },
                    {    "width": "10%",
                        "sortable": true
                    }
                ]
            });

            $('.nav-link').on('click', function () { 
                let $this = $(this);
                if ($this.attr('data-toggle') == 'pill') {

                    if ($this.text() != 'SHOPPING LISTS') {
                        $('#addToList').parent().removeClass('d-none');
                    }
                    if ($this.text() == 'SHOPPING LISTS' || $this.text() == 'DOCTORS' || $this.text() == 'HOSPITALS') {
                        $('#addToList').parent().addClass('d-none');
                    }

                    if ($this.text() == 'SHOPPING LISTS') {
                        $('#hiddenShoppingList').val('shoppinglist');
                    }
                }
            });

            $('.showListItems').on('click', function() {
                $('.showListItems').parent().removeClass('list-active');
                let $this = $(this);
                $this.parent().addClass('list-active');
                let id = $this.data('id');
                loadListItems(id);
            });

            $('.addToListFunction').on('click', function() {
                let $this = $(this);
                let items = [];

                let tab = $('.nav-pills .nav-item .active').text();

                if (tab == 'MEDICATIONS') {
                    $(".medication-check:checked").map((key, item) => {
                        items.push({
                            'type' : 'medication',
                            'id' : item.value
                        });
                    })
                }
                else if (tab == 'PROCEDURES') {
                    $(".procedure-check:checked").map((key, item) => {
                        items.push({
                            'type' : 'procedure',
                            'id' : item.value
                        });
                    })
                }

                let url = `{{ URL::to('/list/add-item') }}`;
                let data = {
                    _token: `{{ csrf_token() }}`,
                    items: items,
                    listId: $this.data('id')
                };

                $.post(url, data, function (res) {
                    if (res.message != undefined) {
                        toastr.success(res.message);
                    }
                }).always(function() {
                    loadListItems($this.data('id'));
                });

            })

            $('.nav-pills .nav-link').on('click', function() {
                let tabName = $(this).text();

                if (tabName == "SHOPPING LISTS") {
                    $('#addNewList').removeClass('d-none');
                    $('#addToList').addClass('d-none');
                }
                else {
                    $('#addToList').removeClass('d-none');
                    $('#addNewList').addClass('d-none');
                }

            });

            // $('#listTable').DataTable({
            //     searching: false,
            //     bLengthChange: false
            // });

            // $('table.list-items-table').DataTable({});


                $('.saved-selection').DataTable({
                    searching: false,
                    bLengthChange: false,
                    bInfo: false,
                    lengthMenu: [[5, 10, 25, 50, -1],[5, 10, 25, 50, "All"]],
                    "columns":[
                        {
                            "sortable": false
                        },
                        {
                            "sortable": true
                        },
                        {
                            "sortable": true
                        },
                        {
                            "sortable": true
                        },
                        {
                            "sortable": true
                        },
                        {
                            "sortable": true
                        }
                    ]
                });

                $('#flexCheckDefault').click(function(event) {
                    if(this.checked) {
                        // Iterate each checkbox
                        $(':checkbox').each(function() {
                            this.checked = true;
                            $(this).closest('tr').addClass("highlight");
                        });
                    } else {
                        $(':checkbox').each(function() {
                            this.checked = false;
                            $(this).closest('tr').removeClass("highlight");
                        });
                    }
                });

                $("input[type='checkbox']").on('change', function() {
                    if ($(this).is(":checked")) {
                        $(this).closest('tr').addClass("highlight");

                    } else {
                        $(this).closest('tr').removeClass("highlight");
                    }
                });


        });
        $(document).ready(function() {

            $(document).on('click', '.popup-close-btn', function() {
                $(".selection-panel").removeClass("popup-block").addClass("popup-none");
            });

      // add multiple select / deselect functionality
        $(".procedure-checkall #flexCheckDefault").click(function() {
            console.log(this.checked);
            $('.procedure-check').attr('checked', this.checked);
        });

        $(".hospital-checkall #flexCheckDefault").click(function() {
            console.log(this.checked);
            $('.hospital-check').attr('checked', this.checked);
        });

        $(".medication-checkall #flexCheckDefault").click(function() {
            console.log(this.checked);
            $('.medication-check').attr('checked', this.checked);
        });

        $(".shoppinglist-checkall #flexCheckDefault").click(function() {
            // console.log(this.checked);
            $('.shoppinglist-check').attr('checked', this.checked);
        });

        $(document).on('click', ".shoppinglistitem-checkall #flexCheckDefault", function() {
            // console.log(this.checked);
            $('.shoppinglistitem-check').attr('checked', this.checked);
        });

     // if all checkbox are selected, check the selectall checkbox  also

        $(".procedure-check").click(function() {
            if ($(".procedure-check").length == $(".procedure-check:checked").length) {
            $(".procedure-checkall").attr("checked", true);
                }
            else {
            $(".procedure-checkall").attr("checked", false);
                }
        });




         $(".doctor-checkall #flexCheckDefault").click(function() {
        $('.doctor-check').attr('checked', true);
         });
     // if all checkbox are selected, check the selectall checkbox  also

     $(".doctor-check").click(function() {
        if ($(".doctor-check").length == $(".doctor-check:checked").length) {
        $(".doctor-checkall #flexCheckDefault").attr("checked", "checked");
         }
        else {
        $(".doctor-checkall #flexCheckDefault").removeAttr("checked");
         }
         });
     });
    </script>
@endsection
