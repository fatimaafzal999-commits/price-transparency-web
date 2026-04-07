@if(!empty($doctors['data']))
    @foreach($doctors['data'] as $doctor)
        @if (!empty($doctor))
        <div class="sidebar-header doctor-popup d-flex mx-3 my-1" data-id="{{ $doctor['id'] }}">
        <div class="user-pic">
            @if($doctor['avatar'] !== '')
                <img src="{{ $doctor['avatar'] ? $doctor['avatar'] : asset('html/assets/img/jane.svg')}}" class="img-responsive img-rounded" alt="{{ $doctor['name'] ? $doctor['name'] : '-- -- --' }}">
                @else
                @if (!empty($doctor['name']))
                <div id="profileImage">{{ $doctor['initials'] ?? '' }}</div>
                @endif
            @endif
        </div>
        <div class="user-info">
        <span class="user-name">{{ $doctor['name'] ? $doctor['name'] : '-- -- --' }}
            <span class="user-rating float-right">
            {{ $doctor['rating'] ? $doctor['rating'] : '0' }}
            <img src="{{asset('html/assets/img/star.svg')}}" alt="Rating Icon">
            </span>
        </span>
            <span class="user-role mt-1">{{ $doctor['description'] ? $doctor['description'] : '-- -- --' }}</span>
            <span class="user-location mt-2">
            <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" />
            {{ $doctor['address'] ? $doctor['address'].', '.(request()->get('zip') ? request()->get('zip') : '') : '-- -- --' }}
        </span>
            <span class="user-insurance mt-2">
            @if($doctor['is_medicare'] == 'Y')
                <img src="{{ asset('html/assets/img/tick.svg')}}" alt="" /> Covered by your insurance
            @elseif($doctor['is_medicare'] == 'N')
                <img src="{{ asset('html/assets/img/cross.svg')}}" alt="" /> Not covered by your insurance
            @else
                <img src="{{ asset('html/assets/img/question-mark.svg')}}" alt="" /> May be covered by your insurance, Please check your insurance
            @endif

        </span>
            <span class="user-insurance mt-2">
                Distance {{ number_format((float)$doctor['distance'] ?? 0, 2) }} Miles
            </span>
        </div>
        </div>
        @endif
    @endforeach
@endif

<script>
    $(document).ready(function() {
        mapZoom = 13;
        geojson.features = [
        @if(count($doctors['data']) > 0)
              @foreach($doctors['data'] as $doctor)
                @if($doctor['longitude'] && $doctor['latitude'])
                {
                  type: "Feature",
                  geometry: {
                      type: "Point",
                      coordinates: [{{ $doctor['longitude'] }}, {{ $doctor['latitude'] }}],
                  },
                  properties: {
                      title: "Mapbox",
                      id: "{{ $doctor['id'] }}",
                      description: "{{ $doctor['name'] }}",
                      initials: "{{ $doctor['initials'] }}",
                      insurance: "{{ $doctor['is_medicare'] }}",
                  },
              },
              @endif
            @endforeach
        @endif
        ];

        // console.log(geojson);
        drawOnMap(geojson, "{{$location['lat']}}", "{{$location['lng']}}", 'doctor', true, 12);

    });
</script>
