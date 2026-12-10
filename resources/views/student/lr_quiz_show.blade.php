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

        .modal-content {
            background: #f8f9fa;
        }

        .bg-warning-subtle {
            background: #fff3cd;
        }

        .bg-danger-subtle {
            background: #fde2e1;
        }

        @keyframes sparkle {
            0% {
                transform: scale(0.5) rotate(0deg);
                opacity: 0;
            }

            50% {
                transform: scale(1.2) rotate(180deg);
                opacity: 1;
            }

            100% {
                transform: scale(0.5) rotate(360deg);
                opacity: 0;
            }
        }

        .animate-sparkle {
            animation: sparkle 1.5s infinite;
        }

        lottie-player {
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.1));
        }

        #ajaxLoader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(8px);

            display: none;
            /* IMPORTANT */
            align-items: center;
            justify-content: center;

            z-index: 9999;
        }

        .loader-box {
            width: 280px;
            padding: 20px;
            border-radius: 12px;
            background: white;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .progress {
            height: 8px;
            background: #eee;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #007bff, #00c6ff);
            transition: width 0.2s;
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
                                <div class="col-md-12 position-relative">
                                    <h6 class="mb-0">{{ $resource->word_count }} words</h6>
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
                                        {{-- <a href="/reader/{{ $data->path }}?lid={{$data->id}}" class="btn btn-success btn-sm px-2 py-1 float-end me-3 mb-2">
                                        ⛶ Full Screen
                                    </a> --}}

                                        {{-- <embed src="{{ asset($data->additional_file) }}" type="application/pdf"
                                            width="100%" height="600px" /> --}}
                                        <iframe width="100%" height="750"
                                            src="/reader/{{ $resource->path }}?lid={{ $resource->id }}"
                                            frameborder="0" allowfullscreen></iframe>
                                    @endif
                                    <h4 class="quiz-title">{{ $resource->title }}</h4>
                                </div>
                                {{-- <div class="col-md-5">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h6 class="mb-0">{{ $resource->word_count }} words</h6>
                                        <img src="{{ url('assets/images/icon/eye.svg') }}" class="img-fluid"
                                            width="35" height="35">
                                    </div>

                                    {{-- <p class="mt-1 quiz-text" style="overflow-y: scroll; height: 80vh">
                                        {!! $resource->content !!}
                                    </p>
                                </div> --}}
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


    <!-- PASS MODAL -->
    <!-- PASS MODAL -->
    <div class="modal fade" id="passModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4 border-0 shadow-lg rounded-4">

                <!-- Lottie Animation -->
                <div class="mb-3">
                    <lottie-player id="passAnimation"
                        src="https://assets2.lottiefiles.com/packages/lf20_touohxv0.json" background="transparent"
                        speed="1" style="width: 150px; height: 150px; margin:auto;" autoplay></lottie-player>
                </div>

                <!-- Title -->
                <h4 class="fw-bold text-warning">Test Passed 🎉</h4>
                <p class="text-muted mb-3">Congratulations! You nailed it.</p>

                <!-- Button -->
                <button class="btn btn-warning rounded-pill px-4" data-bs-dismiss="modal" onclick="gobackHome()">
                    Continue
                </button>

            </div>
        </div>
    </div>

    <!-- FAILED MODAL -->
    <!-- FAILED MODAL -->
    <div class="modal fade" id="failModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4 border-0 shadow-lg rounded-4">

                <!-- Lottie Animation -->
                <div class="mb-3">
                    <lottie-player id="failAnimation"
                        src="https://assets1.lottiefiles.com/packages/lf20_ydo1amjm.json" background="transparent"
                        speed="1" style="width: 150px; height: 150px; margin:auto;" autoplay></lottie-player>
                </div>

                <!-- Title -->
                <h4 class="fw-bold text-danger">Test Failed</h4>
                <p class="text-muted mb-3">Don't worry, try again and improve your score.</p>

                <!-- Buttons -->
                <div class="d-flex justify-content-center gap-2">
                    {{-- <button class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">
                        Cancel
                    </button> --}}
                    <button class="btn btn-danger rounded-pill px-4" onclick="gobackHome()">
                        Retry
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#passModal">
        Show Pass
    </button>

    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#failModal">
        Show Fail
    </button> --}}

    <!-- FULL PAGE LOADER -->
    <div id="ajaxLoader">
        <div class="loader-box text-center">
            <h5 class="mb-3">Processing...</h5>

            <div class="progress">
                <div id="ajaxProgressBar" class="progress-bar"></div>
            </div>

            <small id="ajaxProgressText">Please wait...</small>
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
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script>
        const passModal = document.getElementById('passModal');

        passModal.addEventListener('shown.bs.modal', function() {
            // Fire confetti burst
            confetti({
                particleCount: 120,
                spread: 70,
                origin: {
                    y: 0.6
                }
            });

            // Optional: multiple bursts for party effect
            setTimeout(() => {
                confetti({
                    particleCount: 80,
                    spread: 100,
                    origin: {
                        y: 0.5
                    }
                });
            }, 300);
        });

        passModal.addEventListener('shown.bs.modal', function() {
            const player = document.getElementById('passAnimation');
            player.stop();
            player.play();
        });

        const failModal = document.getElementById('failModal');

        failModal.addEventListener('shown.bs.modal', function() {
            const player = document.getElementById('failAnimation');
            player.stop();
            player.play();
        });

        let fakeProgressInterval;

        function showLoader() {
            const loader = document.getElementById("ajaxLoader");
            const bar = document.getElementById("ajaxProgressBar");

            loader.style.display = "flex";

            let progress = 0;
            bar.style.width = "0%";

            // Fake smooth progress (real progress not available in most AJAX)
            fakeProgressInterval = setInterval(() => {
                if (progress < 90) {
                    progress += Math.random() * 10;
                    bar.style.width = progress + "%";
                }
            }, 200);
        }

        function hideLoader() {
            const loader = document.getElementById("ajaxLoader");
            const bar = document.getElementById("ajaxProgressBar");

            clearInterval(fakeProgressInterval);

            // Complete bar
            bar.style.width = "100%";

            setTimeout(() => {
                loader.style.display = "none";
                bar.style.width = "0%";
            }, 400);
        }
    </script>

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

        var urls = '';

        // function quizSub() {
        //     showLoader();
        //     //alert(12);
        //     $.ajax({
        //         url: '/student/quiz_submit/{{ $unique }}/{{ $total }}',
        //         method: 'get',
        //         beforeSend: function() {
        //             showLoader();
        //         },
        //         complete: function() {
        //             hideLoader();
        //         },
        //         success: function(data) {
        //             if (data.pass == 1) {
        //                 $('#passModal').modal('toggle');
        //             } else {
        //                 $('#failModal').modal('toggle');
        //             }
        //             setTimeout(function() {
        //                 urls = data.url;
        //             }, 2000);

        //             //console.log(data);
        //         }
        //     });
        //     // swal({
        //     //     title: "Processing",
        //     //     text: "Please Wait",
        //     //     icon: "warning",
        //     //     buttons: false,
        //     //     dangerMode: false,
        //     // });
        //     // window.location = '/student/quiz_submit/{{ $unique }}/{{ $total }}';
        // }

        function quizSub() {
            showLoader();

            $.ajax({
                url: '/student/quiz_submit/{{ $unique }}/{{ $total }}',
                method: 'GET',

                success: function(data) {
                    try {
                        if (data.pass == 1) {
                            $('#passModal').modal('show');
                        } else {
                            $('#failModal').modal('show');
                        }

                        setTimeout(function() {
                            window.location.href = data.url;
                        }, 2000);

                    } catch (err) {
                        console.error("Success error:", err);
                    }
                },

                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                    alert("Something went wrong. Please try again.");
                },

                complete: function() {
                    hideLoader(); // ALWAYS runs
                }
            });
        }

        function gobackHome() {
            window.location = urls;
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
            var fiveMinutes = {{ $resource->duration }} * 60,
                display = document.querySelector('#timer');
            startTimer(fiveMinutes, display);
        };
    </script>
</body>

</html>
