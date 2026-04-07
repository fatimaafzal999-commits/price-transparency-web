<div class="row justify-content-end">
    <div class="col-md-4 text-right">    
        <div class="mr-0 pull-right">
            @if(auth()->check() && $like)
                @if($liked > 0)
                <a href="javascript:void(0)" class="mr-3 item-fav" style="margin-top: -4px;" data-id="{{ $hospital['facility_id'] }}" onclick="saveItem({{ $hospital['facility_id'] }}, this, true, 'hospital');">
                    <i class="fa fa-heart"></i>
                </a>
                @else
                <a href="javascript:void(0)" class="mr-3 item-fav" style="margin-top: -4px;" data-id="{{ $hospital['facility_id'] }}" onclick="saveItem({{ $hospital['facility_id'] }}, this, false, 'hospital');">
                    <i class="fa fa-heart-o"></i>
                </a>
                @endif
            @endif
            <span class="fa fa-times text-danger" onclick="$('.hospital-panel').removeClass('popup-block').addClass('d-none')"></span>
        </div>      
    </div>
</div>




<div class="hospital-panel-head d-flex"></div>

  <div class="card mt-3">
    <div class="card-body hospital-card-info" data-latitude="{{ $hospital['latitude'] ?? '' }}" data-longitude="{{ $hospital['longitude'] ?? '' }}">
      <label>Hospital Name:</label>
      <p class="mb-0"><a href="{{ url('clinics/'.$hospital['facility_id']) }}"> {{ $hospital['facility_name'] ?? 'NA' }}</a></p>
      <label>Phone:</label>
      <p class="mb-0">{{ isset($hospital['phone_number']) ? phoneFormat($hospital['phone_number']) : 'NA' }}</p>
      <label>Address:</label>
      <p class="mb-1">{{ isset($hospital['address']) ? $hospital['address'].', '. ($hospital['city'] ? $hospital['city'].', ' : '').($hospital['state'] ? $hospital['state'].', ' : '').($hospital['zip_code'] ? $hospital['zip_code'] : '') : 'NA' }}</p>
      <p class="mb-1"><label>Rating:</label>
        @for($i = 1; $i <= 5; $i++)
          @if((int)$hospital['hospital_overall_rating'] >= $i)
            <img src="{{asset('html/assets/img/star.svg')}}" alt="">
          @elseif((int)$hospital['hospital_overall_rating'] <= $i)
            <img src="{{asset('html/assets/img/star-blank.svg')}}" alt="">
          @endif
        @endfor
      </p>
    </div>
</div>
