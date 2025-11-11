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
</head>

<body>
    <div class="wrapper" style="min-height: 100vh;">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <div class="top-header">
                        <div class="header d-flex justify-content-between align-items-center">
                            <div class="d-flex">
                                <a href="/student/rozna_lr_assignment/{{ $data->cid }}" class="icon text-center">
                                    <img clas="img-fluid me-0" src="{{ url('assets/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>
                            </div>


                        </div>
                    </div>
                    <div class="main-content">
                        <div class="row mt-5">
                            <div class="col-12">
                                <div class="task-box current-box">
                                    <div class="task-box-body task-header-left orrange assignment-details">
                                        <div class="row align-items-center justify-content-between">
                                            <div class="col-md-8 ps-md-4" style="border-right: 1px solid #D7D7D7;">
                                                <div class="row align-items-end">
                                                    <div class="col-md-3">
                                                        <h4 class="task-box-title">{{ $data->name }}</h4>
                                                        <div class="task-box-word my-0 d-block">
                                                            <p class="mb-2">Target words</p>
                                                            <span class="badge-task">{{ $data->words }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="task-box-word my-0 d-block">
                                                            <p class="mb-2">Type of resource</p>
                                                            <div class="task-date-item">
                                                                @php
                                                                    if ($data->resource_type == 1) {
                                                                        $resource_type =
                                                                            '<span class="badge-orange">Audio</span>';
                                                                    } elseif ($data->resource_type == 2) {
                                                                        $resource_type =
                                                                            '<span class="badge-purple">Video</span>';
                                                                    } else {
                                                                        $resource_type =
                                                                            '<span class="badge-green">Text</span>';
                                                                    }
                                                                @endphp
                                                                {!! $resource_type !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="task-box-word my-0 d-block">
                                                            <p class="mb-2">Score preference</p>
                                                            <div class="task-date-item">
                                                                <span>
                                                                    @if ($data->score == 1)
                                                                        Take the best
                                                                        score
                                                                    @else
                                                                        Take the last
                                                                        score
                                                                    @endif
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="task-box-word my-0 d-block">
                                                            <p class="mb-2">Level</p>
                                                            <div class="task-date-item">
                                                                <span>{{ $data->level }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="row justify-content-end">
                                                    <div class="col-5 pe-0">
                                                        <div class="task-date border-right">
                                                            <img class="img-fluid me-2 mt-2" loading="lazy"
                                                                src="{{ url('assets/images/icon/calendar-2.svg') }}"
                                                                alt="calender" width="20" height="20">
                                                            <div class="task-date-item">
                                                                <p><small>Start Date</small></p>
                                                                <span>{{ date('d-m-Y', strtotime($data->start)) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-5 ps-0">
                                                        <div class="task-date justify-content-end me-3">
                                                            <img class="img-fluid me-2 mt-2" loading="lazy"
                                                                src="{{ url('assets/images/icon/calendar-2.svg') }}"
                                                                alt="calender" width="20" height="20">
                                                            <div class="task-date-item">
                                                                <p><small>End Date</small></p>
                                                                {{ date('d-m-Y', strtotime($data->end)) }}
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
                        <div class="row mt-4">
                            <div class="col-12">
                                <h3 class="report-title mb-3">Resources</h3>
                                <div class="question-ans-area">
                                    <div class="row">
                                        @foreach ($res as $item)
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
                                                    <a
                                                        href="/student/lr_view?id={{ $item->id }}&aid={{ request()->id }}">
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
                                                        <span id="like_{{$item->id}}">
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
                                                                    <span class="badge-purple">{{ $item->word_count }}
                                                                        Words</span>
                                                                    <span class="badge-purple">{{ $item->duration }}
                                                                        Min</span>
                                                                </div>
                                                                <div class="badge-group mb-2">
                                                                    <span
                                                                        class="badge-purple">{{ $item->level }}</span>
                                                                </div>
                                                                <div class="badge-group mb-2">
                                                                    {!! $type !!}
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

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
        </script>
</body>

</html>
