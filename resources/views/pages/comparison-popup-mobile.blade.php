
 {{-- Mobile View of Comparison Window  --}}
 {{-- {{ dd($facilityProcedures) }} --}}
 <div class="p-2 comparison-container-mobile">

    <div class="row">
        <div class="col-3 text-left pt-3 pb-2">
            <a href="javascript:void(0)" class="text-dark mt-2 mb-2 ml-2" onclick="closeNav()">
                <i class="fa fa-chevron-left"></i>
                &nbsp;
                Back
            </a>
        </div>
        <div class="col-9 text-right pt-2 pb-2">
            <button type="button" onclick="clearAllFacilityProcedures();" class="btn btn-warning mr-2 btn-sm" >
                <i class="fa fa-trash"></i> Clear All
            </button>

        </div>
    </div>

    <div class="row">
        <div class="col-12 text-right pr-4">
            <button type="button" class="btn btn-light b-distance comparison-sort-btn {{ $distance == '1' ? 'actives' : '' }}" data-procedure="{{ $id }}" data-type="1">By Nearest Location <i class="fa fa-check"></i> </button>
            <button type="button" class="btn btn-light b-price comparison-sort-btn {{ $price == '1' ? 'actives' : '' }}" data-procedure="{{ $id }}" data-type="1">By Price <i class="fa fa-check"></i> </button>
            <button type="button" class="btn btn-light b-rating comparison-sort-btn {{ $rating == '1' ? 'actives' : '' }}" data-procedure="{{ $id }}" data-type="1">By Rating <i class="fa fa-check"></i> </button>
        
        </div>
    </div>

    <div class="mobile-overflow">
    @if(count($facilityProcedures) > 0)
    @foreach($facilityProcedures as $facility)
    @php
        $priceRange = collect($facility);
        $facility = $facility->unique('code');
        $minimumPriceOfProcedure = 0;
        $priceOfProcedure = 0;
    @endphp

    <div class="compare-prices pointer {{ $facility[0]['id'] == $tableId ? 'active' : '' }} mt-4" data-id="{{ $facility[0]['id'] ?? '' }}" facility-id="{{ $facility[0]['facility_id'] ?? '' }}">
        <div class="card card-shadow mt-2 ml-2 mr-2 br-0">
            <div class="card-header br-0" data-toggle="collapse" data-target="#facilityExtraInformation{{ $facility[0]['id'] }}">
                <div class="row">
                    <div class="col-2 pl-2">
                        <img class="img-hospital" src="{{ asset('html/assets/img/hospital.svg')}}" alt="Hospital Image" />
                    </div>
                    <div class="col-7 pl-2">
                        {{-- <a href="{{ url('clinics/'.$facility[0]['facility_id'] ?? '') }}"> --}}
                            <h4 class="h-4 procedure-name" data-toggle="tooltip" data-placement="top" title="{{ $facility[0]['name'] ?? '-- -- --' }}">{{ $facility[0]['name'] ?? '-- -- --' }}</h4>
                        {{-- </a> --}}
                        <h4 class="head">
                            {{ $facility[0]['rating'] ?? 0 }} <img src="{{('html/assets/img/star.svg')}}" alt="">&nbsp;
                            <small class="colr font-12"></small>
                        </h4>
                    </div>
                    <div class="col-3 text-right">
                        <a href="javascript:void(0)">
                            <i class="fa fa-times text-danger remove-procedure pull-right" title="Remove from list"></i>
                        </a>

                        <br>
                        <p class="paragraph">
                            {{ number_format($facility[0]['distance'] ?? 0, 2, '.', ',') }} miles
                        </p>


                        @if(auth()->check())

                            @if($savedProcedures->where('item_id', $facility[0]['id'] ?? 0)->count() > 0)
                            <a href="javascript:void(0)" class="mr-3 proc-fav text-danger" style="margin-top: -4px;" onclick="saveProcedure({{$facility[0]['id'] ?? ''}}, this, true);">
                                <i class="fa fa-heart"></i>
                            </a>
                            @else
                            <a href="javascript:void(0)" class="mr-3 proc-fav text-danger" style="margin-top: -4px;" onclick="saveProcedure({{$facility[0]['id'] ?? ''}}, this, false);">
                                <i class="fa fa-heart-o"></i>
                            </a>
                            @endif

                        @endif

                    </div>
                </div>
            </div>
            <div class="card-body br-0" style="padding: 0 15px;">

                <div class="row collapse hide" id="facilityExtraInformation{{ $facility[0]['id'] }}">
                    <div class="col-md-12 pl-0 pr-0">
                        <div class="card">
                            <div class="card-header header pl-3 mt-0">
                                <p class="paragraph mb-0 hospital-type" data-toggle="tooltip" data-placement="top" title="{{ $facility[0]['hospital_type'] ?? '' }}">{{ $facility[0]['hospital_type'] ?? '' }}</p>
                            </div>
                            <div class="card-body pl-3 pb-0">
                                <p class="paragraph mb-0" data-toggle="tooltip" data-placement="top" title="{{ $facility[0]['address'] ?? '-- -- --' }}">
                                    {{ $facility[0]['address'] ?? '-- -- --' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>


                @foreach ($facility as $procedure)
                @php
                    $currentRange = $priceRange->where('code', $procedure['code'])->sortBy('procedure_cost');
                    if ($currentRange->count() > 1) {
                        $minProcedure = $currentRange->first();
                        $procedure = $currentRange->last();
                        $minimumPriceOfProcedure += ($minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0);
                        $priceOfProcedure = ($procedure['procedure_cost'] ?? $procedure['price'] ?? 0);
                    }
                    else {
                        $minProcedure = [];
                        $procedure = $currentRange->last();
                        $priceOfProcedure = ($procedure['procedure_cost'] ?? $procedure['price'] ?? 0);

                    }
                @endphp
                @endforeach
                <div class="row m-0 mt-3 mb-3">
                    <div class="col-sm-4 col-4 text-left p-1 mb-1">
                        <b class="paragraph">Total Price</b>
                    </div>
                    <div class="col-sm-8 col-8 text-right p-1 mb-1">
                        <span class="paragraph {{ $minimumPriceOfProcedure == 0 ? 'd-none' : ''  }}" id="totalMinPrice{{ $facility[0]['facility_id'] ?? '' }}" data-total-min-price="{{ $minimumPriceOfProcedure }}">${{ number_format($minimumPriceOfProcedure, 2, '.', ',') }} - </span>
                        <span class="paragraph" data-total-price="{{ $priceOfProcedure }}" id="totalPrice{{ $facility[0]['facility_id'] }}">${{ number_format($priceOfProcedure, 2, '.', ',') }}</span>

                    </div>
                </div>

                <div class="row m-0">
                    <div class="col-12 p-0 mb-3">
                        <div class=" total-price-diff d-none text-primary pull-right">$0</div> 
                        <div class=" total-min-price-diff d-none text-primary pull-right">$0</div>
                    </div>
                </div>

            </div>
            <div id="sameFacilityProcedures{{ $facility[0]['facility_id'] ?? '' }}" class="sortable-procedures">
            
                @foreach ($facility as $procedure)
                    @php
                        $currentRange = $priceRange->where('code', $procedure['code'])->sortBy('procedure_cost');
                        if ($currentRange->count() > 1) {
                            $minProcedure = $currentRange->first();
                            $procedure = $currentRange->last();
                        }
                        else {
                            $minProcedure = [];
                            $procedure = $currentRange->last();
                        }
                    @endphp
                    
                    {{-- mobile-procedure standalone card  --}}
                    @include('pages._partials.same-facility-procedure-mobile', [$procedure, $minProcedure, $tableId])
                    
            
                @endforeach
            </div>
    
        </div>




    </div>

    @endforeach
    @endif
    </div>
</div>