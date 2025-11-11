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

    <link href="
    https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.css
    " rel="stylesheet">
    <title>Space</title>
    <style>
        .test-user-interface{
            background:  {{ $space_data->slidebar }};
            color: {{ $space_data->slidebar_font }}
        }
        .test-user-interface button{
            color: {{ $space_data->slidebar_font }}
        }
        .user-interface-heading{
            color: {{ $space_data->slidebar_font }}
        }

        .post-section {
            background: url("{{ $space_data->background }}") no-repeat fixed 0 0 / 100% 100%;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            height: auto;
        }
        .post-show-btn{
            display:block;
        }
        .post-hide-btn{
            display:none;
        }
        .review input{
            border:none;
            outline:none;
        }
        .star-btn.active svg{
            color: #ff9c1a !important;
        }
        .wall-space-hero-right-hide{
            display:none;
        }
        .wall-space-hero-right-show{
            display:block;
        }
        #post_image{
            display:none;
        }
        #post_image_label{
            cursor: pointer;
        }
        .post-input-group{
            position: relative;
        }
        .upload-and-search-btn{
            position: relative;
        }
        .post-paragaraph-area{
            position: relative;
        }
        .invalid{
            border:1px solid #f00;
        }
        .input_error{
            position: absolute;
            left:0;
            bottom: 0px;
            color: #f00;
            font-weight:600;
            font-size:14px;
        }
        .comment_input_error{
            position: absolute;
            left:15;
            bottom: -10px;
            color: #f00;
            font-weight:600;
            font-size:14px;
        }
        .upload-and-search-btn .input_error{
            bottom: -20px;
        }

        .hero-listen-content-btn{
            position: relative;
        }
        .edit-delete-content {
            display: none;
            position: absolute;
            top:10px;
            right:35px;
            background-color: #f1f1f1;
            min-width: 160px;
            overflow: auto;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .edit-delete-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .hero-listen-content-btn a:hover {background-color: #ddd;}
        .usertwo-images{
            position: relative;
        }
        .comment-edit-delete-content {
            display: none;
            position: absolute;
            top:10px;
            right:15px;
            background-color: #f1f1f1;
            min-width: 160px;
            overflow: auto;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .comment-edit-delete-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .usertwo-images a:hover {background-color: #ddd;}

        .show {display: block;}

        .fa-trash{
            color: red;
        }
        .content-title-area{
            position: relative;
        }
        .invalid-message{
            position: absolute;
            bottom:-40px;
            left:0;
            color: #f00;
            font-weight:bold;
        }
        .invalid-message.content_title_error_message{
            bottom:-18px;
        }
        .ppt-content-area{
            position: relative;
        }
        .ppt-content-title{
            position: relative;
        }
        .content_post_title_message{
            bottom:0;
        }
        .more_comment_hide{
            display:none;
        }
        .show_more_comment_btn, .less_more_comment_btn{
            background: #ccc;
            width: 90px;
            text-align:center;
            margin:auto;
            font-size:13px;
            font-weight:bold;
            padding:5px;
            color: #000;
            border-radius:5px;
        }
        .hide_show_more_button, .hide_less_more_button{
            display:none;
        }
        .post-comments{
            height:70px;
            overflow-y:auto;
        }
        .search_video_result{
            display:flex;
            justify-content:flex-start;
            align-items:center;
            flex-wrap:wrap;
            gap: 10px;
        }
        .search_video_item{
            width: 220px;
            height: 170px;
            cursor:pointer;
        }
        .load_more {
            text-align: center;
            margin-top: 20px
        }
        .load_more_btn, .load_more_btn2 {
            background: #1a1352;
            color: #fff;
            padding: 6px 10px;
            border-radius: 7px;
            display:none;
        }
        .load_more_btn:hover{

        }
        .full_page_overlay, .full_page_overlay2{
            position: fixed;
            width:100%;
            height:100%;
            background:#706f6f54;
            top:0;
            left:0;
            z-index: 9999;
            display: none;
        }
        .full_page_overlay div{
            position: fixed;
            top:50%;
            left: 50%;
        }
        .video_item{
            width: 49%;
        }
        .video_title, .video_title2{
            background: #3d27b7;
            color: #fff;
            padding: 11px 8px;
            margin-top: -7px;
            cursor: pointer;
        }
        .video_title:hover, .video_title2:hover{
            background:#1c0985;
        }
        .wall-space-hero-left {
            min-height: 0;
            height: auto;
        }

        #newPostModal{
            width:40%;
            height:500px;
            position:fixed;
            top:50%;
            left:50%;
            transform: translate(-50%, -50%);
            background: #fff;
            z-index:9999;
            border-radius:5px;
            display:none;
        }
        .newPostModalHeader{
            display:flex;
            justify-content:space-between;
            padding:10px 15px;
            border-bottom: 1px solid #ccc;
        }
        .newPostTitle{
            font-size: 22px;
        }
        .newPostClose{
            font-size: 20px;
            cursor:pointer;
        }
        .newPostBody{
            padding:10px;
            height:360px;
            overflow-y:auto;
        }
        .newPostModalFooter{
            width:100%;
            height:60px;
            border-top: 1px solid #ccc;
            padding:0px 15px;
        }

        #newPollModal {
            width: 60%;
            height: 430px;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            z-index: 9999;
            border-radius: 5px;
            display: none;
        }
        .newPollModalHeader{
            display:flex;
            justify-content:space-between;
            padding:10px 15px;
            border-bottom: 1px solid #ccc;
        }
        .newPollTitle{
            font-size: 22px;
        }
        .newPollClose{
            font-size: 20px;
            cursor:pointer;
        }
        .newPollBody {
            padding: 10px;
            height: 295px;
            overflow-y: auto;
        }
        .newPollModalFooter{
            width:100%;
            height:60px;
            border-top: 1px solid #ccc;
            padding:0px 15px;
        }

        #newQuizModal{
            width:50%;
            height:530px;
            position:fixed;
            top:50%;
            left:50%;
            transform: translate(-50%, -50%);
            background: #fff;
            z-index:9999;
            border-radius:5px;
            display:none;
        }
        .newQuizModalHeader{
            display:flex;
            justify-content:space-between;
            padding:10px 15px;
            border-bottom: 1px solid #ccc;
        }
        .newQuizTitle{
            font-size: 22px;
        }
        .newQuizClose{
            font-size: 20px;
            cursor:pointer;
        }
        .newQuizBody{
            padding:10px;
            height:400px;
            overflow-y:auto;
        }
        .newQuizModalFooter{
            width:100%;
            height:60px;
            border-top: 1px solid #ccc;
            padding:0px 15px;
        }

        #postContentModal{
            width:90%;
            height:500px;
            position:fixed;
            top:50%;
            left:50%;
            transform: translate(-50%, -50%);
            background: #fff;
            z-index:9999;
            border-radius:5px;
            display:none;
        }
        .postContentModalHeader{
            display:flex;
            justify-content:space-between;
            padding:10px 15px;
            border-bottom: 1px solid #ccc;
        }
        .contentTitle{
            font-size: 22px;
        }
        .contentClose{
            font-size: 20px;
            cursor:pointer;
        }
        .postContentBody{
            padding:10px;
        }
        .search_box{
            margin:10px;
            display:flex;
        }
        .search_box input{
            border:1px solid #ccc;
            padding:10px;
            width:50%;
        }
        .post-content-search-btn{
            margin-left: 30px;
            background: #3b61e9;
            padding: 10px 30px;
            color: #fff;
            font-size: 17px;
            font-weight: bold;
            border-radius: 5px;
        }
        .tab-body-inner{
            width:100%;
            height:260px;
            padding:10px;
            overflow-y:auto;
        }
        #post_content_image_result{
            display:flex;
            justify-content:flex-start;
            align-items:center;
            flex-wrap:wrap;
            gap: 10px;
        }

        .search_content_image_result{
            display:flex;
            justify-content:flex-start;
            align-items:center;
            flex-wrap:wrap;
            gap: 10px;
        }

        .search_image_item{
            width: 220px;
            height: 160px;
            cursor: pointer;
            cursor:pointer;
        }
        .search_image_item img{
            width:100%;
            height:100%;
            object-fit:cover;
            border-radius:10px;
        }
        .load_more {
            text-align: center;
            margin-top: 20px
        }
        .load_more_btn {
            background: #1a1352;
            color: #fff;
            padding: 6px 10px;
            border-radius: 7px;
            display:none;
        }
        #post_content_video_result{
            display:flex;
            justify-content:flex-start;
            align-items:center;
            flex-wrap:wrap;
            gap: 10px;
        }

        .poll.active{
            background-color: #dce3ed;
        }
        .poll_question_remove_btn{
            cursor:pointer;
        }
        .poll_question_remove_btn:hover{
            color:#000;
        }
        .quiz_question_remove_btn{
            cursor:pointer;
        }
        .quiz_question_remove_btn:hover{
            color:#000;
        }

        /* Add your custom styles here */

    .set-time-popup {
      display: none;
      /* Add your styles for the popup */
    }

    .time-select {
      cursor: pointer;
      /* Add your styles for each time-select element */
    }

    .time-selected {
      color: blue; /* Change the color to indicate selection */
    }
    .time-box {
    	height: 200px;
    	overflow: scroll;
    	display: flex;
    	justify-content: flex-start;
    	align-items: flex-start;
    	/* flex-direction: column; */
    	width: 170px;
        overflow-x: hidden;
    }
    .time-box {

      width: 170px;
      height: 250px;

      overflow-y: scroll; /* Add the ability to scroll */
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .time-box::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE, Edge and Firefox */
    .time-box {
      -ms-overflow-style: none;  /* IE and Edge */
      scrollbar-width: none;  /* Firefox */
    }
    #hourSelect {
    	display: flex;
    	justify-content: flex-start;
    	align-items: flex-start;
    	flex-direction: column;
    }
    #minuteSelect {
    	display: flex;
    	justify-content: flex-start;
    	align-items: flex-start;
    	flex-direction: column;
    }
    #secondSelect {
    	display: flex;
    	justify-content: flex-start;
    	align-items: flex-start;
    	flex-direction: column;

    }
    .time-select {
        border: none;
    }
    .question-area{
        display:none;
    }
    .poll-area{
        display:none;
    }
    .guest-invite-qr-code{
        width: 100%;
        height: 100%;
    }
    .qr_code_overlay{
        text-align:center;
    }
    </style>
</head>

<body>
    <div class="full_page_overlay2"></div>
    <div class="full_page_overlay">
        <div class="spinner-border text-dark" style="width: 3rem; height: 3rem;" role="status"><span class="visually-hidden">Loading...</span></div>
    </div>

    <!-- Add New Poll Modal -->
    <div id="newPollModal">
        <div class="newPollModalHeader">
            <div class="newPollTitle">
                Add New Poll Question
            </div>
            <div class="newPollClose">
                <i class="fa-solid fa-xmark"></i>
            </div>
        </div>
        <div class="newPollBody">
            <label>Poll Question</label>
            <textarea id="newPollQuestion" placeholder="Poll question here..." class="form-control"></textarea>
            <div class="form-group">
                <label>A</label>
                <textarea id="newPollA" placeholder="A here..." class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>B</label>
                <textarea id="newPollB" placeholder="B here..." class="form-control"></textarea>
            </div>
        </div>
        <div class="newPollModalFooter">
            <div class="write-post-btn-area">
                <button id="savePoll" class="write-post-btn">Save</button>
            </div>
        </div>
    </div>

    <!-- Add New Quiz Modal -->
    <div id="newQuizModal">
        <div class="newQuizModalHeader">
            <div class="newPollTitle">
                Add New Quiz Question
            </div>
            <div class="newQuizClose">
                <i class="fa-solid fa-xmark"></i>
            </div>
        </div>
        <div class="newQuizBody">
            <div class="form-group">
                <label>Quiz Question</label>
                <textarea id="newQuizQuestion" placeholder="Quiz question here..." class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>A</label>
                <textarea id="newQuizA" placeholder="A here..." class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>B</label>
                <textarea id="newQuizB" placeholder="B here..." class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>C</label>
                <textarea id="newQuizC" placeholder="C here..." class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>D</label>
                <textarea id="newQuizD" placeholder="D here..." class="form-control"></textarea>
            </div>
        </div>
        <div class="newQuizModalFooter">
            <div class="write-post-btn-area">
                <button id="saveQuiz" class="write-post-btn">Save</button>
            </div>
        </div>
    </div>

    <!-- Add New Post Modal -->
    <div id="newPostModal">
        <div class="newPostModalHeader">
            <div class="newPostTitle">
                Add New Post
            </div>
            <div class="newPostClose">
                <i class="fa-solid fa-xmark"></i>
            </div>
        </div>
        <div class="newPostBody">
            <div class="write-post-space-content-area">
                <input type="hidden" id="space_id" name="space_id" value="{{ $space_data->id }}">
                <input type="hidden" id="content_id" name="content_id">
                <div class="post-input-group">
                    <span>Enter Title</span>
                    <input type="text" id="post_title" name="post_title" placeholder="Title" class="post-title-input post-input">
                    <span class="invalid-message content_post_title_message input_error post_title_error_message"></span>
                </div>
                <span>Upload File</span>
                <div class="upload-and-search-btn">
                    <input type="file" name="post_image" id="post_image" accept="image/png, image/gif, image/jpeg">
                    <label for="post_image" id="post_image_label"><i class="fa-solid fa-arrow-up-from-bracket icon-margin-right"></i>Upload File</label>
                    <button type="button" id="search_content_btn"><i class="fa-solid fa-magnifying-glass icon-margin-right"></i>Search Content</button>
                    <span class="invalid-message input_error post_image_error_message"></span>
                    <input type="hidden" id="content_type" />
                    <input type="hidden" id="api_link" />
                    <span class="invalid-message input_error post_api_link_error_message"></span>
                </div>
                <div class="post-paragaraph-area post-write-area">
                    <div class="paragaraph-btn-section">
                        <div class="post-design-btn">
                            <button class="paragraph write-post-paragaraph">
                                <span>Paragraph</span> <img src="{{ URL::asset('assets/images/rozna-space-page-four/eva_arrow-down-fill.svg') }}" alt="">
                            </button>
                        </div>
                        <div class="post-design-btn writh-post-btn">
                            <button id="bold" class="paragraph-style-btn opiton-button-format">
                                <img src="{{ URL::asset('assets/images/rozna-space-page-four/bold.svg') }}" alt="">
                            </button>
                            <button id="itallic" class="paragraph-style-btn opiton-button-format">
                                <img src="{{ URL::asset('assets/images/rozna-space-page-four/italic.svg') }}" alt="">
                            </button>
                        </div>
                    </div>
                    <textarea name="post_description" class="post-input" id="textArea" cols="30" rows="2" placeholder="Write About Post..."></textarea>
                    <span class="invalid-message content_post_title_message input_error textArea_error_message"></span>
                </div>
            </div>
        </div>
        <div class="newPostModalFooter">
            <div class="write-post-btn-area">
                <button id="addPost" class="write-post-btn">Post</button>
            </div>
        </div>
    </div>
    <!-- Post content Modal -->
    <div id="postContentModal">
        <div class="postContentModalHeader">
            <div class="contentTitle">
                Post Content
            </div>
            <div class="contentClose">
                <i class="fa-solid fa-xmark"></i>
            </div>
        </div>
        <div class="postContentBody">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="image-tab" data-bs-toggle="tab" data-bs-target="#image" type="button" role="tab" aria-controls="image" aria-selected="true">Image</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="video-tab" data-bs-toggle="tab" data-bs-target="#video" type="button" role="tab" aria-controls="video" aria-selected="false">Video</button>
              </li>
            </ul>
            <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade show active" id="image" role="tabpanel" aria-labelledby="image-tab">
                    <div class="search_box">
                        <input type="text" class="search_post_content_input" autocomplete="off" placeholder="Search image..." id="search_post_content_image"/>
                        <button class="post-content-search-btn" id="post-content-image-search-btn" onclick="search_image_api()">Search</button>
                    </div>
                    <div class="tab-body-inner" id="post_content_image_result"></div>
                    <input type="hidden" id="query_hit"/>
                    <input type="hidden" id="total_hits"/>
                    <input type="hidden" id="show_hits"/>
                    <input type="hidden" id="page_number"/>
                    <div class="load_more"><button class="load_more_btn" onclick="search_image_api()">Load more</button></div>
              </div>
              <div class="tab-pane fade" id="video" role="tabpanel" aria-labelledby="video-tab">
                    <div class="search_box">
                        <input type="text" class="search_post_content_input" autocomplete="off" placeholder="Search video..." id="search_post_content_video"/>
                        <button class="post-content-search-btn" id="post-content-video-search-btn" onclick="search_video_api()">Search</button>
                    </div>
                    <div class="tab-body-inner" id="post_content_video_result">

                    </div>
              </div>
            </div>
        </div>
    </div>
    <div class="overlay" id="overlay"></div>
    <div class="rozna-space-wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="row">
                    <div class="col-xl-4 col-md-4 col-12 setting-profile" style="margin: 0; padding: 0;">
                        <div class="testing-interface">
                            <!-- header start -->
                            <div class="page-back-arrow">
                                <a href="javascript:void(0)" class="back-arrow-link" id="back-button"><img src="{{ URL::asset('assets/images/create-cource/arrow-left-long.svg') }}" alt=""></a>
                            </div>
                            <span class="testing-title">
                                Title
                            </span>
                            <br>
                            <span class="title-name">
                                Testing
                            </span>
                            <div class="testing-description-area">
                                <span class="testing-description-head">
                                    Description
                                </span>
                                <br>
                                <span class="testing-description">
                                    Let’s study stream 1 guys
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
                                            <input type="checkbox" class="like_checkbox" id="like_checkbox-{{ $space_data->id }}" @if($space_data->like_btn == 0) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Rating</span>
                                    <button class="setting-status of-color">
                                        <label class="switch">
                                            <input type="checkbox" class="rating_checkbox" id="rating_checkbox-{{ $space_data->id }}" @if($space_data->rating == 0) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Score</span>
                                    <button class="setting-status on-color">
                                        <label class="switch">
                                            <input type="checkbox" class="score_checkbox" id="score_checkbox-{{ $space_data->id }}" @if($space_data->score == 0) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Comment</span>
                                    <button class="setting-status of-color">
                                        <label class="switch">
                                            <input type="checkbox" class="comment_checkbox" id="comment_checkbox-{{ $space_data->id }}" @if($space_data->comment == 0) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Post</span>
                                    <button class="setting-status on-color">
                                        <label class="switch">
                                            <input type="checkbox" class="post_checkbox" id="post_checkbox-{{ $space_data->id }}" @if($space_data->post == 0) checked @endif>
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Hide Username</span>
                                    <button class="setting-status">
                                        <label class="switch">
                                            <input type="checkbox" checked="false">
                                            <small></small>
                                        </label>
                                    </button>
                                </div>
                                <div class="setting-item">
                                    <span class="setting-item-name">Lock Activity</span>
                                    <button class="setting-status">
                                        <label class="switch">
                                            <input type="checkbox" checked="false">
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
                                        <img src="{{ URL::asset('assets/images/rozna-space-page-two/wallpaper.svg') }}" alt="image">
                                        <img src="{{ URL::asset('assets/images/rozna-space-page-two/edit.svg') }}" alt="image">
                                    </button>
                                </div>
                                <div class="wallpaper">
                                    <span>Side Panel Color</span>
                                    <button class="wallpaper-img">
                                        <input class="side-pannel-color sidebar_color" type="color" name="" id="sidebar_color-{{ $space_data->id }}" value="{{ $space_data->slidebar }}">
                                    </button>
                                </div>
                                <div class="wallpaper">
                                    <span>Font Color</span>
                                    <button class="wallpaper-img">
                                        <input class="side-pannel-color sidebar_font_color" type="color" name="" id="sidebar_font_color-{{ $space_data->id }}" value="{{ $space_data->slidebar_font }}">
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="test-user-interface">
                            <!-- header start -->
                            <div class="test-user-header">
                                <div class="test-user-head-left">
                                    <a class="user-interface-home" href="{{url('teacher/rozna_space')}}">
                                        <img src="{{ URL::asset('assets/images/rozna-space-page-two/home.svg') }}" alt="home">
                                    </a>
                                    <span class="user-interface-heading">Rozna Hub</span>
                                </div>
                                <div class="test-user-head-right">
                                    <button class="user-interface-setting" id="setting-icon">
                                        <img src="{{ URL::asset('assets/images/rozna-space-page-two/setting.svg') }}" alt="setting">
                                    </button>
                                </div>
                            </div>
                            <!-- header end -->
                            <!-- user area start -->
                            <div class="test-user-profile">
                                <span class="test-user-profile-photo">
                                    @php
                                        $user_name = Auth::user()->name;
                                    @endphp
                                    {{ substr($user_name, 0, 1) }}
                                </span>
                                <span class="test-user-profile-name">
                                    {{ $user_name }}
                                </span>
                            </div>
                            <!-- user area end -->
                            <!-- user description area start -->
                            <div class="user-description">
                                <h1>Description</h1>
                                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed di</p>
                            </div>
                            @php
                                if($space_data->post == 1){
                                    $post_btn_show_hide = "post-show-btn";
                                    $post_area_show_hide = "wall-space-hero-right-show";
                                }else{
                                    $post_btn_show_hide = "post-hide-btn";
                                    $post_area_show_hide = "wall-space-hero-right-hide";
                                }
                            @endphp
                            <div class="postbtn">
                                <button class="addContent">Add</button>
                            </div>
                            <!-- user description area end -->
                            <!-- student invitation area start -->
                            <div class="student-invitation">
                                <span class="invitation-content">Student Invitation</span>
                                <a class="invitation-send" href="#">
                                    <img src="{{ URL::asset('assets/images/rozna-space-page-two/share.svg') }}" alt="share">
                                </a>
                            </div>
                            <div class="guest-invitation">
                                <span class="g-invitation-content">Guest Invitation</span>
                                <a class="invitation-send" onclick="generateQRCode({{$space_id}})" href="javascript:void(0)" data-bs-toggle="modal" class="guestInvite" data-bs-target="#staticGuestInviteBackdrop">
                                    <img src="{{ URL::asset('assets/images/rozna-space-page-two/user-add.svg') }}" alt="share">
                                </a>
                            </div>
                            <div class="space-report">
                                <span class="g-invitation-content">Space Report</span>
                                <a class="invitation-send" href="#">
                                    <img src="{{ URL::asset('assets/images/rozna-space-page-two/report.svg') }}" alt="share">
                                </a>
                            </div>
                            <div class="group-member">
                                <div class="member-image">
                                    <span class="member"><img src="{{ URL::asset('assets/images/rozna-space-page-two/member-one.svg') }}" alt=""></span>
                                    <span class="member"><img src="{{ URL::asset('assets/images/rozna-space-page-two/member-two.svg') }}" alt=""></span>
                                    <span class="member"><img src="{{ URL::asset('assets/images/rozna-space-page-two/member-three.svg') }}" alt=""></span>
                                    <span class="member"><img src="{{ URL::asset('assets/images/rozna-space-page-two/member-four.svg') }}" alt=""></span>
                                    <span class="extra">35+</span>
                                </div>
                                <button>See all</button>
                            </div>
                            <div class="space-clear">
                                <button class="space-delete" onclick="clear_space({{$space_id}})">Clear Space
                                    <span><img src="{{ URL::asset('assets/images/rozna-space-page-two/delete.svg') }}" alt="share"></span>
                                </button>
                            </div>
                            <!-- student invitation area end -->
                        </div>
                    </div>
                    <div class=" post-section col-xl-8 col-md-8 col-12">
                        <div class="set-wallpaper-box">
                            <div class="wallpaper-heading-area">
                                <h1 class="heading-text">Background Image</h1>
                                <p class="close" id="close-wallpaer">x</p>
                            </div>
                            <div class="wallpaper-item-area">
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://images.unsplash.com/photo-1553095066-5014bc7b7f2d?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8d2FsbCUyMGJhY2tncm91bmR8ZW58MHx8MHx8&w=1000&q=80" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7PwXiMP9m5ysqZWV15zZSGHOwMC0XA_Fkmw&usqp=CAU" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvDuTvWHQuZaVD9WezOBH1LUFE3w0Z-2weJQ&usqp=CAU" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://cdn.pixabay.com/photo/2016/06/02/02/33/triangles-1430105__480.png') }}" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg_(1).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg_(2).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (3).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (4).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (5).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (6).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (7).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (8).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (9).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (10).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (11).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (12).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (13).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (14).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (15).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (16).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (17).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (18).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (19).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (20).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (21).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (22).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (23).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (24).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (25).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (26).jpeg" alt="wallpaper">
                                </div>
                                <div class="wallpaper-item">
                                    <img class="wallpaper-image" id="{{ $space_data->id }}" src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="wallpaper">
                                </div>
                            </div>
                        </div>

                        <!-- Start Space Content -->

                        <div class="content-space-guest-hero-area">
                            @php
                                if($space_data->post == 1){
                                    $post_btn_show_hide = "post-show-btn";
                                }else{
                                    $post_btn_show_hide = "post-hide-btn";
                                }
                                $content_id = '';

                                function post_time_ago($timestamp)
                                 {
                                      $time_ago = strtotime($timestamp);
                                      $current_time = time();
                                      $time_difference = $current_time - $time_ago;
                                      $seconds = $time_difference;
                                      $minutes      = round($seconds / 60 );           // value 60 is seconds
                                      $hours           = round($seconds / 3600);           //value 3600 is 60 minutes * 60 sec
                                      $days          = round($seconds / 86400);          //86400 = 24 * 60 * 60;
                                      $weeks          = round($seconds / 604800);          // 7*24*60*60;
                                      $months          = round($seconds / 2629440);     //((365+365+365+365+366)/5/12)*24*60*60
                                      $years          = round($seconds / 31553280);     //(365+365+365+365+366)/5 * 24 * 60 * 60
                                      if($seconds <= 60)
                                      {
                                     return "Just Now";
                                   }
                                      else if($minutes <=60)
                                      {
                                     if($minutes==1)
                                           {
                                       return "one minute ago";
                                     }
                                     else
                                           {
                                       return "$minutes minutes ago";
                                     }
                                   }
                                      else if($hours <=24)
                                      {
                                     if($hours==1)
                                           {
                                       return "an hour ago";
                                     }
                                           else
                                           {
                                       return "$hours hrs ago";
                                     }
                                   }
                                      else if($days <= 7)
                                      {
                                     if($days==1)
                                           {
                                       return "yesterday";
                                     }
                                           else
                                           {
                                       return "$days days ago";
                                     }
                                   }
                                      else if($weeks <= 4.3) //4.3 == 52/12
                                      {
                                     if($weeks==1)
                                           {
                                       return "a week ago";
                                     }
                                           else
                                           {
                                       return "$weeks weeks ago";
                                     }
                                   }
                                       else if($months <=12)
                                      {
                                     if($months==1)
                                           {
                                       return "a month ago";
                                     }
                                           else
                                           {
                                       return "$months months ago";
                                     }
                                   }
                                      else
                                      {
                                     if($years==1)
                                           {
                                       return "one year ago";
                                     }
                                           else
                                           {
                                       return "$years years ago";
                                     }
                                   }
                                 }
                            @endphp
                            <!-- first listen start -->
                            @foreach($space_content as $value)
                                @if($value->type == 4)
                                <!-- poll summary section start -->
                                <div class="content-guestlisten-song-area">
                                    <div class="listen-song-content">
                                        <div class="hero-listen-content-header">
                                            <div class="user-respons-and-question user-respons-and-question-responsive">
                                                <button data-content_id="user_response-{{$value->content_id}}" class="user-btn-responses user-respons-active user-btn-click">User Responses</button>
                                                <button data-content_id="question-{{$value->content_id}}" class="user-btn-quiz user-btn-click">Question</button>
                                                <button data-content_id="question_summary-{{$value->content_id}}" class="user-btn-poll-summery user-btn-click">Poll Summary</button>
                                            </div>
                                        </div>
                                        <!-- user respons section start -->
                                        <div class="content-guestlisten-song-area" id="user-response-area_{{$value->content_id}}">
                                            <div class="listen-song-content">
                                                <div class="hero-listen-content-header" style="justify-content: flex-end;">
                                                    <button class="hero-listen-content-btn text-right">
                                                        <img onclick="edit_delete_option({{ $value->content_id }})" class="edit_delete_button" src="{{ URL::asset('assets/images/content-guest/three-dot.svg') }}" alt="">
                                                        <div id="edit-delete-content_{{ $value->content_id }}" class="edit-delete-content">
                                                            <a href="javascript:void(0)" onclick="edit_content()"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>
                                                            <a href="javascript:void(0)" onclick="delete_content({{ $value->content_id }})"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                                                        </div>
                                                    </button>
                                                </div>
                                                <span class="people-participant">
                                                    <img src="{{ URL::asset('assets/images/content-guest/people.svg') }}" alt="people">
                                                    23 Participants
                                                </span>
                                                <!-- respons rate table start -->
                                                <div class="respons-table-head">
                                                    <div class="respons-table-columns">
                                                        <span>Name</span>
                                                    </div>
                                                    <div class="respons-table-columns">
                                                        <span>Response</span>
                                                    </div>
                                                    <div class="respons-table-columns">
                                                        <span>Score</span>
                                                    </div>
                                                </div>
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns">
                                                        <span>Five Fingers</span>
                                                    </div>
                                                    <div class="respons-table-data-columns like-dislike-progress-section">
                                                        <span class="like-dislik-progress"></span>
                                                        <span class="dislik-icon"><i class="fa-regular fa-thumbs-down white-color"></i></span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>0</span>
                                                    </div>
                                                </div>
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns">
                                                        <span>Dashing Dude</span>
                                                    </div>
                                                    <div class="respons-table-data-columns like-dislike-progress-section">
                                                        <span class="like-progress"></span>
                                                        <span class="like-icon"><i class="fa-regular fa-thumbs-up white-color"></i></span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>1</span>
                                                    </div>
                                                </div>
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns">
                                                        <span>Five Fingers</span>
                                                    </div>
                                                    <div class="respons-table-data-columns like-dislike-progress-section">
                                                        <span class="like-dislik-progress"></span>
                                                        <span class="dislik-icon"><i class="fa-regular fa-thumbs-down white-color"></i></span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>0</span>
                                                    </div>
                                                </div>
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns">
                                                        <span>Dashing Dude</span>
                                                    </div>
                                                    <div class="respons-table-data-columns like-dislike-progress-section">
                                                        <span class="no-react-progress"></span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>0</span>
                                                    </div>
                                                </div>
                                                <!-- respons rate table end -->
                                            </div>
                                        </div>
                                        <!-- user respons section end-->
                                        <!-- Question -->
                                        <div class="question-and-answer question-area" id="question-area_{{$value->content_id}}">
                                            @php
                                                $poll_content = json_decode($value->content, true);
                                            @endphp
                                            @foreach($poll_content as $key2 => $value2)
                                                <div class="question">
                                                    <span>{{$value2['question']}}</span>
                                                </div>
                                                @foreach($value2['choices'] as $key3 => $value3)
                                                @php
                                                $checked = '';
                                                if($value2['answer'] == $key3){
                                                    $checked = 'checked';
                                                }else{
                                                    $checked = '';
                                                }
                                                @endphp
                                                <label for="check-{{$key2}}{{$key3}}" style="width: 100%;">
                                                    <div class="answer-a ans-hover">
                                                        <div class="ans-main-content">
                                                            <span class="serial-a">{{$key3}}</span>
                                                            <span class="ans-content-a">{{$value3}}</span>
                                                        </div>
                                                        <input type="radio" {{$checked}} id="check-{{$key2}}{{$key3}}" name="quiz-{{$key2}}" class="ans-check quiz-radio-btn">
                                                    </div>
                                                </label>
                                                @endforeach
                                            @endforeach
                                        </div>
                                        <!-- /// End Question -->
                                        <!-- Poll Summery Start -->
                                        <div class="poll-summery poll-area" id="poll-area_{{$value->content_id}}">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                            <span></span>

                                            <div class="graph-area">
                                            @foreach($poll_content as $key2 => $value2)
                                            <div class="poll-for-like">
                                                <span class="poll-like-icon"><i class="fa-regular fa-thumbs-up white-color"></i></span>
                                                <div class="poll-content-area">
                                                    <span class="poll-percentage">70%</span>
                                                    <span class="poll-content">right</span>
                                                </div>
                                            </div>
                                            <div class="poll-for-dislike">
                                                <span class="poll-dislike-icon"><i class="fa-regular fa-thumbs-down white-color dislike-rotate"></i></span>
                                                <div class="poll-dislikecontent-area">
                                                    <span class="poll-percentage">30%</span>
                                                    <span class="poll-dislikecontent">Wrong</span>
                                                </div>
                                            </div>
                                            @endforeach
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!--  poll summary section end-->
                                @elseif($value->type == 5)
                                <!-- poll summary section start -->
                                <div class="content-guestlisten-song-area">
                                    <div class="listen-song-content">
                                        <div class="hero-listen-content-header">
                                            <div class="user-respons-and-question user-respons-and-question-responsive">
                                                <button data-content_id="user_response-{{$value->content_id}}" class="user-btn-responses user-respons-active user-btn-click">User Responses</button>
                                                <button data-content_id="question-{{$value->content_id}}" class="user-btn-quiz user-btn-click">Question</button>
                                                <button data-content_id="question_summary-{{$value->content_id}}" class="user-btn-poll-summery user-btn-click">Question Summary</button>
                                            </div>
                                        </div>
                                        <!-- user respons section start -->
                                        <div class="content-guestlisten-song-area" id="user-response-area_{{$value->content_id}}">
                                            <div class="listen-song-content">
                                                <div class="hero-listen-content-header" style="justify-content: flex-end;">
                                                    <button class="hero-listen-content-btn text-right">
                                                        <img onclick="edit_delete_option({{ $value->content_id }})" class="edit_delete_button" src="{{ URL::asset('assets/images/content-guest/three-dot.svg') }}" alt="">
                                                        <div id="edit-delete-content_{{ $value->content_id }}" class="edit-delete-content">
                                                            <a href="javascript:void(0)" onclick="edit_content()"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>
                                                            <a href="javascript:void(0)" onclick="delete_content({{ $value->content_id }})"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                                                        </div>
                                                    </button>
                                                </div>
                                                <span class="people-participant">
                                                    <img src="{{ URL::asset('assets/images/content-guest/people.svg') }}" alt="people">
                                                    23 Participants
                                                </span>
                                                <!-- respons rate table start -->
                                                <div class="respons-table-head">
                                                    <div class="respons-table-columns">
                                                        <span>Name</span>
                                                    </div>
                                                    <div class="respons-table-columns">
                                                        <span>Response</span>
                                                    </div>
                                                    <div class="respons-table-columns">
                                                        <span>Score</span>
                                                    </div>
                                                </div>
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns">
                                                        <span>Five Fingers</span>
                                                    </div>
                                                    <div class="respons-table-data-columns like-dislike-progress-section">
                                                        <span class="like-dislik-progress"></span>
                                                        <span class="dislik-icon"><i class="fa-regular fa-thumbs-down white-color"></i></span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>0</span>
                                                    </div>
                                                </div>
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns">
                                                        <span>Dashing Dude</span>
                                                    </div>
                                                    <div class="respons-table-data-columns like-dislike-progress-section">
                                                        <span class="like-progress"></span>
                                                        <span class="like-icon"><i class="fa-regular fa-thumbs-up white-color"></i></span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>1</span>
                                                    </div>
                                                </div>
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns">
                                                        <span>Five Fingers</span>
                                                    </div>
                                                    <div class="respons-table-data-columns like-dislike-progress-section">
                                                        <span class="like-dislik-progress"></span>
                                                        <span class="dislik-icon"><i class="fa-regular fa-thumbs-down white-color"></i></span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>0</span>
                                                    </div>
                                                </div>
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns">
                                                        <span>Dashing Dude</span>
                                                    </div>
                                                    <div class="respons-table-data-columns like-dislike-progress-section">
                                                        <span class="no-react-progress"></span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>0</span>
                                                    </div>
                                                </div>
                                                <!-- respons rate table end -->
                                            </div>
                                        </div>
                                        <!-- user respons section end-->
                                        <!-- Question -->
                                        <div class="question-and-answer question-area" id="question-area_{{$value->content_id}}">
                                            @php
                                                $quiz_content = json_decode($value->content, true);
                                            @endphp
                                            @foreach($quiz_content['mcq'] as $key2 => $value2)
                                                <div class="question">
                                                    <span>{{$value2['question']}}</span>
                                                </div>
                                                @foreach($value2['choices'] as $key3 => $value3)
                                                @php
                                                $checked = '';
                                                if($value2['answer'] == $key3){
                                                    $checked = 'checked';
                                                }else{
                                                    $checked = '';
                                                }
                                                @endphp
                                                <label for="check-{{$key2}}{{$key3}}" style="width: 100%;">
                                                    <div class="answer-a ans-hover">
                                                        <div class="ans-main-content">
                                                            <span class="serial-a">{{$key3}}</span>
                                                            <span class="ans-content-a">{{$value3}}</span>
                                                        </div>
                                                        <input type="radio" {{$checked}} id="check-{{$key2}}{{$key3}}" name="quiz-{{$key2}}" class="ans-check quiz-radio-btn">
                                                    </div>
                                                </label>
                                                @endforeach
                                            @endforeach
                                        </div>
                                        <!-- /// End Question -->
                                        <!-- Poll Summery Start -->
                                        <div class="poll-summery poll-area" id="poll-area_{{$value->content_id}}">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                            <div class="poll-for-like">
                                                <span class="poll-like-icon"><i class="fa-regular fa-thumbs-up white-color"></i></span>
                                                <div class="poll-content-area">
                                                    <span class="poll-percentage">70%</span>
                                                    <span class="poll-content">right</span>
                                                </div>
                                            </div>
                                            <div class="poll-for-dislike">
                                                <span class="poll-dislike-icon"><i class="fa-regular fa-thumbs-down white-color dislike-rotate"></i></span>
                                                <div class="poll-dislikecontent-area">
                                                    <span class="poll-percentage">30%</span>
                                                    <span class="poll-dislikecontent">Wrong</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--  poll summary section end-->
                                @else
                                <div class="content-guestlisten-song-area">
                                    <div class="listen-song-content">
                                        <div class="hero-listen-content-header">
                                            <div class="lishen-song-header">
                                                <span>{{ substr($value->user_name, 0, 1) }}</span>
                                                <span>{{ $value->user_name }}</span>
                                                <span>{{ post_time_ago($value->space_content_time) }}</span>
                                            </div>
                                            <button class="hero-listen-content-btn">
                                                <img onclick="edit_delete_option({{ $value->content_id }})" class="edit_delete_button" src="{{ URL::asset('assets/images/content-guest/three-dot.svg') }}" alt="">
                                                <div id="edit-delete-content_{{ $value->content_id }}" class="edit-delete-content">
                                                    <a href="javascript:void(0)" onclick="edit_content()"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>
                                                    <a href="javascript:void(0)" onclick="delete_content({{ $value->content_id }})"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                                                </div>
                                            </button>
                                        </div>
                                        <span class="song-description-title">
                                            Description
                                        </span> <br>
                                        <span class="song-description">
                                            {{$value->description}}
                                        </span>
                                        <div class="song-images">
                                            @if($value->type == 1)
                                                <img src="{{ $value->content }}" alt="">
                                            @elseif($value->type == 2)
                                                <iframe width="100%" height="345" src="{{ $value->content }}"></iframe>
                                            @elseif($value->type == 3)
                                                <img src="{{ URL::asset('assets/images/PowerPoint-Logo.png') }}" alt="">
                                            @endif

                                        </div>
                                    </div>
                                </div>
                                @endif
                                <div class="add_new_post postbtn {{$post_btn_show_hide}}">
                                    <a href="javascript:void(0)" id="new_post-{{$value->content_id}}" class="new_post_btn">
                                        <i class="fa fa-plus-circle" aria-hidden="true"></i>
                                        <span>New Post</span>
                                    </a>
                                </div>
                                @php
                                    $content_id = $value->content_id;
                                    $posts_output = array_filter($posts_array, function ($data)use($content_id) {
                                        return $data['cid'] == $content_id;
                                    });
                                @endphp
                                <div class="wall-space-hero-left">
                                <!-- /////////Start Post Area////////// -->
                                    @foreach($posts_output as $value2)
                                        @php
                                            $post_id = $value2['post_id'];
                                            $userId = Auth::user()->uid;
                                            $output = array_filter($like_array, function ($data)use($post_id, $userId) {
                                                return $data['post_id'] == $post_id && $data['uid'] == $userId;
                                            });
                                            $count_like = count($output);

                                            $output2 = array_filter($rating_array, function ($data)use($post_id, $userId) {
                                                return $data['post_id'] == $post_id && $data['uid'] == $userId;
                                            });


                                            $rating = 0;
                                            foreach($output2 as $v){
                                                $rating = $v['rating'];
                                            }

                                            $score_output = array_filter($score_array, function ($data)use($post_id, $userId) {
                                                return $data['post_id'] == $post_id && $data['uid'] == $userId;
                                            });

                                            $score = 0;
                                            foreach($score_output as $v){
                                                $score = $v['rating'];
                                            }

                                            $comment_array = array();
                                            if(array_key_exists($post_id, $post_comment_array2)){
                                                $comment_array = $post_comment_array2[$post_id];
                                            }

                                            $output3 = array_filter($avarage_rating_array, function ($data)use($post_id) {
                                                return $data['post_id'] == $post_id;
                                            });

                                            $avg_rating_value = 0;
                                            $count_rating_user = 0;

                                            foreach($output3 as $index => $rat_value){
                                                $avg_rating_value = ceil($rat_value['avg_rating']);
                                                $count_rating_user = $rat_value['rating_count'];
                                            }

                                            $output4 = array_filter($avarage_score_array, function ($data)use($post_id) {
                                                return $data['post_id'] == $post_id;
                                            });

                                            $avg_score_value = 0;
                                            $count_score_user = 0;

                                            foreach($output4 as $index => $score_value){
                                                $avg_score_value = $score_value['avg_score'];
                                                $count_score_user = $score_value['score_count'];
                                            }

                                        @endphp
                                        <!-- listen song area start -->
                                        <div class="listen-song-area">
                                            <div class="listen-song-content" style="min-height:706px; height:auto">
                                                <div class="lishen-song-header">
                                                    <span>{{ substr($value2['user_name'], 0, 1) }}</span>
                                                    <span>{{ $value2['user_name'] }}</span>
                                                    <span>2 Min Ago</span>
                                                </div>
                                                <span class="listen-title">{{ $value2['subject'] }}</span>
                                                <div class="song-images" style="width:330px;height:180px;box-sizing:border-box">
                                                    @if($value2['type'] == 0)
                                                        <img style="width:100%; height:100%; object-fit:cover; border-radius:8px" src="{{$value2['image']}}" alt="">
                                                    @else
                                                        <iframe width="100%" height="180" src="{{$value2['video']}}"></iframe>
                                                    @endif
                                                </div>
                                                <span class="song-description-title">
                                                    Description
                                                </span>
                                                <span class="song-description">
                                                    @php
                                                        echo $value2['description'];
                                                    @endphp
                                                </span>
                                                <div class="like-and-review">
                                                    <span class="like">
                                                        @php
                                                            $isLike = 0;
                                                            if($count_like > 0){
                                                                $isLike = 1;
                                                            }
                                                        @endphp
                                                        <input type="hidden" id="is_like-{{ $value2['post_id'] }}" value="{{ $isLike }}">
                                                        <button @if($space_data->like_btn == 0) disabled @endif class="like-btn" id="like_btn_id-{{ $value2['post_id'] }}">
                                                            @if($count_like > 0)
                                                                <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                            @else
                                                                <i class="fa-regular fa-thumbs-up"></i>
                                                            @endif
                                                        </button>
                                                        <input type="hidden" class="like-count-input" id="like_count_input-{{ $value2['post_id'] }}" value="{{ $value2['like_count'] }}">
                                                        <span class="like-count" id="like_count_span-{{ $value2['post_id'] }}">{{ $value2['like_count'] }}</span>
                                                    </span>
                                                    @php
                                                        $rating_btn = "";
                                                        if($space_data->rating == 0){
                                                            $rating_btn = "disabled";
                                                        }
                                                    @endphp
                                                    <span class="review" id="review-{{$value2['post_id']}}">
                                                        @php
                                                        $ratingAvgValue = 0;
                                                        if(count($output2) > 0){
                                                            $ratingAvgValue = $avg_rating_value;
                                                        }
                                                        $i=0;
                                                        @endphp
                                                        @while($i<$ratingAvgValue)
                                                        <button {{$rating_btn}} class="star-btn active"><i class="fa-regular fa-star"></i></button>
                                                        @php
                                                        $i++;
                                                        @endphp
                                                        @endwhile

                                                        @php
                                                        $j=0;
                                                        $rating2 = 5-$ratingAvgValue;
                                                        @endphp
                                                        @while($j<$rating2)
                                                        <button {{$rating_btn}} class="star-btn"><i class="fa-regular fa-star"></i></button>
                                                        @php
                                                        $j++;
                                                        @endphp
                                                        @endwhile
                                                        <span id="rating_count-{{$post_id}}">
                                                            @if(count($output2)>0) ({{$count_rating_user}}) @endif
                                                        </span>
                                                    </span>
                                                    <script>
                                                        var stars = document.querySelectorAll("#review-{{$value2['post_id']}} .star-btn");
                                                        stars.forEach((star, index1) => {
                                                            star.addEventListener("click", ()=>{

                                                                var i=0;
                                                                stars.forEach((star, index2) => {
                                                                    var c = parseInt(index2) + parseInt(1);
                                                                    index1 >= index2 ? $('#review-{{$post_id}} .star-btn:nth-child('+c+')').addClass('active') : $('#review-{{$post_id}} .star-btn:nth-child('+c+')').removeClass('active');
                                                                    if(index1 >= index2){
                                                                        i++;
                                                                    }

                                                                })

                                                                $.ajax({
                                                                    type: 'GET',
                                                                    url: "{{ url('/teacher/rating') }}",
                                                                    data: {post_id: "{{$value2['post_id']}}", value: i},
                                                                    success: function(res){
                                                                        // console.log(res);
                                                                        if(parseInt(res) > 0){
                                                                            $("#rating_count-{{$value2['post_id']}}").html('('+res+')');
                                                                        }

                                                                    }
                                                                })
                                                            })
                                                        })

                                                    </script>
                                                </div>
                                                <span class="review-title">
                                                    Give Score out of 10
                                                </span>
                                                @php
                                                    $score_option = "";
                                                    if($space_data->score == 0){
                                                        $score_option = "disabled";
                                                    }

                                                    $scoreAvgValue = 0;
                                                    if(count($score_output) > 0){
                                                        $scoreAvgValue = $avg_score_value;
                                                    }
                                                @endphp
                                                <div class="review-status">
                                                    <span class="review-awart"><img src="{{ URL::asset('assets/images/rozna-space-page-six/start.svg') }}" alt=""></span>
                                                    <button {{ $score_option }} type="button" class="score_increase" id="score_increase-{{ $post_id }}"><i class="fa-solid fa-plus squer-shap"></i></button>
                                                    <span id="review_number-{{ $post_id }}">{{ $scoreAvgValue }}</span>
                                                    <button {{ $score_option }} type="button" class="score_decrease" id="score_decrease-{{ $post_id }}"><i class="fa-solid fa-minus squer-shap"></i></button>
                                                    <span id="score_count-{{$post_id}}">
                                                        @if(count($score_output)>0) ({{$count_score_user}}) @endif
                                                    </span>
                                                </div>
                                                <div class="post-comment-section" id="post-comment-section_{{ $post_id }}">
                                                    <div class="post-comments">
                                                    @php
                                                    $more_comment = '';
                                                    $more_comment_hide = '';
                                                    $comment_count = count($comment_array);
                                                    if($comment_count > 1){
                                                        $show_more_comment_button = '';
                                                    }else{
                                                        $show_more_comment_button = 'hide_show_more_button';
                                                    }
                                                    @endphp
                                                    @foreach($comment_array as $comment_value)
                                                        @php
                                                            $comment_id = $comment_value['commment_id'];
                                                            $comment = $comment_value['comment'];
                                                        @endphp
                                                        @if(Auth::user()->uid == $comment_value['uid'])
                                                            <div class="user-person-two {{$more_comment}} {{$more_comment_hide}}">
                                                                <span class="usertwo-chat-content">{{ $comment }}</span>
                                                                <span class="usertwo-images">
                                                                    <img onclick="comment_edit_delete_option({{ $comment_id }})" style="cursor:pointer" class="comment_edit_delete_button" src="{{ URL::asset('assets/images/rozna-space-page-six/three-dot.svg') }}" alt="">
                                                                    <div id="comment-edit-delete-content_{{ $comment_id }}" class="comment-edit-delete-content">
                                                                        <a href="javascript:void(0)" onclick="edit_comment({{ $comment_id }}, '{{ $comment }}')"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>
                                                                        <a href="javascript:void(0)" onclick="delete_comment({{ $comment_id }})"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                                                                    </div>
                                                                </span>
                                                            </div>
                                                        @else
                                                        <div class="other_chatting {{$more_comment}} {{$more_comment_hide}}">
                                                            <span class="chatting-header">
                                                                {{ $comment_value['user_name'] }}
                                                            </span>
                                                            <span class="user-last-online">2 Min Ago</span>
                                                            <div class="user-chatting-person-one">
                                                                <span class="user-images">{{ substr($comment_value['user_name'], 0, 1) }}</span>
                                                                <span class="user-chat-content">{{ $comment }}</span>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @php
                                                        $more_comment = 'more_comment-'.$post_id;
                                                        $more_comment_hide = 'more_comment_hide';
                                                        @endphp
                                                    @endforeach
                                                    </div>
                                                    <div id="show_more-{{$post_id}}" class="show_more_comment_btn {{ $show_more_comment_button }}">
                                                        <button>Show more</button>
                                                    </div>
                                                    <div id="less_more-{{$post_id}}" class="less_more_comment_btn hide_less_more_button">
                                                        <button>Less more</button>
                                                    </div>
                                                </div>
                                                @php
                                                    $comment_option = "";
                                                    if($space_data->comment == 0){
                                                        $comment_option = "disabled";
                                                    }
                                                @endphp
                                                <div class="write-msg-area">

                                                    <input {{$comment_option}} type="text" id="comment-text_{{ $post_id }}" class="write-msg" placeholder="Type Your message here">
                                                    <button {{$comment_option}} class="attachment">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </button>
                                                    <button {{$comment_option}} class="msg-send" id="send_{{ $post_id }}"><img src="{{ URL::asset('assets/images/rozna-space-page-six/msg-send.svg') }}" alt=""></button>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- listen song area end -->
                                    @endforeach
                                </div>
                                <!-- /////////End Post Area////////// -->

                            @endforeach

                            <!-- first listen end -->

                            <!-- Search video Modal -->

                            <div class="modal fade" id="staticGuestInviteBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-md">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Search Video</h1>
                                            <button type="button" class="btn-close" id="space-content-post-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="guest-invite-qr-code">
                                                <div>
                                                    <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(300)->generate('Generate any QR Code!')) !!} ">
                                                </div>
                                                <div> <a href="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(300)->generate('Generate any QR Code!')) !!} " download>Downloads</a></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Search Image Modal -->
                            <a href="javascript:void(0)" data-bs-toggle="modal" class="searchContentImage" id="searchContentImage" data-bs-target="#staticSearchContentImageBackdrop"></a>
                            <div class="modal fade" id="staticSearchContentImageBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Search Image</h1>
                                            <button type="button" class="btn-close" id="space-content-image-post-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- /////////// -->

                                            <div class="write-post-space-content-area">

                                                <div class="post-input-group">
                                                    <input type="text" id="search_content_image_input" autocomplete="off" style="width:85%" name="search_content_image_input" placeholder="Search Image" class="post-title-input post-input">
                                                    <button id="searchContentImageBtn" onclick="search_content_image_api()" class="write-post-btn">Search</button>
                                                </div>
                                                <div class="search_content_image_result"></div>
                                                <input type="hidden" id="query_hit2"/>
                                                <input type="hidden" id="total_hits2"/>
                                                <input type="hidden" id="show_hits2"/>
                                                <input type="hidden" id="page_number2"/>
                                                <div class="load_more"><button class="load_more_btn2" onclick="search_content_image_api()">Load more</button></div>
                                            </div>
                                            <!-- /////////// -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- first listen end -->
                        </div>

                        <!-- End Space Content -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- add content area start-->
    <div class="add-content-area">
        <div class="add-content-main-area">
            <div class="day-and-week-header">
                <div class="day-and-week-header-left">
                    <span class="addday-cross-area" id="postClose" ><img src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                    <span class="post-add-header">Add Content</span>
                </div>
                <div class="day-and-week-header-right">
                    <buttton class="save-btn">Save</buttton>
                </div>
            </div>
            <!-- content select area start -->
            <span class="select-content-type-head">
                Select Content Type
                <span>(Select any three types)</span>
            </span>
            <div class="add-content-select-area ">
                @csrf
                <input type="hidden" value="{{ $space_data->id }}" id="space_id">
                <div class="select-content-item unselected" id="content-type-one">
                    <button><img src="{{ URL::asset('assets/images/rozna-space-page-four/video-square.svg') }}" alt="video"></button>
                    <span >Video</span>
                    <input type="radio" name="content-type" class="content-type" id="content-type-video" value="2">
                </div>
                <div class="select-content-item unselected " id="content-type-two">
                    <button id="add-img"><img src="{{ URL::asset('assets/images/content-guest/gallery.svg') }}" alt="image"></button>
                    <span >Image</span>
                    <input type="radio" name="content-type" class="content-type" id="content-type-image" value="1">
                </div>
                <div class="select-content-item unselected " id="content-type-three">
                    <button id="add-ppt"><img src="{{ URL::asset('assets/images/rozna-space-page-four/ppt.svg') }}" alt="ppt file"></button>
                    <span >PPT File</span>
                    <input type="radio" name="content-type" class="content-type" id="content-type-ppt" value="3">
                </div>
                <div class="select-content-item unselected " id="content-type-four">
                    <button><img src="{{ URL::asset('assets/images/poll/poll.svg') }}" alt="poll"></button>
                    <span >Poll</span>
                    <input type="radio" name="content-type" class="content-type" id="content-type-poll" value="4">
                </div>
                <div class="select-content-item unselected " id="content-type-five">
                    <button><img src="{{ URL::asset('assets/images/content-guest/quiz.svg') }}" alt="quiz"></button>
                    <span>Quiz</span>
                    <input type="radio" name="content-type" class="content-type" id="content-type-quiz" value="5">
                </div>
                <!--
                <div class="select-content-item unselected ">
                    <button><img src="{{ URL::asset('assets/images/content-guest/poll.svg') }}" alt="poll"></button>
                    <span >Poll</span>
                </div>
                <div class="select-content-item selected selected-three">
                    <button><img src="{{ URL::asset('assets/images/content-guest/quiz.svg') }}" alt="quiz"></button>
                    <span >Quiz</span>
                </div>
                <div class="select-content-item unselected ">
                    <button><img src="{{ URL::asset('assets/images/content-guest/slide.svg') }}" alt="slide"></button>
                    <span >Slide</span>
                </div>
                <div class="image-choose">
                    <div class="choose-file ">
                        <span><i class="fa-solid fa-plus"></i></span>Choose File
                    </div>
                </div>
                <div class="ppt-choose">
                    <div class="choose-file">
                        <span><i class="fa-solid fa-plus"></i></span>Choose File From your device
                    </div>
                </div>
                -->
            </div>
            <!-- <span class="notice">Sorry...! you can’t add more than three types</span> -->
            <!-- content select area end -->

              <!-- upload video area start -->
            <div class="content-type-details-section upload-video-section content-hide" id="content-type-one-details">
                <h1>Upload Video</h1>
                <div class="upload-image">
                    <div class="uploaded-video"></div>
                    <span class="image-search-area">
                        <input type="button" onclick="show_search_video_popup()" value="Search Video" class="image-search">
                        <i class="fa-solid fa-magnifying-glass image-search-icon" ></i>
                        <input type="hidden" id="video_embed_url"/>
                    </span>
                    <textarea name="" id="video-content-title" cols="30" rows="3" class="write-about-post" placeholder="Write About Post..."></textarea>
                </div>
            </div>
            <!-- upload video area end -->

            <!-- upload image area start -->
            <div class="content-type-details-section upload-images-section content-hide" id="content-type-two-details">
                <h1>Upload Image</h1>
                <div class="upload-image">
                    <div class="upload-image-area">
                        <div id="image_preview">
                            <img src="{{ URL::asset('assets/images/content-guest/upload-image.png') }}" alt="">
                        </div>
                        <span class="image-search-area">
                            <input type="button" value="Search Image" onclick="show_image_content_search_box()" class="image-search">
                            <i class="fa-solid fa-magnifying-glass image-search-icon" ></i>
                            <input type="hidden" id="content_image_link"/>
                        </span>
                        <div class="choose-file ">
                            <label for="chose_image" style="cursor:pointer">
                                <span><i class="fa-solid fa-plus"></i></span>Choose File
                            </label>
                            <input type="file" name="" style="display:none" id="chose_image" accept="image/png, image/jpeg">
                        </div>
                        <div class="invalid-message content_file_error_message">
                        </div>
                    </div>
                    <div class="content-title-area">
                        <textarea name="" id="image-content-title" cols="30" rows="3" class="write-about-post" placeholder="Write About Post..."></textarea>
                        <div class="invalid-message content_title_error_message">
                        </div>
                    </div>
                </div>
            </div>
              <!-- upload image area end -->

             <!-- upload ppt area start -->
             <div class="content-type-details-section upload-video-section content-hide" id="content-type-three-details">
                <h1>Upload PPT</h1>
                <div class="upload-image">
                    <div class="uploaded-video"></div>
                    <div class="ppt-content-area">
                        <!--<span class="image-search-area">-->
                        <!--    <input type="search" placeholder="Search Video" class="image-search">-->
                        <!--    <i class="fa-solid fa-magnifying-glass image-search-icon" ></i>-->
                        <!--</span>-->
                        <div class="choose-file ">
                            <label for="chose_ppt" style="cursor:pointer">
                                <span><i class="fa-solid fa-plus"></i></span>Choose File
                            </label>
                            <input type="file" name="" style="display:none" id="chose_ppt" accept=".ppt, .pptx">
                        </div>
                        <div class="invalid-message content_file_error_message">
                        </div>
                    </div>
                    <div class="ppt-content-title">
                        <textarea name="" id="ppt-content-title" cols="30" rows="3" class="write-about-post" placeholder="Write About Post..."></textarea>
                        <div class="invalid-message content_title_error_message">
                        </div>
                    </div>
                </div>
            </div>
            <!-- upload ppt area end -->
            <div class="content-type-details-section poll-section content-hide" id="content-type-four-details">
                <div class="poll_question_box"></div>
                <button class="add-content-add-more-btn" id="add_more_poll_btn">
                    <i class="fa-solid fa-plus"></i> Add More
                </button>
            </div>

            <!-- quiz area start -->
            <div class="content-type-details-section add-content-quiz-area content-hide" id="content-type-five-details">
                <div class="add-content-quiz-header">
                    <div class="add-content-quiz-header-left">
                        <span>
                            <img src="{{ URL::asset('assets/images/content-guest/quiz-yellow.svg') }}" alt="">
                        </span>
                        <span>Quiz</span>
                    </div>
                    <button id="timeSet"><i class="fa-regular fa-clock clock-margin"></i>Set Time</button>
                    <div class="set-time-popup">
                        <div class="set-time-main-area">
                            <span>Set time</span>
                            <div class="time-box">
                                <div class="time-select time-deselected" id="hourSelect">
                                    <!-- Add your hour options here -->
                                    <span>01</span>
                                    <span>02</span>
                                    <span>03</span>
                                    <span>04</span>
                                    <span>05</span>
                                    <span>06</span>
                                    <span>07</span>
                                    <span>08</span>
                                    <span>09</span>
                                    <span>10</span>
                                    <span>11</span>
                                    <span>12</span>
                                </div>
                                <div class="time-select time-deselected" id="minuteSelect">
                                    <!-- Add your minute options here -->
                                    <span>01</span>
                                    <span>02</span>
                                    <span>03</span>
                                    <span>04</span>
                                    <span>05</span>
                                    <span>06</span>
                                    <span>07</span>
                                    <span>08</span>
                                    <span>09</span>
                                    <span>10</span>
                                    <span>11</span>
                                    <span>12</span>
                                    <span>13</span>
                                    <span>14</span>
                                    <span>15</span>
                                    <span>16</span>
                                    <span>17</span>
                                    <span>18</span>
                                    <span>19</span>
                                    <span>20</span>
                                    <span>21</span>
                                    <span>22</span>
                                    <span>23</span>
                                    <span>24</span>
                                    <span>25</span>
                                    <span>26</span>
                                    <span>27</span>
                                    <span>28</span>
                                    <span>29</span>
                                    <span>30</span>
                                    <span>31</span>
                                    <span>32</span>
                                    <span>33</span>
                                    <span>34</span>
                                    <span>35</span>
                                    <span>36</span>
                                    <span>37</span>
                                    <span>38</span>
                                    <span>39</span>
                                    <span>40</span>
                                    <span>41</span>
                                    <span>42</span>
                                    <span>43</span>
                                    <span>44</span>
                                    <span>45</span>
                                    <span>46</span>
                                    <span>47</span>
                                    <span>48</span>
                                    <span>49</span>
                                    <span>50</span>
                                    <span>51</span>
                                    <span>52</span>
                                    <span>53</span>
                                    <span>54</span>
                                    <span>55</span>
                                    <span>56</span>
                                    <span>57</span>
                                    <span>58</span>
                                    <span>59</span>
                                    <span>60</span>
                                </div>
                                <div class="time-select time-deselected" id="secondSelect">
                                    <!-- Add your second options here -->
                                    <span>01</span>
                                    <span>02</span>
                                    <span>03</span>
                                    <span>04</span>
                                    <span>05</span>
                                    <span>06</span>
                                    <span>07</span>
                                    <span>08</span>
                                    <span>09</span>
                                    <span>10</span>
                                    <span>11</span>
                                    <span>12</span>
                                    <span>13</span>
                                    <span>14</span>
                                    <span>15</span>
                                    <span>16</span>
                                    <span>17</span>
                                    <span>18</span>
                                    <span>19</span>
                                    <span>20</span>
                                    <span>21</span>
                                    <span>22</span>
                                    <span>23</span>
                                    <span>24</span>
                                    <span>25</span>
                                    <span>26</span>
                                    <span>27</span>
                                    <span>28</span>
                                    <span>29</span>
                                    <span>30</span>
                                    <span>31</span>
                                    <span>32</span>
                                    <span>33</span>
                                    <span>34</span>
                                    <span>35</span>
                                    <span>36</span>
                                    <span>37</span>
                                    <span>38</span>
                                    <span>39</span>
                                    <span>40</span>
                                    <span>41</span>
                                    <span>42</span>
                                    <span>43</span>
                                    <span>44</span>
                                    <span>45</span>
                                    <span>46</span>
                                    <span>47</span>
                                    <span>48</span>
                                    <span>49</span>
                                    <span>50</span>
                                    <span>51</span>
                                    <span>52</span>
                                    <span>53</span>
                                    <span>54</span>
                                    <span>55</span>
                                    <span>56</span>
                                    <span>57</span>
                                    <span>58</span>
                                    <span>59</span>
                                    <span>60</span>
                                </div>
                            </div>
                            <div class="time-save-or-cancel">
                              <button id="timeSetcancel">Cancel</button>
                              <button id="timesave">Save</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="choose-quiz-catagory">
                    <button class="active-catagory">MCQ</button>
                    <button class="deactive-catagory">Fill Blanks</button>
                </div>
                <div class="quiz_question_box"></div>

                <button class="add-content-add-more-btn" id="add_more_quiz_btn">
                    <i class="fa-solid fa-plus"></i> Add More
                </button>
            </div>
            <!-- quiz area end -->
        </div>
    </div>
   <!-- add content area  end-->

   <!-- ///////////////////////////////// -->

    <!-- Button comment edit modal -->
    <button type="button" class="btn btn-primary comment-edit-modal" data-bs-toggle="modal" data-bs-target="#commentEditModal" style="display:none">
    </button>

    <!-- Modal -->
    <div class="modal fade" id="commentEditModal" tabindex="-1" aria-labelledby="commentEditModalLabel" aria-hidden="true">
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

    <!-- ///////////////////////////////// -->

    <!-- Jquery Js -->
    <!-- <script src="{{ URL::asset('assets/js/jquery.js') }}"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.0/jquery.min.js"></script>
    <!-- font awesome js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js" integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ URL::asset('assets/js/jquery.star-rating-svg.js') }}"></script>

    <script src="
    https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.js
    "></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Slick js -->
    <script src="{{ URL::asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/main.js') }}"></script>
    <script src="{{ URL::asset('assets/js/custom.js') }}"></script>

    <script>
        $(function(){
            // localStorage.removeItem('content_poll_question')
            // url(../images/rozna-space-page-two/space-page-two-bg.png) no-repeat 0 0 / 100% 100%
            // $('.post-section').css("background", 'url("{{ $space_data->background }}") no-repeat 0 0 / 100% 100%')
            $(".demo").starRating({

                initialRating: 4,
                strokeColor: '#894A00',
                strokeWidth: 10,
                starSize: 25,
                disableAfterRate:false,
                onHover: function(currentRating){
                    // console.log(currentRating);
                    $(".demo").remove();
                    $(".demo").html("0/5").starRating();
                },
            });
        })

        $(document).on('click', '.select-content-item', function(){
            $(this).find('input').prop('checked', true);
            $('.select-content-item').removeClass('selected').addClass('unselected');
            $(this).removeClass('unselected').addClass('selected');

            let content = this.id;
            $('.content-type-details-section').removeClass('content-show').addClass('content-hide');
            $('#'+content+'-details').removeClass('content-hide').addClass('content-show');
            // alert(content);
        })

        $(document).on('change', '#chose_image', function(){
            // alert('ok');
            var image_holder = $("#image_preview");
            image_holder.empty();
            var reader = new FileReader();
            reader.onload = function (e) {
                $("<img />", {
                    "src": e.target.result,
                    "alt": ""
                }).appendTo(image_holder);
            }
            image_holder.show();
            reader.readAsDataURL($('#chose_image')[0].files[0]);
        })

        $(document).on('click', '.save-btn', function(){
            let content_type_value = $('input[name="content-type"]:checked').val();
            // alert(content_type_value);
            let datafill = false;
            if(typeof content_type_value === 'undefined'){
                alert('Please select content type');
            }else{
                $(this).html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');

                let space_id = $('#space_id').val();
                let content_image = document.getElementById('chose_image').files[0];
                let content_image_link = document.getElementById('content_image_link').value;
                let image_content_title = $('#image-content-title').val();

                let video_content_title = $('#video-content-title').val();
                let video_embed_url = $('#video_embed_url').val();

                let content_ppt = document.getElementById('chose_ppt').files[0];
                let ppt_content_title = $('#ppt-content-title').val();

                let csrf_token = $('input[name="_token"]').val();
                // video_embed_url
                var form_data = new FormData();
                form_data.append("space_id", space_id);
                let content_file='';
                let content_title='';
                if(content_type_value == 1){
                    datafill = true;
                    if(content_image_link==''){
                        content_file = content_image;
                    }else{
                        content_file = content_image_link;
                    }

                    content_title = image_content_title;
                }else if(content_type_value == 2){
                    datafill = true;
                    content_file = video_embed_url;
                    content_title = video_content_title;
                }
                else if(content_type_value == 3){
                    datafill = true;
                    content_file = content_ppt;
                    content_title = ppt_content_title;
                }
                else if(content_type_value == 4){

                    var load_content_poll_question = JSON.parse(localStorage.getItem('content_poll_question'));

                    if(load_content_poll_question === null || typeof load_content_poll_question === "undefined"){
                        datafill = false;
                    }else{
                        datafill = true;
                        content_file = JSON.stringify(load_content_poll_question);
                        content_title = 'Poll Content';
                    }
                }
                else if(content_type_value == 5){

                    var load_content_quiz_question = JSON.parse(localStorage.getItem('quiz_question'));

                    if(load_content_quiz_question === null || typeof load_content_quiz_question === "undefined"){
                        datafill = false;
                    }else{
                        let mcq = load_content_quiz_question.mcq;
                        if(mcq.length > 0){
                            datafill = true;
                            content_file = JSON.stringify(load_content_quiz_question);
                            content_title = 'Quiz Content';
                        }else{
                            datafill = false;
                        }

                    }
                }

                if(datafill){
                    form_data.append("content_type", content_type_value);
                    form_data.append("content_file", content_file);
                    form_data.append("content_title", content_title);



                    form_data.append("_token", csrf_token);

                    $.ajax({
                        url: "{{ url('teacher/space_content') }}",
                        type:"POST",
                        // dataType : 'json',
                        processData : false,
                        contentType: false,
                        data: form_data,
                        success: function(response){
                            console.log(response);
                            $('.input-element').removeClass('invalid');
                            $('.invalid-message').html('');

                            if($.isEmptyObject(response.error)){
                                $.toast({
                                    heading: 'Success',
                                    text: '<span style="font-size:14px">Your data seved successfully.</span>',
                                    icon: 'success',
                                    bgColor : '#12AF1E',
                                    // hideAfter : false,
                                    hideAfter : 2000,
                                    stack : 15,
                                    textColor : '#fff',
                                    textAlign : 'left',
                                    position : 'top-right'
                                });
                                localStorage.removeItem('content_poll_question');
                                localStorage.removeItem('quiz_question');

                                setTimeout(function(){
                                    location.reload();
                                }, 2000);

                            }else{
                                printErrorMsg(response.error, content_type_value);
                            }


                        },
                        complete: function () {

                            $('.save-btn').html('Save');
                        }
                    });

                }else{
                    alert('Please fill valid data.');
                }

            }

        })

        $(document).on('click', '.new_post', function(){
            let content_id = this.id;
            content_id = content_id.split('-')[1];
            $('#content_id').val(content_id);
        })

        $(document).on('click', '#addPost', function(){

            $(this).html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>')

            let space_id = $('#space_id').val();
            let content_id = $('#content_id').val();
            let post_title = $('#post_title').val();
            let textArea = $('#textArea').val();
            let post_image = document.getElementById('post_image').files[0];
            let content_type = $('#content_type').val();
            let api_link = $('#api_link').val();
            let csrf_token = $('input[name="_token"]').val();

            var form_data = new FormData();
            form_data.append("space_id", space_id);
            form_data.append("content_id", content_id);
            form_data.append("post_title", post_title);
            form_data.append("textArea", textArea);
            form_data.append("post_image", post_image);
            form_data.append("content_type", content_type);
            form_data.append("api_link", api_link);
            form_data.append("_token", csrf_token);

            $.ajax({
                url: "{{ url('teacher/add_space_content_post') }}",
                type:"POST",
                // dataType : 'json',
                processData : false,
                contentType: false,
                data: form_data,
                success: function(response){
                    console.log(response);
                    // $('.input-element').removeClass('invalid');
                    $('.invalid-message').html('');
                    if($.isEmptyObject(response.error)){
                        $.toast({
                            heading: 'Success',
                            text: '<span style="font-size:14px">Your data seved successfully.</span>',
                            icon: 'success',
                            bgColor : '#12AF1E',
                            // hideAfter : false,
                            hideAfter : 2000,
                            stack : 15,
                            textColor : '#fff',
                            textAlign : 'left',
                            position : 'top-right'
                        });

                        setTimeout(function(){
                            location.reload();
                        }, 2000);

                    }else{
                        printErrorMsg(response.error);
                    }


                },
                complete: function () {
                    $('#addPost').html('Post');
                }
            });


        })

        function printErrorMsg(msg,opt=0){

            $.each(msg, function(key,value){
                // $('.'+key+'_error').addClass('invalid');
                // $.toast('Toast message to be shown');

                $('.'+key+'_error_message').html(value);
                if(key == 'content_file' && opt==0){
                    $('.'+key+'_error_message').html(value[1]);
                }
                if(key == 'post_image'){
                    $('.'+key+'_error_message').html(value[1]);
                }

            })

            $.toast({
                heading: 'Validation Error',
                text: '<span style="font-size:14px">Please fix the following error.</span>',
                icon: 'error',
                bgColor : '#C32F0F',
                // hideAfter : false,
                hideAfter : 5000,
                stack : 15,
                textColor : '#fff',
                textAlign : 'left',
                position : 'top-right'
            });

        }

        $(document).on('click', '.wallpaper-image', function(){
            let id = this.id;
            let bgSrc = this.src;
            // alert(bgSrc);

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/wall_space_view_setting') }}",
                data: {id:id, field_name: 'background', value: bgSrc},
                success:function(data){
                    $('.post-section').css("background", 'url("'+bgSrc+'") no-repeat 0 0 / 100% 100%');
                }
            });
        })

        $(document).on('change', '.like_checkbox', function(){
            let id = this.id;
            id = id.split('-')[1];
            let checked = $(this).is(':checked');

            let value = 0;
            if(!checked){
                value = 1;
                $('.like-btn').prop('disabled', false);
            }else{
                value = 0;
                $('.like-btn').prop('disabled', true);
            }

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/wall_space_view_setting') }}",
                data: {id:id, field_name: 'like_btn', value: value},
                success:function(data){

                }
            });

        })

        $(document).on('click', '.like-btn', function(){
            let id = this.id;
            id = id.split('-')[1];
            // alert(id);
            let isLike = $('#is_like-'+id).val();
            let likeCountInput = $('#like_count_input-'+id).val();
            let total_like;
            let like_query = '';

            if(isLike == 0){
                like_query = 'insert';
                total_like = parseInt(likeCountInput) + parseInt(1);
                $('#like_count_input-'+id).val(total_like);
                $('#is_like-'+id).val(1)
                $(this).html('<i class="fa fa-thumbs-up" aria-hidden="true"></i>');
            }else{
                like_query = 'delete';
                total_like = parseInt(likeCountInput) - parseInt(1);
                $('#like_count_input-'+id).val(total_like);
                $('#is_like-'+id).val(0)
                $(this).html('<i class="fa-regular fa-thumbs-up"></i>');
            }
            $('#like_count_span-'+id).html(total_like);

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/like') }}",
                data: {post_id: id, like_query: like_query},
                success: function(res){

                }
            })
        })

        $(document).on('change', '.rating_checkbox', function(){
            let id = this.id;
            id = id.split('-')[1];
            let checked = $(this).is(':checked');

            let value = 0;
            if(!checked){
                value = 1;
                $('.star-btn').prop('disabled', false);
            }else{
                value = 0;
                $('.star-btn').prop('disabled', true);
            }

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/wall_space_view_setting') }}",
                data: {id:id, field_name: 'rating', value: value},
                success:function(data){

                }
            });

        })

        $(document).on('change', '.score_checkbox', function(){
            let id = this.id;
            id = id.split('-')[1];
            let checked = $(this).is(':checked');

            let value = 0;
            if(!checked){
                value = 1;
                $('.score_increase').prop('disabled', false);
                $('.score_decrease').prop('disabled', false);
            }else{
                value = 0;
                $('.score_increase').prop('disabled', true);
                $('.score_decrease').prop('disabled', true);
            }

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/wall_space_view_setting') }}",
                data: {id:id, field_name: 'score', value: value},
                success:function(data){

                }
            });

        })

        $(document).on('change', '.comment_checkbox', function(){
            let id = this.id;
            id = id.split('-')[1];
            let checked = $(this).is(':checked');

            let value = 0;
            if(!checked){
                value = 1;
                $('.write-msg').prop('disabled', false);
                $('.attachment').prop('disabled', false);
                $('.msg-send').prop('disabled', false);
            }else{
                value = 0;
                $('.write-msg').prop('disabled', true);
                $('.attachment').prop('disabled', true);
                $('.msg-send').prop('disabled', true);
            }

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/wall_space_view_setting') }}",
                data: {id:id, field_name: 'comment', value: value},
                success:function(data){

                }
            });

        })


        $(document).on('change', '.post_checkbox', function(){
            let id = this.id;
            id = id.split('-')[1];
            let checked = $(this).is(':checked');

            let value = 0;
            if(!checked){
                value = 1;
                $('.postbtn').removeClass('post-hide-btn');
                $('.postbtn').addClass('post-show-btn');

                $('.wall-space-hero-right').removeClass('wall-space-hero-right-hide');
                $('.wall-space-hero-right').addClass('wall-space-hero-right-show');
            }else{
                value = 0;
                $('.postbtn').removeClass('post-show-btn');
                $('.postbtn').addClass('post-hide-btn');

                $('.wall-space-hero-right').removeClass('wall-space-hero-right-show');
                $('.wall-space-hero-right').addClass('wall-space-hero-right-hide');
            }

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/wall_space_view_setting') }}",
                data: {id:id, field_name: 'post', value: value},
                success:function(data){

                }
            });

        })

        $(document).on('change', '.sidebar_color', function(){
            let id = this.id;
            id = id.split('-')[1];
            let value = $(this).val();

            $(".test-user-interface").css({'background':value});

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/wall_space_view_setting') }}",
                data: {id:id, field_name: 'slidebar', value: value},
                success:function(data){

                }
            });
        })

        $(document).on('change', '.sidebar_font_color', function(){
            let id = this.id;
            id = id.split('-')[1];
            let value = $(this).val();

            $(".test-user-interface").css({'color':value});
            $(".test-user-interface button").css({'color':value});
            $(".user-interface-heading").css({'color':value});
            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/wall_space_view_setting') }}",
                data: {id:id, field_name: 'slidebar_font', value: value},
                success:function(data){

                }
            });
        })

        $(document).on('click', '.msg-send', function(){
            let id = this.id;
            id = id.split('_')[1];
            // alert(id);

            let text = $('#comment-text_'+id).val();

            $.ajax({
                type: 'GET',
                url: "{{ url('/teacher/add_post_comment') }}",
                data: {post_id:id, comment: text},
                success:function(data){
                    $('#comment-text_'+id).val('');
                    $("#post-comment-section_"+id+":last").append(
                        '<div class="user-person-two">'
                        +
                        '<span class="usertwo-chat-content">'+text+'</span>'
                        +
                        '<span class="usertwo-images"><img onclick="comment_edit_delete_option('+data+')" style="cursor:pointer" class="comment_edit_delete_button" src="{{ URL::asset("assets/images/rozna-space-page-six/three-dot.svg") }}" alt=""></span>'
                        +
                        '<div id="comment-edit-delete-content_'+data+'" class="comment-edit-delete-content">'
                        +
                        '<a href="javascript:void(0)" onclick="edit_comment('+data+', \"'+text+'\")"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>'
                        +
                        '<a href="javascript:void(0)"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>'
                        +
                        '</div>'
                        +
                        '</div>'
                    );
                }
            });

        })

        $(document).on('click', '.score_increase', function(){
            let id = this.id;
            id = id.split('-')[1];
            let score = $('#review_number-'+id).html();
            let score_increase = score;
            let max_condition = (parseFloat(score) == 10) ? false : true;

            if(max_condition){
                score_increase = parseFloat(score) + 1;

                $.ajax({
                    type: 'GET',
                    url: "{{ url('/teacher/score_update') }}",
                    data: {post_id: id, score_value: score_increase},
                    success: function(res){
                        $('#review_number-'+id).html(score_increase);
                        if(parseInt(res) > 0){
                            $('#score_count-'+id).html('('+res+')');
                        }
                    }
                })
            }
        })

        $(document).on('click', '.score_decrease', function(){
            let id = this.id;
            id = id.split('-')[1];
            let score = $('#review_number-'+id).html();
            let score_decrease = score;
            let min_condition = (parseFloat(score) <= 1) ? false : true;
            if(min_condition){
                score_decrease = parseFloat(score) - 1;

                $.ajax({
                    type: 'GET',
                    url: "{{ url('/teacher/score_update') }}",
                    data: {post_id: id, score_value: score_decrease},
                    success: function(res){
                        $('#review_number-'+id).html(score_decrease);
                        if(parseInt(res) > 0){
                            $('#score_count-'+id).html('('+res+')');
                        }
                    }
                })
            }
        })

        function comment_edit_delete_option(id) {
            // alert(id);
            document.getElementById("comment-edit-delete-content_"+id).classList.toggle("show");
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

        function edit_comment(id, comment){
            // alert(id+comment);
            $('.comment-edit-modal').trigger('click');
            $('#comment_id').val(id);
            $('#comment').val(comment);
        }

        $(document).on('click', '.comment_update', function(){

            $(this).html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>')

            let comment_id = $('#comment_id').val();
            let comment = $('#comment').val();
            let csrf_token = $('input[name="_token"]').val();

            var form_data = new FormData();
            form_data.append("comment_id", comment_id);
            form_data.append("comment", comment);
            form_data.append("_token", csrf_token);
            // alert(form_data);

            $.ajax({
                url: "{{ url('teacher/update_post_comment') }}",
                type:"POST",
                // dataType : 'json',
                processData : false,
                contentType: false,
                data: form_data,
                success: function(response){
                    console.log(response);
                    $('.input-element').removeClass('invalid');
                    $('.invalid-message').html('');
                    if($.isEmptyObject(response.error)){
                        $.toast({
                            heading: 'Success',
                            text: '<span style="font-size:14px">Your data seved successfully.</span>',
                            icon: 'success',
                            bgColor : '#12AF1E',
                            // hideAfter : false,
                            hideAfter : 2000,
                            stack : 15,
                            textColor : '#fff',
                            textAlign : 'left',
                            position : 'top-right'
                        });

                        setTimeout(function(){
                            location.reload();
                        }, 2000);

                    }else{
                        printErrorMsg(response.error);
                    }
                },
                complete: function () {
                    $('.comment_update').html('Update');
                }
            });

        })

        function delete_comment(id){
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
                    window.location.href = "{{ url('teacher/comment_delete') }}/"+id;
                }
            })
        }

        function edit_delete_option(id) {
            // alert(id);
            document.getElementById("edit-delete-content_"+id).classList.toggle("show");
        }

        window.onclick = function(event) {
            if (!event.target.matches('.edit_delete_button')) {
                var dropdowns = document.getElementsByClassName("edit-delete-content");
                var i;
                for (i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
                }
            }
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

        function delete_content(id){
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
                    window.location.href = "{{ url('teacher/content_delete') }}/"+id;
                }
            })
        }

        function clear_space(id){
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
                    window.location.href = "{{ url('teacher/clear_space') }}/"+id;
                }
            })
        }

        @if (\Session::has('comment_deleted'))
            $.toast({
                heading: 'Success',
                text: "<span style='font-size:14px'>{{ \Session::get('comment_deleted') }}</span>",
                icon: 'success',
                bgColor : '#12AF1E',
                // hideAfter : false,
                hideAfter : 2000,
                stack : 15,
                textColor : '#fff',
                textAlign : 'left',
                position : 'top-right'
            });
        @endif


        @if (\Session::has('content_deleted'))
            $.toast({
                heading: 'Success',
                text: "<span style='font-size:14px'>{{ \Session::get('content_deleted') }}</span>",
                icon: 'success',
                bgColor : '#12AF1E',
                // hideAfter : false,
                hideAfter : 2000,
                stack : 15,
                textColor : '#fff',
                textAlign : 'left',
                position : 'top-right'
            });
        @endif

        @if (\Session::has('clear_space'))
            $.toast({
                heading: 'Success',
                text: "<span style='font-size:14px'>{{ \Session::get('clear_space') }}</span>",
                icon: 'success',
                bgColor : '#12AF1E',
                // hideAfter : false,
                hideAfter : 2000,
                stack : 15,
                textColor : '#fff',
                textAlign : 'left',
                position : 'top-right'
            });
        @endif

        $(document).on('click', '.show_more_comment_btn', function(e){
            let post_id = this.id;
            post_id = post_id.split('-')[1];
            $('.more_comment-'+post_id).removeClass('more_comment_hide');
            $('#show_more-'+post_id).addClass('hide_show_more_button');
            $('#less_more-'+post_id).removeClass('hide_less_more_button');
        })

        $(document).on('click', '.less_more_comment_btn', function(e){
            let post_id = this.id;
            post_id = post_id.split('-')[1];

            $('.more_comment-'+post_id).addClass('more_comment_hide');
            $('#show_more-'+post_id).removeClass('hide_show_more_button');
            $('#less_more-'+post_id).addClass('hide_less_more_button');
        })

        function show_search_video_popup(){
            $('#search_video_input').val('');
            // $('#image_search').val('');
            // $('#total_hits').val('');
            // $('#show_hits').val('');
            // $('#page_number').val('');
            // $('.load_more_btn').css('display','none');
            // $('.popup-search-video-full-wrapper').fadeIn();
            // $('body').css('overflow', 'hidden');
            // $('#searchVideo').trigger('click');
            $('.search_video_result').html('');
            document.getElementById('searchVideo').click();
        }

        function search_content_video_api(){
            let query = $('#search_video_input').val();

            let video = '';

            $('.full_page_overlay').css('display','block');

            fetch("https://www.googleapis.com/youtube/v3/search?key=AIzaSyD724t0-YjNTzH2GoK5kMsZNdwpL--mba8&q="+query+ "&type=video&part=snippet&maxResults=20")
            .then(response => response.json())
            .then(result => {
                // console.log(result);
                // console.log(result);
                $('.full_page_overlay').css('display','none');

                $('.search_video_result').html('');
                result.items.forEach(item=>{
                    // console.log(item);

                    let thumbnails = item.snippet.thumbnails.high.url;
                    $('.search_video_result:last').append(
                        `
                        <div class="video_item">
                            <iframe width="100%" height="345" src="https://www.youtube.com/embed/${item.id.videoId}"></iframe>
                            <div id="https://www.youtube.com/embed/${item.id.videoId}" class="video_title">${item.snippet.title}</div>
                        </div>
                        `
                    );

                    // console.log(item);
                })
            })
            .catch(error => console.log('error', error));
        }
        /*
        $(document).on('change', '#search_video_input', function(){
            let query = $(this).val();

            let video = '';

            $('.full_page_overlay').css('display','block');

            fetch("https://www.googleapis.com/youtube/v3/search?key=AIzaSyD724t0-YjNTzH2GoK5kMsZNdwpL--mba8&q="+query+ "&type=video&part=snippet&maxResults=20")
            .then(response => response.json())
            .then(result => {
                // console.log(result);
                // console.log(result);
                $('.full_page_overlay').css('display','none');

                $('.search_video_result').html('');
                result.items.forEach(item=>{
                    // console.log(item);

                    let thumbnails = item.snippet.thumbnails.high.url;
                    $('.search_video_result:last').append(
                        `
                        <div class="video_item">
                            <iframe width="100%" height="345" src="https://www.youtube.com/embed/${item.id.videoId}"></iframe>
                            <div id="https://www.youtube.com/embed/${item.id.videoId}" class="video_title">${item.snippet.title}</div>
                        </div>
                        `
                    );

                    // console.log(item);
                })
            })
            .catch(error => console.log('error', error));
        })
        */
        // video_embed_url
        $(document).on('click', '.video_title', function(){
            let id = this.id;
            $('#video_embed_url').val(id);
            $('.btn-close').trigger('click');
            $('.search_video_result').html('');
        })

        function show_image_content_search_box(){
            $('#search_content_image_input').val('');
            // $('#image_search').val('');
            $('#query_hit2').val('');
            $('#total_hits2').val('');
            $('#show_hits2').val('');
            $('#page_number2').val('');
            $('.load_more_btn2').css('display','none');
            // $('.popup-search-video-full-wrapper').fadeIn();
            // $('body').css('overflow', 'hidden');
            // $('#searchVideo').trigger('click');
            $('.search_content_image_result').html('');
            document.getElementById('searchContentImage').click();
        }

        async function search_content_image_api(){
            let page = 0;
            let query = $('#search_content_image_input').val();
            let query_hit = $('#query_hit2').val();
            if(query == query_hit){
                page = $('#page_number2').val() == '' ? 1 : parseInt($('#page_number2').val())+parseInt(1);
            }else{
                page = 1;
                $('.search_content_image_result').empty();
            }

            if(parseInt(page) > 1){
                $('.load_more_btn2').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');
            }else{
                $('#searchContentImageBtn').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');
            }


            $('#query_hit2').val(query)

            let headersList = {
             "Accept": "*/*",
             "User-Agent": "Thunder Client (https://www.thunderclient.com)"
            }

            let response = await fetch("https://pixabay.com/api/?key=41734543-3f9928ea9949c779f9e7b2a70&q="+query+"&image_type=photo&per_page=50&page="+page, {
              method: "GET",
              headers: headersList
            });

            let data = await response.json();
            let show_hits = 0;
            if(query == query_hit){
                show_hits = $('#show_hits').val() == '' ? 0 : $('#show_hits').val();
            }

            let images = data.hits
            let countHits = parseInt(Object.keys(images).length) + parseInt(show_hits);
            $('#total_hits2').val(data.totalHits);
            $('#show_hits2').val(countHits);
            $('#page_number2').val(page);
            let image_data = '';
            $.each(images, function(key,val){
                // console.log(key);
                image_data += `
                    <div class="search_image_item search_image_item2">
                        <img src="${val.previewURL}"/>
                    </div>
                `;
            })
            $('.search_content_image_result').append(image_data);
            if(parseInt(data.totalHits) == parseInt(countHits)){
                $('.load_more_btn2').css('display','none');
            }else{
                $('.load_more_btn2').css('display','inline-block');
            }
            console.log(data);
            if(parseInt(page) > 1){
                $('.load_more_btn2').html('Load more');
            }else{
                $('#searchContentImageBtn').html('Search');
            }

        }

        $(document).on('click', '.search_image_item2 img', function(){
            $('#space-content-image-post-close').trigger('click');
            let image_link = $(this).attr('src');
            $('#content_image_link').val(image_link);
        })

        $(document).on('click', '.new_post_btn', function(){
            let id = this.id;
            let content_id = id.split('-')[1];
            $('#content_id').val(content_id);
            $('#newPostModal').css('display', 'block');
            $('.full_page_overlay2').css('display','block');
        })

        $(document).on('click', '.newPostClose', function(){
            $('#newPostModal').css('display', 'none');
            $('.full_page_overlay2').css('display','none');
        })

        $(document).on('click', '#search_content_btn', function(){
            $('#postContentModal').css('display', 'block');
            $('#search_post_content_image').val('');
            $('#search_post_content_video').val('');
            $('#query_hit').val('');
            $('#post_content_video_result').html('');
            $('#post_content_image_result').empty();
            $('.load_more_btn').css('display','none');
        })

        async function search_image_api(){
            let page = 0;
            let query = $('#search_post_content_image').val();
            let query_hit = $('#query_hit').val();
            if(query == query_hit){
                page = $('#page_number').val() == '' ? 1 : parseInt($('#page_number').val())+parseInt(1);
            }else{
                page = 1;
                $('#post_content_image_result').empty();
            }

            if(parseInt(page) > 1){
                $('.load_more_btn').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');
            }else{
                $('#post-content-image-search-btn').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');
            }


            $('#query_hit').val(query)

            let headersList = {
             "Accept": "*/*",
             "User-Agent": "Thunder Client (https://www.thunderclient.com)"
            }

            let response = await fetch("https://pixabay.com/api/?key=41734543-3f9928ea9949c779f9e7b2a70&q="+query+"&image_type=photo&per_page=50&page="+page, {
              method: "GET",
              headers: headersList
            });

            let data = await response.json();
            let show_hits = 0;
            if(query == query_hit){
                show_hits = $('#show_hits').val() == '' ? 0 : $('#show_hits').val();
            }

            let images = data.hits
            let countHits = parseInt(Object.keys(images).length) + parseInt(show_hits);
            $('#total_hits').val(data.totalHits);
            $('#show_hits').val(countHits);
            $('#page_number').val(page);
            let image_data = '';
            $.each(images, function(key,val){
                // console.log(key);
                image_data += `
                    <div class="search_image_item">
                        <img src="${val.previewURL}"/>
                    </div>
                `;
            })
            $('#post_content_image_result').append(image_data);
            if(parseInt(data.totalHits) == parseInt(countHits)){
                $('.load_more_btn').css('display','none');
            }else{
                $('.load_more_btn').css('display','inline-block');
            }
            console.log(data);
            if(parseInt(page) > 1){
                $('.load_more_btn').html('Load more');
            }else{
                $('#post-content-image-search-btn').html('Search');
            }

        }

        $(document).on('click', '.search_image_item img', function(){
            $('#postContentModal').css('display', 'none');
            let image_link = $(this).attr('src');
            $('#content_type').val('0');
            $('#api_link').val(image_link);
        })

        function search_video_api(){
            let query = $('#search_post_content_video').val();

            let video = '';

            $('#post-content-video-search-btn').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');

            fetch("https://www.googleapis.com/youtube/v3/search?key=AIzaSyD724t0-YjNTzH2GoK5kMsZNdwpL--mba8&q="+query+ "&type=video&part=snippet&maxResults=20")
            .then(response => response.json())
            .then(result => {
                // console.log(result);
                // console.log(result);

                $('#post_content_video_result').html('');
                result.items.forEach(item=>{
                    // console.log(item);

                    let thumbnails = item.snippet.thumbnails.high.url;
                    $('#post_content_video_result:last').append(
                        `
                        <div class="video_item">
                            <iframe width="100%" height="200" src="https://www.youtube.com/embed/${item.id.videoId}"></iframe>
                            <div id="https://www.youtube.com/embed/${item.id.videoId}" class="video_title2">${item.snippet.title}</div>
                        </div>
                        `
                    );

                    // console.log(item);
                })
            })
            .catch(error => console.log('error', error));
            $('#post-content-video-search-btn').html('Search');
        }

        $(document).on('click', '.video_title2', function(){
            let id = this.id;
            $('#api_link').val(id);
            $('#content_type').val('1');
            $('#search_post_content_video').val('');
            $('#postContentModal').css('display', 'none');
            $('#post_content_video_result').html('');
        })

        $(document).on('click', '.contentClose', function(){
            $('#postContentModal').css('display', 'none');
        })

        $(document).on('click', '#add_more_poll_btn', function(){
            $('#newPollModal').css('display', 'block');
            $('.full_page_overlay2').css('display','block');
        })

        $(document).on('click', '.newPollClose', function(){
            $('#newPollModal').css('display', 'none');
            $('.full_page_overlay2').css('display','none');
        })

        $(document).on('click', '#savePoll', function(){

            let newPollQuestion = $('#newPollQuestion').val();

            let newPollA = $('#newPollA').val();
            let newPollB = $('#newPollB').val();

            if(newPollQuestion.length == 0 || newQuizA.length == 0 || newQuizB.length == 0){
                alert('MCQ fields are required.');
            }
            else{
                var load_content_poll_question = JSON.parse(localStorage.getItem('content_poll_question'));

                if(load_content_poll_question === null || typeof load_content_poll_question === "undefined"){

                    let question = [
                        {
                            question: newPollQuestion,
                            choices: {A:newPollA, B:newPollB},
                            answer: 'B',
                            answer_text: newPollB,
                            type: 'multiple_choice'
                        }
                    ]

                    localStorage.setItem("content_poll_question", JSON.stringify(question));

                }else{

                    let question = {
                        question: newPollQuestion,
                        choices: {A:newPollA, B:newPollB},
                        answer: 'B',
                        answer_text: newPollB,
                        type: 'multiple_choice'
                    }

                    load_content_poll_question.push(question);

                    localStorage.setItem("content_poll_question", JSON.stringify(load_content_poll_question));
                }

                $('#newPollModal').css('display', 'none');
                $('.full_page_overlay2').css('display','none');
                $('#newPollQuestion').val('');

                $('#newPollA').val('');
                $('#newPollB').val('');
                show_content_poll_question();

            }


        })

        function show_content_poll_question(){

            var load_content_poll_question = JSON.parse(localStorage.getItem('content_poll_question'));

            if(load_content_poll_question === null || typeof load_content_poll_question === "undefined"){

            }else{

                var i=1;
                var display_question_answer = '';

                $.each(load_content_poll_question, function(key1,val1){

                    display_question_answer += `
                        <div class="ask-question">
                            <span><img src="{{ URL::asset('assets/images/content-guest/ask-question.svg') }}" alt="ask question"></span>
                            <span>Ask Question</span>
                            <span class="poll_question_remove_btn" id="quiz_remove-${key1}"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <span class="ans-to-the-question">
                            ${val1.question}
                        </span>
                    `;

                    var answer = val1.choices;
                    var j=1;
                    $.each(answer, function(key2,val2){
                        var checked = '';
                        if(val1.answer != ''){
                            if(val1.answer == key2){
                                checked = 'checked';
                            }else{
                                checked = '';
                            }
                        }else{
                            checked = '';
                        }

                        display_question_answer += `
                            <div class="question-and-answer">
                                <label for="mcq-${i}_ans-${j}" style="width: 100%;">
                                    <div class="answer-a ans-hover">
                                        <div class="ans-main-content">
                                            <span class="serial-a">${key2.toUpperCase()}</span>
                                            <span class="ans-content-a">${val2}</span>
                                        </div>
                                        <input type="hidden" value="${key2.toUpperCase()}" id="mcq_answer-${i}${j}"/>
                                        <input type="hidden" value="${val2}" id="mcq_answer_text-${i}${j}"/>
                                        <input type="radio" ${checked} data-key="${key1}" id="mcq-${i}_ans-${j}" name="quiz_ans-${i}" class="ans-check poll-radio-btn">
                                    </div>
                                </label>
                            </div>
                        `;
                        j++;
                    })

                    i++;
                })
                $('.poll_question_box').html(display_question_answer);
            }

            // console.log(load_content_poll_question);
        }

        $(document).on('change', '.poll-radio-btn', function(e){
            let id = this.id;
            let part_one = id.split('_')[0];
            let part_two = id.split('_')[1];
            let one = part_one.split('-')[1];
            let two = part_two.split('-')[1];
            let answer = $('#mcq_answer-'+one+two).val();
            let answer_text = $('#mcq_answer_text-'+one+two).val();
            let index = $(this).attr('data-key');

            var load_content_poll_question = JSON.parse(localStorage.getItem('content_poll_question'));

            load_content_poll_question[index].answer = answer;
            load_content_poll_question[index].answer_text = answer_text;

            localStorage.setItem("content_poll_question", JSON.stringify(load_content_poll_question));
            // console.log(entry_question_object.manual_question.mcq);
            // alert(index);
        })

        /*
        $(document).on('click', '.yes_click', function(){
            let id = this.id;
            let index = id.split('-')[1];

            var load_content_poll_question = JSON.parse(localStorage.getItem('content_poll_question'));

            if(load_content_poll_question === null || typeof load_content_poll_question === "undefined"){

            }else{

                load_content_poll_question[index].yes = 1;
                load_content_poll_question[index].no = 0;

                localStorage.setItem("content_poll_question", JSON.stringify(load_content_poll_question));
            }

            show_content_poll_question();
            // alert(id);
        })

        $(document).on('click', '.no_click', function(){
            let id = this.id;
            let index = id.split('-')[1];

            var load_content_poll_question = JSON.parse(localStorage.getItem('content_poll_question'));

            if(load_content_poll_question === null || typeof load_content_poll_question === "undefined"){

            }else{

                load_content_poll_question[index].yes = 0;
                load_content_poll_question[index].no = 1;

                localStorage.setItem("content_poll_question", JSON.stringify(load_content_poll_question));
            }

            show_content_poll_question();
            // alert(id);
        })
        */

        $(document).on('click', '.poll_question_remove_btn', function(){
            let id = this.id;
            let index = id.split('-')[1];

            var load_content_poll_question = JSON.parse(localStorage.getItem('content_poll_question'));

            if(load_content_poll_question === null || typeof load_content_poll_question === "undefined"){

            }else{

                load_content_poll_question.splice(index, 1);

                localStorage.setItem("content_poll_question", JSON.stringify(load_content_poll_question));
            }
            show_content_poll_question();
        })

        show_content_poll_question();


        let quiz_question_object = {
            mcq : []
        }

        var quiz_question = JSON.parse(localStorage.getItem("quiz_question"));
        // console.log(quiz_question);

        if(quiz_question === null || typeof quiz_question === "undefined"){
            entry_quiz_question_object = quiz_question_object;
        }else{

            entry_quiz_question_object = quiz_question;
            show_content_quiz_question();
        }

        $(document).on('click', '#add_more_quiz_btn', function(){
            $('#newQuizModal').css('display', 'block');
            $('.full_page_overlay2').css('display','block');
        })

        $(document).on('click', '.newQuizClose', function(){
            $('#newQuizModal').css('display', 'none');
            $('.full_page_overlay2').css('display','none');
        })

        $(document).on('click', '#saveQuiz', function(){

            let newQuizQuestion = $('#newQuizQuestion').val();
            let newQuizA = $('#newQuizA').val();
            let newQuizB = $('#newQuizB').val();
            let newQuizC = $('#newQuizC').val();
            let newQuizD = $('#newQuizD').val();

            if(newQuizQuestion.length == 0 || newQuizA.length == 0 || newQuizB.length == 0 || newQuizC.length == 0 || newQuizD.length == 0){
                alert('MCQ fields are required.');
            }else{

                let question_answer = {
                    question: newQuizQuestion,
                    choices: {A:newQuizA, B:newQuizB, C:newQuizC, D:newQuizD},
                    answer: 'D',
                    answer_text: newQuizD,
                    type: 'multiple_choice'
                }

                entry_quiz_question_object.mcq.push(question_answer);

                localStorage.setItem("quiz_question", JSON.stringify(entry_quiz_question_object));

                $('#newQuizModal').css('display', 'none');
                $('.full_page_overlay2').css('display','none');
                $('#newQuizQuestion').val('');
                $('#newQuizA').val('');
                $('#newQuizB').val('');
                $('#newQuizC').val('');
                $('#newQuizD').val('');

                show_content_quiz_question();

            }


        })

        function show_content_quiz_question(){
            var quiz_question = JSON.parse(localStorage.getItem("quiz_question"));
            entry_quiz_question_object = quiz_question;

            let mcq = entry_quiz_question_object.mcq;
            console.log(mcq);
            var i=1;
            var display_question_answer = '';
            $.each(mcq, function(key1,val1){

                display_question_answer += `
                    <div class="ask-question">
                        <span><img src="{{ URL::asset('assets/images/content-guest/ask-question.svg') }}" alt="ask question"></span>
                        <span>Ask Question</span>
                        <span class="quiz_question_remove_btn" id="quiz_remove-${key1}"><i class="fa-solid fa-xmark"></i></span>
                    </div>
                    <span class="ans-to-the-question">
                        ${val1.question}
                    </span>
                `;

                var answer = val1.choices;
                var j=1;
                $.each(answer, function(key2,val2){
                    var checked = '';
                    if(val1.answer != ''){
                        if(val1.answer == key2){
                            checked = 'checked';
                        }else{
                            checked = '';
                        }
                    }else{
                        checked = '';
                    }

                    display_question_answer += `
                        <div class="question-and-answer">
                            <label for="mcq-${i}_ans-${j}" style="width: 100%;">
                                <div class="answer-a ans-hover">
                                    <div class="ans-main-content">
                                        <span class="serial-a">${key2.toUpperCase()}</span>
                                        <span class="ans-content-a">${val2}</span>
                                    </div>
                                    <input type="hidden" value="${key2.toUpperCase()}" id="mcq_answer-${i}${j}"/>
                                    <input type="hidden" value="${val2}" id="mcq_answer_text-${i}${j}"/>
                                    <input type="radio" ${checked} data-key="${key1}" id="mcq-${i}_ans-${j}" name="quiz_ans-${i}" class="ans-check quiz-radio-btn">
                                </div>
                            </label>
                        </div>
                    `;
                    j++;
                })

                i++;
            })
            $('.quiz_question_box').html(display_question_answer);
            // console.log(entry_quiz_question_object)
        }

        $(document).on('change', '.quiz-radio-btn', function(e){
            let id = this.id;
            let part_one = id.split('_')[0];
            let part_two = id.split('_')[1];
            let one = part_one.split('-')[1];
            let two = part_two.split('-')[1];
            let answer = $('#mcq_answer-'+one+two).val();
            let answer_text = $('#mcq_answer_text-'+one+two).val();
            let index = $(this).attr('data-key');

            entry_quiz_question_object.mcq[index].answer = answer;
            entry_quiz_question_object.mcq[index].answer_text = answer_text;

            localStorage.setItem("quiz_question", JSON.stringify(entry_quiz_question_object));
            // console.log(entry_question_object.manual_question.mcq);
            // alert(index);
        })

        $(document).on('click', '.quiz_question_remove_btn', function(){
            let id = this.id;
            let index = id.split('-')[1];

            var load_content_quiz_question = JSON.parse(localStorage.getItem('quiz_question'));

            if(load_content_quiz_question === null || typeof load_content_quiz_question === "undefined"){

            }else{
                let mcq = load_content_quiz_question.mcq;
                mcq.splice(index, 1);

                load_content_quiz_question.mcq = mcq;

                localStorage.setItem("quiz_question", JSON.stringify(load_content_quiz_question));
            }
            show_content_quiz_question();
        })

        document.getElementById('timeSet').addEventListener('click', function() {
          var popup = document.querySelector('.set-time-popup');
          popup.style.display = 'block';
        });

        document.getElementById('timeSetcancel').addEventListener('click', function() {
          var popup = document.querySelector('.set-time-popup');
          popup.style.display = 'none';
        });

        function resetSelections() {
          var timeSelects = document.querySelectorAll('.time-select');
          timeSelects.forEach(function(select) {
            select.classList.remove('time-selected');
          });
        }

        document.getElementById('hourSelect').addEventListener('click', function(e) {
          resetSelections();
          e.target.classList.add('time-selected');
        });

        document.getElementById('minuteSelect').addEventListener('click', function(e) {
          resetSelections();
          e.target.classList.add('time-selected');
        });

        document.getElementById('secondSelect').addEventListener('click', function(e) {
          resetSelections();
          e.target.classList.add('time-selected');
        });

        document.getElementById('timesave').addEventListener('click', function() {
          var selectedHour = document.querySelector('#hourSelect .time-selected span').innerText;
          var selectedMinute = document.querySelector('#minuteSelect .time-selected span').innerText;
          var selectedSecond = document.querySelector('#secondSelect .time-selected span').innerText;

          var selectedTime = selectedHour + ':' + selectedMinute + ':' + selectedSecond;
          var timeSetButton = document.getElementById('timeSet');
          timeSetButton.innerHTML = '<i class="far fa-clock clock-margin"></i>Set Time: ' + selectedTime;

          var popup = document.querySelector('.set-time-popup');
          popup.style.display = 'none';
        });


        $(".user-btn-responses").click(function() {
            let data_content_id = $(this).attr('data-content_id');
            let content_id = data_content_id.split('-')[1];
            $("#user-response-area_"+content_id).show();
            $("#question-area_"+content_id).hide();
            $("#poll-area_"+content_id).hide();
        });
        $(".user-btn-quiz").click(function() {
            let data_content_id = $(this).attr('data-content_id');
            let content_id = data_content_id.split('-')[1];
            $("#question-area_"+content_id).show();
            $("#user-response-area_"+content_id).hide();
            $("#poll-area_"+content_id).hide();
        });
        $(".user-btn-poll-summery").click(function() {
            let data_content_id = $(this).attr('data-content_id');
            let content_id = data_content_id.split('-')[1];
            $("#poll-area_"+content_id).show();
            $("#question-area_"+content_id).hide();
            $("#user-response-area_"+content_id).hide();
        });
        $(".user-btn-click").click(function() {
            $(".user-btn-click").removeClass("user-respons-active");
            $(this).addClass("user-respons-active");
        });

        function generateQRCode(id){
            // $.ajax({
            //     type: 'GET',
            //     url: "{{ url('/teacher/guest_invitation') }}",
            //     data: {space_id: id},
            //     success: function(res){
            //         $('#guest-invite-qr-code')
            //     }
            // })

        }

    </script>
</body>

</html>
