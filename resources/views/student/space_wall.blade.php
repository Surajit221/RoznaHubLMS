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
    <title>Wall space</title>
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
        .question {
            text-transform: none;
        }
        .song-description-title{
            font-size: 1em;
        }
    </style>
</head>

<body>
    <div class="rozna-space-wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="row">
                    <div class="col-md-2" id="topbar">
                        {{-- <div class="test-user-interface" style="background-color: #203864; color: #fff"> --}}
                        <!-- header start -->
                        <div class="test-user-header">
                            <div class="test-user-head-left">
                                <a class="user-interface-home" href="/student/rozna_space">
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
                            <div class="postbtn" style="<?php if ($data->post == 0) {
                                echo 'display: none';
                            } ?>">
                                <button>Post</button>
                            </div>
                            <!-- user description area end -->

                            <!-- student invitation area start -->
                            <div class="guest-invitation" onclick="copylink()">

                                <span class="invitation-content">Student Invitation</span>
                                <a class="invitation-send" href="#">
                                    <img src="{{ url('assets/images/rozna-space-page-two/share.svg') }}"
                                        alt="share">
                                </a>
                            </div>
                            <div class="guest-invitation" id="invitation2" data-bs-toggle="modal"
                                data-bs-target="#invite_modal" onclick="qrGen()">
                                <span class="g-invitation-content">Guest Invitation</span>
                                <a class="invitation-send" href="#">
                                    <img src="{{ url('assets/images/rozna-space-page-two/user-add.svg') }}"
                                        alt="share">
                                </a>
                            </div>
                            <div class="space-report">
                                <span class="g-invitation-content">Space Report</span>
                                <a class="invitation-send" href="/student/space_report/{{ $data->id }}"
                                    target="_blank">
                                    <img src="{{ url('assets/images/rozna-space-page-two/report.svg') }}"
                                        alt="share">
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
                        {{-- <div class="wall-space-hero-area"> --}}
                        <div class="wall-space-hero-left" id="post_list">

                        </div>

                        <div class="wall-space-hero-right create" style="<?php if ($data->post == 0) {
                            echo 'display: none';
                        } ?>">
                            <!-- write a post area start-->
                            <div class="write-post-area">
                                <div class="write-post-main-area">
                                    <div class="write-post-head">
                                        <i class="fa-solid fa-plus post-plus"></i>
                                        <i class="fa-solid fa-minus post-minus"></i>
                                    </div>
                                    <div class="write-post-content-area">
                                        <form id="post_form">
                                            @csrf
                                            <input type="hidden" name="sid" value="{{ $data->id }}">
                                            {{-- <input type="hidden" name="cid" value="{{ $data->cid }}"> --}}
                                            <input type="hidden" name="image" id="post_image">
                                            <input type="hidden" name="type" value="0" id="post_type">
                                            <span>Enter Title</span>
                                            <input type="text" name="subject" placeholder="Title"
                                                class="post-title-input" required>
                                            <div id="attach_file">
                                                {{-- <iframe width="100%" height="150"
                                                    src="https://www.youtube.com/embed/dNZr051fb-U"
                                                    title="YouTube video player" frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen=""></iframe> --}}
                                            </div>
                                            <span>Upload File</span>
                                            <div class="upload-and-search-btn">
                                                <button type="button" id="post_file"> <i
                                                        class="fa-solid fa-arrow-up-from-bracket icon-margin-right"></i>Upload
                                                    Image</button>
                                                <button type="button" id="post_search" data-bs-toggle="modal"
                                                    data-bs-target="#image_search"><i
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
                            </div>
                            <!-- write a post area end-->
                        </div>
                    </div>
                    {{-- </div> --}}

                </div>
            </div>
        </div>
    </div>

    <div class="overlay" id="overlay" style="<?php if ($data->activity == 0) {
        echo 'display: none';
    } ?>">
        <div class="overlay-content">
            <div class="overlay-content">
                <button id="setDataButton" style="display: none">Set Data</button>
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
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="rozna-space-invitation-area ">
        <div class="rozna-space-invitation-main-area">
            <div class="day-and-week-header">
                <div class="day-and-week-header-left">
                    <span class="addday-cross-area" id="invitationClose"><img
                            src="{{ url('assets/images/create-cource/cross.svg') }}" alt=""></span>
                    <span class="post-add-header">Invitation</span>
                </div>

            </div>

            <div class="qr-code" id="invite_img">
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
                <button onclick="copyLink2()"><span>Copy Link</span>
                    <img src="{{ url('assets/images/rozna-space-page-four/copy.svg') }}" alt="">
                </button>
                {{-- <button>Adaptive Mode</button>
                <button>Normal Mode</button> --}}
            </div>
            <button class="qr-code-download" onclick="qrGen(1)">
                Download QR Code
            </button>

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
                    <form class="form-horizontal" method="POST" action="/student/post_update"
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
        var post_edit = false;
        let YourEditor;
        ClassicEditor
            .create(document.querySelector('#post_desc2'))
            .then(editor => {
                window.editor = editor;
                YourEditor = editor;
            });

        $(document).on('click', '.post_ed', function() {
            post_edit = true;
            var id = $(this).data('id');
            var sub = $(this).data('sub');
            var desc = $(this).data('desc');
            var img = $(this).data('img');
            var video = $(this).data('video');
            $('#post_id').val(id);
            $('#post_sub').val(sub);
            $('#content_edit_post').html('');
            var btns = '<div class="upload-and-search-btn img_search mt-3" style="display: block;">' +
                '<button type="button" id="post_file"> <i class="fa-solid fa-arrow-up-from-bracket icon-margin-right"></i>Upload Image</button>' +
                '<button type="button" id="post_search" ><i class="fa-solid fa-magnifying-glass icon-margin-right"></i>Search Image</button>' +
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

        $(document).on('click', '#post_search', function() {
            $('#image_search').modal('toggle');
        });

        function attchDel3() {
            $('#post_content').val('remove');
            $('#content_edit_post').html('');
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
                        url: '/student/post_del',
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
                url: '/student/space_update',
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
                url: '/student/space_post_color',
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

        $(document).on('submit', '#post_form', function(e) {
            e.preventDefault();
            //$('.course_submit').attr('disabled', 'disabled');
            var formData = new FormData(this);
            $.ajax({
                url: '/student/new_post',
                method: 'post',
                data: formData,
                async: false,
                cache: false,
                contentType: false,
                enctype: 'multipart/form-data',
                processData: false,
                success: function(res) {
                    console.log(res);
                    loadPost();
                    $('#post_form_reset').click();
                    $('#attach_file').html('');
                    $('#setDataButton').click();
                }
            });
        });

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
                    console.log(res);
                    if (post_edit) {
                        $('#content_edit_post').html('<img src="{{ env('APP_URL') }}' + res +
                            '">');
                        $('#post_content').val('{{ env('APP_URL') }}' + res);
                    } else {
                        $('#post_image').val('{{ env('APP_URL') }}' + res);
                        var img = '<img src="{{ env('APP_URL') }}' + res + '" style="height: 150px">';
                        $('#attach_file').html(img);
                    }
                }
            });
        });

        $(document).on('click', '.media-item', function() {
            $('#image_search_close').click();
            var res = $(this).data('src');
            if (post_edit) {
                $('#content_edit_post').html('<img src="' + res + '">');
                $('#post_content').val(res);
            } else {
                $('#post_image').val(res);
                var img = '<img src="' + res + '" style="height: 150px">';
                $('#attach_file').html(img);
            }
        });

        $(document).on('click', '#post_file', function() {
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
                        url: '/student/del_comment',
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
                        url: '/student/space_clear',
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
                url: '/student/update_comment',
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
                    url: '/student/add_comment',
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
                url: '/student/add_like',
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
                url: '/student/load_post',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    load: load
                },
                dataType: 'text',
                success: function(data) {
                    console.log(data);
                    $('#post_list').html(data);
                    var myDiv = document.getElementById("myDiv");
                    myDiv.scrollTop = myDiv.scrollHeight;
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
</body>

</html>
