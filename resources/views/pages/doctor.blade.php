@extends('layout.app')

@section('content')

<section class="doctor-info-section pt-4 pb-4">
<div class="container">

 <div class="row">
 <div class="col-md-12">
 <ul class="breadcrumb pl-0">
  <li>Clinics</li>
  {{--<li>Hospital for Special Surgery</li>--}}
   <li><a href="#">Doctors</a></li>
</ul>
 </div>
 </div>

<div class="row mt-3">
 <div class="col-md-4">

       <!--SIDEBAR SEARCH-->
       <div class="sidebar-search">
        <div class="d-flex">
            <form action="#" class="doc-proc-search-form">
              <div class="input-group">
                <input
                  type="text"
                  class="form-control search-menu border-0"
                  placeholder="Doctor's Name"
                  id="searchDoctor"
                />
                <div class="input-group-append" onclick="searchDoctor()">
                  <span class="input-group-text border-0">
                  <img src="{{asset('html/assets/img/search-icon.svg')}}" alt="">
                  </span>
                </div>
              </div>
            </form>
      </div>
              <!--SIDEBAR SEARCH-->
    </div>


  {{--<div class="col-md-3">--}}
  {{--<button type="button" class="btn btn-light bttn-color h-48">--}}
  {{--<img  src="{{ asset('html/assets/img/vector.svg') }}" alt="">--}}
  {{--</button>--}}
  {{--<button type="button" class="btn btn-light bttn-color h-48 ml-2">--}}
   {{--<img  src="{{ asset('html/assets/img/vector1.svg') }}" alt="">--}}
  {{--</button>--}}
 {{--</div>--}}


 </div>

<div id="main">
<div class="row">
    @if(count($doctors))
        @foreach($doctors as $doctor)
            <div class="col-md-6 pl-0 mt-3 doctorslist">
                <div class="card pointer ss"  onclick="openNav({{ $doctor['id'] }})">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2 text-center">
                                @if($doctor['avatar'] !== '')
                                    <img src="{{ $doctor['avatar'] ? $doctor['avatar'] : asset('html/assets/img/jane.svg')}}" class="img-responsive img-rounded" alt="{{ $doctor['name'] ? $doctor['name'] : '-- -- --' }}">
                                @else
                                    <div id="profileImage">{{explode(' ', $doctor['name'])[0][0]. explode(' ', $doctor['name'])[1][0] }}</div>
                                @endif
                            </div>

                            <div class="col-md-6 pr-0">

                                <h4 class="h-4 dr-name">{{ $doctor['name'] ? $doctor['name'] : '-- -- --' }}</h4>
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
                                <small>{{ $doctor['experience'] ? $doctor['experience'].' Years of experience' : '-- -- --' }} </small>
                            </div>
                            <div class="col-md-4 text-right">
                                <span> <img src="{{asset('html/assets/img/menu.svg')}}" alt=""></span>
                            </div>


                        </div>
                    </div>
                </div>

            </div>
        @endforeach
    @else
        <h5 class="text-center">No, Doctor found.</h5>
    @endif

</div>
</div>



<div id="mySidenav" class="sidenav">

</div>
</div>
</section>

@endsection

@section('script')

    <script>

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
        }

        $('.doc-proc-search-form').on('submit', function(e){
            e.preventDefault();
            searchDoctor();
        });

        function searchDoctor() {
            var query = $.trim($('#searchDoctor').val()).toLowerCase();
            $('div.doctorslist .dr-name').each(function(){
                var $this = $(this);
//                var speciality = $this.parents('.doctorslist').find('.specialities').text();
                if($this.text().toLowerCase().indexOf(query) === -1){
                    $this.closest('div.doctorslist').addClass('d-none');
                }else{
                    $this.closest('div.doctorslist').removeClass('d-none');
                }
            });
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
