
<!DOCTYPE html>
<html class="h-100" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Quixlab - Bootstrap Admin Dashboard Template by Themefisher.com</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('/assets')}}/images/npi.png">
    <!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous"> -->
    <link href="{{asset('/assets')}}/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf/notyf.min.css">

</head>

<body class="h-100">

<!--*******************
    Preloader start
********************-->
<div id="preloader">
    <div class="loader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
        </svg>
    </div>
</div>
<!--*******************
    Preloader end
********************-->

<div class="login-form-bg h-100">
    <div class="container h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-6">
                <div class="form-input-content">
                    <div class="card login-form mb-0">
                        <div class="card-body pt-5">
                            <a  href="{{route('login.form')}}"> <img src="{{asset('/assets')}}/images/npi.png" alt="" width="auto" height="100px" class="image-clean image" style="margin-left:35.5% "></a>
                            <h3 class="text-center">Admin Login</h3>
                            <form class="mt-5 mb-5" action="{{route('admin.login')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="email" name="email">
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control" placeholder="Password" name="password">
                                </div>
                                <input class="btn login-form__btn submit w-100" type="submit" value="Sign in">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<!--**********************************
    Scripts
***********************************-->
<script src="{{asset('/assets')}}/plugins/common/common.min.js"></script>
<script src="{{asset('/assets')}}/js/custom.min.js"></script>
<script src="{{asset('/assets')}}/js/settings.js"></script>
<script src="{{asset('/assets')}}/js/gleek.js"></script>
<script src="{{asset('/assets')}}/js/styleSwitcher.js"></script>
<script src="https://cdn.jsdelivr.net/npm/notyf/notyf.min.js"></script>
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





