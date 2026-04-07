@extends('layout.app')

@section('content')

<section class="doctor-info-section pt-4 pb-4">
    <div class="container">

        <div class="row">
            <div class="col-md-12 breadcrumb-width">
                <ul class="breadcrumb pl-0">
                    <li>Clinics</li>
                    <li>Hospital for Special Surgery</li>
                    <li><a href="#">Doctors</a></li>
                </ul>
            </div>
        </div>

        <div class="row mt-3 ml-1">
            <div class="col-md-4 search-width">

                <!--SIDEBAR SEARCH-->
                <div class="sidebar-search">
                    <div class="d-flex">
                        <form action="#" class="doc-proc-search-form">
                            <div class="input-group">
                                <input type="text" id="searchDoctor" class="form-control search-menu border-0" placeholder="Doctor's Name">
                                <div class="input-group-append">
                                <span class="input-group-text border-0" onclick="searchDoctor()">
                                    <img src="{{asset('html/assets/img/search-icon.svg')}}" alt="">
                                    </span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!--SIDEBAR SEARCH-->
            </div>


            {{--<div class="col-md-3 vector-width pl-0">--}}
                {{--<button type="button" class="btn btn-light bttn-color h-48">--}}
                    {{--<img  src="{{asset('html/assets/img/vector.svg')}}">--}}
                {{--</button>--}}
                {{--<button type="button" class="btn btn-light bttn-color h-48 ml-2">--}}
                    {{--<img  src="{{asset('html/assets/img/vector1.svg')}}">--}}

                {{--</button>--}}
            {{--</div>--}}


        </div>

        <div id="main" style="overflow:scroll; height:630px;">

            <center class="row ">
                @if(isset($doctors) && count($doctors) > 0)
                        @foreach($doctors as $doctor)
                                <div class="col-md-6 mt-3 doctorslist">
                                    <div class="card pointer"  onclick="openNav({{$doctor['id']}})">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-2 text-center width-img">
                                                    @if(isset($doctor['avatar']) && $doctor['avatar'] != '')
                                                        <img class="img-responsive" src="{{$doctor['avatar'] ? asset($doctor['avatar']) : asset('assets/img/photo.svg')}}" alt="">
                                                    @else
                                                        <div class="drImage">{{explode(' ', $doctor['name'])[0][0]. explode(' ', $doctor['name'])[1][0] }}</div>
                                                    @endif
                                                </div>

                                                <div class="col-md-6 pad-right width-paragraph mt-1">

                                                    <h4 class="h-4"><span class="drName">{{ $doctor['name'] ? $doctor['name'] : '-- -- --' }}</span></h4>
                                                    <p class="doctor-rating">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if((int)$doctor['rating'] >= $i)
                                                                <img src="{{asset('html/assets/img/star.svg')}}" alt="">
                                                            @elseif((int)$doctor['rating'] <= $i)
                                                                <img src="{{asset('html/assets/img/star-blank.svg')}}" alt="">
                                                            @endif
                                                        @endfor
                                                    </p>
                                                    <p class="mb-0 paragraph">{{ $doctor['specialities'] ? implode(', ',$doctor['specialities']) : '-- -- --' }}</p>
                                                    <small>{{ $doctor['experience'] ? $doctor['experience'].' Years of experience' : '-- -- --' }}</small>
                                                </div>
                                                <div class="col-md-4 text-right">
                                                    <span><i class="fa fa-ellipsis-v" aria-hidden="true"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        @endforeach
                @else
                    <p class="text-center ml-3 reviews">No Doctors Found ...</p>
                @endif

            </div>
        </div>
        <div class="sidenav-popup">
            <div id="mySidenav" class="sidenav popup-none procedure-sidebar">
            </div>
        {{--<div id="mySidenav" class="sidenav">--}}
            {{--<div class="location-section mobile-hide">--}}
                {{--<a   class="back"><img src="{{asset('html/assets/img/arrow-left.svg')}}" alt=""> Back</a>--}}
            {{--</div>--}}
            {{--<a href="javascript:void(0)" class="closebtn" onclick="closeNav()"><img src="{{asset('html/assets/img/close-btn.svg')}}"> </a>--}}
            {{--<div class="row">--}}
                {{--<div class="col-md-12">--}}
                    {{--<div class="card">--}}
                        {{--<div class="card-body card-margin">--}}
                            {{--<div class="row mb-4">--}}
                                {{--<div class="col-md-2 text-center photo-width">--}}
                                    {{--<img class="img-responsive" src="{{asset('html/assets/img/photo.svg')}}">--}}
                                {{--</div>--}}

                                {{--<div class="col-md-6 pr-0 width-name">--}}

                                    {{--<h4 class="h-4">Jane Peterson</h4>--}}
                                    {{--<small class="colr font-14">4.1 <span class="fa fa-star-o"></span></small>--}}

                                {{--</div>--}}
                                {{--<div class="col-md-4 text-right width-icon">--}}
                                    {{--<span><i class="fa fa-heart colr font-20" aria-hidden="true"></i>&nbsp;&nbsp; <i class="fa fa-ellipsis-v font-20" aria-hidden="true"></i></span>--}}
                                {{--</div>--}}

                            {{--</div>--}}

                            {{--<div class="row">--}}
                                {{--<div class="col-md-12">--}}
                                    {{--<a id="doctor-info" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"><p class="paragraph"><i class="fa fa-sort-down"></i>&nbsp; Doctor’s Info</p></a>--}}
                                    {{--<div id="demo" class="collapse">--}}
                                        {{--<div class="row">--}}
                                            {{--<div class="col-md-12">--}}
                                                {{--<small class="pl-3 text-speciality">Speciality</small>--}}
                                                {{--<h4 class="pl-3 h-4">Therapist</h4>--}}
                                            {{--</div>--}}
                                        {{--</div>--}}

                                        {{--<div class="row mt-2">--}}
                                            {{--<div class="col-md-12">--}}
                                                {{--<small class="pl-3 text-speciality">Experience</small>--}}
                                                {{--<h4 class="pl-3 h-4">7 years</h4>--}}
                                            {{--</div>--}}
                                        {{--</div>--}}

                                        {{--<div class="row mt-2">--}}
                                            {{--<div class="col-md-12">--}}
                                                {{--<small class="pl-3 text-speciality">Phone Number</small>--}}
                                                {{--<h4 class="pl-3 h-4">+1-202-555-0115</h4>--}}
                                            {{--</div>--}}
                                        {{--</div>--}}
                                        {{--<div class="row mt-2">--}}
                                            {{--<div class="col-md-12">--}}
                                                {{--<small class="pl-3 text-speciality">Education</small>--}}
                                                {{--<ol class="Speciality">--}}
                                                    {{--<li>Uneversity name, Speciality, 2001-2007</li>--}}
                                                    {{--<li>Uneversity name, Speciality, 2008-2015</li>--}}
                                                    {{--<li> Course name, Speciality, 201</li>--}}
                                                {{--</ol>--}}
                                            {{--</div>--}}
                                        {{--</div>--}}

                                    {{--</div>--}}
                                {{--</div>--}}
                            {{--</div>--}}

                            {{--<div class="row">--}}
                                {{--<div class="col-md-12">--}}
                                    {{--<a id="review-info" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"><p class="paragraph"><i class="fa fa-sort-down"></i>&nbsp; Reviews</p></a>--}}
                                    {{--<div id="demo1" class="collapse">--}}

                                        {{--<div class="row">--}}
                                            {{--<div class="col-xl-12 col-lg-12 col-md-12 mt-3">--}}

                                                {{--<div class="row">--}}
                                                    {{--<div class="col-md-2 width-img">--}}
                                                        {{--<img class="img-responsive" src="{{asset('html/assets/img/ap.svg')}}">--}}

                                                    {{--</div>--}}
                                                    {{--<div class="col-md-9 mt-2 width-paragraph">--}}
                                                        {{--<p class="alys mb-0">Alys Patton</p>--}}
                                                        {{--<small>7 days ago</small>--}}

                                                    {{--</div>--}}
                                                {{--</div>--}}
                                                {{--<div class="row">--}}
                                                    {{--<div class="col-md-12">--}}
                                                        {{--<p class="colr mb-2">4.1 <span class="fa fa-star-o"></span></p>--}}
                                                        {{--<p class="mb-0 paragraph">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>--}}
                                                        {{--<button type="button" class="btn btn-primary mt-2">Schedule Appointment</button>--}}
                                                    {{--</div>--}}

                                                {{--</div>--}}
                                            {{--</div>--}}

                                        {{--</div>--}}



                                    {{--</div>--}}
                                {{--</div>--}}

                            {{--</div>--}}
                        {{--</div>--}}
                    {{--</div>--}}


                {{--</div>--}}
            {{--</div>--}}

        {{--</div>--}}
    </div>
</section>

@endsection

@section('script')

    <script>

        $('.doc-proc-search-form').on('submit', function(e){
            e.preventDefault();
            searchDoctor();
        });


        function searchDoctor() {
            $('.doctorslist').css('display', 'none');
            // Declare variables
            let input = $("#searchDoctor").val();
            $('.drName').each(function(i, obj) {
                if(($( this ).text()).includes(input.toUpperCase())){
                    $( this ).parents('.doctorslist').css('display', 'block');
                }
            });

        }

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
            document.getElementById("main").style.marginRight = "250px";
            document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
            $('#mySidenav').removeClass("popup-none").addClass("popup-block");

        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
            document.getElementById("main").style.marginRight= "0";
            document.body.style.backgroundColor = "white";
            $('#mySidenav').removeClass("popup-block").addClass("popup-none");
        }



        $(document).on('click', '#doctor-info', (e) => {
            if($( '#doctor-info').find( "i" ).hasClass('fa fa-sort-down' )) {
            $( '#doctor-info' ).find( "i" ).removeClass( "fa fa-sort-down" ).addClass( "fa fa-sort-up" );
        }else{
            $( '#doctor-info' ).find( "i" ).removeClass( "fa fa-sort-up" ).addClass( "fa fa-sort-down" );
        }
        $('#demo').slideToggle();
        });

        $(document).on('click', '#review-info', (e) => {
            if($( '#review-info').find( "i" ).hasClass('fa fa-sort-down' )) {
            $( '#review-info' ).find( "i" ).removeClass( "fa fa-sort-down" ).addClass( "fa fa-sort-up" );
        }else{
            $( '#review-info' ).find( "i" ).removeClass( "fa fa-sort-up" ).addClass( "fa fa-sort-down" );
        }
        $('#demo1').slideToggle();
        });

        $(".back").click(function() {
          $('#mySidenav').removeClass("popup-block").addClass("popup-none");
        });


    </script>
@endsection
