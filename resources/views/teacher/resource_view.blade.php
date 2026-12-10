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
    <title>L&R View</title>
    <style>
        .mcq-ans{
            margin-left: 50px;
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
                        {{-- <img src="{{ url('assets/images/icon/empty_time_line_left.svg') }}"
                            class="position-absolute left-0 d-none d-lg-block" width="34" height="100"> --}}
                        <div class="quiz-card ms-lg-5">
                            <div class="row">
                                <div class="col-md-12 position-relative">
                                    <h6 class="mb-0">{{ $data->word_count }} words</h6>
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
                                    @if ($data->type == 1)
                                        <audio controls>
                                            <source src="{{ asset($data->additional_file) }}" type="audio/wav">
                                            <source src="{{ asset($data->additional_file) }}" type="audio/mpeg">
                                        </audio>
                                    @endif
                                    @if ($data->type == 2)
                                        <iframe width="100%" height="350"
                                            src="https://www.youtube.com/embed/{{ $data->path }}"
                                            title="Kitaben Bahut Si HD Video Song | Baazigar | Shahrukh Khan, Shilpa Shetty | 90s Hit Song |Old is Gold"
                                            frameborder="0" allowfullscreen></iframe>
                                    @endif
                                    @if ($data->type == 3)
                                    <a href="/reader/{{ $data->path }}?lid={{$data->id}}" class="btn btn-success btn-sm px-2 py-1 float-end me-3 mb-2">
                                        ⛶ Full Screen
                                    </a>

                                        {{-- <embed src="{{ asset($data->additional_file) }}" type="application/pdf"
                                            width="100%" height="600px" /> --}}
                                            <iframe width="100%" height="750"
                                            src="/reader/{{ $data->path }}?lid={{$data->id}}"
                                            frameborder="0" allowfullscreen></iframe>
                                    @endif
                                    <h4 class="quiz-title">{{ $data->title }}</h4>
                                    <p>
                                        {!! $data->description !!}
                                    </p>
                                </div>
                                {{-- <div class="col-md-5">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h6 class="mb-0">{{ $data->word_count }} words</h6>
                                        <img src="{{ url('assets/images/icon/eye.svg') }}" class="img-fluid"
                                            width="35" height="35">
                                    </div>

                                    <p class="mt-1 quiz-text" style="overflow-y: scroll; height: 80vh">
                                        {!! $data->content !!}
                                    </p>
                                </div> --}}
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-center my-5">

                            <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                                <a href="/teacher/download_question?id={{$data->id}}&amp;ans=1" type="button" class="btn btn-success">Download Worksheet: Teacher</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <a href="/teacher/download_question?id={{$data->id}}&amp;ans=0" type="button" class="btn btn-danger">Download Worksheet: Student</a>
                            </div>

                        </div>

                        <div class="ms-lg-5 mt-3">
                           <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="question-ans-area2"></div>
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

        <script>
            function load_question_answer() {
                $.ajax({
                    url: '/teacher/resource_question',
                    data: {
                        id: '{{$data->id}}'
                    },
                    dataType: 'text',
                    success: function(res) {

                        $('.question-ans-area2').html(res);

                    }
                });
            }

            load_question_answer();
        </script>
</body>

</html>
