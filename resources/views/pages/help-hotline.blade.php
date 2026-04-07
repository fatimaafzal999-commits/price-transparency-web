@extends('layout.app')

@section('content')
    <section class="login-bg">
        <div class="container pt-10 cstm-container">
            <div class="row">
                <div class="col-md-12 center">

                    <h1 class="search-head">How can we help?
                    </h1>


                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12 center">
                    <select class="js-example-basic-single form-select" name="state">
                        <option></option>
                        <option value="Questions" {{ $type == 0 ? 'selected' : '' }} >Questions about my medical bill</option>
                        <option value="Procedure" {{ $type == 1 ? 'selected' : '' }}>Procedure Questions</option>
                        <option value="Schedule" {{ $type == 2 ? 'selected' : '' }}>Schedule Appointment</option>
                        <option value="Other" {{ $type == 3 ? 'selected' : '' }}>Other</option>
                    </select>
                    {{--<select class="form-select" aria-label="Default select example" id="selectC">--}}
                        {{--<option value="">Select</option>--}}
                        {{--<option value="Questions">Questions about my medical bill</option>--}}
                        {{--<option value="Procedure">Procedure Questions</option>--}}
                        {{--<option value="Schedule">Schedule Appointment</option>--}}
                        {{--<option value="Other">Other</option>--}}
                    {{--</select>--}}
                </div>
            </div>

            <div class="mt-3">
                @if($errors->any())
                @foreach($errors->all() as $error)
                <div class="alert alert-danger" role="alert">
                    <strong>Validation Error: </strong> {{ $error }}
                </div>
                @endforeach
                @endif
            </div>
            <div class="Questions box">
                <div class="row mt-4 pb-4" >
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card cstm-card">
                                    <div class="card-body p-5">
                                        <div class="row">
                                            <div class="col-md-12 col-lg-12">
                                                <p class="mb-4 p-text">To receive a call back regarding questions or concerns about your medical expenses, please provide your phone number and upload a copy of your bill, or select from your existing files:</p>

                                                <span class="">
				   <input type="text" class="form-control" placeholder="What is your billing question?">
				   </span>

                                            </div>

                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4 mb-4">
                            <div class="col-md-12 col-lg-12">
                                <div class="card">
                                    <div class="card-body pt-0 pl-0 pr-0">
                                        <form action="{{ route('mf.delete') }}" method="post">
                                            @csrf
                                        <div class="table-responsive">
                                        <table id="fileTable" class="table hotline-help-table mt-0" style="width:100%">
                                            <thead>
                                            <tr>
                                                <th scope="checkbox" class="check-col">
                                                    <div class="form-check">
                                                        <input  type="checkbox" value="" id="flexCheckDefault">
                                                    </div>
                                                </th>
                                                <th scope="dateadded" class="head-th">Date Added</th>
                                                <th scope="filename" class="head-th">File Name</th>
                                                <th scope="filetype" class="head-th">File Type</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($files as $file)
                                                <tr>
                                                <td>
                                                    <div class="form-check">
                                                    <input type="checkbox" name="fileId[]" value="{{ $file->id }}" id="flexCheckDefault{{ $file->id }}">
                                                    </div>
                                                </td>
                                                <td>{{ $file->created_at }} </td>
                                                <td>
                                                    <a target="_blank" rel="noopener" href="{{ URL::to($file->path) }}">
                                                    {{ $file->name }}
                                                    </a>

                                                    <a href="javascript:void(0)" onclick="openFileModal({{$file->id}}, `{{$file->name}}`)" class="ml-2">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                </td>
                                                <td>{{ $file->type }} </td>

                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        </div>
                                        <button class="btn btn-primary btn-sm m-4" type="submit">
                                            Delete Selected
                                        </button>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>






                    </div>

                    <div class="col-md-3">
                        <div class="card cstm-card">
                            <div class="card-body cstm-padding">
                                <form action="{{ route('hh.submit') }}" method="POST" enctype="multipart/form-data" name="myForm" class="mb-3">
                                @csrf
                                <input type="hidden" name="type" value="0">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <h6 class="h-text">
                                            Our callback hours are:<br> Monday-Friday<br> 9:00am-5:00pm PST

                                        </h6>
                                    </div>

                                </div>


                                <div class="row">
                                    <div class="col-md-12">
                                    <div class="drop-zone-file">
    <span class="drop-zone__text"><img alt="add" src="{{ asset('html/assets/img/grey-plus.svg') }}" class="img-resonsive" width="30"><br>Click or drag file to this area</span>
    <input type="file" name="myFile" class="drop-zone__input">
    <img id="cross" alt="cross" src="{{ asset('html/assets/img/cross.svg') }}" style="display: none"/>
       </div>

                                    </div>
                                </div>



                                <div class="row mt-3">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="form-group cstm-form-group">

                                            <input type="text" class="form-control cstm-control phone" name="phone_number" value="{{ auth()->user()->phone_number ?? '' }}" id="name">
                                            <label class="text-label">Phone Number</label>
                                            <img alt="add" src="{{ asset('html/assets/img/phone-grey.svg') }}" width="20" class="img-resonsive img-not-hover">
                                            <img alt="hover" src="{{ asset('html/assets/img/phone-hover.svg') }}" width="20" class="img-resonsive img-hover">
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-12 col-lg-12 center">
                                        <button type="submit" class="btn btn-callback p-4 " disabled id="send" style="background: #E8E8E8;
border-radius: 4px;">Submit and request callback</button>
                                    </div>
                                </div>

                                </form>




                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div  class="Procedure box">
                <div class="row mt-4 pb-4">
                    <div class="col-md-12">
                        <div class="card cstm-card">
                            <div class="card-body p-5">
                                <h5 class="title">For questions or concerns about a medical procedure, please contact us or request a callback. </h5>
                                <p class="card-text">Our contact and callback hours are Monday-Friday 9:00am-5:00pm PST</p>
                                <div class="row">

                                    <div class="col-md-5 mb-2">
                                        <div class="card bg-card" style="min-height: 264px;">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-2">

                                                        <img alt="phone" src="{{ asset('html/assets/img/phone-no.svg') }}" class="img-resonsive width-img">

                                                    </div>
                                                    <div class="col-md-7">
                                                        <h5 class="h5-text mt-2">Contact us</h5>
                                                    </div>
                                                </div>
                                                <div class="row mt-4">
                                                    <div class="col-md-12 pr-0">
                                                        <p class="p-title">To reach us during business hours, please dial:</p>
                                                        <p class="p-tit">(XXX) XXX - XXXX</p>
                                                    </div>

                                                </div>


                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-5 mb-2">
                                        <div class="card bg-card">
                                            <div class="card-body">
                                                <form action="{{ route('hh.submit') }}" method="POST" enctype="multipart/form-data" name="procedureQuestionForm" class="mb-3">
                                                    @csrf
                                                    <input type="hidden" name="type" value="1">
                                                <div class="row">
                                                    <div class="col-md-2">

                                                        <img alt="clock" src="{{ asset('html/assets/img/clock.svg') }}" class="img-resonsive width-img">

                                                    </div>
                                                    <div class="col-md-8">
                                                        <h5 class="h5-text mt-2">Request a Call</h5>
                                                    </div>
                                                </div>
                                                <div class="row mt-4">
                                                    <div class="col-md-12">
                                                        <div class="form-group cstm-form-group">

                                                            <input type="text" name="detail" class="form-control cstm-detail cstm-detail-placeholder-procedure" placeholder="Question or concern regarding your procedure">
                                                            <label class="text-label">Details</label>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group cstm-form-group">

                                                            <input type="text" name="phone_number" class="form-control mandatoryfields cstm-control phone" id="name" value="{{ auth()->user()->phone_number ?? '' }}">
                                                            <label class="text-label">Phone Number</label>
                                                            <img alt="phone" src="{{ asset('html/assets/img/phone-grey.svg') }}" width="20" class="img-resonsive img-not-hover">
                                                            <img alt="phone" src="{{ asset('html/assets/img/phone-hover.svg') }}" width="20" class="img-resonsive img-hover">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 text-center">
                                                        <button type="submit" class="btn btn-callback mt-4"  style="background: #E8E8E8;border-radius: 4px;">Submit and request callback</button>
                                                    </div>
                                                </div>
                                                </form>

                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-md-1"></div>

                                </div>
                            </div>
                        </div>

                    </div>

                </div>




            </div>
            <div  class="Schedule box">
                <div class="row mt-4 pb-4">
                    <div class="col-md-12">
                        <div class="card cstm-card">
                            <div class="card-body p-5">
                                <h5 class="title">For assistance in scheduling an appointment, please contact us or request a callback.  </h5>
                                <p class="card-text">Our contact and callback hours are Monday-Friday 9:00am-5:00pm PST</p>
                                <div class="row">

                                    <div class="col-md-5 mb-2">
                                        <div class="card bg-card" style="min-height: 336px;">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-2">

                                                        <img alt="phone" src="{{ asset('html/assets/img/phone-no.svg') }}" class="img-resonsive width-img">

                                                    </div>
                                                    <div class="col-md-7">
                                                        <h5 class="h5-text mt-2">Contact us</h5>
                                                    </div>
                                                </div>
                                                <div class="row mt-4">
                                                    <div class="col-md-12 pr-0">
                                                        <p class="p-title">To reach us during business hours, please dial:</p>
                                                        <p class="p-tit">(XXX) XXX - XXXX</p>
                                                    </div>

                                                </div>


                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-5 mb-2">
                                        <div class="card bg-card">
                                            <div class="card-body">
                                                <form action="{{ route('hh.submit') }}" method="POST" enctype="multipart/form-data" name="procedureQuestionForm2" class="mb-3">
                                                    @csrf
                                                    <input type="hidden" name="type" value="2">
                                                <div class="row">
                                                    <div class="col-md-2">

                                                        <img alt="clock" src="{{ asset('html/assets/img/clock.svg') }}" class="img-resonsive width-img">

                                                    </div>
                                                    <div class="col-md-8">
                                                        <h5 class="h5-text mt-2">Request a Call</h5>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <p class="p-title mb-0 mt-2">To request a callback, please provide your phone number. To expedite the call, please also include some basic information regarding the appointment you’d like to make, including the procedure, hospital name, and hospital location.</p>

                                                    </div>


                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-12">
                                                        <div class="form-group cstm-form-group">

                                                            <input type="text" name="detail" class="form-control cstm-detail cstm-detail-placeholder-schedule" placeholder="Procedure, Hospital Name, City, State">
                                                            <label class="text-label">Details</label>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group cstm-form-group">

                                                            <input type="text" name="phone_number" class="form-control mandatoryfields cstm-control phone" value="{{ auth()->user()->phone_number ?? '' }}">
                                                            <label class="text-label">Phone Number</label>
                                                            <img alt="phone" src="{{ asset('html/assets/img/phone-grey.svg') }}" width="20" class="img-resonsive img-not-hover">
                                                            <img alt="phone" src="{{ asset('html/assets/img/phone-hover.svg') }}" width="20" class="img-resonsive img-hover">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 text-center">
                                                        <button type="submit" class="btn btn-callback mt-4" style="background: #E8E8E8;
border-radius: 4px;">Submit and request callback</button>
                                                    </div>
                                                </div>
                                                </form>

                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
            <div  class="Other box">
                <div class="row mt-4 pb-4">
                    <div class="col-md-12">
                        <div class="card cstm-card">
                            <div class="card-body p-5">
                                <h5 class="title">For other questions or concerns, please contact us or request a callback.  </h5>
                                <p class="card-text">Our contact and callback hours are Monday-Friday 9:00am-5:00pm PST</p>
                                <div class="row">
                                    <div class="col-md-5 mb-2">
                                        <div class="card bg-card " style="min-height: 320px;">
                                            <div class="card-body">
                                            <form action="{{ route('hh.submit') }}" method="POST" enctype="multipart/form-data" name="procedureQuestionForm3" class="mb-3">
                                                @csrf
                                                <input type="hidden" name="type" value="3">
                                                <div class="row">
                                                    <div class="col-md-2">

                                                        <img alt="phone" src="{{ asset('html/assets/img/phone-no.svg') }}" class="img-resonsive width-img">

                                                    </div>
                                                    <div class="col-md-7">
                                                        <h5 class="h5-text mt-2">Contact us</h5>
                                                    </div>
                                                </div>
                                                <div class="row mt-4">
                                                    <div class="col-md-12 pr-0">
                                                        <p class="p-title">To reach us during business hours, please dial:</p>
                                                        <p class="p-tit">(XXX) XXX - XXXX</p>
                                                    </div>

                                                </div>


                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-5 mb-2">
                                        <div class="card bg-card" >
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-2">

                                                        <img alt="clock" src="{{ asset('html/assets/img/clock.svg') }}" class="img-resonsive width-img">

                                                    </div>
                                                    <div class="col-md-8">
                                                        <h5 class="h5-text mt-2">Request a Call</h5>
                                                    </div>
                                                </div>
                                                <div class="row mt-2">
                                                    <div class="col-md-12">
                                                        <p class="p-title mb-0">To request a callback, please provide your phone number and a brief note about the nature of your request and we will get back to you as soon as possible!</p>


                                                    </div>


                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-md-12">
                                                        <div class="form-group cstm-form-group">

                                                            <input type="text" name="detail" class="form-control  cstm-detail cstm-detail-placeholder-other" placeholder="Briefly describe what you’re calling about">
                                                            <label class="text-label">Details</label>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group cstm-form-group">

                                                            <input type="text" name="phone_number" class="form-control mandatoryfields cstm-control phone" value="{{ auth()->user()->phone_number ?? '' }}">
                                                            <label class="text-label">Phone Number</label>
                                                            <img alt="phone" src="{{ asset('html/assets/img/phone-grey.svg') }}" width="20" class="img-resonsive img-not-hover">
                                                            <img alt="phone" src="{{ asset('html/assets/img/phone-hover.svg') }}" width="20" class="img-resonsive img-hover">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 text-center">
                                                        <button type="submit" class="btn btn-callback  mt-4" style="background: #E8E8E8;
border-radius: 4px;">Submit and request callback</button>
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
    </section>
    <!--END OF PAGE CONTENT-->



@endsection

@section('script')
    <script src="{{ asset('html/assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js" integrity="sha384-bX64nQ/u/Jovgh0rdhdtHy2BMWv9TOOds6b4reiVcJ0KcA76JdIxmwar1pN2NsUj" crossorigin="anonymous"></script>
    <script>

document.querySelectorAll(".drop-zone__input").forEach((inputElement) => {
  const dropZoneElement = inputElement.closest(".drop-zone-file");

  dropZoneElement.addEventListener("click", (e) => {
    inputElement.click();
  });

  inputElement.addEventListener("change", (e) => {
    if (inputElement.files.length) {
      updateThumbnail(dropZoneElement, inputElement.files[0]);
    }
  });

  dropZoneElement.addEventListener("dragover", (e) => {
    e.preventDefault();
    dropZoneElement.classList.add("drop-zone-file--over");
  });

  ["dragleave", "dragend"].forEach((type) => {
    dropZoneElement.addEventListener(type, (e) => {
      dropZoneElement.classList.remove("drop-zone-file--over");
    });
  });

  dropZoneElement.addEventListener("drop", (e) => {
    e.preventDefault();

    if (e.dataTransfer.files.length) {
      inputElement.files = e.dataTransfer.files;
      updateThumbnail(dropZoneElement, e.dataTransfer.files[0]);
    }

    dropZoneElement.classList.remove("drop-zone-file--over");
  });
});

/**
 * Updates the thumbnail on a drop zone element.
 *
 * @param {HTMLElement} dropZoneElement
 * @param {File} file
 */
function updateThumbnail(dropZoneElement, file) {
  let thumbnailElement = dropZoneElement.querySelector(".drop-zone-file__thumb");

  // First time - remove the prompt
  if (dropZoneElement.querySelector(".drop-zone__text")) {
    dropZoneElement.querySelector(".drop-zone__text").remove();
  }

  // First time - there is no thumbnail element, so lets create it
  if (!thumbnailElement) {
    thumbnailElement = document.createElement("div");
    thumbnailElement.classList.add("drop-zone-file__thumb");
    dropZoneElement.appendChild(thumbnailElement);
  }

  thumbnailElement.dataset.label = file.name;

  // Show thumbnail for image files
  if (file.type.startsWith("image/")) {
    const reader = new FileReader();

    reader.readAsDataURL(file);
    reader.onload = () => {
      thumbnailElement.style.backgroundImage = `url('${reader.result}')`;
      document.getElementById("cross").style.display = "block";
    };
  } else {
    thumbnailElement.style.backgroundImage = null;
  }
}

$(document).on("click","#cross",function() {
               $(".drop-zone-file__thumb").hide();
                $(".drop-zone__text").show();
                $("#cross").hide();


            });


        function getFile() {
            document.getElementById("upfile").click();
        }
        //
        // function sub(obj) {
        //     // $('body').addClass('loader');
        //     var file = obj.value;
        //     var fileName = file.split("\\");
        //     document.getElementById("uploadBtn").innerHTML = fileName[fileName.length - 1];
        //     // document.myForm.submit();
        //
        //     event.preventDefault();
        //     // $('body').removeClass('loader');
        //
        // }
        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
            }
            document.getElementById("uploadBtn").style.display = "none";
            document.getElementById("output").style.display = "block";
            document.getElementById("cross").style.display = "block";
        };

        document.getElementById("name").addEventListener("keyup", function() {
            var nameInput = document.getElementById('name').value;
            if (nameInput != "") {
                document.getElementById('send').removeAttribute("disabled");
                document.getElementById("send").style.background = "dodgerblue";
                document.getElementById("send").style.color = "white";
            } else {
                document.getElementById('send').setAttribute("disabled", null);
                document.getElementById("send").style.background = "lightgray";
                document.getElementById("send").style.color = "black";
            }
        });
        $(document).ready(function() {
            $('.js-example-basic-single').select2({
                minimumResultsForSearch: Infinity,
                placeholder: "Select"
            });
            $('.phone').usPhoneFormat({
                format: '(xxx) xxx-xxxx',
            });
            $(".phone").keydown(function(e){
                if( (e.keyCode > 57 && e.keyCode < 90)){
                    e.preventDefault();
                }
            });
            $('#example').DataTable({
                searching: false,
                bLengthChange: false,
                bInfo: false,
                lengthMenu: [[5, 10, 25, 50, -1],[5, 10, 25, 50, "All"]],
                "columns":[
                    {
                        "sortable": false
                    },
                    {
                        "sortable": true
                    },
                    {
                        "sortable": false
                    },
                    {
                        "sortable": false
                    }
                ]
            });
            $('#fileTable').DataTable({
                searching: false,
                bLengthChange: false,
                bInfo: false,
                lengthMenu: [[5, 10, 25, 50, -1],[5, 10, 25, 50, "All"]],
                "columns":[
                    {
                        "sortable": false
                    },
                    {
                        "sortable": true
                    },
                    {
                        "sortable": false
                    },
                    {
                        "sortable": false
                    }
                ]
            });
            $("select").change(function(){
                $(this).find("option:selected").each(function(){
                    var optionValue = $(this).attr("value");
                    if(optionValue){
                        $(".login-bg").addClass("h-100");
                        $(".box").not("." + optionValue).hide();
                        $("." + optionValue).show();
                    } else{
                        $(".box").hide();
                        $(".login-bg").removeClass("h-100");
                        $(".login-bg").css("height", "100vh");

                    }
                });
            }).change();
            $('#flexCheckDefault').click(function(event) {
                if(this.checked) {
                    // Iterate each checkbox
                    $(':checkbox').each(function() {
                        this.checked = true;
                        $(this).closest('tr').addClass("highlight");
                    });
                } else {
                    $(':checkbox').each(function() {
                        this.checked = false;
                        $(this).closest('tr').removeClass("highlight");
                    });
                }
            });
            $(".mandatoryfields").on("keyup", function () {
                if($(this).val()==''){
                    $('.btn-callback').css({background:'lightgray'});
                    $('.btn-callback').css({color:'black'})
                }
                else{
                    $('.btn-callback').css({background:'#1E90FF'});
                    $('.btn-callback').css({color:'white'})
                }

            });

            $("input[type='checkbox']").on('change', function() {
                if ($(this).is(":checked")) {
                    $(this).closest('tr').addClass("highlight");

                } else {
                    $(this).closest('tr').removeClass("highlight");
                }
            });
            $('.cstm-detail-placeholder-procedure').focus(function() {
                $(this).attr('placeholder', 'xxxxx')
            }).blur(function() {
                $(this).attr('placeholder', 'Question or concern regarding your procedure')
            });

            $('.cstm-detail-placeholder-schedule').focus(function() {
                $(this).attr('placeholder', 'xxxxx')
            }).blur(function() {
                $(this).attr('placeholder', 'Procedure, Hospital Name, City, State')
            });
            $('.cstm-detail-placeholder-other').focus(function() {
                $(this).attr('placeholder', 'xxxxx')
            }).blur(function() {
                $(this).attr('placeholder', 'Briefly describe what you’re calling about')
            });
            $('.cstm-control').focus(function() {
                $(".img-not-hover").hide();
                $(".img-hover").show();
            }).blur(function() {
                $(".img-hover").hide();
                $(".img-not-hover").show();
            });


            // $(".cstm-detail").focusin(function(){
            //     $(".img-not-hover").hide();
            //     $(".img-hover").show();
            // });
            // $(".cstm-detail").focusout(function(){
            //     $(".img-hover").hide();
            //     $(".img-not-hover").show();
            //
            // });


        });
    </script>
@endsection
