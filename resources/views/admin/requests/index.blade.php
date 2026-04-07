@extends('admin.layout')

@section('title', 'Request Listing - All Tickets')

@push('style')
<style>
    .assign-ticket {
        padding:3px;
        margin-right: 10px;
        font-size: 12px;
    }
</style>
@endpush

@section('content')
<section class="tickets-bg">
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
        <div class="row">
            <div class="col-md-12 bg-white rounded pl-4 mb-200" id="tableCard">
                <div class="row">
                    <div class="col-md-12 col-lg-12">
                        <div class="row">
                            <div class="col-md-8 tbl-head">All Requests</div>
                            <div class="col-md-4 tbl-right-data">
                                <div class="form-row">
                                    <div class="col-md-12 pl-4 pr-4">
                                        <div class="input-group">
                                            <input
                                                type="text"
                                                id="searchTicket"
                                                class="form-control search-menu border-0"
                                                placeholder="Patient Name OR Ticket ID"
                                            />
                                            <div class="input-group-append" onclick="searchTicket()">
                                                <span class="input-group-text border-0">
                                                    <i class="fa fa-search" aria-hidden="true"></i>
                                                </span>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                {{-- <img src="{{ asset('html/assets/img/sort.svg') }}" class="mr-2" /><span class="mr-4 sort" onclick="javascript: SortTable(0, 'T');">Sort</span> --}}
                                {{--<img src="{{ asset('html/assets/img/datatable-filter.svg') }}" class="mr-2"/><span>Filter</span>--}}
                            </div>
                        </div>
                        <table id="mytablex" class="table ticket-table mt-5 mb-0">
                            <thead>
                            <tr class="row">
                                <th class="col-md-1" scope="id">
                                    <a href="javascript:void(0)" class="text-dark" id="sortId">
                                        ID
                                        <i class="fa fa-sort"></i>
                                    </a>
                                </th>
                                <th class="col-md-3" scope="requestdetail">
                                    <a href="javascript:void(0)" class="text-dark" id="sortRequestDetails">
                                        Request details
                                        <i class="fa fa-sort"></i>
                                    </a>
                                </th>
                                <th class="col" scope="patientname">
                                    <a href="javascript:void(0)" class="text-dark" id="sortPatientName">
                                        Patient Name
                                        <i class="fa fa-sort"></i>
                                    </a>
                                </th>
                                <th class="col-md-1" scope="date">
                                    <a href="javascript:void(0)" class="text-dark" id="sortDate">
                                        Date
                                        <i class="fa fa-sort"></i>
                                    </a>
                                </th>
                                <th class="col-md-2" scope="request">
                                    <a href="javascript:void(0)" class="text-dark" id="sortRequest">
                                        Request
                                        <i class="fa fa-sort"></i>
                                    </a>
                                </th>
                                <th class="col-md-1" scope="status">
                                    <a href="javascript:void(0)" class="text-dark" id="sortStatus">
                                        Status
                                        <i class="fa fa-sort"></i>
                                    </a>
                                </th>
                                <th class="col" scope="priority">
                                    <a href="javascript:void(0)" class="text-dark" id="sortPriority">
                                        Priority
                                        <i class="fa fa-sort"></i>
                                    </a>
                                </th>
                                <th class="col" scope="action">
                                    Action
                                </th>
                            </tr>
                            </thead>

                        </table>
                        <div style="height: 500px; overflow-y: auto; overflow-x: hidden;" id="mywindow">
                            <div id="evidenceTable">
                                <table id="ticketTable" class="table table-striped procedures-table m-0">

                                    <tbody id="ticketsTableResult">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
</div>

<!-- Modal -->
<div class="modal fade bd-example-modal-lg" id="seeDetailModel" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog cstm-card modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detailed Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <ul class="detail-list">

                    <li class="clearfix">
                        <strong class="title">TicketID</strong>
                        <span class="cont" id="tId">29</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Request Detail</strong>
                        <span class="cont" id="tType">24058, Belgium, Brussels, Liutte 27, BE</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Patient Name</strong>
                        <span class="cont" id="tPatientName">robertsmith@company.com</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Patient Phone number</strong>
                        <span class="cont" id="tPhoneNumber">+1 256 254 84 56</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Ticket Status</strong>
                        <span class="cont" id="tStatus">till March 25, 2018</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Ticket Priority</strong>
                        <span class="cont" id="tPriorty">till March 25, 2018</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Ticket Assigned By Admin</strong>
                        <span class="cont" id="tAssignedBy">....</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Ticket Assigned to Agent</strong>
                        <span class="cont" id="tAssignedTo">...</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">ticket attached files </strong>
                        <span class="cont" id="tFiles">...</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Timestamps</strong>
                        <span class="cont" id="tTimestamps">March 25, 2018</span>
                    </li>
                    <li class="clearfix">
                        <strong class="title">Comment</strong>
                        <span class="cont" id="tComment"></span>
                    </li>

                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="priortyModel" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog cstm-card" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Response</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ URL::to(routeDecider().'/help-hotline/update') }}" method="post">
                    <input type="hidden" name="queryId" id="queryId" required>
                    @csrf
                    <div class="form-group cstm-form-group col-md-12">

                        <select class="user-custom-select form-control" id="status" name="status" oninvalid="this.setCustomValidity('Please, select the status')" required>
                            <option value="3">Pending</option>
                            <option value="1">Completed</option>
                        </select>
                        <label class="text-label">Status</label>
                    </div>


                    <div class="form-group cstm-form-group col-md-12">

                                <select class="user-custom-select form-control" id="priorty" name="priorty" oninvalid="this.setCustomValidity('Please, select the priorty')" required>
                                    <option value="1">High</option>
                                    <option value="3">Low</option>
                                    <option value="2">Normal</option>
                                </select>
                                <label class="text-label">Priorty</label>
                            </div>

                        <div class="form-group cstm-form-group col-md-12">

                            <textarea type="text" class="form-control cstm-control" id="notes" name="notes" placeholder="Your Comment" ></textarea>
                            <label class="text-label">Comment</label>
                        </div>
                    <button style="float: right;" type="submit" class="btn btn-sign-in mt-3">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="assignModel" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Ticket</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
            </div>
            <div class="modal-body">
                <form action="{{ URL::to(routeDecider().'/help-hotline/assigned') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="hqId">
                    <div class="form-row">
                        <div class="form-group cstm-form-group col-md-12">

                            <select name="agentId" class="custom-select user-custom-select form-control">
                                @foreach($agents as $agent)
                                <option value="{{ $agent->id }}">
                                    {{ $agent->first_name . ' ' . $agent->last_name }}
                                </option>
                                @endforeach
                            </select>
                            <label>Agents</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Assign
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>



</section>

@endsection
@section('script')

    <script>
        var bUrl = `{{ URL::to('/') }}`;
        var ticketUrl = `{{ URL::to(routeDecider().'/help-hotline/ajax?page=') }}`;
        var searchTickets = `{{ URL::to(routeDecider().'/help-hotline/ajax/search') }}`;
        var csrf = `{{ csrf_token() }}`;
        var ticketAction = false;
        var assigned = false;

        @if(auth()->user()->hasRole('administrator'))
        ticketAction = true;
        @endif



    </script>
    <script src="{{ URL::to('js/tickets.js') }}"></script>

    <script>
        function seeDetailModal(id) {

            $.get(`{{ URL::to(routeDecider().'/help-hotline/find/${id}') }}`, function(hq) {

                console.log(hq);

                $('#tId').text('#TK'+uIdGen(hq.id));
                $('#tPatientName').text((hq.user.first_name || '') + ' ' + (hq.user.last_name || ''));
                $('#tPhoneNumber').text(hq.phone_number);

                let type = 'Others';

                if(hq.type == 0)
                    type = 'Question about my medical bill';
                else if(hq.type == 1)
                    type = 'Procedure Questions';
                else if(hq.type == 2)
                    type = 'Schedule Appointment';

                let assignedBy = assignedTo = 'N/A';
                if (hq.assigned_by != undefined)
                    assignedBy = hq.assigned_by.first_name;

                if (hq.assigned_to != undefined)
                    assignedTo = hq.assigned_to.first_name;

                let status = 'Pending';
                if (hq.status == 1)
                    status = 'Completed';
                else if (hq.status == 2)
                    status = 'Rejected';
                else if (hq.status == 3)
                    status = 'Accepted & Pending';

                let priorty = '';
                if (hq.priorty == undefined)
                    priorty = 'N/A';
                else if (hq.priorty == 1)
                    priorty = '<div class="col-md-6"><span class="priority-span high">high</span></div>';
                else if (hq.priorty == 2)
                    priorty = '<div class="col-md-6"><span class="priority-span normal">normal</span></div>';
                else if (hq.priorty == 3)
                    priorty = '<div class="col-md-6"><span class="priority-span low">low</span></div>';

                let tFiles = '';

                if (hq.files != undefined) {
                    hq.files.forEach(file => {
                        tFiles += `<a href="${bUrl}${file.path}">${file.name}</a> &bull;`;
                    })
                }

                $('#tType').text(type);
                $('#tAssignedBy').text(assignedBy);
                $('#tAssignedTo').text(assignedTo);
                $('#tTimestamps').text(hq.created_at);
                $('#tStatus').text(status);
                $('#tPriorty').html(priorty);
                $('#tFiles').html(tFiles);
                $('#tComment').text(hq.notes);

                $('#seeDetailModel').modal('show');

            });


        }


        var TableIDvalue = "ticketTable";
        var TableLastSortedColumn = -1;

        function SortTable() {
            var sortColumn = parseInt(arguments[0]);
            var type = arguments.length > 1 ? arguments[1] : 'T';
            var dateformat = arguments.length > 2 ? arguments[2] : '';
            var table = document.getElementById(TableIDvalue);
            var tbody = table.getElementsByTagName("tbody")[0];
            var rows = tbody.getElementsByTagName("tr");

            var arrayOfRows = new Array();

            type = type.toUpperCase();

            dateformat = dateformat.toLowerCase();

            for (var i = 0, len = rows.length; i < len; i++) {
                arrayOfRows[i] = new Object;
                arrayOfRows[i].oldIndex = i;
                var celltext = rows[i].getElementsByTagName("td")[sortColumn].innerHTML.replace(/<[^>]*>/g, "");
                if (type == 'D') {
                    arrayOfRows[i].value = GetDateSortingKey(dateformat, celltext);
                } else {
                    var re = type == "N" ? /[^\.\-\+\d]/g : /[^a-zA-Z0-9]/g;
                    arrayOfRows[i].value = celltext.replace(re, "").substr(0, 25).toLowerCase();
                }
            }

            if (sortColumn == TableLastSortedColumn) {
                arrayOfRows.reverse();
            } else {
                TableLastSortedColumn = sortColumn;
                switch (type) {
                    case "N":
                        arrayOfRows.sort(CompareRowOfNumbers);
                        break;
                    case "D":
                        arrayOfRows.sort(CompareRowOfNumbers);
                        break;
                    default:
                        arrayOfRows.sort(CompareRowOfText);
                }
            }
            var newTableBody = document.createElement("tbody");

            for (var i = 0, len = arrayOfRows.length; i < len; i++) {
                newTableBody.appendChild(rows[arrayOfRows[i].oldIndex].cloneNode(true));
            }
            table.replaceChild(newTableBody, tbody);
        }

        function CompareRowOfText(a, b) {
            var aval = a.value;
            var bval = b.value;
            return (aval == bval ? 0 : (aval > bval ? 1 : -1));
        }
    </script>
@endsection
