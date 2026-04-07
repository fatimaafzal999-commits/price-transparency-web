@extends('layout.app')

@section('content')
<section class="login-bg profile-sec">
    <div class="container pt-10">


            <div class="main-body">



                <div class="row gutters-sm">
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex flex-column align-items-center text-center">
                                    <div style="position: relative">

                                        <img alt="image" id="output" src="{{ URL::to(auth()->user()->picture ?? 'html/assets/img/admin-avatar.svg') }}" width="100%"/>
                                    </div>
                                    <div class="mt-3">
                                        <form action="{{ route('profile.profile') }}" method="POST" enctype="multipart/form-data" id="saveFileForm" name="myForm">

                                            <div id="profileBtn" class="btn btn-sign-in" onclick="getFile()">Upload Profile Pic</div>
                                            @csrf
                                            <div style='height: 0px;width: 0px; overflow:hidden;'><input name="picture" id="upfile" type="file" value="upload" accept="image/*" onchange="loadFile(event)" /></div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-8">
                        <div class="card mb-3">
                            <div class="card-body">
                                <form method="POST" action="{{ route('profile.update') }}" id="loginForm" name="loginForm" class="px-4 py-3">
                                  <div class="row">
                                    <div class="col-md-12">
                                      @if($errors->any())
                                      @foreach($errors->all() as $error)
                                      <div class="alert alert-danger" role="alert">
                                        <strong>Validation Error: </strong> {{ $error }}
                                      </div>
                                      @endforeach
                                      @endif
                                    </div>
                                  </div>
                                  <div class="row">
                                      @csrf
                                      <div class="col-md-6">
                                    <div class="form-group cstm-form-group">
                                        <input type="text" name="first_name" value="{{ auth()->user()->first_name ?? '' }}" class="form-control cstm-form-control">
                                        <label class="dropdown-cstm-label">First Name</label>
                                    </div>
                                      </div>
                                      <div class="col-md-6">
                                    <div class="form-group cstm-form-group">

                                        <input type="text" name="last_name" value="{{ auth()->user()->last_name ?? '' }}" class="form-control cstm-form-control">
                                        <label class="dropdown-cstm-label">Last Name</label>
                                    </div>
                                      </div>
                                  </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group cstm-form-group">
                                                <input type="email" disabled value="{{ auth()->user()->email ?? '' }}" class="form-control cstm-form-control">
                                                <label class="dropdown-cstm-label">Email</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group cstm-form-group">

                                                <input type="text" name="phone_number" value="{{ auth()->user()->phone_number ?? '' }}" class="form-control cstm-form-control phone-format" maxlength="15">
                                                <label class="dropdown-cstm-label">Phone</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group cstm-form-group">
                                                <select class="form-control cstm-form-control" name="insurance">
                                                    <option value="">Select Insurance</option>
                                                    <option value="Aetna" {{ auth()->user()->insurance == 'Aetna' ? 'selected' : '' }}>Aetna</option>
                                                    <option value="Anthem" {{ auth()->user()->insurance == 'Anthem' ? 'selected' : '' }}>Anthem</option>
                                                    <option value="UHC" {{ auth()->user()->insurance == 'UHC' ? 'selected' : '' }}>UHC</option>
                                                    <option value="Cigna" {{ auth()->user()->insurance == 'Cigna' ? 'selected' : '' }}>Cigna</option>
                                                    <option value="BCBS" {{ auth()->user()->insurance == 'BCBS' ? 'selected' : '' }}>BCBS</option>
                                                    <option value="Humana" {{ auth()->user()->insurance == 'Humana' ? 'selected' : '' }}>Humana</option>
                                                    <option value="Optima" {{ auth()->user()->insurance == 'Optima' ? 'selected' : '' }}>Optima</option>
                                                    <option value="Tricare" {{ auth()->user()->insurance == 'Tricare' ? 'selected' : '' }}>Tricare</option>
                                                </select>
                                                <label class="dropdown-cstm-label">Insurance</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <button type="submit" class="btn btn-sign-in">Save info</button>
                                        <a href="{{ URL::to('password/change') }}" class="btn btn-sign-in btn-warning">Change Password</a>
                                    </div>
                                </form>

                            </div>

                    </div>
                </div>

            </div>

    </div>
</section>


@endsection

@section('script')

<script>

    function getFile() {
        document.getElementById("upfile").click();
    }

    var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
            URL.revokeObjectURL(output.src) // free memory
        }
        // document.getElementById("uploadBtn").style.display = "none";
        // document.getElementById("output").style.display = "block";
        // document.getElementById("cross").style.display = "block";
        $("#saveFileForm").submit();
    };
    $(document).ready(function() {
        $(".login-bg").css("height", "100vh");
        $('.phone-format').usPhoneFormat({
            format: '(xxx) xxx-xxxx',
        });
        $(".phone-format").keydown(function(e){
            if( (e.keyCode > 57 && e.keyCode < 90)){
                e.preventDefault();
            }
        });
        $(document).on("click","#cross",function() {
            $("#uploadBtn").show();
            $("#cross").hide();
            $("#output").hide();

        });
    });
    </script>
@endsection
