@extends('layout.app')

@section('content')
<div class="page-wrapper chiller-theme toggled">
  <nav id="sidebar" class="sidebar-wrapper">
    <div class="sidebar-content">
      <div class="sidebar-brand">
        <h2 class="sidenav-header page-title pt-3">Search for {{ ucfirst(request()->get('type')) }}</h2>
         <div class="mobile-location-icon ml-auto p-1 mobile-hide">
                  <img src="../html/assets/img/mobile-location.svg" class="location-icon p-1 pin-location" id="mobile-current-location" alt="">

                  <img src="../html/assets/img/bars-highlighted.svg" class="p-1 mobile-sidenav-showhide icon-highlight" id="doctor-procedure-list" alt="">
                </div>
      </div>
      <div class="sidebar-switch-tab">
        <div class="tab">
          <ul class="nav sidenav-tabs search-tabs nav-pills nav-fill justify-content-center" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
              <a onclick="$('#doctorform').submit();" class="nav-link  btn btn-sidebar bg-white {{ request()->get('type') == 'doctor' ? 'active' : '' }}" id="pills-home-tab " data-toggle="pill" href="#swab-testing" role="tab" aria-controls="pills-home" aria-selected="true">DOCTORS</a>
            </li>
            <li class="nav-item" role="presentation">
              <a onclick="$('#procedureform').submit();" class="nav-link btn btn-sidebar bg-white {{ request()->get('type') == 'procedure' ? 'active' : '' }}" id="pills-profile-tab" data-toggle="pill" href="#antibody-testing" role="tab" aria-controls="pills-profile" aria-selected="false">PROCEDURES</a>
            </li>
            <li class="nav-item" role="presentation">
                <a onclick="$('#hospitalform').submit();" class="nav-link btn btn-sidebar bg-white {{ request()->get('type') == 'hospital' ? 'active' : '' }}" id="pills-hospital-tab" data-toggle="pill" href="#hospital-testing" role="tab" aria-controls="pills-hospital" aria-selected="false">HOSPITALS</a>
            </li>
            <li class="nav-item" role="presentation">
              <a onclick="$('#medicationform').submit();" class="nav-link btn btn-sidebar bg-white {{ request()->get('type') == 'medication' ? 'active' : '' }}" id="pills-medication-tab" data-toggle="pill" href="#medication-tab" role="tab" aria-controls="pills-medication" aria-selected="false">MEDICATION</a>
            </li>
          </ul>
        </div>
      </div>
      <div class="tab-content singup_center" id="pills-tabContent">
        <div class="tab-pane fade show {{ request()->get('type') == 'doctor' ? 'active' : '' }}" id="swab-testing" role="tabpanel" aria-labelledby="pills-home-tab">
          <!--SIDEBAR SEARCH-->
          <div class="sidebar-search col-md-12 pr-0">
            <div class="d-flex">
                <div class="row w-100">
                    <div class="col-md-10 col-10 pr-0 pl-2">
              <div class="input-group">
                <form action="search" method="GET" class="doc-proc-search-form" id="doctorform">
                  <input type="text" class="form-control doctorSearch main-page-procedure-search search-menu" name="doctor-search" value="{{ request()->get('doctor-search')}}" placeholder="Doctor's name or speciality" />
                  <input type="hidden" name="state" value="{{ request()->get('state') }}"/>
                  <input type="hidden" name="zip" value="{{ request()->get('zip') }}"/>
                  <input type="hidden" name="type" value="doctor">
                    <div class="input-group-append ml-auto doc-search doc-proc-search-btn position-absolute">
                              <span class="input-group-text pl-0 pr-1">
                                <a href="#"><img src="{{asset('html/assets/img/search-icon.svg')}}" alt=""></a>
                                <!-- <a href="#"><img onclick="showZip()" style="width: 14%; height: 15%;" src="{{asset('html/assets/img/see-details.jpg')}}" alt=""></a> -->
                              </span>
                    </div>
                  {{--<div class="input-group-append ml-auto doc-search doc-proc-search-btn position-absolute">--}}
                                    {{--<span class="input-group-text">--}}
                                      {{--<a href="#"><img src="{{asset('html/assets/img/search-icon.svg')}}" alt=""></a>--}}
                                    {{--</span>--}}
                                  {{--</div>--}}
                </form>

              </div>
                    </div>
                    <div class="col-md-2 col-2 p-0">
              <img src="{{ asset('html/assets/img/filter.svg')}}" id="doctor-advance-filter" class="filter ml-2" alt="" />
            </div>
            </div>
            </div>
          </div>
          <!--SIDEBAR SEARCH-->
          <div class="mobile-view procedurescroll-panel" id="doctorsListResult"></div>
          <div id="paginationLoader" ></div>
        </div>


        <div class="tab-pane show fade {{ request()->get('type') == 'procedure' ? 'active' : '' }}" id="antibody-testing" role="tabpanel" aria-labelledby="pills-profile-tab">
          <!--SIDEBAR SEARCH-->
            <div class="sidebar-search procedure-sidebar-search col-md-12 pr-0">
                <div id="zipDetails"></div>
                    <div class="row w-100">
                        <div class="col-md-9 col-9 pr-1 pl-2">
                            <form action="search" method="GET" id="procedureform">

                                <div class="input-group">
                                    <div class="procedure-form procedure-map-search bs-exampletwo">

                                        <input
                                            autocomplete="off"
                                            class="form-control procedureSearch main-page-procedure-search search-menu tt-query cstm-input-height"
                                            placeholder="Procedure's name"
                                            spellcheck="false"
                                            value="{{request()->get('procedure-search')}}"
                                            type="text"
                                            name="procedure-search"
                                            id="procedureSearch"
                                            onkeydown="startSearch(this);"
                                            list="procedureSearchDataList"
                                        />
                                        <input type="hidden" name="state" value="{{ request()->get('state') }}"/>
                                        <input type="hidden" name="zip" value="{{ request()->get('zip') }}"/>
                                        <input type="hidden" name="type" value="procedure">
                                    </div>
                                    <div class="input-group-append ml-auto procedure-btn">
                                        <span class="input-group-text pl-0 pr-1">
                                            <a href="#"><img src="{{asset('html/assets/img/search-icon.svg')}}" alt=""></a>
                                            <!-- <a href="#"><img onclick="showZip()" style="width: 14%; height: 15%;" src="{{asset('html/assets/img/see-details.jpg')}}" alt=""></a> -->
                                        </span>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-auto col-2 p-0">
                            <img src="{{ asset('html/assets/img/filter.svg')}}" id="procedure-advance-filter" class="filter" alt="" />
                        </div>
                        <div class="col col-1 p-0">
                            <div class="text-center favorite-icon" data-toggle="tooltip" data-placement="top" title="Saved Procedures">
                                <i class="fa fa-heart" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="saved-favorites d-none">
                @if(auth()->check())
                    @if(!is_null($savedProcedures))
                        @foreach($savedProcedures as $p)
                            @php
                                $procedureObj = json_decode($p->item_data);
                            @endphp
                            @if(!is_null($procedureObj))
                                <div class="sidebar-header d-flex  mx-3 my-1">
                                    <div class="user-pic text-center">
                                        <img class="img-responsive img-rounded" src="/html/assets/img/hospital-1.svg" alt="Procedure Image">
                                        <i class="fa fa-plus add-procedure-to-comparison pointer" data-procedure="{{ $procedureObj->id }}" data-toggle="tooltip" data-placement="top" title="Add to comparison"></i>
                                    </div>
                                    <div class="user-info">
                                        <span class="hospital-name" title="HB CATH DILITATION PTCA">{{ $procedureObj->description }}</span>
                                        <b class="hospital-name">
                                            <a target="_blank" rel="noopener" href="{{ URL::to('clinics', $procedureObj->facility_id) }}">
                                                {{ $procedureObj->facility_name ?? $procedureObj->name }}
                                            </a>
                                        </b>
                                        <span class="small text-muted user-location"> {{ $procedureObj->address }}</span>
                                        <span class="procedure-price mt-2">{{ $procedureObj->phone }}</span>
                                        <span class="procedure-price mt-2">${{ number_format($procedureObj->price ?? 0) }}</span>

                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                @else
                    <p class="text-info text-center">Login to see your saved seach list.</p>
                @endif
            </div>
            <div class="procedurescroll-panel">
                <div class="mobile-view pb-3" id="proceduresList">
            </div>
            <div class=" mobile-view pb-2 ml-3" id="relatedProceduresTitle" style="display: none;">
                <h3>Related Procedures</h3>
            </div>
            <div class="mobile-view pb-5" id="relatedProceduresList">
            </div>
        </div>
    </div>

    <div class="tab-pane show fade {{ request()->get('type') == 'hospital' ? 'active' : '' }}" id="hospital-testing" role="tabpanel" aria-labelledby="pills-hospital-tab">
      <div class="sidebar-search procedure-sidebar-search col-md-12 pr-0">
        <div id="zipDetails"></div>
        <div class="row w-100">
          <div class="col-md-12 col-12 pr-1 pl-1">
            <form action="search" method="GET" id="hospitalform">
              <div class="input-group">
                <div class="procedure-form procedure-map-search bs-exampletwo">
                  <input
                      autocomplete="off"
                      class="form-control hospitalSearch main-page-procedure-search search-menu tt-query cstm-input-height"
                      placeholder="Hospital's name"
                      spellcheck="false"
                      value="{{request()->get('hospitalSearch')}}"
                      type="text"
                      name="hospitalSearch"
                      id="hospitalSearch"
                      onkeydown="hospitalSearchFunction(this);"
                      list="hospitalSearchDataList"
                  />
                  <input type="hidden" name="state" value="{{ request()->get('state') }}"/>
                  <input type="hidden" name="zip" value="{{ request()->get('zip') }}"/>
                  <input type="hidden" name="type" value="hospital">
                </div>
                <div class="input-group-append ml-auto hospital-btn">
                  <span class="input-group-text pl-0 pr-1">
                    <a href="#"><img src="{{asset('html/assets/img/search-icon.svg')}}" alt=""></a>
                  </span>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="procedurescroll-panel">
        <div class="mobile-view pb-3" id="hospitalList"></div>
        <div class="mobile-view pb-3" id="hospitalListGeoBounding"></div>
      </div>
    </div>

    {{-- medication  --}}

    <div class="tab-pane show fade {{ request()->get('type') == 'medication' ? 'active' : '' }}" id="medication-tab" role="tabpanel" aria-labelledby="pills-medication-tab">
      <div class="sidebar-search procedure-sidebar-search col-md-12 pr-0">
        <div id="zipDetails"></div>
        <div class="row w-100">
          <div class="col-md-12 col-12 pr-1 pl-1">
            <form action="search" method="GET" id="medicationform">
              <div class="input-group">
                <div class="procedure-form procedure-map-search bs-exampletwo">
                  <input
                      autocomplete="off"
                      class="form-control medicationSearch main-page-procedure-search search-menu tt-query cstm-input-height"
                      placeholder="Medication's name"
                      spellcheck="false"
                      value="{{request()->get('medicationSearch')}}"
                      type="text"
                      name="medicationSearch"
                      id="medicationSearch"
                      onkeydown="medicationSearchFunction(this);"
                      list="medicationSearchDataList"
                  />
                  <input type="hidden" name="state" value="{{ request()->get('state') }}"/>
                  <input type="hidden" name="zip" value="{{ request()->get('zip') }}"/>
                  <input type="hidden" name="type" value="medication">
                </div>
                <div class="input-group-append ml-auto medication-btn">
                  <span class="input-group-text pl-0 pr-1">
                    <a href="#"><img src="{{asset('html/assets/img/search-icon.svg')}}" alt=""></a>
                  </span>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="procedurescroll-panel">
        <div class="mobile-view pb-3" id="medicationList"></div>
        <div id="paginationLoader" ></div>

      </div>
    </div>

</div>

                         <!-- sidebar-menu  -->
                       </div>
                     </nav>
                     <!-- sidebar-wrapper  -->
                     <main class="page-content">
                       <div id="map"></div>
                       <div class="container-fluid">
                         {{--<div class="row">
                           <div class="col-md-3 offset-md-9">
                             <a href="#" class="text-decoration-none">
                               <div class="bg-white d-flex pl-3 pin-location desktop-hide">
                                 <img src="{{ asset('html/assets/img/pin-point.svg')}}" alt="" />
                                 <p class="mt-3 ml-3">Use My Location</p>
                               </div>
                             </a>
                           </div>
                         </div>--}}
                         <div class="row">
                           <div class="col-md-7 col-lg-5 col-sm-12 p-0">
                             <div class="panels">
                               <div class="doctor-panel popup-none">
                               </div>

                               <div class="advance-search-panel popup-none">
                                   <form action="{{URL::to('search')}}" method="GET" class="advance-search-form">
                                       <input type="hidden" name="procedure-search" value="{{ request()->get('procedure-search') }}">
                                       <input type="hidden" name="doctor-search" value="{{ request()->get('doctor-search') }}">
                                       <input type="hidden" name="type" id="type-field" value="{{ request()->get('type') }}">
                                     <div class="location-section">
                                       <p class="back"><span class="advance-search-panel-back-button"><img src="{{asset('html/assets/img/arrow-left.svg')}}" alt=""> Back</span></p>
                                     </div>
                                     <div class="advance-search-panel-padding">
                                       <div class="d-flex advance-search">
                                         <span class="advance-close-btn"><img src="{{ asset('html/assets/img/close-icon.svg')}}" alt="" /></span>
                                         <p class="ml-2 advance-heading">Advance Search</p>
                                       </div>
                                       {{--<div class="search-options form-check advance-checkbox">--}}
                                         {{--<p>--}}
                                           {{--<input type="checkbox" class="form-check-input" id="exampleCheck1" />Show only covered by my insurance--}}
                                         {{--</p>--}}
                                         {{--<p>--}}
                                           {{--<input type="checkbox" class="form-check-input" id="exampleCheck1" />Show only My favourite--}}
                                         {{--</p>--}}
                                       {{--</div>--}}
                                       <div>
                                         <div class="form-group">
                                           <label for="exampleFormControlSelect1">Sort by</label>
                                           <select name="sortBy" class="custom-select" id="sortBy">
                                             <option value="atoz" {{ request()->get('sortBy') == 'atoz' ? 'selected' : '' }}>A to Z</option>
                                             <option value="ztoa" {{ request()->get('sortBy') == 'ztoa' ? 'selected' : '' }}>Z to A</option>
                                             @if(request()->get('type') == 'doctor')
                                             <option value="rating" {{ request()->get('sortBy') == 'rating' ? 'selected' : '' }}>Rating</option>
                                             <option value="distance" {{ request()->get('sortBy') == 'distance' ? 'selected' : '' }}>Distance</option>
                                             <option value="specialty" {{ request()->get('sortBy') == 'specialty' ? 'selected' : '' }}>Specialty</option>
                                             @else
                                             <option value="price" {{ request()->get('sortBy') == 'price' ? 'selected' : '' }}>Cost</option>
                                             @endif

                                           </select>
                                         </div>
                                         <div class="form-group" @if(request()->get('sortBy') != 'price') style="display: none;" @endif id="price-range">
                                           <label for="exampleInputEmail1">Price per Visit</label>
                                           <div class="d-flex">
                                             <input type="number" min="0" max="99999" class="form-control mr-1" id="startingPrice" name="minPrice" aria-describedby="emailHelp" value="{{ request()->get('minPrice') ?? '' }}" placeholder="Min Price" />
                                             <input type="number" min="0" max="99999" class="form-control ml-1" id="endingPrice" name="maxPrice" aria-describedby="emailHelp" value="{{ request()->get('maxPrice') ?? '' }}" placeholder="Max Price" />
                                           </div>
                                         </div>

                                         <div class="form-group" @if(request()->get('sortBy') != 'specialty') style="display: none;" @endif id="specialty-textbox">
                                          <label for="exampleInputEmail1">Specialty</label>
                                          <div class="d-flex">
                                            <input type="text" class="form-control mr-1" id="specialty" name="specialty" aria-describedby="emailHelp" value="{{ request()->get('specialty') ?? '' }}" placeholder="Specialty" />
                                          </div>
                                        </div>

                                         <div class="d-flex start-of-section">
                                           <i class="fa fa-caret-up mr-2 mt-1" aria-hidden="true"></i>
                                           <p>Other</p>
                                         </div>
                                         <div class="end-of-section">
                                           {{-- <form action=""> --}}
                                            @if(request()->get('type') == 'procedure')
                                            <div class="form-group">
												<label for="exampleInputEmail1">Clinic Type</label>
												<select name="clinicType" class="form-control" id="clinicType">
                          <option value=""> Select Clinic Type </option>
													<option value="Acute Care - Department of Defence" {{ request()->get('clinicType') == 'Acute Care - Department of Defence' ? 'selected' : '' }}>Acute Care - Department of Defense</option>
													<option value="Acute Care Hospitals" {{ request()->get('clinicType') == 'Acute Care Hospitals' ? 'selected' : '' }}>Acute Care Hospitals</option>
													<option value="Critical Access Hospitals" {{ request()->get('clinicType') == 'Critical Access Hospitals' ? 'selected' : '' }}>Critical Access Hospitals</option>
													<option value="Childrens" {{ request()->get('clinicType') == 'Childrens' ? 'selected' : '' }}>Childrens</option>
													<option value="Psychiatric" {{ request()->get('clinicType') == 'Psychiatric' ? 'selected' : '' }}>Psychiatric</option>
												</select>
											</div>
                                             @endif


                                           {{-- </form> --}}
                                         </div>
                                         <div>
                                           <div class="d-flex start-of-section mt-3">
                                             <i class="fa fa-caret-up mr-2 mt-1" aria-hidden="true"></i>
                                             <p>Location</p>
                                           </div>
                                             <div class="row">
                                                 <div class="col-md-6">
                                                     <label for="exampleInputEmail1">States</label>
                                                     <select class="form-control" id="clinicState" name="state" onchange="getCities()">
                                                         @if(!empty($states))
                                                             <option value="">Select State</option>
                                                             @foreach($states as $list)

                                                                 <option value="{{$list['state_id'] ?? ''}}" {{  request()->get('state') == $list['state_id'] ? 'selected' : '' }}>{{$list['state_name'] ?? ''}}</option>
                                                             @endforeach
                                                         @else
                                                             <option value="-1">No State found</option>
                                                         @endif
                                                     </select>
                                                 </div>
                                                 <div class="col-md-6">
                                                  <label for="id_label_single">
                                                    City</label>
                                                     <select class="form-control clinicCity" name="city" id="clinicCity" onchange="$('#cinicPostCode').val('')">
                                                         <option value="">Select state first</option>
                                                     </select>

                                                 </div>

                                             </div>
                                             <div class="form-group">
                                               <label for="exampleInputEmail1">Zip Code</label>
                                               <input type="text" class="form-control" id="cinicPostCode" aria-describedby="emailHelp" name="zip" value="{{ request()->get('zip') }}" placeholder="Enter Zip Code" />
                                             </div>

                                             <div class="form-group">
                                               <label for="exampleInputEmail1">Search Radius (Miles)</label>
                                               <div id="searchRadius" class="single-slider"> </div>
                                               <input type="hidden" id="radius-input" name="radius" value="{{ request()->get('radius') }}" />
                                             </div>

                                               <div class="d-flex advance-search-panel-button advance-search">
                                                 <button class="btn btn-cancel w-50 advance-close-btn">Cancel</button>
                                                 <button id="filterSearch" type="button" class="btn btn-primary w-50">Search</button>
                                               </div>
                                         </div>
                                       </div>
                                     </div>
                                   </form>
                               </div>

                               <div class="hospital-panel popup-none">
                               </div>
                             </div>
                           </div>
                         </div>

                       <!--REVIEW MODAL-->
                       <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                         <div class="modal-dialog">
                           <div class="modal-content">
                             <div class="modal-header border-bottom-0">
                               <h5 class="modal-title" id="exampleModalLabel">
                                 Write a Review
                               </h5>
                               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                 <span aria-hidden="true">&times;</span>
                               </button>
                             </div>
                             <div class="modal-body">
                               <div class="doctor-review d-flex">
                                 <div class="doctor-image">
                                   <img src="{{ asset('html/assets/img/jane.svg')}}" class="rounded" alt="" />
                                 </div>
                                 <div class="doctor-detail ml-2">
                                   <p class="doctor-name mb-0">Jane Peterson</p>
                                   <p class="doctor-address">
                                     Therapist at Hospital for Special Surgery
                                   </p>
                                 </div>
                               </div>
                               <div class="review-rating-stars">
                                 <p>
                                   <img src="{{ asset('html/assets/img/review-rating-svg.svg')}}" alt="" />
                                 </p>
                               </div>
                               <div class="doctor-to-review">
                                 <p for="" class="mb-0">Review</p>
                                 <textarea id="w3review" placeholder="Write Your Feedback" name="w3review" rows="8" cols="50">
                                     </textarea>
                               </div>
                             </div>
                             <div class="modal-footer border-top-0">
                               <div class="row w-100">
                                 <div class="col-md-6 p-0">
                                   <button type="button" class="btn btn-cancel w-100" data-dismiss="modal">
                                     Cancel
                                   </button>
                                 </div>
                                 <div class="col-md-6 send-btn p-0">
                                   <button type="button" class="btn btn-primary w-100">
                                     Send
                                   </button>
                                 </div>
                               </div>
                             </div>
                           </div>
                         </div>
                       </div>

                       <div id="Sidenav" class="sidenav-comparison comparison-popup">
                           <div class="pl-5 pr-5 comparison-container">
                               <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                               <div class="row">
                                   <h3 class="heading col-md-3 mt-2 mb-4 ml-0">Comparison</h3>
                               </div>
                               <div class="mt-2 procedure-comparison-list">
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

                                   <div class="d-flex scrolling-card-margin">
                                    @for($i = 1; $i <=4; $i++)
                                          <div class="d-flex align-items-center empty-comparison-slot text-center pointer">
                                              <div class="p-2"><i class="fa fa-plus"></i><h4>Add Facility</h4>
                                                  <p>Click to add from saved locations</p>
                                              </div>
                                          </div>
                                      @endfor
                                  </div>
                               </div>

                           </div>
                       </div>

                       </div>
                       <!--END OF REVIEW MODAL-->
                     </main>

                   @endsection


                   @section('script')
                   <script src="{{ URL::to('js/doctor.js') }}"></script>
                   <script src="{{ URL::to('js/procedure.js') }}"></script>
                   <script src="{{ URL::to('js/hospital.js') }}"></script>
                   <script src="{{ URL::to('js/medication.js') }}"></script>


                   <script src="https://twitter.github.io/typeahead.js/js/handlebars.js" integrity="sha384-1sJskIUwWvF6Z7QcxlRoguEqwtUFE/qOHY4A8Q0c8eFV0krwtquJJhCAQfCcY5Wf" crossorigin="anonymous"></script>


                   <script>
                            var device = 'desktop'; //initiate as false
                            // device detection
                            if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent) 
                                || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) { 
                                device = 'mobile';
                            }


                        function toggleEllipsis(ele, procCost) {
                          if (ele.find('.procedure_desc').hasClass('text-ellipsis')) {
                            ele.find('.procedure_desc').removeClass('text-ellipsis'); 
                            $(`.${procCost}`).hide();
                          }
                          else {
                            ele.find('.procedure_desc').addClass('text-ellipsis'); 
                            $(`.${procCost}`).show();
                          }
                        }

						function updateTotalComparisonDifference(facilityId) {
							var currentProcedureTotalPrice = parseFloat($(`#totalPrice${facilityId}`).attr('data-total-price'));
							var currentProcedureTotalMinPrice = parseFloat($(`#totalMinPrice${facilityId}`).attr('data-total-min-price'));

							// console.log(currentProcedureTotalMinPrice);
							$('.compare-prices').each(function() {
								var totalP = 0;
								var totalMinP = 0;

								var tmpFacilityId = $(this).attr('facility-id');

								if (facilityId != tmpFacilityId) {
									totalP = parseFloat($(`#totalPrice${tmpFacilityId}`).attr('data-total-price')) - currentProcedureTotalPrice;

									if (currentProcedureTotalMinPrice == undefined || currentProcedureTotalMinPrice == 0) {
										currentProcedureTotalMinPrice = currentProcedureTotalPrice;
									}

									if (currentProcedureTotalMinPrice != 0) {
										let tempMinPrice = parseFloat($(`#totalMinPrice${tmpFacilityId}`).attr('data-total-min-price'));
										// console.log(tempMinPrice);
										if (tempMinPrice != 0) {
											totalMinP = tempMinPrice - currentProcedureTotalMinPrice;
										} else {
											totalMinP = 0;
										}
									}
								}
								
						
								$(this).find('.total-price-diff').removeClass('d-none');

								if (totalP > 0) {
									$(this).find('.total-price-diff').removeClass('text-primary text-danger text-success').addClass('text-danger');
									$(this).find('.total-price-diff').html(`<i class="fa fa-arrow-up" aria-hidden="true"></i> $${totalP.toFixed(2)}`);
								}
								else if (totalP < 0) {
									var x = String(totalP).substr(1);
									$(this).find('.total-price-diff').removeClass('text-primary text-danger text-success').addClass('text-success');
									$(this).find('.total-price-diff').html(`<i class="fa fa-arrow-down" aria-hidden="true"></i> $${parseFloat(x).toFixed(2)}`);
								}
								else if (totalP == 0) {
									$(this).find('.total-price-diff').removeClass('text-primary text-danger text-success').addClass('text-primary');
									$(this).find('.total-price-diff').text("");
								}

								//total min price diff calcilate
								if (totalMinP > 0) {
									$(this).find('.total-min-price-diff').removeClass('text-primary text-danger text-success').addClass('text-danger');
									$(this).find('.total-min-price-diff').html(`<i class="fa fa-arrow-up" aria-hidden="true"></i> $${totalMinP.toFixed(2)} - `);
								}
								else if (totalMinP < 0) {
									var x = String(totalMinP).substr(1);
									$(this).find('.total-min-price-diff').removeClass('text-primary text-danger text-success').addClass('text-success');
									$(this).find('.total-min-price-diff').html(`<i class="fa fa-arrow-down" aria-hidden="true"></i> $${parseFloat(x).toFixed(2)} - `);
								}
								else if (totalMinP == 0) {
									$(this).find('.total-min-price-diff').removeClass('text-primary text-danger text-success').addClass('text-primary');
									$(this).find('.total-min-price-diff').text("");
								}

								$(this).find('.total-price-diff').attr('t-price', totalP);
								$(this).find('.total-min-price-diff').removeClass('d-none');
								$(this).find('.total-min-price-diff').attr('t-price', totalMinP);
							});
						}

                        function getGeoBoundingProcedures(neLat, neLng, swLat, swLng) {

                            let url = '{{ route("elasticsearch.geo-box-hospitals") }}';
                            let searchQuery = $('#procedureSearch').val();

                            let geoBoxData = {
                                _token: '{{ csrf_token() }}',
                                neLat: neLat,
                                neLon: neLng,
                                swLat: swLat,
                                swLon: swLng,
                                query: searchQuery,
                                zip: "{{ request()->get('zip') }}",
                            };

                            // console.log(geoBoxData);

                            if (searchQuery == '') {
                                $('#map').addClass('small-loader');

                                $.post(url, geoBoxData, function(response) {

                                    $('#hospitalListGeoBounding').html(response['view']);

                                    response['result'].forEach(row => {
                                        // console.log(row);

                                        geojson = {
                                            type: "FeatureCollection",
                                            features: [
                                                {
                                                    type: "Feature",
                                                    geometry: {
                                                        type: "Point",
                                                        coordinates: [row['location']['lon'], row['location']['lat']],
                                                    },
                                                    properties: {
                                                        title: "Mapbox",
                                                        id: row['id'],
                                                        description: row['name'],
                                                        initials: row['initials'],
                                                    },
                                                },
                                            ],
                                        };

                                        drawOnMap(geojson, row['location']['lat'], row['location']['lon'], 'procedure', false);

                                    });


                                    $('#map').removeClass('small-loader');

                                })
                            }





                       }

                   $('.doc-proc-search-form .doctorSearch').keydown(function (e) {
                      if (e.keyCode == 13) {
                          let _doctorData = getDoctorParameterList();
                          drList(_doctorData, 'w');
                          e.preventDefault();
                          return false;
                      }
                  });

                  $('.doc-proc-search-form .medicationSearch').keydown(function (e) {
                      if (e.keyCode == 13) {
                        e.preventDefault();
                          let _medicationData = getMedicationParameterList();
                          medicationList(_medicationData);
                          return false;
                      }
                  });

                    // select service settings
                    $(document).on('change', '#selectServiceSetting', function(e) {
                        let currentService = $(this).val();
                        console.log(currentService);

                        $('.service-setting').hide();
                        $(`.${currentService}`).show();
                    });

                  $(document).on('click', 'img.show-content', function(e) {
                    // console.log();
                    if ($(this).attr('rotation') == '0') {
                      $(this).css('transform', `rotate(180deg)`);
                      $(this).attr('rotation', '180');
                    }
                    else {
                      $(this).css('transform', `rotate(0deg)`);
                      $(this).attr('rotation', '0');
                    }
                  });

                  $(document).on('click', '.search-within-area-btn', function(e) {
                    var $this = $(this);
                    let searchIcon = $this.html();
                    @if (request()->get('type') != 'doctor' && request()->get('type') != 'medication')
                    $this.html('<i class="fa fa-circle-o-notch fa-spin fa-fw"></i> Search this area');
                    @endif

                    let neLat = $this.attr('data-nelat');
                    let neLng = $this.attr('data-nelng');
                    let swLat = $this.attr('data-swlat');
                    let swLng = $this.attr('data-swlng');
                    let searchQuery = $('#procedureSearch').val();

                    let url = '{{ route("elasticsearch.geo-box-hospitals") }}';
                    let geoBoxData = {
                      _token: '{{ csrf_token() }}',
                      neLat: neLat,
                      neLon: neLng,
                      swLat: swLat,
                      swLon: swLng,
                      query: searchQuery,
                      zip: "{{ request()->get('zip') }}",

                    };

                    $.post(url, geoBoxData, function(response) {
                      // console.log(response);

                      if (response.length == 0) {
                        toastr.info("No Facility found in the area");
                        $this.html(searchIcon);
                        return false;
                      }

                      // response = JSON.parse(response);
                    //   console.log(response);


                        $('#hospitalListGeoBounding').html(response['view']);


                      response['result'].forEach(row => {
                        // console.log(row);

                        geojson = {
                            type: "FeatureCollection",
                            features: [
                                {
                                    type: "Feature",
                                    geometry: {
                                        type: "Point",
                                        coordinates: [row['location']['lon'], row['location']['lat']],
                                    },
                                    properties: {
                                        title: "Mapbox",
                                        id: row['id'],
                                        description: row['name'],
                                        initials: row['initials'],
                                    },
                                },
                            ],
                        };

                        drawOnMap(geojson, row['location']['lat'], row['location']['lon'], 'procedure', false);

                        $this.html(searchIcon);

                      });




                    })

                  });

                    function getMedicationParameterList() {

                      let _medicationListRoute = `{{ route('medication.list') }}`;
                      let token = `{{ csrf_token() }}`;
                      let _zip = $('#cinicPostCode').val();
                      let _state = $('#clinicState').val();
                      let _city = $('#clinicCity').val();

                      

                      let _medicationSearch = $('.medicationSearch').val();
                    
                      return _data = {
                        route: _medicationListRoute,
                        _token: token,
                        medicationSearch: _medicationSearch,
                        zip: _zip,
                        state: _state,
                        city: _city,
                      }

                    }

                    function getDoctorParameterList() {
                      let _zip = $('#cinicPostCode').val();
                      let _state = $('#clinicState').val();
                      let _city = $('#clinicCity').val();
                      let _radius = $('#radius-input').val();
                      let _sortBy = $('#sortBy').val();
                      let _specialty = $('#specialty').val();

                      let _minPrice = $('#startingPrice').val() || 0;
                      let _maxPrice = $('#endingPrice').val() || 99999;

                      let _drListRoute = `{{ route('dr.list') }}`;
                      let token = `{{ csrf_token() }}`;

                      let _lat = "{{ $location['lat'] }}";
                      let _lng = "{{ $location['lng'] }}";
                      let _doctorSearch = $('.doctorSearch').val();
                      let _location = {
                        lat: _lat,
                        lng: _lng
                      };


                      return _data = {
                        zip: _zip,
                        state: _state,
                        city: _city,
                        radius: _radius,
                        sortBy: _sortBy,
                        minPrice: _minPrice,
                        maxPrice: _maxPrice,
                        route: _drListRoute,
                        page: doctorsPage,
                        _token: token,
                        location: _location,
                        specialty: _specialty,
                        docSearch: _doctorSearch
                      }
                    }

                    @if (request()->get('type') == 'doctor')
                        var doctorListScrollOffset = 143;
                        var doctorsPage = 1;
                        let _doctorData = getDoctorParameterList();
                        drList(_doctorData, 'a');

                    @elseif (request()->get('type') == 'procedure')
                        let _procedureData = getLatestParamsForProcedure();
                        proceduresList(_procedureData);

                    @elseif (request()->get('type') == 'hospital')
                        let _hospitalData = getLatestParamsForHospital();
                        hospitalList(_hospitalData);
                    @elseif (request()->get('type') == 'medication')
                        let _medicationData = getMedicationParameterList();
                        medicationList(_medicationData);
                    @endif


                       $(".hide-content").on("click", function () {

                           $(this).parents('.hospital-popup').find(".show-content")
                               .removeClass("d-none");
                           $(this).parents('.hospital-popup').find(".hide-content")
                               .addClass("d-none");


                       });
                       $(".show-content").on("click", function () {

                           $(this).parents('.hospital-popup').find(".hide-content")
                               .removeClass("d-none");
                           $(this).parents('.hospital-popup').find(".show-content")
                               .addClass("d-none");


                       });

                      //  $(document).on('click','.compare-prices',function () {
                      //      var $this = $(this);
                      //      $this.siblings().removeClass('active');
                      //      $this.addClass('active');
                      //      var price = parseFloat($this.find('.procedure-price').data('price'));

                      //      $('.compare-prices').each(function() {
                      //          var other_price = parseFloat($(this).find('.procedure-price').data('price'));
                      //          var new_price = 0;
                      //          if(price > other_price){
                      //              new_price = price - other_price;
                      //              $(this).find('.new-price').removeClass('d-none text-danger').addClass('text-success').html('<i class="fa fa-arrow-down" aria-hidden="true"></i>  (-$'+parseFloat(new_price)+')');
                      //          }else if(price < other_price){
                      //              new_price = other_price - price;
                      //              $(this).find('.new-price').removeClass('d-none text-success').addClass('text-danger').html('<i class="fa fa-arrow-up" aria-hidden="true"></i>  (+$'+parseFloat(new_price)+')');
                      //          }
                      //          else if(price == other_price){
                      //              $(this).find('.new-price').removeClass('d-none text-danger').addClass('text-success').html('$0');
                      //          }
                      //          $this.find('.new-price').addClass('d-none')
                      //      });
                      //  });

    $(document).on('click','.pro-w-price',function () {

		var $this = $(this);
		var procedureIDclicked = $this.attr('procedure-id');

		$('.pro-w-price').removeClass('pp-active');

		$this.addClass('pp-active');

		$('.compare-prices').removeClass('active');
		$this.parent().closest('.compare-prices').addClass('active');
		



		//  console.log(currentProcedureTotalPrice, currentProcedureTotalMinPrice);

		// current procedure select price;;
		var price = parseFloat($this.find('.procedure-price').data('price'));
		$this.find('.new-min-price').attr('p-price', 0);
		$this.find('.new-min-price').html('');


		$(document).find('.pro-w-price').each(function() {

			// console.log($(this));
			let fId = $(this).parent().closest('.compare-prices').attr('facility-id');
			let dId = $(this).parent().closest('.compare-prices').attr('data-id');

			// console.log(fId);

			var other_price = parseFloat($(this).find('.procedure-price').data('price'));
			var other_min_price = parseFloat($(this).find('.procedure-min-price').data('min-price'));

			var new_price = 0;
			var new_min_price = 0;

			if(price > other_price){
				new_price = price - other_price;
				new_min_price = price - other_min_price;
				//  totalPriceDiff.push([new_price, '-', fId, dId]);
				$(this).find('.new-price').attr('p-price', -new_price);
				$(this).find('.new-price').removeClass('d-none text-danger').addClass('text-success').html('<i class="fa fa-arrow-down" aria-hidden="true"></i> $'+parseFloat(new_price).toFixed(2));

				// min price diff
				if (!(new_min_price == 'undefined' || new_min_price == '' || isNaN(new_min_price))) {
					$(this).find('.new-min-price').attr('p-price', -new_min_price);
					$(this).find('.new-min-price').removeClass('d-none text-danger').addClass('text-success').html('<i class="fa fa-arrow-down" aria-hidden="true"></i> $'+parseFloat(new_min_price).toFixed(2)+' - ');
				}

			}else if(price < other_price){
				new_price = other_price - price;
				if (other_min_price != 0) {
					new_min_price = other_min_price - price;
				}
				// console.log(other_min_price, price);

				//  totalPriceDiff.push([new_price, '+', fId, dId]);
				$(this).find('.new-price').attr('p-price', new_price);
				$(this).find('.new-price').removeClass('d-none text-success').addClass('text-danger').html('<i class="fa fa-arrow-up" aria-hidden="true"></i> $'+parseFloat(new_price).toFixed(2));

				// min price diff
				if (!(new_min_price == 'undefined' || new_min_price == '' || isNaN(new_min_price))) {
					$(this).find('.new-min-price').attr('p-price', new_min_price);

					if (new_min_price > 0) {
						$(this).find('.new-min-price').removeClass('d-none text-success').addClass('text-danger').html('<i class="fa fa-arrow-up" aria-hidden="true"></i> $'+parseFloat(new_min_price).toFixed(2)+' - ');
					}
					else if (new_min_price < 0) {
						$(this).find('.new-min-price').removeClass('d-none text-danger').addClass('text-success').html('<i class="fa fa-arrow-down" aria-hidden="true"></i> $'+parseFloat(new_min_price).toFixed(2)+' - ');
					}
				}
			}
			else if(price == other_price){
				$(this).find('.new-price').attr('p-price', new_price);
				$(this).find('.new-price').removeClass('d-none text-danger').addClass('text-success').html('$0');
				if (other_min_price != 0) {
					new_min_price = other_min_price - price;
				}

				// min price diff
				if (!(new_min_price == undefined || new_min_price == '' || isNaN(new_min_price))) {
					$(this).find('.new-min-price').attr('p-price', new_min_price);

					if (new_min_price > 0) {
						$(this).find('.new-min-price').removeClass('d-none text-success').addClass('text-danger').html('<i class="fa fa-arrow-up" aria-hidden="true"></i> $'+parseFloat(new_min_price).toFixed(2)+' - ');
					}
					else if (new_min_price < 0) {
						$(this).find('.new-min-price').removeClass('d-none text-danger').addClass('text-success').html('<i class="fa fa-arrow-down" aria-hidden="true"></i> $'+parseFloat(new_min_price).toFixed(2)+' - ');
					}

				}
			}


			let divTotalPriceDiff = $this.parent().closest('.compare-prices').find('.total-price-diff');
			divTotalPriceDiff.removeClass('d-none');
			// divTotalPriceDiff.text(totalPriceDiff[fId]);

			$this.find('.new-price').addClass('d-none');
			$this.find('.new-min-price').addClass('d-none');

		});

		//getting current hospital tota; price;
		var facilityId = $this.parent().closest('.compare-prices').attr('facility-id');
		updateTotalComparisonDifference(facilityId);

	});

                       $(document).on('click','.remove-procedure',function () {
                           var $this = $(this).parents('.compare-prices');
                           $this.addClass('d-flex align-items-center empty-comparison-slot text-center').removeClass('compare-prices');
                           $this.html('<div class="p-2"><i class="fa fa-plus"></i><h4>Add Facility</h4><p>Click to add from saved locations</p></div>')
                       });
                       $(document).on('click','.empty-comparison-slot',function () {
                            $(".saved-favorites")
                                .removeClass("d-none");
                            $(".mobile-view")
                                .addClass("d-none");
                            $(".favorite-icon").css("background-color", "#5552E9");
                            $(".favorite-icon i").css("color", "#fff");
                       });

                        // $(".sortable-procedure").sortable();
                        // $(".sortable-procedure").disableSelection();


			$(document).on('click','.add-procedure-to-comparison',function () {
				openNav();
				$('body').addClass('loader');
				var procedure = $(this).data('procedure');
				var minProcedure = $(this).data('price-min-procedure');
				let stop = false;
				var sameHospital = false;
				var $mainThis = $(this);

				$(document).find('.compare-prices').map(function() {
					let dId = $(this).attr('data-id');
					if (procedure == dId) {
					toastr.info('Procedure already added in the comparison list');
					stop = true;
						return;
					}
				});

				if (stop){
					$('body').removeClass('loader');
					return;
				}

				$.ajax({
					/* the route pointing to the post function */
					url: `{{ url('procedures-by-id') }}/${procedure}?minProcedure=${minProcedure}&device=${device}`,
					type: 'GET',
					dataType: 'JSON',
					success: function (response) {

						//  console.log(response);
						if (!response.status) {
							$('body').removeClass('loader');
							toastr.error(response.message);
							return false;
						}

						// check if procedure is same then add it in same hospital,
						$(document).find('.compare-prices').map(function() {
							let fId = $(this).attr('facility-id');
							if (response.procedure.facility_id == fId) {

								let totalMinPrice = 0;
								// check if procedure is already exist in the same facility
								$(`#sameFacilityProcedures${fId} .pro-w-price`).map(function() {
									let pId = $(this).attr('procedure-id');

									if (procedure == pId) {
										toastr.info('Procedure already added in the comparison list of facility');
										stop = true;
										return;
									}
								});

								sameHospital = true;
								return;
							}
						});

						if (stop) {
							$('body').removeClass('loader');
							return;
						}


						if (sameHospital) {
							// toastr.info("Facility is same!!!");
							$(`#sameFacilityProcedures${response.procedure.facility_id}`).append(response.sameFacilityProcedure);
							$(`#sameFacilityProcedures${response.procedure.facility_id}`).children('.row').last().find('.pro-w-price').click();
						}
						else {
							if($('.comparison-popup .empty-comparison-slot').length == 0 ){
							//     //  $('.comparison-popup .compare-prices').remove();
							//      for (var i = 1; i <= 2; i++){
									$('.comparison-popup .scrolling-card-margin').append('<div class="d-flex align-items-center empty-comparison-slot text-center pointer"><div class="p-2"><i class="fa fa-plus"></i><h4>Add Facility</h4><p>Click to add from saved locations</p></div></div>');
							//      }
							}

							// d-flex scrolling-card-margin
							var $this = $('.comparison-popup .empty-comparison-slot').first();
							if(response.status == true){
								$this.addClass('compare-prices mx-2 mt-2').removeClass('d-flex align-items-center empty-comparison-slot text-center');
								$this.attr('data-id', response.procedure.id);
								$this.attr('facility-id', response.procedure.facility_id);
								$this.first().html(response.data);
								openNav();
								$this.click();
							}
						}

						// calculating the total prices of total procedures in facility.
						let totalMinPrice = 0;
						let totalMaxPrice = 0;
						let $totalMinPriceFid = $(`#totalMinPrice${response.procedure.facility_id}`);

						$(`#sameFacilityProcedures${response.procedure.facility_id} .pro-w-price`).map(function() {

							let minP = parseFloat($(this).find('.procedure-min-price').data('min-price'));
							let maxP = parseFloat($(this).find('.procedure-price').data('price'));

							if (minP == undefined || minP == '' || isNaN(minP)) {
								if (totalMinPrice > 0) {
									minP = maxP;
								} else {
									minP = 0;
								}
							}
							else {
								$totalMinPriceFid.removeClass('d-none');
							}


							totalMinPrice += minP;
							totalMaxPrice += maxP;

						});

						// Adding total max, min prices of procedures in same facility
						let $totalMaxPriceFid = $(`#totalPrice${response.procedure.facility_id}`);
						$totalMaxPriceFid.text(`$${totalMaxPrice.toFixed(2)}`);
						$totalMaxPriceFid.attr('data-total-price', totalMaxPrice);

						$totalMinPriceFid.text(`$${totalMinPrice.toFixed(2)} - `);
						$totalMinPriceFid.attr('data-total-min-price', totalMinPrice);

						$(`#sameFacilityProcedures${response.procedure.facility_id}`).children('.row').last().find('.pro-w-price').click();


						updateTotalComparisonDifference(response.procedure.facility_id);
					},
					complete: function (response) {
						$('body').removeClass('loader');
					}
				});
			});

                       //wRunner plugin initialization in jQuery
                       var singleSlider = wRunner({
                           roots: document.querySelector('.single-slider'),
                           direction: 'horizontal',
                           limits: {
                               minLimit: 0,
                               maxLimit: 100
                           },
                           singleValue: {{ request()->get('radius') ? request()->get('radius') : 50 }},

                       });


                        function getLatestParamsForProcedure() {
                          let _zip = $('#cinicPostCode').val();
                          let _state = $('#clinicState').val();
                          let _city = $('#clinicCity').val();
                          let _radius = $('#radius-input').val();
                          console.log(_radius);
                        //   let radius = $("#searchRadius").find('.wrunner__valueNote').html();

                          let _sortBy = $('#sortBy').val();
                          let _clinicType = $('#clinicType').val();

                          let _minPrice = $('#startingPrice').val() || 0;
                          let _maxPrice = $('#endingPrice').val() || 99999;

                          let _procedureListRoute = `{{ route('elasticsearch.procedures') }}`;
                          let token = `{{ csrf_token() }}`;

                          let _lat = "{{ $location['lat'] }}";
                          let _lng = "{{ $location['lng'] }}";
                          let _procedureSearch = $('#procedureSearch').val();
                          let _location = {
                            lat: _lat,
                            lng: _lng
                          };




                          let _data = {
                            zip: _zip,
                            state: _state,
                            city: _city,
                            radius: _radius,
                            sortBy: _sortBy,
                            minPrice: _minPrice,
                            maxPrice: _maxPrice,
                            route: _procedureListRoute,
                            _token: token,
                            location: _location,
                            procedureSearch: _procedureSearch,
                            clinicType: _clinicType
                          }

                        // @if (request()->get('type') == 'hospital')

                        //         _data['hospitalSearch'] = "{{ request()->get('hospitalSearch') }}",
                        //         _data['searchType'] = 'hospital'


                        // @endif

                        return _data;
                        }


                        function getLatestParamsForHospital() {
                          let _zip = $('#cinicPostCode').val();
                          let _state = $('#clinicState').val();
                          let _city = $('#clinicCity').val();
                          let _radius = $('#radius-input').val();
                        //   console.log(_radius);
                        //   let radius = $("#searchRadius").find('.wrunner__valueNote').html();

                          let _sortBy = $('#sortBy').val();
                          let _clinicType = $('#clinicType').val();

                          let _minPrice = $('#startingPrice').val() || 0;
                          let _maxPrice = $('#endingPrice').val() || 99999;

                          let _hospitalListRoute = `{{ route('elasticsearch.hospitals') }}`;
                          let token = `{{ csrf_token() }}`;

                          let _lat = "{{ $location['lat'] }}";
                          let _lng = "{{ $location['lng'] }}";
                          let _hospitalSearch = $('#hospitalSearch').val();
                          let _location = {
                            lat: _lat,
                            lng: _lng
                          };




                          let _data = {
                            zip: _zip,
                            state: _state,
                            city: _city,
                            radius: _radius,
                            sortBy: _sortBy,
                            minPrice: _minPrice,
                            maxPrice: _maxPrice,
                            route: _hospitalListRoute,
                            _token: token,
                            location: _location,
                            hospitalSearch: _hospitalSearch,
                            clinicType: _clinicType
                          }

                        // @if (request()->get('type') == 'hospital')

                        //         _data['hospitalSearch'] = "{{ request()->get('hospitalSearch') }}",
                        //         _data['searchType'] = 'hospital'


                        // @endif

                        return _data;
                        }

                        function removeProcedure(pId, fId = '') {
                          $(".pro-w-price").map(function() {
                            let proId = $(this).attr('procedure-id');
                            if (pId == proId) {
                              let procedurePrice = $(this).find(`.procedure-price`).attr('data-price');
                              let procedureMinPrice = $(this).find(`.procedure-min-price`).attr('data-min-price');

                              console.log(procedureMinPrice);

                              if (procedureMinPrice == undefined || procedureMinPrice == '' || isNaN(procedureMinPrice)) {
                                  procedureMinPrice = procedurePrice;
                              }

                              let totalPrice = parseFloat($(`#totalPrice${fId}`).data('total-price')) - parseFloat(procedurePrice);
                              $(`#totalPrice${fId}`).text(totalPrice.toFixed(2));
                              $(`#totalPrice${fId}`).attr('data-total-price', totalPrice);


                              let totalMinPrice = parseFloat($(`#totalMinPrice${fId}`).data('total-min-price')) - parseFloat(procedureMinPrice);
                              $(`#totalMinPrice${fId}`).text('$'+totalMinPrice.toFixed(2)+' - ');
                              $(`#totalMinPrice${fId}`).attr('data-total-min-price', totalMinPrice);


                              $(this).remove();



                              if (facilityProcedures(fId) <= 0) {
                                removeFacility(fId);
                                console.log("Remove " + fId);
                              }
                            }
                          })
                        }

                        function facilityProcedures(fId) {
                          return $(`#sameFacilityProcedures${fId}`).find('.pro-w-price').length;
                        }

                        function removeFacility(fId) {
                          $('.compare-prices').map(function() {
                            let facId = $(this).attr('facility-id');
                            if (facId == fId) {
                              $(this).remove();
                            }
                          })
                        }

                        function clearAllFacilityProcedures(){
                          $('.compare-prices').remove();
                          $('.empty-comparison-slot').remove();
                          for (let _blankProcedure = 0; _blankProcedure < 4; _blankProcedure++) {
                            blankProcedure();
                          }

                        }

                        function blankProcedure() {
                          $('.comparison-popup .procedure-comparison-list').append('<div class="d-flex align-items-center empty-comparison-slot text-center pointer"><div class="p-2"><i class="fa fa-plus"></i><h4>Add Facility</h4><p>Click to add from saved locations</p></div></div>');
                        }




                        function stripHtml(html)
                        {
                          let tmp = document.createElement("DIV");
                          tmp.innerHTML = html;
                          return tmp.textContent || tmp.innerText || "";
                        }




                       function showZip(){
                           if($("#zipDetails").html() == ''){
                               $("#zipDetails").html("{{$location['zip']}}");
                           }else{
                               $("#zipDetails").html('');
                           }
                       }
                       function getCities(){
                           $('body').addClass('loader');
                           let state = $("#clinicState").val();
                           if (state == '')
                            {
                              state = '-1';
                            }
                           $.ajax({
                               /* the route pointing to the post function */
                               url: "{{ url('cities') }}/"+state,
                               type: 'GET',
                               dataType: 'JSON',
                               success: function (response) {
                                //  console.log(response);
                                   $('#clinicCity').html(response.data);
                                   $("#clinicCity").val("{{ request()->get('city') }}");

                               },
                               complete: function (response) {
                                   $('body').removeClass('loader');
                               }
                           });
                       }
                       $(document).ready(function() {

            @if(request()->get('type') == 'doctor')
						$('.sidebar-content').on('scroll', function() {
							if($('.sidebar-content').scrollTop() + $('.sidebar-content').height() - doctorListScrollOffset >= $('#pills-tabContent').height() ){

                console.log(($('.sidebar-content').scrollTop() + $('.sidebar-content').height() - doctorListScrollOffset), $('#pills-tabContent').height());


                _data.page += 1;
                // console.log(_data);
                drList(_data, 'a');

								return false;
							}
						});
            @endif


                        $('.clinicCity').select2({
                          theme: 'bootstrap'
                        });

                        $('#sortBy').on('change', function() {
                          let sortBy = $('#sortBy').val();
                          if (sortBy == 'price') {
                            $('#price-range').show();
                          }
                          else {
                            $('#price-range').hide();
                            $('#price-range input').val('');
                          }

                          if (sortBy == 'specialty') {
                            $('#specialty-textbox').show();
                          }
                          else {
                            $('#specialty-textbox').hide();
                            $('#specialty-textbox input').val('');
                          }
                        });

                        $('input.procedureSearch').bind("typeahead:selected", function () {
                          // $('.procedure-form').submit();
                          let $this = $(this);
                          // console.log(stripHtml($this.val()));
                          //$('.procedureSearch').val();
                          // console.log($this.val().text());
                          $(".procedureSearch").typeahead('val', stripHtml($this.val()))
                          let _procedureData = getLatestParamsForProcedure();

                          proceduresList(_procedureData);

                        });


                        $('#hospitalSearch').bind("typeahead:selected", function () {
                            let $this = $(this);
                            let result = $this.val().split(',');

                            $('#cinicPostCode').val(result[1].trim());
                            $('#clinicState').val(result[2].trim());
                            $('#clinicCity').val(result[3].trim());

                            $(".hospitalSearch").typeahead('val', result[0].trim());

                            let _hospitalData = getLatestParamsForHospital();
                            hospitalList(_hospitalData, map);
                        });






                           $(document).on("click", ".pin-location", function () {
                               if (navigator.geolocation) {
                                   navigator.geolocation.getCurrentPosition(showPosition);
                               } else {
                                   x.innerHTML = "Geolocation is not supported by this browser.";
                               }
                           })

                           $('#clinicState').change();
                     });



                     var doctorFilterIcon = document.getElementById('doctor-advance-filter');
                     var procedureFilterIcon = document.getElementById('procedure-advance-filter');
                     var doctorProcedureList = document.getElementById('doctor-procedure-list');
                     var mobileCurrentLocation = document.getElementById('mobile-current-location');

                     $(document).ready(function() {
                       $('#doctor-advance-filter').on('click', function() {
                           $('#type-field').val('doctor');
                         if (doctorFilterIcon.src.match("{{ asset('html/assets/img/filter.svg') }}")) {
                           doctorFilterIcon.src = "{{ asset('html/assets/img/filter-2.svg') }}";
                           $('.doctor-popup').removeClass('clicked-class');
                           $('.hospital-popup').removeClass('clicked-class');
                         $('.advance-search-panel').removeClass('popup-none').addClass('popup-block');
                         $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
                         $('.doctor-panel').removeClass('popup-block').addClass('popup-none');

                         } else {
                           doctorFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
                             $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
                         }
                       });

                       $('#procedure-advance-filter').on('click', function() {
                           $('#type-field').val('procedure');
                         if (procedureFilterIcon.src.match("{{ asset('html/assets/img/filter.svg') }}")) {
                           procedureFilterIcon.src = "{{ asset('html/assets/img/filter-2.svg') }}";
                           $('.doctor-popup').removeClass('clicked-class');
                           $('.hospital-popup').removeClass('clicked-class');
                             $('.advance-search-panel').removeClass('popup-none').addClass('popup-block');
                             $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
                             $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                         } else {
                           procedureFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
                             $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
                         }
                       });

                        $('.nav-item a.btn-procedure').on('click', function() {
                            $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
                            if($(this).text() == "PROCEDURES"){
                                $('#procedureform')[0].submit();
                            }
                            else if ($(this).text() == "DOCTORS"){
                                $('.doc-proc-search-form')[0].submit();
                            }
                            else if ($(this).text() == "HOSPITALS"){
                                $('#hospitalform')[0].submit();
                            }
                            $('body').addClass('loader');
                        });

                         $(document).on('click','.comparison-popup-btn', function() {


                             var $this = $(this);
                             $('.hospital-popup').removeClass('clicked-class');
                             $(this).parents('.hospital-popup').addClass('clicked-class');
                             $('.hospital-popup .collapse.active').removeClass('active');
                             $this.parents('.collapse').addClass('active');
                             $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
                             $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
                             $('.doctor-panel').addClass('popup-none').removeClass('popup-block');

                             $('body').addClass('loader');

                             var distance = '1';
                             var lat = "{{ $location['lat'] }}";
                             var lng = "{{ $location['lng'] }}";

                             var procedureId = $this.data('id');
                             let tableId = $this.attr('procedure-id');
                             $.ajax({
                               /* the route pointing to the post function */
                                 url: `{{ url('get-procedure-comparison-list') }}/${procedureId}?tableId=${tableId}&device=${device}`,
                                 type: 'GET',
                                 dataType: 'JSON',
                                 data:{latitude:lat, longitude:lng, distance:distance, rating:'', price:''},
                                 success: function (response) {
                                    // console.log(response);
                                    openNav();

                                     if(response.status == false){
                                         $('.comparison-popup').html(response.message);
                                     }
                                     $('.comparison-popup').html(response.data);

                                     let proText = $this.parents('.hospital-popup').find('span.hospital-name').first().text();
                                     if (proText == '' || proText == undefined) {
                                       proText = $this.parents('.hospital-panel-head').find('.hospital-name-head p').text();
                                     }

                                     $('.comparison-popup p.procedure-description').html(proText);
                                 },
                                 complete: function (response) {
                                     $('body').removeClass('loader');
                                 }
                             });
                         });

                         $(document).on('click', '.comparison-sort-btn', function () {
                             var procedureTitle  = $('.comparison-popup p.procedure-description:first-child').html();
                             $(this).toggleClass('actives');
                             $('body').addClass('loader');
                             var procedure = $(this).data('procedure');
                             var distance = $('.comparison-sort-btn.b-distance.actives').data('type');
                             var rating = $('.comparison-sort-btn.b-rating.actives').data('type');
                             var price = $('.comparison-sort-btn.b-price.actives').data('type');
                             var lat = "{{ $location['lat'] }}";
                             var lng = "{{ $location['lng'] }}";
                          

                             $.ajax({
                                 /* the route pointing to the post function */
                                 url: `{{ url('get-procedure-comparison-list') }}/${procedure}?device=${device}`,
                                 type: 'GET',
                                 dataType: 'JSON',
                                 data:{latitude:lat, longitude:lng, distance:distance, rating:rating, price:price},
                                 success: function (response) {
                                     if(response.status == false){
                                         $('.comparison-popup').html(response.message);
                                     }
                                     $('.comparison-popup').html(response.data);
                                     $('.comparison-popup p.procedure-description').html(procedureTitle);
                                 },
                                 complete: function (response) {
                                     $('body').removeClass('loader');
                                 }
                             });


                         });

                       $(document).on('click','.doctor-popup', function() {
                           var $this = $(this);
                           var address = $this.find('.user-location').text();
                           $('.doctor-popup').removeClass('clicked-class');
                           $this.addClass('clicked-class');
                           $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
                           $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
                           $('.doctor-panel').removeClass('popup-none').addClass('popup-block');

                           $('body').addClass('loader');

                           var doctorID = $this.data('id');
                           $.ajax({
                             /* the route pointing to the post function */
                               url: "{{ url('doctors') }}/"+doctorID,
                               type: 'GET',
                               dataType: 'JSON',
                               success: function (response) {
                                   if(response.status == false){
                                       $('.doctor-panel').html(response.message);
                                   }
                                   $('.doctor-panel').html(response.data.view);
                                   $('.doctor-panel .popup-address').html(address);

                                   appendWithMap(response.data);
                               },
                               complete: function (response) {
                                   $('body').removeClass('loader');
                               }
                           });
                       });

                        $(document).on('click', '.hospital-v2-popup', function() {
                            $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                            $('.hospital-panel').removeClass('popup-none').addClass('popup-block');

                            $('.hospital-v2-popup').removeClass('clicked-class');
                            $(this).parents('.hospital-v2-popup').addClass('clicked-class');
                            $('.hospital-v2-popup .collapse.active').removeClass('active');

                            var $this = $(this);
                            var address = $this.find('.user-location').text();
                            $this.addClass('clicked-class');
                            $('body').addClass('loader');

                            var hospitalId = $this.data('id');
                            $.ajax({
                                /* the route pointing to the post function */
                                url: `{{ url('elasticsearch/hospital/find') }}/${hospitalId}`,
                                type: 'GET',
                                dataType: 'JSON',
                                success: function (response) {
                                    if(response.status == false){
                                        toastr.error('Something went wrong...');
                                        return false;
                                    }

                                    console.log(response);

                                    $('.hospital-panel').html(response.data);
                                    // $('.doctor-panel .popup-address').html(address);

                                    // appendWithMap(response.data);
                                },
                                complete: function (response) {
                                    $('body').removeClass('loader');
                                }
                            });
                        });

                        $(document).on('click', '.medication-v2-popup', function() {
                            $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                            $('.hospital-panel').removeClass('popup-none').addClass('popup-block');

                            $('.medication-v2-popup').removeClass('clicked-class');
                            $('.hospital-popup').removeClass('clicked-class');
                            $(this).parents('.medication-v2-popup').addClass('clicked-class');
                            $('.medication-v2-popup.collapse.active').removeClass('active');
                            $(this).addClass('active');

                            var $this = $(this);
                            var address = $this.find('.user-location').text();
                            $this.addClass('clicked-class');
                            $('body').addClass('loader');

                            var medicationId = $this.data('id');
                            var drugTier = $this.data('drug-tier');
                            $.ajax({
                                /* the route pointing to the post function */
                                url: `{{ url('medication/find') }}/${medicationId}?drugTier=${drugTier}`,
                                type: 'GET',
                                dataType: 'JSON',
                                success: function (response) {
                                    if(response.status == false){
                                        toastr.error('Something went wrong...');
                                        return false;
                                    }

                                    $('.hospital-panel').html(response.data);
                                },
                                complete: function (response) {
                                    $('body').removeClass('loader');
                                }
                            });
                        });

                       var doctorPinZindex = 1;
                       function appendWithMap(record){
                        //  console.log(record);
                           map.flyTo({
                               center: [record.longitude, record.latitude],
                               zoom: 15,
                               speed: .7,
                               curve: 1,
                           });

                           $(`.custom-pin.doctor-popup[data-id=${record.id}]`).each(function() {
                              // if ($(this).attr('data-id') == record.id) {
                                $(this).css('z-index', `${doctorPinZindex}`);
                                doctorPinZindex++;
                              // }
                           })

                         }
                         function getHospitalsOfDr(doctorID){
                             var geometry = [];
                             var resultedJson = {};
                             let lat = "{{ $location['lat'] }}";
                             let lng = "{{ $location['lng'] }}";


                             $.ajax({
                                 /* the route pointing to the post function */
                                 url: "{{ url('doctor') }}/hospitals/"+doctorID,
                                 type: 'GET',
                                 dataType: 'JSON',
                                 success: function (response) {

                                     if((response.data).length > 0){
                                         response.data.forEach(function(record, index) {
                                             geometry.push({
                                                 type: "Feature",
                                                 geometry: {type: "Point",coordinates: [record.longitude, record.latitude]},
                                                 properties: {title: "Mapbox",description: record.facility_name,}
                                             });
                                         });
                                         resultedJson = {
                                             type: "FeatureCollection",
                                             features: geometry,
                                         };
                                         drawOnMap(resultedJson,lat,lng);
                                     }else{
                                         $('.marker').remove();
                                     }

                                 },
                                 complete: function (response) {
                                     // addLayer(resultedJson);
                                     $('.marker').css('background-image', "url('html/assets/img/hospital-1.svg')");
                                     $('body').removeClass('loader');
                                 }
                             });
                         }


                         $('#filterSearch').on('click', function() {
                           let radius = $("#searchRadius").find('.wrunner__valueNote').html();
                           $('#radius-input').val(radius);

                           if ($('#cinicPostCode').val() == '') {
                             toastr.error('Zip Code field is required');
                             return false;
                           }

                            @if (request()->get('type') == 'procedure')
                              let _procedureData = getLatestParamsForProcedure();
                              proceduresList(_procedureData, map);
                            @else

                              if ($('#sortBy').val() == 'specialty' && $('#specialty').val() == '') {
                                toastr.error('Specialty field is required');
                                return false;
                              }

                              let _doctorData = getDoctorParameterList();
                              drList(_doctorData, 'w');
                            @endif
//                           $('body').addClass('loader');
//                           let city = $("#clinicCity").val();
//                           let procedureID = localStorage.getItem('procedureID');
//                           getRadiusHospital(procedureID, radius, city);
                       });


                       function getRadiusHospital(procedureID, radius, city){
                           var geometry = [];
                           var resultedJson = {};
                           if(!radius){ radius = 0; }
                           let lat = "{{ $location['lat'] }}";
                           let lng = "{{ $location['lng'] }}";
                           let address = 0;
                           let zipcode = 0;

                           if( $("#clinicStreet").val() !== '')  address = $("#clinicStreet").val();
                           if( $("#cinicPostCode").val() !== '')  zipcode = $("#cinicPostCode").val();


                           if(city && city !== 0){
                              let latlng = $("#clinicCity").val().split(',');
                               lat = latlng[0];
                               lng = latlng[1];
                               city = latlng[2];
                           }
                           if(!city) city = 0;

                           if("{{isset($location) &&  $location['lat'] && $location['lng']}}"){
                               $.ajax({
                                   /* the route pointing to the post function */
                                   url: "{{ url('procedure') }}/radius",
                   {{--                url: "{{ url('procedure') }}/radius/"+procedureID+"/"+lat+"/"+lng+"/"+radius+"/"+city,--}}
                                   type: 'POST',
                                   data: { '_token': "{{csrf_token()}}", 'procedure_id' : procedureID, 'lat': lat, 'lng': lng, 'radius': radius, 'city': city, 'address': address,'zipcode': zipcode},
                                   dataType: 'JSON',
                                   success: function (response) {

                                       if((response.data).length > 0){
                                           response.data.forEach(function(record, index) {
                                               geometry.push({
                                                   type: "Feature",
                                                   geometry: {type: "Point",coordinates: [record.longitude, record.latitude]},
                                                   properties: {title: "Mapbox",description: record.facility_name,}
                                               });
                                           });
                                           resultedJson = {
                                               type: "FeatureCollection",
                                               features: geometry,
                                           };
                                           drawOnMap(resultedJson,lat,lng);
                                       }else{
                                           $('.marker').remove();
                                       }

                                   },
                                   complete: function (response) {
                                       // addLayer(resultedJson);
                                       $('.marker').css('background-image', "url('html/assets/img/hospital-1.svg')");
                                       $('body').removeClass('loader');
                                   }
                               });
                           }
                       }

                       $(document).on('click', '.medication-hospital-detail', function() {
                           closeNav();
                           $('.hospital-popup').removeClass('clicked-class');
                           $(this).parents('.hospital-popup').addClass('clicked-class');
                           $('.hospital-popup .collapse.active').removeClass('active');
                           $(this).parents('.collapse').addClass('active');

                           $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                           $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
                           // $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                           $('.hospital-panel').removeClass('popup-none').addClass('popup-block');

                        });


                       $(document).on('click', '.procedure-hospital-detail', function() {
                           closeNav();
                           $('.hospital-popup').removeClass('clicked-class');
                           $(this).parents('.hospital-popup').addClass('clicked-class');
                           $('.hospital-popup .collapse.active').removeClass('active');
                           $(this).parents('.collapse').addClass('active');

                           $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                           $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
                           // $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                           $('.hospital-panel').removeClass('popup-none').addClass('popup-block');


                           $('body').addClass('loader');

                           let procedureID = $(this).data('id');
                           localStorage.setItem('procedureID', procedureID);
                           let radius = $("#searchRadius").val() ? $("#searchRadius").val() : 100;

                           @php
                               $zip = request()->get('zip');
                               $state = request()->get('state');
                            @endphp

                            $.ajax({
                              /* the route pointing to the post function */
                                url: `{{ url('procedures-details') }}/${procedureID}`,
                                type: 'GET',
                                dataType: 'JSON',
                                data:{state:"{{$state}}", zip :"{{ $zip }}"},
                                success: function (response) {
                                    if (response.data == '') {
                                        $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
                                        toastr.error(response.message);
                                        return false;
                                    }

                                    getRadiusHospital(procedureID, radius, 0);

                                    if(response.status == false){
                                        $('.hospital-panel').html(response.message);
                                    }

                                    $('.hospital-panel').html(response.data);

                                    let latitude = $('.hospital-card-info').data('latitude')
                                    let longitude = $('.hospital-card-info').data('longitude')

                                    map.flyTo({
                                        center: [longitude, latitude],
                                        zoom: 15,
                                        speed: .7,
                                        curve: 1,
                                    });

                                },
                                complete: function (response) {
                                     $('body').removeClass('loader');
                                }
                            });

                            // closeNav();

                        });

    $('.advance-search .advance-close-btn').on('click', function() {
      $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
      doctorFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
      procedureFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
    });


    $(document).on('click', '.hospital-popup .hospital-name', function() {
                        //  console.log("clicked thiat ");
                           $('.hospital-popup').removeClass('clicked-class');
                           $(this).parents('.hospital-popup').addClass('clicked-class');
                           $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                           $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
                           // $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
                           $('.hospital-panel').removeClass('popup-none').addClass('popup-block');


                           $('body').addClass('loader');

                           let procedureID = $(this).parents('.hospital-popup').data('id');
                           localStorage.setItem('procedureID', procedureID);
                           let radius = $("#searchRadius").val() ? $("#searchRadius").val() : 100;

                           @php
                               $zip = request()->get('zip');
                               $state = request()->get('state');
                            @endphp

                            $.ajax({
                              /* the route pointing to the post function */
                                url: "{{ url('procedures-details') }}/"+procedureID,
                                type: 'GET',
                                dataType: 'JSON',
                                data:{state:"{{$state}}", zip :"{{ $zip }}"},
                                success: function (response) {
                                    if (response.data == '') {
                                        $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
                                        toastr.error(response.message);
                                        return false;
                                    }

                                    getRadiusHospital(procedureID, radius, 0);

                                    if(response.status == false){
                                        $('.hospital-panel').html(response.message);
                                    }

                                    $('.hospital-panel').html(response.data);

                                    let latitude = $('.hospital-card-info').data('latitude')
                                    let longitude = $('.hospital-card-info').data('longitude')

                                    map.flyTo({
                                        center: [longitude, latitude],
                                        zoom: 15,
                                        speed: .7,
                                        curve: 1,
                                    });

                                },
                                complete: function (response) {
                                     $('body').removeClass('loader');
                                }
                            });

                            // closeNav();

                        });


    //mobile view script

    $(".mobile-sidenav-showhide").click(function() {
      if (doctorProcedureList.src.match("{{ asset('html/assets/img/bars.svg') }}")) {
        doctorProcedureList.src = "{{ asset('html/assets/img/bars-highlighted.svg') }}";
        mobileCurrentLocation.src = "{{ asset('html/assets/img/mobile-location.svg') }}";
        $(".mobile-sidenav-showhide").addClass("icon-highlight")
        $("#mobile-current-location").removeClass("icon-highlight")
      }
      $(".procedurescroll-panel").show();
    });
    $(".location-icon").click(function() {
      if (mobileCurrentLocation.src.match("{{ asset('html/assets/img/mobile-location.svg') }}")) {
        mobileCurrentLocation.src = "{{ asset('html/assets/img/mobile-location-highlighted.svg') }}";
        doctorProcedureList.src = "{{ asset('html/assets/img/bars.svg') }}";
        $(".mobile-sidenav-showhide").removeClass("icon-highlight")
        $("#mobile-current-location").addClass("icon-highlight")
      }
      $(".procedurescroll-panel").hide();
    });
    $(".doctor-panel-back-button").click(function() {
      $('.doctor-panel').removeClass("popup-block").addClass("popup-none");
      $('.doctor-popup').removeClass("clicked-class");
    });
    $(".hospital-panel-back-button").click(function() {
      $('.hospital-panel').removeClass("popup-block").addClass("popup-none");
      $('.hospital-popup').removeClass("clicked-class");
    });
    $('.advance-search-panel-back-button').on('click', function() {
      if (doctorFilterIcon.src.match("{{ asset('html/assets/img/filter-2.svg') }}") || procedureFilterIcon.src.match("{{ asset('html/assets/img/filter-2.svg') }}")) {
        doctorFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
        procedureFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
        $('.advance-search-panel').removeClass("popup-block").addClass("popup-none");
      }
    });
    // $('#mobile-current-location').on('click', function() {
    //   if (mobileCurrentLocation.src.match("{{ asset('html/assets/img/mobile-location.svg') }}")) {
    //     mobileCurrentLocation.src = "{{ asset('html/assets/img/mobile-location-highlighted.svg') }}";
    //     $("#mobile-current-location").addClass("icon-highlight")
    //   }else{
    //     mobileCurrentLocation.src = "{{ asset('html/assets/img/mobile-location.svg') }}";
    //     $("#mobile-current-location").removeClass("icon-highlight")
    //   }
    // });
  });

  jQuery(function($) {
    $(document).on("click", "#review-info", (e) => {
      if ($("#review-info").find("i").hasClass("fa fa-sort-down")) {
        $("#review-info")
          .find("i")
          .removeClass("fa fa-sort-down")
          .addClass("fa fa-sort-up");
      } else {
        $("#review-info")
          .find("i")
          .removeClass("fa fa-sort-up")
          .addClass("fa fa-sort-down");
      }
      $("#demo1").slideToggle();
    });

    $(".sidebar-dropdown > a").click(function() {
      $(".sidebar-submenu").slideUp(200);
      if ($(this).parent().hasClass("active")) {
        $(".sidebar-dropdown").removeClass("active");
        $(this).parent().removeClass("active");
      } else {
        $(".sidebar-dropdown").removeClass("active");
        $(this).next(".sidebar-submenu").slideDown(200);
        $(this).parent().addClass("active");
      }
    });

    $("#close-sidebar").click(function() {
      $(".page-wrapper").removeClass("toggled");
    });
    $("#show-sidebar").click(function() {
      $(".page-wrapper").addClass("toggled");
    });
  });

  mapboxgl.accessToken = @json(config('services.mapbox.access_token') ?? '');
  var center = [-74.244647, 40.9603];

  @if(!empty($location) && isset($location['lng']))

      center = ["{{ $location['lng'] }}", "{{ $location['lat'] }}"];
  @endif

  var map = new mapboxgl.Map({
    container: "map",
    style: "mapbox://styles/mapbox/streets-v11",
    // style: "mapbox://styles/mapbox/light-v10",
    center: center,
    zoom: 12,
  });

    @if(request()->get('radius'))
       var radius = parseFloat({{ request()->get('radius') }});
       var lidingoMunicipality = {position: {lat:{{(float)$location['lat']}} , lng:{{(float)$location['lng']}} }, radius: radius*1609};
        new MapboxCircle(lidingoMunicipality.position, lidingoMunicipality.radius, {
            strokeColor: '#0000ff',
            strokeOpacity: 0.25,
            strokeWeight: 2,
            refineStroke: true,
            fillColor: '#000000',
            fillOpacity: 0.07
        }).addTo(map);

    @endif


    map.addControl(
        new mapboxgl.GeolocateControl({
            positionOptions: {
                enableHighAccuracy: true
            },
            trackUserLocation: true
        })
    );

    map.addControl(new mapboxgl.NavigationControl());

    var geojson = {
        type: "FeatureCollection",
        features: [],
    };
    var mapZoom = 10;


    @if (request()->get('type') != 'doctor' && request()->get('type') != 'medication')
    map.on('dragend', function (e) {
      let coordinate = map.getBounds();
       $('.search-within-area-btn').remove();
       $('#map').append('<button data-nelat="'+coordinate._ne.lat+'" data-nelng="'+coordinate._ne.lng+'" data-swlat="'+coordinate._sw.lat+'" data-swlng="'+coordinate._sw.lng+'" class="search-within-area-btn btn"><span class="fa fa-search"></span> Search this area</button>');
    });
    @endif


    @if (request()->get('type') != 'doctor' && request()->get('type') != 'medication' && request()->get('hospitalSearch') == '')
    map.on('idle', function (e) {
      let coords = map.getBounds();
      // console.log(coords);
      const waiting = () => {
        if (!map.isStyleLoaded()) {
                setTimeout(waiting, 200);
        } else {
                getGeoBoundingProcedures(coords._ne.lat, coords._ne.lng, coords._sw.lat, coords._sw.lng);
            }
        };
        waiting();
    })
    @endif


    function startSearch(ele) {
        if(event.key === 'Enter') {
            // $('.procedure-form').submit();
            let _procedureData = getLatestParamsForProcedure();
            // console.log(map);

            proceduresList(_procedureData, map);
        }
    }


    function hospitalSearchFunction(ele) {
        if(event.key === 'Enter') {
            let _hospitalData = getLatestParamsForHospital();
            hospitalList(_hospitalData, map);
        }
    }


    function drawOnMap(geojson, lat, lng, type = 'procedure', zoom = true, mapZoom = 10){

      if (zoom) {
        if(geojson.features[0]){
            map.flyTo({
                center: [lng, lat],
                zoom: mapZoom,
                speed: .7,
                curve: 1,
            });
        }
      }

        $('.marker').remove();

    geojson.features.forEach(function(marker, index) {
      // create a HTML element for each feature

      var el = document.createElement("div");
        if (type == 'doctor') {
            if(marker.properties.insurance == 'Y'){
                el.classList.add("custom-pin","doctor-popup","green-pin");
            }
            else if(marker.properties.insurance == 'N'){
                el.classList.add("custom-pin","doctor-popup","red-pin");
            }
            else{
                el.classList.add("custom-pin","doctor-popup","yellow-pin");
            }
        }
        else if (type == 'procedure') {
            var url = "/clinics/"+marker.properties.id;
            el.classList.add("custom-pin");
        }
        else if (type == 'hospital') {
            var url = "/clinics/"+marker.properties.id;
            el.classList.add("custom-pin", "doctor-pin", marker.properties.pinColor);
        }
      el.setAttribute('data-id', marker.properties.id);
      el.innerHTML = marker.properties.initials;
      // make a marker for each feature and add to the map
      let markerDescription = "<a href='"+url+"'>"+marker.properties.description + "</a>";
      if (type == 'doctor') {
        markerDescription = "<p>" + marker.properties.description + "</p>";
      }

      new mapboxgl.Marker(el)
        .setLngLat(marker.geometry.coordinates)
        .setPopup(
          new mapboxgl.Popup({
            offset: 0
          }) // add popups
         .setHTML(markerDescription)

        )
        .addTo(map);
    });
  }



  function openNav() {
    if (screen.width < 768) {
      document.getElementById("Sidenav").style.width = "100%";
    }
    else {
      document.getElementById("Sidenav").style.width = "75%";
    }
    document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
  }

  function closeNav() {
    document.getElementById("Sidenav").style.width = "0";
    // document.getElementById("main").style.marginRight = "0";
    document.body.style.backgroundColor = "white";
  }



  $(document).on('click', '#cost-info', function () {
    if ($('#cost-info').find("i").hasClass('fa fa-sort-down')) {
      $('#cost-info').find("i").removeClass("fa fa-sort-down").addClass("fa fa-sort-up");
    } else {
      $('#cost-info').find("i").removeClass("fa fa-sort-up").addClass("fa fa-sort-down");
    }
    $('#cost').slideToggle();
  });


  $(document).on('click', '#total-info', function () {
    if ($('#total-info').find("i").hasClass('fa fa-sort-down')) {
      $('#total-info').find("i").removeClass("fa fa-sort-down").addClass("fa fa-sort-up");
    } else {
      $('#total-info').find("i").removeClass("fa fa-sort-up").addClass("fa fa-sort-down");
    }
    $('#total').slideToggle();
  });

  $(document).on('click', '#total-cost', function (){
    if ($('#total-cost').find("i").hasClass('fa fa-sort-down')) {
      $('#total-cost').find("i").removeClass("fa fa-sort-down").addClass("fa fa-sort-up");
    } else {
      $('#total-cost').find("i").removeClass("fa fa-sort-up").addClass("fa fa-sort-down");
    }
    $('#cost1').slideToggle();
  });



    function showPosition(position) {
        geoJsonCall(position.coords.longitude, position.coords.latitude);
    }

    function geoJsonCall(lat, long) {
        map.jumpTo({
            center: [lat, long],
            zoom: 14,
            pitch: 45,
            bearing: 90
        });
    }


//    $('.doc-proc-search-form').on('submit', function(e){
//        if($('div.doctor-popup').length > 0){
//            e.preventDefault();
//            searchRecords('doctor');
//        }
//    });

    $('.doc-proc-search-btn').on('click', function(e){

      let _doctorData = getDoctorParameterList();
      drList(_doctorData, 'w');
    });

    $('.procedure-btn').on('click', function(e){
        let _procedureData = getLatestParamsForProcedure();
        proceduresList(_procedureData, map);
    });

    $('.hospital-btn').on('click', function(e){
      let _hospitalData = getLatestParamsForHospital();
      hospitalList(_hospitalData);
    });

    $('.medication-btn').on('click', function(e){
      let _medicationData = getMedicationParameterList();
      medicationList(_medicationData);
    });


  function searchRecords(type) {
      var query = '';
      if(type == 'doctor'){
          query = $.trim($('.doc-proc-search-form .search-menu').val()).toLowerCase();
          $('div.doctor-popup .user-name').each(function(){
              var $this = $(this);
              if($this.text().toLowerCase().indexOf(query) === -1)
                  $this.closest('div.doctor-popup').addClass('d-none');
              else $this.closest('div.doctor-popup').removeClass('d-none');
          });
      }else{
          query = $.trim($('.procedure-form .search-menu').val()).toLowerCase();
          $('div.hospital-popup .hospital-name').each(function(){
              var $this = $(this);
              if($this.text().toLowerCase().indexOf(query) === -1)
                  $this.closest('div.hospital-popup').addClass('d-none');
              else $this.closest('div.hospital-popup').removeClass('d-none');
          });
      }

  }

    var baseUrl = `{{ URL::to('/') }}`;
    var appToken = `{{ csrf_token() }}`;

    $(document).ready(function () {

        $(".favorite-icon").on("click", function () {
          if ($(".saved-favorites").hasClass("d-none")) {
            $(".saved-favorites")
              .removeClass("d-none");
              $(".mobile-view")
              .addClass("d-none");
              $(".favorite-icon").css("background-color", "#5552E9");
              $(".favorite-icon i").css("color", "#fff");

          } else {
            $(".saved-favorites")
              .addClass("d-none");
              $(".mobile-view")
              .removeClass("d-none");
              $(".favorite-icon").css("background-color", "#fff");
              $(".favorite-icon i").css("color", "#787FAA");
          }
        });
      });

</script>
<script src="{{ asset('html/assets/js/elasticsearch.js') }}"></script>
@endsection
