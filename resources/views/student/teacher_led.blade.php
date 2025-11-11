<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('assets/images/favicon.png') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/bootstrap.min.css') }}">
    <!-- Slick css -->
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/slick.min.css') }}" />
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/style.css') }}">
    <!-- Custom css -->

    <!--Select2 Menu CSS-->
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/custom.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/slider.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/common.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/home.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/rozna-l-r.css') }}">
    <title>Teacher Led</title>
    <style>
        .led-icons {
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="row">
                    <div class="col-lg-3 col-xxl-2 p-0">
                        <!-- Sidebar menu start -->
                        <div class="page-left custom-scroll">
                            <button class="btn close-btn">
                                <img src="{{ url('assets/images/close-circle-icon.svg') }}" alt="Close" />
                            </button>
                            <div>
                                <div class="logo-wrapper">
                                    <a href="/student/my_courses">
                                        <img src="{{ url('assets/images/logo-dark.svg') }}" alt="logo" />
                                    </a>
                                </div>
                            </div>
                            <div class="sidebar-menu report">
                                <ul class="sidebar-menu-list">
                                    <li class="list-item">
                                        <a href="/student/my_courses" class="list-link">
                                            <span class="icon">
                                                <img src="{{ url('assets/images/home-icon-dark.svg') }}" alt="Home"
                                                    class="non-active">
                                                <img src="{{ url('assets/images/home-icon.svg') }}" alt="Home" class="active">
                                            </span>
                                            Home
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="/student/rozna_lr" class="list-link text-active active">
                                            <span class="icon">
                                                <img src="{{ url('assets/images/book-dark.svg') }}" alt="Rozna L & R"
                                                    class="non-active">
                                                <img src="{{ url('assets/images/book.svg') }}" alt="Rozna L & R"
                                                    class="active">
                                            </span>
                                            Teacher led
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="/student/self_paces" class="list-link">
                                            <span class="icon">
                                                <img src="{{ url('assets/images/teacher-dark.svg') }}" alt="Assignment"
                                                    class="non-active">
                                                <img src="{{ url('assets/images/teacher.svg') }}" alt="Assignment"
                                                    class="active">
                                            </span>
                                            Self-paced
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="/student/lr_reports" class="list-link">
                                            <span class="icon">
                                                <img src="{{ url('assets/images/icon/medal-star.svg') }}"
                                                    alt="Assignment" class="non-active">
                                                <img src="{{ url('assets/images/medal-star.svg') }}" alt="Assignment"
                                                    class="active">
                                            </span>
                                            Reports
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- Sidebar menu end -->
                    </div>
                    <div class="col-lg-9 col-xxl-10 p-0">
                        <div class="page-right">
                            <div class="top-header">
                                <div class="header-left">
                                    <div class="logo-wrapper">
                                        <img src="{{ url('assets/images/symbols_verified.svg') }}" alt="EDUNITED">
                                        EDUNITED
                                    </div>
                                </div>
                                <div class="header-right">
                                    <button class="notifivation-btn btn menu-btn">
                                        <img src="{{ url('assets/images/menu.svg') }}" alt="notification" />
                                    </button>
                                    <button class="notifivation-btn btn">
                                        <img src="{{ url('assets/images/notification-icon.svg') }}"
                                            alt="notification" />
                                    </button>
                                    <div class="dropdown profile-dropdown">
                                        <button class="btn btn-profile dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="profile-img-wrapper">
                                                <img src="{{ \App\Helpers\MyHelper::getProfile(Auth::user()->profile, Auth::user()->gender) }}" alt="Manav Jones">
                                            </div>
                                            <div class="profile-text">
                                                <span class="msg">Welcome back,</span>
                                                <span class="name">{{ Auth::user()->name }}</span>
                                            </div>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li class="dropdown-item">
                                                <div class="dropdown-top">
                                                    <div class="profile-img">
                                                        <img src="{{ \App\Helpers\MyHelper::getProfile(Auth::user()->profile, Auth::user()->gender) }}" alt="">
                                                    </div>
                                                    <h5 class="name">{{ Auth::user()->name }}</h5>
                                                </div>
                                                <a href="{{ url('/signout') }}" class="btn btn-logout">
                                                    Logout
                                                    <img src="{{ url('assets/images/logout-icon.svg') }}"
                                                        alt="Logout" />
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="main-content">
                                <!-- Collection section start -->
                                <div class="new-assignment my-3">
                                    <h2 class="report-title">Teacher -led</h2>
                                </div>
                                <div class="mt-4">
                                    <div class="row">
                                        @foreach ($data as $item)
                                            <div class="col-lg-4 col-sm-6 mb-3">
                                                <a href="/student/rozna_lr_assignment/{{ $item['id'] }}">
                                                    <div class="resource-card">
                                                        <img class="img-fluid led-icons"
                                                            src="{{ asset($item['icon']) }}" alt="{{ $item['name'] }}" style="width: 100%;
    border-radius: 20px;
    height: 250px;
    object-fit: cover;">
                                                        <div class="resource-card-body">
                                                            <h5 class="resouce-card-title">{{ $item['name'] }}</h5>
                                                            <div class="profile_info my-2">
                                                                <p class="">
                                                                    {{ date('d-M-Y', strtotime($item['start'])) }}<img
                                                                        class="img-fluid mx-2" loading="lazy"
                                                                        src="{{ url('assets/images/icon/green-dots.svg') }}"
                                                                        alt="dots" width="6"
                                                                        height="6">{{ date('d-M-Y', strtotime($item['end'])) }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery Js -->
    <script src="{{ url('assets/std_lr/js/jquery.js') }}"></script>
    <script src="{{ url('assets/std_lr/js/select2.min.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ url('assets/std_lr/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ url('assets/std_lr/js/slick.min.js') }}"></script>
    <script src="{{ url('assets/std_lr/js/main.js') }}"></script>
</body>

</html>
