@extends('layout.app')

@section('content')
    <section class="bg-background clinic-page">
        <div class="container py-5">
            <div class="row cstm-margin">
                <div class="col-md-12 mb-2">
                    <a class="pull-right" href="{{ url()->previous() }}"><i class="fa fa-back"></i><i class="fa fa-arrow-left" aria-hidden="true"></i> Go Back</a>
                </div>
                <div class="col-md-9 col-lg-8 clinic-ipad">
                    <div class="card">
                        <div class="card-body pb-0">
                            <div class="row">
                                <div class="col-lg-1 col-md-2 pl-3 col-width">
                                    @if(isset($clinic['logo']) && $clinic['logo'])
                                        <img class="img-logo" src="{{$clinic['logo'] ? asset($clinic['logo']) : asset('html/assets/img/ellipse4.svg')}}" alt="">
                                    @else
                                        <div id="clinicLogo">{{hospitalInitials($clinic['name'] ?? '') }}</div>
                                    @endif
                                </div>
                                <div class="col-md-10 col-lg-8 width-col pl-3">
                                    <div class="card pt-2 pb-2">

                                        <div class="card-body pt-0 pl-2 pr-2 pb-0">

                                            <h3>{{ $clinic['name'] ?? '' }}</h3>
                                            <p><span>
                                                    <img class="image-width" src="{{asset('html/assets/img/clinic-location.svg')}}" alt="">
                                                </span> {{ $clinic['address'] ?? '' }}
                                            </p>
                                            <p><span><img class="image-width"
                                                          src="{{asset('html/assets/img/icon-phone.svg')}}"
                                                          alt=""></span> {{ $clinic['phone'] ?? '' }}
                                            </p>
                                            <p><span><img class="image-width"
                                                          src="{{asset('html/assets/img/icon-msg.svg')}}" alt=""></span>
                                                -- -- --</p>

                                        </div>
                                        <div class="card bg pt-2 pb-2 mobile-hide">

                                            <div class="card-body pt-0 ">
                                                <div class="row">
                                                    <div class="col-md-4 pl-2 pr-0 width-rate text-center">
                                                        <h2>{{ $clinic['rating'] ? number_format((float)$clinic['rating'], 1, '.', '') : '' }}</h2>
                                                        <p class="mb-0">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                @if((int)$clinic['rating'] >= $i)
                                                                    <img src="{{asset('html/assets/img/star.svg')}}" alt="">
                                                                @elseif((int)$clinic['rating'] <= $i)
                                                                    <img src="{{asset('html/assets/img/star-blank.svg')}}" alt="">
                                                                @endif
                                                            @endfor
                                                        </p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-3 pull-right desktop-hide">

                                    <div class="card bg pt-2 pb-2">

                                        <div class="card-body pt-0 ">
                                            <div class="text-center">
                                                <h2>{{ $clinic['rating'] ? number_format((float)$clinic['rating'], 1, '.', '') : '' }}</h2>
                                                <p class="mb-0">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if((int)$clinic['rating'] >= $i)
                                                            <img src="{{asset('html/assets/img/star.svg')}}" alt="">
                                                            @elseif((int)$clinic['rating'] <= $i)
                                                            <img src="{{asset('html/assets/img/star-blank.svg')}}" alt="">
                                                            @endif
                                                        @endfor
                                                </p>
                                            </div>
                                        </div>
                                        <div class="body-footer text-center">
                                            @if(auth()->check() && $like)
                                                @if($liked > 0)
                                                <a href="javascript:void(0)" class="item-fav text-danger" style="margin-top: -4px;" onclick="saveItem({{ $clinic['id'] }}, this, true, 'hospital');">
                                                    <i class="fa fa-heart fa-2x"></i>
                                                </a>
                                                @else
                                                <a href="javascript:void(0)" class="item-fav text-danger" style="margin-top: -4px;" onclick="saveItem({{ $clinic['id'] }}, this, false, 'hospital');">
                                                    <i class="fa fa-heart-o fa-2x"></i>
                                                </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card mt-3" id="tableCard">
                        <div class="row mt-4">
                            <div class="col-md-3 pr-0">
                                <h4 class="h-4 mt-3 mb-0 pl-4">Procedures</h4>
                            </div>
                            <div class="col-md-7 offset-md-2">
                                <div class="form-row">
                                    <div class="col-md-10 pl-4 pr-4">
                                        <div class="input-group procedure-style">
                                            <div class="procedure-form procedure-map-search bs-exampletwo">

                                                <input
                                                    type="text"
                                                    id="searchProcedure"
                                                    class="form-control search-menu border-0"
                                                    placeholder="Procedure's Name"
                                                />

                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group-append" onclick="searchProcedure()">
                                            <span class="input-group-text border-0 clinic-btn-search">
                                                <i class="fa fa-search" aria-hidden="true"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                           <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="table-responsive" id="pro-table">
                                        <table class="table procedure-table mb-0" style="width:100%;">
                                            <thead class="pro-table-thead">
                                            <tr>

                                                <th class="head-th">
                                                    <a href="javascript:void(0)" class="text-dark" id="sortProcedure">
                                                        Procedure
                                                        <i class="fa fa-sort"></i>
                                                    </a>
                                                </th>
                                                <th class="head-th border-left" style="width:152px;">
                                                    <a href="javascript:void(0)" class="text-dark" id="sortProcedurePrice">
                                                        Price <i class="fa fa-sort"></i>

                                                    </a>
                                                </th>
                                            </tr>
                                            </thead>
                                        </table>
                                        <div style="height: 500px; overflow: auto;" id="mywindow">
                                            <div id="evidenceTable">
                                                <table id="clinicProcedure" class="table table-striped procedures-table m-0">
                                                    <thead class="pro-table-thead d-none">
                                                    <tr>

                                                        <th class="head-th">Procedure</th>
                                                        <th class="head-th border-left" style="width:152px;">Price</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody id="procedureTableResult">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                  </div>
                                </div>
                           </div>
                        </div>
                    </div>

                    <div class="card mt-4 mobile-hide">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="h-4">Doctors ({{ is_array($doctors) ? count($doctors): 0 }})</h4>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h4 class="colr h-4"><a href="{{ url("clinic/doctors/list/".$clinic['id']) }}" class="bold-text">See All</a></h4>

                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-sm-12">
                                    <!--SIDEBAR SEARCH-->
                                    <div class="sidebar-search">
                                        <div class="d-flex">
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control search-menu border-0"
                                                    placeholder="Doctor's Name"
                                                />
                                                <div class="input-group-append">
                                                    <span class="input-group-text border-0">
                                                        <i class="fa fa-search" aria-hidden="true"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--SIDEBAR SEARCH-->
                                </div>

                            </div>

                            @if(is_array($doctors) > 0)
                                @foreach($doctors as $doctor)
                                    <div class="row mt-2 doctorslist pointer" onclick="openNav({{$doctor['id']}})">
                                        <div class="col-md-12">
                                            <div class="card bg-color">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            @if(isset($doctor['avatar']) && $doctor['avatar'] != '')
                                                                <img class="img-responsive" src="{{$doctor['avatar'] ? asset($doctor['avatar']) : asset('html/assets/img/nc.svg')}}" alt="">
                                                            @else
                                                                <div id="profileImage">{{explode(' ', $doctor['name'])[0][0]. explode(' ', $doctor['name'])[1][0] }}</div>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-6 pr-0 pl-0 mt-1">

                                                            <h4 class="h-4"><span class="drName">{{ $doctor['name'] ? $doctor['name'] : '-- -- --' }}</span></h4>
                                                             <p class="mb-0 paragraph specialities">{{ $doctor['specialities'] ? implode(', ',$doctor['specialities']) : '-- -- --' }}</p>

                                                            <small>{{ $doctor['experience'] ? $doctor['experience'].' of experience' : '-- -- --' }} </small>
                                                        </div>
                                                        <div class="col-md-3 pl-0 text-right">
                                                            <p class="colr">{{ $doctor['rating'] ? (int)$doctor['rating'] / 20 : 0 }}
                                                                <img src="{{asset('html/assets/img/star.svg')}}"
                                                                     alt=""></p>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                No, Doctor found.
                            @endif

                        </div>
                    </div>
                </div>
                <div class="col-md-4 desktop-hide">
                    <div class="card">
                        <div class="card-body clinic-doctor-list">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="h-4">Doctors ({{ is_array($doctors) ? count($doctors): 0 }})</h4>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h4 class="colr h-4"><a href="{{ url("clinic/doctors/list/".$clinic['id']) }}" class="bold-text">See All</a></h4>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-sm-12">
                                    <!--SIDEBAR SEARCH-->
                                    <div class="sidebar-search">
                                        <div class="d-flex">
                                            <form action="#" class="doc-proc-search-form">
                                            <div class="input-group">

                                                <div class="input-group-append ml-auto procedure-btn" onclick="searchDoctor()">
                                                    <span class="input-group-text border-0 pl-0 pr-1">
                                                        <i class="fa fa-search" aria-hidden="true"></i>
                                                    </span>
                                                </div>
                                                <div class="procedure-form procedure-map-search bs-exampletwo">
                                                    <input
                                                        autocomplete="off"
                                                        type="text"
                                                        id="searchDoctor"
                                                        class="form-control procedureSearch main-page-procedure-search search-menu tt-query cstm-input-height"
                                                        placeholder="Doctor's Name"
                                                    />
                                                </div>

                                                <div class="input-group-append ml-auto procedure-btn" onclick="searchDoctor()">
                                                    <span class="input-group-text bg-secondary text-light border-0 pl-0 pr-1">
                                                        <i class="fa fa-search ml-2 mr-2" aria-hidden="true"></i>
                                                    </span>
                                                </div>

                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!--SIDEBAR SEARCH-->
                                </div>

                            </div>

                            @if(is_array($doctors) > 0)
                                @foreach($doctors as $doctor)
                                        <div class="row mt-2 doctorslist pointer" onclick="openNav({{$doctor['id']}})">
                                            <div class="col-md-12">
                                                <div class="card bg-color">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                @if(isset($doctor['avatar']) && $doctor['avatar'] != '')
                                                                    <img class="img-responsive" src="{{$doctor['avatar'] ? asset($doctor['avatar']) : asset('html/assets/img/nc.svg')}}" alt="">
                                                                @else
                                                                    <div id="profileImage">{{explode(' ', $doctor['name'])[0][0]. explode(' ', $doctor['name'])[1][0] }}</div>
                                                                @endif
                                                            </div>
                                                            <div class="col-md-6 pl-0 pr-0 ">

                                                                <h4 class="h-4"><span class="drName">{{ $doctor['name'] ? $doctor['name'] : '-- -- --' }}</span></h4>
                                                                <p class="mb-0 paragraph specialities">{{ $doctor['specialities'] ? implode(', ',$doctor['specialities']) : '-- -- --' }}</p>

                                                                <small>{{ $doctor['experience'] ? $doctor['experience'].' of experience' : '-- -- --' }} </small>
                                                            </div>
                                                            <div class="col-md-3 pl-0 text-right">
                                                                <p class="colr">{{ $doctor['rating'] ? (int)$doctor['rating'] / 20 : 0 }}
                                                                    <img src="{{asset('html/assets/img/star.svg')}}"
                                                                         alt=""></p>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                @endforeach
                            @else
                                No, Doctor found.
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mobile-hide mt-2 d-none">
                <div class="col-md-9 col-lg-12 mt-2 text-center ml-auto mr-auto">
                    <button type="button" class="btn btn-primary btn-width">Schedule Appointment</button>
                </div>
            </div>
        </div>


        <div class="sidenav-popup">
            <div id="mySidenav" class="sidenav popup-none procedure-sidebar">
        </div>

        </div>
    </section>
@endsection

@section('script')

    <script>
        var cId = `{{ $clinic['id'] ?? '' }}`;
        var page = 0;
        var pName = 'asc';
        var pPrice = 'asc';
        @php
            $doctorNames = collect($doctors)->pluck('name');
        @endphp
        var doctorNames = @json($doctorNames);
        // console.log(doctorNames);

        getProcedures(cId, page);
        function getProcedures(clinicId, page) {

            $('#tableCard').addClass('intrnal-loader');
            $.get(`{{ URL::to('clinic/procedures') }}/${clinicId}/${page}`, function(res) {
                let rows = '';


                if(res.procedures.data != ''){
                    res.procedures.data.forEach(row => {
                        // console.log(row);
                        let likeBtn = '';

                        @if(auth()->check() && auth()->user()->hasRole('patient'))
                        if(row['liked'] > 0) {
                            likeBtn = `<a href="javascript:void(0)" title="Add to favourites" class="mr-3 proc-fav" style="margin-top: -4px;" onclick="saveProcedure(${row['id']}, this, true);">
                                <i class="fa fa-heart"></i>
                            </a>`;
                        }
                        else {
                            likeBtn = `<a href="javascript:void(0)" title="Add to favourites" class="mr-3 proc-fav" style="margin-top: -4px;" onclick="saveProcedure(${row['id']}, this, false);">
                                <i class="fa fa-heart-o"></i>
                            </a>`;
                        }
                        @endif

                        rows += `<tr class='procedureRow'>

                                        <td class='a'>${row['name']} &nbsp; ${likeBtn}</td>
                                        <td class="border-left text-right b" style="width:140px;">$ ${row['price'].toLocaleString()}</td>
                                    </tr>`;
                        });
                }else{
                    rows = `<tr class='procedureRow'><td colspan='2' class='text-center'>No procedure exist.</td></tr>`;
                }


                $('#procedureTableResult').append(rows);
                $('#tableCard').removeClass('intrnal-loader');

            })
        }

        $('#searchProcedure').keypress(function (e) {
            if (e.which == 13) {
                searchProcedure();
                return false;    //<---- Add this line
            }
        });

        function searchProcedure() {
            let query = $.trim($('#searchProcedure').val()).toLowerCase();

            $('#tableCard').addClass('intrnal-loader');
            let data = {
                clinicId: cId,
                _token: `{{ csrf_token() }}`,
                query: query
            };

            $.post(`{{ URL::to('clinic/procedures') }}`, data, function(res) {
                let rows = '';

                if(res.procedures.data != ''){
                    res.procedures.data.forEach(row => {
                        rows += `<tr class='procedureRow'>
                                        <td class='a'>${row['name']}</td>
                                        <td class="border-left text-right b" style="width:140px;">$ ${row['price'].toLocaleString()}</td>
                                    </tr>`;
                });
                }else{
                    rows = `<tr class='procedureRow'><td colspan='2' class='text-center'>No procedure exist.</td></tr>`;
                }

                $('#procedureTableResult').html(rows);
                $('#tableCard').removeClass('intrnal-loader');

            })
        }

        function sortTable(table, order, attr) {
            var asc   = order === 'asc',
                tbody = table.find('tbody');

            tbody.find('tr').sort(function(a, b) {
                if (asc) {
                    if (attr == 'b'){
                        return $(`td.${attr}:first`, a).text().localeCompare($(`td.${attr}:first`, b).text(), 'en', {numeric: true});
                    }

                    return $(`td.${attr}:first`, a).text().localeCompare($(`td.${attr}:first`, b).text());
                } else {
                    if (attr == 'b'){
                        return $(`td.${attr}:first`, b).text().localeCompare($(`td.${attr}:first`, a).text(), 'en', {numeric: true});
                    }

                    return $(`td.${attr}:first`, b).text().localeCompare($(`td.${attr}:first`, a).text());
                }
            }).appendTo(tbody);
        }

        var substringMatcher = function(strs) {
            return function findMatches(q, cb) {
                var matches, substringRegex;

                // an array that will be populated with substring matches
                matches = [];

                // regex used to determine if a string contains the substring `q`
                substrRegex = new RegExp(q, 'i');

                // iterate through the pool of strings and for any string that
                // contains the substring `q`, add it to the `matches` array
                $.each(strs, function(i, str) {
                if (substrRegex.test(str)) {
                    matches.push(str);
                }
                });

                cb(matches);
            };
        };

        $(document).ready(function() {

            $('#mywindow').on('scroll', function() {
                if($('#searchProcedure').val() == ''){
                    if($('#mywindow').scrollTop() + $('#mywindow').height() + 1 >= $('#evidenceTable').height() ){
                        page++;
                        getProcedures(cId, page);
                        return false;
                    }
                }
            });

            $('#searchDoctor').typeahead({
                hint: true,
                highlight: true,
                minLength: 1
            },
            {
                name: 'states',
                source: substringMatcher(doctorNames)
            });

            // procedure typeahead with remote query
            // remote url = clinic/procedures') }}/${clinicId}/${page}
            var procedure = new Bloodhound({
                datumTokenizer: Bloodhound.tokenizers.whitespace,
                queryTokenizer: Bloodhound.tokenizers.whitespace,
                // local: procedureData,

                remote: {
                    url: `{{URL::to('/')}}/clinic/procedures/${cId}#%QUERY`,
                    wildcard: '%QUERY',
                    transport: function (opts, onSuccess, onError) {
                        var url = opts.url.split("#")[0];
                        var query = opts.url.split("#")[1];
                        $.post({
                            url: url,
                            data: { _token: '{{csrf_token()}}', query: query },
                            success: onSuccessMethod,
                            error: onError,
                        });

                        function onSuccessMethod(response) {
                            onSuccess(response.procedures);
                        }
                    }
                }
            });
            $("#searchProcedure").typeahead(
                {
                    hint: true,
                    highlight: true /* Enable substring highlighting */,
                    minLength: 3 /* Specify minimum characters required for showing result */
                },
                {
                    name: "procedure",
                    source: procedure,
                    limit: Infinity,


                }
            );

            $('#sortProcedure').on('click', function () {
                if (pName == 'asc'){
                    sortTable($('#clinicProcedure'),'asc', 'a');
                    pName = 'desc';
                }
                else {
                    sortTable($('#clinicProcedure'),'desc', 'a');
                    pName = 'asc';
                }
            })

            $('#sortProcedurePrice').on('click', function () {
                console.log("clicked");

                if (pPrice == 'asc'){
                    sortTable($('#clinicProcedure'),'asc', 'b');
                    pPrice = 'desc';
                }
                else {
                    sortTable($('#clinicProcedure'),'desc', 'b');
                    pPrice = 'asc';
                }
            })

        } );
          function openNav() {

document.getElementById("Sidenav").style.width = "75%";
document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
}

function closeNav() {
document.getElementById("Sidenav").style.width = "0";
// document.getElementById("main").style.marginRight = "0";
document.body.style.backgroundColor = "white";
}
        $('.doc-proc-search-form').on('submit', function(e){
            e.preventDefault();
            searchDoctor();
        });

        function searchDoctor() {
            var query = $.trim($('#searchDoctor').val()).toLowerCase();
            $('div.doctorslist .drName').each(function(){
                var $this = $(this);
//                var speciality = $this.parents('.doctorslist').find('.specialities').text();
                if($this.text().toLowerCase().indexOf(query) === -1){
                    $this.closest('div.doctorslist').addClass('d-none');
                }else{
                    $this.closest('div.doctorslist').removeClass('d-none');
                }
            });
        }

//         function searchProcedure() {
//             var query = $.trim($('#searchProcedure').val()).toLowerCase();
//             $('tr.procedureRow .a').each(function(){
//                 var $this = $(this);
// //                var speciality = $this.parents('.doctorslist').find('.specialities').text();
//                 if($this.text().toLowerCase().indexOf(query) === -1){
//                     $this.closest('tr.procedureRow').addClass('d-none');
//                 }else{
//                     $this.closest('tr.procedureRow').removeClass('d-none');
//                 }
//             });
//         }

        $('.hospital-popup').on('click', function() {
            $('#mySidenav').html('<p class="text-center">Loading...</p>');
            $('body').addClass('loader');
            var procedureID = $(this).data('id');
            $.ajax({
                /* the route pointing to the post function */
                url: "{{ url('procedures-details') }}/"+procedureID,
                type: 'GET',
                dataType: 'JSON',
                success: function (response) {
                    $('body').removeClass('loader');
                    if(response.status == false){
                        $('#mySidenav').html(response.message);
                    }

                    $('#mySidenav').html(response.data);
                },
                complete: function (response) {
                    $('body').removeClass('loader');
                }
            });

            document.getElementById("mySidenav").style.width = "450px";
            document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
            $('#mySidenav').removeClass("popup-none").addClass("popup-block ");


        });

        $(document).on('click','.popup-close-btn', function() {
            document.getElementById("mySidenav").style.width = "0";
            document.body.style.backgroundColor = "white";
            $('#mySidenav').addClass("popup-none").removeClass("popup-block");
        });

        const searchFocus = document.getElementById('search-focus');
        const keys = [
            {keyCode: 'AltLeft', isTriggered: false},
            {keyCode: 'ControlLeft', isTriggered: false},
        ];

        window.addEventListener('keydown', (e) => {
            keys.forEach((obj) => {
                if (obj.keyCode === e.code) {
                    obj.isTriggered = true;
                }
            });

            const shortcutTriggered = keys.filter((obj) => obj.isTriggered).length === keys.length;

            if (shortcutTriggered) {
                searchFocus.focus();
            }
        });

        window.addEventListener('keyup', (e) => {
            keys.forEach((obj) => {
                if (obj.keyCode === e.code) {
                    obj.isTriggered = false;
                }
            });
        });


        function openNav(doctor_id) {
            $('#mySidenav').html('<p class="text-center">Loading...</p>');
            $('body').addClass('loader');
            $.ajax({
                /* the route pointing to the post function */
                url: "{{ url('clinic-doctor-popup') }}/"+doctor_id,
                type: 'GET',
                dataType: 'JSON',
                success: function (response) {
                    $('body').removeClass('loader');
                    if(response.status == false){
                        $('#mySidenav').html(response.message);
                    }

                    $('#mySidenav').html(response.data);
                },
                complete: function (response) {
                    $('body').removeClass('loader');
                }
            });

            document.getElementById("mySidenav").style.width = "400px";
            document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
            $('#mySidenav').removeClass("popup-block").addClass("popup-block");

        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
            document.body.style.backgroundColor = "white";
            $('#mySidenav').addClass("popup-block").removeClass("popup-block");
        }

    </script>
@endsection
