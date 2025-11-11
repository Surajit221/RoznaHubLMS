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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>L&R Report</title>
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
                                        <a href="/student/rozna_lr" class="list-link">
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
                                        <a href="/student/lr_reports" class="list-link text-active active">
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
                            <!--top header section start-->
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
                            </div><!--top header section end-->
                            <div class="main-content">
                                <!-- Report section start -->
                                <div class="assignment-section bg-transparent">
                                    <div class="row justify-content-between align-items-center">
                                        <!--Report Search Section Start-->
                                        <div class=" col-xxl-4 col-md-8">
                                            {{-- <form action="" class="">
                                                <div class="d-flex align-items-center justify-content-around">
                                                    <label class="form-label">Start Date</label>
                                                    <label class="form-label">End Date</label>
                                                </div>
                                                <div class="range new-assignment">
                                                    <input type="date" class="form-control border-0"
                                                        placeholder="11-10-2022">
                                                    <span>OR</span>
                                                    <input type="date" class="form-control border-0"
                                                        placeholder="11-10-2022">
                                                </div>
                                            </form> --}}

                                        </div>
                                        <!--Report Search Section End-->
                                    </div>
                                    <div class="row mt-5">
                                        @foreach ($data as $item)
                                        <div class="col-lg-4 col-md-6 col-sm-6">
                                                <a href="/student/lr_report_view/{{$item->id}}">
                                                <div class="task-box">
                                                    <div class="task-box-header purple">

                                                    </div>
                                                    <div class="task-box-body">
                                                        <h4 class="task-box-title">{{ $item->name }}</h4>
                                                        <div class="row my-4">
                                                            <div class="col-6 pe-0">
                                                                <div class="task-date border-right">
                                                                    <img class="img-fluid me-2 mt-2" loading="lazy"
                                                                        src="{{ url('assets/images/icon/calendar-2.svg') }}"
                                                                        alt="calender" width="20" height="20">
                                                                    <div class="task-date-item">
                                                                        <p><small>Start Date</small></p>
                                                                        <span>{{ date('d-M-Y', strtotime($item->start)) }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-6 ps-0">
                                                                <div class="task-date justify-content-end me-3">
                                                                    <img class="img-fluid me-2 mt-2" loading="lazy"
                                                                        src="{{ url('assets/images/icon/calendar-2.svg') }}"
                                                                        alt="calender" width="20" height="20">
                                                                    <div class="task-date-item">
                                                                        <p><small>End Date</small></p>{{ date('d-M-Y', strtotime($item->end)) }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="task-box-footer border-top">
                                                            <div class="task-box-word">
                                                                <p>Target words</p>
                                                                <span class="badge-task">{{ $item->words }}</span>
                                                            </div>
                                                            <a href="#!" class="task-box-reports">
                                                                <p>Reports</p>
                                                                <img class="img-fluid" loading="lazy"
                                                                    src="{{url('assets/images/icon/reports.svg')}}"
                                                                    alt="report" width="15" height="15">
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            </div>
                                        @endforeach


                                    </div>
                                </div>
                                <!-- Report section end -->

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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @if (Session::has('success'))
        <script>
            toastr.success('{{ Session::get('success') }}');
        </script>
    @endif
    @if (Session::has('error'))
        <script>
            toastr.error('{{ Session::get('error') }}');
        </script>
    @endif
    @if (Session::has('info'))
        <script>
            toastr.info('{{ Session::get('info') }}');
        </script>
    @endif
</body>

</html>
