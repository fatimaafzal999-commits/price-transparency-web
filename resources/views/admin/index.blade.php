@extends('admin.layout')

@php
    $title = 'Admin Panel';
    if (auth()->user()->hasRole('agent'))
        $title = 'Agent Portal';

@endphp

@section('title', $title)

@section('content')


<div class="container-fluid mt-4 pt-2 admin-dashboard">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mt-n5 mb-5">Overview</h1>

        </div>
    </div>

    <!--START OF PAGE CONTENT-->
    <section class="overview-bg">
        <div class="container-fluid">
            <section class="card-info">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="card admin-card mb-2">
                            <div class="card-body">
                                <span class="card-title">Unresolved</span><br>
                                <span class="card-text-dashboard">60</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="card admin-card mb-2">
                            <div class="card-body">
                                <span class="card-title">Overdue</span><br>
                                <span class="card-text-dashboard">16</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="card admin-card mb-2">
                            <div class="card-body">
                                <span class="card-title">Open</span><br>
                                <span class="card-text-dashboard">43</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="card admin-card mb-2">
                            <div class="card-body">
                                <span class="card-title">On hold</span><br>
                                <span class="card-text-dashboard">64</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="mt-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h2 class="trends-head">Today’s trends</h2>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <p class="page-text">as of 25 May 2019, 09:41 PM</p>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="row">
                                            <div class="col-lg-3"></div>
                                            <div class="col-lg-4">
                                                <p class="graph"><img src="{{ asset('html/assets/img/divider-graph.svg') }}" alt="today" class="img-graph">  <span>Today</span></p>
                                            </div>
                                            <div class="col-lg-5">
                                                <p class="graph"><img src="{{ asset('html/assets/img/divider-graph.svg') }}" alt="yesterday" class="img-graph">  <span>Yesterday</span></p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="chartjs-size-monitor">
                                            <div class="chartjs-size-monitor-expand">
                                                <div class=""></div>
                                            </div>
                                            <div class="chartjs-size-monitor-shrink">
                                                <div class=""></div>
                                            </div>
                                        </div>
                                        <canvas id="canvas" style="display: block; width: 1379px; height: 689px;" width="1379" height="689" class="chartjs-render-monitor"></canvas>



                                    </div>
                                </div>

                            </div>

                            <div class="col-lg-4">

                                <div class="card p-0 card-radius border">
                                    <div class="card-body p-3">
                                        <h4 class="h-head">Resolved</h4>
                                        <p class="p-text">449</p>
                                    </div>
                                </div>
                                <div class="card p-0 card-radius border">
                                    <div class="card-body p-3">
                                        <h4  class="h-head">Resolved</h4>
                                        <p class="p-text">449</p>
                                    </div>
                                </div>
                                <div class="card p-0 card-radius border">
                                    <div class="card-body p-3">
                                        <h4  class="h-head">Resolved</h4>
                                        <p class="p-text">449</p>
                                    </div>
                                </div>
                                <div class="card p-0 card-radius border">
                                    <div class="card-body p-3">
                                        <h4  class="h-head">Resolved</h4>
                                        <p class="p-text">449</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="li-sec mb-5">
                <div class="row">
                    <div class="col-lg-6 mb-2">
                        <div class="overview-card-container">
                            <div class="overview-dv-header">
                                <div class="row">
                                    <div class="col-sm-6 dv-title">Unresolved Requests</div>
                                    <div class="col-sm-6 view-link text-right">View details</div>
                                </div>
                            </div>

                            <div class="list-group d-flex flex-row flex-wrap">
                            <span class="list-group-item w-50 list-group-item-action">
                                Pending Callback
                            </span>
                                <span class="list-group-item w-50 list-group-item-action text-right stats">
                                4238
                            </span>
                                <span class="list-group-item w-50 list-group-item-action">
                                Awaiting Patient Response
                            </span>
                                <span class="list-group-item w-50 list-group-item-action text-right stats">
                                1005
                            </span>
                                <span class="list-group-item w-50 list-group-item-action">
                                Request Complications
                            </span>
                                <span class="list-group-item w-50 list-group-item-action text-right stats">
                                914
                            </span>
                                <span class="list-group-item w-50 list-group-item-action">
                                Other
                            </span>
                                <span class="list-group-item w-50 list-group-item-action text-right stats">
                                281
                            </span>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-2">
                        <div class="overview-card-container">
                            <div class="overview-dv-header task-li">
                                <div class="row">
                                    <div class="col-sm-6 dv-title">Tasks <br><span class="overview-title-desc">Today</span></div>
                                    <div class="col-sm-6 view-link text-right">View all</div>
                                </div>
                            </div>

                            <div class="list-group d-flex flex-row flex-wrap">
                            <span class="list-group-item w-50 list-group-item-action create-task">
                                Create new task
                            </span>
                                <span class="list-group-item w-50 list-group-item-action text-right">
                               <img src="{{ asset('html/assets/img/add-icon.svg') }}" alt="Add" />
                                                       </span>
                                <span class="list-group-item w-50 list-group-item-action">
                                <label class="checkbox-container">
                                    <input type="checkbox">
                                    <span class="checkmark"></span>Finish ticket update
                                </label>
                            </span>
                                <span class="list-group-item w-50 list-group-item-action text-right">
                                <span class="urg-bg">URGENT</span>
                            </span>
                                <span class="list-group-item w-50 list-group-item-action">
                                 <label class="checkbox-container">
                                    <input type="checkbox" checked="checked">
                                    <span class="checkmark"></span>Create new ticket example
                                </label>
                            </span>
                                <span class="list-group-item w-50 list-group-item-action text-right">
                                <span class="new-bg">NEW</span>
                            </span>
                                <span class="list-group-item w-50 list-group-item-action">
                                <label class="checkbox-container">
                                    <input type="checkbox">
                                    <span class="checkmark"></span>Update ticket report
                                </label>
                            </span>
                                <span class="list-group-item w-50 list-group-item-action text-right">
                                <span class="def-bg">DEFAULT</span>
                            </span>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </section>
    <!--END OF PAGE CONTENT-->
    </section>


</div>

<!-- Modal -->
<div class="modal fade" id="changePassowrd" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Important Notice</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger" role="alert">
                    <strong>Danger!</strong> Please, change your password. <a href="{{ URL::to('update-password') }}">Click here to change password</a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script src="https://cdn2.hubspot.net/hubfs/476360/Chart.js" integrity="sha384-QzN1ywg2QLsf72ZkgRHgjkB/cfI4Dqjg6RJYQUqH6Wm8qp/MvmEYn+2NBsLnhLkr" crossorigin="anonymous"></script>
    <script src="https://cdn2.hubspot.net/hubfs/476360/utils.js" integrity="sha384-94dDxkuMhvqCGDUDQGbW1q480eBRCS5a1tClyTnOZGzlRqjtPkHwkjS9WpxtN8Vp" crossorigin="anonymous"></script>
<script>

var config = {
type: 'line',
data: {
labels: ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11','12','13','14','15','16','17','18','19','20','21','22'],
datasets: [{
<!-- label: 'Yesterday', -->
backgroundColor: window.chartColors.grey,
borderColor: window.chartColors.grey,
fill: false,
data: [
10,
20,
30,
40,
50

],
}, {
<!-- label:false, -->
backgroundColor: window.chartColors.blue,
borderColor: window.chartColors.blue,
fill: false,
data: [

20,
25,
45,
35,
55,
60
],

}]
},
options: {
responsive: true,
title: {
display: true
},
legend: {
display: false
},
scales: {
xAxes: [{

display: true,
scaleLabel: {
display: true,

},
gridLines: {
display: false
}
}],
yAxes: [{
display: true,
//type: 'logarithmic',
scaleLabel: {
display: false,
labelString: 'Index Returns'
},

ticks: {
min: 0,
max: 60,

// forces step size to be 5 units
stepSize: 10
}
}]
}
}
};

window.onload = function() {
var ctx = document.getElementById('canvas').getContext('2d');
window.myLine = new Chart(ctx, config);
};

// document.getElementById('randomizeData').addEventListener('click', function() {
// config.data.datasets.forEach(function(dataset) {
// dataset.data = dataset.data.map(function() {
// return randomScalingFactor();
// });
//
// });
//
// window.myLine.update();
// });
    $(document).ready(function(){
        $(document).scroll(function() {
            if($(window).scrollTop() > 50){

                $(".admin-nav").css("background","#fff");
                $(".admin-nav").css("margin-bottom","-5px");


            }else if($(window).scrollTop() < 50){

                $(".admin-nav").css("background","none");
                $(".admin-nav").css("margin-bottom","0");


            }
        });

    });
</script>
@endpush
