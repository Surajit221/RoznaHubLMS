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
    <!-- custom css -->

    {{-- <link rel="stylesheet" href="/assets/css/styles.css"> --}}
    <link rel="stylesheet" href="http://192.168.29.191/assets/css/custom.css">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/attendance.css') }}">
    <link rel="stylesheet" href="/assets/space/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.css"rel="stylesheet">
    <style>
        .modal-body {
            position: relative;
            flex: 1 1 auto;
            margin: 10px;
        }
        .wall-space-hero-area {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            height: 100%;
        }

        .wall-space-hero-left {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            align-items: flex-start;
            /* height: 100%; */
        }

        .wall-space-hero-right {
            display: flex;
            justify-content: flex-end;
            align-items: flex-end;
            height: 100%;
        }

        /* listen song area start*/
        .listen-song-area {
            border-radius: 20px;
            background: #FFF;
            max-width: 363px;
            width: 100%;
            margin-top: 30px;
            box-sizing: border-box;
        }

        .listen-song-content {
            padding: 17px;
        }

        .lishen-song-header {
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }

        .lishen-song-header>span:nth-child(1) {
            color: #000;
            font-family: Lato;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            background: #FFC300;
            height: 40px;
            width: 40px;
            border-radius: 50%;
            margin-right: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .lishen-song-header>span:nth-child(2) {
            color: #364E79;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            margin-right: 15px;
        }

        .lishen-song-header>span:nth-child(3) {
            color: #A0A3BD;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }

        .listen-title {
            color: #F5772D;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            margin-top: 22px;
            margin-bottom: 8px;
        }

        .song-description-title {
            color: #8C90B6;
            font-family: Gilroy;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            margin-top: 12px;
        }

        .song-description {
            color: #364E79;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }

        .song-images{
            margin-top: 20px;
        }

        .like-and-review {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            margin-bottom: 15px;
        }

        .like {
            color: #FF5443;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }

        .like-icon {
            color: #292D32;
            font-size: 24px;
        }

        .review {
            color: #292D32;
            font-size: 24px;
        }

        .review-title {
            color: #8C90B6;
            font-family: Gilroy;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }

        .review-status {
            color: #203864;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            column-gap: 7px;
            margin-top: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #E1E6EC;
            margin-bottom: 20px;
        }

        .squer-shap {
            background: #b6b8ca;
            border-radius: 2px;
            height: 24px;
            width: 24px;
            padding: 2px;
        }

        .chatting-header {
            color: #364E79;
            font-family: Gilroy;
            font-size: 10px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }

        .user-last-online {
            color: #A0A3BD;
            font-family: Gilroy;
            font-size: 10px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }

        .user-chatting-person-one {
            display: flex;
            justify-content: flex-start;
            align-items: flex-start;
            margin-top: 10px;
        }

        .user-images {
            color: #fff;
            font-family: Lato;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            background: #F5772D;
            height: 24px;
            width: 24px;
            border-radius: 50%;
            margin-right: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .user-chat-content {
            color: #203864;
            font-family: Gilroy;
            font-size: 12px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            border-radius: 0px 10px 10px 10px;
            background: #E1E9F6;
            padding: 9px;
        }

        .user-person-two {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .usertwo-chat-content {
            color: #203864;
            font-family: Gilroy;
            font-size: 12px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            border-radius: 10px 0px 10px 10px;
            background: #E1E9F6;
            padding: 9px;
            margin-top: 5px;
        }

        .usertwo-images {}

        .usertwo-images {
            width: 18px;
            height: 18px;
        }

        .write-msg-area {
            margin-top: 20px;
            position: relative;
        }

        .write-msg {
            color: #8C90B6;
            font-family: Gilroy;
            font-size: 12px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            border-radius: 50px;
            background: #F1EFEF;
            padding: 21px 50px;
            width: 100%;
        }

        .attachment {
            color: #8C90B6;
            font-size: 24px;
            position: absolute;
            left: 20px;
            top: 15px;
        }

        .msg-send {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #203864;
            padding: 4px;
            position: absolute;
            right: 15px;
            top: 8px;
        }

        /* listen song area end */


        /* write post area start */
        .write-post-area {
            display: flex;
            justify-content: flex-end;
            align-items: flex-end;
            margin-right: 20px;
            margin-bottom: 20px;

        }

        .write-post-main-area {
            border-radius: 20px;
            background: #FFF;
            max-width: 444px;
            width: 100%;

        }

        .write-post-head {
            border-radius: 20px 20px 0px 0px;
            background: #203864;
            padding: 15px 10px;
        }

        .post-plus,
        .post-minus {
            border-radius: 5px;
            background: #2E497B;
            color: #fff;
            height: 26px;
            width: 26px;
            padding: 5px;
        }

        .write-post-content-area,
        .write-post-space-content-area {
            padding: 30px 21px 13px 21px;

        }

        .write-post-content-area>span,
        .write-post-space-content-area>span {
            color: #364E79;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 150%;
            /* 27px */
            margin-bottom: 7px;
        }

        .write-post-content-area>span,
        .write-post-space-content-area>span {
            color: #364E79;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 150%;
            /* 27px */
            margin-top: 25px;
            margin-bottom: 7px;
        }

        .post-title-input {
            color: #A0A3BD;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            padding: 17px 30px;
            border-radius: 10px;
            background: #E1E9F6;
            width: 100%;
            margin-bottom: 25px;
        }

        /* .upload-and-search-btn {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .upload-and-search-btn>button {
            color: #A0A3BD;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 15px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            border-radius: 10px;
            background: #E1E9F6;
            width: 48%;
            padding: 15px 0;
            text-align: center;
        } */

        .icon-margin-right {
            margin-right: 10px;
        }

        .post-write-area {
            margin-top: 20px;
        }

        .write-post-btn-area {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .write-post-btn {
            color: #FFF;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            border-radius: 10px;
            border-bottom: 3px solid #203864;
            background: #FFC300;
            padding: 15px 44px;
            margin-top: 10px;
        }

        .write-post-btn:hover {
            background: #cd9f08;
        }

        /* write post area end */


        @media (max-width:1100px) {
            .lishen-song-header>span:nth-child(2) {
                font-size: 13px;
            }

            .lishen-song-header>span:nth-child(3) {
                font-size: 10px;
            }

            .song-description {
                font-size: 14px;
            }

            .review {
                font-size: 14px;
            }

            .upload-and-search-btn>button {
                font-size: 12px;
            }
        }

        @media (max-width:992px) {
            .listen-song-content {
                padding: 8px;
            }

            .icon-margin-right {
                margin-right: 3px;
            }

            .write-post-content-area,
            .write-post-space-content-area {
                padding: 30px 7px 13px 7px;
            }

            .student-invitation,
            .guest-invitation,
            .space-report,
            .space-delete {
                padding: 18px 12px 18px 7px;
            }

            .invitation-content,
            .g-invitation-content {
                font-size: 14px;
            }

            .user-description>p {
                font-size: 12px;
                line-height: 19px;
            }

            .member {
                width: 24px;
            }

            .extra {
                font-size: 14px;
            }
        }

        @media (max-width:768px) {
            .wall-space-hero-area {
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                row-gap: 20px;
                height: 100%;
            }

            .wall-space-hero-left {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 15px;
                height: auto;
                padding-bottom: 100px;
            }

            .wall-space-hero-right {
                display: flex;
                justify-content: center;
                align-items: center;
                height: auto;
            }

            .listen-song-area {
                margin-top: 4px;
            }

            .test-user-interface {
                height: 100%;
            }


        }

        @media (max-width:481px) {

            .wall-space-hero-left,
            .write-post-area {
                margin-right: 8px;
            }

            .msg-send {
                width: 30px;
                height: 30px;
                padding: 4px;
                top: 9px;
                right: 3px;
            }

            .attachment {
                font-size: 19px;
                top: 10px;
                left: 0;
            }

            .lishen-song-header>span:nth-child(1) {
                height: 28px;
                width: 28px;
                margin-right: 3px;
            }

            .lishen-song-header>span:nth-child(2) {
                font-size: 8px;
                margin-right: 4px;
            }

            .lishen-song-header>span:nth-child(3) {
                font-size: 6px;
            }

            .listen-title {
                font-size: 13px;
                margin-top: 10px;
            }

            .song-description {
                font-size: 9px;
            }

            .like-icon,
            .like {
                font-size: 15px;
            }

            .review {
                font-size: 11px;
            }

            .review-status {
                font-size: 15px;
                margin-bottom: 0;
            }

            .squer-shap {
                height: 13px;
                width: 13px;
                padding: 2px;
            }

            .like-and-review {
                margin-bottom: 0;
            }

            .user-chat-content,
            .usertwo-chat-content {
                font-size: 8px;
            }

            .write-msg {
                padding: 15px 50px;
            }

            .post-plus,
            .post-minus {
                width: 14px;
                height: 14px;
                padding: 4px;
            }

            .write-post-content-area {
                padding: 0px 7px 13px 7px;
            }

            .write-post-content-area>span,
            .write-post-space-content-area>span {
                font-size: 13px;
            }

            .post-title-input {
                padding: 11px 7px;
            }

            /* .upload-and-search-btn {
                flex-direction: column;
                row-gap: 15px;
            }

            .upload-and-search-btn>button {
                width: 100%;
            } */

            #textArea {
                padding: 10px;
                font-size: 12px;
            }

            .writh-post-btn {
                column-gap: 15px !important;
            }

            .writh-post-btn>button {
                width: 12px;
            }

            .write-post-paragaraph {
                font-size: 8px;
            }

            .write-post-btn {
                font-size: 14px;
                padding: 10px 22px;
            }

            .group-member>button {
                font-size: 11px;
            }

            .extra {
                font-size: 10px;
            }

            .user-description {
                border-radius: 12px;
                padding: 8px 8px;
            }

            .test-user-profile-photo {
                padding: 14px 26px;
            }

            .user-interface-home {
                padding: 5px;
            }

            .user-interface-setting {
                padding: 3px;
            }
        }

        .hero-listen-content-header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
    </style>
    <style>
        .timer-music-area2 {
            position: absolute;
            width: 500px;
            border-radius: 10px;
            background: url(../images/effect_left.png), url(../images/effect_right.png);
            background-position: left 0px top 0px, right 0px bottom 0px;
            background-repeat: no-repeat;
            background-size: auto, auto;
            background-color: #ffffff;
            display: none;
            -webkit-box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .timer-music-area2 .inner-area {
            padding: 22px 34px;
        }

        .image{
            padding-top: 10px;
            padding-bottom: 5px;
        }

        .write-post-btn {
            background: #FFC300;
            border-radius: 10px;
            padding: 18px 0;
            width: 138px;
            -ms-flex-negative: 0;
            flex-shrink: 0;
            color: #ffffff;
            font-family: "Gilroy";
            font-size: 18px;
            font-weight: 700;
            text-transform: capitalize;
            -webkit-transition: 0.3s ease;
            transition: 0.3s ease;
        }

        .upload-and-search-btn {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .upload-and-search-btn>button {
            color: #A0A3BD;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 15px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            border-radius: 10px;
            background: #E1E9F6;
            height: 58px;
            width: 200px;
            padding: 15px 0;
            text-align: center;
        }

        /* .color-chooser input[type="color"] {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
        } */

        /* .color-chooser img{
            display: none;
        } */

        @media (min-width: 992px) {
            .timer-music-area2 {
                top: 85px;
                right: 300px;
            }
        }

        @media (max-width: 992px) {
            .timer-music-area2 {
                bottom: 85px;
                width: 95%;
            }
        }
    </style>
    <style>
        .space {
            height: 100vh;
            /* padding: 10px; */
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

        /* .song-description-title {
            font-size: 1em;
        } */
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
            margin: 10px 150px;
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

        .rozna-space-post-writing-area {
        position: fixed;
        height: 100%;
        width: 100%;
        background: rgba(0, 0, 0, 0.60);
        top: 0;
        left: 0;
        display: none;
        }
            .rozna-space-post-writing-main-area {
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
        .post-add-header{
            color: #000 !important;
            font-family: Lato !important;
            font-size: 22px !important;
            font-style: normal !important;
            font-weight: 500 !important;
            line-height: normal !important;
            margin-left: 10px !important;
            }
        .post-paragaraph-area{
            border-radius: 10px;
            background: #F5F8FA;
            margin-top: 65px;
            overflow: hidden;
        }
        .paragaraph-btn-section{
            border-bottom: 0.782px solid  #A0A3BD;
            background: #F5F8FA;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-right: 40px;
        }
        .paragraph{
            color:  #212121;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            display: flex;
            justify-content: space-around;
            align-items: center;
        }
        .post-design-btn{
            border-right:  0.782px solid  #A0A3BD ;
            padding: 10px 10px 10px 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        width: 100%;
        }
        #textArea{
            color:  #A0A3BD;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            padding: 30px;
            width: 100%;
            resize: none;
        }
        .select-content-type-head{
            color:  #364E79;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 150%; /* 27px */
            margin-top: 33px;
            margin-bottom: 8px;
        }
        .select-content-area{
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .select-content-item{
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            column-gap: 10px;
            width: 28%;
            height: 96px;
            cursor: pointer;
        }
        .video-content{
            color: #FFF;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            /* background:  #203864; */

        }
        .ppt-content, .images-content{
            color:  #8C90B6;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            background: #E1E9F6;
        }
        @media (max-width: 481px) {
            .post-add-header{
                font-size: 15px !important;
            }
            .paragraph{
                font-size: 11px;
            }
            .select-content-type-head{
                font-size: 14px;
            }
            .video-content, .ppt-content, .images-content{
                font-size: 12px;
            }
        .select-content-item>button{
                width: 20px;
        }
        .select-content-item{
            height: 50px;
        }
        .rozna-space-post-writing-main-area{
            padding: 32px 26px;
        }
        }
        @media (max-width: 420px){
            .paragaraph-btn-section {
                padding-right: 10px;
            }
            .post-design-btn{
                padding: 10px 3px;
            }
            .select-content-item{
                column-gap: 2px;
            }
        }
            </style>


        <style>
            .add-content-area{
            display: block;
            position: fixed;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.60);
            top: 0;
            left: 0;
        }
        .add-content-main-area {
            position: absolute;
            height: 100%;
            max-width: 658px;
            width: 100%;
            background: #FFF;
            top: 0;
            right: 0;
            z-index: 999999999;
            padding: 100px 50px;
            overflow-y: scroll;
        }
        .select-content-type-head>span{
            color: var(--empty-iinput-field, #A0A3BD);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 500;
            line-height: 150%;
        }
        .add-content-select-area{
            display: flex;
            justify-content: flex-start;
            align-items: flex-start;
            flex-wrap: wrap;
            row-gap: 20px;
            column-gap: 20px;
            position: relative;
        }
        .selected{
            color: #FFF;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            background:  #203864;

        }
        .unselected{
            color:  #8C90B6;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            background: #E1E9F6;
        }
        .content-hide{
            display: none;
        }
        .content-show{
            display: block;
        }
        .selected-one{
            position: relative;
        }
        .selected-one::after{
            content: '1';
            height: 20px;
            width: 20px;
            color: #FFF;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            background: #FFD85B;
            border: 1px solid #FFC300;
            border-radius: 50%;
            top: 0;
            right: 0;
            position: absolute;
            text-align: center;
        }
        .selected-two{
            position: relative;
        }
        .selected-two::after{
            content: '2';
            height: 20px;
            width: 20px;
            color: #FFF;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            background: #FFD85B;
            border: 1px solid #FFC300;
            border-radius: 50%;
            top: 0;
            right: 0;
            position: absolute;
            text-align: center;
        }
        .selected-three{
            position: relative;
        }
        .selected-three::after{
            content: '3';
            height: 20px;
            width: 20px;
            color: #FFF;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            background: #FFD85B;
            border: 1px solid #FFC300;
            border-radius: 50%;
            top: 0;
            right: 0;
            position: absolute;
            text-align: center;
        }
        .notice{
            color: var(--Sec-Red, #FF5443);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 500;
            line-height: 150%; /* 21px */
            margin-top: 7px;
        }
        .content-type{
            display: none;
        }
        .upload-images-section{
            margin: 30px 0;
            padding: 36px 0;
            border-top: 1px solid #AFC5EF;
            border-bottom: 1px solid #AFC5EF;

        }
        .upload-image-area{
            position: relative;
        }
        #image_preview{
            width: 100%;
        }
        .choose-file {
            position: absolute;
            width: 50%;
            right: 11px;
            bottom: -23px;
            transform: translateY(-50%);
            border-radius: 10px;
            background: rgb(46, 46, 46);
            padding: 9px 19px;
            z-index: 999999;
            color: var(--Grey, #A0A3BD);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            column-gap: 10px;
            cursor: pointer;
        }
        .image-choose{
            display: none;
        }
        .ppt-choose{
            display: none;
        }
        .choose-file>span{
            border: 1px solid #A0A3BD;
            border-radius: 50%;
            height: 24px;
            width: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .upload-images-section h1{
            color: var(--FONT-COLOR, #364E79);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 150%; /* 27px */
        }
        #image_preview>img{
            width: 100%;
            height:100%;
            margin-bottom: -50px;
        }
        .image-search-area{
            color: var(--Primary, #203864);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            position: relative;
            max-width: 189px;
            width: 100%;
        }
        .image-search{
            border-radius: 10px;
            background: #FFF;
            padding: 7px 15px 7px 51px;
            margin-left: 20px;
            width: 100%;
        }
        .image-search-icon{
            position: absolute;
            top: 10px;
            left: 40px;
        }
        .write-about-post{
            color: var(--Grey, #A0A3BD);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 14.829px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            padding: 20px;
            width: 100%;
            border-radius: 8.238px;
            border: 1px solid #AFC5EF;
            background: #F5F8FA;
            resize: none;
            margin-top: 40px;
        }
        .upload-video-section h1{
            color: var(--FONT-COLOR, #364E79);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 150%; /* 27px */
        }
        .uploaded-video{
            border-radius: 10px;
            background: #E1E9F6;
            width: 100%;
            height: 150px;
            content: ' ';
            margin-bottom: -50px;
        }
        .add-content-quiz-header-left>span{
            color: var(--Primary-Y, #FFC300);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }
        .add-content-quiz-header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 45px;
            padding-bottom: 10px;
            border-bottom: 1px solid #FFC300;
            position: relative;
        }
        .add-content-quiz-header>button{
            color: var(--FONT-COLOR, #364E79);
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            border-radius: 8.238px;
            border: 1px solid #AFC5EF;
            background: #F5F8FA;
            padding: 15px 18px;
        }
        .clock-margin{
            margin-right: 7px;
        }
        .choose-quiz-catagory{
            margin-top: 16px;

        }
        .choose-quiz-catagory>button{
            border-radius: 10px;
            background: var(--Primary-Y, #FFC300);
            padding: 15px 30px;
            color: #FFF;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }
        .set-time-popup{
            background: #EFF3FC;
            backdrop-filter: blur(15px);
            padding: 21px;
            border-radius: 20px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: none;
            z-index: 999;



        }
        .set-time-main-area{

        }
        .set-time-main-area>span:nth-child(1){
            color: var(--FONT-COLOR, #364E79);
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
        }
        .time-select{
            text-align: center;
            font-family: Inter;
            font-size: 20px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 10px;
            border-bottom: 1px solid #90ABDE;
        }
        .time-select:nth-child(1){
            column-gap: 24px;
        }
        .time-select:nth-child(2){
            column-gap: 11px;
        }
        .time-select:nth-child(4){
            column-gap: 24px;
            border-bottom: none;
        }
        .time-save-or-cancel>button:nth-child(1){
            color: var(--empty-iinput-field, #A0A3BD);
            text-align: center;
            font-family: Inter;
            font-size: 10.359px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            border-radius: 7.769px;
            border: 0.647px solid #AFC5EF;
            box-shadow: 0px 1.29486px 1.29486px 0px rgba(0, 0, 0, 0.04);
            padding: 10px 20px;
        }
        .time-save-or-cancel>button:nth-child(2){
            color: #FFF;
            text-align: center;
            font-family: Inter;
            font-size: 10.359px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            border-radius: 7.769px;
            background: #203864;
            box-shadow: 0px 1.29486px 1.29486px 0px rgba(0, 0, 0, 0.04);
            backdrop-filter: blur(161.85760498046875px);
            padding: 10px 20px;
        }
        .time-save-or-cancel{
            display: flex;
            justify-content: space-between;
            align-items: center;

        }
        .time-selected{
            color: var(--FONT-COLOR, #364E79);
        }
        .time-deselected{
            color: var(--empty-iinput-field, #A0A3BD);
        }
        .active-catagory{
            border-bottom: 3px solid var(--Primary, #203864);
        }
        .deactive-catagory{
            border-bottom: 3px solid #90ABDE;
        }
        .ask-question{
            margin-top: 26px;
        }
        .poll{
            color: var(--FONT-COLOR, #364E79);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            border-radius: 10px;
            border: 1px solid #AFC5EF;
            background: #FFF;
            width: 100%;
            padding: 15px 20px;
            text-align: left;
            margin-bottom: 10px;
        }
        .ask-question>span{
            color: var(--FONT-COLOR, #364E79);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            margin-left: 10px;
        }
        .ans-to-the-question{
            color: var(--FONT-COLOR, #364E79);
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            text-transform: capitalize;
            border-radius: 10px;
            background: rgba(175, 197, 239, 0.2);
            width: 100%;
            padding: 14px 20px;
            margin-top: 16px;
            margin-bottom: 11px;
        }
        .add-content-add-more-btn{
            color: var(--empty-iinput-field, #A0A3BD);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            border-radius: 10px;
            background: #FAFAFA;
            padding: 18px 80px;
            margin-top: 10px;
        }

        @media (max-width:481px) {
            .add-content-main-area{
                padding: 30px 10px;
            }
            .selected, .unselected{
                font-size: 12px;
            }
        }

        .user-respons-and-question{}
        .user-respons-and-question>button:nth-child(1){
            color: #FFF;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            border-radius: 10px;
            background: #FFC300;
            padding: 15px 30px;
            margin-right: 15px;
        }
        .user-respons-and-question>button:nth-child(2){
            color: #FFF;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            border-radius: 10px;
            border-bottom: 3px solid #FFEBA9;
            background:  #FFC300;
            padding: 15px 60px;
            margin-right: 15px;

        }
        .user-respons-and-question>button:nth-child(3){
            color: #FFF;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            border-radius: 10px;
            border-bottom: 3px solid #FFEBA9;
            background:  #FFC300;
            padding: 15px 20px;

        }
        .user-respons-active{
            border-bottom: 3px solid  #203864 !important;
        }
        .people-participant{
            color: var(--for-tab-color, #8C90B6);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            margin-top: 32px;
            margin-bottom: 15px;
        }
        .people-participant>img{
            width: 24px;
        }
        .respons-table-head{
            border-radius: 20px 20px 0px 0px;
            background: var(--Sec-Purple, #66428A);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            margin-bottom: 7px;
        }
        .respons-table-columns{
            width: 33%;

        }
        .respons-table-columns:nth-child(1){
            text-align: left;

        }
        .respons-table-columns:nth-child(2){
            text-align: center;

        }
        .respons-table-columns:nth-child(3){
            text-align: right;

        }
        .respons-table-columns>span{
            color: #FFF;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
        }
        .respons-table-data{
            border-radius: 10px;
            background: #FAFAFA;
            height: 56px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            margin-bottom: 7px;

        }
        .respons-table-data-columns{
            width: 33%;

        }
        .respons-table-data-columns:nth-child(1){
            text-align: left;

        }
        .respons-table-data-columns:nth-child(2){
            text-align: center;

        }
        .respons-table-data-columns:nth-child(3){
            text-align: right;

        }
        .respons-table-data-columns>span{
            color: var(--FONT-COLOR, #364E79);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }
        .like-dislike-progress-section{
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .like-dislik-progress{
            border-radius: 30px;
            background: var(--Sec-Red, #FF5443);
            height: 7px;
            width: 98px;
            content: ' ';
        }
        .like-progress{
            border-radius: 30px;
            background: var(--Sec-Red, #008081);
            height: 7px;
            width: 98px;
            content: ' ';
        }
        .no-react-progress{
            border-radius: 30px;
            background: var(--Sec-Red, #A0A3BD);
            height: 7px;
            width: 98px;
            content: ' ';
        }
        .dislik-icon{
            background: #FF5443;
            transform: rotateY(180deg);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-left: -10px;

        }
        .white-color{
            color: #fff;
            font-size: 14px;
        }
        .like-icon{
            background: #008081;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-left: -10px;
        }
        .question-and-answer{
            width: 80%;
        }
        .question-and-answer>.question{
            color: var(--FONT-COLOR, #364E79);
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            text-transform: capitalize;
            border-radius: 10px;
            background: rgba(175, 197, 239, 0.2);
            padding-left: 20px;
            height: 71px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
        }
        .question-and-answer>label>.answer-a{
            border-radius: 10px;
            border: 1px solid #AFC5EF;
            background: #C0FFF4;
            height: 56px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 10px;
            margin-bottom: 10px;
            cursor: pointer;
        }
        .answer-b,
        .answer-c,
        .answer-d{
            border-radius: 10px;
            border: 1px solid #AFC5EF;
            background: #FFF;
            height: 56px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 10px;
            margin-bottom: 10px;
            cursor: pointer;
        }
        .ans-hover:hover{
            border: 1px solid #AFC5EF;
            background: #C0FFF4;
        }

        .serial-a{
            color: #008081;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            text-transform: uppercase;
            border-radius: 5px;
            background: #FFF;
            height: 44px;
            width: 44px;
            text-align: center;
            padding-top: 11px;

        }
        .ans-content-a{
            color: var(--FONT-COLOR, #364E79);
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }
        .ans-check{
            appearance: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid #8C90B6;
            cursor: pointer;
            position: relative;
            background: #AFC5EF;
        }
        .ans-check::after{
            content: "\f00c";
            font-family: "FontAwesome";
            position: absolute;
            top: 3px;
            left: 6px;
            display: none;
            color: white;
        }
        .ans-check:checked::after{
            display: block;

        }
        .ans-check:checked{
            background: #008081;

        }
        .poll-summery{
            margin-top: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            row-gap: 32px;
            position: relative;
        }
        .poll-summery>span{
            width: 100%;
            height: 1px;
            background: #EFF3FC;
            content: ' ';

        }
        .poll-for-like{
            position: absolute;
            bottom: 0;
            height: 100%;
            width: 99px;
            border-radius: 10px;
            background: #008081;
            left: 72px;

        }
        .poll-for-dislike{
            position: absolute;
            bottom: 0;
            height: 70%;
            width: 99px;
            border-radius: 10px;
            background: var(--Sec-Red, #FF5443);
            left: 201px;
        }
        .poll-like-icon{
            background: #008081;
            border: 1px solid #fff;
            border-radius: 50%;
            height: 30px;
            width: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-left: 50%;
            margin-right: 50%;
            transform: translate( -50%, -50%);
        }
        .poll-dislike-icon{
            background: #FF5443;
            border: 1px solid #fff;
            border-radius: 50%;
            height: 30px;
            width: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-left: 50%;
            margin-right: 50%;
            transform: translate( -50%, -50%);
        }
        .dislike-rotate{
            transform: rotateY(180deg);
        }
        .poll-content-area{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            row-gap: 7px;
            margin-right: 50%;
            margin-left: 50%;
            margin-top: 70%;
        }
        .poll-dislikecontent-area{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            row-gap: 7px;
            margin-right: 50%;
            margin-left: 50%;
            margin-top: 25%;
        }
        .poll-percentage{
            color: #000;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
        }
        .poll-content{
            color: #000;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            text-transform: capitalize;
        }
        .poll-dislikecontent{
            color: #FFCACA;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }
        @media (max-width:1100px) {
            .user-respons-and-question > button:nth-child(1){
                font-size: 15px;
            }
            .user-respons-and-question > button:nth-child(2){
                font-size: 15px;
            }
            .user-respons-and-question > button:nth-child(3){
                font-size: 15px;
            }
        }
        @media (max-width:992px) {

        }
        @media (max-width:768px) {
            .user-respons-and-question > button:nth-child(1){
                padding: 8px;
                font-size: 10px;
                border-radius: 5px;
            }
            .user-respons-and-question > button:nth-child(2){
                padding: 8px;
                font-size: 10px;
                border-radius: 5px;
            }
            .user-respons-and-question > button:nth-child(3){
                padding: 8px;
                font-size: 10px;
                border-radius: 5px;
            }

            .people-participant{
                font-size: 13px;
            }
            .respons-table-head{
                padding: 10px 7px;
                height: 40px;
            }
            .respons-table-columns > span{
                font-size: 12px;
            }
            .respons-table-data{
                padding: 10px 7px;
                height: 40px;
            }
            .respons-table-data-columns > span{
                font-size: 9px;
                margin-bottom: -7px;
            }
            .like-dislik-progress , .like-progress, .no-react-progress{
                width: 39px;
            }
            .user-respons-and-question-responsive{
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                row-gap: 10px;
            }
            .question-and-answer {
                width: 100%;
            }
            .question-and-answer > .question{
                font-size: 11px;
            }
            .ans-content-a,
            .ans-content-b,
            .ans-content-c,
            .ans-content-d{
                font-size: 12px;
            }
            .serial-a{
                font-size: 15px;
                height: 29px;
                width: 29px;
                padding-top: 5px;
            }
            .ans-check{
                height: 22px;
                width: 22px;
            }
            .ans-check::after {
                top: -2px;
                left: 3px;
            }
            .question-and-answer > label > .answer-a{
                padding: 0 3px;
            }
            .answer-b, .answer-c, .answer-d{
                padding: 0 3px;
            }
            .poll-for-like{
                width: 68px;
                left: 20px;
            }
            .poll-for-dislike{
                width: 68px;
                left: 110px;
            }
        }
        @media (max-width:481px) {
            .respons-table-columns > span {
                font-size: 9px;
            }
            .respons-table-data {
                padding: 10px 2px;
                height: 38px;
            }
            .like-dislik-progress, .like-progress, .no-react-progress {
                width: 22px;
            }
            .white-color{
                font-size: 11px;
            }
            .dislik-icon ,.like-icon{
                height: 20px;
                width: 20px;
            }
            .respons-table-data-columns > span {
                font-size: 6px;
            }
            .respons-table-head {
                border-radius: 12px 12px 0px 0px;
            }
            .user-respons-and-question {
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                row-gap: 10px;
            }
            .people-participant {
                font-size: 10px;
            }
            .serial-a {
                font-size: 12px;
                height: 20px;
                width: 20px;
                padding-top: 4px;
            }
            .ans-check{
                height: 16px;
                width: 16px;
            }
            .ans-check::after {
                top: 1px;
                left: 1px;
                font-size: 9px;
            }
            .ans-content-a, .ans-content-b, .ans-content-c, .ans-content-d {
                font-size: 7px;
            }
            .question-and-answer > label > .answer-a{
                padding: 0 3px;
                height: 38px;
            }
            .answer-b, .answer-c, .answer-d{
                padding: 0 3px;
                height: 38px;
            }
            .question-and-answer > .question{
                padding-left: 5px;
                font-size: 8px;
                height: 46px;
            }
            .poll-for-like {
                width: 49px;
                left: 7px;
                border-radius: 5px;
            }
            .poll-percentage{
                font-size: 12px;
            }
            .poll-content-area{
                margin-top: 154%;
            }
            .poll-for-dislike {
                width: 49px;
                left: 67px;
                border-radius: 5px;
            }
            .poll-dislikecontent-area{
                margin-top: 54%;
            }
        }

        .rozna-space-four-wrapper{
            background: url(../images/rozna-space-page-four/rozna-space-four-bg.png) no-repeat 0 0 /100% 100%;
        }
        .created-date{
            color:  #8C90B6;
            font-family: Gilroy;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }
        .popup-video-main-area {
            max-width: 1231px;
            width: 100%;
            border-radius: 20px;
            background: #FFF;
            padding: 35px;
        }
        .youtube-video-full-wrapper{
            display: none;
        }
        .popup-youtube-header{
            border-bottom: none;
        }
        .youtube-header-content{
            color: #000;
            font-family: Gilroy;
            font-size: 30px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }
        .youtube-video-search-area{
            width: 100%;
            max-width: 100% !important;
        }
        .youtube-video-search{
            width: 100%;
        }
        .youtube-video-catagory{
            margin-bottom: 50px;
        }
        .youtube-video-catagory>button{
            font-family: Gilroy;
            font-size: 20px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }
        .youtube-video-catagory>button:nth-child(1){
            color:  #FFC300;
            margin-right: 20px;
            border-bottom: 1px solid #FFC300;
            padding-bottom: 5px;
        }

        .youtube-video-catagory>button:nth-child(2){

            color: #000;
        }
        .youtube-video-head-title{
            color: #000;
            font-family: Gilroy;
            font-size: 30px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;

        }
        .video-list-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            padding-bottom: 150px;
        }
        .video-list{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color:  #364E79;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            height: 230px;
            width: 217px;
        }
        .youtube-popup-footer{
            justify-content: flex-end !important;
        }
        /* created post area start */
        .rozna-space-post-writing-area {
            position: fixed;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.60);
            top: 0;
            left: 0;
            display: none;
        }
        .rozna-space-post-writing-main-area {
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
        .post-add-header{
            color: #000 !important;
            font-family: Lato !important;
            font-size: 22px !important;
            font-style: normal !important;
            font-weight: 500 !important;
            line-height: normal !important;
            margin-left: 10px !important;
        }
        .post-paragaraph-area{
            border-radius: 10px;
            background: #F5F8FA;
            margin-top: 65px;
            overflow: hidden;
        }
        .paragaraph-btn-section{
            border-bottom: 0.782px solid  #A0A3BD;
            background: #F5F8FA;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-right: 40px;
        }
        .paragraph{
            color:  #212121;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            display: flex;
            justify-content: space-around;
            align-items: center;
        }
        .post-design-btn{
            border-right:  0.782px solid  #A0A3BD ;
            padding: 10px 10px 10px 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
        #textArea{
            color:  #A0A3BD;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            padding: 30px;
            width: 100%;
            resize: none;
        }
        .select-content-type-head{
            color:  #364E79;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 150%; /* 27px */
            margin-top: 33px;
            margin-bottom: 8px;
        }
        .select-content-area{
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .select-content-item{
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            column-gap: 10px;
            width: 28%;
            height: 96px;
            cursor: pointer;
        }
        .video-content{
            color: #FFF;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            /* background:  #203864; */

        }
        .ppt-content, .images-content{
            color:  #8C90B6;
            font-variant-numeric: lining-nums tabular-nums;
            font-family: Urbanist;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            background: #E1E9F6;
        }
        @media (max-width: 481px) {
            .post-add-header{
                font-size: 15px !important;
            }
            .paragraph{
                font-size: 11px;
            }
            .select-content-type-head{
                font-size: 14px;
            }
            .video-content, .ppt-content, .images-content{
                font-size: 12px;
            }
        .select-content-item>button{
                width: 20px;
        }
        .select-content-item{
            height: 50px;
        }
        .rozna-space-post-writing-main-area{
            padding: 32px 26px;
        }
        }
        @media (max-width: 420px){
            .paragaraph-btn-section {
                padding-right: 10px;
            }
            .post-design-btn{
                padding: 10px 3px;
            }
            .select-content-item{
                column-gap: 2px;
            }
        }
        /* created post area end */

        /* invitation area start */
        .rozna-space-invitation-area {
            position: fixed;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.60);
            top: 0;
            left: 0;
            display: none;
        }
        .rozna-space-invitation-main-area {
            position: absolute;
            height: 100%;
            max-width: 522px;
            width: 100%;
            background: url(../images/rozna-space-page-four/invatation-bg.png) no-repeat 0 0 / 100% 100%;
            top: 0;
            right: -100%;
            z-index: 999999999;
            padding: 33px 50px;
            overflow-y: scroll;
        }
        .qr-code{
            padding: 11px 75px;
        }
        .invitation-url{
            color:  #A0A3BD;
            font-family: Lato;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            border-radius: 15px;
            border: 1px solid #AFC5EF;
            background: #FFF;
            padding: 17px 20px;
            text-align: center;
            width: 100%;
            margin-top: 20px;
        }
        .invitation-button-area{
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            row-gap: 20px;
            margin-top: 30px;
        }
        .invitation-button-area>button{
            border-radius: 15px;
            border: 1px solid #AFC5EF;
            background: #FFF;
            padding: 17px 5px;
            width: 48%;
            display: flex;
            align-items: center;
            justify-content: center;
            column-gap: 10px;
        }
        .invitation-button-area>button>img{
            width: 28px;
        }
        .invitation-button-area>button:nth-child(1){
            color:  #203864;
            font-family: Lato;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }
        .invitation-button-area>button:nth-child(2){
            color:  #203864;
            font-family: Lato;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }
        .invitation-button-area>button:nth-child(3){
            color:  #8C90B6;
            text-align: center;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 24px; /* 133.333% */
            letter-spacing: -0.36px;
        }
        .invitation-button-area>button:nth-child(4){
            color:  #8C90B6;
            text-align: center;
            font-family: Gilroy;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 24px; /* 133.333% */
            letter-spacing: -0.36px;
        }
        .qr-code-download{
            color: #FFF;
            text-align: center;
            font-family: Gilroy;
            font-size: 20px;
            font-style: normal;
            font-weight: 500;
            line-height: 24px; /* 120% */
            letter-spacing: -0.4px;
            border-radius: 10px;
            border-bottom: 3px solid #FFE89F;
            background: #FFC300;
            margin-top: 40px;
            width: 100%;
            padding: 17px 20px;
        }
        .qr-code-download:hover{
            background: #c29501;
        }
        @media (max-width:481px) {
            .rozna-space-invitation-main-area{
                padding: 32px 9px;
            }
            .invitation-button-area > button > img {
                width: 21px;
            }
            .invitation-button-area > button:nth-child(1),
            .invitation-button-area > button:nth-child(2),
            .invitation-button-area > button:nth-child(3),
            .invitation-button-area > button:nth-child(4){
                font-size: 14px;
            }
        }
    </style>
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
                    <button class="backbutton" onclick="goBack()"
                        style="color: {{ $data->slidebar_font }}; border: 1px solid {{ $data->slidebar_font }};">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <!-- user information area -->
                    <div
                        class="user_information_area position-relative d-flex justify-content-between align-items-center">
                        <div class="information">
                            <div class="top">
                                <h1>{{ $data->name }}</h1>
                                <div class="separator"></div>
                                <div class="create_time_area d-flex justify-content-start align-items-center">
                                    <p><span>Created on </span>{{ date('d M, Y', strtotime($data->created_at)) }}</p>
                                    <div class="dot"></div>
                                    <p><i class="fa-regular fa-clock"></i>
                                        {{ date('h:i a', strtotime($data->created_at)) }}</p>
                                </div>
                            </div>
                            <div class="bottom">
                                <p>{{ $data->description }}</p>
                            </div>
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
                                    <li class=" settingsbtn">

                                        settings

                                    </li>
                                    <li class="classmatebtn">

                                        total classmate

                                    </li>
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
                                                    <span>{{mb_substr($data->name, 0, 1)}}</span>
                                                    <h1>{{ $data->name }}</h1>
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
                                        <div class="border"></div>
                                        <div class="right-side">
                                            <ul>
                                                <li onclick="copylink()">
                                                    <div class="content">
                                                        Student Invitation
                                                    </div>
                                                    <a href="#">
                                                        <img src="/assets/space/images/share.svg" alt="">
                                                    </a>
                                                </li>
                                                <li data-bs-toggle="modal" data-bs-target="#shareScreen">
                                                    <div class="content">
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
                                                    <a href="/teacher/space_report/{{ $data->id }}" target="_blank">
                                                        <img src="/assets/space/images/report.svg" alt="">
                                                    </a>
                                                </li>
                                                <li>
                                                    <div class="content">
                                                        <div class="user-image-area">
                                                            <a href="#">
                                                                <img src="/assets/space/images/user.png" alt="">
                                                            </a>
                                                            <a href="#">
                                                                <img src="/assets/space/images/user.png" alt="">
                                                            </a>
                                                            <a href="#">
                                                                <img src="/assets/space/images/user.png" alt="">
                                                            </a>
                                                            <a href="#">
                                                                <img src="/assets/space/images/user.png" alt="">
                                                            </a>

                                                        </div>
                                                    </div>
                                                    <a href="#">
                                                        35+
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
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
                                                            <img src="{{ $data->background }}" data-bs-toggle="modal" id="img_box" data-bs-target="#wall_modal">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>
                                                    </li>
                                                    <li>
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
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <!-- setting item area start -->
                                        <div class="right-side" style="padding-top: 30px;">
                                            <ul>

                                                <li class="setting-item">
                                                    <h1>Like</h1>
                                                    <button class="onOfbtn @if ($data->like_btn) on @endif>" data-id="like_btn">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>Rating</h1>
                                                    <button class="onOfbtn @if ($data->rating) on @endif" data-id="rating">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>Score</h1>
                                                    <button class="onOfbtn @if ($data->check_btn) on @endif" data-id="check_btn">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>comment</h1>
                                                    <button class="onOfbtn @if ($data->comment) on @endif" data-id="comment">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>post</h1>
                                                    <button class="onOfbtn @if ($data->post) on @endif" data-id="post">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>hide username</h1>
                                                    <button class="onOfbtn @if ($data->username) on @endif" data-id="username">
                                                        <span></span>
                                                        <p class="off_content">off</p>
                                                        <p class="on_content">on</p>

                                                    </button>
                                                </li>
                                                <li class="setting-item">
                                                    <h1>Lock Activity</h1>
                                                    <button class="onOfbtn @if ($data->activity) on @endif" data-id="activity">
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
                            </div>
                        </div>
                        <!-- ================================= -->
                        <!-- user details drop down area end -->
                        <!-- ================================= -->

                    </div>
                    <!-- post btn -->
                    @if ($data->thr_id == Auth::user()->uid)
                    <button class="post_btn">
                        Add Content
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
                        <!-- mobile view post btn -->
                        @if ($data->thr_id == Auth::user()->uid)
                        <button class="post_btn">
                            Add Content
                        </button>
                        @endif
                        <!-- audio player -->
                        <div class="d-flex justify-content-between align-items-center" style="column-gap: 8px;">
                            <!-- import user song button -->
                            <button class="btn_bg_grey" data-bs-toggle="modal" data-bs-target="#importUser">
                                <img src="/assets/space/images/playdisk.png" alt="disk">
                            </button>
                            <button
                                class="audio_timer top_play_area btn_bg_grey d-flex justify-content-center align-items-center">
                                <img src="/assets/space/images/audio_icon.svg">
                                <h1>00:00</h1>
                            </button>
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
                                            <option value="">Lofi Song</option>
                                            <option value="">Lofi Song 1</option>
                                            <option value="">Lofi Song 2</option>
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

    <div class="wall-space-hero-left" id="post_list" style="background-image: url('{{ $data->background }}');">

    </div>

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
                                    <button class="backbutton">
                                        <i class="fa-solid fa-arrow-left"></i>
                                    </button>
                                    <h1>Add title</h1>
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
                                    <button>Entries (9)</button>
                                    <!-- show results -->
                                    <span>Result (0)</span>
                                    <!-- import button -->
                                    <button>
                                        Import user
                                        <i class="fa-solid fa-download"></i>
                                    </button>
                                </div>
                                <div class="song-list-adjust">
                                    <!-- shuffle button -->
                                    <button>
                                        <i class="fa-solid fa-shuffle"></i>
                                        Shuffle
                                    </button>
                                    <!-- sort by button -->
                                    <button>
                                        <i class="fa-solid fa-arrow-up-a-z"></i>
                                        Sort
                                    </button>
                                </div>
                                <div class="song_list_box">
                                    <!-- song list -->
                                    <ul>
                                        <li>Jaylon Septimus</li>
                                        <li>Kaiya Baptista</li>
                                        <li>Craig Herwitz</li>
                                        <li>Lindsey Franci</li>
                                        <li>Justin Rhiel Madsen</li>
                                        <li>Mira Stanton</li>

                                    </ul>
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


    <!-- ============================= -->
    <!-- congratulations screens start -->
    <!-- ============================= -->

    <!-- flower rain area -->
    <div class="js-container rain-container" style="top:0px !important;"></div>


    <div class="full-congratulations_area">
        <div class="congratulations_model_content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">WE have a winner ...!!</h5>
            </div>
            <div class="modal-body">
                <h1>Kaiya baptista</h1>
            </div>
            <div class="modal-footer">
                <button type="button" class="congratulations_area_close">Close</button>
                <button type="button" class="">Remove</button>
            </div>
        </div>
    </div>

    <div class="modal fade" id="shareScreen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <div class="modal-body">
                    <div class="share_screen">
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="qr_code_area">
                                    <!-- qr code image -->
                                    <img src="/assets/space/images/qr_code_big.png" alt="">
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <!-- invite way area -->
                                <div class="invitation_by_link_area">
                                    <div class="invitation_item">
                                        <a href="#!">
                                            {{ env('APP_URL') }}space_view?id={{ $data->id }}
                                        </a>
                                        <button onclick="copylink()">
                                            <img src="/assets/space/images/copy_icon.svg" alt="">
                                        </button>
                                    </div>
                                    <div class="invitation_item">
                                        <a href="#!">
                                            {{ $data->id }}
                                        </a>
                                        <button>
                                            <img src="/assets/space/images/copy_icon.svg" alt="">
                                        </button>
                                    </div>
                                    <div class="invitation_item">
                                        <a href="#!">
                                            Email Invitation
                                        </a>
                                        <button>
                                            <img src="/assets/space/images/email.svg" alt="">
                                        </button>
                                    </div>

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

    <!-- =========================== -->
    <!-- congratulations screens end -->
    <!-- =========================== -->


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

                    <textarea name="description" id="editor2" cols="30" rows="2" placeholder="Write About Post..."></textarea>
                </div>
                <div class="write-post-btn-area">
                    <button class="write-post-btn" type="submit">Post</button>
                    <button class="write-post-btn" type="reset" id="post_form_reset"
                        style="display: none">reset</button>
                </div>
            </form>
        </div>
    </div>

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
                            <button type="button" id="post_file2"> <i class="fas fa-upload"></i><!-- <i class="fa-solid fa-arrow-up-from-bracket icon-margin-right"></i> Font Awesome fontawesome.com -->Upload
                                Image</button>
                            <button type="button" onclick="contentSearch()"><i class="fas fa-search"></i><!-- <i class="fa-solid fa-magnifying-glass icon-margin-right"></i> Font Awesome fontawesome.com -->Search
                                Image</button>
                        </div>

                        {{-- <img src="{{url('assets/images/content-guest/upload-image.png')}}" alt=""> --}}
                        <span class="image-search-area" style="display: none">
                            <input type="text" placeholder="Search..." onclick="contentSearch()"
                                class="image-search">
                             <i class="fa-solid fa-magnifying-glass image-search-icon"></i> <!--Font Awesome fontawesome.com -->
                        </span>
                        <textarea name="desc" id="post_desc" cols="30" rows="3" class="write-about-post"
                            placeholder="Write About Post..."></textarea>
                    </div>
                </div>


                <div id="quiz_sec" style="display: none">
                    <div class="add-content-quiz-area">
                        <div class="add-content-quiz-header">
                            <div class="add-content-quiz-header-left" style="align-items: center; display: flex;">
                                <span>
                                    <img src="{{ url('assets/images/content-guest/quiz-yellow.svg') }}"
                                        alt="" style="width: 40px">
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
                    <div class="ask-question" style="align-items: center; display: flex;">
                        <span><img src="{{ url('assets/images/content-guest/ask-question.svg') }}"
                                alt="ask question" style="width: 40px"></span>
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
                            <div class="add-content-quiz-header-left" style="align-items: center; display: flex;">
                                <span>
                                    <img src="{{ url('assets/images/content-guest/quiz-yellow.svg') }}"
                                        alt="" style="width: 40px">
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
                    <div class="ask-question" style="align-items: center; display: flex;">
                        <span><img src="{{ url('assets/images/content-guest/ask-question.svg') }}"
                                alt="ask question" style="width: 40px"></span>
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

    <div class="modal fade" id="ppt_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div id="ppt_view">

            </div>
        </div>
    </div>
</div>

    <!-- jquery link -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- bootstrap js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"
        integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- custom js -->
    <script src="/assets/space/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/32.0.0/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).on('click', '.post_btn', function(e) {
            // e.stopPropagation();
            // $(".timer-music-area2").toggle();
            $('.rozna-space-post-writing-main-area').css({
                "right": "-100%"
            }); // Reset to initial position
            $('.rozna-space-post-writing-area').fadeIn();

            // Show .day-and-week-area as well
            $('.rozna-space-post-writing-main-area').show().animate({
                "right": "0"
            }, 300);
        });

        function goBack(){
            window.location = '/teacher/rozna_space';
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
                    document.getElementById("startPauseButton").innerHTML = '<i class="fa-solid fa-play"></i>';
                    return;
                }

                totalTime--;
                const displayMinutes = Math.floor(totalTime / 60);
                const displaySeconds = totalTime % 60;
                document.getElementById('timerDisplay').textContent =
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
        }

        function resetTimer() {
            clearInterval(timerInterval);
            timerInterval = null;
            totalTime = 0;
            isPaused = true;
            document.getElementById('timerDisplay').textContent = "00:00";
            document.getElementById('minutes').value = "";
            document.getElementById('seconds').value = "";
            document.getElementById("startPauseButton").innerHTML = '<i class="fa-solid fa-play"></i>';
        }
    </script>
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

        $(".onOfbtn").click(function() {
            var type = $(this).data('id');
            if ($(this).hasClass('on')) {
                var data = 0;
            } else {
                var data = 1;
            }
            $(this).toggleClass("on");
            if(type == 'activity'){
                toggleOverlay(1);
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


        ClassicEditor
            .create(document.querySelector('#editor2'))
            .then(editor => {
                //editor.setData('<p>Modified from the console!</p>');
                console.log(editor);
                const setDataToEditor = () => {
                    const data = '';
                    editor.setData(data);
                };

                // Attach click event to the button
                const setDataButton = document.querySelector('#setDataButton2');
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
                            console.log(img);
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
                    '<div class="upload-and-search-btn img_search mt-3" style="display: flex;">' +
                    '<button type="button" id="post_file2">  <i class="fas fa-upload"></i>Upload Image</button>' +
                    '<button type="button"  class="search_img"> <i class="fas fa-search"></i> Search Image</button>' +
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
            var btns = '<div class="upload-and-search-btn img_search mt-3" style="display: flex;">' +
                '<button type="button" id="post_file2">  <i class="fas fa-upload"></i>Upload Image</button>' +
                '<button type="button"  class="search_img"><i class="fas fa-search"></i>Search Image</button>' +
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

        $("#postClose").on('click', function() {
            // Slide out .day-and-week-area to the right
            $('.rozna-space-post-writing-main-area').animate({
                "right": "-100%"
            }, 300, function() {
                $(this).hide();
            });
            $('.rozna-space-post-writing-area').fadeOut();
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
