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
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <title>Rozna Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .ui-datepicker-calendar td {
            padding: 2px !important;
            margin: 0px !important;
        }

        .date-input {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .date-input1 {
            color: #364E79;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            text-transform: capitalize;
            border-radius: 10px;
            background: rgba(175, 197, 239, 0.2);
            padding: 18px;
            width: 100%;
            /*margin-top: 15px;*/
            /*margin-bottom: 20px;*/
            border: none;
        }

        .date-input button {
            position: absolute;
            top: 12px;
            right: 11px;
        }

        .date-input button img {
            width: 26px;
            height: 32px;
        }

        .display_hide {
            display: none;
        }

        .assigned_checkbox {
            display: none;
        }
        .image-video .video_del,
        .image-video .video_ck{
            position: absolute;
            top: 2%;
            left: 2%;
            cursor: pointer;
        }

        .nav-pills .nav-link.active{
            background-color: #a8a8a8;
            color: #fff !important;
        }

        .nav-pills .nav-link {
            color: #a8a8a8 !important;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <form action="/teacher/new_assignments" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{ request()->id }}">
                        <div class="top-header">
                            <div class="header-left">
                                <div class="header d-flex align-items-center">
                                    <a href="{{ url('teacher/rozna_l_r_assignment') }}" class="icon text-center">
                                        <img clas="img-fluid me-0"
                                            src="{{ URL::asset('assets/l_r/images/icon/arrow-left.svg') }}"
                                            alt="arrow-left-icon" width="24" height="24">
                                    </a>
                                    <div class="text ms-2">
                                        Assignment
                                    </div>
                                </div>
                            </div>
                            <div class="header-right">
                                <button type="submit" class="btn btn-ternary">Save</button>
                            </div>
                        </div>
                        <div class="main-content">
                            <!-- Assignment Section Start -->

                            <section class="assignment-section new-assignment">
                                <div class="row">
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">Name</label>
                                            <input type="text" class="form-control" value="{{ $as->name }}"
                                                name="name" placeholder="Enter assignment name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <!--<label for="" class="form-label">Choose Course</label>-->
                                            <!--<input type="text" class="form-control" placeholder="Enter Title (0/30)">-->
                                            <label for="exampleFormControlInput1" class="form-label">Choose
                                                Course</label>
                                            <select class="form-select form-control custom-select " id="course"
                                                aria-label="Default select example" name="cid" required>
                                                <option selected value="">Select</option>
                                                @foreach ($course as $value)
                                                    @php
                                                        $sel = $as->cid == $value->id ? 'selected' : '';
                                                    @endphp
                                                    <option value="{{ $value->id }}" {{ $sel }}>
                                                        {{ $value->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">Choose
                                                Level</label>
                                            <select class="form-select form-control custom-select " id="level"
                                                aria-label="Default select example" name="level" required>
                                                <option selected value="">Select</option>
                                                <option value="Level 1"
                                                    @if ($as->level == 'Level 1') selected @endif>Level 1</option>
                                                <option value="Level 2"
                                                    @if ($as->level == 'Level 2') selected @endif>Level 2</option>
                                                <option value="Level 3"
                                                    @if ($as->level == 'Level 3') selected @endif>Level 3</option>
                                                <option value="Level 4"
                                                    @if ($as->level == 'Level 4') selected @endif>Level 4</option>
                                                <option value="Level 5"
                                                    @if ($as->level == 'Level 5') selected @endif>Level 5</option>
                                                <option value="Level 6"
                                                    @if ($as->level == 'Level 6') selected @endif>Level 6</option>
                                                <option value="University"
                                                    @if ($as->level == 'University') selected @endif>University
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">Number of
                                                attempts</label>
                                            <select class="form-select form-control custom-select" id="attempts"
                                                aria-label="Default select example" name="attempt" required>
                                                <option selected value="">Select</option>
                                                <option value="1"
                                                    @if ($as->attempt == '1') selected @endif>1</option>
                                                <option value="2"
                                                    @if ($as->attempt == '2') selected @endif>2</option>
                                                <option value="3"
                                                    @if ($as->attempt == '3') selected @endif>3</option>
                                                <option value="4"
                                                    @if ($as->attempt == '4') selected @endif>4</option>
                                                <option value="5"
                                                    @if ($as->attempt == '5') selected @endif>5</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="" class="form-label">Target number of words</label>
                                            <input type="number" class="form-control" value="{{ $as->words }}"
                                                id="target_words" name="words" required>
                                            <!--<label for="exampleFormControlInput1" class="form-label">Target number of-->
                                            <!--    words</label>-->
                                            <!--<select class="form-select form-control custom-select"-->
                                            <!--    aria-label="Default select example">-->
                                            <!--    <option selected>Select</option>-->
                                            <!--    <option value="">10%</option>-->
                                            <!--    <option value="">20%</option>-->
                                            <!--    <option value="">30%</option>-->
                                            <!--    <option value="">40%</option>-->
                                            <!--    <option value="">50%</option>-->
                                            <!--    <option value="">60%</option>-->
                                            <!--</select>-->
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label class="form-label">Start Date</label>
                                            <!--<input type="date" class="form-control" placeholder="11-2-2023">-->
                                            <div class="date-input">
                                                <input type="text" readonly="true" id="start-date"
                                                    class="date-input1 input-element start_date_error"
                                                    placeholder="DD-MM-YYYY" value="{{ $as->start }}"
                                                    name="start" required>
                                                <span
                                                    class="invalid-message input_error start_date_error_message"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">Score
                                                preference</label>
                                            <select class="form-select form-control custom-select"
                                                id="score_preference" aria-label="Default select example"
                                                name="score" required>
                                                <option selected value="">Select</option>
                                                <option value="1"
                                                    @if ($as->score == '1') selected @endif>Take the best
                                                    score</option>
                                                <option value="2"
                                                    @if ($as->score == '2') selected @endif>Take the last
                                                    score</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">Type of
                                                resource</label>
                                            <select class="form-select form-control custom-select" id="resource_type"
                                                aria-label="Default select example" name="type" required>
                                                <option selected value="">Select</option>
                                                <option value="1"
                                                    @if ($as->resource_type == '1') selected @endif>Audio</option>
                                                <option value="2"
                                                    @if ($as->resource_type == '2') selected @endif>Video</option>
                                                <option value="3"
                                                    @if ($as->resource_type == '3') selected @endif>Text</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">End Date</label>
                                            <!--<input type="date" class="form-control" placeholder="11-2-2023">-->
                                            <div class="date-input">
                                                <input type="text" readonly="true" id="end-date"
                                                    class="date-input1 input-element end_date_error"
                                                    placeholder="DD-MM-YYYY" value="{{ $as->end }}"
                                                    name="end" required>
                                                <span
                                                    class="invalid-message input_error end_date_error_message"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">Passing
                                                From</label>
                                            <select class="form-select form-control custom-select"
                                                aria-label="Default select example" name="passing" required>
                                                <option selected value="">Select</option>
                                                <option value="10"
                                                    @if ($as->passing == '10') selected @endif>10%</option>
                                                <option value="20"
                                                    @if ($as->passing == '20') selected @endif>20%</option>
                                                <option value="30"
                                                    @if ($as->passing == '30') selected @endif>30%</option>
                                                <option value="40"
                                                    @if ($as->passing == '40') selected @endif>40%</option>
                                                <option value="50"
                                                    @if ($as->passing == '50') selected @endif>50%</option>
                                                <option value="60"
                                                    @if ($as->passing == '60') selected @endif>60%</option>
                                                <option value="70"
                                                    @if ($as->passing == '70') selected @endif>70%</option>
                                                <option value="80"
                                                    @if ($as->passing == '80') selected @endif>80%</option>
                                                <option value="90"
                                                    @if ($as->passing == '90') selected @endif>90%</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">Question
                                                type</label>
                                            <select class="form-select form-control custom-select" id="question_type"
                                                aria-label="Default select example" name="q_type" required>
                                                <option value="">Select</option>
                                                <option value="all" @if ($as->q_type == 'all') selected @endif>All Type</option>
                                                <option value="multiple_choice"
                                                    @if ($as->q_type == 'multiple_choice') selected @endif>MCQ
                                                </option>
                                                <option value="true_false"
                                                    @if ($as->q_type == 'true_false') selected @endif>True/False
                                                </option>
                                                <option value="short_answer"
                                                    @if ($as->q_type == 'short_answer') selected @endif>Fill in the blanks
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">Randomize
                                                Question</label>
                                            <select class="form-select form-control custom-select"
                                                id="randomize_question" aria-label="Default select example"
                                                name="rand" required>
                                                <option selected value="">Select</option>
                                                <option value="1"
                                                    @if ($as->randomize == '1') selected @endif>Yes</option>
                                                <option value="0"
                                                    @if ($as->randomize == '0') selected @endif>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="form-item">
                                            <label for="exampleFormControlInput1" class="form-label">How Many
                                                Question</label>

                                            <select class="form-select form-control custom-select"
                                                aria-label="Default select example" name="questions" required>
                                                <option selected value="">Select</option>
                                                <option value="10"
                                                    @if ($as->questions == '10') selected @endif>10%</option>
                                                <option value="20"
                                                    @if ($as->questions == '20') selected @endif>20%</option>
                                                <option value="30"
                                                    @if ($as->questions == '30') selected @endif>30%</option>
                                                <option value="40"
                                                    @if ($as->questions == '40') selected @endif>40%</option>
                                                <option value="50"
                                                    @if ($as->questions == '50') selected @endif>50%</option>
                                                <option value="60"
                                                    @if ($as->questions == '60') selected @endif>60%</option>
                                                <option value="70"
                                                    @if ($as->questions == '70') selected @endif>70%</option>
                                                <option value="80"
                                                    @if ($as->questions == '80') selected @endif>80%</option>
                                                <option value="90"
                                                    @if ($as->questions == '90') selected @endif>90%</option>
                                                <option value="100"
                                                    @if ($as->questions == '100') selected @endif>100%</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- Assignment Section End -->
                            <!-- Assign List Section Start -->
                            <section class="assignment-assign-section mt-4">
                                <div class="d-flex align-items-center justify-content-end">
                                    <a class="btn btn-ternary-secondary ms-3" href="#" data-bs-toggle="modal"
                                        data-bs-target="#videoModal">Choose Videos</a>
                                </div>
                                <div class="row mt-4" id="video_list">

                                </div>
                            </section>

                            <section class="assignment-assign-section mt-4">
                                <div class="d-flex align-items-center justify-content-end">
                                    <a class="btn btn-ternary" href="#" id="assign_student_modal_btn">Assign
                                        Student</a>
                                </div>
                                <div class="table-responsive mt-4">
                                    <table class="table">
                                        <thead>
                                            <tr class="table-head mt-4 text-center">
                                                <th scope="col">
                                                    <div class="text-start ps-5 d-flex align-items-center">
                                                        <span>NAME</span>
                                                    </div>
                                                </th>
                                                <th scope="col">
                                                    <div class="text-start ps-5 d-flex align-items-center">
                                                        <span>Email</span>
                                                    </div>
                                                </th>
                                                <th>
                                                    SEND INVITE
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="assign_std">

                                        </tbody>
                                    </table>
                                </div>
                            </section>
                            <!-- Assign List Section End -->
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Section Start -->

    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content custom-modal-content">
                <div class="assignment-assign-section">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="search-bar">
                            <input class="form-control form-control-sm video_search" placeholder="Search video here">
                            <button>
                                <img class="img-fluid" src="{{ URL::asset('assets/l_r/images/icon/search.svg') }}"
                                    width="18" height="18">
                            </button>
                        </div>
                        <div class="text-end">
                            <button type="button" id="vid_close" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="mt-4">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist" style="display: flex; justify-content: center">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Rozna L&R Libary</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">My Videos</button>
                            </li>
                          </ul>
                          <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                <div class="row mt-4" id="video_load"></div>
                                {{-- <nav aria-label="...">
                                    <ul class="pagination pagination-sm tpage">
                                      <li class="page-item active" aria-current="page">
                                        <span class="page-link">1</span>
                                      </li>
                                    </ul>
                                  </nav> --}}
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                <div class="row mt-4" id="video_load2"></div>
                            </div>
                          </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content custom-modal-content">
                <div class="assignment-assign-section">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="search-bar">
                            <input class="form-control form-control-sm std_search" placeholder="Search Student here">
                            <button>
                                <img class="img-fluid" src="{{ URL::asset('assets/l_r/images/icon/search.svg') }}"
                                    width="18" height="18">
                            </button>
                        </div>
                        <div class="text-end">
                            <button type="button" id="ass_close" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="table-responsive mt-3">
                        <table class="table">
                            <thead>
                                <tr class="table-head mt-4 text-center">
                                    <th scope="col">
                                        <div class="text-start ps-5 d-flex align-items-center">

                                        </div>
                                        <div class="text-start ps-5 d-flex align-items-center">
                                            <span>Name</span>
                                        </div>
                                    </th>
                                    <th scope="col">
                                        <div class="text-start ps-5 d-flex align-items-center">
                                            <span>Email</span>
                                        </div>
                                    </th>
                                    {{-- <th scope="col">
                                        Target Words
                                    </th>
                                    <th scope="col">
                                        Completed Words
                                    </th>
                                    <th scope="col">
                                        Word Left
                                    </th>
                                    <th>
                                        Target
                                    </th> --}}
                                    <th>
                                        <input class="form-check-input" id="all_ass" type="checkbox"
                                            id="flexCheckDefault"><span>All Assigend</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="student_list">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Section End -->
    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/l_r/js/jquery.js') }}"></script>
    <!--Select2 Menu JS-->
    <script src="{{ URL::asset('assets/l_r/js/select2.min.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/l_r/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/l_r/js/slick.min.js') }}"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <script src="{{ URL::asset('assets/l_r/js/main.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // $('#question_type').select2({
            //     placeholder: "Select",
            //     allowClear: false
            // });
            $('#course').select2({
                placeholder: "Select",
                allowClear: false
            });
        });
        $(function() {

            // localStorage.removeItem('assigned_students');

            var startDate;
            var endDate;

            $("#start-date").datepicker({
                numberOfMonths: 1,
                showOn: "button",
                buttonImage: "{{ URL::asset('assets/images/calendar2.png') }}",
                buttonText: "Show Calendar",
                dateFormat: "dd-mm-yy",
                changeYear: true,
                changeMonth: true,

            });
            $("#end-date").datepicker({
                numberOfMonths: 1,
                showOn: "button",
                buttonImage: "{{ URL::asset('assets/images/calendar2.png') }}",
                buttonText: "Show Calendar",
                dateFormat: "dd-mm-yy",
                changeYear: true,
                changeMonth: true,

            });

            $('#start-date').change(function() {
                startDate = $(this).datepicker('getDate');
                $('#end-date').datepicker('option', 'minDate', startDate);
            });

            $('#end-date').change(function() {
                endDate = $(this).datepicker('getDate');
                $('#start-date').datepicker('option', 'maxDate', endDate);
            });

        })

        $(document).on('keyup', '.video_search', function() {
            var d = $(this).val();
            all_video_list(d);
        });

        $(document).on('keyup', '.std_search', function() {
            var d = $(this).val();
            student_list(d);
        });

        $(document).on('click', '#all_ass', function() {
            var cid = $('#course').val();
            if ($(this).is(':checked')) {
                addStd('', 0, cid);
            }
        });

        $(document).on('click', '#vid_close', function() {
            video_list();
        });

        $(document).on('click', '.youtube_video_box', function() {
            var id = $(this).data('id');
            if($(this).is(':checked')){
                addVideo(id);
            }else{
                addVideo(id, 2);
            }
        });


        $(document).on('click', '.video_del', function() {
            var id = $(this).data('id');
            swal({
                    title: "Are you sure?",
                    text: "you want to delete this video!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        addVideo(id, 1);
                    }
                });
        });

        $(document).on('change', '#question_type', function() {
            var d = $(this).val();
            if (d == "short_answer") {
                $('#randomize_question').attr('disabled', true);
                $('#randomize_question').val(0).trigger('change');
            } else {
                $('#randomize_question').attr('disabled', false);
            }
        });

        function addVideo(id, remove = 0) {
            var aid = '{{ request()->id }}';
            $.ajax({
                url: '/teacher/assignment_video',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    aid,
                    id,
                    remove
                },
                success: function(d) {
                   // if(remove==1){
                        video_list();
                   // }
                }
            });
        }

        function student_list(q) {
            var aid = '{{ request()->id }}';
            var cid = $('#course').val();
            if (cid != '') {
                $.ajax({
                    url: '/teacher/search_student',
                    method: 'post',
                    data: {
                        _token: '{{ csrf_token() }}',
                        q,
                        cid,
                        aid
                    },
                    success: function(d) {
                        $('#student_list').html(d);
                    }
                });
            }
        }

        function all_video_list(q) {
            $.ajax({
                url: '/teacher/video_load',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    aid: '{{ request()->id }}',
                    q
                },
                success: function(d) {
                    $('#video_load').html(d.data);
                    $('#video_load2').html(d.data2);
                    // for(i=1; i < d.tpage; i++){
                    //     $('.tpage').append('<li class="page-item"><a class="page-link" href="#">'+i+'</a></li>');
                    // }
                }
            });
        }

        function video_list() {
            //$('#vid_close').click();
            var aid = '{{ request()->id }}';
            $.ajax({
                url: '/teacher/video_list_load',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    aid
                },
                success: function(d) {
                    $('#video_list').html(d);
                }
            });
        }
        video_list();
        all_video_list();

        function assign_student_list() {
            var aid = '{{ request()->id }}';
            $.ajax({
                url: '/teacher/assign_student_list',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    aid
                },
                success: function(d) {
                    $('#assign_std').html(d);
                }
            });
        }

        assign_student_list();

        $(document).on('click', '#assign_student_modal_btn', function() {
            // let target_words = $('#target_words').val();
            // $('.student_target_words').html(target_words);
            var cid = $('#course').val();
            if (cid != '') {
                $('#exampleModal').modal('toggle');
                student_list();
            } else {
                alert('Choose a course first');
            }
        })

        $(document).on('click', '.check_click', function() {

            let id = this.id;
            let student_id = id.split('-')[1];

            $('#checkbox-' + student_id).prop('checked', true);
            $('#unchecked-' + student_id + '.unchecked').css('display', 'none');
            $('#checked-' + student_id + '.checked').css('display', 'block');

            addStd(student_id, 0, 0);

        })

        $(document).on('click', '.uncheck_click', function() {

            let id = this.id;
            let student_id = id.split('-')[1];

            $('#checkbox-' + student_id).prop('checked', false);
            $('#checked-' + student_id + '.checked').css('display', 'none');
            $('#unchecked-' + student_id + '.unchecked').css('display', 'block');


            addStd(student_id, 1, 0);

        })


        function addStd(uid, remove = 0, cid = 0) {
            var aid = '{{ request()->id }}';
            $.ajax({
                url: '/teacher/lr_student_assign',
                data: {
                    _token: '{{ csrf_token() }}',
                    uid,
                    aid,
                    remove,
                    cid
                },
                success: function(d) {
                    assign_student_list();
                    //$('#student_list').html(d);
                    $('#all_ass').prop('checked', false);
                    if (cid > 0) {
                        $('#ass_close').click();
                    }
                }
            });
        }

        function show_assigned_student() {

            var load_assigned_students = JSON.parse(localStorage.getItem('assigned_students'));

            console.log(load_assigned_students);
        }
    </script>
</body>

</html>
