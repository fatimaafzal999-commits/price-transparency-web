@extends('layout.app')

@section('content')

<div class="page-wrapper chiller-theme toggled">
  <nav id="sidebar" class="sidebar-wrapper">
    <div class="sidebar-content">
      <div class="sidebar-brand">
        <h2 class="sidenav-header pt-3">Search for Procedures</h2>
        <div class="mobile-location-icon ml-auto p-1 mobile-hide">
          <img src="{{asset('html/assets/img/mobile-location.svg')}}" class="location-icon p-1" id="mobile-current-location" alt="">
          <img src="{{asset('html/assets/img/bars-highlighted.svg')}}" class="p-1 mobile-sidenav-showhide" id="doctor-procedure-list" alt="">
        </div>
      </div>
      <div class="sidebar-switch-tab">
        <div class="tab">
          <ul class="nav sidenav-tabs nav-pills nav-fill justify-content-center" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
              <a class="nav-link  btn btn-procedure bg-white" id="pills-home-tab " data-toggle="pill" href="#swab-testing" role="tab" aria-controls="pills-home" aria-selected="true">DOCTORS</a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link active btn btn-procedure bg-white" id="pills-profile-tab" data-toggle="pill" href="#antibody-testing" role="tab" aria-controls="pills-profile" aria-selected="false">PROCEDURES</a>
            </li>
          </ul>
        </div>
      </div>
      <div class="tab-content singup_center" id="pills-tabContent">
        <div class="tab-pane fade " id="swab-testing" role="tabpanel" aria-labelledby="pills-home-tab">
          <!--SIDEBAR SEARCH-->
          <div class="sidebar-search">
            <div class="d-flex">
              <div class="input-group">
                <input type="text" class="form-control search-menu" placeholder="Doctor's Name or Speciality" />
                <div class="input-group-append">
                  <span class="input-group-text">
                    <a href="#"><img src="{{asset('html/assets/img/search-icon.svg')}}" alt=""></a>
                  </span>
                </div>
              </div>

              <img src="{{ asset('html/assets/img/filter.svg')}}" id="doctor-advance-filter" class="filter ml-2" alt="" />
            </div>
          </div>
          <!--SIDEBAR SEARCH-->
          <div class="mobile-view">
            <div class="sidebar-header doctor-popup d-flex mx-3 my-1">
              <div class="user-pic">
                <img class="img-responsive img-rounded" src="{{ asset('html/assets/img/jane.svg')}}" alt="User picture" />
              </div>
              <div class="user-info">
                <span class="user-name">Jane Peterson
                  <span class="user-rating float-right">
                    4.1
                    <img src="{{asset('html/assets/img/star.svg')}}" alt="">
                  </span>
                </span>
                <span class="user-role mt-1">Therapist at Hospital for Special Surgery</span>
                <span class="user-location mt-2">
                  <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" />
                  1204 Cloquet Ave , Cloquet, MN..
                </span>
                <span class="user-insurance mt-2">
                  <img src="{{ asset('html/assets/img/tick.svg')}}" alt="" /> Covered by your
                  insurance
                  <img src="{{asset('html/assets/img/heart.svg')}}" class="float-right" alt="">
                </span>
              </div>
            </div>
            <div class="sidebar-header d-flex mx-3 my-1">
              <div class="user-pic">
                <img class="img-responsive img-rounded" src="{{ asset('html/assets/img/naomi.svg')}}" alt="User picture" />
              </div>
              <div class="user-info">
                <span class="user-name">Naomi Curtis
                  <span class="user-rating float-right">
                    4.4
                    <img src="{{asset('html/assets/img/star.svg')}}" alt="">
                  </span>
                </span>
                <span class="user-role mt-1">Surgeon</span>
                <span class="user-location mt-2">
                  <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" />
                  15900 Snow RD , Brook Park, OH..
                  <img src="{{asset('html/assets/img/heart.svg')}}" class="float-right" alt="">
                </span>
              </div>
            </div>
            <div class="sidebar-header d-flex mx-3 my-1">
              <div class="user-pic">
                <img class="img-responsive img-rounded" src="{{ asset('html/assets/img/naomi.svg')}}" alt="User picture" />
              </div>
              <div class="user-info">
                <span class="user-name">Alys Patton
                  <span class="user-rating float-right">
                    3.8
                    <img src="{{asset('html/assets/img/star.svg')}}" alt="">
                  </span>
                </span>
                <span class="user-role mt-1">Therapist</span>
                <span class="user-location mt-2">
                  <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" />
                  4251 Legion Road , HopeMills, NC..
                  <img src="{{asset('html/assets/img/heart.svg')}}" class="float-right" alt="">
                </span>
              </div>
            </div>
            <div class="sidebar-header d-flex mx-3 my-1">
              <div class="user-pic">
                <img class="img-responsive img-rounded" src="{{ asset('html/assets/img/naomi.svg')}}" alt="User picture" />
              </div>
              <div class="user-info">
                <span class="user-name">Marshall Giles
                  <span class="user-rating float-right">
                    4.8
                    <img src="{{asset('html/assets/img/star.svg')}}" alt="">
                  </span>
                </span>
                <span class="user-role mt-1">Surgeon</span>
                <span class="user-location mt-2">
                  <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" />
                  15900 Snow RD , Brook Park, OH..
                  <img src="{{asset('html/assets/img/heart.svg')}}" class="float-right" alt="">
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- active code below to function 2nd tab -->
        <div class="tab-pane fade show active" id="antibody-testing" role="tabpanel" aria-labelledby="pills-profile-tab">
          <!--SIDEBAR SEARCH-->
          <div class="sidebar-search">
            <div class="d-flex">
              <div class="input-group">
                <input type="text" class="form-control search-menu" placeholder="Procedure's Name" />
                <div class="input-group-append">
                  <span class="input-group-text">
                    <a href="#"><img src="{{asset('html/assets/img/search-icon.svg')}}" alt=""></a>
                  </span>
                </div>
              </div>

              <img src="{{ asset('html/assets/img/filter.svg')}}" id="procedure-advance-filter" class="filter ml-2" alt="" />
            </div>
          </div>
          <!--SIDEBAR SEARCH-->
          <div class="mobile-view">
            <div class="sidebar-header hospital-popup d-flex mx-3 my-1">
              <div class="user-pic">
                <img class="img-responsive img-rounded" src="{{ asset('html/assets/img/hospital-1.svg')}}" alt="User picture" />
              </div>
              <div class="user-info">
                <span class="hospital-name">Local Excision & Removal INT FIX Devices EXC HIP & Femur
                  W CC
                </span>
                <span class="hospital-role mt-1"><img src="{{ asset('html/assets/img/hospital-icon.svg')}}" alt="" />
                  Hospital for Special Surgery</span>
                <span class="hospital-location mt-2">
                  <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" /> 15900
                  Snow RD , Brook Park, OH..
                </span>
                <span class="procedure-price mt-2"> $14,682.00 </span>
              </div>

              <div>
                <img src="{{ asset('html/assets/img/compare.svg')}}" alt="" />
              </div>
            </div>
            <div class="sidebar-header d-flex mx-3 my-1">
              <div class="user-pic">
                <img class="img-responsive img-rounded" src="{{ asset('html/assets/img/hospital-2.svg')}}" alt="User picture" />
              </div>
              <div class="user-info">
                <span class="hospital-name">Local Excision & Removal INT FIX Devices EXC HIP & Femur W
                  CC
                </span>
                <span class="hospital-role mt-1"><img src="{{ asset('html/assets/img/hospital-icon.svg')}}" alt="" /> Hospital
                  for Special Surgery</span>
                <span class="hospital-location mt-2">
                  <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" /> 15900
                  Snow RD , Brook Park, OH..
                </span>
                <span class="procedure-price mt-2"> $14,682.00 </span>
              </div>
              <div id="main">
                <div onclick="openNav()">
                  <img src="{{ asset('html/assets/img/compare.svg')}}" alt="" />
                </div>
              </div>
            </div>
            <div class="sidebar-header d-flex mx-3 my-1">
              <div class="user-pic">
                <img class="img-responsive img-rounded" src="{{ asset('html/assets/img/hosptal-3.svg')}}" alt="User picture" />
              </div>
              <div class="user-info">
                <span class="hospital-name">Local Excision & Removal INT FIX Devices EXC HIP & Femur W
                  CC
                </span>
                <span class="hospital-role mt-1"><img src="{{ asset('html/assets/img/hospital-icon.svg')}}" alt="" /> Hospital
                  for Special Surgery</span>
                <span class="hospital-location mt-2">
                  <img src="{{ asset('html/assets/img/doctor-location.svg')}}" alt="" /> 15900
                  Snow RD , Brook Park, OH..
                </span>
                <span class="procedure-price mt-2"> $14,682.00 </span>
              </div>
              <div>
                <img src="{{ asset('html/assets/img/compare.svg')}}" alt="" />
              </div>
            </div>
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
        <div class="col-md-5 col-sm-12 p-0">
          <div class="panels">
            <div class="doctor-panel popup-none">
              <div class="location-section">
                <p class="back"><span class="doctor-panel-back-button"><img src="{{asset('html/assets/img/arrow-left.svg')}}" alt=""> Back</span></p>
              </div>
              <div class="doctor-profile d-flex p-3">
                <div class="doctor-image">
                  <img src="{{ asset('html/assets/img/jane.svg')}}" width="44px" height="44px" class="rounded-circle" alt="" />
                </div>
                <div class="doctor-detail ml-3">
                  <p class="doctor-name mb-1">Jane Peterson</p>
                  <p class="doctor-rating">
                    4.1 <img src="{{asset('html/assets/img/star.svg')}}" alt="">
                  </p>
                </div>
                <div class="doctor-preference d-flex ml-auto">
                  <p class="like-doctor mr-1">
                    <img src="{{ asset('html/assets/img/heart-icon.svg')}}" alt="" />
                  </p>
                  <a href="#">
                    <p class="doctor-complain">
                      <img src="{{ asset('html/assets/img/three-dots.svg')}}" alt="" />
                    </p>
                  </a>
                </div>
              </div>
              <div class="doctor-tab">
                <div class="tab">
                  <ul class="nav nav-pills sidenav-tabs nav-fill justify-content-center" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                      <a class="nav-link active btn btn-procedure" id="pills-home-tab " data-toggle="pill" href="#additonal-info" role="tab" aria-controls="pills-home" aria-selected="true">ADDITIONAL INFO</a>
                    </li>
                    <li class="nav-item" role="presentation">
                      <a class="nav-link btn btn-procedure" id="pills-profile-tab" data-toggle="pill" href="#reviews" role="tab" aria-controls="pills-profile" aria-selected="false">REVIEWS</a>
                    </li>
                  </ul>
                </div>
                <div class="tab-content singup_center" id="pills-tabContent">
                  <div class="tab-pane fade show active" id="additonal-info" role="tabpanel" aria-labelledby="pills-home-tab">
                    <div class="doctor-additional-info pl-4 pb-4">
                      <label for="">Speciality</label>
                      <p>Therapist</p>
                      <label for="">Experience</label>
                      <p>7 years</p>
                      <label for="">Phone Number</label>
                      <p>+1-202-555-0115</p>
                      <label for="">Location</label>
                      <p>1204 Cloquet Ave , Cloquet, MN, 55720-1622</p>
                      <label for="">Clinic</label>
                      <p class="doctor-hospital">
                        <a href="{{ url('clinic') }}">
                          Hospital for Special Surgery
                        </a>
                      </p>
                      <label for="">Price per Visit</label>
                      <p>$100</p>
                    </div>
                  </div>

                  <!-- active code below to function 2nd tab -->
                  <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="pills-profile-tab">
                    <div class="review-rating pl-3">
                      <p class="pt-3 pl-3 mb-0">Review Summary</p>
                      <div class="card bg">
                        <div class="card-body pt-1">
                          <div class="row">
                            <div class="col-md-7">
                              <div class="rating-progress pt-3">
                                <ul class="pl-2">
                                  <li>
                                    <span class="mb-4">
                                      <span class="count5">5</span>
                                      <div class="progress mb-2">
                                        <div class="progress-bar" role="progressbar" id="rating-5" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                      </div>
                                    </span>
                                  </li>
                                  <li>
                                    <span>
                                      <span class="count4">4</span>
                                      <div class="progress mb-2">
                                        <div class="progress-bar" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                      </div>
                                    </span>
                                  </li>
                                  <li>
                                    <span class="mb-4">
                                      <span class="count3">3</span>
                                      <div class="progress mb-2">
                                        <div class="progress-bar" role="progressbar" style="width: 15%" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                                      </div>
                                    </span>
                                  </li>
                                  <li>
                                    <span class="mb-4">
                                      <span class="count2">2</span>
                                      <div class="progress mb-2">
                                        <div class="progress-bar" role="progressbar" style="width: 10%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                      </div>
                                    </span>
                                  </li>
                                  <li>
                                    <span class="mb-4">
                                      <span class="count1">1</span>

                                      <div class="progress">
                                        <div class="progress-bar" id="rating-1" role="progressbar" style="width: 5%" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100"></div>
                                      </div>
                                    </span>
                                  </li>
                                </ul>
                              </div>
                            </div>
                            <div class="col-md-5">
                              <h2>4.1</h2>
                              <p class="mb-0">
                                <img src="{{asset('html/assets/img/five-star.svg')}}" alt="">
                              </p>
                              <p class="reviews">81 reviews</p>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-12">
                              <a href="#" data-toggle="modal" data-target="#exampleModal" class="text-decoration-none">
                                <p class="mt-2 write-review pb-3">
                                  <img class="mr-2" src="{{ asset('html/assets/img/review.svg')}}" alt="" />Write a review
                                </p>
                              </a>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-12">
                              <a id="review-info" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion">
                                <p>
                                  <i class="fa fa-sort-down"></i>&nbsp;
                                  Reviews
                                </p>
                              </a>
                              <div id="demo1" class="collapse">
                                <div class="row">
                                  <div class="col-xl-12 col-lg-12 col-md-12 mt-3">
                                    <div class="row">
                                      <div class="col-md-2">
                                        <p class="alys">
                                          <span><img class="img-responsive" src="{{ asset('html/assets/img/name.svg')}}" width="100%" alt="" /></span>
                                        </p>
                                      </div>
                                      <div class="col-md-9 pl-0">
                                        <p class="alys mb-0">Alys Patton</p>
                                        <small>7 days ago</small>
                                      </div>
                                    </div>
                                    <div class="row">
                                      <div class="col-md-12">
                                        <p class="colr mb-2">
                                          3.8
                                          <img src="{{('html/assets/img/star.svg')}}" alt="">
                                        </p>
                                        <p class="mb-0">
                                          Lorem ipsum dolor sit amet,
                                          consectetur adipiscing elit, sed
                                          do eiusmod tempor incididunt ut
                                          labore et dolore magna aliqua. Ut
                                          enim ad minim veniam, quis nostrud
                                          exercitation ullamco laboris nisi
                                          ut aliquip ex ea commodo
                                          consequat.
                                          <span class="read-more">Read more..</span>
                                        </p>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="advance-search-panel popup-none">
              <div class="location-section">
                <p class="back"><span class="advance-search-panel-back-button"><img src="{{asset('html/assets/img/arrow-left.svg')}}" alt=""> Back</span></p>
              </div>
              <div class="advance-search-panel-padding">
                <div class="d-flex advance-search">
                  <span class="advance-close-btn"><img src="{{ asset('html/assets/img/close-icon.svg')}}" alt="" /></span>
                  <p class="ml-2 advance-heading">Advance Search</p>
                </div>
                <div class="search-options form-check advance-checkbox">
                  <p>
                    <input type="checkbox" class="form-check-input" id="exampleCheck1" />Show only covered by my insurance
                  </p>
                  <p>
                    <input type="checkbox" class="form-check-input" id="exampleCheck1" />Show only My favourite
                  </p>
                </div>
                <div>
                  <div class="form-group">
                    <label for="exampleFormControlSelect1">Sort by</label>
                    <select class="form-control" id="sortByCost">
                      <option>Cost</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Price per Visit</label>
                    <div class="d-flex">
                      <input type="email" class="form-control mr-1" id="startingPrice" aria-describedby="emailHelp" placeholder="Enter Price" />
                      <input type="email" class="form-control ml-1" id="endingPrice" aria-describedby="emailHelp" placeholder="Enter Price" />
                    </div>
                    <div class="end-of-section">
                      <img src="{{ asset('html/assets/img/selector.svg')}}" class="mt-3" alt="" />
                    </div>
                  </div>
                  <div class="d-flex start-of-section">
                    <i class="fa fa-caret-up mr-2 mt-1" aria-hidden="true"></i>
                    <p>Other</p>
                  </div>
                  <div class="end-of-section">
                    <form action="">
                      <div class="form-group">
                        <label for="exampleInputEmail1">Clinic Type/Doctor</label>
                        <select class="form-control" id="doctorType">
                          <option>Private Clinic</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Schedule</label>
                        <select class="form-control" id="appointment">
                          <option>Around the Clock</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Clinic Specialisation</label>
                        <select class="form-control" id="clinicSpecialisation">
                          <option>Around the Clock</option>
                        </select>
                      </div>
                    </form>
                  </div>
                  <div>
                    <div class="d-flex start-of-section mt-3">
                      <i class="fa fa-caret-up mr-2 mt-1" aria-hidden="true"></i>
                      <p>Location</p>
                    </div>
                    <form action="">
                      <div class="form-group">
                        <label for="exampleInputEmail1">City</label>
                        <select class="form-control" id="clinicCity">
                          <option>Palo Alto</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Street</label>
                        <input type="email" class="form-control" id="clinicStreet" aria-describedby="emailHelp" placeholder="Enter Street" />
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Post Code</label>
                        <input type="email" class="form-control" id="cinicPostCode" aria-describedby="emailHelp" placeholder="Enter Post Code" />
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Search Radius</label>
                        <input type="email" class="form-control" id="searchRadius" aria-describedby="emailHelp" placeholder="Enter Search Radius" />
                      </div>
                    </form>
                    <div class="d-flex advance-search-panel-button">
                      <button class="btn btn-cancel w-50">Cancel</button>
                      <button class="btn btn-primary w-50">Search</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="hospital-panel popup-none">
              <div class="location-section">
                <p class="back"><span class="hospital-panel-back-button"><img src="{{asset('html/assets/img/arrow-left.svg')}}" alt=""> Back</span></p>
              </div>
              <div class="hospital-panel-padding">
                <div class="hospital-panel-head d-flex">
                  <div class="hospital-image">
                    <img src="{{ asset('html/assets/img/hospital-1.svg')}}" alt="" />
                  </div>
                  <div class="hospital-name-head ml-3 mt-2">
                    <p>Local Excision & Removal..</p>
                  </div>
                  <div class="hospital-retweet ml-auto mt-1">
                    <img src="{{ asset('html/assets/img/compare.svg')}}" alt="" />
                  </div>
                </div>
                <div class="procedure-price">
                  <p>$14,682.00</p>
                </div>
                <div class="hospital-detail mt-3">
                  <label for="">Clinic</label>
                  <p class="hospital-name">
                    <a href="clinic.html">Hospital for Special Surgery</a>
                  </p>
                  <label for="">Location</label>
                  <p class="hospital-location">
                    1204 Cloquet Ave , Cloquet, MN, 55720-1622
                  </p>
                  <label for="">Phone Number</label>
                  <p class="hospital-number">+1-202-555-0115</p>
                  <label for="">Clinic Type</label>
                  <p class="hospital-type">Private Clinic</p>
                  <label for="">Schedule</label>
                  <p class="hospital-time">Around the Clock</p>
                  <label for="">Clinic Specialisation</label>
                  <p class="hospital-specility">Surgery</p>
                  <label for="">Procedure Description</label>
                  <p class="prodecure-discription">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                    sed do eiusmod tempor incididunt ut labore et dolore magna
                    aliqua. Ut enim ad minim veniam, quis nostrud exercitation
                    ullamco laboris nisi ut aliquip ex ea commodo consequat.
                    <a href="#">Read more..</a>
                  </p>
                </div>
                <div class="doctors-list">
                  <img src="{{ asset('html/assets/img/doctors-gallery.svg')}}" alt="" />
                </div>
                <div class="clinic-list mt-2">
                  <img src="{{ asset('html/assets/img/clinic-gallery.svg')}}" alt="" />
                </div>
              </div>
            </div>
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

    <div id="Sidenav" class="sidenav-comparison">
      <div class="container">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <h3 class="heading">Comparison</h3>
        <div class="row mt-3">
          <div class="col-md-2">
            <div class="card card-shadow">
              <div class="card-header">
                <div class="row">
                  <div class="col-md-12 py-2">
                    <p class="paragraph mb-0">Clinic</p>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <p class="paragraph mt-2 py-3">Procedure</p>

                <div class="row mt-2">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header p-3">
                        <p class="paragraph mb-0">Rating</p>
                      </div>
                      <div class="card-body pl-3">
                        <p class="paragraph mb-0">Price</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <p class="paragraph mb-0">Clinic Type</p>
                      </div>
                      <div class="card-body py-4 my-2 pl-3">
                        <p class="paragraph mb-0">Location</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <p class="paragraph mb-0">Schedule</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card card-shadow">
              <div class="card-header">
                <div class="row">
                  <div class="col-md-3 pl-2">
                    <img class="img-hospital" src="{{ asset('html/assets/img/hospital.svg')}}" alt="" />
                  </div>
                  <div class="col-md-7 pl-0">
                    <h4 class="h-4">Hospital for Special Surgery</h4>
                  </div>
                  <div class="col-md-2 mt-2">
                    <img class="img-delete" alt="" src="{{ asset('html/assets/img/delete.svg')}}" />
                  </div>
                </div>
              </div>
              <div class="card-body">
                <p class="card-text pt-3">
                  Local Excision & Removal INT FIX Devices EXC HIP & Femur W
                  CC
                </p>
                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <h4 class="head">
                          4.8 <img src="{{('html/assets/img/star.svg')}}" alt="">&nbsp;
                          <small class="colr font-12">21 reviews</small>
                        </h4>
                      </div>
                      <div class="card-body pl-3">
                        <div class="row">
                          <div class="col-md-12">
                            <a id="cost-info" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion">
                              <h4 class="h-4">
                                Total Cost &nbsp;
                                <img src="{{asset('html/assets/img/caret-down.svg')}}" alt="">
                                <span class="float-right">$450</span>
                              </h4>
                            </a>
                            <div id="cost" class="collapse">
                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Doctor Fee</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$0</p>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Facility Fee</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$226</p>
                                </div>
                              </div>

                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Medicare Pays</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$181</p>
                                </div>
                              </div>

                              <div class="row bckground p-2">
                                <div class="col-md-7">
                                  <h4 class="mb-0 mt-1 h-4">
                                    Patient Pays
                                  </h4>
                                </div>

                                <div class="col-md-5 text-right">
                                  <h4 class="colr mb-0 mt-1 h-4">$45</h4>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <p class="paragraph mb-0">Private</p>
                      </div>
                      <div class="card-body pl-3">
                        <p class="paragraph mb-0">
                          1204 Cloquet Ave , Cloquet, MN, 55720-1622
                        </p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <p class="paragraph mb-0">10AM - 8PM</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card card-shadow">
              <div class="card-header">
                <div class="row">
                  <div class="col-md-3 pl-2">
                    <img class="img-hospital" src="{{ asset('html/assets/img/hospital-1.svg')}}" alt="" />
                  </div>
                  <div class="col-md-7 pl-0">
                    <h4 class="h-4">Aurora St Lukes Medical Center</h4>
                  </div>
                  <div class="col-md-2 mt-2">
                    <img class="img-delete" alt="" src="{{ asset('html/assets/img/delete.svg')}}" />
                  </div>
                </div>
              </div>
              <div class="card-body">
                <p class="card-text pt-3">Local Excision & Removal</p>
                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <h4 class="head">
                          4.2 <img src="{{('html/assets/img/star.svg')}}" alt="">&nbsp;
                          <small class="colr font-12">35 reviews</small>
                        </h4>
                      </div>
                      <div class="card-body pl-3">
                        <div class="row">
                          <div class="col-md-12">
                            <a id="total-cost" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion">
                              <h4 class="h-4">
                                Total Cost &nbsp;
                                <img src="{{asset('html/assets/img/caret-down.svg')}}" alt="">
                                <span class="float-right">$450</span>
                              </h4>
                            </a>
                            <div id="cost1" class="collapse">
                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Doctor Fee</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$0</p>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Facility Fee</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$226</p>
                                </div>
                              </div>

                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Medicare Pays</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$181</p>
                                </div>
                              </div>

                              <div class="row bckground p-2">
                                <div class="col-md-7">
                                  <h4 class="mb-0 mt-1 h-4">
                                    Patient Pays
                                  </h4>
                                </div>

                                <div class="col-md-5 text-right">
                                  <h4 class="colr mb-0 mt-1 h-4">$45</h4>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <p class="paragraph mb-0">Private</p>
                      </div>
                      <div class="card-body pl-3">
                        <p class="paragraph mb-0">
                          4251 Legion Road , HopeMills, NC, 73928-61036
                        </p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <p class="paragraph mb-0">Around the Clock</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="card card-shadow">
              <div class="card-header">
                <div class="row">
                  <div class="col-md-3 pl-2">
                    <img class="img-hospital" src="{{ asset('html/assets/img/hospital.svg')}}" alt="" />
                  </div>
                  <div class="col-md-7 pl-0">
                    <h4 class="h-4">Hospital for Special Surgery</h4>
                  </div>
                  <div class="col-md-2 mt-2">
                    <img class="img-delete" alt="" src="{{ asset('html/assets/img/delete.svg')}}" />
                  </div>
                </div>
              </div>
              <div class="card-body">
                <p class="card-text pt-3">
                  Local Excision & Removal INT FIX Devices EXC HIP & Femur W
                  CC
                </p>
                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <h4 class="head">
                          4.8 <img src="{{('html/assets/img/star.svg')}}" alt="">&nbsp;
                          <small class="colr font-12">21 reviews</small>
                        </h4>
                      </div>
                      <div class="card-body pl-3">
                        <div class="row">
                          <div class="col-md-12">
                            <a id="total-info" class="accordion-toggle" data-toggle="collapse" data-parent="#accordion">
                              <h4 class="h-4">
                                Total Cost &nbsp;
                                <img src="{{asset('html/assets/img/caret-down.svg')}}" alt="">
                                <span class="float-right">$450</span>
                              </h4>
                            </a>
                            <div id="total" class="collapse">
                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Doctor Fee</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$0</p>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Facility Fee</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$226</p>
                                </div>
                              </div>

                              <div class="row">
                                <div class="col-md-7">
                                  <p class="paragraph">Medicare Pays</p>
                                </div>

                                <div class="col-md-5 text-right">
                                  <p class="paragraph">$181</p>
                                </div>
                              </div>

                              <div class="row bckground p-2">
                                <div class="col-md-7">
                                  <h4 class="mb-0 mt-1 h-4">
                                    Patient Pays
                                  </h4>
                                </div>

                                <div class="col-md-5 text-right">
                                  <h4 class="colr mb-0 mt-1 h-4">$45</h4>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <p class="paragraph mb-0">Private</p>
                      </div>
                      <div class="card-body pl-3">
                        <p class="paragraph mb-0">
                          1204 Cloquet Ave , Cloquet, MN, 55720-1622
                        </p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12 pl-0 pr-0">
                    <div class="card">
                      <div class="card-header header pl-3">
                        <p class="paragraph mb-0">10AM - 8PM</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-1"></div>
        </div>
      </div>
    </div>

    <!--END OF REVIEW MODAL-->
  </main>
  <!-- page-content" -->
</div>

@endsection

@section('script')

<script>
  $(document).on("click", ".pin-location", function() {

    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showPosition);
    } else {
      x.innerHTML = "Geolocation is not supported by this browser.";
    }
  })

  function showPosition(position) {
    geoJsonCall(position.coords.longitude, position.coords.latitude);
  }

  function geoJsonCall(lat, long) {

    geojson.features.forEach(function(marker, index) {
      // create a HTML element for each feature
      var el = document.createElement("div");
      el.className = "marker1";
      // make a marker for each feature and add to the map
      new mapboxgl.Marker(el)
        .setLngLat([lat, long])
        .setPopup(
          new mapboxgl.Popup({
            offset: 25
          }) // add popups
          .setHTML("<p>" + marker.properties.description + "</p>")
        )
        .addTo(map);

      map.jumpTo({
        center: [lat, long],
        zoom: 8,
        pitch: 45,
        bearing: 90
      });

    });

    /* geojson.features.forEach(function (marker, index) {
    // create a HTML element for each feature

    var el = document.createElement("div");
    el.className = "marker1";
    // make a marker for each feature and add to the map
    new mapboxgl.Marker(el)
            .setLngLat(long,lat)
            .setPopup(
                    new mapboxgl.Popup({ offset: 25 }) // add popups
                            .setHTML("<p>" + marker.properties.description + "</p>")
            )
            .addTo(map);
    });*/
  }


  var doctorFilterIcon = document.getElementById('doctor-advance-filter');
  var procedureFilterIcon = document.getElementById('procedure-advance-filter');
  var doctorProcedureList = document.getElementById('doctor-procedure-list');
  var mobileCurrentLocation = document.getElementById('mobile-current-location');

  $(document).ready(function() {
    $('.filter').on('click', function() {
      if (doctorFilterIcon.src.match("{{ asset('html/assets/img/filter.svg') }}")) {
        doctorFilterIcon.src = "{{ asset('html/assets/img/filter-2.svg') }}";
        $('.doctor-popup').removeClass('clicked-class');
        $('.hospital-popup').removeClass('clicked-class');
      } else {
        doctorFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
      }
    });
    $('.filter').on('click', function() {
      if (procedureFilterIcon.src.match("{{ asset('html/assets/img/filter.svg') }}")) {
        procedureFilterIcon.src = "{{ asset('html/assets/img/filter-2.svg') }}";
        $('.doctor-popup').removeClass('clicked-class');
        $('.hospital-popup').removeClass('clicked-class');
      } else {
        procedureFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
      }
    });

    $('.doctor-popup').on('click', function() {

      if ($('.panels .doctor-panel').hasClass('popup-none')) {
        $('.doctor-popup').addClass('clicked-class');
        $('.hospital-popup').removeClass('clicked-class');
        $('.doctor-panel').removeClass('popup-none').addClass('popup-block');
        $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
        $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
        doctorFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
        procedureFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
      } else {
        $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
        $('.doctor-popup').removeClass('clicked-class');
      }
    });
    $('.hospital-popup').on('click', function() {
      if ($('.panels .hospital-panel').hasClass('popup-none')) {
        $('.hospital-popup').addClass('clicked-class');
        $('.doctor-popup').removeClass('clicked-class');
        $('.hospital-panel').removeClass('popup-none').addClass('popup-block');
        $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
        $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
        doctorFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
        procedureFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
      } else {
        $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
        $('.hospital-popup').removeClass('clicked-class');
      }
    });
    $('.filter').on('click', function() {
      if ($('.panels .advance-search-panel').hasClass('popup-none')) {
        $('.advance-search-panel').removeClass('popup-none').addClass('popup-block');
        $('.hospital-panel').removeClass('popup-block').addClass('popup-none');
        $('.doctor-panel').removeClass('popup-block').addClass('popup-none');
      } else {
        $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
      }
    });
    $('.advance-search .advance-close-btn').on('click', function() {
      $('.advance-search-panel').removeClass('popup-block').addClass('popup-none');
      doctorFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
      procedureFilterIcon.src = "{{ asset('html/assets/img/filter.svg') }}";
    });


    //mobile view script
    
    $(".mobile-sidenav-showhide").click(function() {
      if (doctorProcedureList.src.match("{{ asset('html/assets/img/bars-highlighted.svg') }}")) {
        doctorProcedureList.src = "{{ asset('html/assets/img/bars.svg') }}";
        $(".mobile-sidenav-showhide").removeClass("icon-highlight")
        // console.log("hi");
      } else {
        doctorProcedureList.src = "{{ asset('html/assets/img/bars-highlighted.svg') }}";
        $(".mobile-sidenav-showhide").addClass("icon-highlight")
      }
      $(".mobile-view").toggle();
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
    $('#mobile-current-location').on('click', function() {
      if (mobileCurrentLocation.src.match("{{ asset('html/assets/img/mobile-location.svg') }}")) {
        mobileCurrentLocation.src = "{{ asset('html/assets/img/mobile-location-highlighted.svg') }}";
        $("#mobile-current-location").addClass("icon-highlight")
      }else{
        mobileCurrentLocation.src = "{{ asset('html/assets/img/mobile-location.svg') }}";
        $("#mobile-current-location").removeClass("icon-highlight")
      }
    });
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
  var map = new mapboxgl.Map({
    container: "map",
    style: "mapbox://styles/mapbox/streets-v11",
    center: [-82.81144, 42.404301],
    zoom: 5,
  });
  var geojson = {
    type: "FeatureCollection",
    features: [{
        type: "Feature",
        geometry: {
          type: "Point",
          coordinates: [-82.81144, 42.404301],
        },
        properties: {
          title: "Mapbox",
          description: "Jane Peterson",
        },
      },
      {
        type: "Feature",
        geometry: {
          type: "Point",
          coordinates: [-92.45111, 46.72146],
        },
        properties: {
          title: "Mapbox",
          description: "Alys Patton",
        },
      },
      {
        type: "Feature",
        geometry: {
          type: "Point",
          coordinates: [-78.93146, 34.98228],
        },
        properties: {
          title: "Mapbox",
          description: "Naomi Curtis",
        },
      },
      {
        type: "Feature",
        geometry: {
          type: "Point",
          coordinates: [-81.81144, 41.404301],
        },
        properties: {
          title: "Mapbox",
          description: "Marshall Giles",
        },
      },
    ],
  };
  geojson.features.forEach(function(marker, index) {
    // create a HTML element for each feature

    var el = document.createElement("div");
    el.className = "marker" + index;
    // make a marker for each feature and add to the map
    new mapboxgl.Marker(el)
      .setLngLat(marker.geometry.coordinates)
      .setPopup(
        new mapboxgl.Popup({
          offset: 25
        }) // add popups
        .setHTML("<p>" + marker.properties.description + "</p>")
      )
      .addTo(map);
  });




  function openNav() {
    document.getElementById("Sidenav").style.width = "90%";
    document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
  }

  function closeNav() {
    document.getElementById("Sidenav").style.width = "0";
    document.getElementById("main").style.marginRight = "0";
    document.body.style.backgroundColor = "white";
  }



  $(document).on('click', '#cost-info', (e) => {
    if ($('#cost-info').find("i").hasClass('fa fa-sort-down')) {
      $('#cost-info').find("i").removeClass("fa fa-sort-down").addClass("fa fa-sort-up");
    } else {
      $('#cost-info').find("i").removeClass("fa fa-sort-up").addClass("fa fa-sort-down");
    }
    $('#cost').slideToggle();
  });


  $(document).on('click', '#total-info', (e) => {
    if ($('#total-info').find("i").hasClass('fa fa-sort-down')) {
      $('#total-info').find("i").removeClass("fa fa-sort-down").addClass("fa fa-sort-up");
    } else {
      $('#total-info').find("i").removeClass("fa fa-sort-up").addClass("fa fa-sort-down");
    }
    $('#total').slideToggle();
  });

  $(document).on('click', '#total-cost', (e) => {
    if ($('#total-cost').find("i").hasClass('fa fa-sort-down')) {
      $('#total-cost').find("i").removeClass("fa fa-sort-down").addClass("fa fa-sort-up");
    } else {
      $('#total-cost').find("i").removeClass("fa fa-sort-up").addClass("fa fa-sort-down");
    }
    $('#cost1').slideToggle();
  });
</script>
@endsection
