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

    <!-- font awesome css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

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

    <link href="
    https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.css
    "
        rel="stylesheet">
    <title>
        @php
            $title = explode('_', $navActive);
            $space = '';
            $title_value = '';
            foreach ($title as $value) {
                $title_value .= $space . $value;
                $space = ' ';
            }
        @endphp
        {{ ucwords($title_value) }}
    </title>
    <style>
        .profile-cir-img {
            max-width: 34px;
            max-height: 34px;
            min-width: 34px;
            min-height: 34px;
            object-fit: cover;
            object-position: center center;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
        }

        .profile-big-cir-img {
            max-width: 94px;
            max-height: 94px;
            min-width: 94px;
            min-height: 94px;
            object-fit: cover;
            object-position: center center;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
        }
    </style>
    @stack('css')
</head>

<body>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="row">
                    <!-- Start Sidebar -->
                    @include('teacher.layout.sidebar')
                    <!-- End Sidebar -->
                    <div id="fullPage" class="col-lg-9 p-0">
                        <div class="page-right">
                            <!-- Start Topbar -->
                            @include('teacher.layout.topbar')
                            <!-- End Topbar -->

                            <!-- Start Main Content -->
                            @yield('main-content')
                            <!-- End Main Content -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/js/jquery.js') }}"></script>
    <!-- font awesome js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"
        integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/main.js') }}"></script>
    <!-- toast -->
    <script src="
            https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.js
            "></script>
    @include('include.image_search')
    <script>
        function signout() {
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
