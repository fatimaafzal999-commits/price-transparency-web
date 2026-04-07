@extends('layout.app')

@push('style')
<link rel="stylesheet" href="{{asset('html/assets/css/mobile-responsive.css')}}">
@endpush


@section('content')
<!--START OF PAGE CONTENT-->

<section class="login-bg">
    <div class="container pt-10">
        <div class="row">
            <div class="col-md-9 ml-auto mr-auto">
                <div>
                    <h1 class="search-head">
                        Get the best care <span class="pills-mobileview">at the most affordable price!</span>
                    </h1>
                    <p class="search-text">
                        Find top providers in your area and estimate your cost of care
                        by using one of the options below
                    </p>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-11 ml-auto mr-auto bg-white py-5 rounded pl-4">
                <div class="row">
                    <div class="col-md-12 col-lg-12">
                        <div class="tab">
                            <ul class="nav nav-pills nav-fill justify-content-center" id="pills-tab" role="tablist">
                                <li class="nav-item mb-2" role="presentation">
                                    <a aria-controls="pills-home" aria-selected="true" class="nav-link active btn btn-procedure cstm-input-height mr-2" data-toggle="pill" href="#swab-testing" id="pills-home-tab " role="tab"><span class="pills-mobileview">Search for a</span> Doctor</a>
                                </li>
                                <li class="nav-item mb-2 cstm-input-height" role="presentation">
                                    <a aria-controls="pills-profile" aria-selected="false" class="nav-link btn btn-procedure cstm-input-height mr-2" data-toggle="pill" href="#antibody-testing" id="pills-profile-tab" role="tab"><span class="pills-mobileview">Search for a</span> Procedure</a>
                                </li>
                                <li class="nav-item cstm-input-height" role="presentation">
                                    <a aria-controls="pills-profile" aria-selected="false" class="nav-link btn btn-procedure cstm-input-height mr-2" data-toggle="pill" href="#hospital-testing" id="pills-profile-tab" role="tab"><span class="pills-mobileview">Search for a</span> Hospital</a>
                                </li>
                                <li class="nav-item cstm-input-height" role="presentation">
                                    <a aria-controls="pills-profile" aria-selected="false" class="nav-link btn btn-procedure cstm-input-height mr-2" data-toggle="pill" href="#medication-tab" id="pills-medication-tab" role="tab"><span class="pills-mobileview">Search for a</span> Medication</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div class="tab-content singup_center" id="pills-tabContent">
                            <div aria-labelledby="pills-home-tab" class="tab-pane fade show active" id="swab-testing" role="tabpanel">
                                <div class="row m-0">
                                    <form action="{{ url('search') }}" method="GET" class="form w-100" id="doctor_form">
                                        <div class="search-field-area d-flex">
                                            <div class="col-md-4 col-12 col-lg-4 pl-0">
                                                <div class="bs-example" >
                                                    <input
                                                            autocomplete="on"
                                                            class="typeahead tt-query w-100 pl-5 cstm-input-height"
                                                            spellcheck="false"
                                                            type="text"
                                                            name="location"
                                                            placeholder="City, State, Zip Code"
                                                            required
                                                    />
                                                    <input type="hidden" name="zip" value="">
                                                    <input type="hidden" name="state" value="">
                                                    <input type="hidden" name="city" value="">
                                                    <input type="hidden" name="type" value="doctor">
                                                    <img
                                                            alt=""
                                                            class="typeheadlocationicon"
                                                            src="{{ asset('html/assets/img/frame.svg') }}"/>
                                                    <img
                                                            alt=""
                                                            class="vector-image"
                                                            src="{{ asset('html/assets/img/vector.png') }}"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12 col-lg-6 pl-0">
                                                <div class="bs-exampletwo">
                                                    <input
                                                            autocomplete="off"
                                                            class="tt-query cstm-input-width cstm-input-height w-100"
                                                            placeholder="Doctor's name or speciality"
                                                            spellcheck="false"
                                                            type="text"
                                                            name="doctor-search"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-2 pl-0 pr-2">
                                                <button type="submit" class="btn btn-search cstm-input-height w-100">Search</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- active code below to function 2nd tab -->
                            <div aria-labelledby="pills-profile-tab" class="tab-pane fade" id="antibody-testing" role="tabpanel">
                                <div class="row m-0">
                                    <form action="{{ url('search') }}" method="GET" class="form w-100" id="procedure_form">
                                    <div class="search-field-area d-flex">
                                        <div class="col-md-4 pl-0">
                                            <div class="bs-example">
                                                <input
                                                        autocomplete="on"
                                                        class="procedure_location typeahead tt-query w-100 pl-5 cstm-input-height"
                                                        spellcheck="false"
                                                        type="text"
                                                        placeholder="City, State, Zip Code"
                                                        name="location" required

                                                />
                                                <input type="hidden" name="type" value="procedure">
                                                <input type="hidden" name="zip" value="">
                                                <input type="hidden" name="state" value="">
                                                <input type="hidden" name="city" value="">
                                                <img
                                                        alt=""
                                                        class="typeheadlocationicon"
                                                        src="{{ asset('html/assets/img/frame.svg') }}"
                                                />
                                                <img
                                                        alt=""
                                                        class="vector-image"
                                                        src="{{ asset('html/assets/img/vector.png') }}"
                                                />
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 col-lg-6 pl-0">
                                            <div class="bs-exampletwo">
                                                <input
                                                    autocomplete="off"
                                                    class="procedureSearch tt-query cstm-input-width cstm-input-height w-100"
                                                    placeholder="Procedure's name"
                                                    spellcheck="false"
                                                    type="text"
                                                    id="procedureSearch"
                                                    name="procedure-search"
                                                    list="procedureSearchDataList"
                                                />
                                                <datalist id="procedureSearchDataList"></datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pl-0 pr-2">
                                            <button type="submit" class="btn btn-search cstm-input-height w-100">Search</button>
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            </div>

                            <!-- active code below to function 2nd tab -->
                            <div aria-labelledby="pills-profile-tab" class="tab-pane fade" id="hospital-testing" role="tabpanel">
                                <div class="row m-0">
                                    <form action="{{ url('search') }}" method="GET" class="form w-100" id="procedure_form">
                                    <div class="search-field-area d-flex">
                                        <div class="col-md-4 pl-0">
                                            <div class="bs-example">
                                                <input
                                                        autocomplete="on"
                                                        class="hospital_location typeahead tt-query w-100 pl-5 cstm-input-height"
                                                        spellcheck="false"
                                                        type="text"
                                                        placeholder="City, State, Zip Code"
                                                        name="location" required

                                                />
                                                <input type="hidden" name="type" value="hospital">
                                                <input type="hidden" name="zip" class="hospitalZip" value="">
                                                <input type="hidden" name="state" class="hospitalState" value="">
                                                <input type="hidden" name="city" class="hospitalCity" value="">
                                                <img
                                                        alt=""
                                                        class="typeheadlocationicon"
                                                        src="{{ asset('html/assets/img/frame.svg') }}"
                                                />
                                                <img
                                                        alt=""
                                                        class="vector-image"
                                                        src="{{ asset('html/assets/img/vector.png') }}"
                                                />
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12 col-lg-6 pl-0">
                                            <div class="bs-exampletwo">
                                                <input
                                                    autocomplete="off"
                                                    class="hospitalSearch tt-query cstm-input-width cstm-input-height w-100"
                                                    placeholder="Hospital's name"
                                                    spellcheck="false"
                                                    type="text"
                                                    id="hospitalSearch"
                                                    name="hospitalSearch"
                                                    list="hospitalSearchDataList"
                                                />
                                                <datalist id="hospitalSearchDataList"></datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pl-0 pr-2">
                                            <button type="submit" class="btn btn-search cstm-input-height w-100">Search</button>
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            </div>

                            <!-- active code below to function 4th tab -->
                            <div aria-labelledby="pills-medication-tab" class="tab-pane fade" id="medication-tab" role="tabpanel">
                                <div class="row m-0">
                                    <form action="{{ url('search') }}" method="GET" class="form w-100" id="procedure_form">
                                    <div class="search-field-area d-flex">
                                        
                                        <div class="col-md-10 col-12 col-lg-10 pl-0">
                                            <div class="bs-exampletwo">
                                                <input
                                                            class="tt-query w-100 pl-5 cstm-input-height"
                                                            type="hidden"
                                                            name="location"
                                                            value="Mountain View, CA, 94040"
                                                            required
                                                    />
                                                    <input type="hidden" name="zip" value="94040">
                                                    <input type="hidden" name="state" value="CA">
                                                    <input type="hidden" name="city" value="Mountain View">
                                                <input type="hidden" name="type" value="medication">
                                                <input
                                                    autocomplete="off"
                                                    class="medicationSearch tt-query cstm-input-width cstm-input-height w-100"
                                                    placeholder="Medication's name"
                                                    spellcheck="false"
                                                    type="text"
                                                    id="medicationSearch"
                                                    name="medicationSearch"
                                                    list="medicationSearchDataList"
                                                />
                                                <datalist id="medicationSearchDataList"></datalist>
                                            </div>
                                        </div>
                                        <div class="col-md-2 pl-0 pr-2">
                                            <button type="submit" class="btn btn-search cstm-input-height w-100">Search</button>
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-9 ml-auto mr-auto mt-5 text-center">
                <div>
                    <p class="search-text procedure-text-mobile-view">
                        You may also search for a procedure by category:
                    </p>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-md-11 ml-auto mr-auto bg-white py-5 rounded ">
                    <div class="show-def-data">
                        <div class="row">
                    <div class="col-md-12 col-lg-12 ml-auto mr-auto">
                        <div class="row justify-content-start flex-mob-view">
                            @foreach ($categories as $category)
                                <div class="col-md-3 nav-item equal-width-data mb-3" role="presentation">
                                    <a aria-controls="" aria-selected="true" class="nav-link active btn btn-procedure cstm-input-height thisToHideDef" data-toggle="pill" href="javascript:void(0)" data-id="{{ $category['id'] }}" role="tab"> 
                                        {{ $category['category_name'] ?? '' }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
            </div>



            <div class="show-next-data">
                        <div class="row">
                    <div class="col-md-12 col-lg-12 ml-auto mr-auto back-parent">
                        <div class="back-btn" style="display: none;">
                            <a href="javascript:void(0)"><i class="fa fa-chevron-left" aria-hidden="true"></i> BACK</a>
                        </div>
                        <div class="row justify-content-start flex-mob-view" id="categorySubChilds">
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="show-table-data" style="display: none;">
                <div class="back-btn-table">
                            <a href="javascript:void(0)"><i class="fa fa-chevron-left" aria-hidden="true"></i> BACK</a>
                        </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                    <thead>
                        <tr class="pro-heading">
                        <th scope="col" class="text-center ">
                            <span id="subChildCatName"></span> 
                            <span class="table-right-icon"> 
                            <i class="fa fa-ellipsis-v fa-lg" aria-hidden="true"></i>
                            </span>
                            <span class="table-right-icon-filter"> 
                            <i class="fa fa-filter fa-lg" aria-hidden="true"></i>
                            </span>
                        </th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <tr>
                        <td>Excision of Cardiac Tumor</td>
                        </tr>
                        <tr>
                        <td>Inplantation of Defibrillator</td>
                        </tr>
                        <tr>
                        <td>etc</td>
                        </tr>
                        <tr>
                        <td>etc</td>
                        </tr>
                        <tr>
                        <td>etc</td>
                        </tr>
                    </tbody>
                    </table>
                </div>
            </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade stateinputmodal" id="stateinputmodal" tabindex="-1" aria-labelledby="stateinputmodal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="location-section close" data-dismiss="modal" aria-label="Close">
                        <p class="back"><span><img src="{{asset('html/assets/img/arrow-left.svg')}}" alt=""> Back</span></p>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="search-field-area d-flex">
                            <div class="col-md-4 stateinput-mobile stateinput-mobile-hide">
                                <div class="bs-example">
                                    <input autocomplete="on" class="typeahead tt-query w-100 pl-5 cstm-input-height" onchange="getSelectedLocation()" spellcheck="false" type="text" id="stateinputmobile" />
                                    <img alt="" class="typeheadlocationicon" src="{{ asset('html/assets/img/frame.svg') }}" />
                                    <img alt="" class="vector-image" src="{{ asset('html/assets/img/vector.png') }}" />
                                </div>
                                <a class="btn btn-use-my-location">
                                    <img src="{{asset('html/assets/img/find-location.svg')}}" alt=""> Use My Current Location
                                </a>
                            </div>
                            <div class="col-md-6 col-12 col-lg-6">
                                <div class="bs-exampletwo doctorname-mobile doctor-name-hide">
                                    <input autocomplete="off" class="typeaheadtwo tt-query cstm-input-width cstm-input-height" placeholder="Doctor's name or speciality" spellcheck="false" type="text" id="doctor-speciality-mobile" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade procedureinputmodal" id="procedureinputmodal" tabindex="-1" aria-labelledby="stateinputmodal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="location-section close" data-dismiss="modal" aria-label="Close">
                        <p class="back"><span><img src="{{asset('html/assets/img/arrow-left.svg')}}" alt=""> Back</span></p>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="search-field-area d-flex">
                            <div class="col-md-4 procedureinput-mobile procedureinput-mobile-hide">
                                <div class="bs-example">
                                    <input autocomplete="on" class="typeahead tt-query w-100 pl-5 cstm-input-height" spellcheck="false" type="text" id="procedure-stateinputmobile" />
                                    <img alt="" class="typeheadlocationicon" src="{{ asset('html/assets/img/frame.svg') }}" />
                                    <img alt="" class="vector-image" src="{{ asset('html/assets/img/vector.png') }}" />
                                </div>
                                <a class="btn btn-use-my-location">
                                    <img src="{{asset('html/assets/img/find-location.svg')}}" alt=""> Use My Current Location
                                </a>
                            </div>
                            <div class="col-md-6 col-12 col-lg-6">
                                <div class="bs-exampletwo procedure-name-mobile procedure-name-hide">
                                    <input autocomplete="off" class="typeaheadtwo tt-query cstm-input-width cstm-input-height" placeholder="Procedure's name" spellcheck="false" type="text" id="procedure-speciality-mobile" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!--END OF PAGE CONTENT-->
@endsection


@section('script')
<script>
    $(".bs-example span").css('width', '100%', console.log("hi"));
    var baseUrl = `{{ URL::to('/') }}`;
    var appToken = `{{ csrf_token() }}`;
    var subChildCategories = [];

    function stripHtml(html)
    {
        let tmp = document.createElement("DIV");
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || "";
    }

    function categorySubChild(category)
    {
        return `<div class="equal-width-data col-md-3 mb-3">
                    <a title="${category['category_name']}" aria-controls="" aria-selected="true" class="nav-link btn btn-procedure cstm-input-height thisToHide show-next-data-sub text-ellipsis" data-toggle="pill" href="javascript:void(0)" data-id="${category['id']}" role="tab">
                        ${category['category_name']}
                    </a>
                </div>`;
    }


    function titleCase(str) {
        var splitStr = str.toLowerCase().split(' ');
        for (var i = 0; i < splitStr.length; i++) {
            // You do not need to check if i is larger than splitStr length, as your for does that for you
            // Assign it back to the array
            splitStr[i] = splitStr[i].charAt(0).toUpperCase() + splitStr[i].substring(1);
        }
        // Directly return the joined string
        return splitStr.join(' ');
    }

    $(document).ready(function() {

        @if($errors->any())
            @foreach($errors->all() as $error)
            toastr.error(`{{$error}}`);
            @endforeach
        @endif

        // Defining the local dataset
        $("#doctor_form").validate({
            rules: {
                // procedureSearch: "required",
                location: {
                    required: true,
                    minlength: 8
                },

            },
            messages: {

                location: {
                    required: function() {
                        toastr.options = {
                            "closeButton": true,
                            "preventDuplicates": true,
                        }
                        toastr.error("City, State, Zip Code is required");
                    },
                    minlength: function() {
                        toastr.options = {
                            "closeButton": true,
                            "preventDuplicates": true,
                        }
                        toastr.error("Please select from list or write zip code with specific format e.g zip code,state code");
                    },
                    // minlength: "Please select from list or write zip code with specific format e.g zip code,state code"
                },

            },

            submitHandler: function(form) {
   //                    form.submit();
            }

        });



        $('#procedureSearch').bind("typeahead:selected", function () {
            let $this = $(this);
            console.log($this);
            $(".procedureSearch").typeahead('val', stripHtml($this.val()))
        });

        // $('#procedureSearch').bind("typeahead", function () {
        //     let $this = $(this);
        //     console.log($this.val());
        //     $("#procedureSearch").val(stripHtml($this.val()))
        // });





        // $('#procedureSearch').on("keyup", function () {

        //     let $this = $(this);
        //     console.log($this.val());

        //     $("#procedureSearch").attr('placeholder',stripHtml($this.val()))
        // });

        $("#procedure_form").validate({
            rules: {
                // procedureSearch: "required",
                location: {
                    required: true,
                    minlength: 8
                },

            },
            messages: {

                location: {
                    required: function() {
                        toastr.options = {
                            "closeButton": true,
                            "preventDuplicates": true,
                        }
                        toastr.error("City, State, Zip Code is required");
                    },
                    minlength: function() {
                        toastr.options = {
                            "closeButton": true,
                            "preventDuplicates": true,
                        }
                        toastr.error("Please select from list or write zip code with specific format e.g zip code,state code");
                    },
                    // minlength: "Please select from list or write zip code with specific format e.g zip code,state code"
                },

            },

            submitHandler: function(form) {

//                form.submit();
            }

        });

        $('#procedureSearch').bind("typeahead:selected", function () {
            let $this = $(this);
            // console.log($this);
            $(".procedureSearch").typeahead('val', stripHtml($this.val()))
        });


        $('#hospitalSearch').bind("typeahead:selected", function () {
            let $this = $(this);
            let result = $this.val().split(',');
            $('.hospital_location').typeahead('val', `${titleCase(result[3].toLowerCase())},${result[2]}, ${result[1].trim()}`);

            $('.hospitalZip').val(result[1].trim());
            $('.hospitalState').val(result[2].trim());
            $('.hospitalCity').val(result[3].trim());
            $(".hospitalSearch").typeahead('val', result[0].trim());
        });


        $(".form").on('submit',function( e ) {
            e.preventDefault();

            if ($(this).find('input[name="type"]').val() != 'medication') {
                if ($(this).find('.typeahead').next().val()) {
                    var row = $(this).find('.typeahead').next().val();
                    row = row.split(', ');
                    $(this).find('input[name="zip"]').val(row[2]);
                    $(this).find('input[name="state"]').val(row[1]);
                    $(this).find('input[name="city"]').val(row[0]);
                    e.currentTarget.submit();
                }else{
                    toastr.error("City, State, Zip Code is required");
                }
            }
            else {
                e.currentTarget.submit();
            }
            
        });


        $(document).on("click", ".typeheadlocationicon", function () {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                x.innerHTML = "Geolocation is not supported by this browser.";
            }
        });
        function showPosition(position) {
            console.log(position.coords.longitude, position.coords.latitude);
            getCurrentLocationInfo(position.coords.longitude, position.coords.latitude);
        }
        function getCurrentLocationInfo(long,lat) {
            var urlStr = "https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=" +lat +"&longitude="+long +"&localityLanguage=en";
                $.ajax({
                url: urlStr,
                type: "GET",
                dataType: 'JSON',
                success:function(response) {
                     console.log('response:', response.postcode);
                    $.getJSON('{{asset("zip_code_database.json")}}', function (data) {
                        console.log(data);
                        let location = data.filter(item => item.zip == response.postcode );
                        console.log(location[0].zip,location[0].state_id);
                        var input = $(".typeahead");
                        input.val(location[0].zip +"," + location[0].state_id);

                        {{--$.ajax({--}}
                            {{--url:'{{url('search')}}',--}}
                                {{--type: 'GET',--}}
                                {{--data: {  'zip': location[0].zip, 'state': location[0].state_id,},--}}
                                {{--dataType: 'JSON',--}}
                            {{--success:function(response) {--}}
                                {{--console.log('response:', response.postcode);--}}
                            {{--},--}}
                            {{--error: function(xhr, status, error) {--}}
                                {{--let errorMessage = xhr.status + ': ' + xhr.statusText;--}}
                                {{--console.log('Error - ' + errorMessage);--}}
                            {{--}--}}
                        {{--});--}}
                    });

                },
                error: function(xhr, status, error) {
                    let errorMessage = xhr.status + ': ' + xhr.statusText;
                    console.log('Error - ' + errorMessage);
                }
            });

        }
        var stateData = @json($usCity);
        // Constructing the suggestion engine
        var states = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.whitespace,
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            local: stateData,
        });


        // Initializing the typeahead
        $(".typeahead").typeahead({
            hint: true,
            highlight: true /* Enable substring highlighting */ ,
            minLength: 1 /* Specify minimum characters required for showing result */ ,
        }, {
            name: "states",
            source: states,
        });

        // Constructing the suggestion engine
        var states1 = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.whitespace,
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            local: stateData,
        });

        // Initializing the typeahead
        $(".typeaheadtwo").typeahead(
            {
                hint: true,
                highlight: true /* Enable substring highlighting */,
                minLength: 1 /* Specify minimum characters required for showing result */,
            },
            {
                name: "states",
                source: states1,
            }
        );



        $('.location-section .back').on('click', function() {
            $('.doctorname-mobile').addClass('doctor-name-hide').removeClass('doctor-name-show');
            $('.stateinput-mobile').addClass('stateinput-mobile-hide').removeClass('stateinput-mobile-show');
        });

        //procedure modal query

        $('.procedure-state-input').on('click', function() {
            $('.procedureinput-mobile').removeClass('procedureinput-mobile-hide').addClass('procedureinput-mobile-show');
        });
        $('.procedure-name-input').on('click', function() {
            if ($('.procedure-name-mobile').hasClass('procedure-name-hide')) {
                $('.procedure-name-mobile').removeClass('procedure-name-hide').addClass('procedure-name-show');
            }
        });
        $('.location-section .back').on('click', function() {
            $('.procedureinput-mobile').addClass('procedureinput-mobile-hide').removeClass('procedureinput-mobile-show');
            $('.procedure-name-mobile').addClass('procedure-name-hide').removeClass('procedure-name-show');
        });


    });
    $(".show-next-data").hide();
    $(".show-table-data").hide();
    $(".back-btn").show();
    $(".back-btn-table").show();
      
    $(".thisToHideDef").click(function(){
        $(".show-def-data").hide();
        $("body").addClass('loader');
        
        let $this = $(this);
        let dataId = $this.data('id');

        $.get(`{{ URL::to('cpt-category') }}/${dataId}`, function(response) {
            // console.log(response['categories']);

            subChildCategories = response['categories'];

            var categoriesRow = '';
            response['categories'].forEach(category => {
                categoriesRow += categorySubChild(category);
            });

            $('#categorySubChilds').html(categoriesRow);
            $(".back-btn").show();
            $(".show-next-data").show();
            $("body").removeClass('loader');

        }).fail(function(err) {
            $("body").removeClass('loader');
        });


    });
    $(".back-btn-table").click(function(){
        $(".show-table-data").hide();
        $(".show-next-data").show();
    });
    $(".back-btn").click(function(){
        $(this).hide();
        $(".show-def-data").show();
        $(".show-next-data").hide();
    });
    $(document).on('click', ".show-next-data-sub", function(){
        $(".show-next-data").hide();
        $(".show-table-data").show();
        $this = $(this);
        // category = "";

        // console.log(subChildCategories);
        subChildCategories.forEach(cat => {
            // console.log(cat['id'] + " --- " + $this.data('id'));
            if (cat['id'] == $this.data('id')) {
                // category = cat;
                // console.log(cat);
                $('#subChildCatName').html(cat['category_name']);
                return false;
            }
        });


    });

    function getSelectedLocation(){
        let selectedDate = document.getElementById("stateinputmobile").value;
        console.log(selectedDate);
        $('.maindoctorstateinput').attr("value",selectedDate);
        // $(':input[class="maindoctorstateinput"]').attr("value",selectedDate);
    }
</script>
<script src="{{ asset('html/assets/js/elasticsearch.js') }}"></script>
@endsection
