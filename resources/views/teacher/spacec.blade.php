<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Space</title>
    <!-- font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cute+Font&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="/assets/space/font/stylesheet.css">

    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.css" rel="stylesheet">
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.15.0/dist/katex.min.css">
    <!-- custom css -->
    <link rel="stylesheet" href="/assets/space/css/styles.css">
    <link rel="stylesheet" href="/assets/space/css/space.css">
    <link rel="stylesheet" href="/assets/space/css/responsive.css">
</head>

<body>
    <!-- header wrapper -->
    <div class="latest_navbar_wrapper" style="background-color: {{ $data->slidebar }};">
        <div class="container-fluid px-6">
            <!-- navbar -->
            <div class="latest_navbar d-flex justify-content-between align-items-center">
                <!-- navbar left content side -->
                <div class="nav-left">
                    <!-- back button -->
                    @if (Auth::user()->guest == 0)
                        <button class="backbutton" onclick="goBack()">
                            <i class="fa-solid fa-arrow-left"></i>
                        </button>
                    @endif
                    <!-- user information area -->
                    <div
                        class="user_information_area position-relative d-flex justify-content-between align-items-center">
                        <div class="information">
                            <div class="top">
                                <h1>{{ $data->name }}</h1>
                                {{-- <h1>{{ Auth::user()->uid }}</h1> --}}
                                <div class="separator"></div>
                                <div class="create_time_area d-flex justify-content-start align-items-center">
                                    <p><span>Created on </span>{{ date('d M, Y', strtotime($data->created_at)) }}</p>
                                    <div class="dot"></div>
                                    <p><i class="fa-regular fa-clock"></i>
                                        {{ date('h:i a', strtotime($data->created_at)) }}</p>
                                </div>
                            </div>
                            {{-- <div class="bottom">
                                <p>{{ $data->description }}</p>
                            </div> --}}
                        </div>
                        <button>
                            <i class="fa-solid fa-angle-down"></i>
                        </button>

                        <!-- ================================= -->
                        <!-- user details drop down area start -->
                        <!-- ================================= -->
                        <div class="user_dropdown_area">
                            <div class="title " id="userDetailsnav">
                                <ul>
                                    <li class="active descriptionbtn">

                                        description

                                    </li>
                                    @if ($data->thr_id == Auth::user()->uid)
                                        <li class="settingsbtn">

                                            settings

                                        </li>
                                        <li class="classmatebtn">

                                            Guest List

                                        </li>
                                    @endif
                                </ul>
                            </div>
                            <div class="main_content">
                                <!-- description area start -->
                                <div class="description_area" id="dDescription">
                                    <div class=" inner_area d-flex justify-content-between align-items-center">
                                        <div class="left-side">
                                            <!-- user name area  -->
                                            <div class="items_area d-flex justify-content-between align-items-center">
                                                <div class="inner d-flex align-items-center">
                                                    <span>{{ mb_substr($owner->name, 0, 1) }}</span>
                                                    <h1>{{ $owner->name }}</h1>
                                                </div>
                                                {{-- <button class="edit">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button> --}}
                                            </div>
                                            <!-- user description area  -->
                                            <div class="items_area ">
                                                <div class="inner d-flex align-items-center justify-content-between">
                                                    <h2>description</h2>
                                                    {{-- <button class="edit">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button> --}}
                                                </div>
                                                <p>{{ $data->description }}</p>

                                            </div>
                                        </div>
                                        @if ($data->thr_id == Auth::user()->uid)
                                            <div class="border"></div>
                                            <div class="right-side">
                                                <ul>
                                                    {{-- <li id="link_id" onclick="copylink()">
                                                        <div class="content">
                                                            Student Invitation
                                                        </div>
                                                        <a href="#">
                                                            <img src="/assets/space/images/share.svg" alt="">
                                                        </a>
                                                    </li> --}}
                                                    <li data-bs-toggle="modal" data-bs-target="#shareScreen">
                                                        <div class="content" onclick="qrGen()">
                                                            Guest Invitation
                                                        </div>
                                                        <a href="#">
                                                            <img src="/assets/space/images/user-add.svg" alt="">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <div class="content">
                                                            Space Report
                                                        </div>
                                                        <a href="/teacher/space_report/{{ $data->id }}"
                                                            target="_blank">
                                                            <img src="/assets/space/images/report.svg" alt="">
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <div class="content">
                                                            <div class="user-image-area">
                                                                @isset($t[0]->profile)
                                                                    <a href="#">
                                                                        <img src="{{ \App\Helpers\MyHelper::getProfile($t[0]->profile, $t[0]->gender) }}"
                                                                            alt="">
                                                                    </a>
                                                                @endisset
                                                                @isset($t[1]->profile)
                                                                    <a href="#">
                                                                        <img src="{{ \App\Helpers\MyHelper::getProfile($t[1]->profile, $t[1]->gender) }}"
                                                                            alt="">
                                                                    </a>
                                                                @endisset
                                                                @isset($t[2]->profile)
                                                                    <a href="#">
                                                                        <img src="{{ \App\Helpers\MyHelper::getProfile($t[2]->profile, $t[2]->gender) }}"
                                                                            alt="">
                                                                    </a>
                                                                @endisset
                                                                @isset($t[3]->profile)
                                                                    <a href="#">
                                                                        <img src="{{ \App\Helpers\MyHelper::getProfile($t[3]->profile, $t[3]->gender) }}"
                                                                            alt="">
                                                                    </a>
                                                                @endisset

                                                            </div>
                                                        </div>
                                                        <a href="#" id="total_live">
                                                            {{ $total }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <!-- description area end -->
                                <!-- settings area start -->
                                <div class="description_area settings-area" id="dSettings">
                                    <div class=" inner_area d-flex justify-content-between align-items-center">
                                        <div class="left-side">
                                            <!-- title area  -->
                                            <h3>title</h3>
                                            <div class="items_area d-flex justify-content-between align-items-center">
                                                <input type="text" class="form-control" id="title"
                                                    value="{{ $data->name }}">
                                            </div>
                                            <!-- user description area  -->
                                            <h3>desription</h3>
                                            <div class="items_area ">
                                                <textarea name="" id="desc" cols="25" rows="10">{{ $data->description }}</textarea>
                                            </div>
                                            <div class="border"></div>

                                            <!-- APPERANCE area start -->
                                            <div class="apperance_area">
                                                <h1>APPERANCE</h1>
                                                <ul>
                                                    <li>
                                                        <div class="left">
                                                            Wallpaper
                                                        </div>
                                                        <button>
                                                            <img src="{{ $data->background }}" data-bs-toggle="modal"
                                                                id="img_box" data-bs-target="#wall_modal">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>
                                                    </li>
                                                    {{-- <li>
                                                        <div class="left">
                                                            Side Panel Color
                                                        </div>
                                                        <div class="color-chooser">
                                                            <input class="side-pannel-color sidebar_color"
                                                                type="color" id="slide_color"
                                                                value="{{ $data->slidebar }}"
                                                                colorpick-eyedropper-active="true">
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="left">
                                                            font Color
                                                        </div>
                                                        <div class="color-chooser">
                                                            <input class="side-pannel-color sidebar_color"
                                                                type="color" id="slide_font_color"
                                                                value="{{ $data->slidebar_font }}"
                                                                colorpick-eyedropper-active="true">
                                                        </div>
                                                    </li> --}}
                                                </ul>
                                            </div>
                                        </div>

                                        <!-- setting item area start -->
                                        <div class="right-side" style="padding-top: 30px;">
                                            <ul>
                                                <li class="setting-item">
                                                    <h1>Contribute</h1>
                                                    <button class="onOfbtn @if ($data->post) on @endif"
                                                        data-id="post">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>Like</h1>
                                                    <button
                                                        class="onOfbtn @if ($data->like_btn) on @endif>"
                                                        data-id="like_btn">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>Rating</h1>
                                                    <button class="onOfbtn @if ($data->rating) on @endif"
                                                        data-id="rating">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>Score</h1>
                                                    <button
                                                        class="onOfbtn @if ($data->check_btn) on @endif"
                                                        data-id="check_btn">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>comment</h1>
                                                    <button
                                                        class="onOfbtn @if ($data->comment) on @endif"
                                                        data-id="comment">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>hide username</h1>
                                                    <button
                                                        class="onOfbtn @if ($data->username == 0) on @endif"
                                                        data-id="username">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>Lock Activity</h1>
                                                    <button
                                                        class="onOfbtn @if ($data->activity) on @endif"
                                                        data-id="activity" id="activity_lock">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>Reactions</h1>
                                                    <button
                                                        class="onOfbtn @if ($data->reactions) on @endif"
                                                        data-id="reactions">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!-- settings area end -->
                                <div class="description_area settings-area" id="tClassmate"
                                    style="display: none; height: 350px; overflow-y: scroll; overflow-x: hidden">
                                    <div class="row">
                                        <div class="respons-table-head">
                                            <div class="respons-table-columns">
                                                <span>Action</span>
                                            </div>
                                            <div class="respons-table-columns">
                                                <span>Name</span>
                                            </div>
                                            <div class="respons-table-columns">
                                                <span>Profile</span>
                                            </div>

                                        </div>
                                        <div id="guest_list">
                                            @foreach ($t as $r)
                                                <div class="respons-table-data">
                                                    <div class="respons-table-data-columns" style="color: #A0A3BD">
                                                        @if ($r->id == Auth::user()->uid)
                                                            (Creator)
                                                        @else
                                                            <i class="fas fa-trash"
                                                                onclick="guestRemove('{{ $r->gid }}', '{{ $r->name }}')"></i>
                                                        @endif
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <span>{{ $r->name }}</span>
                                                    </div>
                                                    <div class="respons-table-data-columns">
                                                        <img src="{{ \App\Helpers\MyHelper::getProfile($r->profile, $r->gender) }}"
                                                            style="width: 40px">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ================================= -->
                        <!-- user details drop down area end -->
                        <!-- ================================= -->

                    </div>
                    <!-- post btn -->
                    @if ($data->thr_id == Auth::user()->uid)
                        <button type="button" class="post_btn" onclick="showCon()">
                            Add Content
                        </button>
                        <button class="qrcode_btn" data-bs-toggle="modal" data-bs-target="#shareScreen"
                            onclick="qrGen()">
                            <img src="/assets/space/images/qrcode.png" alt="">
                        </button>
                        <!-- delete btn -->
                        <button class="delete_btn" onclick="clearSpace()">
                            <img src="/assets/space/images/mingcute_delete-line.svg" alt="">
                        </button>
                    @endif
                </div>
                <!-- navbar right side -->
                <div class="nav-right ">
                    <div class=" inner_area position-relative d-flex justify-content-between align-items-center">
                        <div class="reaction_layout2" style="display: none">
                            <span id="total_re2">0</span>
                            <img class="fa-thumbs-up2" src="https://cdn-icons-png.flaticon.com/512/3415/3415739.png">
                            <div id="reaction-container-main2">
                            </div>
                        </div>
                        <!-- mobile view post btn -->
                        @if ($data->thr_id == Auth::user()->uid)
                            <button type="button" class="post_btn" onclick="showCon()">
                                Add Content
                            </button>
                        @endif
                        <!-- audio player -->
                        <div class="d-flex justify-content-between align-items-center" style="column-gap: 8px;">
                            <!-- import user song button -->
                            <button class="btn_bg_grey full_screen" onclick="fullScreen()">
                                <img src="https://cdn-icons-png.flaticon.com/512/4705/4705861.png" alt="disk"
                                    style="width: 30px">
                            </button>
                            @if (Auth::user()->guest == 0)
                                <button class="btn_bg_grey" data-bs-toggle="modal" data-bs-target="#importUser">
                                    <img src="/assets/space/images/playdisk.png" alt="disk">
                                </button>

                                <button
                                    class="audio_timer top_play_area btn_bg_grey d-flex justify-content-center align-items-center">
                                    <img id="musicAnimation2" src="/assets/space/images/audio_icon.svg">
                                    <h1 id="timerDisplay2">00:00</h1>
                                </button>
                            @endif
                        </div>
                        @if ($data->thr_id == Auth::user()->uid)
                            <button class="delete_btn" onclick="clearSpace()">
                                <img src="/assets/space/images/mingcute_delete-line.svg" alt="">
                            </button>
                        @endif
                        <!-- =================================== -->
                        <!-- timer and music dropdown area start -->
                        <!-- =================================== -->

                        <div class="timer-music-area">
                            <div class="inner-area">
                                <h1>timer and music</h1>

                                <div class="volume-area">
                                    <img src="/assets/space/images/mage_volume-up.svg" alt="">

                                    <!-- volume area -->
                                    <div class="volume">
                                        <input type="range" min="0" max="100" value="50"
                                            class="volume-range">

                                        <div class="bar-hoverbox">
                                            <div class="bar">
                                                <div class="bar-fill"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="border"></div>

                                <!-- show timer -->
                                <div class="timer-box">
                                    <h1 id="timerDisplay">00:00</h1>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" class="form-control" id="minutes"
                                            placeholder="Enter minutes">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" class="form-control" id="seconds"
                                            placeholder="Enter secounds">
                                    </div>
                                </div>
                                <div class="controller mt-2">
                                    <!-- add time -->
                                    <button class="add_time" onclick="addOneMinute()">
                                        + 1 min
                                    </button>
                                    <button class="playbtn" style="background: red" onclick="resetTimer()">
                                        <i class="fas fa-stop"></i>
                                    </button>
                                    <!-- play btn -->
                                    <button class="playbtn" id="startPauseButton" onclick="toggleTimer()">
                                        <i class="fa-solid fa-play"></i>
                                    </button>
                                </div>
                                <!-- player thumble -->
                                <div class="audio-thamble">
                                    <img id="musicAnimation" src="/assets/space/images/Artista.png" alt="">
                                    <img src="/assets/space/images/headphone.png" alt="">
                                </div>

                                <div class="songlist-area">
                                    <!-- song selector -->
                                    <div class="customSelectWrapper">
                                        <select name="" id="customSelect">
                                            {{-- <option value="{{ env('APP_URL') }}music/error.mp3">Funny Comedy</option> --}}
                                            <option value="{{ env('APP_URL') }}music/music_4.mp3">Funny Comedy
                                            </option>
                                            <option value="{{ env('APP_URL') }}music/music_1.mp3">Instrumental
                                                Undertone Music</option>
                                            <option value="{{ env('APP_URL') }}music/music_2.mp3">Neon Love (Cyberpunk
                                                EDM) INSTRUMENTAL</option>
                                            <option value="{{ env('APP_URL') }}music/music_3.mp3">Background Music
                                                (Instrumental)</option>

                                        </select>
                                    </div>


                                    <button class="playbtn" id="playBtn">
                                        <i class="fa-solid fa-play playicon"></i>
                                        <i class="fa-solid fa-pause pushicon"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="timer-music-area2">
                            <div class="inner-area">
                                <h1>New post</h1>
                                <form id="post_form">
                                    @csrf
                                    <input type="hidden" name="sid" value="{{ $data->id }}">
                                    <input type="hidden" name="image" id="post_image">
                                    <input type="hidden" name="type" value="0" id="post_type">
                                    <div class="form-group mt-3">
                                        <label for="">Title</label>
                                        <input type="text" class="form-control" name="subject"
                                            placeholder="Enter title">
                                    </div>
                                    <div id="attach_file">

                                    </div>
                                    <div class="mt-3">Upload File</div>
                                    <div class="upload-and-search-btn my-3">
                                        <button type="button" onclick="files()"
                                            style="width: fit-content; padding: 15px;"> <i class="fas fa-upload"></i>
                                            Upload Image</button>
                                        <button type="button" data-bs-toggle="modal"
                                            data-bs-target="#image_search" style="width: fit-content; padding: 15px;">
                                            <i class="fas fa-search"></i> Search Image</button>
                                    </div>
                                    <textarea name="description" id="editor1" cols="30" rows="2" placeholder="Write About Post..."></textarea>
                                    <div class="write-post-btn-area mt-3">
                                        <button class="write-post-btn" type="submit">Post</button>
                                        <button class="write-post-btn" type="reset" id="post_form_reset"
                                            style="display: none">reset</button>
                                    </div>
                                </form>
                            </div>
                        </div> --}}

                        <!-- ================================= -->
                        <!-- timer and music dropdown area end -->
                        <!-- ================================= -->
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- header wrapper end -->
    @if ($data->thr_id == Auth::user()->uid)
    <div class="floating-icon" id="floatingIcon" onclick="toggleSidebar()" style="background-color: {{ $data->slidebar }}; color: black">☰</div>
    @endif

    <div class="sidebar" id="sidebar" style="background-color: {{ $data->slidebar }};"">
        <div class="close-icon" onclick="toggleSidebar()" style="margin: 15px 0 !important">✖</div>
        <div class="card-container" id="cardList">
            {{-- <div class="sidebar-card" style="background-image: url('/assets/images/content-guest/poll.svg')">
                Slide 1
            </div>
            <div class="sidebar-card">
                Slide 2
            </div>
            <div class="sidebar-card">
                Slide 3
            </div> --}}
        </div>
    </div>

    {{-- <canvas id="my_canvas"></canvas> --}}

    <!-- body area start -->
    <div class="space" id="space_body" style="background-image: url('{{ $data->background }}');">
        <div class="container">
            <div class="content_space_body_area" id="post_list">

            </div>
        </div>
    </div>
    <!-- body area end -->

    <!-- ============================= -->
    <!-- song import pop up area start -->
    <!-- ============================= -->

    <div class="modal fade" id="importUser" tabindex="-1" aria-hidden="true" style="z-index: 9999;">
        <div class="modal-dialog modal-xl " style="z-index: 999;">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-6 bg-white">
                            <div class="d-flex spin-side-header justify-content-between align-items-center">
                                <div class="backto_area d-flex justify-content-start align-items-center">
                                    <!-- back button -->
                                    {{-- <button class="backbutton">
                                        <i class="fa-solid fa-arrow-left"></i>
                                    </button> --}}
                                    <h1>Wheel</h1>
                                </div>
                                <button type="button" class="btn-close userimport_close" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    <i class="fa-solid fa-x"></i>
                                </button>
                            </div>

                            <!-- lucky wheel area -->

                            <div class="lucky_spinner">
                                <div class="wheel-container">
                                    <canvas id="wheelCanvas" width="434" height="434"></canvas>
                                    <div class="indicator">
                                        <div class="inner">
                                            <div class="indicator_icon">
                                                <i class="fa-solid fa-play"></i>
                                            </div>
                                            <button id="spinButton">Spin</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="col-lg-6" style="background: #DBE0FF;">
                            <div class="import-side-inner">
                                <div class="header">
                                    <!-- entries button -->
                                    <button id="wheel_remove_all">Remove all</button>
                                    <!-- show results -->
                                    {{-- <span>Result (0)</span> --}}
                                    <!-- import button -->
                                    <button id="wheel_import">
                                        Import user
                                        <i class="fa-solid fa-download"></i>
                                    </button>
                                </div>
                                <div class="song-list-adjust">
                                    <!-- shuffle button -->
                                    <button id="wheel_shuffle">
                                        <i class="fa-solid fa-shuffle"></i>
                                        Shuffle
                                    </button>
                                    <!-- sort by button -->
                                    <button id="wheel_sort">
                                        <i class="fa-solid fa-arrow-up-a-z"></i>
                                        Sort
                                    </button>
                                </div>
                                <div class="song_list_box">
                                    <!-- song list -->
                                    <ul id="winner_list">

                                    </ul>
                                    <input type="text" id="add_winner_list">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- =========================== -->
    <!-- song import pop up area end -->
    <!-- =========================== -->
    <div class="modal2" id="mathModel">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" id="mathClose">
                    <i class="fa fa-window-close" aria-hidden="true"></i>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for=""></label>
                        {{-- <textarea class="form-control" name="" id="" rows="3"></textarea> --}}
                        <math-field id="mathInput" style="width: 100%; height: 150px;"></math-field>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="insertMath">Insert</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================= -->
    <!-- congratulations screens start -->
    <!-- ============================= -->

    <!-- flower rain area -->
    <div class="js-container rain-container" style="top:0px !important;"></div>


    <div class="full-congratulations_area">
        <div class="congratulations_model_content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">We have a winner ...!!</h5>
            </div>
            <div class="modal-body">
                <h1 id="winner_name">Kaiya baptista</h1>
            </div>
            <div class="modal-footer">
                <button type="button" class="congratulations_area_close">Close</button>
                <button type="button" class="" id="winner_remove">Remove</button>
            </div>
        </div>
    </div>


    <div class="add-content-area" style="z-index: 3;">
        <div class="add-content-main-area" style="right: -100%;">
            <form action="/teacher/space_content" id="content_form" method="post">
                @csrf
                <div class="day-and-week-header">
                    <div class="day-and-week-header-left">
                        <span class="addday-cross-area" id="postClose"><img
                                src="/assets/images/create-cource/cross.svg" alt=""></span>
                        <span class="post-add-header">Add Content</span>
                    </div>
                    <div class="day-and-week-header-right">
                        <button type="submit" class="save-btn">Post</button>
                    </div>
                </div>
                <input type="hidden" name="temp_id" id="temp_id">
                <input type="hidden" name="edit_id" id="content_edit_id">
                <input type="hidden" name="color" value="FFFFFF" id="content_color">
                <input type="hidden" name="content" id="content_image">
                <input type="hidden" name="op_img1" id="op_img1">
                <input type="hidden" name="op_img2" id="op_img2">
                <input type="hidden" name="op_img3" id="op_img3">
                <input type="hidden" name="op_img4" id="op_img4">
                <input type="hidden" name="type" value="0" id="content_type">
                <input type="hidden" name="quiz_type" value="1" id="quiz_type">
                <input type="hidden" name="quiz_time" value="30" id="quiz_time">
                <input type="hidden" name="sid" value="{{ $sid }}">
                <!-- content select area start -->
                <span class="select-content-type-head">
                    Select Content Type
                    <span></span>
                </span>
                {{-- <math-field id="mathInput" style="width: 300px; height: 50px;"></math-field> --}}
                <div class="add-content-select-area">
                    <div class="select-content-item video-content">
                        <button type="button"><img src="/assets/images/rozna-space-page-four/video-square.svg"
                                alt="video"></button>
                        <span>Video</span>
                    </div>
                    <div class="select-content-item images-content">
                        <button type="button" id="add-img"><img src="/assets/images/content-guest/gallery.svg"
                                alt="image"></button>
                        <span>Image</span>
                    </div>
                    <div class="select-content-item ppt-content">
                        <button type="button" id="add-ppt"><img src="/assets/images/rozna-space-page-four/ppt.svg"
                                alt="ppt file"></button>
                        <span>PPT File</span>
                    </div>
                    <div class="select-content-item pol-content">
                        <button type="button"><img src="/assets/images/content-guest/poll.svg"
                                alt="poll"></button>
                        <span>Poll</span>
                    </div>
                    <div class="select-content-item quiz-content">
                        <button type="button"><img src="/assets/images/content-guest/quiz.svg"
                                alt="quiz"></button>
                        <span>Quiz</span>
                    </div>
                    <div class="select-content-item file_content">
                        <button type="button"><img src="/assets/space/images/file.png" alt="slide"></button>
                        <span>File</span>
                    </div>
                    <div class="select-content-item word_content">
                        <button type="button"><img src="/assets/space/images/cloud.png" alt="slide"></button>
                        <span>Cloud</span>
                    </div>
                    <div class="select-content-item writing_content">
                        <button type="button"><img src="/assets/space/images/writing.png" alt="slide"></button>
                        <span>Open-ended</span>
                    </div>
                    <div class="select-content-item scale_content">
                        <button type="button"><img src="/balance.png" alt="slide"></button>
                        <span>Scale</span>
                    </div>
                    <div class="image-choose">
                        <div class="choose-file ">
                            <span><svg class="svg-inline--fa fa-plus" aria-hidden="true" focusable="false"
                                    data-prefix="fas" data-icon="plus" role="img"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">
                                    <path fill="currentColor"
                                        d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z">
                                    </path>
                                </svg><!-- <i class="fa-solid fa-plus"></i> Font Awesome fontawesome.com --></span>Choose
                            File
                        </div>
                    </div>
                    <div class="ppt-choose">
                        <div class="choose-file">
                            <span><svg class="svg-inline--fa fa-plus" aria-hidden="true" focusable="false"
                                    data-prefix="fas" data-icon="plus" role="img"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">
                                    <path fill="currentColor"
                                        d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z">
                                    </path>
                                </svg><!-- <i class="fa-solid fa-plus"></i> Font Awesome fontawesome.com --></span>Choose
                            File From your device
                        </div>
                    </div>
                </div>
                <span class="notice"> </span>
                <!-- content select area end -->
                <div class="dot-layout mt-5">
                    <span class="color-dot dot0 active" onclick="changeChoose(2,1)"></span>
                    <span class="color-dot dot1" onclick="changeChoose(2,2)"></span>
                    <span class="color-dot dot2" onclick="changeChoose(2,3)"></span>
                    <span class="color-dot dot3" onclick="changeChoose(2,4)"></span>
                    <span class="color-dot dot4" onclick="changeChoose(2,5)"></span>
                </div>
                <div id="content_files" class="mt-3">
                    Upload Your File
                    <i class="fas fa-upload"></i>
                </div>
                <div id="content_data" class="my-3"></div>
                <!-- upload image area start -->
                <div class="upload-images-section img_search">
                    <h1>Upload Image</h1>
                    <div class="upload-image">
                        <img class="upload_img" src="/assets/images/content-guest/upload-image.png" alt="">
                        <span class="image-search-area">
                            <input type="search" placeholder="Search Image" class="image-search">
                            <svg class="svg-inline--fa fa-magnifying-glass image-search-icon" aria-hidden="true"
                                focusable="false" data-prefix="fas" data-icon="magnifying-glass" role="img"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">
                                <path fill="currentColor"
                                    d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z">
                                </path>
                            </svg><!-- <i class="fa-solid fa-magnifying-glass image-search-icon"></i> Font Awesome fontawesome.com -->
                        </span>

                    </div>

                </div>
                <!-- upload image area end -->

                <!-- upload video area start -->
                <div class="upload-video-section">
                    <h1>Upload Video</h1>
                    <div class="upload-image">
                        {{-- <div class="uploaded-video"></div> --}}
                        <img class="video_thum" src="/assets/images/content-guest/upload-image.png" alt="">
                        <span class="image-search-area">
                            <input type="search" placeholder="Search Video" class="image-search">
                            <svg class="svg-inline--fa fa-magnifying-glass image-search-icon" aria-hidden="true"
                                focusable="false" data-prefix="fas" data-icon="magnifying-glass" role="img"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">
                                <path fill="currentColor"
                                    d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z">
                                </path>
                            </svg><!-- <i class="fa-solid fa-magnifying-glass image-search-icon"></i> Font Awesome fontawesome.com -->
                        </span>
                    </div>
                </div>
                <!-- upload video area end -->

                <div class="upload-and-search-btn file_upload my-3"
                    style="display: none; gap: 15px; justify-content: center">
                    <button type="button" id="post_file"><i class="fas fa-upload"></i>Replace File</button>
                </div>

                <div class="upload-and-search-btn file_upload2 my-3"
                    style="display: none; gap: 15px; justify-content: center">
                    <button type="button" id="post_file3"><i class="fas fa-upload"></i>Upload Image</button>
                </div>


                <div id="post_writing">
                    <textarea name="desc" class="write-about-post" id="post_desc" cols="30" rows="3"
                        placeholder="Write About Post..."></textarea>
                </div>

                {{-- <button type="button" id="openModalMath" onclick="openMath(1)">math</button> --}}
                <img onclick="openMath('1')" class="quz_img1" src="/fx.png" style="width: 20px" />

                <!-- quiz area start -->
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
                        {{-- <button type="button" class="active-catagory quiz_type1" onclick="quizType(1)">MCQ</button> --}}
                        {{-- <button type="button" class="deactive-catagory quiz_type2" onclick="quizType(2)">Fill
                            Blanks</button> --}}
                    </div>
                    <div class="ask-question">
                        <span><img src="{{ url('assets/images/content-guest/ask-question.svg') }}"
                                alt="ask question"></span>
                        <span>Ask Question</span>
                    </div>
                    <span class="ans-to-the-question">
                        <textarea name="quiz_question" id="quiz_question" rows="3" placeholder="Write your question"
                            style="width: 100%"></textarea>
                        <img onclick="openMath('qo')" class="quz_img1" src="/fx.png" style="width: 20px" />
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
                                <img onclick="openMath('qo1')" class="quz_img1" src="/fx.png"
                                    style="width: 20px" />
                                <img onclick="optionImg(1)" class="option_img1"
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s" />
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
                                <img onclick="openMath('qo2')" class="quz_img1" src="/fx.png"
                                    style="width: 20px" />
                                <img onclick="optionImg(2)" class="option_img2"
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s" />
                            </div>
                        </label>
                        <label for="check-a" style="width: 100%;">
                            <div class="answer-a ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">c</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            id="option_c" name="quiz_option_c"
                                            placeholder="Write your option (Optional)"></span>
                                </div>
                                <input type="radio" name="checkboxGroup" id="checkBox3"
                                    onclick="toggleCheck('checkbox3')" value="3" class="ans-check">
                                <img onclick="openMath('qo3')" class="quz_img1" src="/fx.png"
                                    style="width: 20px" />
                                <img onclick="optionImg(3)" class="option_img3"
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s" />
                            </div>
                        </label>
                        <label for="check-d" style="width: 100%;">
                            <div class="answer-d ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">d</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            id="option_d" name="quiz_option_d"
                                            placeholder="Write your option (Optional)"></span>
                                </div>
                                <input type="radio" name="checkboxGroup" id="checkBox4"
                                    onclick="toggleCheck('checkbox4')" value="4" class="ans-check">
                                <img onclick="openMath('qo4')" class="quz_img1" src="/fx.png"
                                    style="width: 20px" />
                                <img onclick="optionImg(4)" class="option_img4"
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s" />
                            </div>
                        </label>
                    </div>
                    <span class="ans-to-the-question fill_ans" style="display: none">
                        <textarea rows="3" id="fill_ans" name="quiz_fill_ans" placeholder="Write your answer" style="width: 100%"></textarea>
                    </span>
                    {{-- <button class="add-content-add-more-btn">
                    <i class="fa-solid fa-plus"></i> Add More
                </button> --}}
                    <div class="day-and-week-header-right">
                        <button type="submit" class="save-btn">Post</button>
                    </div>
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
                        <img onclick="openMath('po')" class="quz_img1" src="/fx.png" style="width: 20px" />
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
                                <img onclick="openMath('po1')" class="quz_img1" src="/fx.png"
                                    style="width: 20px" />
                                <img onclick="optionImg(1)" class="option_img1"
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s" />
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
                                <img onclick="openMath('po2')" class="quz_img1" src="/fx.png"
                                    style="width: 20px" />
                                <img onclick="optionImg(2)" class="option_img2"
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s" />
                            </div>
                        </label>
                        <label for="check-a" style="width: 100%;">
                            <div class="answer-a ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">c</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            id="poll_option_c" name="option_c"
                                            placeholder="Write your option (Optional)"></span>
                                </div>
                                <img onclick="openMath('po3')" class="quz_img1" src="/fx.png"
                                    style="width: 20px" />
                                <img onclick="optionImg(3)" class="option_img3"
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s" />
                            </div>
                        </label>
                        <label for="check-d" style="width: 100%;">
                            <div class="answer-d ans-hover">
                                <div class="ans-main-content">
                                    <span class="serial-a">d</span>
                                    <span class="ans-content-a"><input type="text" class="options_input"
                                            id="poll_option_d" name="option_d"
                                            placeholder="Write your option (Optional)"></span>
                                </div>
                                <img onclick="openMath('po4')" class="quz_img1" src="/fx.png"
                                    style="width: 20px" />
                                <img onclick="optionImg(4)" class="option_img4"
                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s" />
                            </div>
                        </label>
                    </div>
                    <span class="ans-to-the-question fill_ans" style="display: none">
                        <textarea rows="3" id="fill_ans" name="fill_ans" placeholder="Write your answer" style="width: 100%"></textarea>
                    </span>
                    {{-- <button class="add-content-add-more-btn">
                    <i class="fa-solid fa-plus"></i> Add More
                </button> --}}
                    <div class="day-and-week-header-right">
                        <button type="submit" class="save-btn">Post</button>
                    </div>
                </div>
                <!-- quiz area end -->

                <div id="scale_sec" style="display: none">

                </div>
            </form>
        </div>
    </div>

    {{-- <div class="rozna-space-post-writing-area3">
        <div class="rozna-space-post-writing-main-area3">

        </div>
    </div> --}}

    <div class="rozna-space-post-writing-area2" style="z-index: 3;">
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
                <input type="hidden" name="edit_id" id="post_edit_id">
                <input type="hidden" name="sid" value="{{ $data->id }}">
                {{-- <input type="hidden" name="cid" value="{{ $data->cid }}"> --}}
                <input type="hidden" name="color" value="FFFFFF" id="post_color">
                <input type="hidden" name="image" id="post_image">
                <input type="hidden" name="type" value="0" id="post_type">
                <input type="hidden" name="cid" id="cid">
                <span>Enter Title</span>
                <input type="text" id="post_subject" name="subject" placeholder="Title" class="post-title-input"
                    required>
                <div class="dot-layout">
                    <span class="color-dot dot0 active" onclick="changeChoose(1,1)"></span>
                    <span class="color-dot dot1" onclick="changeChoose(1,2)"></span>
                    <span class="color-dot dot2" onclick="changeChoose(1,3)"></span>
                    <span class="color-dot dot3" onclick="changeChoose(1,4)"></span>
                    <span class="color-dot dot4" onclick="changeChoose(1,5)"></span>
                </div>
                <div id="attach_file">
                    {{-- <iframe width="100%" height="150"
                                src="https://www.youtube.com/embed/dNZr051fb-U"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen=""></iframe> --}}
                </div>
                <div class="upload-images-section img_search2" style="display: block;">
                    <h1>Upload Image</h1>
                    <div class="upload-image">
                        <img class="upload_img" src="/assets/images/content-guest/upload-image.png" alt="">
                        <span class="image-search-area">
                            <input type="search" placeholder="Search Image" class="image-search image-search2">
                            <svg class="svg-inline--fa fa-magnifying-glass image-search-icon" aria-hidden="true"
                                focusable="false" data-prefix="fas" data-icon="magnifying-glass" role="img"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">
                                <path fill="currentColor"
                                    d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z">
                                </path>
                            </svg><!-- <i class="fa-solid fa-magnifying-glass image-search-icon"></i> Font Awesome fontawesome.com -->
                        </span>

                    </div>

                </div>
                <div class="upload-and-search-btn my-3" style="display: flex; gap: 15px; justify-content: center">
                    <button type="button" id="post_file4"><i class="fas fa-upload"></i>Upload Image</button>
                </div>
                <div class="post-paragaraph-area post-write-area">
                    <textarea name="description" id="post_desc2" cols="30" rows="2" placeholder="Write About Post..."></textarea>
                    <img onclick="openMath('2')" class="quz_img1" src="/fx.png" style="width: 20px" />
                </div>
                <div class="write-post-btn-area">
                    <button class="write-post-btn" type="submit">Post</button>
                    <button class="write-post-btn" type="reset" id="post_form_reset"
                        style="display: none">reset</button>
                </div>
            </form>
        </div>
    </div>




    <div class="modal fade" id="post_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Post Edit</h5>
                    <span class="addday-cross-area" data-bs-dismiss="modal"><img
                            src="/assets/images/create-cource/cross.svg" alt=""></span>
                </div>
                <div style="padding: 22px">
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
                            {{-- <textarea class="form-control" id="post_desc2" name="description" placeholder="Enter about your post"></textarea> --}}
                        </div>
                        <div id="content_edit_post"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="write-post-btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="write-post-btn-success" name="edit">Update</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="content_edit_modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Content Edit</h5>
                    <span class="addday-cross-area" data-bs-dismiss="modal"><img
                            src="/assets/images/create-cource/cross.svg" alt=""></span>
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
                    <button type="button" class="write-post-btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="write-post-btn-success" name="conedit">Update</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="youtubeModal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="youtube-video-head-title">
                        Videos From Youtube
                    </span>
                    <button type="button" class="btn-close" id="attach_youtube_close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="search-area-and-save-btn-area">
                        <div class="student-search-area youtube-video-search-area">
                            <input type="text" class="form-control" placeholder="Youtube search"
                                id="yt_serach">
                        </div>
                    </div>
                    {{-- <span class="youtube-video-head-title">
                        Videos From Youtube
                    </span> --}}
                    <div class="video-list-area" id="yt_result">
                        {{-- <div class="video-list">
                        <span><img src="https://t3.ftcdn.net/jpg/08/52/51/04/360_F_852510478_KdKJ1xGmlHICE8TD3QM68W6m7m1E7fHT.jpg"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div>
                    <div class="video-list">
                        <span><img src="https://t3.ftcdn.net/jpg/08/52/51/04/360_F_852510478_KdKJ1xGmlHICE8TD3QM68W6m7m1E7fHT.jpg"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div>
                    <div class="video-list">
                        <span><img src="https://t3.ftcdn.net/jpg/08/52/51/04/360_F_852510478_KdKJ1xGmlHICE8TD3QM68W6m7m1E7fHT.jpg"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div>
                    <div class="video-list">
                        <span><img src="https://t3.ftcdn.net/jpg/08/52/51/04/360_F_852510478_KdKJ1xGmlHICE8TD3QM68W6m7m1E7fHT.jpg"
                                alt="video"></span>
                        <span>Videos From Youtube</span>
                    </div>
                    <div class="video-list">
                        <span><img src="https://t3.ftcdn.net/jpg/08/52/51/04/360_F_852510478_KdKJ1xGmlHICE8TD3QM68W6m7m1E7fHT.jpg"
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
                    <span class="addday-cross-area" data-bs-dismiss="modal"><img
                            src="/assets/images/create-cource/cross.svg" alt=""></span>
                </div>
                <div class="modal-body">
                    <div class="wall_list">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/defualt.jpg"
                            alt="Icon">
                        <img class="wall"
                            src="https://images.unsplash.com/photo-1553095066-5014bc7b7f2d?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8d2FsbCUyMGJhY2tncm91bmR8ZW58MHx8MHx8&w=1000&q=80"
                            alt="Icon">
                        <img class="wall"
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7PwXiMP9m5ysqZWV15zZSGHOwMC0XA_Fkmw&usqp=CAU"
                            alt="Icon">
                        {{-- <img class="wall"
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvDuTvWHQuZaVD9WezOBH1LUFE3w0Z-2weJQ&usqp=CAU"
                            alt="Icon"> --}}
                        <img class="wall"
                            src="https://cdn.pixabay.com/photo/2016/06/02/02/33/triangles-1430105__480.png"
                            alt="Icon">
                        <img class="wall" src="https://images.pexels.com/photos/4252895/pexels-photo-4252895.jpeg"
                            alt="Icon">
                        <img class="wall" src="https://images.pexels.com/photos/1273038/pexels-photo-1273038.jpeg"
                            alt="Icon">
                        <img class="wall" src="https://images.pexels.com/photos/2908194/pexels-photo-2908194.jpeg"
                            alt="Icon">
                        <img class="wall" src="https://images.pexels.com/photos/1227511/pexels-photo-1227511.jpeg"
                            alt="Icon">
                        <img class="wall" src="https://images.pexels.com/photos/1227497/pexels-photo-1227497.jpeg"
                            alt="Icon">
                        <img class="wall"
                            src="https://images.pexels.com/photos/11092207/pexels-photo-11092207.jpeg"
                            alt="Icon">
                        <img class="wall" src="/background/solid_1.png" alt="Icon">
                        <img class="wall" src="/background/solid_2.png" alt="Icon">
                        <img class="wall" src="/background/solid_3.png" alt="Icon">
                        <img class="wall" src="/background/solid_4.png" alt="Icon">
                        <img class="wall" src="/background/solid_5.png" alt="Icon">
                        <img class="wall" src="/background/solid_6.png" alt="Icon">
                        {{-- <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg_(1).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg_(2).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (3).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (4).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (5).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (6).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (7).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (8).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (9).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (10).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (11).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (12).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (13).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (14).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (15).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (16).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (17).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (18).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (19).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (20).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (21).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (22).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (23).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (24).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (25).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (26).jpeg" alt="Icon">
                        <img class="wall" src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="Icon"> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="shareScreen" role="dialog" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">

                    <span class="addday-cross-area" data-bs-dismiss="modal"><img
                            src="/assets/images/create-cource/cross.svg" alt=""></span>
                </div>
                <div class="modal-body">
                    <div class="share_screen">
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="qr_code_area" id="invite_img">
                                    <!-- qr code image -->
                                    {{-- <img src="/assets/space/images/qr_code_big.png" alt=""> --}}
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <!-- invite way area -->
                                <div class="invitation_by_link_area">
                                    <div class="invitation_item" style=" word-break: break-word;">
                                        <a href="#!" id="invitation-urls2">
                                            {{ env('APP_URL') }}space_view?id={{ $data->skey }}
                                        </a>
                                        <button onclick="copylink2()">
                                            <img src="/assets/space/images/copy_icon.svg" alt="">
                                        </button>
                                    </div>
                                    <div class="invitation_item">
                                        <a href="#!">
                                            {{ $data->skey }}
                                        </a>
                                        <button>
                                            <img src="/assets/space/images/copy_icon.svg" alt="">
                                        </button>
                                    </div>
                                    {{-- <div class="invitation_item">
                                        <a href="#!">
                                            Email Invitation
                                        </a>
                                        <button>
                                            <img src="/assets/space/images/email.svg" alt="">
                                        </button>
                                    </div> --}}

                                    <!-- download link -->
                                    <a class="downloadqr" href="#!" onclick="qrGen(1)">
                                        Download QR Code
                                    </a>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="shareScreen2" role="dialog" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">

                    <span class="addday-cross-area" data-bs-dismiss="modal"><img
                            src="/assets/images/create-cource/cross.svg" alt=""></span>
                </div>
                <div class="modal-body">
                    <div class="share_screen">
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="qr_code_area" id="invite_img2">
                                    <!-- qr code image -->
                                    {{-- <img src="/assets/space/images/qr_code_big.png" alt=""> --}}
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <!-- invite way area -->
                                <div class="invitation_by_link_area">
                                    <div class="invitation_item" style=" word-break: break-word;">
                                        <a href="#!" id="invitation-urls22">

                                        </a>
                                        <button onclick="copylink3()">
                                            <img src="/assets/space/images/copy_icon.svg" alt="">
                                        </button>
                                    </div>
                                    {{-- <div class="invitation_item">
                                        <a href="#!">
                                            Email Invitation
                                        </a>
                                        <button>
                                            <img src="/assets/space/images/email.svg" alt="">
                                        </button>
                                    </div> --}}

                                    <!-- download link -->
                                    <a class="downloadqr" href="#!" onclick="qrGen2(1)">
                                        Download QR Code
                                    </a>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="image_full2" role="dialog" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">

                    <span class="addday-cross-area" data-bs-dismiss="modal"><img
                            src="/assets/images/create-cource/cross.svg" alt=""></span>
                </div>
                <div class="modal-body">
                    <img src="" id="image_full_src2" alt="">
                </div>
            </div>
        </div>
    </div>

    <div id="image_full">
        <div class="header">
            <div class="left">
                <span class="close-button"> <i class="fa-regular fa-circle-xmark"></i> </span>
            </div>
            <div class="right">
                {{-- <span class="icon">🔍</span>
                <span class="icon">⤢</span> --}}
            </div>
        </div>
        <div class="content-body">
            <img class="img_icon" id="pre_post" src="/previous_post.png" alt="">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <img id="image_full_src" src="/assets/space/images/placeholder.png" alt="">
                    </div>
                    <div class="col-md-4">
                        <div class="post_header">
                            <img class="profile" id="post_profile" src="/profile.png" alt="">
                            <span id="post_owner">Loading...</span>
                        </div>
                        <span class="mx-3 mb-3" style="color: white" id="full_desc"></span>
                        <hr style="background-color: #7e7e7e; margin: 0">
                        <div class="comment_layout">
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                            <div class="post_comments">
                                <div class="comments_profile">
                                    <img class="profile"
                                        src="https://edunitedom.com/roznahub/images/bg/bg (27).jpeg" alt="">
                                    <span>Surajit Sarkar</span>
                                </div>
                                <div class="comments">
                                    Lorem ipsum dolor sit amet consectetur adipisicing.
                                </div>
                                <div class="timestamp">
                                    1 hour ago
                                </div>
                            </div>
                        </div>
                        <div class="new_comment">
                            <div class="like-and-review">
                                <span class="like" id="full_like">

                                </span>
                                <div id="reaction-container-2037"></div>
                                <span class="review" id="total_rating">
                                    {{-- <i class="fa-regular fa-star" onclick="starRating(2037,1)"></i>
                                <i class="fa-regular fa-star" onclick="starRating(2037,2)"></i>
                                <i class="fa-regular fa-star" onclick="starRating(2037,3)"></i>
                                <i class="fa-regular fa-star" onclick="starRating(2037,4)"></i>
                                <i class="fa-regular fa-star" onclick="starRating(2037,5)"></i>
                                <span></span> --}}
                                </span>
                            </div>
                            <span class="review-title">
                                Give Score out of 10
                            </span>
                            <div class="review-status" id="total_score">
                                {{-- <span class="review-awart"><img src="http://192.168.29.191/assets/images/rozna-space-page-six/start.svg" alt=""></span>
                            <i class="fa-solid fa-plus squer-shap" onclick="checkNumber(2037, 1)"></i>
                            <span id="total_review_number">0</span>
                            <i class="fa-solid fa-minus squer-shap" onclick="checkNumber(2037, 0)"></i>
                            <span></span> --}}
                            </div>
                            <div class="write-msg-area">
                                <input type="text" class="write-msg" id="comment_text-full"
                                    placeholder="Type Your message here">
                                <button class="attachment" id="attachment_btn">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <button class="msg-send" id="comment_send"><img
                                        src="/assets/images/rozna-space-page-six/msg-send.svg"
                                        alt=""></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <img class="img_icon" id="next_post" src="/next_post.png" alt="">
        </div>
    </div>

    <div class="overlay" id="overlay" style="<?php if ($data->activity == 0) {
        echo 'display: none';
    } ?>">
        <div class="overlay-content">
            <div class="overlay-content">
                <button id="setDataButton" style="display: none">Set Data</button>
                <button id="setDataButton2" style="display: none">Set Data</button>
                <span class="title">This space is locked</span>
                <p></p>
                br
                <img src="https://cdn-icons-png.flaticon.com/512/595/595586.png" height="150" width="100">
                <br>
                <br>
                @if ($data->thr_id == Auth::user()->uid)
                    <button onclick="toggleOverlay(0)">Unlock</button>
                @endif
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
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


    <div class="reaction_layout" style="display: none">
        <span id="total_re">0</span>
        <img class="fa-thumbs-up2" src="https://cdn-icons-png.flaticon.com/512/3415/3415739.png">
        <div id="reaction-container-main">
        </div>
    </div>

    <!-- =========================== -->
    <!-- congratulations screens end -->
    <!-- =========================== -->
    <button id="scrollBtn" title="Scroll"><i class="fas fa-arrow-down"></i></button>

    <!-- jquery link -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- bootstrap js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"
        integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="/assets/space/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/32.0.0/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wordcloud2.js/1.0.2/wordcloud2.min.js"
        integrity="sha512-f1TzI0EVjfhwKkLEFZnu8AgzzzuUBE9X4YY61EoQJhjH8m+25VKdWmEfTJjmtnm0TEP8q9h+J061kCHvx3NJDA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- custom js -->
    @include('include.image_search')
    <script defer src="https://unpkg.com/mathlive"></script>
    <script type="text/javascript" async src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
    <script type="text/javascript" id="MathJax-script" async
        src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <script src="https://unpkg.com/mathlive"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        // var list = [['Oman', 12], ['India', 18], ['Nepal', 18], ['USA', 18], ['Dubai', 18]];
        // WordCloud(document.getElementById('my_canvas'), { list: list } );

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const icon = document.getElementById('floatingIcon');

            sidebar.classList.toggle('open');
            icon.classList.toggle('hidden');
        }

        Sortable.create(document.getElementById('cardList'), {
            animation: 150,
            preventOnFilter: false,
            onEnd: function (evt) {
                const oldIndex = evt.oldIndex; // index before drag
                const newIndex = evt.newIndex; // index after drag
                //console.log(`Moved from index ${oldIndex} to ${newIndex}`);
                //console.log(evt);
                const movedCard = evt.item;
                const movedId = movedCard.dataset.id
                //console.log(movedId);
               // contentUpdate(movedId, newIndex+1);
               document.querySelectorAll('.sidebar-card').forEach((card, index) => {
                    const indexLabel = card.querySelector('.card-index');
                    const id = card.dataset.id;
                    // if (indexLabel) {
                    //     indexLabel.textContent = `#${index + 1}`;
                    // }
                    contentUpdate(id, index+1);
                });
                loadPost();
            }
        });

        function contentUpdate(id, data){
            $.ajax({
                url: '/teacher/contentUpdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data,
                    col: 'indexing'
                },
                success: function(d) {

                }
            });
        }

        function updateCounter(id) {
            const input = document.getElementById("textInput-" + id);
            const counter = document.getElementById("counter-" + id);
            counter.textContent = `${input.value.length}/150`;
        }
        $(document).on('keypress', '#add_winner_list', function(e) {
            if (e.keyCode === 13) {
                var name = $('#add_winner_list').val();
                $.ajax({
                    url: '/teacher/space_wheel_add',
                    method: 'post',
                    data: {
                        _token: '{{ csrf_token() }}',
                        sid: '{{ $data->id }}',
                        name
                    },
                    success: function(d) {
                        $('#add_winner_list').val('');
                        toastr.success('added');
                        loadWheel();
                    }
                });
            }
        });

        function openMath(place) {
            document.getElementById("mathModel").style.display = "block";
            $('#insertMath').attr('onclick', 'renderMath("' + place + '")')
        }

        // document.getElementById("openModalMath").onclick = function() {
        //     document.getElementById("mathModel").style.display = "block";
        // }
        var space_user = '{{ $total }}';
        document.getElementById("mathClose").onclick = function() {
            document.getElementById("mathModel").style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById("mathModel")) {
                document.getElementById("mathModel").style.display = "none";
            }
        }

        function updateValue(range, id) {
            const progressFill = document.getElementById('progressFill-' + id);
            let valueDisplay = document.getElementById('rangeValue-' + id);
            let percent = (range.value - range.min) / (range.max - range.min) * 100;
            valueDisplay.innerText = range.value;
            valueDisplay.style.left = `calc(${percent}% + (${8 - percent * 0.16}px))`; // Adjust positioning dynamically
            progressFill.style.width = `${percent}%`;
            console.log(percent);
        }

        function updateValue2(cid) {
            $.ajax({
                url: '/teacher/add_scale_data',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    cid,
                    type: 2
                },
                dataType: 'json',
                success: function(d) {
                    if (d.error == 1) {
                        toastr.error(d.msg);
                    } else {
                        toastr.success('Submited');
                        loadPost();
                    }
                }
            });
        }

        $(document).on('change', '.form-range', function(e) {
            var data = $(this).val();
            var id = $(this).data('id');
            $.ajax({
                url: '/teacher/add_scale_data',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data,
                    type: 1
                },
                success: function(d) {
                    //loadPost();
                }
            });
        });

        let slots = [];
        let wheel_shuffle = 0;
        let randId = 'r' + Math.random();
        $('#temp_id').val(randId);

        function addStatement() {
            $.ajax({
                url: '/teacher/add_scale_statement',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    sid: '{{ $data->id }}',
                    id: randId,
                    type: 2,
                },
                success: function(d) {
                    loadStatement();
                }
            });
        }

        function loadStatement() {
            $.ajax({
                url: '/teacher/add_scale_statement',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    sid: '{{ $data->id }}',
                    id: randId,
                    type: 1,
                },
                success: function(d) {
                    $('#scale_sec').html(d);
                }
            });
        }

        function removeStatement(id) {
            $.ajax({
                url: '/teacher/add_scale_statement',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    type: 4,
                },
                success: function(d) {
                    loadStatement();
                }
            });
        }

        function updateStatement(id, col, data) {
            $.ajax({
                url: '/teacher/add_scale_statement',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    col,
                    data,
                    type: 3,
                },
                success: function(d) {
                    // loadStatement();
                }
            });
        }

        function loadWheel(remove = 0) {
            $.ajax({
                url: '/teacher/load_space_wheel',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    sid: '{{ $data->id }}',
                    id: remove,
                    wheel_shuffle
                },
                success: function(d) {
                    console.log(d);
                    $("#winner_list").html('');
                    d.forEach(item => {
                        $("#winner_list").append(`<li>${item.name}</li>`);
                    });
                    slots = d.map(item => ({
                        text: item.name,
                        color: item.color,
                        id: item.id
                    }));
                    drawWheelAnim();
                    if (remove > 0) {
                        toastr.success('remove');
                        $(".congratulations_model_content").fadeOut();
                        $(".full-congratulations_area").fadeOut();
                        $(".rain-container").fadeOut();
                    }
                }
            });
        }

        loadWheel();

        $(document).on('blur', '.text-input', function() {
            var data = $(this).val();
            var id = $(this).data('id');
            updateStatement(id, 'name', data);
        });

        $(document).on('blur', '.color-input', function() {
            var data = $(this).val();
            var id = $(this).data('id');
            updateStatement(id, 'color', data);
        });

        $(document).on('click', '#winner_remove', function(e) {
            var id = slots[winningSegment].id;
            loadWheel(id);
        });

        $(document).on('click', '#wheel_remove_all', function(e) {
            var id = 'all';
            loadWheel(id);
        });

        $(document).on('click', '#wheel_import', function(e) {
            $.ajax({
                url: '/teacher/space_wheel_import',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    sid: '{{ $data->id }}'
                },
                success: function(d) {
                    toastr.success('import');
                    loadWheel();
                }
            });
        });

        $(document).on('click', '#wheel_shuffle', function(e) {
            if (wheel_shuffle != 1) {
                wheel_shuffle = 1;
            } else {
                wheel_shuffle = 0;
            }
            loadWheel();
        });

        $(document).on('click', '#wheel_sort', function(e) {
            if (wheel_shuffle != 2) {
                wheel_shuffle = 2;
            } else {
                wheel_shuffle = 0;
            }
            loadWheel();
        });


        const wheelCanvas = document.getElementById('wheelCanvas');
        const ctx = wheelCanvas.getContext('2d');
        const spinButton = document.getElementById('spinButton');
        let spinning = false;
        let currentRotation = 0;
        let totalRotation = 0;
        let spinSpeed = 0;
        let winningSegment = 0;


        let numSegments = 0;
        let currentAngle = 0;
        // Function to draw the wheel
        function drawWheel(rotationOffset = 0) {
            const numberOfSlots = slots.length;
            const anglePerSlot = (2 * Math.PI) / numberOfSlots;
            const radius = wheelCanvas.width / 2;

            slots.forEach((slot, index) => {
                ctx.beginPath();
                ctx.moveTo(wheelCanvas.width / 2, wheelCanvas.height / 2);
                ctx.arc(
                    radius, radius, radius,
                    currentAngle + index * anglePerSlot,
                    currentAngle + (index + 1) * anglePerSlot
                );
                ctx.fillStyle = slot.color;
                ctx.fill();
                // ctx.stroke();

                // Add text
                ctx.save();
                ctx.translate(radius, radius);
                ctx.rotate(currentAngle + (index + 0.5) * anglePerSlot);
                ctx.textAlign = "right";
                ctx.fillStyle = "#000";
                ctx.font = "bold 16px sans-serif";
                ctx.fillText(slot.text, radius - 10, 10); // Adjust the position
                ctx.restore();
            });
        }


        function drawWheelAnim() {
            if (slots.length == 0) {
                ctx.clearRect(0, 0, wheelCanvas.width, wheelCanvas.height);
            }
            for (let i = 0; i < slots.length; i++) {
                drawSegment(i, i * 100); // Delay each segment by 100ms
            }
        }

        function drawSegment(i, delay) {
            const anglePerSlot = (2 * Math.PI) / slots.length;
            setTimeout(() => {
                ctx.beginPath();
                ctx.moveTo(wheelCanvas.width / 2, wheelCanvas.height / 2);
                ctx.arc(
                    wheelCanvas.width / 2,
                    wheelCanvas.height / 2,
                    wheelCanvas.width / 2,
                    currentAngle + i * anglePerSlot,
                    currentAngle + (i + 1) * anglePerSlot
                );
                ctx.fillStyle = slots[i].color;
                ctx.fill();
                // ctx.stroke();

                // Add text
                ctx.save();
                ctx.translate(wheelCanvas.width / 2, wheelCanvas.width / 2);
                ctx.rotate(currentAngle + (i + 0.5) * anglePerSlot);
                ctx.textAlign = "right";
                ctx.fillStyle = "#000";
                ctx.font = "bold 16px sans-serif";
                ctx.fillText(slots[i].text, wheelCanvas.width / 2 - 10, 10); // Adjust the position
                ctx.restore();
            }, delay);
        }

        // Initial wheel drawing on page load
        // drawWheel();

        spinButton.addEventListener('click', function() {
            if (!spinning) {
                startSpinning();
            }

        });

        function startSpinning() {
            spinning = true;
            spinButton.innerText = 'Spinning...';

            let randomSpin = Math.random() * 720 + 1440;
            //let spinTime = Math.floor(Math.random() * (9000 - 4000 + 1)) + 4000;
            let spinTime = 6000;
            let startTime = null;
            console.log(spinTime);
            numSegments = slots.length;

            function spin(timestamp) {
                if (!startTime) startTime = timestamp;
                let progress = timestamp - startTime;
                let angle = easeOut(progress, 0, randomSpin, spinTime);
                currentAngle = (angle * Math.PI) / 180;
                ctx.clearRect(0, 0, wheelCanvas.width, wheelCanvas.height);
                drawWheel();

                if (progress < spinTime) {
                    requestAnimationFrame(spin);
                } else {
                    spinning = false;
                    // Calculate prize
                    let normalizedAngle = (randomSpin % 360 + 360) % 360;
                    // let normalizedAngle = (currentAngle * (180 / Math.PI)) % 360;
                    // if (normalizedAngle < 0) normalizedAngle += 360;
                    winningSegment = Math.floor((360 - normalizedAngle) / (360 / numSegments)) % numSegments;
                    console.log(winningSegment);
                    //alert(`You won: ${slots[winningSegment].text}`);
                    $('#winner_name').text(slots[winningSegment].text);
                    spinning = false;
                    spinButton.innerText = 'Spin';

                    // Show congratulatory elements after spinning ends
                    $('.congratulations_model_content').fadeIn(1000);
                    $('.full-congratulations_area').fadeIn(1000);
                    $('.rain-container').fadeIn(1000);
                }
            }

            requestAnimationFrame(spin);

        }

        function easeOut(t, b, c, d) {
            t /= d;
            t--;
            return c * (t * t * t + 1) + b;
        }

        $(document).on('change', '.switch_c', function() {
            var id = $(this).data('id');
            if ($(this).is(':checked')) {
                var data = 1;
            } else {
                var data = 0;
            }
            $.ajax({
                url: '/teacher/contentUpdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data,
                    col: 'status'
                },
                success: function(d) {
                    if (data == 1) {
                        toastr.success('Content show');
                    } else {
                        toastr.success('Content hide');
                    }
                }
            });
        });

        $(document).on('click', '.switch_hh', function() {
            var id = $(this).data('id');
            if ($(this).is(':checked')) {
                var data = 1;
            } else {
                var data = 0;
            }
            $.ajax({
                url: '/teacher/contentUpdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data,
                    col: 'lock_activity'
                },
                success: function(d) {
                    if (data == 1) {
                        toastr.success('Content Lock');
                    } else {
                        toastr.success('Content Unlock');
                    }
                }
            });
        });
        $(document).on('click', '.switch_hhs', function() {
            var id = $(this).data('id');
            if ($(this).is(':checked')) {
                var data = 1;
            } else {
                var data = 0;
            }
            $.ajax({
                url: '/teacher/contentUpdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    data,
                    col: 'layout_size'
                },
                success: function(d) {

                    loadPost();
                }
            });
        });
        $(document).on('click', '.switch_a', function() {
            var id = $(this).data('id');
            if ($('.quiz-ans-' + id).hasClass('show')) {
                $('.quiz-ans-' + id).removeClass('show')
            } else {
                $('.quiz-ans-' + id).addClass('show')
            }
        });

        $(document).on('keyup', '.word_count', function() {
            var id = $(this).data('id');
            var text = $('#writing_text-' + id).val();
            var ch = text.length;
            $('#word-counter-' + id).text(ch + '/200');
        });

        const reactionContainer = $('#reaction-container-2029');
        const reactionImages = [
            'http://192.168.29.191/like.png' // Thumbs up
        ];
        $(document).on('click', '#add-reaction', function() {
            //$('#reaction-container-2029').append('<div class="reaction"></div>');
            // const reaction = $('<div class="reaction"></div>');
            // const img = $('<img>').attr('src', reactionImages[Math.floor(Math.random() * reactionImages.length)]).attr('alt', 'Reaction');

            // reaction.append(img);
            // //reactionContainer.append(reaction);
            // $('#reaction-container-2029').append(reaction);
            // // Random horizontal spread
            // const spread = (Math.random() - 0.5) * 100; // Spread range: -50px to +50px
            // const animationDuration = 3000; // 3 seconds

            // reaction.css({

            // transform: `translateX(-50%) translateX(${spread}px)`
            // });

            // // Animate the reaction upwards and fade out
            // reaction.animate(
            // {
            //     bottom: '400px',
            //     opacity: 0
            // },
            // animationDuration,
            // function () {
            //     $(this).remove(); // Remove the element after animation ends
            // }
            // );

            const reaction = document.createElement('div');
            reaction.classList.add('reaction');

            const img = document.createElement('img');
            img.src = reactionImages[Math.floor(Math.random() * reactionImages.length)];
            img.alt = 'Reaction';

            reaction.append(img);

            // Randomize horizontal spread
            const spread = (Math.random() - 0.5) * 100; // Spread range: -50px to 50px
            reaction.style.setProperty('--spread', `${spread}px`);

            $('#reaction-container-2029').append(reaction);

            // Remove reaction after animation
            reaction.addEventListener('animationend', () => {
                reaction.remove();
            });

        });

        function guestRemove(id, name) {
            Swal.fire({
                title: 'Are you sure?',
                text: "remove " + name,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    guestList(id);
                }
            })
        }

        function guestList(id = '') {
            $.ajax({
                url: '/teacher/remove_space_guest',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    sid: '{{ $data->id }}'
                },
                dataType: 'text',
                success: function(d) {
                    if (id != '') {
                        toastr.success('removed ' + name, 'Deleted');
                    }
                    $('#guest_list').html(d);
                }
            });
        }

        function userDataClear() {
            $.ajax({
                url: '/teacher/spaceUserUpdate',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(d) {

                }
            });
        }

        function reactAnim(id, type) {
            //$('#reaction-container-'+id).css('display', 'block');
            const reaction = document.createElement('div');
            reaction.classList.add('reaction');

            const img = document.createElement('img');
            //img.src = reactionImages[Math.floor(Math.random() * reactionImages.length)];
            if (type == 1) {
                img.src = '/like.png';
            } else {
                img.src = '/unlike.png';
            }
            img.alt = 'Reaction';

            reaction.append(img);

            // Randomize horizontal spread
            const spread = (Math.random() - 0.5) * 100; // Spread range: -50px to 50px
            reaction.style.setProperty('--spread', `${spread}px`);

            $('#reaction-container-' + id).append(reaction);

            // Remove reaction after animation
            reaction.addEventListener('animationend', () => {
                reaction.remove();
                // $('#reaction-container-'+id).css('display', 'none');
            });
        }

        function showCon() {
            $('#content_form')[0].reset();
            allFalse();
            $('.select-content-type-head').css('display', 'block');
            $('.add-content-select-area').css('display', 'flex');
            $('#post_writing').css('display', 'block');
            $('#poll_sec').css('display', 'none');
            $('#quiz_sec').css('display', 'none');
            $('.post-add-header').text('Add Content');
            $('.add-content-main-area2').css({
                "right": "-100%"
            }); // Reset to initial position
            $('.add-content-area').fadeIn();

            // Show .day-and-week-area as well
            $('.add-content-main-area').show().animate({
                "right": "0"
            }, 300);
        }

        $(".descriptionbtn").click(function() {
            $("#tClassmate").hide();
        });

        $(".settingsbtn").click(function() {
            if ('{{ $data->thr_id }}' == '{{ Auth::user()->uid }}') {
                // $("#sDescription").hide();
                // $("#sSettings").show();
                $("#tClassmate").hide();
                $("#dDescription").hide();
                $("#dSettings").show();
            }
        });

        $(".classmatebtn").click(function() {
            if ('{{ $data->thr_id }}' == '{{ Auth::user()->uid }}') {
                // $("#sDescription").hide();
                // $("#sSettings").show();
                $("#dDescription").hide();
                $("#dSettings").hide();
                $("#tClassmate").show();
            }
        });

        $(document).on('click', '.image-search2', function(event) {
            //$('#image_search').modal('toggle');
            if (event.key === 'Enter') {
                var data = $(this).val();
                if (data == '') {
                    toastr.error('Enter any keyword');
                } else {
                    $('#image_search').modal('toggle');
                    imgSearch(1);
                }
            }
        });
        $(document).on('keydown', '.image-search', function(event) {
            if (event.key === 'Enter') {
                var data = $(this).val();
                if (data == '') {
                    toastr.error('Enter any keyword');
                } else {
                    contentSearch(data);
                }
            }
        });

        $(document).on('click', '.upload_img', function(event) {
            contentSearch('');
        });
        $(document).on('click', '.video_thum', function(event) {
            $('#youtubeModal').modal('toggle');
        });

        const form = document.getElementById('content_form');
        const post_form = document.getElementById('post_form');

        // Prevent form submission when Enter is pressed
        form.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });
        post_form.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });

        $(document).on('click', '.close-button', function() {
            $('#image_full ').css('display', 'none');
        });

        $(document).on('click', '.image', function() {
            var img = $(this).data('img');
            console.log(img);
            $('#image_full_src2').attr('src', img);
            $('#image_full2').modal('toggle');
        });

        $(document).on('click', '.image2', function() {
            var id = $(this).data('id');
            var img = $(this).data('img');
            $('#image_full_src').attr('src', img);
            $('#full_like').data('id', id);
            $('#image_full').css('display', 'block');
            loadFullPost(id);
        });

        $(document).on('click', '#next_post', function() {
            var id = $(this).data('id');
            // var img = $(this).data('img');
            // $('#image_full_src').attr('src', img);
            // $('#image_full').css('display', 'block');
            loadFullPost(id);
        });
        $(document).on('click', '#pre_post', function() {
            var id = $(this).data('id');
            // var img = $(this).data('img');
            // $('#image_full_src').attr('src', img);
            // $('#image_full').css('display', 'block');
            loadFullPost(id);
        });

        $(document).on('click', '#comment_send', function() {
            var id = $(this).data('id');
            var comment = $('#comment_text-full').val();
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
                        $('#comment_text-full').val('');
                        loadFullPost(id);
                        loadPost();
                    }
                });
            }
        });

        function loadFullPost(id, type = 0) {
            //  $('#image_full_src').attr('src', img);
            $.ajax({
                url: '/teacher/load_post_details',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    sid: '{{ $data->id }}',
                    type: 1
                },
                success: function(d) {
                    userDataClear();
                    console.log(d);
                    $('#comment_send').data('id', id);
                    $('#full_like').text('id', id);
                    //$('#total_like').text(d.like);
                    $('#full_like').html(d.likes);
                    $('#total_rating').html(d.rate);
                    $('#total_score').html(d.score);
                    $('#total_review_number').text(d.checks);
                    if(d.d.username==1){
                        $('#post_owner').text(d.d.name);
                    }else{
                        $('#post_owner').text('Anonymous');
                    }
                    $('#full_desc').html(d.d.description);
                    if (d.d.profile && d.d.username==1) {
                        $('#post_profile').attr('src', d.d.profile);
                    } else {
                        $('#post_profile').attr('src', '/profile.png');
                    }
                    $('.comment_layout').html(d.comment);
                    $('#image_full_src').attr('src', d.d.image);
                    $('#next_post').data('id', d.next);
                    $('#pre_post').data('id', d.previous);
                    $('#next_post').css('opacity', '1.0');
                    $('#pre_post').css('opacity', '1.0');
                    if (d.next == '') {
                        $('#next_post').css('opacity', '0.2');
                    }
                    if (d.previous == '') {
                        $('#pre_post').css('opacity', '0.2');
                    }
                    $('#attachment_btn').attr('onclick', 'commentSend2(' + id + ')')
                    console.log(d.d.image);
                    if (type > 0) {
                        $('#review-' + id).html(d.rate);
                        $('#like-' + id).html(d.likes);
                        $('#score-' + id).html(d.score);
                    }
                }
            });
        }

        function goBack() {
            window.location = '/rozna_space_check';
        }

        var quizImg = null;

        function optionImg(id) {
            quizImg = id;
            $('#image_search').modal('toggle');
            imgSearch(1);
        }

        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
        let timerInterval = null;
        let totalTime = 0;
        let isPaused = true;

        function formatTime(time) {
            return time < 10 ? `0${time}` : time;
        }

        function toggleTimer() {
            if (isPaused) {
                startTimer();
            } else {
                pauseTimer();
            }
        }

        function startTimer() {
            const minutes = parseInt(document.getElementById('minutes').value) || 0;
            const seconds = parseInt(document.getElementById('seconds').value) || 0;

            if (totalTime === 0) {
                totalTime = minutes * 60 + seconds;

                if (totalTime <= 0) {
                    alert("Please set a valid time.");
                    return;
                }
            }

            isPaused = false;
            document.getElementById("startPauseButton").innerHTML = '<i class="fas fa-pause"></i>';

            if (!timerInterval) {
                runTimer();
            }
        }

        function updateTimer() {
            const timerDisplay = document.getElementById('timer');
            const endTime = localStorage.getItem("timerEndTime");

            if (!endTime) return; // If no timer is stored, exit

            totalTime = endTime;
            runTimer();
        }

        updateTimer();

        function pauseTimer() {
            isPaused = true;
            clearInterval(timerInterval);
            timerInterval = null;
            document.getElementById("startPauseButton").innerHTML = '<i class="fa-solid fa-play"></i>';
        }

        function runTimer() {
            timerInterval = setInterval(() => {
                if (totalTime <= 0) {
                    clearInterval(timerInterval);
                    timerInterval = null;
                    document.getElementById('timerDisplay').textContent = "Time's up!";
                    document.getElementById('timerDisplay2').textContent = "Time's up!";
                    document.getElementById("startPauseButton").innerHTML = '<i class="fa-solid fa-play"></i>';
                    localStorage.removeItem("timerEndTime");
                    return;
                }

                totalTime--;
                localStorage.setItem("timerEndTime", totalTime);
                const displayMinutes = Math.floor(totalTime / 60);
                const displaySeconds = totalTime % 60;
                document.getElementById('timerDisplay').textContent =
                    `${formatTime(displayMinutes)}:${formatTime(displaySeconds)}`;
                document.getElementById('timerDisplay2').textContent =
                    `${formatTime(displayMinutes)}:${formatTime(displaySeconds)}`;
            }, 1000);
        }

        function addOneMinute() {
            totalTime += 60; // Add 60 seconds (1 minute)

            if (!timerInterval && !isPaused) {
                runTimer(); // Start the timer if it's paused
            }

            const displayMinutes = Math.floor(totalTime / 60);
            const displaySeconds = totalTime % 60;
            document.getElementById('timerDisplay').textContent =
                `${formatTime(displayMinutes)}:${formatTime(displaySeconds)}`;
            document.getElementById('timerDisplay2').textContent =
                `${formatTime(displayMinutes)}:${formatTime(displaySeconds)}`;
        }

        function resetTimer() {
            clearInterval(timerInterval);
            timerInterval = null;
            totalTime = 0;
            isPaused = true;
            document.getElementById('timerDisplay').textContent = "00:00";
            document.getElementById('timerDisplay2').textContent = "00:00";
            document.getElementById('minutes').value = "";
            document.getElementById('seconds').value = "";
            document.getElementById("startPauseButton").innerHTML = '<i class="fa-solid fa-play"></i>';
        }
    </script>

    <script>
        let isPlaying = false;
        var audioP = null;
        $("#playBtn").click(function() {
            if (!isPlaying) {
                // Start the animation by adding the class
                $('#musicAnimation').addClass('spin-animation');
                $('#musicAnimation2').addClass('spin-animation');
                isPlaying = true;
                $(".pushicon").show();
                $(".playicon").hide();
                var au = $('#customSelect').val();
                audio = new Audio(au);
                audio.play();
                audio.addEventListener('ended', () => {
                    // Reset the playback position and play again
                    audio.currentTime = 0;
                    audio.play();
                });
            } else {
                // Stop the animation by removing the class
                $('#musicAnimation').removeClass('spin-animation');
                $('#musicAnimation2').removeClass('spin-animation');
                isPlaying = false;
                $(".pushicon").hide();
                $(".playicon").show();
                audio.pause();
            }
        });
        $(document).on('change', '#customSelect', function() {
            if (isPlaying) {
                $('#musicAnimation').removeClass('spin-animation');
                $('#musicAnimation2').removeClass('spin-animation');
                isPlaying = false;
                $(".pushicon").hide();
                $(".playicon").show();
                audio.pause();
            }
        });
        // $(document).on('click', '.song-description-title', function() {
        //     var id = $(this).data('id');
        //     const iframe = document.getElementById('i-'+id);
        //     if (iframe.requestFullscreen) {
        //         iframe.requestFullscreen();
        //     } else if (iframe.webkitRequestFullscreen) { // Safari
        //         iframe.webkitRequestFullscreen();
        //     } else if (iframe.msRequestFullscreen) { // IE/Edge
        //         iframe.msRequestFullscreen();
        //     }
        // });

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
            $('.space').css('background-image', 'url(' + img + ')');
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

        $(".onOfbtn").click(function() {
            var type = $(this).data('id');
            if ($(this).hasClass('on')) {
                var data = 0;
            } else {
                var data = 1;
            }
            $(this).toggleClass("on");
            if (type == 'activity') {
                toggleOverlay(1);
            }
            if (type == 'username') {
                if (data == 1) {
                    data = 0;
                } else {
                    data = 1;
                }
            }
            addData(data, type);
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
                    type: 1,
                    color
                },
                success: function(data) {

                }
            });
        }

        function changeColor2(id, type) {
            //alert(id);
            var color = 'FFFFFF';
            if (type == 1) {
                color = 'FFFFFF';
                $('#content-id_' + id).css('background-color', '#FFFFFF');
            }
            if (type == 2) {
                color = 'FFF5D3';
                $('#content-id_' + id).css('background-color', '#FFF5D3');
            }
            if (type == 3) {
                color = 'DCBAFE';
                $('#content-id_' + id).css('background-color', '#DCBAFE');
            }
            if (type == 4) {
                color = 'FFE7D9';
                $('#content-id_' + id).css('background-color', '#FFE7D9');
            }
            if (type == 5) {
                color = 'C5D8FC';
                $('#content-id_' + id).css('background-color', '#C5D8FC');
            }
            $.ajax({
                url: '/teacher/space_post_color',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    type: 2,
                    color
                },
                success: function(data) {

                }
            });
        }

        function changeChoose(con, type) {
            $('.color-dot').removeClass('active');
            var color = 'FFFFFF';
            if (type == 1) {
                color = 'FFFFFF';
                $('.dot0').addClass('active');
            }
            if (type == 2) {
                color = 'FFF5D3';
                $('.dot1').addClass('active');
            }
            if (type == 3) {
                color = 'DCBAFE';
                $('.dot2').addClass('active');
            }
            if (type == 4) {
                color = 'FFE7D9';
                $('.dot3').addClass('active');
            }
            if (type == 5) {
                color = 'C5D8FC';
                $('.dot4').addClass('active');
            }
            $('#content_color').val(color);
            $('#post_color').val(color);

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
        let ConEditor;
        // ClassicEditor
        //     .create(document.querySelector('#post_desc'))
        //     .then(editor => {
        //         //editor.setData('<p>Modified from the console!</p>');
        //         console.log(editor);
        //         const setDataToEditor = () => {
        //             const data = '';
        //             editor.setData(data);
        //             window.editor = editor;
        //             ConEditor = editor;
        //         };

        //         // Attach click event to the button
        //         const setDataButton = document.querySelector('#setDataButton');
        //         setDataButton.addEventListener('click', setDataToEditor);
        //     })
        //     .catch(error => {
        //         console.error(error);
        //     });

        ClassicEditor
            .create(document.querySelector('#post_desc'))
            .then(editor => {
                window.editor = editor;
                ConEditor = editor;
            });

        // $(document).on('blur', '#mathInput', function(){
        //     var data = $(this).val();
        //     console.log(data);
        //     ConEditor.setData(data);
        //     MathJax.typeset();
        // });

        function insertSymbol(symbol) {
            let editor = document.getElementById("mathEditor");
            let cursorPos = editor.selectionStart;
            let textBefore = editor.value.substring(0, cursorPos);
            let textAfter = editor.value.substring(cursorPos);

            editor.value = textBefore + symbol + textAfter;
            editor.focus();
            editor.selectionStart = editor.selectionEnd = cursorPos + symbol.length;
            katex.render(currentLatex, editor);
        }

        function renderMath(place) {
            let input = document.getElementById("mathInput").value;
            if (place == 1) {
                let o = ConEditor.getData();
                //console.log(o);
                ConEditor.setData(o + ' $$' + input + '$$');
            }
            if (place == 2) {
                let o = YourEditor.getData();
                //console.log(o);
                YourEditor.setData(o + ' $$' + input + '$$');
            }
            if (place == 'qo') {
                let o = $('#quiz_question').val();
                $('#quiz_question').val(o + ' $$' + input + '$$');
            }
            if (place == 'qo1') {
                let o = $('#option_a').val();
                $('#option_a').val(o + ' $$' + input + '$$');
            }
            if (place == 'qo2') {
                let o = $('#option_b').val();
                $('#option_b').val(o + ' $$' + input + '$$');
            }
            if (place == 'qo3') {
                let o = $('#option_c').val();
                $('#option_c').val(o + ' $$' + input + '$$');
            }
            if (place == 'qo4') {
                let o = $('#option_d').val();
                $('#option_d').val(o + ' $$' + input + '$$');
            }
            if (place == 'po') {
                let o = $('#poll_question').val();
                $('#poll_question').val(o + ' $$' + input + '$$');
            }
            if (place == 'po1') {
                let o = $('#poll_option_a').val();
                $('#poll_option_a').val(o + ' $$' + input + '$$');
            }
            if (place == 'po2') {
                let o = $('#poll_option_b').val();
                $('#poll_option_b').val(o + ' $$' + input + '$$');
            }
            if (place == 'po3') {
                let o = $('#poll_option_c').val();
                $('#poll_option_c').val(o + ' $$' + input + '$$');
            }
            if (place == 'po4') {
                let o = $('#poll_option_d').val();
                $('#poll_option_d').val(o + ' $$' + input + '$$');
            }
            $('#mathInput').val('');
            $('#mathClose').click();
            // document.getElementById("post_desc").value = `\\[${input}\\]`;
            // MathJax.typeset();
        }

        // const quill = new Quill('#post_desc', {
        //     theme: 'snow'
        // });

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
                    console.log("post_atc: " + cImg);
                    if (commentImg) {
                        commentImgData = '{{ env('APP_URL') }}' + res;
                        commentSend(commentImgId, 2);
                    } else {
                        if (cImg) {
                            if (content_edit) {
                                var img = '<img src="{{ env('APP_URL') }}' +
                                    res + '">';
                                //$('#content_edit_data').html(img);
                                $('#content_image2').val('{{ env('APP_URL') }}' + res);
                                $('.upload_img').attr('src', '{{ env('APP_URL') }}' + res);
                            } else {
                                var img =
                                    '<a href="#!" onclick="attchDel()" style="color: red;"><i class="fa-solid fa-trash"></i>  &nbsp;</a>  </br> <img src="{{ env('APP_URL') }}' +
                                    res + '">';
                                //$('#content_data').html(img);
                                $('.upload_img').attr('src', '{{ env('APP_URL') }}' + res);
                                $('#content_image').val('{{ env('APP_URL') }}' + res);
                            }

                        } else {
                            if (post_edit) {
                                // $('#content_edit_post').html('<img src="{{ env('APP_URL') }}' + res +
                                //     '">');
                                $('#post_image').val('{{ env('APP_URL') }}' + res);
                                $('.upload_img').attr('src', '{{ env('APP_URL') }}' + res);
                            } else {
                                $('#post_image').val('{{ env('APP_URL') }}' + res);
                                var img = '<img src="{{ env('APP_URL') }}' + res +
                                    '" style="height: 150px">';
                                // $('#attach_file').html(img);
                                $('.upload_img').attr('src', '{{ env('APP_URL') }}' + res);
                                console.log(img);
                            }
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
            $('#ppt_singel_file').click();
        });

        $(document).on('click', '#post_file2', function() {
            $('#singel_file').click();
        });
        $(document).on('click', '#post_file3', function() {
            $('#singel_file').click();
        });
        $(document).on('click', '#post_file4', function() {
            commentImg = false;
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
                $('#activity_lock').removeClass('on');
                addData("0", col);
            } else {
                overlay.style.display = 'flex';
            }
        }

        $(document).on('click', '.fa-thumbs-up', function() {
            var id = $(this).data('id');
            var data = $(this).data('type');
            var like = $(this).data('like');
            addLike(id, data, 1);
            if (data == 1) {
                $(this).data('type', 0);
                $(this).data('like', like + 1);
                $(this).attr('src', '/assets/space/images/like.png');
                $('#l-' + id).text(like + 1);
                reactAnim(id, 1);
            } else {
                $(this).data('type', 1);
                $(this).data('like', like - 1);
                $(this).attr('src', '/assets/space/images/unlike.png');
                $('#l-' + id).text(like - 1);
                reactAnim(id, 0);
            }

        });

        $(document).on('click', '.fa-thumbs-up2', function() {
            var id = 'main';
            reactAnim(id, 1);
            addLike(id, '{{ $data->id }}', 0);
        });

        function starRating(id, data) {
            addLike(id, data, 2);
            loadFullPost(id);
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
                title: 'Are you sure you want to clear the space?',
                text: "",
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

        function commentSend(id, type = 0) {
            if (type == 0) {
                var comment = $('#comment_text-' + id).val();
            } else {
                var comment = commentImgData;
            }
            if (comment != '') {
                $.ajax({
                    url: '/teacher/add_comment',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        data: comment,
                        type
                    },
                    dataType: 'text',
                    success: function() {
                        loadPost();
                        loadFullPost(id);
                    }
                });
            }
        }

        function commentSend2(id) {
            commentImg = true;
            commentImgId = id;
            $('#singel_file').click();
        }

        function wordSend(id) {
            var comment = $('#word_text-' + id).val().trim();
            var ww = comment.split(' ');
            if (ww.length > 3) {
                return toastr.error('Enter max 3 words');
            }
            if (comment != '') {
                $.ajax({
                    url: '/teacher/add_word_cloud',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id,
                        sid: '{{ $data->id }}',
                        data: comment,
                        type: 1
                    },
                    dataType: 'text',
                    success: function() {
                        loadPost();
                    }
                });
            }
        }

        function writingSend(id) {
            var comment = $('#writing_text-' + id).val();
            if (comment != '') {
                $.ajax({
                    url: '/teacher/add_word_cloud',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id,
                        sid: '{{ $data->id }}',
                        data: comment,
                        type: 2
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
                    //loadPost();
                    loadFullPost(id, 1);
                }
            });
        }

        function qrGen(download = 0) {
            var id = '{{ $data->skey }}';
            var data = '{{ env('APP_URL') }}space_view?id=' + id;
            var size = 200;
            if (download == 1) {
                window.location = '/api/qr_download?id=' + id;
            } else {
                $('#invite_img').html('<h1>Loading...</h1>');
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
                    cid: '{{request()->cid}}'
                },
                dataType: 'json',
                success: function(data) {
                    //console.log(data);
                    $('#post_list').html(data.data);
                    if (window.MathJax) {
                        MathJax.typesetPromise(["#post_list"]).then(() => {
                            console.log("MathJax rendering completed after AJAX call!");
                        }).catch((err) => console.error("MathJax rendering error:", err));
                    } else {
                        console.error("MathJax is not loaded.");
                    }
                    loadWord();
                    loadSlides(data.con);
                    // var myDiv = document.getElementById("myDiv");
                    // myDiv.scrollTop = myDiv.scrollHeight;
                    const hash = window.location.hash; // Get the hash from the URL
                    console.log('Hash detected:', hash); // Debugging: Print the hash
                    if (hash) {
                        const targetElement = document.querySelector(hash); // Find the target element
                        console.log('Target element:', targetElement); // Debugging: Print the target element
                        if (targetElement) {
                            // Ensure scrolling works even if the content loads late
                            setTimeout(() => {
                                targetElement.scrollIntoView({
                                    behavior: 'smooth'
                                });
                                console.log('Scrolled to target element.');
                                setTimeout(() => {
                                    history.replaceState(null, document.title, window.location
                                        .pathname + window.location.search);
                                    var cid = hash.split('_');

                                    const tooltipContainer = document.getElementById('tooltip' +
                                        cid[1]);
                                    const tooltipText = document.getElementById('tooltipText' +
                                        cid[1]).querySelector('span');
                                    let timeoutId; // To store the timeout reference
                                    const message = "Enable for guests to see the post.";
                                    tooltipContainer.classList.add('show');
                                    tooltipContainer.classList.remove(
                                        'hide'); // Ensure it starts visible

                                    // Start the typing animation
                                    typeText(message, tooltipText);

                                    // Clear any existing timeout
                                    clearTimeout(timeoutId);

                                    // Hide the tooltip after 5 seconds
                                    timeoutId = setTimeout(() => {
                                        tooltipContainer.classList.add(
                                            'hide'); // Add the hide class for animation

                                        // Remove the `show` class after the animation ends (matching CSS transition duration)
                                        setTimeout(() => {
                                            tooltipContainer.classList.remove(
                                                'show');
                                            tooltipContainer.classList.remove(
                                                'hide');
                                            tooltipText.textContent =
                                                ""; // Clear text when hidden
                                        }, 400); // Match the CSS transition time (0.4s)
                                    }, 30000);



                                }, 500);
                            }, 100); // Delay to ensure the element is loaded
                        } else {
                            console.error('Target element not found for hash:', hash);
                        }
                    }
                }
            });
        }

        loadPost();
        var cdata = '';
        function openContentqrlink(id){
            var skey = '{{ $data->skey }}';
            cdata = '{{ env('APP_URL') }}space_content_view?id=' + skey+'&cid='+id;
            $('#invitation-urls22').text(cdata);
            qrGen2();
        }

        function qrGen2(download=0){
            var size = 200;
            if (download == 1) {
                window.location = '/api/qr_data_download?data=' + cdata;
            } else {
                $('#invite_img2').html('<h1>Loading...</h1>');
                $.ajax({
                    url: '/api/generateQRCode',
                    method: 'post',
                    data: {
                        data: cdata,
                        size: size,
                        download
                    },
                    dataType: 'text',
                    success: function(res) {

                        $('#invite_img2').html(res + '<br><a target="_blank" href="' + cdata + '>' + cdata +
                            '</a>');
                        $('#invite_download2').attr('href', cdata);
                        //$('#invite_title2').text('Invitation');
                        //loadPost();
                    }
                });
            }

            // var text = "{{env('APP_URL')}}teacher/content_space_view/{{request()->id}}?cid="+id;
            // if (navigator.clipboard && navigator.clipboard.writeText) {
            // // Modern async API
            // return navigator.clipboard.writeText(text);
            // } else {
            // // Fallback for older browsers
            // var tempInput = $('<textarea>');
            // $('body').append(tempInput);
            // tempInput.val(text).select();
            // document.execCommand('copy');
            // tempInput.remove();
            // return Promise.resolve();
            // }
        }

        function copylink3() {
            toastr.info('Invition link copy!', 'Copy');
            $('#invitation-urls22').html(
                '<input type="text" id="invitation-urls" value="'+cdata+'">'
            );
            var tempInput = $('#invitation-urls').select();
            tempInput[0].setSelectionRange(0, 99999); // For mobile devices

            // Copy the selected text to the clipboard
            document.execCommand("copy");
            // $('#link_id').click();
            //Remove the temporary input element
            tempInput.remove();
            $('#invitation-urls22').html(cdata);
        }

        function loadSlides(con){
            $('#cardList').html('');
            con.forEach(item => {
                if(item.type==1){
                    var img = '/assets/images/rozna-space-page-four/image.png';
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }else if(item.type==2){
                    var img = "/assets/images/rozna-space-page-four/youtube.png";
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }else if(item.type==3){
                    var img = "/assets/images/rozna-space-page-four/ppt.svg";
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }else if(item.type==4){
                    var img = "/assets/images/content-guest/poll.svg";
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }else if(item.type==5){
                    var img = "/assets/images/rozna-space-page-four/quiz.png";
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }else if(item.type==6){
                    var img = "/assets/space/images/file.png";
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }else if(item.type==7){
                    var img = "/assets/space/images/cloud.png";
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }else if(item.type==8){
                    var img = "/assets/space/images/writing.png";
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }else if(item.type==9){
                    var img = "/balance.png";
                    var imgs = '<img src="'+img+'" style="width: 20px; height: 20px">';
                    var desc = (item.description)?item.description.substring(0, 15):'';
                    $('#cardList').append('<div class="sidebar-card" data-id="'+item.id+'" ><div class="card-index">'+item.indexing+imgs+'</div><div class="card-contents">'+desc+'</div></div>');
                }
            });
        }

        function typeText(text, element, speed = 50) {
            element.textContent = ""; // Clear previous content
            let index = 0;

            function typeChar() {
                if (index < text.length) {
                    element.textContent += text[index];
                    index++;
                    setTimeout(typeChar, speed); // Add the next character
                }
            }
            typeChar();
        }

        function loadWord() {
            var id = '{{ $data->id }}';
            $.ajax({
                url: '/teacher/loadWord',
                method: 'post',
                data: {
                    id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(data) {
                    //console.log(data[0].id);
                    var list = [
                        ['Oman', 12],
                        ['India', 18],
                        ['Nepal', 18],
                        ['USA', 18],
                        ['Dubai', 18]
                    ];
                    data.forEach(r => {
                        const canvas = document.getElementById('word-canvas-' + r.id);
                        WordCloud(canvas, {
                            list: r.list
                        });
                    });
                }
            });
        }
        var reactions = 0;


        function load_full_content(id, newC = 0) {
            $.ajax({
                url: '/teacher/load_full_content',
                method: 'post',
                data: {
                    id,
                    newC,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'text',
                success: function(data) {
                    $('#content-id_' + id).html(data);
                    if (newC == 1) {
                        $('#post_list').append(data);
                        userDataClear();
                    } else {
                        $('#content-id_' + id).html(data);
                    }
                }
            });
        }

        function load_content_post(id, cid) {
            $.ajax({
                url: '/teacher/load_content_post',
                method: 'post',
                data: {
                    id,
                    cid,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'text',
                success: function(data) {
                    //console.log(data);
                    userDataClear();
                    $('#post_hero_' + cid).append(data)
                }
            });
        }

        function load_post_comment(id) {
            $.ajax({
                url: '/teacher/load_post_comment',
                method: 'post',
                data: {
                    id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'text',
                success: function(data) {
                    //console.log(data);
                    userDataClear();
                    $('.cm_' + id).html(data);
                    $('.cm_' + id).animate({
                        scrollTop: $('.cm_' + id)[0].scrollHeight
                    }, 1000);
                }
            });
        }

        function chcekSpace() {
            var id = '{{ $data->id }}';
            $.ajax({
                url: '/teacher/chcekSpace',
                method: 'post',
                data: {
                    id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(data) {
                    $('#total_live').text(data.live);
                    $('#total_re').text(data.like);
                    $('#total_re2').text(data.like);
                    if (data.type == 99) {
                        let pageWidth = window.innerWidth;
                        if (pageWidth <= 481) {
                            reactAnim('main2', 1);
                        } else {
                            reactAnim('main', 1);
                        }
                        userDataClear();
                    }

                    if (data.live != space_user) {
                        space_user = data.live;
                        guestList();
                    }

                    reactions = data.like;
                    if (data.data == 1 && data.type == 0) {
                        loadPost();
                    } else if (data.data > 1 && data.type == 3) {
                        loadFullPost(data.data, 3);
                    } else if (data.data > 1 && data.type == 7) {
                        loadWord();
                        userDataClear();
                    } else if (data.data > 1 && data.type == 8) {
                        load_full_content(data.data);
                        //userDataClear();
                    } else if (data.data > 1 && data.type == 9) {
                        load_full_content(data.data, 1);
                        //userDataClear();
                    } else if (data.data > 1 && data.type == 100) {
                        load_content_post(data.space_content, data.data);
                    } else if (data.data > 1 && data.type == 99) {
                        load_post_comment(data.data);
                    } else if (data.data > 1 && data.type > 0) {
                        poll_summary(data.data, data.type);
                    }
                    let pageWidth = window.innerWidth;
                    if (data.space.reactions == 1) {
                        if (pageWidth <= 481) {
                            $('.reaction_layout').css('display', 'none');
                            $('.reaction_layout2').css('display', 'block');
                        } else {
                            $('.reaction_layout2').css('display', 'none');
                            $('.reaction_layout').css('display', 'block');
                        }
                    } else {
                        $('.reaction_layout').css('display', 'none');
                        $('.reaction_layout2').css('display', 'none');
                    }
                    if (pageWidth <= 481) {
                        $('.full_screen').css('display', 'none');
                        $('#post_list').css('margin-bottom', '90px');
                        $('.poll_img').css('width', '100%');
                    } else {
                        $('.full_screen').css('display', 'block');
                        $('#post_list').css('margin-bottom', '10px');
                        $('.poll_img').css('width', 'fit-content');
                    }
                },
                error: function() {
                    window.location = '/';
                },
                statusCode: {
                    302: function(response) {
                        window.location = '/';
                    },
                }
            });
        }

        function fullScreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.error(`Error attempting to enable fullscreen: ${err.message}`);
                });
            } else {
                document.exitFullscreen();
            }
        }

        function poll_summary(id, type) {
            $.ajax({
                url: '/teacher/poll_summary',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    type
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    var def = 150;
                    if (type == 1) {
                        $('#collapseExample1' + id).html(data.data);
                        $('#pa-' + id).text(data.per1 + '% (' + data.poll1 + ')');
                        $('#pb-' + id).text(data.per2 + '% (' + data.poll2 + ')');
                        $('#pc-' + id).text(data.per3 + '% (' + data.poll3 + ')');
                        $('#pd-' + id).text(data.per4 + '% (' + data.poll4 + ')');

                        $('#pha-' + id).animate({
                            height: data.per1 + def + 'px'
                        }, 500);
                        $('#phb-' + id).animate({
                            height: data.per2 + def + 'px'
                        }, 500);
                        $('#phc-' + id).animate({
                            height: data.per3 + def + 'px'
                        }, 500);
                        $('#phd-' + id).animate({
                            height: data.per4 + def + 'px'
                        }, 500);
                    } else if (type == 2) {
                        $('#collapseExample1' + id).html(data.data);
                        $('#qa-' + id).text(data.per1 + '% (' + data.poll1 + ')');
                        $('#qb-' + id).text(data.per2 + '% (' + data.poll2 + ')');
                        $('#qc-' + id).text(data.per3 + '% (' + data.poll3 + ')');
                        $('#qd-' + id).text(data.per4 + '% (' + data.poll4 + ')');

                        $('#qha-' + id).animate({
                            height: data.per1 + def + 'px'
                        }, 500);
                        $('#qhb-' + id).animate({
                            height: data.per2 + def + 'px'
                        }, 500);
                        $('#qhc-' + id).animate({
                            height: data.per3 + def + 'px'
                        }, 500);
                        $('#qhd-' + id).animate({
                            height: data.per4 + def + 'px'
                        }, 500);
                    } else if (type == 3) {
                        $('#l-' + id).text(data.data);
                        reactAnim(id, data.like);
                    }
                }
            });
        }

        const interval = setInterval(function() {
            if (document.activeElement.tagName === "INPUT") {
                console.log("An input is in focus");
            } else {
                chcekSpace();
            }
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
            tempInput.val("{{ env('APP_URL') }}space_view?id={{ $data->skey }}");

            // Select the text inside the input element
            tempInput.select();
            tempInput[0].setSelectionRange(0, 99999); // For mobile devices

            // Copy the selected text to the clipboard
            document.execCommand("copy");

            // Remove the temporary input element
            tempInput.remove();
        }

        function copylink2() {
            toastr.info('Invition link copy!', 'Copy');
            $('#invitation-urls2').html(
                '<input type="text" id="invitation-urls" value="{{ env('APP_URL') }}space_view?id={{ $data->skey }}">'
            );
            var tempInput = $('#invitation-urls').select();
            tempInput[0].setSelectionRange(0, 99999); // For mobile devices

            // Copy the selected text to the clipboard
            document.execCommand("copy");
            // $('#link_id').click();
            //Remove the temporary input element
            tempInput.remove();
            $('#invitation-urls2').html('{{ env('APP_URL') }}space_view?id={{ $data->skey }}');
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
            //var desc = $(this).data('desc');
            var type = $(this).data('type');
            var con = $(this).data('con');
            //var con = '';
            var desc = '';
            $('#content_id').val(id);
            $('#content_image2').val('');
            $.ajax({
                url: '/teacher/load_post_details',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    type: 2
                },
                success: function(d) {
                    console.log(d);
                    //con = d.con;
                    desc = d.description;
                    YourEditor2.setData(desc);
                }
            });
            var del_btn = '';
            if (con) {
                del_btn =
                    '<a href="#!" onclick="attchDel2()" class="btn btn-danger mt-2"> Remove <i class="fa-solid fa-trash"></i>  &nbsp;</a>';
            }

            if (type == 1) {
                var img = '<img src="' +
                    con + '">' + del_btn +
                    '<div class="upload-and-search-btn img_search mt-3" style="display: flex; gap: 15px;">' +
                    '<button type="button" id="post_file2">  <i class="fas fa-upload"></i>Upload Image</button>' +
                    '<button type="button"  class="search_img"> <i class="fas fa-search"></i> Search Image</button>' +
                    '</div>';
                $('#content_edit_data').html(img);
            }
            if (type == 2) {
                var html =
                    '<iframe width="100%" height="250" src="https://www.youtube.com/embed/' +
                    con +
                    '" title="Kitaben Bahut Si HD Video Song | Baazigar | Shahrukh Khan, Shilpa Shetty | 90s Hit Song |Old is Gold" frameborder="0" allowfullscreen></iframe>' +
                    del_btn +
                    '<button type="button" class="btn btn-success youtube_btn mt-2 ml-2">Replace</button>';
                $('#content_edit_data').html(html);
            }
            if (type == 3) {

                $('#content_edit_data').html('<div class="song-images">' +
                    '<img class="ppt_btn" src="https://freepowerpointtemplates.com/wp-content/uploads/PowerPoint-Logo-Cover-FreePowerPointTemplates-580x320.png" alt="Content" data-bs-toggle="modal" data-bs-target="#ppt_modal" data-id="">' +
                    '</div><input type="file" class="mt-2" name="file" accept=".pptx">' + del_btn);
            }

        });

        $(document).on('click', '.con_ed2', function() {
            var id = $(this).data('id');
            $('.select-content-type-head').css('display', 'none');
            $('.add-content-select-area').css('display', 'none');
            $('#quiz_sec').css('display', 'none');
            $('#poll_sec').css('display', 'none');
            $('#post_writing').css('display', 'none');
            $('.post-add-header').text('Update Content');
            //showCon();
            $('.add-content-main-area').css({
                "right": "-100%"
            }); // Reset to initial position
            $('.add-content-area').fadeIn();

            // Show .day-and-week-area as well
            $('.add-content-main-area').show().animate({
                "right": "0"
            }, 300);
            $.ajax({
                url: '/teacher/load_post_details',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    type: 2
                },
                success: function(d) {
                    console.log(d);
                    allFalse();
                    //con = d.con;
                    $('#content_edit_id').val(id);
                    $('#content_type').val(d.type);
                    $('#content_image').val(d.content);
                    const quiz = JSON.parse(d.quiz);
                    if (d.type == 4) {
                        $('#poll_sec').css('display', 'block');
                        $('#poll_question').val(quiz.question);
                        $('#poll_option_a').val(quiz.option_a);
                        $('#poll_option_b').val(quiz.option_b);
                        $('#poll_option_c').val(quiz.option_c);
                        $('#poll_option_d').val(quiz.option_d);
                        $('.option_img1').attr('src', quiz.op_img1);
                        $('.option_img2').attr('src', quiz.op_img2);
                        $('.option_img3').attr('src', quiz.op_img3);
                        $('.option_img4').attr('src', quiz.op_img4);
                        $('#op_img1').val(quiz.op_img1);
                        $('#op_img2').val(quiz.op_img2);
                        $('#op_img3').val(quiz.op_img3);
                        $('#op_img4').val(quiz.op_img4);
                        $('#quiz_time').val(quiz.quiz_time);
                        $('#content_color').val(d.color);
                    } else if (d.type == 5) {
                        $('#quiz_sec').css('display', 'block');
                        $('#quiz_question').val(quiz.question);
                        $('#option_a').val(quiz.option_a);
                        $('#option_b').val(quiz.option_b);
                        $('#option_c').val(quiz.option_c);
                        $('#option_d').val(quiz.option_d);
                        $('.option_img1').attr('src', quiz.op_img1);
                        $('.option_img2').attr('src', quiz.op_img2);
                        $('.option_img3').attr('src', quiz.op_img3);
                        $('.option_img4').attr('src', quiz.op_img4);
                        $('#op_img1').val(quiz.op_img1);
                        $('#op_img2').val(quiz.op_img2);
                        $('#op_img3').val(quiz.op_img3);
                        $('#op_img4').val(quiz.op_img4);
                        $('#quiz_type').val(quiz.quiz_type);
                        $('#quiz_time').val(quiz.quiz_time);
                        $('#content_color').val(d.color);
                        $('#fill_ans').val(quiz.anwser_text);
                        if (quiz.quiz_type == 2) {
                            $('.quiz_type2').click();
                        } else {
                            $('.quiz_type1').click();
                        }
                        if (quiz.anwser == 1) {
                            $('#checkBox1').attr('checked', true);
                        } else if (quiz.anwser == 2) {
                            $('#checkBox2').attr('checked', true);
                        } else if (quiz.anwser == 3) {
                            $('#checkBox3').attr('checked', true);
                        } else if (quiz.anwser == 4) {
                            $('#checkBox4').attr('checked', true);
                        }
                    } else if (d.type == 1) {
                        //$('.upload-video-section').css('display', 'block');
                        $('.upload-images-section').css('display', 'block');
                        $('#post_writing').css('display', 'block');
                        $('.video_thum').attr('src', d.content);
                        $('.upload_img').attr('src', d.content);
                        $('.file_upload2').css('display', 'flex');
                        ConEditor.setData(d.description);
                    } else if (d.type == 2) {
                        $('.upload-video-section').css('display', 'block');
                        //$('.upload-images-section').css('display', 'block');
                        $('#post_writing').css('display', 'block');
                        //$('.video_thum').attr('src', d.content);
                        //$('.upload_img').attr('src', d.content);
                        ConEditor.setData(d.description);
                    } else if (d.type == 3) {
                        $('#ppt_singel_file').attr("accept", ".pptx");
                        $('#post_writing').css('display', 'block');
                        $('.file_upload').css('display', 'flex');
                        ConEditor.setData(d.description);
                    } else if (d.type == 6) {
                        $('#ppt_singel_file').attr("accept", ".pdf, .docx");
                        $('#post_writing').css('display', 'block');
                        $('.file_upload').css('display', 'flex');
                        ConEditor.setData(d.description);
                    } else if (d.type == 7) {
                        $('#post_writing').css('display', 'block');
                        ConEditor.setData(d.description);
                    } else if (d.type == 8) {
                        $('#post_writing').css('display', 'block');
                        ConEditor.setData(d.description);
                    } else if (d.type == 9) {
                        $('#post_writing').css('display', 'block');
                        $('#scale_sec').css('display', 'block');
                        ConEditor.setData(d.description);
                        randId = id;
                        loadStatement();
                    }
                }
            });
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
            // var video = $(this).data('video');
            // $('#post_id').val(id);
            // $('#post_sub').val(sub);
            // $('#content_edit_post').html('');
            // var btns = '<div class="upload-and-search-btn img_search mt-3" style="display: flex; gap: 15px;">' +
            //     '<button type="button" id="post_file2">  <i class="fas fa-upload"></i>Upload Image</button>' +
            //     '<button type="button"  class="search_img"><i class="fas fa-search"></i>Search Image</button>' +
            //     '</div>';
            // $('#content_edit_post').html(btns);
            // if (img) {
            //     var del_btn =
            //         '<a href="#!" onclick="attchDel3()" class="btn btn-danger mt-2"> Remove <i class="fa-solid fa-trash"></i>  &nbsp;</a>';

            //     var con = '<img src="' +
            //         img + '">' + del_btn + btns;
            //     $('#content_edit_post').html(con);
            // }
            YourEditor.setData(desc);
            $('#post_edit_id').val(id);
            $('#post_subject').val(sub);
            $('#post_image').val(img);
            $('.upload_img').attr('src', img);
            // $('#cid').val(id);
            $('.rozna-space-post-writing-main-area2').css({
                "right": "-100%"
            }); // Reset to initial position
            $('.rozna-space-post-writing-area2').fadeIn();

            // Show .day-and-week-area as well
            $('.rozna-space-post-writing-main-area2').show().animate({
                "right": "0"
            }, 300);
        });

        $(document).on('click', '.no_image', function() {
            post_edit = true;
            cImg = false;
            var id = $(this).data('id');
            var sub = $(this).data('sub');
            var desc = $(this).data('desc');
            var img = $(this).data('img');
            YourEditor.setData(desc);
            $('#post_edit_id').val(id);
            $('#post_subject').val(sub);
            $('#post_image').val(img);
            $('.upload_img').attr('src', img);
            // $('#cid').val(id);
            $('.rozna-space-post-writing-main-area2').css({
                "right": "-100%"
            }); // Reset to initial position
            $('.rozna-space-post-writing-area2').fadeIn();

            // Show .day-and-week-area as well
            $('.rozna-space-post-writing-main-area2').show().animate({
                "right": "0"
            }, 300);
            $('#image_search').modal('toggle');
            imgSearch(1);
        });

        $(document).on('click', '.no_image2', function() {
            var id = $(this).data('id');
            $('.select-content-type-head').css('display', 'none');
            $('.add-content-select-area').css('display', 'none');
            $('#quiz_sec').css('display', 'none');
            $('#poll_sec').css('display', 'none');
            $('#post_writing').css('display', 'none');
            $('.post-add-header').text('Update Content');
            //showCon();
            $('.add-content-main-area').css({
                "right": "-100%"
            }); // Reset to initial position
            $('.add-content-area').fadeIn();

            // Show .day-and-week-area as well
            $('.add-content-main-area').show().animate({
                "right": "0"
            }, 300);
            $.ajax({
                url: '/teacher/load_post_details',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    type: 2
                },
                success: function(d) {
                    console.log(d);
                    allFalse();
                    //con = d.con;
                    $('#content_edit_id').val(id);
                    $('#content_type').val(d.type);
                    $('#content_image').val(d.content);
                    $('#image_search').modal('toggle');
                    imgSearch(1);
                    const quiz = JSON.parse(d.quiz);
                    if (d.type == 4) {
                        $('#poll_sec').css('display', 'block');
                        $('#poll_question').val(quiz.question);
                        $('#poll_option_a').val(quiz.option_a);
                        $('#poll_option_b').val(quiz.option_b);
                        $('#poll_option_c').val(quiz.option_c);
                        $('#poll_option_d').val(quiz.option_d);
                        $('.option_img1').attr('src', quiz.op_img1);
                        $('.option_img2').attr('src', quiz.op_img2);
                        $('.option_img3').attr('src', quiz.op_img3);
                        $('.option_img4').attr('src', quiz.op_img4);
                        $('#op_img1').val(quiz.op_img1);
                        $('#op_img2').val(quiz.op_img2);
                        $('#op_img3').val(quiz.op_img3);
                        $('#op_img4').val(quiz.op_img4);
                        $('#quiz_time').val(quiz.quiz_time);
                        $('#content_color').val(d.color);
                    } else if (d.type == 5) {
                        $('#quiz_sec').css('display', 'block');
                        $('#quiz_question').val(quiz.question);
                        $('#option_a').val(quiz.option_a);
                        $('#option_b').val(quiz.option_b);
                        $('#option_c').val(quiz.option_c);
                        $('#option_d').val(quiz.option_d);
                        $('.option_img1').attr('src', quiz.op_img1);
                        $('.option_img2').attr('src', quiz.op_img2);
                        $('.option_img3').attr('src', quiz.op_img3);
                        $('.option_img4').attr('src', quiz.op_img4);
                        $('#op_img1').val(quiz.op_img1);
                        $('#op_img2').val(quiz.op_img2);
                        $('#op_img3').val(quiz.op_img3);
                        $('#op_img4').val(quiz.op_img4);
                        $('#quiz_type').val(quiz.quiz_type);
                        $('#quiz_time').val(quiz.quiz_time);
                        $('#content_color').val(d.color);
                        $('#fill_ans').val(quiz.anwser_text);
                        if (quiz.quiz_type == 2) {
                            $('.quiz_type2').click();
                        } else {
                            $('.quiz_type1').click();
                        }
                        if (quiz.anwser == 1) {
                            $('#checkBox1').attr('checked', true);
                        } else if (quiz.anwser == 2) {
                            $('#checkBox2').attr('checked', true);
                        } else if (quiz.anwser == 3) {
                            $('#checkBox3').attr('checked', true);
                        } else if (quiz.anwser == 4) {
                            $('#checkBox4').attr('checked', true);
                        }
                    } else if (d.type == 1) {
                        //$('.upload-video-section').css('display', 'block');
                        $('.upload-images-section').css('display', 'block');
                        $('#post_writing').css('display', 'block');
                        $('.video_thum').attr('src', d.content);
                        $('.upload_img').attr('src', d.content);
                        $('.file_upload2').css('display', 'flex');
                        ConEditor.setData(d.description);
                    } else if (d.type == 2) {
                        $('.upload-video-section').css('display', 'block');
                        //$('.upload-images-section').css('display', 'block');
                        $('#post_writing').css('display', 'block');
                        //$('.video_thum').attr('src', d.content);
                        //$('.upload_img').attr('src', d.content);
                        ConEditor.setData(d.description);
                    } else if (d.type == 3) {
                        $('#ppt_singel_file').attr("accept", ".pptx");
                        $('#post_writing').css('display', 'block');
                        $('.file_upload').css('display', 'flex');
                        ConEditor.setData(d.description);
                    } else if (d.type == 6) {
                        $('#ppt_singel_file').attr("accept", ".pdf, .docx");
                        $('#post_writing').css('display', 'block');
                        $('.file_upload').css('display', 'flex');
                        ConEditor.setData(d.description);
                    } else if (d.type == 7) {
                        $('#post_writing').css('display', 'block');
                        ConEditor.setData(d.description);
                    } else if (d.type == 8) {
                        $('#post_writing').css('display', 'block');
                        ConEditor.setData(d.description);
                    }
                }
            });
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
                            id,
                            type: 1
                        },
                        success: function(d) {
                            loadPost();
                        }
                    });
                }
            });
        }

        function contentDel2(id) {
            Swal.fire({
                title: 'Are you sure you want to delete all contribute?',
                text: "",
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
                            id,
                            type: 2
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
                html += '<div class="video-list" data-toggle="tooltip" data-placement="bottom" data-thum="' + item
                    .snippet.thumbnails.high.url + '" data-title="' + item
                    .snippet.title + '" data-vid="' + item.id
                    .videoId + '">' +
                    '<span><img src="' + item.snippet.thumbnails.high.url + '" alt="video"></span>' +
                    '<span>' + limitString(item.snippet.title, 20) + '</span>' +
                    '</div>';
            });
            $('#yt_result').html(html);
        }

        function contentSearch(data) {
            var type = $('#content_type').val();
            if (type == 2) {
                $('#yt_serach').val(data);
                youtubeS(data);
                $('#youtubeModal').modal('toggle');
            } else {
                $('#search_img').val(data);
                imgSearch(1);
                $('#image_search').modal('toggle');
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
            var thum = $(this).data('thum');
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
                // var html =
                //     '<a href="#!" onclick="attchDel()" style="color: red;"><i class="fa-solid fa-trash"></i>  &nbsp;</a>  </br><iframe width="100%" height="250" src="https://www.youtube.com/embed/' +
                //     id +
                //     '" title="Kitaben Bahut Si HD Video Song | Baazigar | Shahrukh Khan, Shilpa Shetty | 90s Hit Song |Old is Gold" frameborder="0" allowfullscreen></iframe>';
                // $('#content_data').html(html);
                $('.video_thum').attr('src', thum);
                $('#content_image').val(id);
            }
        });


        $(document).on('click', '.media-item', function() {
            $('#image_search_close').click();
            var res = $(this).data('src');
            if (quizImg) {
                $('.option_img' + quizImg).attr('src', res);
                $('#op_img' + quizImg).val(res);
            } else {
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
                        //$('#content_data').html(img);
                        $('.upload_img').attr('src', res);
                        $('#content_image').val(res);
                    }
                } else {
                    // if (post_edit) {
                    //     $('#content_edit_post').html('<img src="' + res + '">');
                    //     $('#post_content').val(res);
                    // } else {
                    var img = '<img src="' + res + '">';
                    $('#post_image').val(res);
                    //$('#attach_file').html(img);
                    $('.upload_img').attr('src', res);
                    $('#create_modal').css('display', 'block');
                    // }
                }
            }
            cImg = true;
            quizImg = null;
            //content_edit = false;
        });
        var commentImg = false;
        var commentImgData = '';
        var commentImgId = '';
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
                        // if(commentImg){
                        //     commentImgData = '{{ env('APP_URL') }}' + res;
                        //     commentSend(commentImgId,2);
                        // }else{
                        $('#content_image').val('{{ env('APP_URL') }}' + res);
                        var img = '<a href="{{ env('APP_URL') }}' + res + '" >Upload Complete</a> &nbsp; <a href="#!" onclick="attchDel()" style="color: red;"><i class="fa-solid fa-trash"></i></a>';
                        $('#content_data').html('Upload Complete<a href="#!" onclick="attchDel()" style="color: red;"><i class="fa-solid fa-trash"></i></a>');
                        // }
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
            $('.file_upload2').css('display', 'flex');
            $('.img_search').css('display', 'block');
            $('#post_writing').css('display', 'block');
        });

        $(document).on('click', '.video-content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(2);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            $('.upload-video-section').css('display', 'block');
            $('#post_writing').css('display', 'block');
        });

        $(document).on('click', '.ppt-content', function() {
            $('.select-content-item').removeClass('active');
            // $('#content_type').val(3);
            // $('#content_data').html('');
            // $('#content_image').val('');
            $('#ppt_singel_file').attr("accept", ".pptx");
            // $('#ppt_singel_file').click();
            $(this).addClass('active');
            // allFalse();
            // $('#post_writing').css('display', 'block');
            $('#content_files').css('display', 'flex');
            $('#content_files').data('type', 3);
        });

        $(document).on('click', '#content_files', function() {
            var type = $(this).data('type');
            //$('.select-content-item').removeClass('active');
            $('#content_type').val(type);
            $('#content_data').html('');
            $('#content_image').val('');
            $('#ppt_singel_file').click();
            //$(this).addClass('active');
            allFalse();
            $('#post_writing').css('display', 'block');
        });

        $(document).on('click', '.file_content', function() {
            $('.select-content-item').removeClass('active');
            // $('#content_type').val(6);
            // $('#content_data').html('');
            // $('#content_image').val('');
            $('#ppt_singel_file').attr("accept", ".pdf, .docx");
            // $('#ppt_singel_file').click();
            $(this).addClass('active');
            // allFalse();
            // $('#post_writing').css('display', 'block');
            $('#content_files').css('display', 'flex');
            $('#content_files').data('type', 6);
        });

        $(document).on('click', '.word_content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(7);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            $('#post_writing').css('display', 'block');
        });

        $(document).on('click', '.writing_content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(8);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            $('#post_writing').css('display', 'block');
        });

        $(document).on('click', '.scale_content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(9);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            loadStatement();
            $('#scale_sec').css('display', 'block');
            $('#post_writing').css('display', 'block');
        });

        $(document).on('click', '.pol-content', function() {
            $('.select-content-item').removeClass('active');
            $('#content_type').val(4);
            $('#content_data').html('');
            $('#content_image').val('');
            $(this).addClass('active');
            allFalse();
            $('.img_search').css('display', 'block');
            $('#timeSet2').css('display', 'none');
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
            $('.img_search').css('display', 'block');
            $('#quiz_sec').css('display', 'block');
            $('#quiz_question').attr('required', true);
            $('.ans-check').attr('required', true);
            $('#option_a').attr('required', true);
            $('#option_b').attr('required', true);
            $('#fill_ans').attr('required', false);
        });

        function allFalse() {
            //$('#content_type').val(1);
            $('#quiz_question').attr('required', false);
            $('.ans-check').attr('required', false);
            $('#option_a').attr('required', false);
            $('#option_b').attr('required', false);
            $('#fill_ans').attr('required', false);
            $('#quiz_sec').css('display', 'none');
            $('.file_upload').css('display', 'none');
            $('.file_upload2').css('display', 'none');

            $('#poll_question').attr('required', false);
            $('#poll_option_a').attr('required', false);
            $('#poll_option_b').attr('required', false);
            $('#poll_sec').css('display', 'none');
            $('#scale_sec').css('display', 'none');
            $('.upload-video-section').css('display', 'none');
            $('#content_files').css('display', 'none');
            $('.img_search').css('display', 'none');
            $('#post_writing').css('display', 'none');
            $('.video_thum').attr('src', '/assets/images/content-guest/upload-image.png');
            $('.upload_img').attr('src', '/assets/images/content-guest/upload-image.png');
            $('.option_img1').attr('src',
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s');
            $('.option_img2').attr('src',
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s');
            $('.option_img3').attr('src',
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s');
            $('.option_img4').attr('src',
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSUwCJYSnbBLMEGWKfSnWRGC_34iCCKkxePpg&s');
            $('.ans-check').attr('checked', false);
        }

        function newpost(id) {
            cImg = false;
            $('#post_image').val('');
            $('#post_subject').val('');
            $('#post_edit_id').val('');
            YourEditor.setData('');
            $('.upload_img').attr('src', '/assets/images/content-guest/upload-image.png');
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
                // $(this).hide();
            });
            $('.rozna-space-post-writing-area2').fadeOut();
        });

        $("#postClose").on('click', function() {
            randId = 'r' + Math.random();
            // Slide out .day-and-week-area to the right
            $('.add-content-main-area').animate({
                "right": "-100%"
            }, 300, function() {
                //$(this).hide();
            });
            $('.add-content-area').fadeOut();
        });

        $("#seconds").on('blur', function() {
            let sec = $('#seconds').text();
            let min = $('#minutes').text();
            if (sec == 0 && min == 0) {
                $('#timeSet').css('display', 'block');
                $('.timer1').css('display', 'none');
            }
            $('#quiz_time').val(sec);
        });

        $("#poll_seconds").on('blur', function() {
            let sec = $('#poll_seconds').text();
            let min = $('#poll_minutes').text();
            if (sec == 0 && min == 0) {
                $('#timeSet2').css('display', 'block');
                $('.timer2').css('display', 'none');
            }
            $('#quiz_time').val(sec);
        });

        $(".user_poll").on('click', function() {
            $('.user_poll').removeClass('user-respons-active');
            $(this).addClass('user-respons-active');
            //var id = $(this).data('id');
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


        const timer = null;

        function openQuiz(id, sec, has, lock) {
            if (lock == 0) {
                $('#startQuizzlist-' + id).slideToggle();
                var ms = sec * 1000;
                if (has == 0) {
                    if (timer != null) {
                        clearInterval(timer);
                    }
                    quizTimer(id, ms);
                }
            } else {
                toastr.error('This content is lock');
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
                $('.ans1' + id).css('visibility', 'visible');
                //quizAns(id, 1, 1);
            }
            if (option == 2) {
                $('.op2').addClass('sel_ans');
                $('.ans2' + id).css('visibility', 'visible');
                //quizAns(id, 2, 2);
            }
            if (option == 3) {
                $('.op3').addClass('sel_ans');
                $('.ans3' + id).css('visibility', 'visible');
                //quizAns(id, 3, 3);
            }
            if (option == 4) {
                $('.op4').addClass('sel_ans');
                $('.ans4' + id).css('visibility', 'visible');
                //quizAns(id, 4, 4);
            }
            $('#qs-' + id).data('op', option);
        }

        function pollOptionsel(id, option, has, lock) {
            //$('#startQuizzlist-'+id).slideToggle();
            if (lock == 1) {
                toastr.error('This content is lock');
                return null;
            }
            if (has == 1) {
                return null;
            }
            $('.answer-hover').removeClass('sel_ans');
            $('.answer-checkmark').css('visibility', 'hidden');
            if (option == 1) {
                $('.op1').addClass('sel_ans');
                $('.ans1' + id).css('visibility', 'visible');
                //quizAns(id, 1, 1, 2);
            }
            if (option == 2) {
                $('.op2').addClass('sel_ans');
                $('.ans2' + id).css('visibility', 'visible');
                //quizAns(id, 2, 2, 2);
            }
            if (option == 3) {
                $('.op3').addClass('sel_ans');
                $('.ans3' + id).css('visibility', 'visible');
                //quizAns(id, 3, 3, 2);
            }
            if (option == 4) {
                $('.op4').addClass('sel_ans');
                $('.ans4' + id).css('visibility', 'visible');
                //quizAns(id, 4, 4, 2);
            }
            $('#qs-' + id).data('op', option);
        }

        $(document).on('click', '.option_submit', function() {
            var id = $(this).data('id');
            var op = $(this).data('op');
            var type = $(this).data('type');
            if (op == 0) {
                alert('Select your option');
            } else {
                quizAns(id, op, op, type);
            }
        });

        function shortSub(id) {
            var ans = $('#quiz_short-' + id).val();
            quizAns(id, 1, ans);
        }

        function quizTimer(id, sec) {
            const currentTime = new Date().getTime();
            const countdownDate = currentTime + sec;
            var isOn = $('#timer' + id).data('has');
            if (isOn == 0) {
                $('#timer' + id).data('has', 1);
                timer = setInterval(function() {
                    const now = new Date().getTime();
                    const distance = countdownDate - now;

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById('timer' + id).innerHTML = hours + 'h ' + minutes + 'm ' + seconds +
                        's ';

                    // If the countdown is finished, clear the timer
                    if (distance < 0) {
                        clearInterval(timer);
                        document.getElementById('timer' + id).innerHTML = 'Time Up';
                    }
                }, 1000);
            }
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
                    //loadPost();
                    $('#qs-' + id).css('display', 'none');
                    toastr.success('Submitted');
                    if (timer != null) {
                        clearInterval(timer);
                        document.getElementById('timer').innerHTML = 'Submitted';
                    }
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
    <script>
        const scrollBtn = document.getElementById("scrollBtn");
        const icon = scrollBtn.querySelector("i");
        const scrollableDiv = document.getElementById("space_body");

        function isDivNearBottom() {
            return scrollableDiv.scrollTop + scrollableDiv.clientHeight >= scrollableDiv.scrollHeight - 10;
        }

        function updateButton() {
            if (isDivNearBottom()) {
                icon.classList.remove("fa-arrow-down");
                icon.classList.add("fa-arrow-up");
                scrollBtn.setAttribute("title", "Scroll to top");
            } else {
                icon.classList.remove("fa-arrow-up");
                icon.classList.add("fa-arrow-down");
                scrollBtn.setAttribute("title", "Scroll to bottom");
            }
        }

        // Listen to scroll events on the div
        scrollableDiv.addEventListener("scroll", updateButton);
        // window.addEventListener("load", updateButton);

        scrollBtn.addEventListener("click", () => {
            if (isDivNearBottom()) {
                scrollableDiv.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            } else {
                scrollableDiv.scrollTo({
                    top: scrollableDiv.scrollHeight,
                    behavior: "smooth"
                });
            }
        });
    </script>
</body>

</html>
