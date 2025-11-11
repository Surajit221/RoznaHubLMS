<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('assets/images/favicon.png') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/bootstrap.min.css') }}">
    <!-- Slick css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/mycourse-slick-theme.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slick.min.css') }}" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!-- Custom css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/fonts/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slider.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/common.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/home.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/attendance.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/addcourses.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/products.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/user-profile.css') }}">
    <!-- toast -->
    <link href="
    https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.css
    " rel="stylesheet">
    <title>Rozna Hub</title>
</head>

<body>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="row">
                    <!-- Start Sidebar -->
                    @include('student.layout.sidebar')
                    <!-- End Sidebar -->

                    <!-- Start Content -->
                    <div class="col-lg-9 p-0">
                        <div class="page-right">
                            <!-- Start Topbar -->
                            @include('student.layout.topbar')
                            <!-- End Topbar -->

                            <!-- Start Main Content -->
                            @yield('main-content')
                            <!-- End Main Content -->
                        </div>
                    </div>
                    <!-- End Content -->
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/js/jquery.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/js/slick.min.js') }}"></script>
    <!-- toast -->
    <script src="
    https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.js
    "></script>
    <script src="{{ URL::asset('assets/js/main.js') }}"></script>
    <script>
        function signout(){
            window.location = "{{ url('/signout') }}";
        }
        function closeMenuBar(){
            $('.custom-scroll').removeClass('show-sidemenu2');
        }
        $(document).on('click', '.menu-btn', function(){
            $('.custom-scroll').addClass('show-sidemenu2');
        });
    </script>
    @stack('js-code')
    @yield('script')
</body>

</html>
