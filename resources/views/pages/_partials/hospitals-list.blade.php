@if(!empty($hospitals))
    @if ($hospitals->count() > 0)
    @foreach($hospitals as $hospital)
        @if (!empty($hospital))
            @if ($hospital['facility_name'] == $query && $hospital['zip_code'] == request()->get('zip'))
            <div class="sidebar-header hospital-v2-popup d-flex mx-3 my-1 clicked-class" data-id="{{ $hospital['facility_id'] }}">
            @else
            <div class="sidebar-header hospital-v2-popup d-flex mx-3 my-1" data-id="{{ $hospital['facility_id'] }}">
            @endif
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
                    {{-- @if ($hospital['facility_name'] == $query && $hospital['zip_code'] == request()->get('zip'))
                    Distance 0 Miles
                    @else --}}
                    Distance {{ number_format($hospital['distance'] ?? 0, 2) }} Miles
                    {{-- @endif --}}
                </span>
            </div>
            </div>
        @endif
    @endforeach
    @else
    <row><div class='col-md-12 text-info text-center'>We couldn't find any hospitals in 500 Miles radius!</div></row>
    @endif
@endif

<script>
    $(document).ready(function() {
        mapZoom = 13;
        geojson.features = [
        @if(count($hospitals) > 0)
              @foreach($hospitals as $hospital)
                @if($hospital['location']['lon'] && $hospital['location']['lat'])
                {
                  type: "Feature",
                  geometry: {
                      type: "Point",
                      coordinates: [{{ $hospital['location']['lon'] }}, {{ $hospital['location']['lat'] }}],
                  },
                  properties: {
                      title: "Mapbox",
                      id: "{{ $hospital['facility_id'] }}",
                      description: "{{ $hospital['facility_name'] }}",
                      initials: "{{ hospitalInitials($hospital['facility_name']) }}",
                      insurance: "--",
                    @if ($hospital['facility_name'] == $query && $hospital['zip_code'] == request()->get('zip'))
                      pinColor: 'green-pin'
                    @else
                      pinColor: 'custom-pin'
                    @endif
                  },
              },
              @endif
            @endforeach
        @endif
        ];

        // console.log(geojson);
        drawOnMap(geojson, "{{$location['lat']}}", "{{$location['lng']}}", 'hospital');

    });
</script>
