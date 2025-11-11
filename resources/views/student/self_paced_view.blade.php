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
                                <a href="/student/self_paces" class="icon text-center">
                                    <img clas="img-fluid me-0" src="{{ url('assets/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>
                            </div>


                        </div>
                    </div>
                    <div class="main-content">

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
            if(action==1){
                $('#like_'+id).text(like+1);
                $(this).attr("src", "{{url('assets/l_r/images/icon/like.png')}}");
                $(this).data('action', '0');
                $(this).data('like', like+1);
            }else{
                $('#like_'+id).text(like-1);
                $(this).attr("src", "{{url('assets/l_r/images/icon/unlike.png')}}");
                $(this).data('action', '1');
                $(this).data('like', like-1);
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
