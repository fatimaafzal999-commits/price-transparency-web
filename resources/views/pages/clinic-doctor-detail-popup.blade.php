<div class="row">
  <div class="col-md-12">
    <div class="doctor-profile d-flex p-3 row">
      <div class="doctor-image col-md-2 pt-3">
          @if($doctor['avatar'] !== '')
          <img src="{{ $doctor['avatar'] ? $doctor['avatar'] : asset('html/assets/img/jane.svg')}}" class="img-responsive img-rounded" alt="{{ $doctor['initials'] ? $doctor['initials'] : '-- -- --' }}">
        @else
          <div id="profileImage">{{explode(' ', $doctor['name'])[0][0]. explode(' ', $doctor['name'])[1][0] }}</div>
        @endif
      </div>
      <div class="doctor-detail col-md-10">
        <div class="row">
          <div class="col-md-9 pt-3">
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
          <div class="col-md-3 text-center">
            <a href="javascript:void(0)" class=" text-warning" onclick="closeNav()">
              <i class="fa fa-times"></i>
            </a>

            @if(auth()->check())
              @if($liked > 0)
              <a href="javascript:void(0)" class="doc-fav text-danger" style="margin-top: -4px;" onclick="saveDoctor(`{{ json_encode($doctor) }}`, this, true);">
                <i class="fa fa-heart"></i>
              </a>
              @else
              <a href="javascript:void(0)" class="doc-fav text-danger" style="margin-top: -4px;" onclick="saveDoctor(`{{ json_encode($doctor) }}`, this, false);">
                <i class="fa fa-heart-o"></i>
              </a>
              @endif
            @endif

          </div>
        </div>
        

        

      </div>
    </div>
    <div class="doctor-tab">
      <div class="tab-content singup_center">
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
            <p>{{ $doctor['address'] ? $doctor['address'] : '-- -- --' }}</p>
            <label for="">Clinic</label>
            <input type="hidden" name="clinicAvailable" value="{{count($doctor['clinic']) > 0 ? 1 : 0}}">
            <p class="doctor-hospital">
            @if(!empty($doctor['clinic']))
              <ul style="padding: 0;">
                @foreach($doctor['clinic'] as $clinic)
                  <li >
                    <a style="font-size: 13px;color: darkblue;" href="{{ url('clinics/'.$clinic['id']) }}">
                      {{ $clinic['name'] }}
                    </a>
                  </li>
                @endforeach
              </ul>
            @else
              No Clinic found.
              @endif

              </p>
          </div>
      </div>
    </div>

  </div>
</div>
