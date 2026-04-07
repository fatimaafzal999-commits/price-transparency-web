@if (count($medicineGroups) > 0)
@foreach ($medicineGroups as $medicineLabel => $medications)

@php 
    $mainLoopCount = $loop->iteration;
@endphp 

<div class="medicine-group px-1 py-2 mb-1">
    <div class="medicine-group-title bg-dark text-white px-3 pt-2 pb-1" data-toggle="collapse" data-target="#mainLoop{{$mainLoopCount}}">
        <h5 class="text-ellipsis">{{ $medicineLabel }}</h5>
    </div>
    <div class="medicine-group-body pt-3">

        <div id="mainLoop{{ $mainLoopCount }}" class="collapse show">
        @if(!empty($medications))
            @if (count($medications) > 0)
            @foreach($medications as $k => $medicationCol)
                @if (count($medicationCol) > 2)
        
                    @php 
                        $loopCount = $loop->iteration;

                    @endphp 
        
                    <div class="sidebar-header hospital-popup  mx-3 my-1">
                        <div data-toggle="collapse" data-target="#demo{{$loopCount}}" title="{{$k }}">
                            @php
                                $medicationArr = explode('-', $k);


                            @endphp 
                            <p class="m-0 text-ellipsis" title="{{ $medicationArr[0] ?? '' }}">
                                {{ $medicationArr[0] ?? '' }} <br>
                            </p>
                            <div class="user-location mt-2 text-ellipsis" title="{{ $medicationArr[1] ?? '' }}">{{ $medicationArr[1] ?? '' }}</div>
                            <div class="user-location mt-2 text-ellipsis" title="{{ $medicationArr[2] ?? '' }}">{{ $medicationArr[2] ?? '' }}</div>
                        </div>
                            
                        <hr>
        
                        @php 
                            $medicationCol = $medicationCol->sortBy(function($item) {
                                if (strpos($item['active_numerator_strength'], ';') !== false) {
                                    $str = explode(';', $item['active_numerator_strength']);
                                    return $str[0];
                                }
                                else {
                                    return $item['active_numerator_strength'];
                                }
                            });

                            // 24 - March : Added for the medication duplication with active_numerrator_strength
                            $medicationCol = $medicationCol->groupBy('active_numerator_strength');
                            // dd($medicationCol);
                        @endphp 
                        @foreach ($medicationCol as $medication)
                        @php 
                            $medication = $medication->first();
                        @endphp 
                        <div id="demo{{$loopCount}}" class="collapse medication-v2-popup {{ count($medications) == 1 ? 'show' : '' }}" data-id="{{ $medication['id'] }}" data-drug-tier="{{ $medication['drug_tier'] ?? '' }}">
                            <div class="d-flex">
                                <div class="user-pic text-center">
                                    <img src="{{ asset('html/assets/img/hospital-1.svg') }}" alt="Procedure Image" width="30px" height="30px">
                                </div>
                                <div class="user-info medication-hospital-detail pointer limit-width">
                                    <span class="text-ellipsis" title="{{ $medication['proprietary_name'] ?? '' }}">{{ $medication['proprietary_name'] ?? '' }}</span>
                                    <span class="hospital-location mt-2">
                                        <small class="text-ellipsis" title="{{ $medication['non_proprietary_name'] ?? '' }}">{{ $medication['non_proprietary_name'] ?? '' }}</small>
                                    </span>
                                    <div class="small text-muted mt-1 text-ellipsis" title="{{ ($medication['route_name'] ?? '- - -') }}">
                                        {{ ($medication['route_name'] ?? '- - -') }}
                                    </div>
                                    <small class="text-ellipsis" title="{{ ($medication['active_numerator_strength'] ?? 0) }} {{ ($medication['active_ingred_unit'] ?? 'NA') }}">
                                        Strength: {{ ($medication['active_numerator_strength'] ?? 0) }} {{ ($medication['active_ingred_unit'] ?? 'NA') }}
                                    </small>
                                </div>
                            </div>
                            <hr>
                        </div>
                        @endforeach
        
                        <a class="detail-dropdown" data-toggle="collapse" data-target="#demo{{$loopCount}}">
                            <img alt="double down" src="{{ asset('html/assets/img/double-down.svg')}}" class="pointer show-content" rotation='0'  style="transform: rotate(0deg);width: 25px; margin-left: 45%;"/>
                        </a>
                    </div>
                @else 
                <div>
                    @if ($medicationCol[0]['product_ndc'] == $query)
                    <div class="sidebar-header medication-v2-popup d-flex mx-3 my-1 clicked-class" data-id="{{ $medicationCol[0]['id'] }}" data-drug-tier="{{ $medicationCol[0]['drug_tier'] ?? '' }}">
                    @else
                    <div class="sidebar-header medication-v2-popup d-flex mx-3 my-1" data-id="{{ $medicationCol[0]['id'] }}" data-drug-tier="{{ $medicationCol[0]['drug_tier'] ?? '' }}">
                    @endif
                        <div class="user-pic">
                            <img src="{{ asset('html/assets/img/hospital-1.svg') }}" class="img-responsive img-rounded" alt="{{ $medicationCol[0]['product_ndc'] ?? '--:--' }}">
                        </div>
                        <div class="user-info limit-width">
                            <span class="user-name text-ellipsis" title="{{ $medicationCol[0]['proprietary_name'] ?? '' }}">
                                {{ $medicationCol[0]['proprietary_name'] ?? '' }}
                            </span>
                            <span class="user-location mt-2 text-ellipsis" title="{{ ($medicationCol[0]['non_proprietary_name'] ?? '- - -') }}">
                                {{ ($medicationCol[0]['non_proprietary_name'] ?? '- - -') }}
                            </span>
                            <span class="user-insurance mt-2 text-ellipsis" title="{{ ($medicationCol[0]['route_name'] ?? '- - -') }}">
                                {{ ($medicationCol[0]['route_name'] ?? '- - -') }}
                            </span>
                            <span class="user-insurance mt-2 text-ellipsis" title="{{ ($medicationCol[0]['active_numerator_strength'] ?? 0) }} {{ ($medicationCol[0]['active_ingred_unit'] ?? 'NA') }}">
                                Strength: {{ ($medicationCol[0]['active_numerator_strength'] ?? 0) }} {{ ($medicationCol[0]['active_ingred_unit'] ?? 'NA') }}
                            </span>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
            @else
            <row><div class='col-md-12 text-info text-center'>We couldn't find any medications!</div></row>
            @endif
        @endif
        </div>
        <br>
        <a class="detail-dropdown" data-toggle="collapse" data-target="#mainLoop{{$mainLoopCount}}">
            <img alt="double down" src="{{ asset('html/assets/img/double-down.svg')}}" class="pointer show-content" rotation='0'  style="transform: rotate(180deg);width: 25px; margin-left: 45%;"/>
        </a>
    </div>
</div>

@endforeach
@endif


{{-- new list  --}}
@if(!empty($medicationsSecList))
    @if (count($medicationsSecList) > 0)
    @foreach($medicationsSecList as $k => $medicationCol)
        @if ($k != '--')

        @if (count($medicationCol) > 2)

            @php 
                $loopCount = $loop->iteration;
            @endphp 

            <div class="sidebar-header hospital-popup  mx-3 my-1">
                <div data-toggle="collapse" data-target="#demo{{$loopCount}}" title="{{$k }}">
                    @php 
                        $medicationArr = explode('-', $k);
                    @endphp 
                    <p class="m-0 text-ellipsis" title="{{ $medicationArr[0] ?? '' }}">
                        {{ $medicationArr[0] ?? '' }} <br>
                    </p>
                    <div class="user-location mt-2 text-ellipsis" title="{{ $medicationArr[1] ?? '' }}">{{ $medicationArr[1] ?? '' }}</div>
                    <div class="user-location mt-2 text-ellipsis" title="{{ $medicationArr[2] ?? '' }}">{{ $medicationArr[2] ?? '' }}</div>
                </div>
                    
                <hr>

                @php 
                    $medicationCol = $medicationCol->sortBy(function($item) {
                        if (strpos($item['active_numerator_strength'], ';') !== false) {
                            $str = explode(';', $item['active_numerator_strength']);
                            return $str[0];
                        }
                        else {
                            return $item['active_numerator_strength'];
                        }
                    });
                @endphp
                
                @foreach ($medicationCol as $medication)
                <div id="demo{{$loopCount}}" class="collapse medication-v2-popup" data-id="{{ $medication['id'] }}">
                    <div class="d-flex">
                        <div class="user-pic text-center">
                            <img src="{{ asset('html/assets/img/hospital-1.svg') }}" alt="Procedure Image" width="30px" height="30px">
                        </div>
                        <div class="user-info medication-hospital-detail pointer limit-width">
                            <span class="text-ellipsis" title="{{ $medication['proprietary_name'] ?? '' }}">{{ $medication['proprietary_name'] ?? '' }}</span>
                            <span class="hospital-location mt-2">
                                <small class="text-ellipsis" title="{{ $medication['non_proprietary_name'] ?? '' }}">{{ $medication['non_proprietary_name'] ?? '' }}</small>
                            </span>
                            <div class="small text-muted mt-1 text-ellipsis" title="{{ ($medication['route_name'] ?? '- - -') }}">
                                {{ ($medication['route_name'] ?? '- - -') }}
                            </div>
                            <small class="text-ellipsis" title="{{ ($medication['active_numerator_strength'] ?? 0) }} {{ ($medication['active_ingred_unit'] ?? 'NA') }}">
                                Strength: {{ ($medication['active_numerator_strength'] ?? 0) }} {{ ($medication['active_ingred_unit'] ?? 'NA') }}
                            </small>
                        </div>
                    </div>
                    <hr>
                </div>
                @endforeach

                <a class="detail-dropdown" data-toggle="collapse" data-target="#demo{{$loopCount}}">
                    <img alt="double down" src="{{ asset('html/assets/img/double-down.svg')}}" class="pointer show-content" rotation='0'  style="transform: rotate(0deg);width: 25px; margin-left: 45%;"/>
                </a>
            </div>
        @else 
        <div>
            @if ($medicationCol[0]['product_ndc'] == $query)
            <div class="sidebar-header medication-v2-popup d-flex mx-3 my-1 clicked-class" data-id="{{ $medicationCol[0]['id'] }}">
            @else
            <div class="sidebar-header medication-v2-popup d-flex mx-3 my-1" data-id="{{ $medicationCol[0]['id'] }}">
            @endif
                <div class="user-pic">
                    <img src="{{ asset('html/assets/img/hospital-1.svg') }}" class="img-responsive img-rounded" alt="{{ $medicationCol[0]['product_ndc'] ?? '--:--' }}">
                </div>
                <div class="user-info limit-width">
                    <span class="user-name text-ellipsis" title="{{ $medicationCol[0]['proprietary_name'] ?? '' }}">
                        {{ $medicationCol[0]['proprietary_name'] ?? '' }}
                    </span>
                    <span class="user-location mt-2 text-ellipsis" title="{{ ($medicationCol[0]['non_proprietary_name'] ?? '- - -') }}">
                        {{ ($medicationCol[0]['non_proprietary_name'] ?? '- - -') }}
                    </span>
                    <span class="user-insurance mt-2 text-ellipsis" title="{{ ($medicationCol[0]['route_name'] ?? '- - -') }}">
                        {{ ($medicationCol[0]['route_name'] ?? '- - -') }}
                    </span>
                    <span class="user-insurance mt-2 text-ellipsis" title="{{ ($medicationCol[0]['active_numerator_strength'] ?? 0) }} {{ ($medicationCol[0]['active_ingred_unit'] ?? 'NA') }}">
                        Strength: {{ ($medicationCol[0]['active_numerator_strength'] ?? 0) }} {{ ($medicationCol[0]['active_ingred_unit'] ?? 'NA') }}
                    </span>
                </div>
            </div>
        </div>
        @endif

        @endif
    @endforeach
    @else
    <row><div class='col-md-12 text-info text-center'>We couldn't find any medications!</div></row>
    @endif
@endif




<script>
    // $(document).ready(function() {
        console.log("moving goe location...");
        map.flyTo({
            center: ["{{$location['lng']}}", "{{ $location['lat'] }}"],
            zoom: 12,
            speed: .7,
            curve: 1,
        });
    // });
</script>
