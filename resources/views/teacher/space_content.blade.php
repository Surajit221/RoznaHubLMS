<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('assets/images/favicon.png') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/bootstrap.min.css') }}">
    <!-- font awesome css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <link rel="stylesheet" href="{{ URL::asset('assets/css/star-rating-svg.css') }}">

    <!-- Slick css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/mycourse-slick-theme.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slick.min.css') }}" />
    <!-- Custom css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/fonts/urbanist/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/fonts/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slider.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/common.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/home.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/attendance.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="
    https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.css
    "
        rel="stylesheet">
    <title>Content space</title>
    <style>
        .space {
            height: 100vh;
            padding: 10px;
            overflow-y: scroll;
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
            background-repeat: no-repeat;
            background-size: cover;
        }

        .space::-webkit-scrollbar {
            display: none;
        }

        #topbar {
            transition: 0.5s;
            padding: 10px 10px 10px 30px;
            height: 100vh;
            background-color: <?php echo $data->slidebar; ?>;
            color: <?php echo $data->slidebar_font; ?>;

            overflow-y: scroll;
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
        }

        .rightPan {
            background-color: rgb(255, 255, 255);
            position: fixed;
            width: 0;
            left: 0;
            height: 100%;
            overflow-y: scroll;
            transition: 0.25s;
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        .rightPan.active {
            width: 320px;
            transition: 0.25s;
            padding: 5px 20px;
        }

        .rightPan::-webkit-scrollbar {
            display: none;
        }

        #img_box {
            width: 70px;
            height: 40px;
            border-radius: 5px;
            cursor: pointer;
        }

        #wall_modal .modal-body {
            height: 400px;
            overflow-y: scroll;
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        #wall_modal .modal-body::-webkit-scrollbar {
            display: none;
        }

        .wall,
        .wall2 {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 20px;
            cursor: pointer;
        }

        .wall.active,
        .wall2.active {
            border: 3px solid rgb(174, 192, 10);
        }

        .write-post-content-area,
        .wall-space-hero-right {
            transition: 0.5s;
        }

        #attach_file {
            display: flex;
            justify-content: center;
        }

        #overlay {
            position: fixed;
            /* Fixed position to cover the whole viewport */
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Transparent black color */
            z-index: 999;
            /* Ensure the overlay is on top of other content */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .overlay-content {
            text-align: center;
            color: white;
        }

        .overlay-content button {
            color: #d1d1d1;
            font-weight: bold;
            border: 1px solid #d1d1d1;
            padding: 2px 15px;
            border-radius: 5px;
        }

        .fa-star,
        .fa-minus,
        .fa-plus {
            cursor: pointer;
        }

        .fa-thumbs-up {
            cursor: pointer;
            color: blue;
        }

        .usertwo-images {
            position: relative;
        }

        .comment-edit-delete-content {
            display: none;
            position: absolute;
            top: 10px;
            right: 15px;
            background-color: #f1f1f1;
            min-width: 160px;
            overflow: auto;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .comment-edit-delete-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .show {
            display: block;
        }

        .post-comments {
            height: 100px;
            overflow-y: auto;
        }

        .circle-img2 {
            max-width: 94px;
            max-height: 94px;
            min-width: 94px;
            min-height: 94px;
            object-fit: cover;
            object-position: center center;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
        }

        .circle-img {
            max-width: 44px;
            max-height: 44px;
            min-width: 44px;
            min-height: 44px;
            object-fit: cover;
            object-position: center center;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
            margin-right: 10px;
        }

        .space-delete {
            background: none;
        }

        .dot-layout {
            display: flex;
            justify-content: center;
        }

        .color-dot {
            height: 25px;
            width: 25px;
            border-radius: 50%;
            margin: 0 3px;
            display: inline-block;
            cursor: pointer;
            border: 1px solid rgb(214, 214, 214);
        }

        .color-dot.dot0 {
            background-color: #FFFFFF;
        }

        .color-dot.dot1 {
            background-color: #FFF5D3;
        }

        .color-dot.dot2 {
            background-color: #DCBAFE;
        }

        .color-dot.dot3 {
            background-color: #FFE7D9;
        }

        .color-dot.dot4 {
            background-color: #C5D8FC;
        }

        /* .user-images {
            background-color: #fff;
        } */
        .qus_qus,
        .question{
            text-transform: none;
        }
        ..song-description-title{
            font-size: 1em;
        }
    </style>
    <style>
        .video-list {
            cursor: pointer;
        }

        .select-content-item {
            background: #E1E9F6;
            color: #8C90B6;
        }

        .select-content-item.active {
            background: #203864;
            color: #fff;
        }

        .rozna-space-post-writing-area2 {
            position: fixed;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.60);
            top: 0;
            left: 0;
            display: none;
        }

        .rozna-space-post-writing-main-area2 {
            position: absolute;
            height: 100%;
            max-width: 658px;
            width: 100%;
            background: #FFF;
            top: 0;
            right: -100%;
            z-index: 999999999;
            padding: 100px 50px;
            overflow-y: scroll;
        }


        .chart {
            width: 400px;
            height: 50vh;
            /* Set height to 50% of the viewport height */
            border: 1px solid #ccc;
            margin: 20px auto;
            /* Horizontally centers the chart */
            position: relative;
        }

        #content_data {
            display: flex;
            justify-content: center;
        }

        #content_data img {
            border-radius: 10px;
            width: 80%;
        }

        .content-guestlisten-song-area {
            margin-right: 20px;
        }

        .bar {
            width: 60px;
            /* Set width to 60px */
            position: absolute;
            bottom: 0;
            text-align: center;
            line-height: 200%;
            border-top-right-radius: 5px;
            border-top-left-radius: 5px;
            box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;
            /* Adjust line-height to vertically center the text */
        }

        .bar.a {
            background-color: blue;
        }

        .bar.b {
            background-color: red;
        }

        .bar.c {
            background-color: yellow;
        }

        .bar.d {
            background-color: green;
        }

        .bar .label {
            position: absolute;
            top: 50%;
            width: 100%;
            font-weight: bold;
            text-shadow: 2px 2px #dfdede;
            transform: translateY(-50%);
        }

        .bar:nth-child(1) {
            left: 20px;
        }

        .bar:nth-child(2) {
            left: 120px;
        }

        /* Adjust left position accordingly */
        .bar:nth-child(3) {
            left: 220px;
        }

        .bar:nth-child(4) {
            left: 320px;
        }

        .chart_label {
            position: absolute;
            bottom: -20px;
            transform: translateX(-50%);
            margin-top: 50px;
        }

        .options_input {
            font-size: 0.9em;
            width: 300px;
        }

        .pro-container {
            display: none;
            width: 100%;
            margin: auto;
        }

        .progress-bar {
            height: 4px;
            background-color: rgba(5, 114, 206, 0.2);
            width: 100%;
            overflow: hidden;
        }

        .progress-bar-value {
            width: 100%;
            height: 100%;
            background-color: rgb(5, 114, 206);
            animation: indeterminateAnimation 1s infinite linear;
            transform-origin: 0% 50%;
        }

        @keyframes indeterminateAnimation {
            0% {
                transform: translateX(0) scaleX(0);
            }

            40% {
                transform: translateX(0) scaleX(0.4);
            }

            100% {
                transform: translateX(100%) scaleX(0.5);
            }
        }
    </style>
</head>

<body>
    <div class="rozna-space-four-wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="row">
                    <div class="col-md-2" id="topbar">
                        {{-- <div class="test-user-interface" style="background-color: #203864; color: #fff"> --}}
                        <!-- header start -->
                        <div class="test-user-header">
                            <div class="test-user-head-left">
                                <a class="user-interface-home" href="/rozna_space_check">
                                    <img src="{{ url('assets/images/rozna-space-page-two/home.svg') }}" alt="home">
                                </a>

                                <span class="user-interface-heading">RoznaHub</span>
                            </div>
                            <div class="test-user-head-right">
                                @if ($data->thr_id == Auth::user()->uid)
                                    <button class="user-interface-setting" id="setting">
                                        <img src="{{ url('assets/images/rozna-space-page-two/setting.svg') }}"
                                            alt="setting">
                                    </button>
                                @endif
                            </div>
                        </div>
                        <!-- header end -->

                        <!-- user area start -->
                        <div class="test-user-profile">
                            @if ($owner->profile)
                                <img class="circle-img2" src="{{ $owner->profile }}" alt="" width="70"
                                    height="70">
                            @else
                                <span class="test-user-profile-photo"
                                    style="height: 100px; width: 100px; display: flex; justify-content: center; align-items: center;">{{ mb_substr($owner->name, 0, 1) }}</span>
                            @endif
                            <span class="test-user-profile-name">
                                {{ $owner->name }}
                            </span>
                        </div>
                        <!-- user area end -->

                        <!-- user description area start -->
                        <div class="user-description">
                            <h1>{{ $data->name }}</h1>
                            <p>{{ $data->description }}</p>
                        </div>
                        @if ($data->thr_id == Auth::user()->uid)
                            <div class="postbtn" id="postBtn">
                                <button>Add Content</button>
                            </div>
                            <!-- user description area end -->

                            <!-- student invitation area start -->
                            <div class="space-clear" onclick="copylink()">
                                <button class="space-delete" style="color: {{ $data->slidebar_font }}">Student
                                    Invitation
                                    <span><img src="{{ url('assets/images/rozna-space-page-two/share.svg') }}"
                                            alt="share"></span>
                                </button>
                            </div>
                            <div class="space-clear" id="invitation2" data-bs-toggle="modal"
                                data-bs-target="#invite_modal" onclick="qrGen()">
                                <button class="space-delete" style="color: {{ $data->slidebar_font }}">Guest Invitation
                                    <span><img src="{{ url('assets/images/rozna-space-page-two/user-add.svg') }}"
                                            alt="share"></span>
                                </button>

                            </div>
                            {{-- <div class="space-report">
                            <span class="g-invitation-content">Space Report</span>
                            <a class="invitation-send" href="/teacher/space_report/{{ $data->id }}"
                                target="_blank">
                                <img src="{{ url('assets/images/rozna-space-page-two/report.svg') }}" alt="share">
                            </a>
                        </div> --}}
                            <div class="space-clear">
                                <a href="/teacher/space_report/{{ $data->id }}" target="_blank"
                                    class="space-delete" style="color: {{ $data->slidebar_font }}">Space Report
                                    <span><img src="{{ url('assets/images/rozna-space-page-two/report.svg') }}"
                                            alt="share"></span>
                                </a>
                            </div>
                            {{-- <div class="group-member">
                            <div class="member-image">
                                <span class="member"><img
                                        src="{{ url('assets/images/rozna-space-page-two/member-one.sv') }}g"
                                        alt=""></span>
                                <span class="member"><img
                                        src="{{ url('assets/images/rozna-space-page-two/member-two.svg') }}"
                                        alt=""></span>
                                <span class="member"><img
                                        src="{{ url('assets/images/rozna-space-page-two/member-three.svg') }}"
                                        alt=""></span>
                                <span class="member"><img
                                        src="{{ url('assets/images/rozna-space-page-two/member-four.svg') }}"
                                        alt=""></span>
                                <span class="extra">35+</span>
                            </div>
                            <button style="color: {{ $data->slidebar_font }}">See all</button>

                        </div> --}}
                            <div class="space-clear" onclick="clearSpace()">
                                <button class="space-delete" style="color: {{ $data->slidebar_font }}">Clear Space
                                    <span><img src="{{ url('assets/images/rozna-space-page-two/delete.svg') }}"
                                            alt="share"></span>
                                </button>
                            </div>
                            <!-- student invitation area end -->
                            {{-- </div> --}}
                        @endif
                    </div>
                    <div class="col-md-10 space" style="background-image: url('{{ $data->background }}');">
                        <div class="rightPan">
                            <!-- header start -->
                            <br>
                            <div class="page-back-arrow">
                                <a href="javascript:void(0)" class="back-arrow-link" id="back-button"><img
                                        src="{{ url('assets/images/create-cource/arrow-left-long.svg') }}"
                                        alt=""></a>
                            </div>
                            <span class="testing-title">
                                Title
                            </span>
                            <br>
                            <span class="title-name">
                                <input type="text" class="form-control" placeholder="Enter title"
                                    value="{{ $data->name }}" id="title">
                            </span>
                            <div class="testing-description-area">
                                <span class="testing-description-head">
                                    Description
                                </span>
                                <br>
                                <span class="testing-description">
                                    <textarea type="text" id="desc" rows="3" class="form-control" placeholder="Enter Description">{{ $data->description }}</textarea>
                                </span>
                            </div>
                            <div class="testing-setting-area">
                                <span class="setting-header">
                                    SETTING
                                </span>
                                <div class="setting-item">
                                    <span class="setting-item-name">Like</span>
                                    <button class="setting-status on-color">
                                        <label class="switch">
                                            <input type="checkbox" class="like_checkbox" id="like_btn"
                                                @if ($data->like_btn) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Rating</span>
                                    <button class="setting-status of-color">
                                        <label class="switch">
                                            <input type="checkbox" class="rating_checkbox" id="rating_btn"
                                                @if ($data->rating) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Score</span>
                                    <button class="setting-status on-color">
                                        <label class="switch">
                                            <input type="checkbox" class="score_checkbox" id="score_btn"
                                                @if ($data->check_btn) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Comment</span>
                                    <button class="setting-status of-color">
                                        <label class="switch">
                                            <input type="checkbox" class="comment_checkbox" id="com_btn"
                                                @if ($data->comment) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Post</span>
                                    <button class="setting-status on-color">
                                        <label class="switch">
                                            <input type="checkbox" class="post_checkbox" id="post_btn"
                                                @if ($data->post) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Hide Username</span>
                                    <button class="setting-status">
                                        <label class="switch">
                                            <input type="checkbox" id="username_btn"
                                                @if ($data->username) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Lock Activity</span>
                                    <button class="setting-status">
                                        <label class="switch">
                                            <input type="checkbox" id="lock_activity"
                                                @if ($data->activity) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                            </div>
                            <div class="apperance-area">
                                <span>APPERANCE</span>
                                <div class="wallpaper">
                                    <span>Wallpaper</span>
                                    <button class="wallpaper-img" id="set-wallpaper">
                                        <img data-bs-toggle="modal" id="img_box" data-bs-target="#wall_modal"
                                            src="{{ $data->background }}" alt="icon">
                                        {{-- <img src="http://192.168.29.191/assets/images/rozna-space-page-two/edit.svg"
                                            alt="image"> --}}
                                    </button>
                                </div>
                                <div class="wallpaper">
                                    <span>Side Panel Color</span>
                                    <button class="wallpaper-img">
                                        {{-- <img style="min-width:16px;min-height:16px;box-sizing:unset;box-shadow:none;background:unset;padding:0 6px 0 0;cursor:pointer;"
                                            src="chrome-extension://ohcpnigalekghcmgcdcenkpelffpdolg/img/icon16.png"
                                            title="Select with ColorPick Eyedropper - See advanced option: &quot;Add ColorPick Eyedropper near input[type=color] fields on websites&quot;"
                                            class="colorpick-eyedropper-input-trigger"> --}}
                                        <input class="side-pannel-color sidebar_color" type="color" name=""
                                            id="slide_color" value="{{ $data->slidebar }}"
                                            colorpick-eyedropper-active="true">
                                    </button>
                                </div>
                                <div class="wallpaper">
                                    <span>Font Color</span>
                                    <button class="wallpaper-img">
                                        {{-- <img style="min-width:16px;min-height:16px;box-sizing:unset;box-shadow:none;background:unset;padding:0 6px 0 0;cursor:pointer;"
                                            src="chrome-extension://ohcpnigalekghcmgcdcenkpelffpdolg/img/icon16.png"
                                            title="Select with ColorPick Eyedropper - See advanced option: &quot;Add ColorPick Eyedropper near input[type=color] fields on websites&quot;"
                                            class="colorpick-eyedropper-input-trigger"> --}}
                                        <input class="side-pannel-color sidebar_font_color" type="color"
                                            name="" id="slide_font_color" value="{{ $data->slidebar_font }}"
                                            colorpick-eyedropper-active="true">
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="wall-space-hero-left" id="post_list">

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- create post area start-->
    <div class="rozna-space-post-writing-area">
        <div class="rozna-space-post-writing-main-area">
            <form action="/teacher/space_content" method="post">
                @csrf
                <div class="day-and-week-header">
                    <div class="day-and-week-header-left">
                        <span class="addday-cross-area" id="postClose"><img
                                src="{{ url('assets/images/create-cource/cross.svg') }}" alt=""></span>
                        <span class="post-add-header">Add Content</span>
                    </div>
                    <div class="day-and-week-header-right">
                        <button type="submit" class="btn btn-primary save-btn">Save</button>
                    </div>
                </div>
                <input type="hidden" name="content" id="content_image">
                <input type="hidden" name="type" value="0" id="content_type">
                <input type="hidden" name="quiz_type" value="1" id="quiz_type">
                <input type="hidden" name="quiz_time" value="30" id="quiz_time">
                <input type="hidden" name="sid" value="{{ request()->id }}">
                {{-- <div class="post-paragaraph-area">
                    <textarea name="desc" id="editor2" cols="30" rows="4" placeholder="Write About Post..."></textarea>
                </div> --}}

                <span class="select-content-type-head">Select Content Type</span>
                <div class="pro-container mb-3">
                    <div class="progress-bar">
                        <div class="progress-bar-value"></div>
                    </div>
                </div>
                <div class="select-content-area">
                    <div class="select-content-item video-content" id="videopopup" data-bs-toggle="modal"
                        data-bs-target="#youtubeModal">
                        <button type="button"><img
                                src="{{ url('assets/images/rozna-space-page-four/video-square.svg') }}"
                                alt="video"></button>
                        <span>Video</span>
                    </div>
                    <div class="select-content-item images-content">
                        <button type="button"><img
                                src="{{ url('assets/images/rozna-space-page-four/gallery-add.svg') }}"
                                alt="video"></button>
                        <span>Image</span>
                    </div>
                    <div class="select-content-item ppt-content">
                        <button type="button"><img src="{{ url('assets/images/rozna-space-page-four/ppt.svg') }}"
                                alt="video"></button>
                        <span>PPT File</span>
                    </div>
                </div>
                <br>
                <br>
                <div class="select-content-area">
                    <div class="select-content-item pol-content">
                        <button type="button"><img src="{{ url('assets/images/content-guest/poll.svg') }}"
                                alt="video"></button>
                        <span>Poll</span>
                    </div>
                    <div class="select-content-item quiz-content">
                        <button type="button"><img src="{{ url('assets/images/content-guest/quiz.svg') }}"
                                alt="video"></button>
                        <span>Quiz</span>
                    </div>
                    <div class="select-content-item ppt-content" style="display: none">
                        <button type="button"><img src="{{ url('assets/images/content-guest/slide.svg') }}"
                                alt="video"></button>
                        <span>Slide</span>
                    </div>
                </div>

                <div class="upload-images-section">
                    {{-- <h1>Upload File</h1> --}}
                    <div class="upload-image">
                        <div id="content_data" class="mt-3"></div>

                        <div class="upload-and-search-btn img_search mt-3" style="display: none">
                            <button type="button" id="post_file2"> <svg
                                    class="svg-inline--fa fa-arrow-up-from-bracket icon-margin-right"
                                    aria-hidden="true" focusable="false" data-prefix="fas"
                                    data-icon="arrow-up-from-bracket" role="img"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">
                                    <path fill="currentColor"
                                        d="M246.6 9.4c-12.5-12.5-32.8-12.5-45.3 0l-128 128c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 109.3V320c0 17.7 14.3 32 32 32s32-14.3 32-32V109.3l73.4 73.4c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-128-128zM64 352c0-17.7-14.3-32-32-32s-32 14.3-32 32v64c0 53 43 96 96 96H352c53 0 96-43 96-96V352c0-17.7-14.3-32-32-32s-32 14.3-32 32v64c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V352z">
                                    </path>
                                </svg><!-- <i class="fa-solid fa-arrow-up-from-bracket icon-margin-right"></i> Font Awesome fontawesome.com -->Upload
                                Image</button>
                            <button type="button" onclick="contentSearch()"><svg
                                    class="svg-inline--fa fa-magnifying-glass icon-margin-right" aria-hidden="true"
                                    focusable="false" data-prefix="fas" data-icon="magnifying-glass" role="img"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">
                                    <path fill="currentColor"
                                        d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z">
                                    </path>
                                </svg><!-- <i class="fa-solid fa-magnifying-glass icon-margin-right"></i> Font Awesome fontawesome.com -->Search
                                Image</button>
                        </div>

                        {{-- <img src="{{url('assets/images/content-guest/upload-image.png')}}" alt=""> --}}
                        <span class="image-search-area" style="display: none">
                            <input type="text" placeholder="Search..." onclick="contentSearch()"
                                class="image-search">
                            <svg class="svg-inline--fa fa-magnifying-glass image-search-icon" aria-hidden="true"
                                focusable="false" data-prefix="fas" data-icon="magnifying-glass" role="img"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">
                                <path fill="currentColor"
                                    d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z">
                                </path>
                            </svg><!-- <i class="fa-solid fa-magnifying-glass image-search-icon"></i> Font Awesome fontawesome.com -->
                        </span>
                        <textarea name="desc" id="post_desc" cols="30" rows="3" class="write-about-post"
                            placeholder="Write About Post..."></textarea>
                    </div>
                </div>


                <div id="quiz_sec" style="display: none">
                    <div class="add-content-quiz-area">
                        <div class="add-content-quiz-header">
                            <div class="add-content-quiz-header-left">
                                <span>
                                    <img src="{{ url('assets/images/content-guest/quiz-yellow.svg') }}"
                                        alt="">
                                </span>
                                <span>Quiz</span>
                            </div>
                            <button type="button" id="timeSet"><i class="fa-regular fa-clock clock-margin"></i>Set
                                Time</button>
                            <div class="set-time-main-area timer1" style="display: none">
                                <span>Set time</span>
                                <div class="time-select time-selected">
                                    <span id="hours" ondragstart="return false;" ondrop="return false;"
                                        contenteditable="">00</span>
                                    <span>:</span>
                                    <span id="minutes" ondragstart="return false;" ondrop="return false;"
                                        contenteditable="">00</span>
                                    <span>:</span>
                                    <span id="seconds" ondragstart="return false;" ondrop="return false;"
                                        contenteditable="">30</span>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="choose-quiz-catagory">
                        <button type="button" class="active-catagory quiz_type1" onclick="quizType(1)">MCQ</button>
                        <button type="button" class="deactive-catagory quiz_type2" onclick="quizType(2)">Fill
                            Blanks</button>
                    </div>
                    <div class="ask-question">
                        <span><img src="{{ url('assets/images/content-guest/ask-question.svg') }}"
                                alt="ask question"></span>
                        <span>Ask Question</span>
                    </div>
                    <span class="ans-to-the-question">
                        <textarea name="quiz_question" id="quiz_question" rows="3" placeholder="Write your question"
                            style="width: 100%"></textarea>
                    </span>
                    <div class="question-and-answer">
                        <label for="check-a" style="width: 100%;">
                            <div class="answer-a ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">a</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            id="option_a" name="quiz_option_a"
                                            placeholder="Write your option"></span>
                                </div>
                                <input type="radio" name="checkboxGroup" id="checkBox1"
                                    onclick="toggleCheck('checkbox1')" value="1" class="ans-check">
                            </div>
                        </label>
                        <label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">b</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            id="option_b" name="quiz_option_b"
                                            placeholder="Write your option"></span>
                                </div>
                                <input type="radio" name="checkboxGroup" id="checkBox2"
                                    onclick="toggleCheck('checkbox2')" value="2" class="ans-check">
                            </div>
                        </label>
                        <label for="check-a" style="width: 100%;">
                            <div class="answer-a ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">c</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            name="quiz_option_c" placeholder="Write your option (Optional)"></span>
                                </div>
                                <input type="radio" name="checkboxGroup" id="checkBox3"
                                    onclick="toggleCheck('checkbox3')" value="3" class="ans-check">
                            </div>
                        </label>
                        <label for="check-d" style="width: 100%;">
                            <div class="answer-d ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">d</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            name="quiz_option_d" placeholder="Write your option (Optional)"></span>
                                </div>
                                <input type="radio" name="checkboxGroup" id="checkBox4"
                                    onclick="toggleCheck('checkbox4')" value="4" class="ans-check">
                            </div>
                        </label>
                    </div>
                    <span class="ans-to-the-question fill_ans" style="display: none">
                        <textarea rows="3" id="fill_ans" name="quiz_fill_ans" placeholder="Write your answer" style="width: 100%"></textarea>
                    </span>
                    {{-- <button class="add-content-add-more-btn">
                        <i class="fa-solid fa-plus"></i> Add More
                    </button> --}}
                </div>
                <div id="poll_sec" style="display: none">
                    <div class="add-content-quiz-area">
                        <div class="add-content-quiz-header">
                            <div class="add-content-quiz-header-left">
                                <span>
                                    <img src="{{ url('assets/images/content-guest/quiz-yellow.svg') }}"
                                        alt="">
                                </span>
                                <span>Poll</span>
                            </div>
                            <button type="button" id="timeSet2"><i class="fa-regular fa-clock clock-margin"></i>Set
                                Time</button>
                            <div class="set-time-main-area timer2" style="display: none">
                                <span>Set time</span>
                                <div class="time-select time-selected">
                                    <span id="poll_hours" ondragstart="return false;" ondrop="return false;"
                                        contenteditable="">00</span>
                                    <span>:</span>
                                    <span id="poll_minutes" ondragstart="return false;" ondrop="return false;"
                                        contenteditable="">00</span>
                                    <span>:</span>
                                    <span id="poll_seconds" ondragstart="return false;" ondrop="return false;"
                                        contenteditable="">30</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ask-question">
                        <span><img src="{{ url('assets/images/content-guest/ask-question.svg') }}"
                                alt="ask question"></span>
                        <span>Ask Question</span>
                    </div>
                    <span class="ans-to-the-question">
                        <textarea name="question" id="poll_question" rows="3" placeholder="Write your question" style="width: 100%"></textarea>
                    </span>
                    <div class="question-and-answer">
                        <label for="check-a" style="width: 100%;">
                            <div class="answer-a ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">a</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            id="poll_option_a" name="option_a"
                                            placeholder="Write your option"></span>
                                </div>
                            </div>
                        </label>
                        <label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">b</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            id="poll_option_b" name="option_b"
                                            placeholder="Write your option"></span>
                                </div>
                            </div>
                        </label>
                        <label for="check-a" style="width: 100%;">
                            <div class="answer-a ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">c</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            name="option_c" placeholder="Write your option (Optional)"></span>
                                </div>
                            </div>
                        </label>
                        <label for="check-d" style="width: 100%;">
                            <div class="answer-d ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">d</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            name="option_d" placeholder="Write your option (Optional)"></span>
                                </div>
                            </div>
                        </label>
                    </div>
                    <span class="ans-to-the-question fill_ans" style="display: none">
                        <textarea rows="3" id="fill_ans" name="fill_ans" placeholder="Write your answer" style="width: 100%"></textarea>
                    </span>
                    {{-- <button class="add-content-add-more-btn">
                        <i class="fa-solid fa-plus"></i> Add More
                    </button> --}}
                </div>
            </form>
        </div>
    </div>
    <!-- create post area  end-->

    <!-- create post area start-->
    <div class="rozna-space-invitation-area ">
        <div class="rozna-space-invitation-main-area">
            <div class="day-and-week-header">
                <div class="day-and-week-header-left">
                    <span class="addday-cross-area" id="invitationClose"><img
                            src="{{ url('assets/images/create-cource/cross.svg') }}" alt=""></span>
                    <span class="post-add-header">Invitation</span>
                </div>

            </div>

            {{-- <div class="qr-code" id="invite_img">
                <img src="{{ url('assets/images/rozna-space-page-four/qr-code.png') }}" alt="">
            </div>
            <span class="invitation-url">
                {{ env('APP_URL') }}space_view?id={{ $data->id }}
            </span>
            <div class="invitation-button-area">
                <button onclick="emailInvite()"><span>Join code: {{ $data->id }}</span>
                    <img src="https://cdn-icons-png.flaticon.com/512/967/967582.png" alt="">
                </button>
                <button onclick="copylink()"><span>Copy Link</span>
                    <img src="{{ url('assets/images/rozna-space-page-four/copy.svg') }}" alt="">
                </button>
                <!--<button>Adaptive Mode</button>
                <button>Normal Mode</button> -->
            </div>
            <button class="qr-code-download" onclick="qrGen(1)">
                Download QR Code
            </button> --}}

        </div>
    </div>
    <!-- create post area  end-->

    <!--youtube video popup section start -->

    <!--youtube video popup section end ---->
    <div class="rozna-space-post-writing-area2">
        <div class="rozna-space-post-writing-main-area2">
            <form id="post_form">
                @csrf
                <div class="day-and-week-header">
                    <div class="day-and-week-header-left">
                        <span class="addday-cross-area" id="postClose2"><img
                                src="{{ url('assets/images/create-cource/cross.svg') }}" alt=""></span>
                        <span class="post-add-header">Contribute</span>
                    </div>
                    {{-- <div class="day-and-week-header-right">
                        <button type="submit" class="btn btn-primary save-btn">Save</button>
                    </div> --}}
                </div>
                <input type="hidden" name="sid" value="{{ $data->id }}">
                {{-- <input type="hidden" name="cid" value="{{ $data->cid }}"> --}}
                <input type="hidden" name="image" id="post_image">
                <input type="hidden" name="type" value="0" id="post_type">
                <input type="hidden" name="cid" id="cid">
                <span>Enter Title</span>
                <input type="text" name="subject" placeholder="Title" class="post-title-input" required>
                <div id="attach_file">
                    {{-- <iframe width="100%" height="150"
                                src="https://www.youtube.com/embed/dNZr051fb-U"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen=""></iframe> --}}
                </div>
                <span>Upload Image</span>
                <div class="upload-and-search-btn">
                    <button type="button" id="post_file"> <i
                            class="fa-solid fa-arrow-up-from-bracket icon-margin-right"></i>Upload
                        Image</button>
                    <button type="button" id="post_search" data-bs-toggle="modal" data-bs-target="#image_search"><i
                            class="fa-solid fa-magnifying-glass icon-margin-right"></i>Search
                        Image</button>
                </div>
                <div class="post-paragaraph-area post-write-area">

                    <textarea name="description" id="editor1" cols="30" rows="2" placeholder="Write About Post..."></textarea>
                </div>
                <div class="write-post-btn-area">
                    <button class="write-post-btn" type="submit">Post</button>
                    <button class="write-post-btn" type="reset" id="post_form_reset"
                        style="display: none">reset</button>
                </div>
            </form>
        </div>
    </div>




    <div class="overlay" id="overlay" style="<?php if ($data->activity == 0) {
        echo 'display: none';
    } ?>">
        <div class="overlay-content">
            <div class="overlay-content">
                <button id="setDataButton" style="display: none">Set Data</button>
                <button id="setDataButton2" style="display: none">Set Data</button>
                <h2>This space is locked</h2>
                <p></p>
                <img src="https://cdn-icons-png.flaticon.com/512/595/595586.png" height="100" width="100">
                <br>
                <br>
                @if ($data->thr_id == Auth::user()->uid)
                    <button onclick="toggleOverlay(0)">Unlock</button>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="ppt_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div id="ppt_view">

                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="wall_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Background Image</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/defualt.jpg"
                                alt="Icon">
                        </div>
                        <div class="col-md-3">
                            <img class="wall"
                                src="https://images.unsplash.com/photo-1553095066-5014bc7b7f2d?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8d2FsbCUyMGJhY2tncm91bmR8ZW58MHx8MHx8&w=1000&q=80"
                                alt="Icon">
                        </div>
                        <div class="col-md-3">
                            <img class="wall"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7PwXiMP9m5ysqZWV15zZSGHOwMC0XA_Fkmw&usqp=CAU"
                                alt="Icon">
                        </div>
                        <div class="col-md-3">
                            <img class="wall"
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvDuTvWHQuZaVD9WezOBH1LUFE3w0Z-2weJQ&usqp=CAU"
                                alt="Icon">
                        </div>
                        <div class="col-md-3">
                            <img class="wall"
                                src="https://cdn.pixabay.com/photo/2016/06/02/02/33/triangles-1430105__480.png"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg_(1).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg_(2).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (3).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (4).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (5).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (6).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (7).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (8).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (9).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (10).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (11).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (12).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (13).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (14).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (15).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (16).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (17).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (18).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (19).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (20).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (21).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (22).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (23).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (24).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (25).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (26).jpeg"
                                alt="Icon">
                        </div>

                        <div class="col-md-3">
                            <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg"
                                alt="Icon">
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="invite_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="invite_title">Please wait...</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="qr-code" id="invite_img" style="justify-content: center; display: flex">
                        <img src="{{ url('assets/images/rozna-space-page-four/qr-code.png') }}" alt="">
                    </div>
                    <span class="invitation-url">
                        <input id="invitation-urls" type="text"
                            value="{{ env('APP_URL') }}space_view?id={{ $data->id }}"
                            style="width: 100%; text-align: center">
                    </span>
                    <div class="invitation-button-area">
                        <button onclick="emailInvite()"><span>Join code: {{ $data->id }}</span>
                            <img src="https://cdn-icons-png.flaticon.com/512/967/967582.png" alt="">
                        </button>
                        <button type="button" onclick="copyLink2()"><span>Copy Link</span>
                            <img src="{{ url('assets/images/rozna-space-page-four/copy.svg') }}" alt="">
                        </button>
                        <!--<button>Adaptive Mode</button>
                        <button>Normal Mode</button> -->
                    </div>
                    <button class="qr-code-download" onclick="qrGen(1)">
                        Download QR Code
                    </button>
                </div>
            </div>
        </div>
    </div>

    <button type="button" class="btn btn-primary comment-edit-modal" data-bs-toggle="modal"
        data-bs-target="#commentEditModal" style="display:none">
    </button>

    <!-- Modal -->
    <div class="modal fade" id="commentEditModal" tabindex="-1" aria-labelledby="commentEditModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Comment</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="comment_id" id="comment_id">
                    <label for="comment">Comment</label>
                    <textarea name="comment" class="form-control" id="comment" cols="30" rows="10"></textarea>
                    <span class="invalid-message comment_input_error comment_error_message"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary comment_update">Update</button>
                </div>
            </div>
        </div>
    </div>





    <div class="modal fade" id="content_edit_modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Content Edit</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="POST" action="/teacher/content_update"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="content_id" name="id">
                        <input type="hidden" id="content_image2" name="content">
                        <input type="hidden" name="sid" value="{{ $data->id }}">

                        <div class="form-group">
                            <label for="exampleInputEmail1">Update Content</label>
                            <textarea class="form-control" id="content_edit" name="description" placeholder="Add title/instructions"></textarea>
                        </div>
                        <div id="content_edit_data"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="conedit">Update</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="youtubeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Youtube</h5>
                    <button type="button" class="btn-close" id="attach_youtube_close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="search-area-and-save-btn-area">
                        <div class="student-search-area youtube-video-search-area">
                            <input type="text" class="form-control" placeholder="Youtube search" id="yt_serach">
                        </div>
                    </div>
                    <span class="youtube-video-head-title">
                        Videos From Youtube
                    </span>
                    <div class="video-list-area " id="yt_result">
                        {{-- <div class="video-list">
                        <span><img src="{{ url('assets/images/rozna-space-page-four/video-one.png') }}"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div>
                    <div class="video-list">
                        <span><img src="{{ url('assets/images/rozna-space-page-four/video-two.png') }}"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div>
                    <div class="video-list">
                        <span><img src="{{ url('assets/images/rozna-space-page-four/video-three.png') }}"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div>
                    <div class="video-list">
                        <span><img src="{{ url('assets/images/rozna-space-page-four/video-four.png') }}"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div>
                    <div class="video-list">
                        <span><img src="{{ url('assets/images/rozna-space-page-four/video-five.png') }}"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div> --}}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="post_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Post Edit</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="POST" action="/teacher/post_update"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="post_id" name="id">
                        <input type="hidden" id="post_content" name="content">
                        <input type="hidden" name="sid" value="{{ $data->id }}">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Subject</label>
                            <input type="text" class="form-control" id="post_sub" name="subject"
                                placeholder="Enter subject">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">About your post</label>
                            <textarea class="form-control" id="post_desc2" name="description" placeholder="Enter about your post"></textarea>
                        </div>
                        <div id="content_edit_post"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="edit">Update</button>
                </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Jquery Js -->
    <script src="{{ url('assets/js/jquery.js') }}"></script>
    <!-- font awesome js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"
        integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ url('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ url('assets/js/slick.min.js') }}"></script>
    <script src="{{ url('assets/js/main.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/32.0.0/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @include('include.image_search')

    <script>
        $(document).on('click', '#setting', function() {
            $('.rightPan').addClass('active');
        });

        $(document).on('click', '#back-button', function() {
            $('.rightPan').removeClass('active');
        });

        $(document).on('click', '.wall', function() {
            $('.wall').removeClass('active');
            $(this).addClass('active');
            var img = $(this).attr('src');
            $('#img_box').attr('src', img);
            $('.space').css("background-image", "url(" + img + ")");
            console.log(img);
            addData(img, 'background');
        });

        $(document).on('click', '.postbtn', function() {
            $('.write-post-content-area').css('display', 'block');
        });

        $(document).on('keyup', '#title', function() {
            var data = $(this).val();
            var col = 'name';
            addData(data, col);
        });

        $(document).on('keyup', '#desc', function() {
            var data = $(this).val();
            var col = 'description';
            addData(data, col);
        });

        $(document).on('blur', '#slide_color', function() {
            var data = $(this).val();
            addData(data, 'slidebar');
        });
        $(document).on('blur', '#slide_font_color', function() {
            var data = $(this).val();
            addData(data, 'slidebar_font');
        });

        $(document).on('click', '#like_btn', function() {
            if ($(this).is(':checked')) {
                var data = 1;
            } else {
                var data = 0;
            }
            var col = 'like_btn';
            addData(data, col);
        });
        $(document).on('click', '#rating_btn', function() {
            if ($(this).is(':checked')) {
                var data = 1;
            } else {
                var data = 0;
            }
            var col = 'rating';
            addData(data, col);
        });
        $(document).on('click', '#score_btn', function() {
            if ($(this).is(':checked')) {
                var data = 1;
            } else {
                var data = 0;
            }
            var col = 'check_btn';
            addData(data, col);
        });
        $(document).on('click', '#com_btn', function() {
            if ($(this).is(':checked')) {
                var data = 1;
            } else {
                var data = 0;
            }
            var col = 'comment';
            addData(data, col);
        });
        $(document).on('click', '#post_btn', function() {
            if ($(this).is(':checked')) {
                var data = 1;
                $('.create').css('display', 'block');
            } else {
                var data = 0;
                $('.create').css('display', 'none');
            }
            var col = 'post';
            addData(data, col);
        });
        $(document).on('click', '#username_btn', function() {
            if ($(this).is(':checked')) {
                var data = 1;
            } else {
                var data = 0;
                //$('.create').css('display', 'none');
            }
            var col = 'username';
            addData(data, col);
        });
        $(document).on('click', '#lock_activity', function() {
            if ($(this).is(':checked')) {
                var data = 1;
                toggleOverlay(1);
            } else {
                var data = 0;
                //$('.create').css('display', 'none');
            }
            var col = 'activity';
            addData(data, col);
        });


        function addData(data, col) {
            var id = '{{ $data->id }}';
            $.ajax({
                url: '/teacher/space_update',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    data: data,
                    col: col,
                    id: id
                },
                dataType: 'text',
                success: function() {
                    //loadTop();
                    loadPost();
                }
            });
        }

        function changeColor(id, type) {
            //alert(id);
            var color = 'FFFFFF';
            if (type == 1) {
                color = 'FFFFFF';
                $('#post_' + id).css('background-color', '#FFFFFF');
            }
            if (type == 2) {
                color = 'FFF5D3';
                $('#post_' + id).css('background-color', '#FFF5D3');
            }
            if (type == 3) {
                color = 'DCBAFE';
                $('#post_' + id).css('background-color', '#DCBAFE');
            }
            if (type == 4) {
                color = 'FFE7D9';
                $('#post_' + id).css('background-color', '#FFE7D9');
            }
            if (type == 5) {
                color = 'C5D8FC';
                $('#post_' + id).css('background-color', '#C5D8FC');
            }
            $.ajax({
                url: '/teacher/space_post_color',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    color
                },
                success: function(data) {

                }
            });
        }


        ClassicEditor
            .create(document.querySelector('#editor1'))
            .then(editor => {
                //editor.setData('<p>Modified from the console!</p>');
                console.log(editor);
                const setDataToEditor = () => {
                    const data = '';
                    editor.setData(data);
                };

                // Attach click event to the button
                const setDataButton = document.querySelector('#setDataButton');
                setDataButton.addEventListener('click', setDataToEditor);
            })
            .catch(error => {
                console.error(error);
            });


        // ClassicEditor
        //     .create(document.querySelector('#editor2'))
        //     .then(editor => {
        //         //editor.setData('<p>Modified from the console!</p>');
        //         console.log(editor);
        //         const setDataToEditor = () => {
        //             const data = '';
        //             editor.setData(data);
        //         };

        //         // Attach click event to the button
        //         const setDataButton = document.querySelector('#setDataButton2');
        //         setDataButton.addEventListener('click', setDataToEditor);
        //     })
        //     .catch(error => {
        //         console.error(error);
        //     });

        $(document).on('submit', '#post_form', function(e) {
            e.preventDefault();
            //$('.course_submit').attr('disabled', 'disabled');
            var formData = new FormData(this);
            $.ajax({
                url: '/teacher/new_post',
                method: 'post',
                data: formData,
                async: false,
                cache: false,
                contentType: false,
                enctype: 'multipart/form-data',
                processData: false,
                success: function(res) {
                    console.log("post: " + res);
                    loadPost();
                    $('#post_form_reset').click();
                    $('#attach_file').html('');
                    $('#setDataButton').click();
                    $('#postClose2').click();
                }
            });
        });
        var cImg = true;
        $(document).on('submit', '#attach_img_form', function(e) {
            e.preventDefault();
            //$('.course_submit').attr('disabled', 'disabled');
            var formData = new FormData(this);
            $.ajax({
                url: '/file_upload',
                method: 'post',
                data: formData,
                async: false,
                cache: false,
                contentType: false,
                enctype: 'multipart/form-data',
                processData: false,
                success: function(res) {
                    console.log("post_atc: " + res);

                    if (cImg) {
                        if (content_edit) {
                            var img = '<img src="{{ env('APP_URL') }}' +
                                res + '">';
                            $('#content_edit_data').html(img);
                            $('#content_image2').val('{{ env('APP_URL') }}' + res);
                        } else {
                            var img =
                                '<a href="#!" onclick="attchDel()" style="color: red;"><i class="fa-solid fa-trash"></i>  &nbsp;</a>  </br> <img src="{{ env('APP_URL') }}' +
                                res + '">';
                            $('#content_data').html(img);
                            $('#content_image').val('{{ env('APP_URL') }}' + res);
                        }

                    } else {
                        if (post_edit) {
                            $('#content_edit_post').html('<img src="{{ env('APP_URL') }}' + res +
                                '">');
                            $('#post_content').val('{{ env('APP_URL') }}' + res);
                        } else {
                            $('#post_image').val('{{ env('APP_URL') }}' + res);
                            var img = '<img src="{{ env('APP_URL') }}' + res +
                                '" style="height: 150px">';
                            $('#attach_file').html(img);
                        }
                    }
                }
            });

            //content_edit = false;
            cImg = true;
        });

        // $(document).on('click', '.media-item', function() {
        //     $('#image_search_close').click();
        //     var res = $(this).data('src');
        //     $('#post_image').val(res);
        //     var img = '<img src="' + res + '" style="height: 150px">';
        //     $('#attach_file').html(img);
        // });

        $(document).on('click', '#post_file', function() {
            $('#singel_file').click();
        });

        $(document).on('click', '#post_file2', function() {
            $('#singel_file').click();
        });

        $(document).on('click', '.post-minus', function() {
            $('.write-post-content-area').css('display', 'none');
        });

        $(document).on('click', '.post-plus', function() {
            $('.write-post-content-area').css('display', 'block');
        });

        function toggleOverlay(lock) {
            var overlay = document.getElementById('overlay');
            //overlay.style.display = overlay.style.display === 'none' ? 'flex' : 'none';
            if (lock == 0) {
                overlay.style.display = 'none';
                var col = 'activity';
                addData("0", col);
            } else {
                overlay.style.display = 'flex';
            }
        }

        $(document).on('click', '.fa-thumbs-up', function() {
            var id = $(this).data('id');
            var data = $(this).data('type');
            addLike(id, data, 1);
            if (data == 1) {
                $(this).removeClass('fa-regular');
                $(this).addClass('fa-solid');
            } else {
                $(this).removeClass('fa-solid');
                $(this).addClass('fa-regular');
            }

        });

        function starRating(id, data) {
            addLike(id, data, 2);
        }

        let timerId = setTimeout(function() {
            console.log("s");
        }, 1000);

        function checkNumber(id, data) {
            clearTimeout(timerId);
            var num = $('#review_number-' + id).text();
            if (data == 1) {
                if (num < 10) {
                    num++;
                }
            } else {
                if (num > 0) {
                    num--;
                }
            }
            $('#review_number-' + id).text(num);
            timerId = setTimeout(function() {
                chs = true
                chRating(id, num)
            }, 1000);
        }

        function chRating(id, data) {
            if (chs) {
                addLike(id, data, 3);
            }
        }

        function comDelOption(id) {
            // alert(id);
            //$('.comment-edit-delete-content').removeClass('show');
            $('#comment_del-' + id).addClass('show');
        }

        function delete_comment(id) {
            // alert(id);

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/teacher/del_comment',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id
                        },
                        dataType: 'text',
                        success: function() {
                            toastr.success('your comment deleted!', 'Deleted');
                            loadPost();
                        }
                    });
                }
            })
        }

        function clearSpace() {
            Swal.fire({
                title: 'Are you sure?',
                text: "Want to clear full space!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, clear it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    var id = '{{ $data->id }}';
                    $.ajax({
                        url: '/teacher/space_clear',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            id: id
                        },
                        dataType: 'text',
                        success: function() {
                            toastr.success('Full space clear!', 'Clear');
                            loadPost();
                        }
                    });
                }
            })
        }

        function edit_comment(id, comment) {
            // alert(id+comment);
            $('.comment-edit-modal').trigger('click');
            $('#comment_id').val(id);
            $('#comment').val(comment);
        }

        $(document).on('click', '.comment_update', function() {
            var id = $('#comment_id').val();
            var data = $('#comment').val();
            $.ajax({
                url: '/teacher/update_comment',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data
                },
                dataType: 'text',
                success: function() {
                    $('.btn-close').click();
                    toastr.info('your comment updated!', 'Update');
                    loadPost();
                }
            });
        });

        function commentSend(id) {
            var comment = $('#comment_text-' + id).val();
            if (comment != '') {
                $.ajax({
                    url: '/teacher/add_comment',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        data: comment
                    },
                    dataType: 'text',
                    success: function() {
                        loadPost();
                    }
                });
            }
        }

        function addLike(id, data, type) {
            $.ajax({
                url: '/teacher/add_like',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    data: data,
                    type: type
                },
                dataType: 'text',
                success: function() {
                    loadPost();
                }
            });
        }

        function qrGen(download = 0) {
            var id = '{{ $data->id }}';
            var data = '{{ env('APP_URL') }}space_view?id=' + id;
            var size = 400;
            if (download == 1) {
                window.location = '/api/qr_download?id=' + id;
            } else {
                $.ajax({
                    url: '/api/generateQRCode',
                    method: 'post',
                    data: {
                        data: data,
                        size: size,
                        download
                    },
                    dataType: 'text',
                    success: function(res) {

                        $('#invite_img').html(res + '<br><a target="_blank" href="' + data + '>' + data +
                            '</a>');
                        $('#invite_download').attr('href', data);
                        $('#invite_title').text('Invitation');
                        loadPost();
                    }
                });
            }
        }

        function loadPost(load = "1") {
            var id = '{{ $data->id }}';
            $.ajax({
                url: '/teacher/load_post_content',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    load: load,
                },
                dataType: 'text',
                success: function(data) {
                    console.log(data);
                    $('#post_list').html(data);
                    // var myDiv = document.getElementById("myDiv");
                    // myDiv.scrollTop = myDiv.scrollHeight;
                }
            });
        }

        loadPost();

        function chcekSpace() {
            $.ajax({
                url: '/teacher/chcekSpace',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'text',
                success: function(data) {
                    if(data==1){
                        loadPost();
                    }
                }
            });
        }

        const interval = setInterval(function() {
            chcekSpace();
        }, 2000);

        function emailInvite() {
            //toastr.info('This feature coming soon!', 'Soon');
        }

        function copylink() {
            toastr.info('Invition link copy!', 'Copy');
            var tempInput = $("<input>");

            // Append the input element to the body
            $("body").append(tempInput);

            // Set the value of the input element (the text you want to copy)
            tempInput.val("{{ env('APP_URL') }}space_view?id={{ $data->id }}");

            // Select the text inside the input element
            tempInput.select();
            tempInput[0].setSelectionRange(0, 99999); // For mobile devices

            // Copy the selected text to the clipboard
            document.execCommand("copy");

            // Remove the temporary input element
            tempInput.remove();
        }

        function copyLink2() {
            toastr.info('Invition link copy!', 'Copy');
            var tempInput = $('#invitation-urls').select();
            tempInput[0].setSelectionRange(0, 99999); // For mobile devices

            // Copy the selected text to the clipboard
            document.execCommand("copy");

            // Remove the temporary input element
            //tempInput.remove();
        }

        window.onclick = function(event) {
            if (!event.target.matches('.comment_edit_delete_button')) {
                var dropdowns = document.getElementsByClassName("comment-edit-delete-content");
                var i;
                for (i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>

    <script>
        var maxResults = 20;
        var content_edit = false;
        var post_edit = false;
        $("#yt_serach").keydown(function(e) {
            if (e.keyCode == 13) {
                var query = $('#yt_serach').val();
                youtubeS(query);
            }
        });

        $(document).on('click', '.ppt_btn', function() {
            var id = $(this).data('id');
            console.log(id);
            $('#ppt_view').html(
                "<iframe src='https://view.officeapps.live.com/op/embed.aspx?src=" + id +
                "' width='100%' height='450px' frameborder='0'>")
        });

        let YourEditor2;
        ClassicEditor
            .create(document.querySelector('#content_edit'))
            .then(editor => {
                window.editor = editor;
                YourEditor2 = editor;
            });

        $(document).on('click', '.con_ed', function() {
            content_edit = true;
            var id = $(this).data('id');
            var desc = $(this).data('desc');
            var type = $(this).data('type');
            var con = $(this).data('con');
            $('#content_id').val(id);
            $('#content_image2').val('');
            var del_btn = '';
            if (con) {
                del_btn =
                    '<a href="#!" onclick="attchDel2()" class="btn btn-danger mt-2"> Remove <i class="fa-solid fa-trash"></i>  &nbsp;</a>';
            }

            if (type == 1) {
                var img = '<img src="' +
                    con + '">' + del_btn +
                    '<div class="upload-and-search-btn img_search mt-3" style="display: block;">' +
                    '<button type="button" id="post_file2"> <svg class="svg-inline--fa fa-arrow-up-from-bracket icon-margin-right" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-up-from-bracket" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">' +
                    '<path fill="currentColor" d="M246.6 9.4c-12.5-12.5-32.8-12.5-45.3 0l-128 128c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 109.3V320c0 17.7 14.3 32 32 32s32-14.3 32-32V109.3l73.4 73.4c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-128-128zM64 352c0-17.7-14.3-32-32-32s-32 14.3-32 32v64c0 53 43 96 96 96H352c53 0 96-43 96-96V352c0-17.7-14.3-32-32-32s-32 14.3-32 32v64c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V352z">' +
                    '</path>' +
                    '</svg>Upload Image</button>' +
                    '<button type="button"  class="search_img"><svg class="svg-inline--fa fa-magnifying-glass icon-margin-right" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="magnifying-glass" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">' +
                    '<path fill="currentColor" d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z">' +
                    '</path>' +
                    '</svg>Search Image</button>' +
                    '</div>';
                $('#content_edit_data').html(img);
            }
            if (type == 2) {
                var html =
                    '<iframe width="100%" height="250" src="https://www.youtube.com/embed/' +
                    con +
                    '" title="Kitaben Bahut Si HD Video Song | Baazigar | Shahrukh Khan, Shilpa Shetty | 90s Hit Song |Old is Gold" frameborder="0" allowfullscreen></iframe><button type="button" class="btn btn-success youtube_btn mt-2 mr-2">Replace</button>' +
                    del_btn;
                $('#content_edit_data').html(html);
            }
            if (type == 3) {

                $('#content_edit_data').html('<div class="song-images">' +
                    '<img class="ppt_btn" src="https://freepowerpointtemplates.com/wp-content/uploads/PowerPoint-Logo-Cover-FreePowerPointTemplates-580x320.png" alt="Content" data-bs-toggle="modal" data-bs-target="#ppt_modal" data-id="">' +
                    '</div><input type="file" class="mt-2" name="file" accept=".pptx">' + del_btn);
            }
            YourEditor2.setData(desc);
        });

        let YourEditor;
        ClassicEditor
            .create(document.querySelector('#post_desc2'))
            .then(editor => {
                window.editor = editor;
                YourEditor = editor;
            });

        $(document).on('click', '.post_ed', function() {
            post_edit = true;
            cImg = false;
            var id = $(this).data('id');
            var sub = $(this).data('sub');
            var desc = $(this).data('desc');
            var img = $(this).data('img');
            var video = $(this).data('video');
            $('#post_id').val(id);
            $('#post_sub').val(sub);
            $('#content_edit_post').html('');
            var btns = '<div class="upload-and-search-btn img_search mt-3" style="display: block;">' +
                '<button type="button" id="post_file2"> <svg class="svg-inline--fa fa-arrow-up-from-bracket icon-margin-right" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-up-from-bracket" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">' +
                '<path fill="currentColor" d="M246.6 9.4c-12.5-12.5-32.8-12.5-45.3 0l-128 128c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 109.3V320c0 17.7 14.3 32 32 32s32-14.3 32-32V109.3l73.4 73.4c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-128-128zM64 352c0-17.7-14.3-32-32-32s-32 14.3-32 32v64c0 53 43 96 96 96H352c53 0 96-43 96-96V352c0-17.7-14.3-32-32-32s-32 14.3-32 32v64c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V352z">' +
                '</path>' +
                '</svg>Upload Image</button>' +
                '<button type="button"  class="search_img"><svg class="svg-inline--fa fa-magnifying-glass icon-margin-right" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="magnifying-glass" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">' +
                '<path fill="currentColor" d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z">' +
                '</path>' +
                '</svg>Search Image</button>' +
                '</div>';
            $('#content_edit_post').html(btns);
            if (img) {
                var del_btn =
                    '<a href="#!" onclick="attchDel3()" class="btn btn-danger mt-2"> Remove <i class="fa-solid fa-trash"></i>  &nbsp;</a>';

                var con = '<img src="' +
                    img + '">' + del_btn + btns;
                $('#content_edit_post').html(con);
            }
            YourEditor.setData(desc);
        });

        $(document).on('click', '.search_img', function() {
            content_edit = true;
            $('#image_search').modal('toggle');
        });

        function contentDel(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/teacher/content_del',
                        data: {
                            id
                        },
                        success: function(d) {
                            loadPost();
                        }
                    });
                }
            });
        }

        function postDel(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/teacher/post_del',
                        data: {
                            id
                        },
                        success: function(d) {
                            loadPost();
                        }
                    });
                }
            });
        }

        function youtubeS(keyword) {
            var url = "{{ env('YOUTUBE') }}&part=snippet&q=" + keyword + "&maxResults=" + maxResults + "&type=video";

            $.ajax({
                method: "GET",
                url: url,
                beforeSend: function() {
                    //$("#btn").attr("disabled", true);
                    //$("#results").empty();
                    $('#yt_result').html('');
                },
                success: function(data) {
                    console.log(data);
                    displayVideos(data);
                },
            });
        }

        function displayVideos(data) {
            var html = '';
            //$("#btn").attr("disabled", false);
            //displayVideos(data);
            data.items.forEach((item) => {
                html += '<div class="video-list" data-toggle="tooltip" data-placement="bottom" data-title="' + item
                    .snippet.title + '" data-vid="' + item.id
                    .videoId + '">' +
                    '<span><img src="' + item.snippet.thumbnails.high.url + '" alt="video"></span>' +
                    '<span>' + limitString(item.snippet.title, 20) + '</span>' +
                    '</div>';
            });
            $('#yt_result').html(html);
        }

        function contentSearch() {
            var type = $('#content_type').val();
            if (type == 1) {
                $('#image_search').modal('toggle');
            }
            if (type == 2) {
                $('#youtubeModal').modal('toggle');
            }
        }

        $(document).on('click', '.youtube_btn', function() {
            content_edit = true;
            $('#youtubeModal').modal('toggle');
        });

        $(document).on('click', '.video-list', function() {
            //$('.yt_item').removeClass('active');
            //$(this).addClass('active');
            var id = $(this).data('vid');
            var name = $(this).data('title');
            var link = "https://www.youtube.com/watch?v=" + id;
            $('#attach_youtube_close').click();
            if (content_edit) {
                var html =
                    '<iframe width="100%" height="250" src="https://www.youtube.com/embed/' +
                    id +
                    '" title="Kitaben Bahut Si HD Video Song | Baazigar | Shahrukh Khan, Shilpa Shetty | 90s Hit Song |Old is Gold" frameborder="0" allowfullscreen></iframe>';
                $('#content_edit_data').html(html);
                $('#content_image2').val(id);
            } else {
                var html =
                    '<a href="#!" onclick="attchDel()" style="color: red;"><i class="fa-solid fa-trash"></i>  &nbsp;</a>  </br><iframe width="100%" height="250" src="https://www.youtube.com/embed/' +
                    id +
                    '" title="Kitaben Bahut Si HD Video Song | Baazigar | Shahrukh Khan, Shilpa Shetty | 90s Hit Song |Old is Gold" frameborder="0" allowfullscreen></iframe>';
                $('#content_data').html(html);
                $('#content_image').val(id);
            }
        });


        $(document).on('click', '.media-item', function() {
            $('#image_search_close').click();
            var res = $(this).data('src');
            if (cImg) {
                if (content_edit) {
                    var img = '<img src="' +
                        res + '">';
                    $('#content_edit_data').html(img);
                    $('#content_image2').val(res);
                } else {
                    var img =
                        '<a href="#!" onclick="attchDel()" style="color: red;"><i class="fa-solid fa-trash"></i>  &nbsp;</a>  </br><img src="' +
                        res + '">';
                    $('#content_data').html(img);
                    $('#content_image').val(res);
                }
            } else {
                if (post_edit) {
                    $('#content_edit_post').html('<img src="' + res + '">');
                    $('#post_content').val(res);
                } else {
                    var img = '<img src="' + res + '">';
                    $('#post_image').val(res);
                    $('#attach_file').html(img);
                    $('#create_modal').css('display', 'block');
                }
            }
            cImg = true;
            //content_edit = false;
        });

        $(document).on('submit', '#ppt_attach_img_form', function(e) {
            e.preventDefault();
            $('.pro-container').css('display', 'block');
            //$('.course_submit').attr('disabled', 'disabled');
            var formData = new FormData(this);
            $.ajax({
                url: '/file_upload',
                method: 'post',
                data: formData,
                async: false,
                cache: false,
                contentType: false,
                enctype: 'multipart/form-data',
                processData: false,
                success: function(res) {
                    $('.pro-container').css('display', 'none');
                    console.log("Upload: " + res);
                    if (res == 'Please upload file under 10MB') {
                        toastr.error(res);
                    } else {
                        $('#content_image').val('{{ env('APP_URL') }}' + res);
                        var img = '<a href="{{ env('APP_URL') }}' + res + '" >' +
                            res +
                            '</a> &nbsp; <a href="#!" onclick="attchDel()" style="color: red;"><i class="fa-solid fa-trash"></i></a>';
                        $('#content_data').html(img);
                    }
                }
            });
        });

        function attchDel() {
            $('#content_image').val('');
            $('#content_data').html('');
        }

        function attchDel2() {
            $('#content_image2').val('remove');
            $('#content_edit_data').html('');
        }

        function attchDel3() {
            $('#post_content').val('remove');
            $('#content_edit_post').html('');
        }

        $(document).on('click', '.images-content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(1);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            $('.img_search').css('display', 'block');
            $('#post_desc').css('display', 'block');
        });

        $(document).on('click', '.video-content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(2);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            $('.image-search-area').css('display', 'block');
            $('#post_desc').css('display', 'block');
        });

        $(document).on('click', '.ppt-content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(3);
            $('#content_data').html('');
            $('#content_image').val('');
            $('#ppt_singel_file').click();
            $(this).addClass('active');
            allFalse();
            $('#post_desc').css('display', 'block');
        });

        $(document).on('click', '.pol-content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(4);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            $('#poll_sec').css('display', 'block');
            $('#poll_question').attr('required', true);
            $('#poll_option_a').attr('required', true);
            $('#poll_option_b').attr('required', true);
        });

        $(document).on('click', '.quiz-content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(5);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            $('#quiz_sec').css('display', 'block');
            $('#quiz_question').attr('required', true);
            $('.ans-check').attr('required', true);
            $('#option_a').attr('required', true);
            $('#option_b').attr('required', true);
            $('#fill_ans').attr('required', false);
        });

        function allFalse() {
            $('#quiz_question').attr('required', false);
            $('.ans-check').attr('required', false);
            $('#option_a').attr('required', false);
            $('#option_b').attr('required', false);
            $('#fill_ans').attr('required', false);
            $('#quiz_sec').css('display', 'none');

            $('#poll_question').attr('required', false);
            $('#poll_option_a').attr('required', false);
            $('#poll_option_b').attr('required', false);
            $('#poll_sec').css('display', 'none');
            $('.image-search-area').css('display', 'none');
            $('.img_search').css('display', 'none');
            $('#post_desc').css('display', 'none');
        }

        function newpost(id) {
            cImg = false;
            $('#post_image').val('');
            $('#cid').val(id);
            $('.rozna-space-post-writing-main-area2').css({
                "right": "-100%"
            }); // Reset to initial position
            $('.rozna-space-post-writing-area2').fadeIn();

            // Show .day-and-week-area as well
            $('.rozna-space-post-writing-main-area2').show().animate({
                "right": "0"
            }, 300);
        }

        $("#postClose2").on('click', function() {
            // Slide out .day-and-week-area to the right
            $('.rozna-space-post-writing-main-area2').animate({
                "right": "-100%"
            }, 300, function() {
                $(this).hide();
            });
            $('.rozna-space-post-writing-area2').fadeOut();
        });

        $("#seconds").on('blur', function() {
            let sec = $('#seconds').text();
            let min = $('#minutes').text();
            if(sec == 0 && min == 0){
                $('#timeSet').css('display', 'block');
                $('.timer1').css('display', 'none');
            }
            $('#quiz_time').val(sec);
        });

        $("#poll_seconds").on('blur', function() {
            let sec = $('#poll_seconds').text();
            let min = $('#poll_minutes').text();
            if(sec == 0 && min == 0){
                $('#timeSet2').css('display', 'block');
                $('.timer2').css('display', 'none');
            }
            $('#quiz_time').val(sec);
        });

        $(".user_poll").on('click', function() {

            $('.user_poll').removeClass('user-respons-active');
            $(this).addClass('user-respons-active');
        });

        $("#minutes").on('blur', function() {
            let sec = $('#seconds').text();
            let min = $('#minutes').text();
            if (min > 0) {
                let tt = min * 60;
                tt = parseInt(tt) + parseInt(sec);
                $('#quiz_time').val(tt);
            } else {
                $('#quiz_time').val(sec);
                $('#timeSet').css('display', 'block');
                $('.timer1').css('display', 'none');
            }
        });

        $("#poll_minutes").on('blur', function() {
            let sec = $('#poll_seconds').text();
            let min = $('#poll_minutes').text();
            if (min > 0) {
                let tt = min * 60;
                tt = parseInt(tt) + parseInt(sec);
                $('#quiz_time').val(tt);
            } else {
                $('#quiz_time').val(sec);
                $('#timeSet2').css('display', 'block');
                $('.timer2').css('display', 'none');
            }
        });


        $(document).on('click', '.user_poll', function() {
            //var id = $(this).data('id');
            $('.user_poll').removeClass('user-respons-active');
            $(this).addClass('user-respons-active');
            $('.collapse').removeClass('show');
            //$('#'+id).addClass('show');
        });

        $(document).on('blur', '.qus_qus', function() {
            var id = $(this).data('id');
            var data = $(this).text();
            console.log(data);
            pollQusUpdate(id, data);
        });

        function pollQusUpdate(id, data) {
            $.ajax({
                url: '/teacher/pollQusUpdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data
                },
                success: function(d) {
                    toastr.success('Question updated');
                }
            });
        }

        $(document).on('blur', '.ops-a', function() {
            var id = $(this).data('id');
            var data = $(this).text();
            console.log(data);
            pollOptionUpdate(id, data, 'a');
        });

        $(document).on('blur', '.ops-b', function() {
            var id = $(this).data('id');
            var data = $(this).text();
            console.log(data);
            pollOptionUpdate(id, data, 'b');
        });

        $(document).on('blur', '.ops-c', function() {
            var id = $(this).data('id');
            var data = $(this).text();
            console.log(data);
            pollOptionUpdate(id, data, 'c');
        });

        $(document).on('blur', '.ops-d', function() {
            var id = $(this).data('id');
            var data = $(this).text();
            console.log(data);
            pollOptionUpdate(id, data, 'd');
        });

        function pollOptionUpdate(id, data, op) {
            $.ajax({
                url: '/teacher/pollOptionUpdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data,
                    op
                },
                success: function(d) {
                    toastr.success('Options updated');
                }
            });
        }

        function quizOpsupdate(id, data) {
            $.ajax({
                url: '/teacher/quizOpsupdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data
                },
                success: function(d) {
                    toastr.success('Options answer updated');
                }
            });
        }

        $(document).on('blur', '.short_quiz_ans', function() {
            var id = $(this).data('id');
            var data = $(this).text();
            console.log(data);
            quizShortUpdate(id, data);
        });

        function quizShortUpdate(id, data) {
            $.ajax({
                url: '/teacher/quizShortUpdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data
                },
                success: function(d) {
                    toastr.success('Short answer updated');
                }
            });
        }



        function openQuiz(id, sec, has) {
            $('#startQuizzlist-' + id).slideToggle();
            var ms = sec * 1000;
            if (has == 0) {
                quizTimer(id, ms);
            }
        }

        $(document).on('click', '#timeSet', function() {
            $(this).css('display', 'none');
            $('.timer1').css('display', 'block');
        });

        $(document).on('click', '#timeSet2', function() {
            $(this).css('display', 'none');
            $('.timer2').css('display', 'block');
        });

        function quizOptionsel(id, option, has) {
            //$('#startQuizzlist-'+id).slideToggle();
            if (has == 1) {
                return null;
            }
            $('.answer-hover').removeClass('sel_ans');
            $('.answer-checkmark').css('visibility', 'hidden');
            if (option == 1) {
                $('.op1').addClass('sel_ans');
                $('.ans1').css('visibility', 'visible');
                quizAns(id, 1, 1);
            }
            if (option == 2) {
                $('.op2').addClass('sel_ans');
                $('.ans2').css('visibility', 'visible');
                quizAns(id, 2, 2);
            }
            if (option == 3) {
                $('.op3').addClass('sel_ans');
                $('.ans3').css('visibility', 'visible');
                quizAns(id, 3, 3);
            }
            if (option == 4) {
                $('.op4').addClass('sel_ans');
                $('.ans4').css('visibility', 'visible');
                quizAns(id, 4, 4);
            }
        }

        function pollOptionsel(id, option, has) {
            //$('#startQuizzlist-'+id).slideToggle();
            if (has == 1) {
                return null;
            }
            $('.answer-hover').removeClass('sel_ans');
            $('.answer-checkmark').css('visibility', 'hidden');
            if (option == 1) {
                $('.op1').addClass('sel_ans');
                $('.ans1').css('visibility', 'visible');
                quizAns(id, 1, 1, 2);
            }
            if (option == 2) {
                $('.op2').addClass('sel_ans');
                $('.ans2').css('visibility', 'visible');
                quizAns(id, 2, 2, 2);
            }
            if (option == 3) {
                $('.op3').addClass('sel_ans');
                $('.ans3').css('visibility', 'visible');
                quizAns(id, 3, 3, 2);
            }
            if (option == 4) {
                $('.op4').addClass('sel_ans');
                $('.ans4').css('visibility', 'visible');
                quizAns(id, 4, 4, 2);
            }
        }

        function shortSub(id) {
            var ans = $('#quiz_short-' + id).val();
            quizAns(id, 1, ans);
        }

        function quizTimer(id, sec) {
            const currentTime = new Date().getTime();
            const countdownDate = currentTime + sec;

            const timer = setInterval(function() {
                const now = new Date().getTime();
                const distance = countdownDate - now;

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById('timer').innerHTML = hours + 'h ' + minutes + 'm ' + seconds +
                    's ';

                // If the countdown is finished, clear the timer
                if (distance < 0) {
                    clearInterval(timer);
                    document.getElementById('timer').innerHTML = 'Time Up';
                }
            }, 1000);
        }

        function quizAns(id, ans, text, type = 1) {
            $.ajax({
                url: '/teacher/space_quiz_ans',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    ans,
                    text,
                    type
                },
                success: function() {
                    //$('#startQuizzlist-'+id).slideToggle();
                    loadPost();
                }
            });
        }


        function quizType(type) {
            $('#quiz_type').val(type);
            if (type == 1) {
                $('.quiz_type1').addClass('active-catagory');
                $('.quiz_type1').removeClass('deactive-catagory');
                $('.quiz_type2').addClass('deactive-catagory');
                $('.quiz_type2').removeClass('active-catagory');
                $('.question-and-answer').css('display', 'block');
                $('.fill_ans').css('display', 'none');
                $('#fill_ans').attr('required', false);
                $('.ans-check').attr('required', true);
                $('#option_a').attr('required', true);
                $('#option_b').attr('required', true);
            } else {
                $('.quiz_type2').addClass('active-catagory');
                $('.quiz_type2').removeClass('deactive-catagory');
                $('.quiz_type1').addClass('deactive-catagory');
                $('.quiz_type1').removeClass('active-catagory');
                $('.question-and-answer').css('display', 'none');
                $('.fill_ans').css('display', 'block');
                $('#fill_ans').attr('required', true);
                $('.ans-check').attr('required', false);
                $('#option_a').attr('required', false);
                $('#option_b').attr('required', false);
            }
        }


        function toggleCheck(clickedCheckbox) {
            // $('.ans-check').click(function() {
            //     $('.ans-check').not(this).prop('checked', false);
            // });

            //$('#'+clickedCheckbox).attr('checked', true);
        }



        function limitString(str, maxLength) {
            if (str.length > maxLength) {
                return str.slice(0, maxLength); // Trim the string to the specified length
            } else {
                return str; // Return the original string if it's within the limit
            }
        }
    </script>
</body>

</html>
