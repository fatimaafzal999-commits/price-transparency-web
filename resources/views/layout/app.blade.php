<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layout.partials.head')

<body class="antialiased loader">
       <!-- Modal -->
       <div class="modal fade" style="margin-top: 100px;" id="openFileModal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Rename File</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>
                <div class="modal-body">
                    <form action="{{ URL::to('my-files/rename') }}" id="renameForm" name="renameForm" method="post">
                        @csrf
                        <input type="hidden" name="id" id="fileId">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label>File Name</label>
                                <input type="text" name="fileName" id="fileName" class="form-control">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            Rename
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    @include('layout.partials.nav')

    <div class="content">
        @yield('content')
    </div>

    @include('layout.partials.footer')



    <script src="{{ asset('html/assets/js/jquery-3.5.1.js') }}"></script>
    <script src="{{ asset('html/assets/js/bootstrap-4.5.2.js') }}"></script>
    <script src="{{ asset('html/assets/js/typehead.js') }}"></script>
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.0.0/mapbox-gl.js" integrity="sha384-okuYr7P3+FKt3KWTT8YAaqY8t+fGsoqqAqaqyWMqYAXqrJuRSJ1vxiYumqes9Qcg" crossorigin="anonymous"></script>
    <script src='https://npmcdn.com/mapbox-gl-circle/dist/mapbox-gl-circle.min.js'  integrity="sha384-u4uZlzUgpdqgM9KckBLJQxtJUtilhHeqMiVrMYkSi9pILrFqfd24a2IHU+JfgqPw" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.6.0/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js" integrity="sha384-Si3HKTyQYGU+NC4aAF3ThcOSvK+ZQiyEKlYyfjiIFKMqsnCmfHjGa1VK1kYP9UdS" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.js" integrity="sha384-Lfo1DfN9FA2hP/TuaTov9FQwEblxv+xBLtMbHYKfZJBQwy/GnBaEqs4mAICP3/ka" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" integrity="sha384-d3UHjPdzJkZuk5H3qKYMLRyWLAQBJbby2yr2Q58hXXtAGF8RSNO9jpLDlKKPv5v3" crossorigin="anonymous"></script>
    <script src="{{ asset('html/assets/js/wrunner-native.js') }}"></script>
    <script src="{{ asset('html/assets/js/wrunner-jquery.js') }}"></script>
    <script src="{{ asset('html/assets/js/jquery-input-mask-phone-number.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js" integrity="sha384-N+hjelBRegvuPAsq7MTLjYC2XIhcdnMqJtJqW2i8lSU0LYCr7SJP33GsoNGWk9Aj" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js" integrity="sha384-bX64nQ/u/Jovgh0rdhdtHy2BMWv9TOOds6b4reiVcJ0KcA76JdIxmwar1pN2NsUj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" integrity="sha384-d3UHjPdzJkZuk5H3qKYMLRyWLAQBJbby2yr2Q58hXXtAGF8RSNO9jpLDlKKPv5v3" crossorigin="anonymous"></script>
    <script>
        function openFileModal(id) {
            console.log(id);
            $.get(`{{URL::to('my-files/file')}}/${id}`, function(response) {
                console.log(response);
                $('#fileId').val(id);
                $('#fileName').val(response);
                $('#openFileModal').modal('show');

            });
        }

        function saveProcedure(procedureId, ele, status) {

            let d = {
                _token: `{{ csrf_token() }}`,
                procedureId: procedureId,
                type: 'procedure'
            };

            if (status) {
                ele.firstElementChild.classList.remove('fa-heart')
                ele.firstElementChild.classList.add('fa-heart-o');
            }
            else {
                ele.firstElementChild.classList.remove('fa-heart-o');
                ele.firstElementChild.classList.add('fa-heart');
            }

            $.post(`{{ URL::to('saved-selection/submit') }}`, d, function(res) {
                if (res.status == 201) {
                    toastr.warning(res.message);
                    ele.firstElementChild.classList.remove('fa-heart')
                    ele.firstElementChild.classList.add('fa-heart-o');
                }
                else{
                    toastr.info(res.message);
                    ele.firstElementChild.classList.remove('fa-heart-o');
                    ele.firstElementChild.classList.add('fa-heart');
                }
            }).fail(function(err) {
                console.log(err);
            });

        }


        function saveDoctor(data, ele, status) {
            let d = {
                _token: `{{ csrf_token() }}`,
                data: data,
                type: 'doctor'
            };

            if (status) {
                ele.firstElementChild.classList.remove('fa-heart')
                ele.firstElementChild.classList.add('fa-heart-o');
            }
            else {

                ele.firstElementChild.classList.remove('fa-heart-o');
                ele.firstElementChild.classList.add('fa-heart');

            }



            $.post(`{{ URL::to('saved-selection/submit') }}`, d, function(res) {
                if (res.status == 201){
                    toastr.warning(res.message);
                    $('.doc-fav .fa').removeClass('fa-heart').addClass('fa-heart-o')
                }
                else {
                    toastr.info(res.message);
                    $('.doc-fav .fa').removeClass('fa-heart-o').addClass('fa-heart')
                }
            });
        }

        function saveItem(data, ele, status, type) {
            let d = {
                _token: `{{ csrf_token() }}`,
                itemId: data,
                type: type
            };

            $.post(`{{ URL::to('saved-selection/submit') }}`, d, function(res) {
                if (res.status == 201){
                    toastr.warning(res.message);
                    let element = $(`a[data-id=${data}].item-fav`).find('.fa');
                    // console.log(element, data);
                    element.removeClass('fa-heart').addClass('fa-heart-o');
                }
                else {
                    toastr.info(res.message);
                    let element = $(`a[data-id=${data}].item-fav`).find('.fa');
                    // console.log(element);
                    element.removeClass('fa-heart-o').addClass('fa-heart');
                }
            });
        }


        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            $('body').removeClass('loader');

            if ($('nav').hasClass('sidebar-wrapper')) {
                $(".copyright-text .d-flex .navbar").removeClass("cstm-navbar").addClass("cstm-navbar-footer");
                $("footer").addClass("footer-padding");
                $("body").addClass("no-scroll");
            }



            @if(Session::has('message'))
                toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.success("{{ session('message') }}");
            @endif
                    @if(Session::has('error'))
                toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.error("{{ session('error') }}");
            @endif

                    @if(Session::has('info'))
                toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.info("{{ session('info') }}");
            @endif

                    @if(Session::has('warning'))
                toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.warning("{{ session('warning') }}");
            @endif
        });


    </script>
    @yield('script')
    @stack('script')
{!! Toastr::message() !!}



</body>

</html>
