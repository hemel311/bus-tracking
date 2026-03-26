<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.layout.meta')

    <title>@yield('title')</title>
    @include('admin.layout.css')

</head>

<body>

<!--*******************
    Preloader start
********************-->
@include('admin.layout.preloader')
<!--*******************
    Preloader end
********************-->


<!--**********************************
    Main wrapper start
***********************************-->
<div id="main-wrapper">


    <!--**********************************
        Nav header start
    ***********************************-->
    @include('admin.layout.navigation')
    <!--**********************************
        Nav header end
    ***********************************-->

    <!--**********************************
        Header start
    ***********************************-->
    @include('admin.layout.header')
    <!--**********************************
        Header end ti-comment-alt
    ***********************************-->

    <!--**********************************
        Sidebar start
    ***********************************-->
   @include('admin.layout.sidenav')
    <!--**********************************
        Sidebar end
    ***********************************-->

    <!--**********************************
        Content body start
    ***********************************-->
    <div class="content-body">
    @yield("body")
    <!--**********************************
        Content body end
    ***********************************-->
    </div>

    <!--**********************************
        Footer start
    ***********************************-->
    @include("admin.layout.footer")
    <!--**********************************
        Footer end
    ***********************************-->
</div>
<!--**********************************
    Main wrapper end
***********************************-->

<!--**********************************
    Scripts
***********************************-->
@include("admin.layout.js")
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var notyf = new Notyf({
            duration: 3000,
            position: {
                x: 'right',
                y: 'top',
            }
        });

        @if(\Illuminate\Support\Facades\Session::has('success'))
        notyf.success("{{ \Illuminate\Support\Facades\Session::get('success') }}");
        @endif

        @if(\Illuminate\Support\Facades\Session::has('error'))
        notyf.error("{{ \Illuminate\Support\Facades\Session::get('error') }}");
        @endif
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var notyf = new Notyf({
            duration: 3000,
            position: {
                x: 'right',
                y: 'top',
            }
        });

        @if(\Illuminate\Support\Facades\Session::has('success'))
        notyf.success("{{ \Illuminate\Support\Facades\Session::get('success') }}");
        @endif

        @if(\Illuminate\Support\Facades\Session::has('error'))
        notyf.error("{{ \Illuminate\Support\Facades\Session::get('error') }}");
        @endif
    });
</script>
</body>

</html>
