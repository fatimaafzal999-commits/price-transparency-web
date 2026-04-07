@extends('layout.app')

@section('content')
    <section class="login-bg h-100">
        <div class="container pt-10">
            <div class="row">
                <div class="col-md-12">
                    @if($errors->has('file'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                <span class="sr-only">Close</span>
                            </button>
                            <strong>Validation Error: </strong> {{ $errors->first('file') }}.
                        </div>
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center">
                        <div class="myfile-head">
                            My Files
                        </div>
                        <p class="head-desc-text">
                            Securely upload and store your files
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="row mt-4 mb-200">

                        <div class="col-md-12">

                            <div class="card pt-3">
                                <div class="card-body">

                                    <form action="{{ URL::to('my-files/save') }}" method="POST" enctype="multipart/form-data" id="saveFileForm" name="myForm" class="mb-4">
                                        <!-- <div id="yourBtn" onclick="getFile()"><img src="{{ asset('html/assets/img/plus.svg') }}" width="30"> <br>Click or drag file to this area</div> -->
                                        <div class="drop-zone">
                                        @csrf
                                        <!-- <div class="choose-btn"><input id="upfile" type="file" name="file" value="upload" onchange="sub(this)" /></div> -->
                                        <span class="drop-zone__prompt"><img alt="plus" src="{{ asset('html/assets/img/plus.svg') }}" width="30"> <br>Click or drag file to this area</span>
                                         <input type="file" name="file" value="upload" class="drop-zone__input">
                                     </div>
                                        <button type="submit" class="btn btn-primary btn-block mt-3">
                                            Save File
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-8">
                    <div class="row mt-4 ml-0 mr-0">

                        <div class="col-md-12 bg-white rounded mb-200">
                            <form action="{{ route('mf.delete') }}" method="post">
                                @csrf

                                <div class="row">
                                    <div class="col-md-12 col-lg-12 p-0">
                                        <div class="table-responsive">
                                            <table id="mytable" class="table my-files-table mt-0">
                                                <thead>
                                                <tr>
                                                    <th scope="image" class="check-col">
                                                        <div class="form-check">
                                                            <input  type="checkbox" value="" id="flexCheckDefault" >
                                                        </div>
                                                    </th>
                                                    <th scope="datejoined">Date Added</th>
                                                    <th scope="filename">File Name</th>
                                                    <th scope="filetype">File Type</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($files as $file)
                                                    <tr>
                                                        <td>
                                                            <div class="form-check">
                                                                <input type="checkbox" name="fileId[]" value="{{ $file->id }}" id="flexCheckDefault{{ $file->id }}">
                                                            </div></td>
                                                        <td>{{ $file->created_at }} </td>
                                                        <td>
                                                            <a target="_blank" rel="noopener" href="{{ URL::to($file->path) }}">
                                                                {{ $file->name }}
                                                            </a>
                                                            <a href="javascript:void(0)" onclick="openFileModal(`{{ Crypt::encrypt($file->id) }}`)" class="ml-2">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                        </td>
                                                        <td>{{ $file->type }} </td>

                                                    </tr>
                                                @endforeach

                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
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
    </section>
@endsection

@section('script')
    <script src="{{ asset('html/assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js" integrity="sha384-bX64nQ/u/Jovgh0rdhdtHy2BMWv9TOOds6b4reiVcJ0KcA76JdIxmwar1pN2NsUj" crossorigin="anonymous"></script>
    <script>
        document.querySelectorAll(".drop-zone__input").forEach((inputElement) => {
  const dropZoneElement = inputElement.closest(".drop-zone");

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
    dropZoneElement.classList.add("drop-zone--over");
  });

  ["dragleave", "dragend"].forEach((type) => {
    dropZoneElement.addEventListener(type, (e) => {
      dropZoneElement.classList.remove("drop-zone--over");
    });
  });

  dropZoneElement.addEventListener("drop", (e) => {
    e.preventDefault();

    if (e.dataTransfer.files.length) {
      inputElement.files = e.dataTransfer.files;
      updateThumbnail(dropZoneElement, e.dataTransfer.files[0]);
    }

    dropZoneElement.classList.remove("drop-zone--over");
  });
});

/**
 * Updates the thumbnail on a drop zone element.
 *
 * @param {HTMLElement} dropZoneElement
 * @param {File} file
 */
function updateThumbnail(dropZoneElement, file) {
  let thumbnailElement = dropZoneElement.querySelector(".drop-zone__thumb");

  // First time - remove the prompt
  if (dropZoneElement.querySelector(".drop-zone__prompt")) {
    dropZoneElement.querySelector(".drop-zone__prompt").remove();
  }

  // First time - there is no thumbnail element, so lets create it
  if (!thumbnailElement) {
    thumbnailElement = document.createElement("div");
    thumbnailElement.classList.add("drop-zone__thumb");
    dropZoneElement.appendChild(thumbnailElement);
  }

  thumbnailElement.dataset.label = file.name;

  // Show thumbnail for image files
  if (file.type.startsWith("image/")) {
    const reader = new FileReader();

    reader.readAsDataURL(file);
    reader.onload = () => {
      thumbnailElement.style.backgroundImage = `url('${reader.result}')`;
    };
  } else {
    thumbnailElement.style.backgroundImage = null;
  }
}

        $(document).ready(function() {
            $('#mytable').DataTable({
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

            $("input[type='checkbox']").on('change', function() {
                if ($(this).is(":checked")) {
                    $(this).closest('tr').addClass("highlight");

                } else {
                    $(this).closest('tr').removeClass("highlight");
                }
            });

        });

        function getFile() {
            document.getElementById("upfile").click();
        }

        function sub(obj) {
            $('body').addClass('loader');
            var file = obj.value;
            var fileName = file.split("\\");
            document.getElementById("yourBtn").innerHTML = fileName[fileName.length - 1];
            // document.myForm.submit();

            event.preventDefault();
            $('body').removeClass('loader');

        }
    </script>
@endsection
