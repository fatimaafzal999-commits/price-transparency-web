<script src="{{ asset('html/assets/js/jquery-3.5.1.js') }}"></script>
<script src="{{ asset('html/assets/js/bootstrap-4.5.2.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js" integrity="sha384-Si3HKTyQYGU+NC4aAF3ThcOSvK+ZQiyEKlYyfjiIFKMqsnCmfHjGa1VK1kYP9UdS" crossorigin="anonymous"></script>

<!-- Icons -->
<script src="https://unpkg.com/feather-icons" integrity="sha384-uO3SXW5IuS1ZpFPKugNNWqTZRRglnUJK6UAZ/gxOX80nxEkN9NcGZTftn6RzhGWE" crossorigin="anonymous"></script>
<script src="{{ asset('html/assets/js/jquery.dataTables.min.js') }}"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js" integrity="sha384-bX64nQ/u/Jovgh0rdhdtHy2BMWv9TOOds6b4reiVcJ0KcA76JdIxmwar1pN2NsUj" crossorigin="anonymous"></script>

{!! Toastr::message() !!}
<script>

    $(document).ready(function() {
        $(".sidebar-nav li a").click(function() {
            $(this).parent().addClass('active').siblings().removeClass('active');

        });
    });

</script>
@yield('script')
@stack('script')
