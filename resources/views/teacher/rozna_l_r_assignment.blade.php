<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('assets/l_r/images/favicon.png') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/bootstrap.min.css') }}">
    <!-- Slick css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/slick.min.css') }}" />
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/style.css') }}">
    <!-- Custom css -->

    <!--Select2 Menu CSS-->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/slider.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/common.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/home.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/rozna-l-r.css') }}">
    <title>Rozna Hub</title>

    <style>
        .sidebar-menu-list .list-item {
            margin-bottom: 12px;
        }

        .full_page_overlay {
            position: fixed;
            width: 100%;
            height: 100%;
            background: #706f6f54;
            top: 0;
            left: 0;
            z-index: 9999;
            display: none;
        }

        .full_page_overlay div {
            position: fixed;
            top: 50%;
            left: 50%;
        }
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
</head>

<body>
    <div class="full_page_overlay">
        <div class="spinner-border text-dark" style="width: 3rem; height: 3rem;" role="status"><span
                class="visually-hidden">Loading...</span></div>
    </div>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="row">
                    <div class="col-lg-3 col-xxl-2 p-0">
                        <!-- Sidebar menu start -->
                        <div class="page-left custom-scroll">
                            <button class="btn close-btn">
                                <img src="{{ URL::asset('assets/l_r/images/close-circle-icon.svg') }}"
                                    alt="Close" />
                            </button>
                            <div>
                                <div class="logo-wrapper">
                                    <a href="{{ url('teacher/dashboard') }}">
                                        <img src="{{ URL::asset('assets/l_r/images/logo-dark.svg') }}"
                                            alt="logo" />
                                    </a>
                                </div>
                            </div>
                            <div class="sidebar-menu">
                                <ul class="sidebar-menu-list">
                                    <li class="list-item">
                                        <a href="{{ url('teacher/dashboard') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/home-icon-dark.svg') }}"
                                                    alt="Home" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/home-icon.svg') }}"
                                                    alt="Home" class="active">
                                            </span>
                                            Home
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/rozna_l_r') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/reader-dark.svg') }}"
                                                    alt="Rozna L & R" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/reader.svg') }}"
                                                    alt="Rozna L & R" class="active">
                                            </span>
                                            Rozna L & R Library
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/my_l_r') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/reader-dark.svg') }}"
                                                    alt="Rozna L & R" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/reader.svg') }}"
                                                    alt="Rozna L & R" class="active">
                                            </span>
                                            My L & R
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/my_fev_l_r') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/icon/heart.png') }}"
                                                    alt="Rozna L & R" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/icon/heart_fill.png') }}"
                                                    alt="Rozna L & R" class="active">
                                            </span>
                                            Favorite
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/rozna_l_r_assignment') }}" class="list-link active">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text-dark.svg') }}"
                                                    alt="Assignment" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text.svg') }}"
                                                    alt="Assignment" class="active">
                                            </span>
                                            Assignment
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/rozna_l_r_assignment_report') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text-dark.svg') }}"
                                                    alt="Report" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text.svg') }}"
                                                    alt="Report" class="active">
                                            </span>
                                            Report
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/rozna_l_r_reader_report') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text-dark.svg') }}"
                                                    alt="Report" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text.svg') }}"
                                                    alt="Report" class="active">
                                            </span>
                                            Reader Report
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
                                        <img src="{{ URL::asset('assets/l_r/images/symbols_verified.svg') }}"
                                            alt="EDUNITED">
                                        EDUNITED
                                    </div>
                                </div>
                                <div class="header-right">
                                    <button class="notifivation-btn btn menu-btn">
                                        <img src="{{ URL::asset('assets/l_r/images/menu.svg') }}" alt="notification" />
                                    </button>
                                    <button class="notifivation-btn btn">
                                        <img src="{{ URL::asset('assets/l_r/images/notification-icon.svg') }}"
                                            alt="notification" />
                                    </button>
                                    <div class="dropdown profile-dropdown">
                                        <button class="btn btn-profile dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="profile-img-wrapper">
                                                <img class="profile-cir-img" src="{{Auth::user()->profile}}" alt="{{Auth::user()->name}}">
                                            </div>
                                            <div class="profile-text">
                                                <span class="msg"> &nbsp; &nbsp; &nbsp; Welcome back,</span>
                                                <span class="name">  &nbsp; &nbsp; {{Auth::user()->name}}</span>
                                            </div>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li class="dropdown-item">
                                                <div class="dropdown-top">
                                                    <a href="{{ url('teacher/profile') }}">
                                                        <div class="profile-img">
                                                            <img class="profile-cir-img" src="{{Auth::user()->profile}}" alt="{{Auth::user()->name}}">
                                                        </div>
                                                        <h5 class="name">{{ Auth::user()->name }}
                                                        </h5>
                                                    </a>
                                                </div>
                                                <button class="btn btn-logout" onclick="signout()">
                                                    Logout
                                                    <img src="{{ URL::asset('assets/images/logout-icon.svg') }}"
                                                        alt="Logout" />
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="main-content">
                                <!-- Assignment section start -->
                                <div class="assignment-section">
                                    <div class="row justify-content-between align-items-center">
                                        <!--Assignment Search Section Start-->
                                        <div class=" col-xxl-4 col-md-8">
                                            {{-- <form action="" class="">
                                        <div class="d-flex align-items-center justify-content-around">
                                          <label class="form-label">Start Date</label>
                                          <label class="form-label">End Date</label>
                                        </div>
                                        <div class="range new-assignment">
                                          <input type="date" class="form-control border-0" placeholder="11-10-2022">
                                          <span>OR</span>
                                          <input type="date" class="form-control border-0" placeholder="11-10-2022">
                                        </div>
                                      </form> --}}

                                        </div>
                                        <!--Assignment Search Section End-->
                                        <!--Assignment Create Button Section Start-->
                                        <div class="col-md-3 text-md-end text-center mt-3 mt-md-0">
                                            <a href="{{ url('teacher/create_assignment') }}"
                                                class="btn btn-ternary">Create Assignment</a>
                                        </div>
                                        <!--Assignment Create Button Section End-->
                                    </div>
                                    <!--Assignment Table Section Start-->
                                    <div class="assignment-assign-section p-0 mt-4">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr class="table-head mt-4 text-center">
                                                        <th scope="col" class="text-start ps-5">
                                                            ASSIGNMENT
                                                        </th>
                                                        <th scope="col" class="text-start ps-5">
                                                            COURSE
                                                        </th>
                                                        <th scope="col">
                                                            Start Date
                                                        </th>
                                                        <th scope="col">
                                                            END DATE
                                                        </th>
                                                        <th>
                                                            TARGET WORDS
                                                        </th>
                                                        <th>
                                                            ACTION
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data as $item)
                                                        <tr class="item-data text-center">
                                                            <th scope="row" class=" text-start ps-5">
                                                                {{ $item->name }}
                                                            </th>
                                                            <th scope="row" class=" text-start ps-5">
                                                                {{ $item->cname }}
                                                            </th>
                                                            <td>
                                                                {{ date('d M, Y', strtotime($item->start)) }}
                                                            </td>
                                                            <td>
                                                                {{ date('d M, Y', strtotime($item->end)) }}
                                                            </td>
                                                            <td>
                                                                {{ $item->words }}
                                                            </td>
                                                            <td class="action-btn mb-0">
                                                                <div class="edit"><a
                                                                        href="/teacher/create_assignments?id={{ $item->id }}"><img
                                                                            class="img-fluid"
                                                                            src="{{ URL::asset('assets/l_r/images/ic_baseline-edit.svg') }}"
                                                                            width="20" height="20" </a></div>
                                                                <div class="delete" data-id="{{ $item->id }}"><a
                                                                        href="#"><img class="img-fluid"
                                                                            src="{{ URL::asset('assets/l_r/images/iwwa_delete.svg') }}"
                                                                            width="20" height="20"></a></div>
                                                                <div class="doc"><a href="/teacher/rozna_l_r_assignment_report_view?id={{$item->id}}"><img class="img-fluid"
                                                        src="{{ URL::asset('assets/l_r/images/document-text-dark.svg') }}" width="20" height="20"></a></div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!--Assignment Table Section End-->
                                </div>
                                <!-- Assignment section end -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/l_r/js/jquery.js') }}"></script>
    <script src="{{ URL::asset('assets/l_r/js/select2.min.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/l_r/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/l_r/js/slick.min.js') }}"></script>
    <script src="{{ URL::asset('assets/l_r/js/main.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        $(function() {
            let id = $('.nav-link.active').attr('id');
            id = id.split('-')[1];

            $('.full_page_overlay').css('display', 'block');

            $.ajax({
                type: 'get',
                url: "{{ url('teacher/get_rozna_resourse') }}",
                data: {
                    id: id
                },
                success: function(data) {
                    $('.full_page_overlay').css('display', 'none');
                    console.log(data);

                    let resource = '';
                    if (Object.keys(data).length > 0) {

                        $.each(data, function(key, val) {
                            var viewCount = new Intl.NumberFormat('en-US', {
                                maximumFractionDigits: 1,
                                notation: "compact",
                                compactDisplay: "short"
                            }).format(val.views);
                            var likeCount = new Intl.NumberFormat('en-US', {
                                maximumFractionDigits: 1,
                                notation: "compact",
                                compactDisplay: "short"
                            }).format(val.likes);
                            var type = '';
                            if (val.type == 1) {
                                type = '<span class="badge-orange">Audio</span>';
                            } else if (val.type == 2) {
                                type = '<span class="badge-purple">Video</span>';
                            } else {
                                type = '<span class="badge-green">Text</span>'
                            }

                            var level = '';
                            if (val.level == 1) {
                                level = '<span class="badge-yellow">Level 1</span>';
                            } else if (val.level == 2) {
                                level = '<span class="badge-yellow">Level 2</span>';
                            } else if (val.level == 3) {
                                level = '<span class="badge-yellow">Level 3</span>'
                            } else if (val.level == 4) {
                                level = '<span class="badge-yellow">Level 4</span>'
                            }
                            var duration = val.duration;
                            var hours = parseInt(duration / 3600);
                            var minutes = parseInt((duration - (hours * 3600)) / 60);
                            var seconds = Math.floor((duration - ((hours * 3600) + (minutes *
                                60))));
                            var result = (hours < 10 ? "0" + hours : hours) + ":" + (minutes <
                                10 ? "0" + minutes : minutes) + ":" + (seconds < 10 ? "0" +
                                seconds : seconds);

                            resource += `
                              <div class="col-xxl-3 col-lg-4  col-sm-6 card-col">
                                <div class="card-light courses-card">
                                    <div class="card-img">
                                        <img src="${val.cover}"
                                            alt="General Knowledge" />

                                        <div class="favorite-badge">
                                            <a><img src="{{ URL::asset('assets/l_r/images/icon/red-heart.svg') }}"
                                                    width="20" srcset=""></a>
                                        </div>
                                        <div class="three-dot-badge">
                                            <a><img src="{{ URL::asset('assets/l_r/images/icon/three-dot-vertical.svg') }}"
                                                    width="20" srcset=""></a>
                                        </div>
                                        <div class="watched-badge">
                                            <span class="icon text-white"><img
                                                    src="{{ URL::asset('assets/l_r/images/icon/white-eye.svg') }}"
                                                    alt="watch">${viewCount}</span>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div
                                            class="d-flex justify-content-between mb-3">
                                            <div>
                                                <h5 class="card-title">${val.title}</h5>
                                            </div>
                                            <div>
                                                <img src="{{ URL::asset('assets/l_r/images/icon/like.svg') }}"
                                                    alt="" srcset=""> <span>
                                                    ${likeCount}</span>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex justify-content-between  flex-wrap  mb-3 course-badge">
                                            <div class="badge-group mb-2">
                                                ${type}
                                            </div>
                                            <div>
                                                ${level}
                                            </div>

                                        </div>

                                        <div class="mb-4">
                                            <span
                                                class="badge-skyblue">${val.category_name}</span>
                                        </div>
                                        <div
                                            class="d-flex justify-content-between  flex-wrap profile_info">
                                            <p>Created By: ${val.user_name}</span>
                                            </p>

                                            <div class="course_details">
                                                <span>${val.word_count} Wrods</span>
                                                <span>${result}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          `;
                        })
                    } else {
                        resource += '<h2 style="text-align:center;color:red;">Resource not found!</h2>';
                    }


                    $('.tab-pane.active .row').html(resource);
                }
            })

        })

        $(document).on('click', '.delete', function() {
            var id = $(this).data('id');
            swal({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        window.location = '/teacher/lr_assign_delete?id='+id;
                    }
                });
        });

        $(document).on('click', '.category_tab_btn', function() {
            let id = this.id;
            id = id.split('-')[1];

            $('.full_page_overlay').css('display', 'block');

            $.ajax({
                type: 'get',
                url: "{{ url('teacher/get_rozna_resourse') }}",
                data: {
                    id: id
                },
                success: function(data) {
                    $('.full_page_overlay').css('display', 'none');
                    //   console.log(data);
                    //   console.log(Object.keys(data).length);

                    let resource = '';
                    if (Object.keys(data).length > 0) {

                        $.each(data, function(key, val) {
                            var viewCount = new Intl.NumberFormat('en-US', {
                                maximumFractionDigits: 1,
                                notation: "compact",
                                compactDisplay: "short"
                            }).format(val.views);
                            var likeCount = new Intl.NumberFormat('en-US', {
                                maximumFractionDigits: 1,
                                notation: "compact",
                                compactDisplay: "short"
                            }).format(val.likes);
                            var type = '';
                            if (val.type == 1) {
                                type = '<span class="badge-orange">Audio</span>';
                            } else if (val.type == 2) {
                                type = '<span class="badge-purple">Video</span>';
                            } else {
                                type = '<span class="badge-green">Text</span>'
                            }

                            var level = '';
                            if (val.level == 1) {
                                level = '<span class="badge-yellow">Level 1</span>';
                            } else if (val.level == 2) {
                                level = '<span class="badge-yellow">Level 2</span>';
                            } else if (val.level == 3) {
                                level = '<span class="badge-yellow">Level 3</span>'
                            } else if (val.level == 4) {
                                level = '<span class="badge-yellow">Level 4</span>'
                            }
                            var duration = val.duration;
                            var hours = parseInt(duration / 3600);
                            var minutes = parseInt((duration - (hours * 3600)) / 60);
                            var seconds = Math.floor((duration - ((hours * 3600) + (minutes *
                                60))));
                            var result = (hours < 10 ? "0" + hours : hours) + ":" + (minutes <
                                10 ? "0" + minutes : minutes) + ":" + (seconds < 10 ? "0" +
                                seconds : seconds);

                            resource += `
                              <div class="col-xxl-3 col-lg-4  col-sm-6 card-col">
                                <div class="card-light courses-card">
                                    <div class="card-img">
                                        <img src="${val.cover}"
                                            alt="General Knowledge" />

                                        <div class="favorite-badge">
                                            <a><img src="{{ URL::asset('assets/l_r/images/icon/red-heart.svg') }}"
                                                    width="20" srcset=""></a>
                                        </div>
                                        <div class="three-dot-badge">
                                            <a><img src="{{ URL::asset('assets/l_r/images/icon/three-dot-vertical.svg') }}"
                                                    width="20" srcset=""></a>
                                        </div>
                                        <div class="watched-badge">
                                            <span class="icon text-white"><img
                                                    src="{{ URL::asset('assets/l_r/images/icon/white-eye.svg') }}"
                                                    alt="watch">${viewCount}</span>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div
                                            class="d-flex justify-content-between mb-3">
                                            <div>
                                                <h5 class="card-title">${val.title}</h5>
                                            </div>
                                            <div>
                                                <img src="{{ URL::asset('assets/l_r/images/icon/like.svg') }}"
                                                    alt="" srcset=""> <span>
                                                    ${likeCount}</span>
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex justify-content-between  flex-wrap  mb-3 course-badge">
                                            <div class="badge-group mb-2">
                                                ${type}
                                            </div>
                                            <div>
                                                ${level}
                                            </div>

                                        </div>

                                        <div class="mb-4">
                                            <span
                                                class="badge-skyblue">${val.category_name}</span>
                                        </div>
                                        <div
                                            class="d-flex justify-content-between  flex-wrap profile_info">
                                            <p>Created By: ${val.user_name}</span>
                                            </p>

                                            <div class="course_details">
                                                <span>${val.word_count} Wrods</span>
                                                <span>${result}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          `;
                        })
                    } else {
                        resource += '<h2 style="text-align:center;color:red;">Resource not found!</h2>';
                    }


                    $('#pills-' + id + ' .row').html(resource);
                }
            })
        })

        function signout() {
            window.location = "{{ url('/signout') }}";
        }
    </script>
</body>

</html>
