<div>
    <div class="mobile-procedure-card pro-w-price p-3" onclick="toggleEllipsis($(this), `procedure-cost-{{ $procedure['code'] }}`);" data-toggle="collapse" data-target="#procedureBody{{ $procedure['code'] }}">
        <div class="row">
            <div class="col-8">
                <p class="text-ellipsis paragraph procedure_desc" >
                    {{ $procedure['description'] ?? '-- -- -- ' }}
                </p>
            </div>
            <div class="col-4 text-right procedure-cost-{{ $procedure['code'] }}">
                <span class="paragraph procedure-min-price {{ (($minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0) == 0)? 'd-none' : ''  }}" data-min-price="{{ $minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0 }}">${{ number_format($minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0, 2, '.', ',') }} - </span>
                <span class="paragraph procedure-price" data-price="{{ $procedure['procedure_cost'] ?? $procedure['price'] ?? 0 }}">${{ number_format($procedure['procedure_cost'] ?? $procedure['price'] ?? 0, 2, '.', ',') }}</span>

            </div>
        </div>

        {{-- compare prices  --}}
        <div class="row pt-2 justify-content-end">
            <div class="col-md-10">
                <span class="pull-right new-price d-none text-danger" p-price="0">$0</span>
                <span class="pull-right new-min-price d-none text-danger" p-price="0">$0</span>
            </div>
        </div>

    </div>
    <div class="mobile-procedure-card paragraph collapse hide p-2" id="procedureBody{{ $procedure['code'] }}">
        <div class="row justify-content-center">
            <div class="col-6">Facility Fee</div>
            <div class="col-3 text-right">$0</div>
        </div>
        <div class="row justify-content-center">
            <div class="col-6">Doctor Fee</div>
            <div class="col-3 text-right">$0</div>
        </div>
        <div class="row justify-content-center">
            <div class="col-6">Medicare Pays</div>
            <div class="col-3 text-right">{{ isset($procedure['avg_midcare'][0]['Avg_Mdcr_Pymt_Amt']) ? '$'. number_format($procedure['avg_midcare'][0]['Avg_Mdcr_Pymt_Amt']) : '$0' }}</div>
        </div>
        <div class="row justify-content-center">
            <div class="col-6">Patient Pays</div>
            <div class="col-3 text-right">{{ isset($procedure['avg_midcare'][0]['patient_paid']) ? '$'. number_format($procedure['avg_midcare'][0]['patient_paid']) : '$0' }}</div>
        </div>

        <div class="row justify-content-center">
            <div class="col-4">
                <b>Cost</b>
            </div>
            <div class="col-6 text-right">
                <span class="paragraph {{ (($minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0) == 0)? 'd-none' : ''  }}" data-min-price="{{ $minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0 }}">${{ number_format($minProcedure['procedure_cost'] ?? $minProcedure['price'] ?? 0, 2, '.', ',') }} - </span>
                <span class="paragraph" data-price="{{ $procedure['procedure_cost'] ?? $procedure['price'] ?? 0 }}">${{ number_format($procedure['procedure_cost'] ?? $procedure['price'] ?? 0, 2, '.', ',') }}</span>

            </div>
        </div>
    </div>
</div>