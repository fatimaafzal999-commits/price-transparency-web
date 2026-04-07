
<div class="hospital-panel-head d-flex">
  <span class="fa fa-times text-danger popup-cross-button mt-1" onclick="$('.hospital-panel').removeClass('popup-block').addClass('d-none')"></span>

  <div class="hospital-image">
    <img src="{{ asset('html/assets/img/hospital-1.svg')}}" alt="Procedure Image" />
  </div>
  <div class="hospital-name-head ml-3 mt-2">
    <p>{{ isset($procedure['description']) ? $procedure['description'] : 'NA' }}</p>
  </div>
  <div class="hospital-retweet ml-auto mt-3 mr-3 mt-n2 pointer">
    <img src="{{ asset('html/assets/img/compare.svg')}}" data-toggle="tooltip" data-placement="top" title="Comparison" alt="procedure" class="pointer comparison-popup-btn" data-id="{{ $procedure['code'] ?? '' }}" onclick="openNav()" />
  </div>
  <div class="mr-3 mt-n2">
    @if(auth()->check() && $like == "true")
      @if($liked > 0)
      <a href="javascript:void(0)" class="mr-3 proc-fav" style="margin-top: -4px;" onclick="saveProcedure({{ $procedure['id'] }}, this, true);">
        <i class="fa fa-heart"></i>
      </a>
      @else
      <a href="javascript:void(0)" class="mr-3 proc-fav" style="margin-top: -4px;" onclick="saveProcedure({{ $procedure['id'] }}, this, false);">
      <i class="fa fa-heart-o"></i>
      </a>
      @endif
    @endif
  </div>
</div>
<div class="card mt-3">
  <div class="card-body hospital-card-info" data-latitude="{{ isset($procedure['hospital_latitude']) ? $procedure['hospital_latitude'] : '' }}" data-longitude="{{ isset($procedure['hospital_longitude']) ? $procedure['hospital_longitude'] : '' }}">
    <label>Hospital Name:</label>
    <p class="mb-0"><a href="{{ url('clinics/'.$procedure['facility_id']) }}"> {{ isset($procedure['facility_name']) ? $procedure['facility_name'] : 'NA' }}</a></p>
    <label>Phone:</label>
    <p class="mb-0">{{ isset($procedure['phone']) ? phoneFormat($procedure['phone']) : 'NA' }}</p>
    <label>Address:</label>
    <p class="mb-1">{{ isset($procedure['address']) ? $procedure['address'].', '. ($procedure['city'] ? $procedure['city'].', ' : '').($procedure['state'] ? $procedure['state'].', ' : '').($procedure['zip_code'] ? $procedure['zip_code'] : '') : 'NA' }}</p>
    <p class="mb-1"><label>Rating:</label>
      @for($i = 1; $i <= 5; $i++)
        @if((int)$procedure['hospital_rating'] >= $i)
          <img src="{{asset('html/assets/img/star.svg')}}" alt="">
        @elseif((int)$procedure['hospital_rating'] <= $i)
          <img src="{{asset('html/assets/img/star-blank.svg')}}" alt="">
        @endif
      @endfor
    </p>
    <p class="mb-1"><label>Price:</label> {{ $procedure['price'] ? '$'.number_format($procedure['price']) : 'NA' }}</p>
  </div>
</div>

<div class="card mb-5 mt-4" id="insuranceTab">
    @empty($procedure['insurance'])
    <h3 class="text-center pl-2 pt-2 text-black mt-2 mb-2">Insurance Data Not Found!</h3>
    @else

    @php

        $procedureInsurances = collect($procedure['insurance'])->groupBy('service_setting');
        $firstService = true;
        $serviceSettings = $procedureInsurances->keys();
    @endphp
    <div class="row justify-content-end">
      
      <div class="col-md-8">
        <h3 class="text-center pl-2 pt-2 text-black mt-2 mb-2">Commerical Pricing</h3>
      </div>
      <div class="col-md-2 text-right">
        <a href="javascript:void(0)" data-toggle="collapse" data-target="#insuranceTable">
          <img alt="double down" src="{{URL::to('html/assets/img/double-down.svg')}}" class="pointer show-content mt-3" rotation="180" style="transform: rotate(180deg);width: 25px; margin-left: 45%;">
        </a>
      </div>
    </div>
    
    <div class="table-responsive">
      <table class="table table-default collapse show" id="insuranceTable">
        <thead>
            @if ($serviceSettings->first() != '')
              @if ($serviceSettings->count() > 1)
              <tr class="insurance-table-heading">
                <th scope="servicesetting" class="text-muted">
                  Service Settings
                </th>
                <th scope="select">
                  <select id="selectServiceSetting" class="custom-select">
                      @foreach ($serviceSettings as $serviceSetting)
                      <option value="{{ str_replace(" ", "_", $serviceSetting) }}">
                          {{ $serviceSetting }}
                      </option>
                      @endforeach
                  </select>

                </th>
              </tr>
              @endif
            @endif
            <tr class="insurance-table-heading">

                <th scope="insurance" class="text-muted text-center"><h6 class="point-8-rem">Insurance</h6></th>
                <th scope="bor" class="text-muted border text-center">
                  <h6 class="point-8-rem">
                  {{ $serviceSettings->count() == 1 && $serviceSettings->first() != '' ? $serviceSettings->first() : 'Price' }}
                  </h6>
                </th>
            </tr>
        </thead>
        @foreach ($procedureInsurances as $key => $procedureInsuranceGroup)
        <tbody class="service-setting {{ str_replace(" ", "_", $key) }}" style="display: {{ $firstService ? '' : 'none' }};">
            @foreach ($procedureInsuranceGroup as $procedureInsurance)
            <tr>
                <td><h6>{{ $procedureInsurance['insurance_name'] ?? '' }}</h6></td>
                <th scope="price" class="text-muted">
                    ${{ $procedureInsurance['price'] }}
                </td>
            </tr>
            @php
                $firstService = false;
            @endphp
            @endforeach
        </tbody>
        @endforeach

    </table>
    </div>
    @endempty
</div>

@if (!is_null($procedure['avg_midcare']))
<div class="card mb-4 mt-2" id="avgMidCareData">
  <h3 class="text-center pl-2 pt-2 text-black mt-2 mb-2">Average Medicare costs for this procedure in {{ getStateName($procedure['state']) ?? '' }}</h3>

  <table class="table table-default">
    <tbody>
      <tr>
        <td><h6>Charged Amount</h6></td>
        <th class="text-muted">{{ isset($procedure['avg_midcare'][0]['Avg_Sbmtd_Chrg']) ? '$'. number_format($procedure['avg_midcare'][0]['Avg_Sbmtd_Chrg']) : 'NA' }}</th>
      </tr>
      <tr>
        <td><h6>Medicare Paid Amount</h6></td>
        <th class="text-muted">{{ isset($procedure['avg_midcare'][0]['Avg_Mdcr_Pymt_Amt']) ? '$'. number_format($procedure['avg_midcare'][0]['Avg_Mdcr_Pymt_Amt']) : 'NA' }}</th>
      </tr>
      <tr>
        <td><h6>Expected Patient Cost</h6></td>
        <th class="text-muted">{{ isset($procedure['avg_midcare'][0]['patient_paid']) ? '$'. number_format($procedure['avg_midcare'][0]['patient_paid']) : 'NA' }}</th>
      </tr>
    </tbody>
  </table>
</div>
@endif

<div class="ambulatory-section accordion mb-5 mt-4" id="accordionExample">
  <h3 class="text-center">Ambulatory surgical centers </h3>
  @php
       $patientCost = ($procedure['total_payment_est_medicare_asc'] ?? 0) - ($procedure['payment_made_by_medicare_asc'] ?? 0);
       $procedureCost = ($procedure['total_payment_est_medicare_hospital'] ?? 0) - ($procedure['payment_made_by_medicare_hospital'] ?? 0);
  @endphp
  <p class="text-center patient-payable">Patient pays (average) {{  $procedure['total_payment_est_medicare_asc'] ? '$'.number_format($patientCost) : 'NA' }}</p>
  <p class="text-center ambulatory-section-border">This includes facility and doctor fees. You may need more than one doctor and additional costs may apply.</p>
  <p class="collapse-pointer" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"><strong>More cost information</strong> <img class="float-right" src="{{asset('html/assets/img/caret-down.svg')}}" alt=""> </p>

  <div class="table-responsive collapse show" id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample">
    <p>All cost are national averages</p>
    <table class="table">
      <tbody>
        <tr class="border-0">
          <td class="border-0">Total Cost</td>
          <th scope="totalcost" class="border-0 float-right">{{ isset($procedure['total_payment_est_medicare_asc']) ? '$'.(int)$procedure['total_payment_est_medicare_asc'] : 'NA' }}</th>
        </tr>
        {{-- <tr>
          <td class="border-0">Doctor Fee</td>
          <th scope="doctorfee" class="border-0 float-right">NA</th>
        </tr> --}}
        <tr>
          <td class="border-0">Facility Fee</td>
          <th scope="facilityfee" class="border-0 float-right">{{ isset($procedure['total_payment_est_medicare_asc']) ? '$'.(int)$procedure['total_payment_est_medicare_asc'] : 'NA' }}</th>
        </tr> 
        <tr>
          <td class="border-0">Medicare Pays</td>
          <th scope="medicarepays" class="border-0 float-right">{{ isset($procedure['payment_made_by_medicare_asc']) ? '$'.(int)$procedure['payment_made_by_medicare_asc'] : 'NA' }}</th>
        </tr>
        <tr class="patient-payable-row">
          <td class="border-0">Patient Pays</td>
          <th scope="patientpays" class="border-0 float-right">{{  $procedure['total_payment_est_medicare_asc'] ? '$'.number_format($patientCost) : 'NA' }}</th>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="ambulatory-section accordion mt-5" id="accordionExampleTwo">
  <h3 class="text-center">Hospital outpatient departments </h3>
  <p class="text-center patient-payable">Patient pays (average) {{ $procedure['total_payment_est_medicare_hospital'] ? '$'.number_format($procedureCost) : 'NA' }}</p>
  <p class="text-center ambulatory-section-border">This includes facility and doctor fees. You may need more than one doctor and additional costs may apply.</p>
  <p class="collapse-pointer" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo"><strong>More cost information</strong> <img class="float-right" src="{{asset('html/assets/img/caret-down.svg')}}" alt=""> </p>

  <div class="table-responsive collapse show" id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionExampleTwo">
    <p>All cost are national averages</p>
    <table class="table">
      <tbody>
        <tr class="border-0">
          <td class="border-0">Total Cost</td>
          <th scope="totalcosts" class="border-0 float-right">{{ isset($procedure['total_payment_est_medicare_hospital']) ? '$'.(int)$procedure['total_payment_est_medicare_hospital'] : 'NA' }}</th>
        </tr>
        {{-- <tr>
          <td class="border-0">Doctor Fee</td>
          <th scope="doctorfees" class="border-0 float-right">NA</th>
        </tr> --}}
        <tr>
          <td class="border-0">Facility Fee</td>
          <th scope="facilityfees" class="border-0 float-right">{{ isset($procedure['total_payment_est_medicare_hospital']) ? '$'.(int)$procedure['total_payment_est_medicare_hospital'] : 'NA' }}</th>
        </tr> 
        <tr>
          <td class="border-0">Medicare Pays</td>
          <th scope="medicarepayss" class="border-0 float-right">{{ isset($procedure['payment_made_by_medicare_hospital']) ? '$'.(int)$procedure['payment_made_by_medicare_hospital'] : 'NA' }}</th>
        </tr>
        <tr class="patient-payable-row">
          <td class="border-0">Patient Pays</td>
          <th scope="patientpatsss" class="border-0 float-right">{{ $procedure['total_payment_est_medicare_hospital'] ? '$'.number_format($procedureCost) : 'NA' }}</th>
        </tr>
      </tbody>
    </table>
  </div>

</div>
<script>
  $(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip();
    $('#insuranceTable').DataTable({
        searching: false,
        bInfo: false,
        paging: false
    });
  });

</script>
