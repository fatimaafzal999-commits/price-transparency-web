<div class="row">
    <div class="col-md-12 pl-0 pr-0">
        <div class="card card-sub pro-w-price pro2 {{ $procedure['id'] == ($tableId ?? '') ? 'pp-active trigger-active' : '' }}" procedure-id="{{ $procedure['id'] }}">

            <div class="card-body pt-1">
                <a href="javascript:void(0)" onclick="removeProcedure({{ $procedure['id'] }}, {{ $procedure['facility_id'] }});" class="text-danger pp-times">&times;</a>

                <p class="card-text m-0 p-0 mt-2 procedure-descriptionx" data-toggle="tooltip" data-placement="top" title="{{ $procedure['description'] ?? '-- -- -- ' }}">

                    {{ $procedure['description'] ?? '-- -- -- ' }}
                </p>
                <div class="row pt-3">
                    <div class="col-md-12">
                        <a class="cost-info">
                            <h4 class="h-4">
                                @if (count($minProcedure) > 0)
                                Price Range
                                <span class="float-right procedure-price" data-price="{{ $procedure['procedure_cost'] ?? $procedure['price'] ?? 0 }}">${{ number_format($procedure['procedure_cost'] ?? $procedure['price'] ?? 0, 2, '.', ',') }} </span>
                                <span class="float-right procedure-min-price" data-min-price="{{ $minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0 }}">${{ number_format($minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0, 2, '.', ',') }} -&nbsp;</span>

                                @else
                                Cost
                                <span class="float-right procedure-price" data-price="{{ $procedure['procedure_cost'] ?? $procedure['price'] ?? 0 }}">${{ number_format($procedure['procedure_cost'] ?? $procedure['price'] ?? 0, 2, '.', ',') }}</span>

                                @endif

                            </h4>
                        </a>

                    </div>
                </div>
                <div class="row pt-3">
                    <div class="col-md-8">
                        <a class="cost-info">
                            <h4 class="h-4">          
                                Expected Medicare Patient Cost
                            </h4>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a class="cost-info">
                            <h4 class="h-4">
                                <span class="float-right">{{ $procedure['patient_paid'] == 0 ? 'N/A' : ('$'. number_format($procedure['patient_paid'] ?? 0, 2, '.', ',')) }}</span>
                            </h4>
                        </a>
                    </div>
                </div>
                <div class="row pt-0" style="font-size: 14px;">
                    <div class="col-md-12 text-right">
                        <span class="new-min-price d-none text-danger" p-price="0">$0</span> &nbsp;
                        <span class="new-price d-none text-danger" p-price="0">$0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    @if ($procedure['id'] == ($tableId ?? ''))
        $('.trigger-active').trigger('click');
    @endif 
</script>