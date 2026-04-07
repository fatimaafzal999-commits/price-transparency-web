<div class="doctor-profile d-flex p-3">
  <span class="fa fa-times text-danger popup-close-btn" onclick="$('.doctor-panel').removeClass('popup-block').addClass('d-none')"></span>
    <div class="doctor-image">
      @if($doctor['avatar'] !== '')
          <img src="{{ $doctor['avatar'] ? $doctor['avatar'] : asset('html/assets/img/jane.svg')}}" class="img-responsive img-rounded" alt="{{ $doctor['initials'] ? $doctor['initials'] : '-- -- --' }}">
      @else
          <div id="profileImage">{{$doctor['initials']}}</div>
      @endif
  </div>
  <div class="doctor-detail ml-3">
    <p class="doctor-name mb-1">{{ $doctor['name'] ? $doctor['name'] : '-- -- --' }}</p>
    <p class="doctor-rating">
      @for($i = 1; $i <= 5; $i++)
        @if((int)$doctor['rating'] >= $i)
          <img src="{{asset('html/assets/img/star.svg')}}" alt="">
        @elseif((int)$doctor['rating'] <= $i)
          <img src="{{asset('html/assets/img/star-blank.svg')}}" alt="">
        @endif
      @endfor
    </p>
  </div>
  <div class="doctor-preference d-flex ml-auto">

    @if(auth()->check() && $like == "true")
      @if($liked > 0)
      <a href="javascript:void(0)" class="mr-5 doc-fav" style="margin-top: -4px;" onclick="saveDoctor(`{{ json_encode($doctor) }}`, this, true);">
        <i class="fa fa-heart"></i>
      </a>
      @else
      <a href="javascript:void(0)" class="mr-5 doc-fav" style="margin-top: -4px;" onclick="saveDoctor(`{{ json_encode($doctor) }}`, this, false);">
        <i class="fa fa-heart-o"></i>
      </a>
      @endif
    @endif
  </div>
</div>
<div class="doctor-tab">
  <div class="tab">
    <ul class="nav nav-pills sidenav-tabs nav-fill justify-content-center" id="pills-tab" role="tablist">
      <li class="nav-item" role="presentation">
        <a class="nav-link active btn btn-procedure" id="pills-home-tab " data-toggle="pill" href="#additonal-info" role="tab" aria-controls="pills-home" aria-selected="true">ADDITIONAL INFO</a>
      </li>
      <li class="nav-item" role="presentation">
        <a class="nav-link btn btn-review" id="pills-profile-tab" data-toggle="pill" href="#reviews" role="tab" aria-controls="pills-profile" aria-selected="false">REVIEWS</a>
      </li>
    </ul>
  </div>
  <div class="tab-content singup_center" id="pills-tabContent">
    <div class="tab-pane fade show active" id="additonal-info" role="tabpanel" aria-labelledby="pills-home-tab">
      <div class="doctor-additional-info pl-4 pb-4">
       <p class="user-insurance mt-2">
              @if($doctor['is_medicare'] == 'Y')
                  <img src="{{ asset('html/assets/img/tick.svg')}}" alt="" /> Covered by your insurance
              @elseif($doctor['is_medicare'] == 'N')
                  <img src="{{ asset('html/assets/img/cross.svg')}}" alt="" /> Not covered by your insurance
              @else
                  <img src="{{ asset('html/assets/img/question-mark.svg')}}" alt="" /> May be covered by your insurance, Please check your insurance
              @endif
        </p>

        <label for="">Speciality</label>
        <p>{{ $doctor['specialities'] ? implode(', ',$doctor['specialities']) : '-- -- --' }}</p>
        <label for="">Education</label>
        <p>{{ $doctor['education'] ? $doctor['education'] : '-- -- --' }}</p>
        <label for="">Experience</label>
        <p>{{ $doctor['experience'] ? $doctor['experience'] : '-- -- --' }}</p>
        <label for="">Phone Number</label>
        <p>{{ $doctor['phone'] ? phoneFormat($doctor['phone']) : '-- -- --' }}</p>
        <label for="">Location</label>
        <p class="popup-address">{{ $doctor['address'] ? $doctor['address'] : '-- -- --' }}</p>
        <label for="">Clinic</label>
          <input type="hidden" name="clinicAvailable" value="{{count($doctor['clinic']) > 0 ? 1 : 0}}">
        <p class="doctor-hospital">
          @if(!empty($doctor['clinic']))
              <ul style="padding: 0;">
                  @foreach($doctor['clinic'] as $clinic)
                      <li >
                          <a href="{{ url('clinics/'.$clinic['id']) }}">
                              {{ $clinic['name'] }}
                          </a>
                      </li>
                  @endforeach
              </ul>
          @else
            No Clinic found.
          @endif

        </p>
        {{--<label for="">Price per Visit</label>--}}
        {{--<p>{{ $doctor['price'] ? $doctor['price'] : '-- -- --' }}</p>--}}
      </div>
    </div>

    <!-- active code below to function 2nd tab -->
    <div class="reviews tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="pills-profile-tab">
      Coming Soon ...
    </div>
  </div>
</div>
