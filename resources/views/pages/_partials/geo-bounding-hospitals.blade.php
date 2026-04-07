@if(!empty($hospitals))
    @if (count($hospitals) > 0)
    @foreach($hospitals as $hospital)
        @if (!empty($hospital))

            <div class="sidebar-header hospital-v2-popup d-flex mx-3 my-1" data-id="{{ $hospital['facility_id'] }}">

            <div class="user-pic">
                <img src="{{ asset('html/assets/img/hospital-1.svg') }}" class="img-responsive img-rounded" alt="{{ $hospital['facility_name'] ?? '--:--' }}">
            </div>
            <div class="user-info">
            <span class="user-name">{{ $hospital['facility_name'] ?? '' }}

            </span>
                <span class="user-location mt-2">
                <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" />
                {{ ($hospital['address'] ?? '- - -') .', '. (request()->get('zip') ?? '00000') }}
            </span>
                <span class="user-insurance mt-2">

            </span>
                <span class="user-insurance mt-2">

                    Distance {{ number_format($hospital['distance'] ?? 0, 2) }} Miles

                </span>
            </div>
            </div>
        @endif
    @endforeach
    @else
    <row><div class='col-md-12 text-info text-center'>We couldn't find any hospitals in 500 Miles radius!</div></row>
    @endif
@endif
