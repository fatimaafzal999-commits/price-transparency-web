<div class="card card-shadow">
    <div class="card-header">
        <div class="row">
            <div class="col-md-3 col-3 pl-4">
                <i class="fa fa-times remove-procedure" title="Remove from list"></i>
                <img class="img-hospital" src="{{ asset('html/assets/img/hospital.svg')}}" alt="" />
            </div>
            <div class="col-md-8 col-8">
                <a href="{{ url('clinics/'.($procedure['facility_id'] ?? '')) }}"><h4 class="h-4 procedure-name" data-toggle="tooltip" data-placement="top" title="{{ $procedure['facility_name'] ? $procedure['facility_name'] : '-- -- --' }}">{{ $procedure['facility_name'] ? $procedure['facility_name'] : '-- -- --' }}</h4></a>
                <h4 class="head">
                    {{ $procedure['hospital_rating'] ? $procedure['hospital_rating'] : 0 }} <img src="{{('html/assets/img/star.svg')}}" alt="">&nbsp;
                    <small class="colr font-12"></small>
                </h4>
            </div>
            <div class="col-md-1 p-0">
                @if(auth()->check())
                    @if($liked > 0)
                    <a href="javascript:void(0)" class="mr-3 proc-fav text-danger" style="margin-top: -4px;" onclick="saveProcedure({{$procedure['id']}}, this, true);">
                        <i class="fa fa-heart"></i>
                    </a>
                    @else
                    <a href="javascript:void(0)" class="mr-3 proc-fav text-danger" style="margin-top: -4px;" onclick="saveProcedure({{$procedure['id']}}, this, false);">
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
                        <p class="paragraph mb-0 hospital-type" data-toggle="tooltip" data-placement="top" title="{{ $procedure['hospital_type'] ? $procedure['hospital_type'] : '' }}">{{ $procedure['hospital_type'] ? $procedure['hospital_type'] : '' }}</p>
                    </div>
                    <div class="card-body pl-3 pb-0">
                        <p class="paragraph mb-0 procedure-address" data-toggle="tooltip" data-placement="top" title="{{ $procedure['address'] ? $procedure['address'] : '-- -- --' }}">
                            {{ $procedure['address'] ? $procedure['address'].', '.$procedure['state'].' '.$procedure['zip_code'] : '-- -- --' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div id="sameFacilityProcedures{{ $procedure['facility_id'] }}">
            @include('pages._partials.same-facility-procedure', [$procedure, $minProcedure])
        </div>


        <div class="row m-0">
            <div class="col-md-6 text-left p-1 mb-1">
                <b class="paragraph">Total Price</b>
            </div>
            <div class="col-md-6 text-right p-1 mb-1">
                <span class="paragraph d-none" id="totalMinPrice{{ $procedure['facility_id'] }}" data-total-min-price="0">0</span>
                <span class="paragraph" data-total-price="{{ $procedure['procedure_cost'] ?? $procedure['price'] ?? 0 }}" id="totalPrice{{ $procedure['facility_id'] }}">{{ $procedure['procedure_cost'] ?? $procedure['price'] ?? 0 }}</span>

            </div>
        </div>
        <div class="row m-0">

            <div class="col-md-12 p-0 mb-3 text-right">
                <span class="total-price-diff d-none text-primary">$0</span>
                <span class="total-min-price-diff d-none text-primary">$0</span>
            </div>
        </div>


    </div>
</div>
