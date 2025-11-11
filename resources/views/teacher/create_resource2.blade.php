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

    <!--Select2 Menu CSS-->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/select2.min.css') }}">
    <!-- Custom css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/common.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Rozna Hub</title>
    <style>
        .mcq-ans-area {
            margin: 10px 0px;
            padding: 10px 0px 3px 40px;
            color: #364E79;
            background-color: #EFF3FC;
            border-radius: 5px;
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

        .mcq_option.active {
            background-color: #364E79 !important;
            color: #fff !important;
        }

        .mcq_option {
            cursor: pointer;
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
                <div class="page-right">
                    <div class="top-header">
                        <div class="header-left">
                            <div class="header d-flex align-items-center">
                                <a href="/teacher/create_resource/step1?id={{ request()->id }}"
                                    class="icon text-center">
                                    <img clas="img-fluid me-0"
                                        src="{{ URL::asset('assets/l_r/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="main-content">
                        <!--Progress Section start-->
                        <div class="row mb-5 mt-3">
                            <div class="col-md-8 col-10 text-md-end text-center">
                                <img class="img-fluid"
                                    src="{{ URL::asset('assets/l_r/images/question-publish-progress-2.svg') }}"
                                    width="500" height="50">
                            </div>
                            <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                                <a href="/teacher/create_resource/step3?id={{ request()->id }}"
                                    class="btn btn-ternary">Next</a>
                            </div>
                        </div><!--Progress Section End-->
                        <div class="row">
                            <div class="col-lg-8">
                                <!-- Question Published Section Start -->
                                <section class="question-section-wrapper">
                                    <div class="d-flex align-items-center justify-content-end mb-5">

                                        <button class="btn btn-ternary px-3 me-3" type="button" style="background-color: red" onclick="clearAll()">
                                            <i class="fas fa-trash"></i> Clear All
                                        </button>

                                        <button class="btn btn-ternary px-3 navbar-toggler me-3" type="button"
                                        data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                                        aria-controls="offcanvasNavbar">
                                        <img src="{{ URL::asset('assets/l_r/images/icon/solar_question-square-linear.svg') }}"
                                            class="pe-2" /> Manual Question
                                    </button>

                                        <div class="btn-group" role="group"
                                            aria-label="Button group with nested dropdown">
                                            <a href="/teacher/download_question?id={{ request()->id }}&ans=1"
                                                type="button" class="btn btn-success">Download Worksheet: Teacher</a>
                                            <a href="/teacher/download_question?id={{ request()->id }}&ans=0"
                                                type="button" class="btn btn-danger"> Download Worksheet: Student </a>
                                        </div>

                                        <!-- Manual Question offcanvas Start  -->
                                        <div class="offcanvas offcanvas-end lms_offcanvas p-3 p-md-5" tabindex="-1"
                                            id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                                            <div class="offcanvas-header">
                                                <div class="">
                                                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                                        aria-label="Close">
                                                        <img src="{{ URL::asset('assets/l_r/images/icon/btn-close.svg') }}"
                                                            alt="" srcset="">
                                                    </button>
                                                    <span class="filter-text">Manual Question</span>
                                                </div>

                                                <button class="btn btn-ternary fw-bold qus_save"
                                                    id="save_btn">Save</button>
                                            </div>
                                            <div class="offcanvas-body position-relative">
                                                <div class="new-assignment mt-3">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="form-item">
                                                                <label for="exampleFormControlInput1"
                                                                    class="form-label"> Question Type</label>
                                                                <select class="form-select form-control custom-select"
                                                                    aria-label="Default select example"
                                                                    id="question_type">
                                                                    <option value="">--Select One--</option>
                                                                    <option value="mcq">MCQ</option>
                                                                    <option value="true_false">True/False</option>
                                                                    <option value="short_answer">Fill In The Blanks</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="manual_question"></div>
                                                {{-- <div class="w-100 text-center py-3 btn_wrapper mt-5">
                                                    <button class="btn_yellow "><img
                                                            src="../assets/images/icon/plus-icon-yellow.svg"
                                                            alt=""> Add More</button>
                                                </div> --}}
                                            </div>



                                        </div>

                                        <!-- Manual Question offcanvas End  -->


                                        {{-- <a class="btn btn-ternary-secondary ms-3" href="#">Bulk Question</a> --}}
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="question-ans-area"></div>
                                        </div>
                                    </div>
                                </section>

                                <!-- Question Publish Section End -->
                            </div>
                            <div class="col-lg-4 mt-4 mt-lg-0">
                                <div class="bg-white p-3 p-md-4 br-20">
                                    <a href="#!">
                                        <div class="d-inline-block image-video position-relative mb-3">
                                            <img class="img-fluid rounded" id="thumbnail"
                                                src="{{ URL::asset('assets/l_r/images/bg1.jpg') }}" width="432"
                                                height="367">
                                            <a class="play_icon" href="#!" target="_blank"
                                                style="display: none">
                                                <img class="img-fluid icon"
                                                    src="{{ URL::asset('assets/l_r/images/gridicons_play.svg') }}"
                                                    width="44" height="44">
                                            </a>
                                        </div>
                                    </a>

                                    <div class="new-assignment mt-3">
                                        <form action="">
                                            @csrf
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="form-item">
                                                        <label for="exampleFormControlInput1"
                                                            class="form-label">Difficulty</label>
                                                        <select class="form-select form-control custom-select"
                                                            aria-label="Default select example"
                                                            id="question_difficulty">
                                                            <option value="" selected>Select</option>
                                                            <option value="easy">Easy</option>
                                                            <option value="medium">Medium</option>
                                                            <option value="hard">Hard</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-item">
                                                            <label for="exampleFormControlInput1"
                                                                class="form-label">Count</label>
                                                            <select class="form-select form-control custom-select"
                                                                aria-label="Default select example"
                                                                id="question_count">
                                                                <option value="" selected>Select</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                                {{-- <option value="6">6</option>
                                                                <option value="7">7</option>
                                                                <option value="8">8</option>
                                                                <option value="9">9</option>
                                                                <option value="10">10</option> --}}
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-item">
                                                                <label for="exampleFormControlInput1"
                                                                    class="form-label">Type</label>
                                                                <select class="form-select form-control custom-select"
                                                                    aria-label="Default select example"
                                                                    id="auto_question_type">
                                                                    <option value="" selected>Select</option>
                                                                    <option value="multiple_choice">MCQ</option>
                                                                    <option value="true_false">True/False</option>
                                                                    <option value="short_answer">Fill In The Blanks</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="progress qus_prograss" style="visibility: hidden">
                                                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                            role="progressbar" aria-valuenow="75" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                        <span class="pro_text">00</span>
                                                    </div>
                                                    <button id="generate_question"
                                                        class="btn btn-ternary-secondary mt-3 mb-5"
                                                        href="#">Generate AI Questions</button>
                                        </form>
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
    <script src="{{ URL::asset('assets/l_r/js/jquery.js') }}"></script>
    <!--Select2 Menu JS-->
    <script src="{{ URL::asset('assets/l_r/js/select2.min.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/l_r/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/l_r/js/slick.min.js') }}"></script>
    <script src="{{ URL::asset('assets/l_r/js/main.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        // localStorage.removeItem("lr_question");

        var title = '';
        var category = '';
        var type = '';
        var privacy = '';
        var level = '';
        var cover_image = '';
        var videoId = '';
        var thumbnails = '';
        var subtitle = '';
        var duration = '';
        var likeCount = '';
        var path = '';
        var id = '{{ request()->id }}';
        $.ajax({
            url: '/teacher/load_resources',
            data: {
                id
            },
            dataType: 'json',
            success: function(res) {
                console.log(res);
                title = res.d.title;
                category = res.d.category;
                type = res.d.type;
                privacy = res.d.privacy;
                level = res.d.level;
                cover_image = res.d.cover_image;
                videoId = res.d.videoId;
                thumbnails = res.d.cover;
                subtitle = res.d.content;
                duration = res.d.duration;
                likeCount = res.d.likeCount;
                path = res.d.path;
                if (thumbnails == '' || thumbnails == null) {
                    $('#thumbnail').prop('src', "{{ url('assets/l_r/images/bg1.jpg') }}")
                } else {
                    $('#thumbnail').prop('src', thumbnails);
                }

                if (type == 2) {
                    $('.play_icon').css('display', 'block');
                    $('.play_icon').attr('href', 'https://www.youtube.com/watch?v=' + path);
                }
                if(res.owner==0){
                    $('#generate_question').css('display', 'none');
                    $('#save_btn').css('display', 'none');
                }

            }
        });

        function load_question_answer() {
            $.ajax({
                url: '/teacher/resource_question',
                data: {
                    id
                },
                dataType: 'text',
                success: function(res) {

                    $('.question-ans-area').html(res);
                    var div = $('.question-ans-area');
                        var scrollHeight = div[0].scrollHeight; // Total scrollable height

                        // Scroll to the bottom
                        div.animate({ scrollTop: scrollHeight }, 200);
                }
            });
        }

        function qusDel(ids){
            swal({
                title: "Are you sure?",
                text: "want to delete this question",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: '/teacher/resource_qus_del',
                        data: {
                            id : ids
                        },
                        dataType: 'text',
                        success: function(res) {
                            load_question_answer();
                        }
                    });
                }
            });

        }

        function clearAll(ids){
            swal({
                title: "Are you sure?",
                text: "want to delete all questions",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: '/teacher/resource_qus_del',
                        data: {
                            id : '{{ request()->id }}',
                            all: 'all'
                        },
                        dataType: 'text',
                        success: function(res) {
                            load_question_answer();
                        }
                    });
                }
            });

        }

        $(document).on('change', '#question_type', function() {
            // alert('ok');
            let value = $(this).val();

            if (value == 'mcq') {
                var questions = `
                <div class="manual_question_title">
                    <img src="{{ URL::asset('assets/l_r/images/icon/yellow-light.svg') }}" alt="Manual Question" >
                    <span class="ps-2">Manual Question</span>
                </div>
                <div class="d-flex mt-4 align-items-center">
                    <img src="{{ URL::asset('assets/l_r/images/icon/mdi_tooltip-question-outline.svg') }}" alt="ask-question">
                    <span class="ps-2 fw-bold">Ask Question</span>
                </div>
                <p class="mt-3">
                    <textarea style="width:100%" placeholder="Type question..." id="mcq_question"></textarea>
                </p>
                <div class="ask_question_checkbox">
                    <div class="form-check">
                        <div class="d-flex align-items-start w-100">
                            <span class="mcq_option">A</span>
                            <label class="form-check-label w-100" for="flexCheckDefaultA">
                                <textarea style="width:100%" placeholder="Type Answer..." id="mcq_a_answer"></textarea>
                            </label>
                        </div>
                    </div>
                    <div class="form-check">
                        <div class="d-flex align-items-start w-100">
                            <span class="mcq_option">B</span>
                            <label class="form-check-label w-100" for="flexCheckDefaultB">
                                <textarea style="width:100%" placeholder="Type Answer..." id="mcq_b_answer"></textarea>
                            </label>
                        </div>
                    </div>
                    <div class="form-check">
                        <div class="d-flex align-items-start w-100">
                            <span class="mcq_option">C</span>
                            <label class="form-check-label w-100" for="flexCheckDefaultC">
                                <textarea style="width:100%" placeholder="Type Answer..." id="mcq_c_answer"></textarea>
                            </label>
                        </div>
                    </div>
                    <div class="form-check">
                        <div class="d-flex align-items-start w-100">
                            <span class="mcq_option">D</span>
                            <label class="form-check-label w-100" for="flexCheckDefaultD">
                                <textarea style="width:100%" placeholder="Type Answer..." id="mcq_d_answer"></textarea>
                            </label>
                        </div>
                    </div>
                </div>
            `;
            } else if (value == 'true_false') {
                var questions = `
                <div class="manual_question_title">
                    <img src="{{ URL::asset('assets/l_r/images/icon/yellow-light.svg') }}" alt="Manual Question" >
                    <span class="ps-2">Manual Question</span>
                </div>
                <div class="d-flex mt-4 align-items-center">
                    <img src="{{ URL::asset('assets/l_r/images/icon/mdi_tooltip-question-outline.svg') }}" alt="ask-question">
                    <span class="ps-2 fw-bold">Ask Question</span>
                </div>
                <p class="mt-3">
                    <textarea style="width:100%" placeholder="Type question..." id="true_false_question"></textarea>
                </p>
                <div class="col-12">
                    <div class="form-item">
                        <label for="exampleFormControlInput1" class="form-label">Option</label>
                        <select class="form-select form-control custom-select" aria-label="Default select example" id="true_false_option">
                            <option value="" selected>Select</option>
                            <option value="A">True</option>
                            <option value="B">False</option>
                        </select>
                    </div>
                </div>
            `;
            } else if (value == 'short_answer') {
                var questions = `
                <div class="manual_question_title">
                    <img src="{{ URL::asset('assets/l_r/images/icon/yellow-light.svg') }}" alt="Manual Question" >
                    <span class="ps-2">Manual Question</span>
                </div>
                <div class="d-flex mt-4 align-items-center">
                    <img src="{{ URL::asset('assets/l_r/images/icon/mdi_tooltip-question-outline.svg') }}" alt="ask-question">
                    <span class="ps-2 fw-bold">Ask Question</span>
                </div>
                <p class="mt-3">
                    <textarea style="width:100%" placeholder="Type question..." id="short_answer_question"></textarea>
                </p>
                <div class="ask_question_checkbox">
                    <div class="form-check">
                        <div class="d-flex align-items-start w-100">
                            <label class="form-check-label w-100" for="flexCheckDefaultA">
                                <textarea style="width:100%" placeholder="Type Answer..." id="short_question_answer"></textarea>
                            </label>
                        </div>
                    </div>
                </div>
            `;
            } else {
                var questions = ``;
            }

            $('.manual_question').html(questions);

        })

        var mcq_answer = '';

        $(document).on('click', '.mcq_option', function() {
            $('.mcq_option').removeClass('active');
            $(this).addClass('active');
            mcq_answer = $(this).text();
        });

        $(document).on('click', '.qus_save', function() {

            let question_type = $('#question_type').val();
            if (question_type == 'mcq') {
                var answer_text = '';
                let mcq_question = $('#mcq_question').val();

                let mcq_a_answer = $('#mcq_a_answer').val();
                let mcq_b_answer = $('#mcq_b_answer').val();
                let mcq_c_answer = $('#mcq_c_answer').val();
                let mcq_d_answer = $('#mcq_d_answer').val();
                // if(mcq_answer == 'A'){
                //     answer_text = mcq_a_answer;
                // }
                if (mcq_answer == 'B') {
                    answer_text = mcq_b_answer;
                } else if (mcq_answer == 'C') {
                    answer_text = mcq_c_answer;
                } else if (mcq_answer == 'D') {
                    answer_text = mcq_d_answer;
                } else {
                    answer_text == mcq_a_answer;
                }

                if (mcq_question.length == 0 || mcq_a_answer.length == 0 || mcq_b_answer.length == 0 || mcq_c_answer
                    .length == 0 || mcq_d_answer.length == 0) {
                    alert('MCQ fields are required.');
                } else {

                    let question_answer = {
                        question: mcq_question,
                        choices: {
                            A: mcq_a_answer,
                            B: mcq_b_answer,
                            C: mcq_c_answer,
                            D: mcq_d_answer
                        },
                        answer: mcq_answer,
                        answer_text: answer_text,
                        type: 'multiple_choice'
                    }

                    $.ajax({
                        url: '/teacher/add_question',
                        method: 'post',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id,
                            question_answer
                        },
                        success: function(d) {
                            console.log(d);
                        }
                    });

                    $('#question_type').val('').trigger('change');
                    $('#mcq_question').val('');
                    $('#mcq_a_answer').val('');
                    $('#mcq_b_answer').val('');
                    $('#mcq_c_answer').val('');
                    $('#mcq_d_answer').val('');

                    $('.manual_question').html('');

                    $('.btn-close').trigger('click');
                }

            } else if (question_type == 'true_false') {

                let true_false_question = $('#true_false_question').val();
                let answer = $('#true_false_option').val();

                if (true_false_question.length == 0 || answer == '') {
                    alert('True/False Question field is required.');
                } else {
                    var answer_text = '';
                    if (answer == 'A') {
                        answer_text = 'True';
                    } else {
                        answer_text = 'False';
                    }
                    let question_answer = {
                        question: true_false_question,
                        choices: {
                            A: 'True',
                            B: 'False'
                        },
                        answer: answer,
                        answer_text: answer_text,
                        type: 'true_false'
                    }

                    $.ajax({
                        url: '/teacher/add_question',
                        method: 'post',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id,
                            question_answer
                        },
                        success: function(d) {
                            console.log(d);
                        }
                    });

                    $('#question_type').val('').trigger('change');
                    $('#true_false_question').val('');

                    // console.log(entry_question_object);

                    $('.btn-close').trigger('click');
                }

            } else if (question_type == 'short_answer') {

                let short_answer_question = $('#short_answer_question').val();
                let short_question_answer = $('#short_question_answer').val();

                if (short_answer_question.length == 0 || short_question_answer.length == 0) {
                    alert('Fill In The Blanks fields are required.');
                } else {

                    let question_answer = {
                        question: short_answer_question,
                        choices: {
                            A: short_question_answer
                        },
                        answer: 'A',
                        answer_text: short_question_answer,
                        type: 'short_answer'
                    }

                    $.ajax({
                        url: '/teacher/add_question',
                        method: 'post',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id,
                            question_answer
                        },
                        success: function(d) {
                            console.log(d);
                        }
                    });

                    $('#question_type').val('').trigger('change');
                    $('#short_answer_question').val('');

                    // console.log(entry_question_object);

                    $('.btn-close').trigger('click');
                }
            }


            load_question_answer();

        })

        // $(document).on('change', '.mcq_answer', function(e) {
        //     let id = this.id;
        //     let part_one = id.split('_')[0];
        //     let part_two = id.split('_')[1];
        //     let one = part_one.split('-')[1];
        //     let two = part_two.split('-')[1];
        //     let answer = $('#mcq_answer-' + one + two).val();
        //     let answer_text = $('#mcq_answer_text-' + one + two).val();
        //     let index = $(this).attr('data-key');

        //     entry_question_object.manual_question.mcq[index].answer = answer;
        //     entry_question_object.manual_question.mcq[index].answer_text = answer_text;

        //     localStorage.setItem("lr_question", JSON.stringify(entry_question_object));
        //     // console.log(entry_question_object.manual_question.mcq);
        //     // alert(index);
        // })

        $(document).on('change', '.tf_answer', function(e) {
            let id = this.id;
            let part_one = id.split('_')[0];
            let part_two = id.split('_')[1];
            let one = part_one.split('-')[1];
            let two = part_two.split('-')[1];
            let answer = $('#tf_answer-' + one + two).val();
            let answer_text = $('#tf_answer_text-' + one + two).val();
            let index = $(this).attr('data-key');

            entry_question_object.manual_question.true_false[index].answer = answer;
            entry_question_object.manual_question.true_false[index].answer_text = answer_text;

            localStorage.setItem("lr_question", JSON.stringify(entry_question_object));
            // console.log(entry_question_object.manual_question.true_false);
            // alert(index);
        })

        var prograss = 0;

        function qusPrograss() {
            prograss += 1;
            $('.progress-bar').css('width', prograss + '%');
            $('.pro_text').text(prograss + '%');
        }

        $(document).on('click', '#generate_question', function(e) {
            e.preventDefault();
            let question_difficulty = $('#question_difficulty').val();
            let question_count = $('#question_count').val();
            let question_type = $('#auto_question_type').val();


            if (question_difficulty.length == 0 || question_count.length == 0 || question_type.length == 0) {
                alert('All fields are required.');
            } else {
                $('.qus_prograss').css('visibility', 'visible');
                prograss = 0;
                $('.progress-bar').css('width', prograss + '%');
                $('.pro_text').text(prograss + '%');
                var intervalId = setInterval(qusPrograss, 250);
                $('.full_page_overlay').css('display', 'block');
                $.ajax({
                    type: 'POST',
                    url: "{{ url('teacher/generate_question') }}",
                    dataType: "text",
                    data: {
                        '_token': '{{ csrf_token() }}',
                        id,
                        subtitle,
                        question_difficulty,
                        question_count,
                        question_type,
                    },
                    success: function(data) {
                        //console.log(data);
                        clearInterval(intervalId);
                        prograss = 0;
                        $('.progress-bar').css('width', prograss + '%');
                        $('.pro_text').text(prograss + '%');
                        $('.qus_prograss').css('visibility', 'hidden');
                        $('.full_page_overlay').css('display', 'none');
                        load_question_answer();

                        // if(data == 0){
                        //     swal('Only owner can this');
                        // }else{
                        //     var db = JSON.stringify(data);
                        //     let dbs = JSON.parse(db);
                        //     console.log(db);
                        //     //addQuestion(dbs);
                        //     // dbs[0].forEach(item => {
                        //     //     console.log(`Name: ${item.question}, Age: ${item.answer}`);
                        //     // });
                        // }
                        // if (question_type == 'multiple_choice') {
                        //     entry_question_object.auto_question.mcq = data.data;
                        // } else if (question_type == 'short_answer') {
                        //     entry_question_object.auto_question.short_answer = data.data;
                        // } else {
                        //     entry_question_object.auto_question.true_false = data.data;
                        // }

                        // localStorage.setItem("lr_question", JSON.stringify(entry_question_object));

                        //load_question_answer();
                    },
                    error: function(d){
                        alert("Someting wrong please try again");
                    }
                })
            }

        })

        function addQuestion(qid) {
            $('.qus_prograss').css('visibility', 'visible');
            var intervalId = setInterval(qusPrograss, 300);
            $('.full_page_overlay').css('display', 'block');
            $.ajax({
                type: 'GET',
                url: "{{ url('generate_question2') }}",
                dataType: "json",
                data: {
                    '_token': '{{ csrf_token() }}',
                    id,
                    qid
                },
                success: function(data) {
                    prograss = 100;
                    $('.progress-bar').css('width', prograss + '%');
                    $('.pro_text').text(prograss + '%');

                    clearInterval(intervalId);
                    $('.qus_prograss').css('visibility', 'hidden');
                    $('.full_page_overlay').css('display', 'none');
                    console.log(data);
                    // if (question_type == 'multiple_choice') {
                    //     entry_question_object.auto_question.mcq = data.data;
                    // } else if (question_type == 'short_answer') {
                    //     entry_question_object.auto_question.short_answer = data.data;
                    // } else {
                    //     entry_question_object.auto_question.true_false = data.data;
                    // }

                    // localStorage.setItem("lr_question", JSON.stringify(entry_question_object));

                    load_question_answer();
                }
            })
        }


        load_question_answer();

        $(document).on('click', '.tf_answer', function() {
            var id = $(this).data('id');
            var key = $(this).data('key');
            qusUpdate(id, key);
        });

        $(document).on('click', '.mcq_answer', function() {
            var id = $(this).data('id');
            var key = $(this).data('key');
            qusUpdate(id, key);
        });

        $(document).on('blur', '.fill_an', function() {
            var id = $(this).data('id');
            var key = $(this).text();
            qusUpdate3(id, key, 'A');
        });

        $(document).on('blur', '.qus_an', function() {
            var id = $(this).data('id');
            var qus = $(this).text();
            qusUpdate2(id, qus);
        });

        $(document).on('blur', '.op_edit', function() {
            var id = $(this).data('id');
            var op = $(this).data('op');
            var qus = $(this).text();
            qusUpdate3(id,qus,op);
        });

        function qusUpdate(id, key) {
            $.ajax({
                url: '/teacher/resource_qus_update',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    key
                },
                success: function(data) {
                    if (data != '') {
                        swal(data);
                    }
                }
            });
        }

        function qusUpdate2(id, qus) {
            $.ajax({
                url: '/teacher/resource_qus_update',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    qus
                },
                success: function(data) {
                    if (data != '') {
                        swal(data);
                    }
                }
            });
        }
        function qusUpdate3(id, text, op) {
            $.ajax({
                url: '/teacher/resource_qus_update',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    text,
                    op
                },
                success: function(data) {
                    if (data != '') {
                        swal(data);
                    }
                }
            });
        }
    </script>
</body>

</html>
