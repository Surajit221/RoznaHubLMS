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
    <title>Led Assignment</title>
    <style>
        .popupMenu {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 120px;
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
            z-index: 1;

            right: 0;
            /* Align with the right side of the parent */
        }

        .popupMenu ul {
            list-style-type: none;
            padding: 0;
        }

        .popupMenu ul li a {
            display: block;
            padding: 12px 16px;
            text-decoration: none;
            color: black;
        }

        .popupMenu ul li a:hover {
            background-color: #ddd;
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
        .r_like{
            cursor: pointer;
        }
        .r_cover,
        .r_fev {
            cursor: pointer;
        }

        .progress {
    background-color: #e5e7eb;
    border-radius: 10px;
}
.progress-bar {
    border-radius: 10px;
}
    </style>
</head>

<body>
    <div class="wrapper" style="min-height: 100vh;">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <div class="top-header">
                        <div class="header d-flex justify-content-between align-items-center" style="width: 100%;">

                            <!-- LEFT SIDE -->
                            <div class="d-flex align-items-center">
                                <a href="/student/self_paces" class="icon text-center me-2">
                                    <img class="img-fluid"
                                        src="{{ url('assets/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>

                                <h5 class="mb-0 fw-semibold">{{$data->name}}</h5>
                            </div>

                            <!-- RIGHT SIDE -->
                            <div class="text-end" style="width: 220px;">

                                <!-- Progress + % -->
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            role="progressbar"
                                            style="width: {{$progress}}%;">
                                        </div>
                                    </div>

                                    <span class="fw-semibold small">{{$progress}}%</span>
                                </div>

                                <!-- Small Text Below -->
                                <small class="text-muted">{{$current}} / {{$total}} words</small>
                            </div>

                        </div>
                    </div>
                    <div class="main-content">

                        <div class="row mt-4">

                            <div class="col-12">
                                {{-- <div class="d-flex justify-content-start ">
                                    <h3 class="report-title mb-3">Resources</h3>
                                </div> --}}
                                <div class="d-flex justify-content-end ">
                                    <button class="navbar-toggler me-3" type="button" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                                        <img src="{{ URL::asset('assets/l_r/images/icon/filter-icon.svg') }}"
                                            alt="s">
                                    </button>
                                    <div class="offcanvas offcanvas-end lms_offcanvas p-3 p-md-5" tabindex="-1"
                                        id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">

                                        <div class="offcanvas-header">
                                            <div class="">
                                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                                    id="filter_close" aria-label="Close">
                                                    <img src="{{ URL::asset('assets/l_r/images/icon/btn-close.svg') }}"
                                                        alt="" srcset="">
                                                </button>
                                                <span class="filter-text">Filter</span>
                                            </div>

                                            <button class="save_btn" id="filter_btn">Filter</button>
                                        </div>
                                        <div class="offcanvas-body">
                                            <div class="new-assignment mt-3">
                                                <div class="row ">
                                                    <div class="col-12">
                                                        <div class="form-item">
                                                            <label for="" class="form-label">Filter
                                                                By Title</label>
                                                            <input type="text" name="title" class="form-control"
                                                                id="f_title" placeholder="Look For A Resource">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-item">
                                                            <label for="exampleFormControlInput1" class="form-label">
                                                                Level</label>
                                                            <select id="f_level"
                                                                class="form-select form-control custom-select"
                                                                aria-label="Default select example" name="level">
                                                                <option value="">-</option>
                                                                <option value="Level 1">Level 1
                                                                </option>
                                                                <option value="Level 2">Level 2
                                                                </option>
                                                                <option value="Level 3">Level 3
                                                                </option>
                                                                <option value="Level 4">Level 4
                                                                </option>
                                                                <option value="Level 5">Level 5
                                                                </option>
                                                                <option value="Level 6">Level 6
                                                                </option>
                                                                <option value="university">University
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-item">
                                                            <label for="exampleFormControlInput1" class="form-label">
                                                                Type</label>
                                                            <select id="f_type"
                                                                class="form-select form-control custom-select"
                                                                aria-label="Default select example" name="type">
                                                                <option value="">-</option>
                                                                <option value="1">Audio
                                                                </option>
                                                                <option value="2">Video
                                                                </option>
                                                                <option value="3">Text
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    {{-- <div class="col-12">
                                                        <div class="form-item">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label">
                                                                Category</label>
                                                            <select id="f_cat"
                                                                class="form-select form-control custom-select"
                                                                aria-label="Default select example"
                                                                name="category">
                                                                <option value="">-</option>
                                                                @foreach ($category as $item)
                                                                    <option
                                                                        value="{{ $item->id }}}">
                                                                        {{ $item->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div> --}}

                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                            <div class="col-12">

                                <div class="question-ans-area">
                                    <div class="row" id="resourse_list">
                                        {{-- @foreach ($res as $item)
                                            @php
                                                $cover = $item->cover
                                                    ? asset($item->cover)
                                                    : url('assets/l_r/images/logo-dark.svg');
                                                if ($item->type == 1) {
                                                    $type = '<span class="badge-orange">Audio</span>';
                                                } elseif ($item->type == 2) {
                                                    $type = '<span class="badge-purple">Video</span>';
                                                } else {
                                                    $type = '<span class="badge-green">Text</span>';
                                                }
                                                $ll = DB::table('resource_likes')->where('rid', $item->id)->where('uid', Auth::user()->uid)->where('type', 1)->count();
                                            @endphp
                                            <div class="col-lg-3  col-sm-6 card-col">
                                                <div class="card-light courses-card">
                                                        <a href="/student/lr_view?id={{ $item->id }}&aid={{ request()->id }}&sid={{ request()->id }}">
                                                        <div class="card-img">
                                                            <img src="{{ $cover }}" alt="General Knowledge">

                                                        </div>
                                                    </a>
                                                        <div class="card-content">
                                                            <h5 class="card-title">{{ $item->title }}
                                                            </h5>
                                                            @if ($ll > 0)

                                                            <img data-id="{{ $item->id }}" src="{{ url('assets/l_r/images/icon/like.png') }}" data-like="{{ $item->total_like }}" data-action="0" alt="" srcset="" class="r_like">
                                                            @else
                                                            <img data-id="{{ $item->id }}" src="{{ url('assets/l_r/images/icon/unlike.png') }}" data-like="{{ $item->total_like }}" data-action="1" alt="" srcset="" class="r_like">

                                                            @endif

                                                                <span>
                                                                {{ $item->total_like }}</span>
                                                            <div class="profile_info my-2">
                                                                <p class="">Created By:
                                                                    <span>{{ $item->user }}</span>
                                                                </p>
                                                            </div>
                                                            <div class="course-badge">
                                                                <div
                                                                    class="d-flex justify-content-between  flex-wrap profile_info">
                                                                    <div class="badge-group mb-2">
                                                                        <span
                                                                            class="badge-purple">{{ $item->word_count }}
                                                                            Words</span>
                                                                        <span
                                                                            class="badge-purple">{{ $item->duration }}
                                                                            Min</span>
                                                                    </div>
                                                                    <div class="badge-group mb-2">
                                                                        <span class="badge-purple">{{$item->level}}</span>
                                                                    </div>
                                                                    <div class="badge-group mb-2">
                                                                        {!! $type !!}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                            </div>
                                        @endforeach --}}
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
        <script>
            $(document).on('click', '.r_like', function() {
                var id = $(this).data('id');
                var like = $(this).data('like');
                var action = $(this).data('action');
                if (action == 1) {
                    $('#like_' + id).text(like + 1);
                    $(this).attr("src", "{{ url('assets/l_r/images/icon/like.png') }}");
                    $(this).data('action', '0');
                    $(this).data('like', like + 1);
                } else {
                    $('#like_' + id).text(like - 1);
                    $(this).attr("src", "{{ url('assets/l_r/images/icon/unlike.png') }}");
                    $(this).data('action', '1');
                    $(this).data('like', like - 1);
                }
                $.ajax({
                    url: '/resources_like',
                    data: {
                        id,
                        type: '1',
                        action
                    }
                });
            })

            $(document).on('click', '.r_cover', function() {
            var id = $(this).data('id');
            var uid = $(this).data('uid');
            var type = $(this).data('type');
            var path = $(this).data('path');
            window.location = `/student/lr_view?id=${id}&aid={{ request()->id }}&sid={{ request()->id }}`;

        })

            var title = '';
            var level = '';
            var type = '';
            //var cat = '';
            function loadData(cat = '') {
                $('.full_page_overlay').css('display', 'block');
                title = $('#f_title').val();
                level = $('#f_level').val();
                type = $('#f_type').val();
                //cat = $('#f_cat').val();
                $.ajax({
                    type: 'get',
                    url: "{{ url('teacher/get_rozna_resourse') }}",
                    data: {
                        title,
                        level,
                        type,
                        cat,
                        all: '1'
                    },
                    success: function(data) {
                        $('.full_page_overlay').css('display', 'none');
                        //console.log(data);
                        $('#resourse_list').html(data);
                    }
                })

            }

            loadData();

            $(document).on('click', '#filter_btn', function() {
                $('#filter_close').click();
                loadData();
            })

            $(document).on('keypress', '#f_title', function(e) {
                //   console.log(e.keyCode);
                if (e.keyCode == 13) {
                    $('#filter_close').click();
                    loadData();
                }
            })
        </script>
</body>

</html>
