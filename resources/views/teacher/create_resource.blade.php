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
    <title>Rozna Hub</title>
    <style>
        .select2-results__option--disabled {
            display: none;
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
    </style>
</head>

<body>
    <div class="full_page_overlay" style="text-align:center;">
    <div>
        <div class="spinner-border text-dark" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>

        <div id="progressText" style="margin-top:10px; margin-left:10px; font-size:18px; font-weight:bold;">
            0%
        </div>
    </div>
</div>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <div class="top-header">
                        <div class="header-left">
                            <div class="header d-flex align-items-center">
                                <a href="{{ url('teacher/rozna_l_r') }}" class="icon text-center">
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
                            <div class="col-md-2 col-2">
                                <a href="{{ url('teacher/rozna_l_r') }}" class="ms-0 ms-md-5"> <img
                                        src="{{ URL::asset('assets/l_r/images/icon/circle-arrow-left.svg') }}"
                                        alt="arrow left"width="42"> </a>
                            </div>
                            <div class="col-md-6 col-10 text-md-end text-center">
                                <img class="img-fluid"
                                    src="{{ URL::asset('assets/l_r/images/question-publish-progress-1.svg') }}"
                                    width="500" height="50">
                            </div>
                            <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                                <a href="javascript:void(0)" class="btn btn-ternary" id="step2">Next</a>
                            </div>
                        </div><!--Progress Section End-->
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="resourse-section-wrapper pe-lg-5 position-relative">
                                    <img src="{{ URL::asset('assets/l_r/images/icon/empty_time_line_2.svg') }}"
                                        class="position-absolute left-0 d-none d-lg-block" width="34"
                                        height="100">
                                    <!-- Question Published Section Start -->
                                    <section class="assignment-section new-assignment p-md-5">
                                        <!-- <form action=""> -->
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-item">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">Types</label>
                                                    <select class="form-select form-control custom-select"
                                                        id="content_types" aria-label="Default select example">
                                                        <option value="">--Select Types--</option>
                                                        <option value="1">Audio</option>
                                                        <option value="2">Video</option>
                                                        <option value="3">Text</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-item">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">Category</label>
                                                    <select class="form-select form-control custom-select "
                                                        id="content_category" aria-label="Default select example">
                                                        <option value="">--Select Category--</option>
                                                        @foreach ($category as $value)
                                                            <option value="{{ $value->name }}">{{ $value->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-item">
                                                    <label for="" class="form-label">Title</label>
                                                    <input type="text" class="form-control" autocomplete="off"
                                                        id="content_title" placeholder="Enter title">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-item">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">Privacy</label>
                                                    <select class="form-select form-control custom-select"
                                                        id="content_privacy" aria-label="Default select example">
                                                        <option value="">--Select Privacy--</option>
                                                        <option value="1">Public</option>
                                                        <option value="2">Private</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-item mb-lg-0">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">Level</label>
                                                    <select class="form-select form-control custom-select"
                                                        id="content_level" aria-label="Default select example">
                                                        <option value="">--Select Level--</option>
                                                        <option value="Level 1">Level 1 (pre-A1)</option>
                                                        <option value="Level 2">Level 2 (A1)</option>
                                                        <option value="Level 3">Level 3 (A1-A2)</option>
                                                        <option value="Level 4">Level 4 (B1 low)</option>
                                                        <option value="Level 5">Level 5 (B1-B2)</option>
                                                        <option value="Level 6">Level 6 (B2)</option>
                                                        <option value="university">University (B2-C1)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-item mb-lg-0">
                                                    <label for="exampleFormControlInput1"
                                                        class="form-label">Collection</label>
                                                    <select class="form-select form-control custom-select"
                                                        id="lr_collections" aria-label="Default select example">
                                                        <option value="">--Select collection--</option>
                                                        @foreach ($collection as $item)
                                                            @php
                                                                $anme = $item->name;

                                                            @endphp
                                                            <option value="{{ $anme }}"
                                                                data-name="{{ $anme }}">{{ $anme }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-item mb-lg-0">
                                                    <label for="inputFile" class="form-label w-100">
                                                        Choose Cover Image
                                                        <div class="mt-3 choose_file">
                                                            <img src="{{ URL::asset('assets/l_r/images/icon/akar-icons_circle-plus.svg') }}"
                                                                width="24"><span class="ps-2" id="fileName">
                                                                Choose File </span>
                                                            <input id="inputFile" accept="image/*" type="file"
                                                                class="content_cover_image" />
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- </form> -->
                                    </section>

                                    <section class="mx-2">
                                        <div class="row" id="youtube_layout" style="display: none">
                                            <div class="insert_video p-3 p-lg-5  pb-lg-0 bg-white mt-4">
                                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link active" id="YouTube-tab"
                                                            data-bs-toggle="pill" data-bs-target="#YouTube"
                                                            type="button" role="tab" aria-controls="YouTube"
                                                            aria-selected="true">Search in YouTube</button>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link" id="InsertURL-tab"
                                                            data-bs-toggle="pill" data-bs-target="#InsertURL"
                                                            type="button" role="tab" aria-controls="InsertURL"
                                                            aria-selected="false">Insert URL</button>
                                                    </li>
                                                </ul>
                                                <div class="tab-content" id="pills-tabContent">
                                                    <div class="tab-pane fade  show active" id="YouTube"
                                                        role="tabpanel" aria-labelledby="YouTube-tab">
                                                        <div class="video_search_field">
                                                            <div class="input-group mb-3 mb-4">
                                                                <span class="input-group-text" id="basic-addon1"><img
                                                                        src="{{ URL::asset('assets/l_r/images/icon/iconoir_search.svg') }}"
                                                                        alt="" srcset=""></span>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Search video here" id="search_video">
                                                            </div>
                                                        </div>




                                                    </div>
                                                    <div class="tab-pane fade" id="InsertURL" role="tabpanel"
                                                        aria-labelledby="InsertURL-tab">
                                                        <div class="row">
                                                            <div class="video_search_field">
                                                                <div class="input-group mb-3 mb-4">
                                                                    <span class="input-group-text"
                                                                        id="basic-addon1"><img
                                                                            src="{{ URL::asset('assets/l_r/images/icon/iconoir_search.svg') }}"
                                                                            alt="" srcset=""></span>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Search video url here"
                                                                        id="search_video">
                                                                </div>
                                                            </div>
                                                            {{-- <div class="col-sm-6 col-lg-3">
                                                                <div class="file_upload">
                                                                    <img src="{{ URL::asset('assets/l_r/images/icon/bi_file-pdf.svg') }}"
                                                                        alt="" srcset="">
                                                                    <p>Upload PDF</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6 col-lg-3">
                                                                <div class="file_upload">
                                                                    <img src="{{ URL::asset('assets/l_r/images/icon/audio-document-outline.svg') }}"
                                                                        alt="">
                                                                    <p>Upload Audio</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 new-assignment">
                                                                <div class="form-item">
                                                                    <label for=""
                                                                        class="form-label mt-3 mb-2">Reference</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Write Here....">
                                                                </div>
                                                            </div> --}}
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mt-4" id="display_search_video">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card" id="audio_layout" style="display: none">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-sm-6 col-lg-3">
                                                        <div class="file_upload replace_audio">
                                                            <img src="{{ URL::asset('assets/l_r/images/icon/audio-document-outline.svg') }}"
                                                                alt="">
                                                            <p>Upload Audio</p>
                                                        </div>
                                                    </div>
                                                    <input type="file" accept=".mp3, .wav" id="audioInput"
                                                        style="display: none">
                                                    <div class="col-12 new-assignment">
                                                        <audio controls id="audio_controll" style="display: none">
                                                            <source src="horse.ogg" type="audio/ogg">
                                                            <source src="horse.mp3" type="audio/mpeg">
                                                            Your browser does not support the audio element.
                                                        </audio>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="display: none">
                                            <div class="col-sm-6 col-lg-3">
                                                <div class="file_upload replace_pdf">
                                                    <img src="{{ URL::asset('assets/l_r/images/icon/bi_file-pdf.svg') }}"
                                                        alt="" srcset="">
                                                    <p>Upload PDF</p>
                                                </div>
                                            </div>
                                            <input type="file" accept=".pdf" id="pdfInput"
                                                style="display: none">
                                            <div class="col-12 new-assignment">
                                                <a target="_blank" id="pdf_view" rel="noopener noreferrer"
                                                    style="display: none">View
                                                    Pdf</a>
                                            </div>
                                        </div>
                                        @if (request()->rid && request()->rid != 'undefined')
                                            <div class="card" id="pdf_views" style="display: block">
                                                <div class="card-body">
                                                    <a class="btn btn-ternary"
                                                        href="/reader/{{ request()->rid }}?lid={{ request()->id }}"
                                                        target="_blank">View Book</a>
                                                </div>
                                            </div>
                                            <div class="card" id="pdf_layout" style="display: none">
                                                <div class="card-body">

                                                    <button class="btn btn-ternary"
                                                        onclick="genarateBook()">Regenarate
                                                        Book</button>
                                                </div>
                                            </div>
                                        @else
                                            <div class="card" id="pdf_layout" style="display: none">
                                                <div class="card-body">

                                                    <button class="btn btn-ternary" onclick="genarateBook()">Genarate
                                                        Book</button>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="row mt-5 mb-5">
                                            <div class="col-12">
                                                <div class="content_area">
                                                    <p>Resource Content</p>
                                                    <textarea name="content" id="subtitle11" class="w-100" id="" cols="30" rows="10">
                                </textarea>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="content_tag d-flex mt-3">
                                                    <span>Word <span id="wordCount"></span></span>
                                                    <span>Character <span id="characterCount"></span></span>
                                                    {{-- <span>CEFR A1</span> --}}

                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                    <!-- Question Publish Section End -->
                                </div>
                            </div>
                            <div class="col-lg-4 mt-4 mt-lg-0 ps-lg-5">
                                <!--Resourse Checklist Section Start-->
                                <div class="resourse-checklist p-4 mb-4">
                                    <h3>Resourse Checklist</h3>

                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input title_checkbox" type="checkbox"
                                                value="title" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Title
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input types_checkbox" type="checkbox"
                                                value="types" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Types
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input level_checkbox" type="checkbox"
                                                value="level" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Level
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input collection_checkbox" type="checkbox"
                                                value="level" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Collection
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input category_checkbox" type="checkbox"
                                                value="category" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Category
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input privacy_checkbox" type="checkbox"
                                                value="privacy" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Privacy
                                            </label>
                                        </div>
                                    </div>
                                    {{-- <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input resource_checkbox" type="checkbox"
                                                value="resource" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Choose a resource
                                            </label>
                                        </div>
                                    </div> --}}
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input content_checkbox" type="checkbox"
                                                value="content" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Add resource content
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input description_checkbox" type="checkbox"
                                                value="description" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Add resource descritption
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input cover_image_checkbox" type="checkbox"
                                                value="cover_image" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Add a cover image
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input questions_checkbox" type="checkbox"
                                                value="questions" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Add at least 5 Questions
                                            </label>
                                        </div>
                                    </div>

                                </div>
                                <!--Resourse Checklist Section End-->
                                <!--Course item Section Start-->
                                <div class="card-light courses-card p-4">
                                    <div class="card-img">
                                        <img id="thumbnails2" src="{{ URL::asset('assets/l_r/images/bg1.jpg') }}"
                                            alt="General Knowledge">
                                        <div class="replace_image" style="cursor: pointer">
                                            <span class="text-dark bg-white">
                                                Replace Image
                                            </span>
                                        </div>
                                        <div class="replace_image2"
                                            style="position: absolute; bottom: 5px; right: 5px; background: #FFF; padding: 6px 14px; border-radius: 20px; cursor: pointer; display: none">
                                            <span class="text-dark bg-white">
                                                Play This video
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="d-flex justify-content-between mb-3">
                                            <div>
                                                <h5 class="card-title" id="card-title2"></h5>
                                            </div>
                                            <div>
                                                <img src="{{ URL::asset('assets/l_r/images/icon/like.svg') }}"
                                                    alt="" srcset=""> <span class="likeCount">0</span>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between  flex-wrap  mb-3 course-badge">
                                            <div class="badge-group mb-2" id="type2">
                                                <span class="badge-orange">Audio</span>
                                                <span class="badge-purple">Video</span>
                                                <span class="badge-green">Text</span>
                                            </div>
                                            <div>
                                                <span class="badge-yellow" id="level2">Level 1</span>
                                            </div>

                                        </div>

                                        <div class="mb-4">
                                            <span class="badge-skyblue" id="category2">Economics</span>
                                        </div>
                                        <div class="d-flex justify-content-between  flex-wrap profile_info">
                                            <p>Created By: <span id="auth_name"></span></p>

                                            <div class="course_details">
                                                <span><span id="word_count2">0</span> Wrods</span>
                                                <span class="duration_details">0 Min</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--Course item Section End-->
                                <div class="resource_description">
                                    <h6>Write a short description for this resource.</h6>
                                    <div class="resource_description_content">
                                        <p class="pe-3" id="subtitle2" contenteditable=""></p>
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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

        <script>
            // localStorage.removeItem("lr_content");

            var title = '';
            var category = '';
            var type = '';
            var privacy = '';
            var level = '';
            var collection = '';
            var cover_image = '';
            var videoId = '';
            var thumbnails = '';
            var subtitle = '';
            var duration = '';
            var likeCount = '';
            var path = '';
            var description = '';
            var additional_file = '';
            '<!DOCTYPE html><html lang="en"><head><meta http-equiv="content-type" content="text/html; charset=utf-8"><meta name="robots" content="NONE,NOARCHIVE"><title>NoTranscriptFoundat /link</title>';

            //let lr_content = JSON.parse(localStorage.getItem("lr_content"));
            //let lr_content = [];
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
                    collection = res.d.collection;
                    cover_image = res.d.cover;
                    videoId = res.d.path;
                    thumbnails = res.d.thumbnails;
                    subtitle = res.d.content;
                    duration = res.d.duration;
                    likeCount = res.d.likeCount;
                    path = res.d.path;
                    description = res.d.description;
                    additional_file = res.d.additional_file;

                    $('#content_title').val(res.d.title);
                    $('#subtitle11').val(res.d.content);
                    $('#subtitle2').html(res.d.description);
                    $('#content_category').val(res.d.category).trigger('change');
                    $('#content_types').val(res.d.type).trigger('change');
                    $('#content_privacy').val(res.d.privacy).trigger('change');
                    $('#content_level').val(res.d.level).trigger('change');
                    $('#lr_collections').val(res.d.collection).trigger('change');
                    $('#level2').html(res.d.level);
                    if (res.d.ownerName == 'Anonymous') {
                        $('#auth_name').html('{{ Auth::user()->name }}');
                    } else {
                        $('#auth_name').html(res.d.ownerName);
                    }
                    console.log(res.d.ownerName);

                    if (res.d.title != '') {
                        $('.title_checkbox').prop('checked', true);
                    } else {
                        $('.title_checkbox').prop('checked', false);
                    }

                    if (res.d.category != '') {
                        $('.category_checkbox').prop('checked', true);
                    } else {
                        $('.category_checkbox').prop('checked', false);
                    }

                    if (res.d.type != '') {
                        $('.types_checkbox').prop('checked', true);
                    } else {
                        $('.types_checkbox').prop('checked', false);
                    }

                    if (res.d.privacy != '') {
                        $('.privacy_checkbox').prop('checked', true);
                    } else {
                        $('.privacy_checkbox').prop('checked', false);
                    }

                    if (res.d.level != '') {
                        $('.level_checkbox').prop('checked', true);
                    } else {
                        $('.level_checkbox').prop('checked', false);
                    }

                    if (res.d.collection != '') {
                        $('.collection_checkbox').prop('checked', true);
                    } else {
                        $('.collection_checkbox').prop('checked', false);
                    }

                    if (res.d.content == null || res.d.content == '') {
                        $('.content_checkbox').prop('checked', false);
                    } else {
                        $('.content_checkbox').prop('checked', true);
                        var cc = res.d.content.length;
                        var ch = WordCount(res.d.content);

                        $('#subtitle11').val(res.d.content);
                    }

                    if (res.d.description == null || res.d.description == '') {
                        $('.description_checkbox').prop('checked', false);
                    } else {
                        $('.description_checkbox').prop('checked', true);
                        $('#subtitle2').html(res.d.description);
                    }

                    if (res.d.cover == null || res.d.cover == '') {
                        $('.cover_image_checkbox').prop('checked', false);
                        $('#thumbnails2').prop('src', "{{ url('assets/l_r/images/bg1.jpg') }}");
                    } else {
                        $('.cover_image_checkbox').prop('checked', true);
                        $('#thumbnails2').prop('src', res.d.cover);
                    }

                    changeCard();

                    $('.duration_details').html(duration + ' Min');

                    if (res.qus.length > 4) {
                        $('.questions_checkbox').prop('checked', true);
                    } else {
                        $('.questions_checkbox').prop('checked', false);
                    }

                    if (type == 1) {
                        $('#audio_layout').css('display', 'block');
                    } else if (type == 2) {
                        $('#youtube_layout').css('display', 'block');
                    } else if (type == 3) {
                        $('#pdf_layout').css('display', 'block');
                    }

                    if (additional_file == '' || additional_file == null) {
                        $('#audio_controll').css('display', 'none');
                        $('#pdf_view').css('display', 'none');
                    } else {
                        if (type == 1) {
                            $('#audio_controll').css('display', 'block');
                            $('#audio_controll').prop('src', additional_file);
                        }

                        if (type == 3) {
                            $('#pdf_view').css('display', 'block');
                            $('#pdf_view').prop('href', additional_file);
                        }
                    }
                }
            });


            $(document).on('click', '.replace_image2', function() {

                window.open('https://www.youtube.com/watch?v=' + videoId, '_blank');
            });

            $(document).on('blur', '#subtitle11', function() {
                var d = $(this).val();
                $('#subtitle11').val(d);
                //$('#subtitle2').html(d);
                if (d != '') {
                    $('.content_checkbox').prop('checked', true);
                    //$('.description_checkbox').prop('checked', true);
                } else {
                    $('.content_checkbox').prop('checked', false);
                    //$('.description_checkbox').prop('checked', false);
                }
                WordCount(d);
                updateResourse('content', d);

            });


            $(document).on('blur', '#subtitle2', function() {
                var d = $(this).text();
                if (d != '') {
                    $('.description_checkbox').prop('checked', true);
                } else {
                    $('.description_checkbox').prop('checked', false);
                }
                updateResourse('description', d);

            });

            var search_type = 1;
            $(document).on('click', '#YouTube-tab', function() {
                search_type = 1;
            });

            $(document).on('click', '#InsertURL-tab', function() {
                search_type = 2;
            });

            $(document).on('change', '#search_video', function() {
                let query = $(this).val();

                let video = '';

                $('.full_page_overlay').css('display', 'block');
                if (search_type == 2) {
                    var viiss = query.split('v=');
                    if (viiss[1] !== undefined && viiss[1] !== null) {
                        query = viiss[1];
                    }
                    fectSubtitle(query);
                    // var url =
                    //     "https://www.googleapis.com/youtube/v3/search?key=AIzaSyD724t0-YjNTzH2GoK5kMsZNdwpL--mba8&q=" +
                    //     query + "&type=video&part=snippet&maxResults=20";
                } else {
                    var url =
                        "https://www.googleapis.com/youtube/v3/search?key=AIzaSyD724t0-YjNTzH2GoK5kMsZNdwpL--mba8&q=" +
                        query + "&type=video&part=snippet&maxResults=20";
                }
                fetch(url)
                    .then(response => response.json())
                    .then(result => {
                        console.log(result);
                        if (result.pageInfo.totalResults == 0) {
                            alert("Video not found");
                        }
                        // console.log(result);
                        $('.full_page_overlay').css('display', 'none');

                        $('#display_search_video').html('');
                        result.items.forEach(item => {
                            // console.log(item.snippet);

                            let thumbnails = item.snippet.thumbnails.high.url;
                            $('#display_search_video:last').append(
                                `
                    <div class="col-lg-4 col-md-6">
                    <a href="javascript:void(0)" class="youtube_video_box" data-title="${item.snippet.title}" data-video_id="${item.id.videoId}" data-thumbnails="${thumbnails}" data-desc="${item.snippet.description}">
                        <div class="d-inline-block image-video position-relative mb-3">
                        <img class="img-fluid rounded" src="${thumbnails}" width="432" height="367">
                        <a href="https://www.youtube.com/watch?v=${item.id.videoId}" target="_blank">
                        <img class="img-fluid icon" src="{{ URL::asset('assets/l_r/images/gridicons_play.svg') }}" width="44" height="44">
                        </a>
                        </div>
                    </a>
                    </div>
                    `
                            );

                            // console.log(item);
                        })
                    })
                    .catch(error => console.log('error', error));
            })

            // $.get("https://surajit221.pythonanywhere.com/link?id=kqtD5dpn9C8", function(data){
            //   console.log(data);
            // })

            function WordCount(str) {
                var c = str.length;
                var w = str.split(" ").length;
                $('#wordCount').html(w);
                $('#word_count2').html(w);
                $('#characterCount').html(c);
                updateResourse('word_count', w);
                return w;
            }

            function updateResourse(col, data) {
                var id = '{{ request()->id }}';
                $.ajax({
                    type: 'post',
                    url: '/teacher/update_resource',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id,
                        col,
                        data
                    },
                    success: function(data) {
                        if (data != '') {
                            swal(data);
                        }
                    }
                });
            }


            $(document).on('click', '.youtube_video_box', function() {
                var videoId = $(this).data('video_id');
                var thumbnails = $(this).data('thumbnails');
                description = $(this).data('desc');
                title = $(this).data('title');
                updateResourse('title', title);
                $('#content_title').val(title);
                $('.title_checkbox').prop('checked', true);
                $('.full_page_overlay').css('display', 'block');

                fectSubtitle(videoId);
            })

            function fectSubtitle(videoId) {
                $.ajax({
                    type: 'get',
                    url: "{{ url('teacher/subtitle') }}",
                    data: {
                        videoId: videoId
                    },
                    dataType: 'json',
                    error: function() {
                        swal('Video not found');
                        $('.full_page_overlay').css('display', 'none');
                    },
                    success: function(data) {

                        $('.full_page_overlay').css('display', 'none');
                        console.log(data);

                        if (data.error == 1) {
                            swal(data.subtitle);
                        } else {
                            subtitle = data.subtitle;
                            if (subtitle == '##') {
                                swal('This resource already exists.');
                            } else {
                                var thumbnails = data.thum;
                                title = data.title;
                                description = data.desc;
                                duration = data.duration;
                                let likes = data.likes;
                                let characterCount = subtitle.length;
                                let countSubtitleWord = WordCount(subtitle);
                                path = "https://www.youtube.com/watch?v=" + videoId;
                                updateResourse('path', videoId);
                                const htmlRegex = /(<([^>]+)>)/ig;
                                //if (htmlRegex.test(subtitle)) {
                                if (subtitle == '') {
                                    swal('Subtitle not found on this video');
                                } else {
                                    updateResourse('description', description);
                                    $('#display_search_video').html('');
                                    $('#subtitle1').val(subtitle);
                                    $('#subtitle11').val(subtitle);
                                    $('#subtitle2').html(description);
                                    $('.content_checkbox').prop('checked', true);
                                    $('.description_checkbox').prop('checked', true);
                                    updateResourse('content', subtitle);
                                    updateResourse('title', title);
                                    $('#content_title').val(title);
                                    $('.title_checkbox').prop('checked', true);

                                }

                                $('#thumbnails2').prop('src', thumbnails);
                                $('.cover_image_checkbox').prop('checked', true);

                                // entry_content_object.cover_image = reader.result;

                                // localStorage.setItem("lr_content", JSON.stringify(entry_content_object));
                                cover_image = thumbnails;
                                updateResourse('cover', thumbnails);


                                Intl.NumberFormat('en-US', {
                                    notation: "compact",
                                    maximumFractionDigits: 1
                                }).format(2500);

                                function abbreviateNumber(value) {
                                    var newValue = value;
                                    if (value >= 1000) {
                                        var suffixes = ["", "k", "m", "b", "t"];
                                        var suffixNum = Math.floor(("" + value).length / 3);
                                        var shortValue = '';
                                        for (var precision = 2; precision >= 1; precision--) {
                                            shortValue = parseFloat((suffixNum != 0 ? (value / Math.pow(1000,
                                                suffixNum)) : value).toPrecision(precision));
                                            var dotLessShortValue = (shortValue + '').replace(/[^a-zA-Z 0-9]+/g,
                                                '');
                                            if (dotLessShortValue.length <= 2) {
                                                break;
                                            }
                                        }
                                        if (shortValue % 1 != 0) shortValue = shortValue.toFixed(1);
                                        newValue = shortValue + suffixes[suffixNum];
                                    }
                                    return newValue;
                                }

                                let likeCount = new Intl.NumberFormat('en-US', {
                                    maximumFractionDigits: 1,
                                    notation: "compact",
                                    compactDisplay: "short"
                                }).format(likes);

                                $('.likeCount').html(likeCount);

                                var hours = parseInt(duration / 3600);
                                var minutes = parseInt((duration - (hours * 3600)) / 60);
                                var seconds = Math.floor((duration - ((hours * 3600) + (minutes * 60))));
                                var result = (hours < 10 ? "0" + hours : hours) + ":" + (minutes < 10 ? "0" +
                                    minutes : minutes) + ":" + (seconds < 10 ? "0" + seconds : seconds);

                                $('.duration_details').html(result);

                                // entry_content_object.videoId = videoId;
                                // entry_content_object.thumbnails = thumbnails;
                                // entry_content_object.subtitle = subtitle;
                                // entry_content_object.duration = duration;
                                // entry_content_object.likeCount = likes;
                                // entry_content_object.path = path;
                                // duration
                                updateResourse('duration', minutes);
                                changeCard();
                            }
                        }
                    }
                })
            }

            function changeCard() {
                $('#card-title2').html(title);
                $('.replace_image2').css('display', 'none');
                $('#category2').html($('#content_category option:selected').text());

                if (type == 1) {
                    $('#type2').html('<span class="badge-orange">Audio</span>');
                } else if (type == 2) {
                    $('#type2').html('<span class="badge-purple">Video</span>');
                    $('.replace_image2').css('display', 'block');
                } else {
                    $('#type2').html('<span class="badge-green">Text</span>');
                }
                if (level == 1) {
                    $('#level2').html('Level 1');
                } else if (level == 2) {
                    $('#level2').html('Level 2');
                } else if (level == 3) {
                    $('#level2').html('Level 3');
                } else if (level == 4) {
                    $('#level2').html('Level 4');
                } else {
                    $('#level2').html(level);
                }

            }

            $(document).on('change', '#content_title', function(e) {
                // alert('ok');
                e.preventDefault();
                title = $(this).val();
                if (title.length > 0) {
                    $('.title_checkbox').prop('checked', true);
                } else {
                    $('.title_checkbox').prop('checked', false);
                }

                updateResourse('title', title);

            })

            $(document).on('change', '#content_category', function(e) {
                // alert('ok');
                e.preventDefault();
                category = $(this).val();
                console.log('cat: ' + category);
                if (category.length > 0) {
                    $('.category_checkbox').prop('checked', true);
                } else {
                    $('.category_checkbox').prop('checked', false);
                }
                $('#category2').html($('#content_category option:selected').text());
                updateResourse('category', category);

            })

            $(document).on('change', '#content_types', function(e) {
                // alert('ok');
                e.preventDefault();
                type = $(this).val();
                if (type.length > 0) {
                    // alert('ok');
                    $('.types_checkbox').prop('checked', true);
                } else {
                    $('.types_checkbox').prop('checked', false);
                }
                if (type == 1) {
                    $('#audio_layout').css('display', 'block');
                    $('#youtube_layout').css('display', 'none');
                    $('#pdf_layout').css('display', 'none');
                } else if (type == 2) {
                    $('#youtube_layout').css('display', 'block');
                    $('#audio_layout').css('display', 'none');
                    $('#pdf_layout').css('display', 'none');
                } else if (type == 3) {
                    $('#pdf_layout').css('display', 'block');
                    $('#youtube_layout').css('display', 'none');
                    $('#audio_layout').css('display', 'none');
                }
                changeCollection(type);
                updateResourse('type', type);

            })

            function changeCollection(type) {

                let options = document.querySelectorAll('#lr_collections option');
                let select = document.getElementById('lr_collections');

                options.forEach(option => {

                    if (option.value === "") {
                        option.style.display = 'block';
                        option.disabled = false;
                        return;
                    }

                    let name = option.getAttribute('data-name');

                    if (type == "3") {

                        if (name === 'Fiction' || name === 'Non-fiction') {
                            option.style.display = 'block';
                            option.disabled = false;
                        } else {
                            option.style.display = 'none';
                            option.disabled = true;
                        }

                    } else {
                        option.style.display = 'block';
                        option.disabled = false;
                    }

                });

                // reset selection
                select.value = "";
            }

            $(document).on('change', '#content_privacy', function(e) {
                // alert('ok');
                e.preventDefault();
                privacy = $(this).val();
                if (privacy != '') {
                    // alert('ok');
                    $('.privacy_checkbox').prop('checked', true);
                } else {
                    $('.privacy_checkbox').prop('checked', false);
                }


                updateResourse('privacy', privacy);

            })

            $(document).on('change', '#content_level', function(e) {
                // alert('ok');
                e.preventDefault();
                level = $(this).val();
                if (level.length != '') {

                    $('.level_checkbox').prop('checked', true);
                    $('#level2').html(level);
                } else {
                    $('.level_checkbox').prop('checked', false);
                }


                updateResourse('level', level);

            })

            $(document).on('change', '#lr_collections', function(e) {
                // alert('ok');
                e.preventDefault();
                collection = $(this).val();
                if (collection != '') {

                    $('.collection_checkbox').prop('checked', true);
                    // $('#level2').html(level);
                } else {
                    $('.collection_checkbox').prop('checked', false);
                }

                updateResourse('collection', collection);

            })

            $(document).on('click', '.replace_image', function(e) {
                // alert('ok');
                e.preventDefault();
                $('#inputFile').click();
            })

            $(document).on('click', '.replace_audio', function() {
                //alert('ok');
                $('#audioInput').click();
            })

            $(document).on('click', '.replace_pdf', function() {
                //alert('ok');
                $('#pdfInput').click();
            })


            const imageInput = document.getElementById('inputFile');

            imageInput.addEventListener('change', event => {
                // 👇️ Save the image to localStorage
                var fileInput = document.getElementById('inputFile');
                var file = fileInput.files[0];
                var formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('file', file);

                var xhr = new XMLHttpRequest();
                xhr.open('POST', '/teacher/image_replace', true);

                xhr.upload.onprogress = function(e) {
                    if (e.lengthComputable) {
                        var percentComplete = (e.loaded / e.total) * 100;
                        //document.getElementById('progress').innerHTML = percentComplete + '% uploaded';
                    }
                };

                xhr.onload = function(d) {
                    if (xhr.status === 200) {
                        //alert('File uploaded successfully');
                        var img = "{{ env('APP_URL') }}" + xhr.responseText;
                        updateResourse('cover', img);
                        $('.cover_image_checkbox').prop('checked', true);
                        $('#thumbnails2').prop('src', img);
                    } else {
                        alert('Cover change failed');
                    }
                    fileInput.value = '';
                };

                xhr.send(formData);
            });

            const audioInput = document.getElementById('audioInput');
            audioInput.addEventListener('change', event => {
                // 👇️ Save the image to localStorage
                var fileInput = document.getElementById('audioInput');
                var file = fileInput.files[0];
                var formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('file', file);

                var xhr = new XMLHttpRequest();
                xhr.open('POST', '/teacher/image_replace', true);

                xhr.upload.onprogress = function(e) {
                    if (e.lengthComputable) {
                        var percentComplete = (e.loaded / e.total) * 100;
                        //document.getElementById('progress').innerHTML = percentComplete + '% uploaded';
                    }
                };

                xhr.onload = function(d) {
                    if (xhr.status === 200) {
                        //alert('File uploaded successfully');
                        var img = "{{ env('APP_URL') }}" + xhr.responseText;
                        updateResourse('additional_file', img);
                        //$('.cover_image_checkbox').prop('checked', true);
                        $('#audio_controll').css('display', 'block');
                        $('#audio_controll').prop('src', img);
                    } else {
                        alert('Audio upload failed');
                    }
                    fileInput.value = '';
                };

                xhr.send(formData);
            });

            const pdfInput = document.getElementById('pdfInput');
            pdfInput.addEventListener('change', event => {
                // 👇️ Save the image to localStorage
                var fileInput = document.getElementById('pdfInput');
                var file = fileInput.files[0];
                var formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('file', file);

                var xhr = new XMLHttpRequest();
                xhr.open('POST', '/teacher/image_replace', true);

                xhr.upload.onprogress = function(e) {
                    if (e.lengthComputable) {
                        var percentComplete = (e.loaded / e.total) * 100;
                        //document.getElementById('progress').innerHTML = percentComplete + '% uploaded';
                    }
                };

                xhr.onload = function(d) {
                    if (xhr.status === 200) {
                        //alert('File uploaded successfully');
                        var img = "{{ env('APP_URL') }}" + xhr.responseText;
                        updateResourse('additional_file', img);
                        //$('.cover_image_checkbox').prop('checked', true);
                        $('#pdf_view').css('display', 'block');
                        $('#pdf_view').prop('href', img);
                    } else {
                        alert('Audio upload failed');
                    }
                    fileInput.value = '';
                };

                xhr.send(formData);
            });


            // function wordCount() {
            //     var data = $('#vcontent').val();
            //     var word = data.split(' ').length;
            //     $('#wordCount').html("Words :" + word);
            //     $('#characterCount').html("Characters: " + data.length);
            // }

            // wordCount();

            $(document).on('click', '#step2', function() {
                if (title == '' || category == '' ||
                    type == '' || privacy == '' || level == '' || subtitle == '') {

                    Swal.fire({
                        title: "All fields are required",
                        icon: "warning",
                        confirmButtonColor: "#3085d6",
                        confirmButtonText: "OK"
                    })
                } else {
                    window.location = "/teacher/create_resource/step2?id=" + id;
                }

            })

            function genarateBook() {

                Swal.fire({
                    title: "Are you sure?",
                    text: "want to genarate book!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, genarate it!"
                }).then((result) => {
                    if (result.isConfirmed)
                        if (title == '' || category == '' ||
                            type == '' || level == '') {
                            Swal.fire({
                                title: "All fields are required",
                                icon: "warning",
                                confirmButtonColor: "#3085d6",
                                confirmButtonText: "OK"
                            })
                        } else {
                            $('.full_page_overlay').css('display', 'block');
                            $.ajax({
                                url: '/api/reader/generate-full',
                                method: 'post',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    id: '{{ request()->id }}',
                                    title,
                                    level,
                                    word_count: 200
                                },
                                success: function(d) {
                                    checkProgress();
                                    //$('.full_page_overlay').css('display', 'none');
                                    // $('#pdf_layout').css('display', 'none');
                                    // $('#pdf_views').css('display', 'block');
                                    // window.location =
                                    //     `/teacher/create_resource/step1?id={{ request()->id }}&rid=${d.id}`;
                                    console.log(d);
                                },
                                error: function(d) {
                                    $('.full_page_overlay').css('display', 'none');
                                    Swal.fire({
                                        title: "Failed",
                                        icon: "error",
                                        message: d.message ?? ""
                                    })
                                    console.log(d);
                                }
                            });
                        }
                });
            }

            function checkProgress() {
                $.ajax({
                    url: '/api/reader/checkProgress',
                    method: 'get',
                    data: {
                        id: '{{ request()->id }}'
                    },
                    success: function(d) {
                        console.log(d);
                        if (d.progress >= 100) {
                            window.location =
                                `/teacher/create_resource/step1?id={{ request()->id }}&rid=${d.path}`;
                        } else {
                            $('#progressText').html(d.progress + '%');
                            setTimeout(checkProgress, 2000);
                        }
                    },
                    error: function(d) {
                        console.log(d);
                        setTimeout(checkProgress, 3000);
                    }
                });
            }
        </script>
</body>

</html>
