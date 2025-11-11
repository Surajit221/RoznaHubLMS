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
    <title>L&R</title>
    <style>
        .ask_question_checkbox .form-check-input:checked[type=radio] {
            background-color: green;
            border-color: #fff;
        }

        .form-check-input:checked[type=radio] {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e")
        }
    </style>
</head>

<body>
    <div class="wrapper" style="min-height: 100vh;">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <div class="top-header">
                        <div class="header-left">
                            <div class="header d-flex align-items-center">
                                <a href="#!" onclick="history.back()" class="icon text-center">
                                    <img clas="img-fluid me-0" src="{{ url('assets/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="main-content">
                        <img src="{{ url('assets/images/icon/empty_time_line_left.svg') }}"
                            class="position-absolute left-0 d-none d-lg-block" width="34" height="100">
                        <div class="quiz-card ms-lg-5">
                            <div class="row">
                                <div class="col-md-7 position-relative">
                                    {{-- <img src="{{url('assets/images/quiz.png')}}" class="img-fluid w-100" width="690" height="100">
                  <img src="{{url('assets/images/icon/lets-icons_video-fill.svg')}}" class="img-fluid play-button" width="58"
                    height="58">
                  <div class="border-0 m-0 p-0 px-4 task-current-progress-box">
                    <div class="progress compression-progress" role="progressbar" aria-label="Basic example"
                      aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" style="    margin-top: -15px;">
                      <div class="progress-bar red compression-progress-bar" style="width: 65%">
                      </div>
                    </div>
                  </div> --}}
                                    @if ($resource->type == 1)
                                        <audio controls>
                                            <source src="{{ asset($resource->additional_file) }}" type="audio/wav">
                                            <source src="{{ asset($resource->additional_file) }}" type="audio/mpeg">
                                        </audio>
                                    @endif
                                    @if ($resource->type == 2)
                                        <iframe width="100%" height="350"
                                            src="https://www.youtube.com/embed/{{ $resource->path }}"
                                            title="Kitaben Bahut Si HD Video Song | Baazigar | Shahrukh Khan, Shilpa Shetty | 90s Hit Song |Old is Gold"
                                            frameborder="0" allowfullscreen></iframe>
                                    @endif
                                    @if ($resource->type == 3)
                                        <embed src="{{ asset($resource->additional_file) }}" type="application/pdf"
                                            width="100%" height="600px" />
                                    @endif
                                    <h4 class="quiz-title">{{ $resource->title }}</h4>
                                </div>
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h6 class="mb-0">{{ $resource->word_count }} words</h6>
                                        <img src="{{ url('assets/images/icon/eye.svg') }}" class="img-fluid"
                                            width="35" height="35">
                                    </div>

                                    {{-- <p class="mt-1 quiz-text" style="overflow-y: scroll; height: 80vh">
                                        {!! $resource->content !!}
                                    </p> --}}
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3 ms-lg-5">
                            <div class="col-lg-10 ps-lg-0">
                                <div class="question-item-count">
                                    <h4>{{ $total }} question</h4>
                                    <span><img src="../assets/images/icon/timer.svg" class="img-fluid" width="22"
                                            height="22"> <span id="timer"></span> / {{ $resource->duration }}
                                        min</span>
                                </div>
                            </div>
                            <div class="col-lg-2 mt-2 mt-lg-0">
                                <a href="#!" id="final_sub" class="btn btn-ternary-secondary d-block">Submit</a>
                            </div>
                        </div>
                        @php
                            $count = 0;
                        @endphp
                        @foreach ($qus as $item)
                            @php
                                ++$count;
                            @endphp
                            @if ($item->type == 'short_answer')
                                <div class="question-items  mt-3 ms-lg-5 mb-3 pb-5">
                                    <div class="question-amount py-2 px-4">
                                        Question {{ $count }}/{{ $total }}
                                    </div>
                                    <h3 class="question-text mt-4">{{ $count }}) {{ $item->question }}</h3>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-item">
                                                <textarea class="form-control short" rows="3" placeholder="Your answer...." style="    border-color:#AFC5EF;"
                                                    data-id="{{ $item->id }}"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="question-items  mt-3 ms-lg-5 mb-3">
                                    <div class="question-amount py-2 px-4">
                                        Question {{ $count }}/{{ $total }}
                                    </div>
                                    <h3 class="question-text mt-4">{{ $count }}) {{ $item->question }}</h3>
                                    <div class="row">
                                        @php
                                            $ops = json_decode($item->options);
                                            $oc = 0;
                                            $ol = '';
                                        @endphp
                                        @foreach ($ops as $o)
                                            @php
                                                ++$oc;
                                                if ($oc == 1) {
                                                    $ol = 'A';
                                                }
                                                if ($oc == 2) {
                                                    $ol = 'B';
                                                }
                                                if ($oc == 3) {
                                                    $ol = 'C';
                                                }
                                                if ($oc == 4) {
                                                    $ol = 'D';
                                                }
                                            @endphp
                                            <div class="col-lg-6">
                                                <div class="ask_question_checkbox">
                                                    <div
                                                        class="form-check d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span>{{ $ol }}</span>
                                                            <label class="form-check-label" for="flexCheckDefaultA">
                                                                {{ $o }}
                                                            </label>
                                                        </div>
                                                        <input class="form-check-input ops" type="radio"
                                                            data-id="{{ $item->id }}"
                                                            data-op="{{ $ol }}"
                                                            name="flexRadioDefault{{ $item->id }}"
                                                            id="flexCheckDefaultA">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                        {{-- <div class="col-lg-6">
                                            <div class="ask_question_checkbox">
                                                <div
                                                    class="form-check d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span>B</span>
                                                        <label class="form-check-label" for="flexCheckDefaultB">
                                                            True
                                                        </label>
                                                    </div>
                                                    <input class="form-check-input" type="radio"
                                                        name="flexRadioDefault" id="flexCheckDefaultB">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="ask_question_checkbox">
                                                <div
                                                    class="form-check d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span>C</span>
                                                        <label class="form-check-label" for="flexCheckDefaultA">
                                                            True
                                                        </label>
                                                    </div>
                                                    <input class="form-check-input" type="radio"
                                                        name="flexRadioDefault" id="flexCheckDefaultA">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="ask_question_checkbox">
                                                <div
                                                    class="form-check d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span>D</span>
                                                        <label class="form-check-label" for="flexCheckDefaultB">
                                                            True
                                                        </label>
                                                    </div>
                                                    <input class="form-check-input" type="radio"
                                                        name="flexRadioDefault" id="flexCheckDefaultB">
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            @endif
                        @endforeach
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
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        var unique = '{{ $unique }}';
        var att = '{{ $att }}';
        $(document).on('click', '.ops', function() {
            var id = $(this).data('id');
            var ans = $(this).data('op');
            ansSubmit(id, ans);
        });
        $(document).on('blur', '.short', function() {
            var id = $(this).data('id');
            var ans = $(this).val();
            ansSubmit(id, ans);
        });
        $(document).on('click', '#final_sub', function() {
            swal({
                    title: "Are you sure?",
                    text: "",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        quizSub();
                    }
                });
        });

        function quizSub() {
            //alert(12);
            swal({
                title: "Processing",
                text: "Please Wait",
                icon: "warning",
                buttons: false,
                dangerMode: false,
            });
            window.location = '/student/quiz_submit/{{ $unique }}/{{ $total }}';
        }

        function ansSubmit(qid, ans) {
            var rid = {{ $resource->id }};
            $.ajax({
                url: '/student/quiz_ans_submit',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    qid: qid,
                    rid: rid,
                    ans: ans,
                    unique: unique,
                    att: att,
                },
                success: function(data) {
                    //console.log(data);
                }
            });
        }

        function startTimer(duration, display) {
            var timer = duration,
                minutes, seconds;
            var interval = setInterval(function() {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = minutes + ":" + seconds;

                if (--timer < 0) {
                    clearInterval(interval);
                    quizSub();
                }
            }, 1000);
        }

        window.onload = function() {
            var fiveMinutes = {{$resource->duration}} * 60,
                display = document.querySelector('#timer');
            startTimer(fiveMinutes, display);
        };
    </script>
</body>

</html>
