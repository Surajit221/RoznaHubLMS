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
    <!-- Custom css -->

    <!--Select2 Menu CSS-->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/slider.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/common.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/home.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/rozna-l-r.css') }}">
    <style>
        .popupMenu {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 120px;
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
            z-index: 1;

            right: 0;
            /* Align with the right side of the parent */
        }

        .popupMenu ul {
            list-style-type: none;
            padding: 0;
        }

        .popupMenu ul li a {
            display: block;
            padding: 12px 16px;
            text-decoration: none;
            color: black;
        }

        .popupMenu ul li a:hover {
            background-color: #ddd;
        }
        .profile-cir-img {
            max-width: 34px;
            max-height: 34px;
            min-width: 34px;
            min-height: 34px;
            object-fit: cover;
            object-position: center center;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
        }

        .profile-big-cir-img {
            max-width: 94px;
            max-height: 94px;
            min-width: 94px;
            min-height: 94px;
            object-fit: cover;
            object-position: center center;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
        }
        .r_like{
            cursor: pointer;
        }
    </style>
    <title>Rozna Hub</title>

    <style>
        .sidebar-menu-list .list-item {
            margin-bottom: 12px;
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

        .r_cover,
        .r_fev {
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
                <div class="row">
                    <div class="col-lg-3 col-xxl-2 p-0">
                        <!-- Sidebar menu start -->
                        <div class="page-left custom-scroll">
                            <button class="btn close-btn">
                                <img src="{{ URL::asset('assets/l_r/images/close-circle-icon.svg') }}"
                                    alt="Close" />
                            </button>
                            <div>
                                <div class="logo-wrapper">
                                    <a href="{{ url('teacher/dashboard') }}">
                                        <img src="{{ URL::asset('assets/l_r/images/logo-dark.svg') }}"
                                            alt="logo" />
                                    </a>
                                </div>
                            </div>
                            <div class="sidebar-menu">
                                <ul class="sidebar-menu-list">
                                    <li class="list-item">
                                        <a href="{{ url('teacher/dashboard') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/home-icon-dark.svg') }}"
                                                    alt="Home" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/home-icon.svg') }}"
                                                    alt="Home" class="active">
                                            </span>
                                            Home
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/rozna_l_r') }}" class="list-link active">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/reader-dark.svg') }}"
                                                    alt="Rozna L & R" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/reader.svg') }}"
                                                    alt="Rozna L & R" class="active">
                                            </span>
                                            Rozna L & R Library
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/my_l_r') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/reader-dark.svg') }}"
                                                    alt="Rozna L & R" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/reader.svg') }}"
                                                    alt="Rozna L & R" class="active">
                                            </span>
                                            My L & R
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/my_fev_l_r') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/icon/heart.png') }}"
                                                    alt="Rozna L & R" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/icon/heart_fill.png') }}"
                                                    alt="Rozna L & R" class="active">
                                            </span>
                                            Favorite
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/rozna_l_r_assignment') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text-dark.svg') }}"
                                                    alt="Assignment" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text.svg') }}"
                                                    alt="Assignment" class="active">
                                            </span>
                                            Assignment
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/rozna_l_r_assignment_report') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text-dark.svg') }}"
                                                    alt="Report" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text.svg') }}"
                                                    alt="Report" class="active">
                                            </span>
                                            Report
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="{{ url('teacher/rozna_l_r_reader_report') }}" class="list-link">
                                            <span class="icon">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text-dark.svg') }}"
                                                    alt="Report" class="non-active">
                                                <img src="{{ URL::asset('assets/l_r/images/document-text.svg') }}"
                                                    alt="Report" class="active">
                                            </span>
                                            Reader Report
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- Sidebar menu end -->
                    </div>
                    <div class="col-lg-9 col-xxl-10 p-0">
                        <div class="page-right">
                            <div class="top-header">
                                <div class="header-left">
                                    <div class="logo-wrapper">
                                        <img src="{{ URL::asset('assets/l_r/images/symbols_verified.svg') }}"
                                            alt="EDUNITED">
                                        EDUNITED
                                    </div>
                                </div>
                                <div class="header-right">
                                    <button class="notifivation-btn btn menu-btn">
                                        <img src="{{ URL::asset('assets/l_r/images/menu.svg') }}"
                                            alt="notification" />
                                    </button>
                                    <button class="notifivation-btn btn">
                                        <img src="{{ URL::asset('assets/l_r/images/notification-icon.svg') }}"
                                            alt="notification" />
                                    </button>
                                    <div class="dropdown profile-dropdown">
                                        <button class="btn btn-profile dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="profile-img-wrapper">
                                                <img class="profile-cir-img" src="{{Auth::user()->profile}}" alt="{{Auth::user()->name}}">
                                            </div>
                                            <div class="profile-text">
                                                <span class="msg"> &nbsp; &nbsp; &nbsp; Welcome back,</span>
                                                <span class="name">  &nbsp; &nbsp; {{Auth::user()->name}}</span>
                                            </div>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li class="dropdown-item">
                                                <div class="dropdown-top">
                                                    <a href="{{ url('teacher/profile') }}">
                                                        <div class="profile-img">
                                                            <img src="{{Auth::user()->profile}}" class="profile-big-cir-img">
                                                        </div>
                                                        <h5 class="name">{{ Auth::user()->name }}
                                                        </h5>
                                                    </a>
                                                </div>
                                                <button class="btn btn-logout" onclick="signout()">
                                                    Logout
                                                    <img src="{{ URL::asset('assets/images/logout-icon.svg') }}"
                                                        alt="Logout" />
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="main-content">
                                <!-- Collection section start -->
                                <section class="collection-section">
                                    <div class="collection-inner">
                                        <div class="container-fluid p-0">
                                            <div class="row mb-4">
                                                <div class="col-12">
                                                    <div class="d-flex justify-content-end ">
                                                        <button class="navbar-toggler me-3" type="button"
                                                            data-bs-toggle="offcanvas"
                                                            data-bs-target="#offcanvasNavbar"
                                                            aria-controls="offcanvasNavbar">
                                                            <img src="{{ URL::asset('assets/l_r/images/icon/filter-icon.svg') }}"
                                                                alt="s">
                                                        </button>
                                                        <div class="offcanvas offcanvas-end lms_offcanvas p-3 p-md-5"
                                                            tabindex="-1" id="offcanvasNavbar"
                                                            aria-labelledby="offcanvasNavbarLabel">

                                                            <div class="offcanvas-header">
                                                                <div class="">
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="offcanvas" id="filter_close"
                                                                        aria-label="Close">
                                                                        <img src="{{ URL::asset('assets/l_r/images/icon/btn-close.svg') }}"
                                                                            alt="" srcset="">
                                                                    </button>
                                                                    <span class="filter-text">Filter</span>
                                                                </div>

                                                                <button class="save_btn"
                                                                    id="filter_btn">Filter</button>
                                                            </div>
                                                            <div class="offcanvas-body">
                                                                <div class="new-assignment mt-3">
                                                                    <div class="row ">
                                                                        <div class="col-12">
                                                                            <div class="form-item">
                                                                                <label for=""
                                                                                    class="form-label">Filter
                                                                                    By Title</label>
                                                                                <input type="text" name="title"
                                                                                    class="form-control"
                                                                                    id="f_title"
                                                                                    placeholder="Look For A Resource">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <div class="form-item">
                                                                                <label for="exampleFormControlInput1"
                                                                                    class="form-label"> Level</label>
                                                                                <select id="f_level"
                                                                                    class="form-select form-control custom-select"
                                                                                    aria-label="Default select example"
                                                                                    name="level">
                                                                                    <option value="">-</option>
                                                                                    <option value="Level 1">Level 1
                                                                                    </option>
                                                                                    <option value="Level 2">Level 2
                                                                                    </option>
                                                                                    <option value="Level 3">Level 3
                                                                                    </option>
                                                                                    <option value="Level 4">Level 4
                                                                                    </option>
                                                                                    <option value="Level 5">Level 5
                                                                                    </option>
                                                                                    <option value="Level 6">Level 6
                                                                                    </option>
                                                                                    <option value="university">University
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <div class="form-item">
                                                                                <label for="exampleFormControlInput1"
                                                                                    class="form-label"> Type</label>
                                                                                <select id="f_type"
                                                                                    class="form-select form-control custom-select"
                                                                                    aria-label="Default select example"
                                                                                    name="type">
                                                                                    <option value="">-</option>
                                                                                    <option value="1">Audio
                                                                                    </option>
                                                                                    <option value="2">Video
                                                                                    </option>
                                                                                    <option value="3">Text
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        {{-- <div class="col-12">
                                                                            <div class="form-item">
                                                                                <label for="exampleFormControlInput1"
                                                                                    class="form-label">
                                                                                    Category</label>
                                                                                <select id="f_cat"
                                                                                    class="form-select form-control custom-select"
                                                                                    aria-label="Default select example"
                                                                                    name="category">
                                                                                    <option value="">-</option>
                                                                                    @foreach ($category as $item)
                                                                                        <option
                                                                                            value="{{ $item->id }}}">
                                                                                            {{ $item->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div> --}}

                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>


                                                        <a href="{{ url('teacher/new_resources') }}"
                                                            class="btn btn-ternary">Create Resource</a>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <div class="row justify-content-between section-title-wrapper">
                                                <div class="col-6">
                                                    <h3 class="section-title">Popular Collections</h3>
                                                </div>
                                                <div class="col-6 d-flex justify-content-end">
                                                    <a href="#" class="section-header-link">See All</a>
                                                </div>
                                            </div>
                                            <div class="row mb-5">
                                                <div class="col-12 ">
                                                    <div
                                                        class="recomendation-slider-wrapper  overflow-hidden  recomendation-slider1">
                                                        <div class="recomendation-slider">
                                                            <div>
                                                                <div class="collection-box">
                                                                    <div class="box-icon">
                                                                        <img src="{{ URL::asset('assets/l_r/images/collection-img1.png') }}"
                                                                            alt="collection-img">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="collection-box">
                                                                    <div class="box-icon">
                                                                        <img src="{{ URL::asset('assets/l_r/images/collection-img2.png') }}"
                                                                            alt="collection-img">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="collection-box">
                                                                    <div class="box-icon">
                                                                        <img src="{{ URL::asset('assets/l_r/images/collection-img3.png') }}"
                                                                            alt="collection-img">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="collection-box">
                                                                    <div class="box-icon">
                                                                        <img src="{{ URL::asset('assets/l_r/images/collection-img4.png') }}"
                                                                            alt="collection-img">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}

                                            <div class="row px-4">
                                                <div class="col-12 px-5 overflow-hidden">
                                                    <ul class="nav nav-pills mb-3 d-block" id="pills-tab"
                                                        role="tablist">
                                                        <div class="recomendation-slider-wrapper">
                                                            <div class="recomendation-slider">
                                                                @foreach ($category as $value)
                                                                    <li class="nav-item" role="presentation">
                                                                        <button class="nav-link category_tab_btn"
                                                                            id="pills-{{ $value->name }}-tab"
                                                                            data-bs-toggle="pill"
                                                                            data-bs-target="#pills-{{ $value->name }}"
                                                                            type="button" role="tab"
                                                                            aria-controls="pills-{{ $value->name }}"
                                                                            aria-selected="true">
                                                                            <div class="box">
                                                                                <div class="box-icon">
                                                                                    {{-- @if($value->icon) --}}
                                                                                    <img src="{{ URL::asset('assets/l_r/images/agriculture-icon.svg') }}" alt="Agriculture">
                                                                                    {{-- @else
                                                                                    <img src="{{ URL::asset('assets/l_r/images/agriculture-icon.svg') }}" alt="Agriculture">
                                                                                    @endif --}}
                                                                                </div>
                                                                                {{ $value->name }}
                                                                            </div>
                                                                        </button>
                                                                    </li>
                                                                @endforeach
                                                                <!--<li class="nav-item" role="presentation">
                                                                    <button class="nav-link active" id="pills-agri-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-agri" type="button"
                                                                        role="tab" aria-controls="pills-agri"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/agriculture-icon.svg') }}"
                                                                                    alt="Agriculture">
                                                                            </div>
                                                                            Agriculture
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link " id="pills-law-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-law" type="button"
                                                                        role="tab" aria-controls="pills-law"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/law-icon.svg') }}"
                                                                                    alt="Law">
                                                                            </div>
                                                                            Law
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" id="pills-scie-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-scie" type="button"
                                                                        role="tab" aria-controls="pills-scie"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/science-icon.svg') }}"
                                                                                    alt="Sciences">
                                                                            </div>
                                                                            Sciences
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link " id="pills-eco-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-eco" type="button"
                                                                        role="tab" aria-controls="pills-eco"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/economy-icon.svg') }}"
                                                                                    alt="Economy">
                                                                            </div>
                                                                            Economy
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" id="pills-eng-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-eng" type="button"
                                                                        role="tab" aria-controls="pills-eng"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/english-icon.svg') }}"
                                                                                    alt="English Language">
                                                                            </div>
                                                                            English Language
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link " id="pills-art-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-art" type="button"
                                                                        role="tab" aria-controls="pills-art"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/arts-icon.svg') }}"
                                                                                    alt="Arts">
                                                                            </div>
                                                                            Arts
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" id="pills-mat-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-mat" type="button"
                                                                        role="tab" aria-controls="pills-mat"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/math-icon.svg') }}"
                                                                                    alt="Math">
                                                                            </div>
                                                                            Math
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link " id="pills-geo-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-geo" type="button"
                                                                        role="tab" aria-controls="pills-geo"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/geography-icon.svg') }}"
                                                                                    alt="Geography">
                                                                            </div>
                                                                            Geography
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" id="pills-hum-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-hum" type="button"
                                                                        role="tab" aria-controls="pills-hum"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/humanity-icon.svg') }}"
                                                                                    alt="Humanities">
                                                                            </div>
                                                                            Humanities
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link " id="pills-it-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-it" type="button"
                                                                        role="tab" aria-controls="pills-it"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/it-icon.svg') }}"
                                                                                    alt="IT">
                                                                            </div>
                                                                            IT
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" id="pills-gen-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-gen" type="button"
                                                                        role="tab" aria-controls="pills-gen"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/general-intrest-icon.svg') }}"
                                                                                    alt="General Interest">
                                                                            </div>
                                                                            General Interest
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link " id="pills-edu-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-edu" type="button"
                                                                        role="tab" aria-controls="pills-edu"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/education-icon.svg') }}"
                                                                                    alt="Education">
                                                                            </div>
                                                                            Education
                                                                        </div>
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link " id="pills-engi-tab"
                                                                        data-bs-toggle="pill"
                                                                        data-bs-target="#pills-engi" type="button"
                                                                        role="tab" aria-controls="pills-engi"
                                                                        aria-selected="true">
                                                                        <div class="box">
                                                                            <div class="box-icon">
                                                                                <img src="{{ URL::asset('assets/l_r/images/engineering-icon.svg') }}"
                                                                                    alt="Engineering">
                                                                            </div>
                                                                            Engineering
                                                                        </div>
                                                                    </button>
                                                                </li>-->

                                                            </div>
                                                        </div>
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="row" id="resourse_list">

                                            </div>
                                        </div>
                                    </div>
                                </section>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/l_r/js/jquery.js') }}"></script>
    <script src="{{ URL::asset('assets/l_r/js/select2.min.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/l_r/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/l_r/js/slick.min.js') }}"></script>
    <script src="{{ URL::asset('assets/l_r/js/main.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        var title = '';
        var level = '';
        var type = '';
        //var cat = '';
        function loadData(cat = '') {
            $('.full_page_overlay').css('display', 'block');
            title = $('#f_title').val();
            level = $('#f_level').val();
            type = $('#f_type').val();
            //cat = $('#f_cat').val();
            $.ajax({
                type: 'get',
                url: "{{ url('teacher/get_rozna_resourse') }}",
                data: {
                    title,
                    level,
                    type,
                    cat,
                    all: '1'
                },
                success: function(data) {
                    $('.full_page_overlay').css('display', 'none');
                    //console.log(data);
                    $('#resourse_list').html(data);
                }
            })

        }

        loadData();

        $(document).on('click', '#filter_btn', function() {
            $('#filter_close').click();
            loadData();
        })

        $(document).on('keypress', '#f_title', function(e) {
         //   console.log(e.keyCode);
            if(e.keyCode == 13){
                $('#filter_close').click();
                loadData();
            }
        })

        $(document).on('click', '.category_tab_btn', function() {
            let id = this.id;
            id = id.split('-')[1];
            //$('#f_cat').val(id).trigger('change');
            loadData(id);
        })

        $(document).on('click', '.r_cover', function() {
            var id = $(this).data('id');
            var uid = $(this).data('uid');
            var type = $(this).data('type');
            var path = $(this).data('path');
            if(uid == '{{Auth::user()->uid}}'){
                if (type == 3) {
                    window.location = "/teacher/create_resource/step1?id=" + id + "&rid=" + path;
                }else{
                    window.location = "/teacher/create_resource/step1?id=" + id;
                }
            }else{
                window.location = "/teacher/resource_view?id=" + id;
            }
        })

        $(document).on('click', '.r_like', function() {
            var id = $(this).data('id');
            var like = $(this).data('like');
            var action = $(this).data('action');
            if(action==1){
                $('#like_'+id).text(like+1);
                $(this).attr("src", "{{url('assets/l_r/images/icon/like.png')}}");
                $(this).data('action', '0');
                $(this).data('like', like+1);
            }else{
                $('#like_'+id).text(like-1);
                $(this).attr("src", "{{url('assets/l_r/images/icon/unlike.png')}}");
                $(this).data('action', '1');
                $(this).data('like', like-1);
            }
            $.ajax({
                url: '/resources_like',
                data: {
                    id,
                    type: '1',
                    action
                }
            });
        })

        $(document).on('click', '.r_fev', function() {
            var id = $(this).data('id');
            var action = $(this).data('action');
            if(action==1){
                $(this).attr("src", "{{url('assets/l_r/images/icon/heart_fill.png')}}");
                $(this).data('action', '0');
            }else{
                $(this).attr("src", "{{url('assets/l_r/images/icon/heart.png')}}");
                $(this).data('action', '1');
            }
            $.ajax({
                url: '/resources_like',
                data: {
                    id,
                    type: '2',
                    action
                }
            });
        })

        $(document).on('click', '.r_detete', function() {
            var id = $(this).data('id');
            swal({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        window.location = '/teacher/resource_delete?id='+id;
                    }
                });
        })

        var ppid = '';
        $(document).click(function(event) {
            $(".popupMenu").hide();
        })
        $(document).on('click', '.popupBtn', function(e) {
            e.stopPropagation();
            ppid = $(this).data('id');
            $(".popupMenu").hide();
            //$('#popupMenu'+id).css('display', 'block');
            $('#popupMenu' + ppid).toggle();
        })



        function signout() {
            window.location = "{{ url('/signout') }}";
        }
    </script>
</body>

</html>
