@if(!empty($cdms))

    @foreach($cdms as $k => $cdm)
        @if(count($cdm) > 2)
            @php
                // $priceRange = $cdm->pluck('price', 'facility_name');
                $priceRange = $cdm->map(function($item) {
                    return [
                        'id' => $item['id'],
                        'facility_id' => $item['facility_id'],
                        'price' => $item['price'],
                        'distance' => $item['distance'] ?? 0
                    ];
                });

                $priceRange = collect($priceRange)->sortBy('price');

                $loopCount = $loop->iteration;
                $cdm = collect($cdm)->unique('facility_name');

                $cdm->values()->all();

            @endphp
                <div class="sidebar-header hospital-popup  mx-3 my-1">
                <span data-toggle="collapse" data-target="#demo{{$loopCount}}" title="{{$k }}">{{ $k ? strlen($k) > 70 ?  substr($k,0,70) . '...' : $k : '-- -- --' }}</span>
                    <hr>
                @foreach($cdm as $hospitalList)
                @php
                    $currentRange = $priceRange->where('facility_id', $hospitalList['facility_id']);
                    $currentRange = $currentRange->unique('price');
                @endphp
                    @if ($currentRange->count() > 1)

                    <div id="demo{{$loopCount}}" class="collapse {{ count($cdms) == 1 ? 'show' : '' }}">
                        <div class="d-flex">
                            <div class="user-pic text-center">
                            <img src="{{ isset($hospitalList['avatar']) ? $hospitalList['avatar'] : asset('html/assets/img/hospital-1.svg')}}" alt="Procedure Image" width="30px" height="30px">
                            <i class="fa fa-plus add-procedure-to-comparison pointer" data-procedure="{{ $currentRange->first()['id'] ?? 0 }}" data-price-min-procedure="{{ $currentRange->last()['id'] ?? 0 }}" data-toggle="tooltip" data-placement="top" title="Add to comparison"></i>
                            </div>
                            <div class="user-info procedure-hospital-detail pointer" data-id="{{ $hospitalList['id'] }}">
                                <small>{{ $hospitalList['facility_name'] }}</small>
                                <span class="hospital-location mt-2"><img src="{{ asset('html/assets/img/doctor-location.svg') }}" alt="">
                                    <small>{{ $hospitalList['address'] }}, {{ ($hospitalList['city'] ? $hospitalList['city'].', ' : '').($hospitalList['state'] ? $hospitalList['state'].', ' : '').($hospitalList['zip_code'] ? $hospitalList['zip_code'] : '')}}</small>
                                </span>
                                <div class="small text-muted mt-1">
                                    Distance {{ number_format($currentRange->first()['distance'] ?? 0, 2) }} Miles
                                </div>
                                <span class="procedure-price mt-2">
                                    <b>
                                        Price Range
                                        ${{ number_format($currentRange->first()['price'] ?? 0) }} - ${{ number_format($currentRange->last()['price'] ?? 0) }}

                                    </b>
                                </span>
                                {{-- @endforeach --}}
                            </div>
                        <div>
                            <img src="{{ asset('html/assets/img/compare.svg')}}" alt="" data-toggle="tooltip" data-placement="top" title="Comparison" class="pointer pull-right comparison-popup-btn" data-id="{{ $hospitalList['code'] }}" procedure-id="{{ $hospitalList['id'] }}" "/></div>
                        </div>
                        <hr>
                    </div>
                    @else
                    <div id="demo{{$loopCount}}" class="collapse {{ count($cdms) == 1 ? 'show' : '' }}">
                        <div class="d-flex">
                            <div class="user-pic text-center">
                            <img src="{{ isset($hospitalList['avatar']) ? $hospitalList['avatar'] : asset('html/assets/img/hospital-1.svg')}}" alt="Procedure Image" width="30px" height="30px">
                            <i class="fa fa-plus add-procedure-to-comparison pointer" data-procedure="{{ $hospitalList['id'] }}" data-toggle="tooltip" data-placement="top" title="Add to comparison"></i>
                            </div>
                            <div class="user-info procedure-hospital-detail pointer" data-id="{{ $hospitalList['id'] }}">
                                <small>{{ $hospitalList['facility_name'] }}</small>
                                <span class="hospital-location mt-2"><img src="{{ asset('html/assets/img/doctor-location.svg') }}" alt="">
                                    <small>{{ $hospitalList['address'] }}, {{ ($hospitalList['city'] ? $hospitalList['city'].', ' : '').($hospitalList['state'] ? $hospitalList['state'].', ' : '').($hospitalList['zip_code'] ? $hospitalList['zip_code'] : '')}}</small>
                                </span>
                                <div class="small text-muted mt-1">
                                    Distance {{ number_format($currentRange->first()['distance'] ?? 0, 2) }} Miles
                                </div>
                                <span class="procedure-price mt-2">
                                    <b>

                                        ${{ number_format($currentRange->first()['price'] ?? 0) }}

                                    </b>
                                </span>
                                {{-- @endforeach --}}
                            </div>
                        <div>
                            <img src="{{ asset('html/assets/img/compare.svg')}}" alt="" data-toggle="tooltip" data-placement="top" title="Comparison" class="pointer pull-right comparison-popup-btn" data-id="{{ $hospitalList['code'] }}" procedure-id="{{ $hospitalList['id'] }}"/></div>
                        </div>
                        <hr>
                    </div>
                    @endif
                @endforeach
                    <a class="detail-dropdown" data-toggle="collapse" data-target="#demo{{$loopCount}}">
                        @if (count($cdms) == 1)
                        <img alt="double down" src="{{ asset('html/assets/img/double-down.svg')}}" class="pointer show-content" rotation='0'  style="transform: rotate(180deg);width: 25px; margin-left: 45%;"/>
                        @else
                        <img alt="down" src="{{ asset('html/assets/img/double-down.svg')}}" class="pointer show-content" rotation='0'  style="transform: rotate(0deg);width: 25px; margin-left: 45%;"/>
                        @endif
                    </a>
                </div>
        @else
            {{-- {{ dd($cdm) }} --}}
            <div class="sidebar-header hospital-popup d-flex mx-3 my-1" data-id="{{ $cdm[0]['id'] }}">
                <div class="user-pic text-center">
                    <img class="img-responsive img-rounded" src="{{ isset($cdm[0]['avatar']) ? $cdm[0]['avatar'] : asset('html/assets/img/hospital-1.svg')}}" alt="Procedure Image" />
                    <i class="fa fa-plus add-procedure-to-comparison pointer" data-procedure="{{ $cdm[0]['id'] }}" data-toggle="tooltip" data-placement="top" title="Add to comparison"></i>
                </div>
                <div class="user-info">
                    <span class="hospital-name" title="{{$cdm[0]['description']}}">{{ $cdm[0]['description'] ? strlen($cdm[0]['description']) > 70 ?  substr($cdm[0]['description'],0,70) . '...' : $cdm[0]['description'] : '-- -- --' }}</span>
                    <b class="hospital-name">
                        {{ $cdm[0]['facility_name'] ?? '' }}
                    </b>
                    <span class="small text-muted user-location"> {{ $cdm[0]['address'] }}, {{ ($cdm[0]['city'] ? $cdm[0]['city'].', ' : '').($cdm[0]['state'] ? $cdm[0]['state'].', ' : '').($cdm[0]['zip_code'] ? $cdm[0]['zip_code'] : '')}}</span>
                    <div class="small text-muted mt-1">
                        Distance {{ number_format(($cdm[0]['distance'] ?? 0), 2) }} Miles
                    </div>
                    <span class="procedure-price mt-2"> ${{ number_format($cdm[0]['price'] ?? 0) }} </span>
                </div>
                <div>
                    <img src="{{ asset('html/assets/img/compare.svg')}}" alt="" data-toggle="tooltip" data-placement="top" title="Comparison" class="pointer comparison-popup-btn" data-id="{{ $cdm[0]['code'] }}" procedure-id="{{ $cdm[0]['id'] }}" "/>
                </div>
            </div>
        @endif
    @endforeach
@endif


<script>
    $(document).ready(function() {

        @if($cdmsMap->isNotEmpty())
            geojson = {
                type: "FeatureCollection",
                features: [
                    @if(count($cdmsMap) > 0)
                    @foreach($cdmsMap as $cdm)
                    @if(isset($cdm['location']['lon']) && isset($cdm['location']['lat']))
                    {
                        type: "Feature",
                        geometry: {
                            type: "Point",
                            coordinates: [{{ $cdm['location']['lon'] }}, {{ $cdm['location']['lat'] }}],
                        },
                        properties: {
                            title: "Mapbox",
                            id: "{{ $cdm['facility_id'] }}",
                            description: "{{ $cdm['facility_name'] }}",
                            initials: "{{ hospitalInitials($cdm['facility_name']) }}",
                        },
                    },
                @endif
                @endforeach
                @endif

                ],
            };

            drawOnMap(geojson, "{{ $cdmsMap->count() > 0 ? ($cdmsMap->first()['location']['lat']) : $location['lat']}}", "{{ $cdmsMap->count() > 0 ? ($cdmsMap->first()['location']['lon']) : $location['lng']}}", 'procedure', true, 11);
        @else
            drawOnMap(geojson, "{{ $location['lat'] }}", "{{$location['lng']}}", 'procedure', true, 7);
        @endif





    });
</script>
