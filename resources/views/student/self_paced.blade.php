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
    <title>L&R Self Paced</title>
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
                                                <img src="{{ url('assets/images/home-icon.svg') }}" alt="Home"
                                                    class="active">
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
                                        <a href="/student/self_paces" class="list-link text-active active">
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
                                    <h2 class="report-title">Self-paced</h2>
                                </div>
                                <div class="row">
                                    @foreach ($data as $item)
                                        @php
                                            $score = 0;
                                            $per = 0;
                                            $per2 = -2;
                                            $tscore = 0;
                                            $wscore = 0;
                                            $ss = DB::table('answer_attempts')
                                                ->where('sid', $item->id)
                                                ->groupBy('rid')
                                                ->get();
                                            foreach ($ss as $rr) {
                                                $tscore += $rr->total;
                                                $wscore += $rr->word;
                                                $score += $rr->score;
                                            }
                                        @endphp
                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-lg-0 mb-3">
                                            <a href="/student/self_paces_view/{{ $item->id }}">
                                                <div class="award-card">
                                                    <img class="img-fluid" loading="lazy"
                                                        src="{{ url('assets/images/icon/report-trophy.svg') }}"
                                                        alt="report-trophy" width="400" height="400">
                                                    <h2 class="award-card-title">{{ $item->name }}</h2>
                                                    @if ($wscore >= $item->words)
                                                        <h4 class="award-card-message">Congratulations <img
                                                                class="img-fluid" loading="lazy"
                                                                src="{{ url('assets/images/icon/party-emoji.svg') }}"
                                                                alt="report-trophy" width="18" height="18">
                                                        </h4>
                                                    @else
                                                    <h4 class="award-card-message" style="height: 18px"></h4>
                                                    @endif

                                                    <div class="award-card-data">{{ $wscore }}</div>
                                                    <p class="award-card-text">you set {{ $item->words }} target</p>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach


                                    <div class="col-lg-3 col-md-4 col-sm-6">
                                        <div class="award-card disable" data-bs-toggle="modal"
                                            data-bs-target="#modelId">
                                            <img class="img-fluid" loading="lazy"
                                                src="{{ url('assets/images/icon/trophy.svg') }}" alt="report-trophy"
                                                width="106" height="106">
                                            <img class="img-fluid position-absolute" loading="lazy"
                                                src="{{ url('assets/images/icon/lock.svg') }}" alt="lock-trophy"
                                                width="106" height="106">
                                            <h4 class="award-card-message">Set your target</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Set your target</h5>
                </div>
                <form action="/student/lr_target_set" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Name</label>
                            <input type="text" class="form-control" name="name" aria-describedby="helpId"
                                placeholder="Enter title">
                        </div>
                        <div class="form-group">
                            <label for="">Target Words</label>
                            <input type="number" class="form-control" name="words" aria-describedby="helpId">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Set New</button>
                    </div>
                </form>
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
