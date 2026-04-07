<div class="pl-5 pr-5 comparison-container">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <div class="row">
    <h3 class="heading col-md-3 mt-2 mb-4 ml-0">Comparison</h3>
    <div class="col-md-8">
        <ul class="nav nav-pills pull-right">
            <li class="nav-item">
                <button type="button" onclick="clearAllFacilityProcedures();" class="btn btn-warning mr-2" ><i class="fa fa-trash"></i> Clear All  </button>
            </li>
            <li class="nav-item">
                <button type="button" class="btn btn-light b-distance comparison-sort-btn {{ $distance == '1' ? 'actives' : '' }}" data-procedure="{{ $id }}" data-type="1">By Nearest Location <i class="fa fa-check"></i> </button>
            </li>
            <li class="nav-item pl-2">
                <button type="button" class="btn btn-light b-price comparison-sort-btn {{ $price == '1' ? 'actives' : '' }}" data-procedure="{{ $id }}" data-type="1">By Price <i class="fa fa-check"></i> </button>
            </li>
            <li class="nav-item pl-2">
                <button type="button" class="btn btn-light b-rating comparison-sort-btn {{ $rating == '1' ? 'actives' : '' }}" data-procedure="{{ $id }}" data-type="1">By Rating <i class="fa fa-check"></i> </button>
            </li>
        </ul>
    </div>
    </div>
    <div class=" mt-2 procedure-comparison-list">
        <div class="procedure-comparison-list-labels mt-2">
            <div class="card card-shadow mb-3">
                <div class="card-header" style="padding-bottom: 40px;">
                    <div class="row">
                        <div class="col-md-12 py-2">
                            <p class="paragraph mb-0">Clinic</p>
                        </div>
                    </div>
                </div>
                <div class="card-body pb-2">

                    <div class="row">
                        <div class="col-md-12 pl-0 pr-0">
                            <div class="card">
                                <div class="card-header header pl-3">
                                    <p class="paragraph mb-0">Clinic Type</p>
                                </div>
                                <div class="card-body py-4 pl-3">
                                    <p class="paragraph mb-0">Location</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="paragraph mt-4">Procedure</p>
                    <div class="row mt-2">
                        <div class="col-md-12 pl-0 pr-0">
                            <div class="card">
                                <div class="card-body pl-3">
                                    <p class="paragraph mb-0">Price</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <span class="d-flex scrolling-card-margin">
            {{-- {{ dd($facilityProcedures) }} --}}
        

        @if(count($facilityProcedures) > 0)
            @foreach($facilityProcedures as $facility)
            @php
                // $priceRange = $facilityProcedures->map(function($item) {
                //     return [
                //         'id' => $item['id'],
                //         'facility_id' => $item['facility_id'],
                //         'price' => $item['price'],
                //         'distance' => $item['distance'] ?? 0
                //     ];
                // });
                $priceRange = collect($facility);

                $facility = $facility->unique('code');

            @endphp

                <div class="compare-prices pointer mx-2 mt-2 {{ $facility[0]['id'] == $tableId ? 'active' : '' }}" data-id="{{ $facility[0]['id'] ?? '' }}" facility-id="{{ $facility[0]['facility_id'] ?? '' }}">
                    <div class="card card-shadow">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-3 col-3 pl-4">
                                    <i class="fa fa-times remove-procedure" title="Remove from list"></i>
                                    <img class="img-hospital" src="{{ asset('html/assets/img/hospital.svg')}}" alt="" />
                                </div>
                                <div class="col-md-8 col-8 pl-2">
                                    <a href="{{ url('clinics/'.$facility[0]['facility_id'] ?? '') }}"><h4 class="h-4 procedure-name" data-toggle="tooltip" data-placement="top" title="{{ $facility[0]['name'] ?? '-- -- --' }}">{{ $facility[0]['name'] ?? '-- -- --' }}</h4></a>
                                    <h4 class="head">
                                        {{ $facility[0]['rating'] ?? 0 }} <img src="{{('html/assets/img/star.svg')}}" alt="">&nbsp;
                                        <small class="colr font-12"></small>
                                    </h4>
                                </div>

                                <div class="col-md-1 p-0">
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
                        <div class="card-body" style="padding: 0 15px;">

                            <div class="row">
                                <div class="col-md-12 pl-0 pr-0">
                                    <div class="card">
                                        <div class="card-header header pl-3 mt-3">
                                            <p class="paragraph mb-0 hospital-type" data-toggle="tooltip" data-placement="top" title="{{ $facility[0]['hospital_type'] ?? '' }}">{{ $facility[0]['hospital_type'] ?? '' }}</p>
                                        </div>
                                        <div class="card-body pl-3 pb-0">
                                            <p class="paragraph mb-0 procedure-address" data-toggle="tooltip" data-placement="top" title="{{ $facility[0]['address'] ?? '-- -- --' }}">
                                                {{ $facility[0]['address'] ?? '-- -- --' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="sameFacilityProcedures{{ $facility[0]['facility_id'] ?? '' }}" class="sortable-procedures">
                                @php 
                                    $minimumPriceOfProcedure = 0;
                                    $priceOfProcedure = 0;
                                @endphp
                                @foreach ($facility as $procedure)
                                    @php
                                        $currentRange = $priceRange->where('code', $procedure['code'])->sortBy('procedure_cost');
                                        if ($currentRange->count() > 1) {
                                            $minProcedure = $currentRange->first();
                                            $procedure = $currentRange->last();
                                            $minimumPriceOfProcedure += ($minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0);
                                            $priceOfProcedure += ($procedure['procedure_cost'] ?? $procedure['price'] ?? 0);
                                            // dd([$currentRange->first(), $currentRange->last()]);
                                        }
                                        else {
                                            $minProcedure = [];
                                            $procedure = $currentRange->first();
                                            $priceOfProcedure += ($procedure['procedure_cost'] ?? $procedure['price'] ?? 0);
                                        }

                                    @endphp
                                    
                                    @include('pages._partials.same-facility-procedure', [$procedure, $minProcedure, $tableId])
                                @endforeach
                            </div>

                            <div class="row m-0">
                                <div class="col-md-6 text-left p-1 mb-1">
                                    <b class="paragraph">Total Price</b>
                                </div>
                                <div class="col-md-6 text-right p-1 mb-1">
                                    <span class="paragraph {{ $minimumPriceOfProcedure == 0 ? 'd-none' : ''  }}" id="totalMinPrice{{ $facility[0]['facility_id'] ?? '' }}" data-total-min-price="{{ $minimumPriceOfProcedure }}">${{ number_format($minimumPriceOfProcedure, 2, '.', ',') }} - </span>
                                    <span class="paragraph" data-total-price="{{ $priceOfProcedure }}" id="totalPrice{{ $facility[0]['facility_id'] }}">${{ number_format($priceOfProcedure, 2, '.', ',') }}</span>

                                </div>
                            </div>

                            <div class="row m-0">
                                <div class="col-md-12 p-0 mb-3 text-right">
                                    <span class="total-min-price-diff d-none text-primary">$0</span> &nbsp;
                                    <span class="total-price-diff d-none text-primary">$0</span>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            @endforeach
</span>
            @for($i=0; $i < (4 - count($facilityProcedures)); $i++)
            <div class=" pointer d-flex align-items-center empty-comparison-slot text-center">
                <div class="p-2">
                    <i class="fa fa-plus"></i>
                    <h4>Add Facility</h4>
                    <p>Click to add from saved locations</p>
                </div>
            </div>
            @endfor
        @else
            <div class="">
                <h2 class="text-center">No List found.</h2>
            </div>
        @endif

    </div>
</div>
