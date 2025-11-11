<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Slick css -->
    <link rel="stylesheet" href="assets/css/slick.min.css" />
    <!-- Custom css -->
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel="stylesheet" href="assets/css/fonts.css">
    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/index.css">
    <title>Rozna Hub</title>
</head>

<body>
    <!-- Header section start -->
    <header class="header">
        <div class="header-inner">
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container">
                    <a class="navbar-brand" href="/">
                        <img src="assets/images/logo.svg" alt="Logo">
                    </a>
                    <a class="btn navbar-toggler" data-bs-toggle="offcanvas" href="#headerOffcanvas" role="button"
                        aria-controls="headerOffcanvas">
                        <img src="assets/images/menu-icon.svg" alt="menu-icon" />
                    </a>
                    <div class="offcanvas offcanvas-end header-offcanvas" tabindex="-1" id="headerOffcanvas"
                        aria-labelledby="headerOffcanvasLabel">
                        <div class="offcanvas-header">
                            <h5 class="offcanvas-title" id="headerOffcanvasLabel"></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="/">HOME</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">FEATURES</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{url('/signout')}}">LOGIN</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{url('/signup')}}" class="btn btn-outline-primary">Sign up</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <!-- Header section end -->
    <main class="wrapper">
        <!-- Hero section start -->
        <section class="hero-section">
            <div class="bgshadow shadow1"></div>
            <div class="bgshadow shadow2"></div>
            <div class="bgshadow shadow3"></div>
            <div class="hero-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 col-md-11 col-sm-12 mx-auto">
                            <div class="hero-content">
                                <div class="hero-heading">
                                    <div class="plane-wrapper">
                                        <img src="assets/images/plane-icon.svg" alt="plane-icon" />
                                    </div>
                                    <h1 class="heading">Move your learning <span>forward</span></h1>
                                    <h5 class="sub-heading">Achieve Your Academic Goals with RoznaHub's Innovative
                                        Approach
                                        to Education</h5>
                                </div>
                                <div class="button-wrapper">
                                    <a href="{{url('/signout')}}" class="btn btn-primary">Login</a>
                                </div>
                                <div class="banner-img-wrapper">
                                    <img src="assets/images/banner-img.png" alt="banner-img" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Hero section end -->
        <!-- LMS section start -->
        <section class="lms-section">
            <div class="pattern-wrapper">
                <img src="assets/images/pattern-left.svg" alt="pattern-left" class="ribbon-left">
                <img src="assets/images/dot-pattern.svg" alt="dot-pattern" class="dot-pattern">
                <img src="" alt="">
            </div>
            <div class="pattern-wrapper pattern2">
                <img src="assets/images/pattern-right.svg" alt="pattern-left" class="ribbon-right">
                <img src="assets/images/dot-pattern.svg" alt="dot-pattern" class="dot-pattern">
                <img src="" alt="">
            </div>
            <div class="lms-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div>
                                <div class="section-heading">
                                    <h2 class="heading">The ultimate LMS for you</h2>
                                    <h6 class="subheading">Take Your Education to the Next Level with RoznaHub</h6>
                                </div>
                                <div class="lms-tab-wrapper">
                                    <ul class="nav nav-pills custom-scrollbar custom-tab-section" id="custom-tab"
                                        role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="rozna-shelf-tab" data-bs-toggle="pill"
                                                data-bs-target="#rozna-shelf" type="button" role="tab"
                                                aria-controls="rozna-shelf" aria-selected="true">
                                                <span class="tab-icon">
                                                    <img src="assets/images/rozna-self-icon.svg" alt="Rozna Shelf"
                                                        class="light">
                                                    <img src="assets/images/rozna-self-icon-dark.svg" alt="Rozna Shelf"
                                                        class="dark">
                                                </span>
                                                Rozna Shelf</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="rozna-quizzable-tab" data-bs-toggle="pill"
                                                data-bs-target="#rozna-quizzable" type="button" role="tab"
                                                aria-controls="rozna-quizzable" aria-selected="true">
                                                <span class="tab-icon">
                                                    <img src="assets/images/rozna-quizzable-icon.svg"
                                                        alt="Rozna Quizzable" class="light">
                                                    <img src="assets/images/rozna-quizzable-icon-dark.svg"
                                                        alt="Rozna Shelf" class="dark">
                                                </span>
                                                Rozna Quizzable</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="rozna-space-tab" data-bs-toggle="pill"
                                                data-bs-target="#rozna-space" type="button" role="tab"
                                                aria-controls="rozna-space" aria-selected="true">
                                                <span class="tab-icon">
                                                    <img src="assets/images/rozna-space-icon.svg" alt="Rozna Space"
                                                        class="light">
                                                    <img src="assets/images/rozna-space-icon-dark.svg" alt="Rozna Space"
                                                        class="dark">
                                                </span>
                                                Rozna Space</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="rozna-breeze-tab" data-bs-toggle="pill"
                                                data-bs-target="#rozna-breeze" type="button" role="tab"
                                                aria-controls="rozna-breeze" aria-selected="true">
                                                <span class="tab-icon">
                                                    <img src="assets/images/rozna-breeze-icon.svg" alt="Rozna Breeze"
                                                        class="light">
                                                    <img src="assets/images/rozna-breeze-icon-dark.svg"
                                                        alt="Rozna Breeze" class="dark">
                                                </span>
                                                Rozna Breeze</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="rozna-lr-tab" data-bs-toggle="pill"
                                                data-bs-target="#rozna-lr" type="button" role="tab"
                                                aria-controls="rozna-lr" aria-selected="true">
                                                <span class="tab-icon">
                                                    <img src="assets/images/rozna-lr-icon.svg" alt="Rozna L & R"
                                                        class="light">
                                                    <img src="assets/images/rozna-lr-icon-dark.svg" alt="Rozna L & R"
                                                        class="dark">
                                                </span>
                                                Rozna L & R</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="rozna-notes-tab" data-bs-toggle="pill"
                                                data-bs-target="#rozna-notes" type="button" role="tab"
                                                aria-controls="rozna-notes" aria-selected="true">
                                                <span class="tab-icon">
                                                    <img src="assets/images/rozna-notes-icon.svg" alt="Rozna Notes"
                                                        class="light">
                                                    <img src="assets/images/rozna-notes-icon-dark.svg" alt="Rozna Notes"
                                                        class="dark">
                                                </span>
                                                Rozna Notes</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="rozna-coursable-tab" data-bs-toggle="pill"
                                                data-bs-target="#rozna-coursable" type="button" role="tab"
                                                aria-controls="rozna-coursable" aria-selected="true">
                                                <span class="tab-icon">
                                                    <img src="assets/images/rozna-coursavle-icon.svg"
                                                        alt="Rozna Coursable" class="light">
                                                    <img src="assets/images/rozna-coursavle-icon-dark.svg"
                                                        alt="Rozna Coursable" class="dark">
                                                </span>
                                                Rozna Coursable</button>
                                        </li>
                                    </ul>
                                    <div class="tab-content custom-tab-section-content" id="custom-tabContent">
                                        <div class="tab-pane fade show active" id="rozna-shelf" role="tabpanel"
                                            aria-labelledby="rozna-shelf-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Space_Short.gif" alt="Rozna Shelf" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="rozna-quizzable" role="tabpanel"
                                            aria-labelledby="rozna-quizzable-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Space_Short.gif"
                                                        alt="Rozna Quizzable" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="rozna-space" role="tabpanel"
                                            aria-labelledby="rozna-space-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Space_Short.gif" alt="Rozna Space" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="rozna-breeze" role="tabpanel"
                                            aria-labelledby="rozna-breeze-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Breeze_Short.gif"
                                                        alt="Rozna Breeze" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="rozna-lr" role="tabpanel"
                                            aria-labelledby="rozna-lr-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_L___R_Short.gif" alt="Rozna L & R" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="rozna-notes" role="tabpanel"
                                            aria-labelledby="rozna-notes-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Notes_Short.gif" alt="Rozna Notes" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="rozna-coursable" role="tabpanel"
                                            aria-labelledby="rozna-coursable-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-img-wrapper">
                                                    <div class="tab-gif-wrapper">
                                                        <img src="assets/images/Rozna_Space_Short.gif"
                                                            alt="Rozna Coursable" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- LMS section end -->
        <!-- Learning Journey section start -->
        <section class="learning-journey-section">
            <div class="learning-journey-inner">
                <div class="container">
                    <div class="section-heading">
                        <h2 class="heading">Empower Your Learning Journey with <span>RoznaHub</span></h2>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="journey-card">
                                <div class="img-wrapper">
                                    <img src="assets/images/save-teachers-time.png" alt="Save Teacher’s Time">
                                </div>
                                <div class="card-content">
                                    <h6 class="card-title">Save Teacher’s Time</h6>
                                    <p class="card-text">Make us of the ready-made resources and automatically grading
                                        quizzes and assignments.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="journey-card">
                                <div class="img-wrapper">
                                    <img src="assets/images/improve-grades.png" alt="Improve Grades">
                                </div>
                                <div class="card-content">
                                    <h6 class="card-title">Improve Grades</h6>
                                    <p class="card-text">Personalized activities for your learners and utilize the
                                        detailed reports on their progress.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="journey-card">
                                <div class="img-wrapper">
                                    <img src="assets/images/online-presentation.png" alt="Online Presentation">
                                </div>
                                <div class="card-content">
                                    <h6 class="card-title">Online Presentation</h6>
                                    <p class="card-text">Enhance teaching - project, assign, collaborate, and streamline
                                        workloads for improved student learning.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Learning Journey section end -->
        <!-- Student section start -->
        <section class="student-section">
            <div class="student-inenr">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="section-content">
                                <div class="section-heading">
                                    <h2 class="heading">Create new assignment for student and assign them</h2>
                                    <h6 class="subheading">Get Ahead in Your Studies with RoznaHub's Comprehensive Suite
                                        of Web Apps</h6>
                                    <a href="#" class="btn-text-primary">Request for demo
                                        <span>
                                            <img src="assets/images/right-arrow.svg" alt="Request for demo" />
                                        </span>
                                    </a>
                                </div>
                                <div>
                                    <div class="accordion stu-assignment-accordion" id="student-accordion">
                                        <div class="accordion-item">
                                            <h2 class="accordion-header header-non-active"
                                                id="assignment-accordion-headingOne">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#assignment-accordion-item-one" aria-expanded="true"
                                                    aria-controls="assignment-accordion-item-one">
                                                    <span class="icon-wrapper">
                                                        <img src="assets/images/newspaper-icon.svg"
                                                            alt="Create Assignment" class="active">
                                                        <img src="assets/images/newspaper-icon-dark.svg"
                                                            alt="Create Assignment" class="non-active">
                                                    </span>
                                                    Create Assignment
                                                </button>
                                            </h2>
                                            <div id="assignment-accordion-item-one"
                                                class="accordion-collapse collapse show"
                                                aria-labelledby="assignment-accordion-headingOne"
                                                data-bs-parent="#student-accordion">
                                                <div class="accordion-body">
                                                    <p>Assign ready-made activities to your students and get them graded
                                                        automatically.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="assignment-accordion-headingTwo">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#assignment-accordion-item-two"
                                                    aria-expanded="false" aria-controls="assignment-accordion-item-two">
                                                    <span class="icon-wrapper">
                                                        <img src="assets/images/assign-to-student-icon.svg"
                                                            alt="Assign to student" class="active">
                                                        <img src="assets/images/assign-to-student-icon-dark.svg"
                                                            alt="Assign to student" class="non-active">
                                                    </span>
                                                    Assign to student
                                                </button>
                                            </h2>
                                            <div id="assignment-accordion-item-two" class="accordion-collapse collapse"
                                                aria-labelledby="assignment-accordion-headingTwo"
                                                data-bs-parent="#student-accordion">
                                                <div class="accordion-body">
                                                    <p>Assign ready-made activities to your students and get them graded
                                                        automatically.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="student-section-img-wrapper">
                                <div class="circle-bg"></div>
                                <img src="assets/images/Create_Assignment.gif"
                                    alt="Create new assignment for student and assign them">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="student-section">
            <div class="student-inenr">
                <div class="container">
                    <div class="row custom-row">
                        <div class="col-lg-5">
                            <div class="section-content">
                                <div class="section-heading">
                                    <h2 class="heading">Create courses for the student and assign them</h2>
                                    <h6 class="subheading">Join the RoznaHub Community and Enhance Your Learning
                                        Experience</h6>
                                    <a href="#" class="btn-text-primary">Request for demo
                                        <span>
                                            <img src="assets/images/right-arrow.svg" alt="Request for demo" />
                                        </span>
                                    </a>
                                </div>
                                <div>
                                    <div class="accordion stu-assignment-accordion" id="student-accordion-two">
                                        <div class="accordion-item">
                                            <h2 class="accordion-header header-non-active"
                                                id="assignment-accordion-headingOne1">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#assignment-accordion-item-one1"
                                                    aria-expanded="true" aria-controls="assignment-accordion-item-one1">
                                                    <span class="icon-wrapper">
                                                        <img src="assets/images/my-courses-icon.svg" alt="My Courses"
                                                            class="active">
                                                        <img src="assets/images/my-courses-icon-dark.svg"
                                                            alt="My Courses" class="non-active">
                                                    </span>
                                                    My Courses
                                                </button>
                                            </h2>
                                            <div id="assignment-accordion-item-one1"
                                                class="accordion-collapse collapse show"
                                                aria-labelledby="assignment-accordion-headingOne1"
                                                data-bs-parent="#student-accordion-two">
                                                <div class="accordion-body">
                                                    <p>Create interactive courses and add all the features on RoznaHub
                                                        to your course.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="assignment-accordion-headingTwo1">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#assignment-accordion-item-two1"
                                                    aria-expanded="false"
                                                    aria-controls="assignment-accordion-item-two1">
                                                    <span class="icon-wrapper">
                                                        <img src="assets/images/user-icon.svg"
                                                            alt="Create and assign to student" class="active">
                                                        <img src="assets/images/user-icon-dark.svg"
                                                            alt="Create and assign to student" class="non-active">
                                                    </span>
                                                    Create and assign to student
                                                </button>
                                            </h2>
                                            <div id="assignment-accordion-item-two1" class="accordion-collapse collapse"
                                                aria-labelledby="assignment-accordion-headingTwo1"
                                                data-bs-parent="#student-accordion-two">
                                                <div class="accordion-body">
                                                    <p>Assign ready-made activities to your students and get them graded
                                                        automatically.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="student-section-img-wrapper">
                                <div class="circle-bg"></div>
                                <img src="assets/images/My_Course.gif"
                                    alt="Create new assignment for student and assign them">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="student-section">
            <div class="student-inenr">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="section-content">
                                <div class="section-heading">
                                    <h2 class="heading">Rozna Space</h2>
                                    <h6 class="subheading third-section">Your space for ultimate
                                        <br /><span>teacher-to-student</span> and <span>student-to-student</span>
                                        collaboration
                                    </h6>
                                </div>
                                <div>
                                    <div class="accordion stu-assignment-accordion" id="student-accordion-three">
                                        <div class="accordion-item">
                                            <h2 class="accordion-header header-non-active"
                                                id="assignment-accordion-headingOne3">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#assignment-accordion-item-one3"
                                                    aria-expanded="true" aria-controls="assignment-accordion-item-one3">
                                                    <span class="icon-wrapper">
                                                        <img src="assets/images/messages.svg" alt="My Space"
                                                            class="active">
                                                        <img src="assets/images/messages-dark.svg" alt="My Space"
                                                            class="non-active">
                                                    </span>
                                                    My Space
                                                </button>
                                            </h2>
                                            <div id="assignment-accordion-item-one3"
                                                class="accordion-collapse collapse show"
                                                aria-labelledby="assignment-accordion-headingOne3"
                                                data-bs-parent="#student-accordion-three">
                                                <div class="accordion-body">
                                                    <p>Create collaborative spaces for your students to interact.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="student-section-img-wrapper">
                                <div class="circle-bg"></div>
                                <img src="assets/images/Rozna_Space_Short-student.gif"
                                    alt="Create new assignment for student and assign them">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Student section end -->
        <!-- Introduction section start -->
        <section class="introduction-section">
            <div class="introduction-inner">
                <div class="container">
                    <div class="section-heading">
                        <h2 class="heading">Introduce our elevate tool for you</h2>
                        <h6 class="subheading">Elevate is the ultimate language learning app that takes you to new
                            heights. With interactive textbooks, personalized courses, assignments, and a robust
                            gradebook, Elevate provides a comprehensive learning experience. Access resources,
                            collaborate, earn rewards, and receive AI-powered assistance. Start your language journey
                            with Elevate today.</h6>
                    </div>
                </div>
                <div class="intro-content-wrapper">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="img-wrapper">
                                    <video controls poster="assets/images/video-thumbnail.png">
                                        <source src="assets/images/intro-video.mp4" type="video/mp4">
                                        Your browser does not support HTML video.
                                    </video>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Introduction section end -->
        <!-- Count section start -->
        <section class="count-section">
            <div class="count-inner">
                <div class="container">
                    <div class="count-content">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-6">
                                <div class="count-card">
                                    <div class="card-icon">
                                        <img src="assets/images/student-icon.svg" alt="student-icon">
                                    </div>
                                    <div class="card-content">
                                        <h6 class="card-title">10500+</h6>
                                        <p class="card-text">Happy students use Roznahub</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6">
                                <div class="count-card">
                                    <div class="card-icon">
                                        <img src="assets/images/video-tick.svg" alt="video-tick">
                                    </div>
                                    <div class="card-content">
                                        <h6 class="card-title">100+</h6>
                                        <p class="card-text">Ready to use courses</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6">
                                <div class="count-card">
                                    <div class="card-icon">
                                        <img src="assets/images/success-check-icon.svg" alt="">
                                    </div>
                                    <div class="card-content">
                                        <h6 class="card-title">15.5+</h6>
                                        <p class="card-text">Completed Courses for a student per semester</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Count section end -->
        <!-- Empower section start -->
        <section class="lms-section empower-section">
            <div class="lms-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div>
                                <div class="section-heading">
                                    <h2 class="heading">Empower Your Language Learning Journey</h2>
                                </div>
                                <div class="lms-tab-wrapper">
                                    <ul class="nav nav-pills custom-scrollbar custom-tab-section" id="custom-tab"
                                        role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="chatbot-tab" data-bs-toggle="pill"
                                                data-bs-target="#chatbot" type="button" role="tab"
                                                aria-controls="chatbot" aria-selected="true">
                                                Chatbot</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="courses-tab" data-bs-toggle="pill"
                                                data-bs-target="#courses" type="button" role="tab"
                                                aria-controls="courses" aria-selected="true">
                                                Courses</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="resources-tab" data-bs-toggle="pill"
                                                data-bs-target="#resources" type="button" role="tab"
                                                aria-controls="resources" aria-selected="true">
                                                Resources</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="grade-book-tab" data-bs-toggle="pill"
                                                data-bs-target="#grade-book" type="button" role="tab"
                                                aria-controls="grade-book" aria-selected="true">
                                                Grade book</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="tutorials-tab" data-bs-toggle="pill"
                                                data-bs-target="#tutorials" type="button" role="tab"
                                                aria-controls="tutorials" aria-selected="true">
                                                Tutorials and help</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="rewards-tab" data-bs-toggle="pill"
                                                data-bs-target="#rewards" type="button" role="tab"
                                                aria-controls="rewards" aria-selected="true">
                                                Rewards</button>
                                        </li>
                                    </ul>
                                    <div class="tab-content custom-tab-section-content" id="custom-tabContent">
                                        <div class="tab-pane fade show active" id="chatbot" role="tabpanel"
                                            aria-labelledby="chatbot-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Chatbot_.gif" alt="Chatbot" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="courses" role="tabpanel"
                                            aria-labelledby="courses-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Courses.gif" alt="Courses" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="resources" role="tabpanel"
                                            aria-labelledby="resources-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Resources_.gif" alt="Resources" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="grade-book" role="tabpanel"
                                            aria-labelledby="grade-book-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Gradebook.gif" alt="Grade book" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="tutorials" role="tabpanel"
                                            aria-labelledby="tutorials-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozna_Tutorial___Help_V2_.gif"
                                                        alt="Tutorials and help" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="rewards" role="tabpanel"
                                            aria-labelledby="rewards-tab" tabindex="0">
                                            <div class="tab-img-wrapper">
                                                <div class="tab-gif-wrapper">
                                                    <img src="assets/images/Rozan_Rewards.gif" alt="Rewards" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Empower section end -->
        <!-- Discover section start -->
        <section class="discover-section">
            <div class="discover-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-11 mx-auto">
                            <div class="discover-content">
                                <div class="row">
                                    <div class="col-lg-5">
                                        <div class="discover-content-left">
                                            <div class="section-heading">
                                                <h2 class="heading">Discover the Power of Personalized Learning with
                                                    <span>RoznaHub</span>
                                                </h2>
                                                <h6 class="subheading">Achieve Your Academic Goals with RoznaHub's
                                                    Innovative Approach to Education</h6>
                                            </div>
                                            <div class="btn-wrapper">
                                                <a href="#" class="btn btn-primary">
                                                    See More
                                                    <span>
                                                        <img src="assets/images/right-arrow-white.svg" alt="See More"
                                                            class="avtive">
                                                        <img src="assets/images/right-arrow.svg" alt="See More"
                                                            class="non-active">
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="discover-content-right">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="discover-slider-wrapper">
                                                        <div class="discover-slider">
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img1.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img2.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img5.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img6.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img1.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img2.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img5.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img6.png"
                                                                    alt="discover-img">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="discover-slider-wrapper">
                                                        <div class="discover-slider2">
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img3.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img4.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img7.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img8.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img3.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img4.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img7.png"
                                                                    alt="discover-img">
                                                            </div>
                                                            <div class="img-wrapper">
                                                                <img src="assets/images/discover-img8.png"
                                                                    alt="discover-img">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- Discover section end -->
        <!-- Get started section start -->
        <section class="get-started-section">
            <div class="get-started-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10 mx-auto">
                            <div class="get-started-content">
                                <div class="row custom-row">
                                    <div class="col-lg-7">
                                        <div class="content-left">
                                            <div class="icon-wrapper">
                                                <img src="assets/images/rocket-icon.png" alt="Talk to us">
                                            </div>
                                            <div>
                                                <p class="content-text">
                                                    Ready to get started ?
                                                </p>
                                                <span>Talk to us</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="content-right">
                                            <div class="btn-wrapper">
                                                <a href="#" class="btn btn-primary btn-contact">Contact Us</a>
                                                <a href="{{url('/signup')}}" class="btn btn-primary btn-signup">Sign Up</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Get started section end -->
    </main>
    <!-- Footer section start -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="container">
                <div class="footer-top">
                    <div class="row customr-row">
                        <div class="col-lg-5 col-md-5">
                            <div class="logo-content-wrapper">
                                <a href="/" class="logo-wrapper">
                                    <img src="assets/images/logo.svg" alt="logo" />
                                </a>
                                <p class="tagline">Move your learning forword</p>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-7">
                            <div class="row">
                                <div class="col-sm-4 col-6">
                                    <div class="footer-link-wrapper">
                                        <div class="footer-item">
                                            <a href="/" class="footer-link">Home</a>
                                            <a href="#" class="footer-link">Features</a>
                                            <a href="#" class="footer-link">Tutorial</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4 col-6">
                                    <div class="footer-link-wrapper">
                                        <div class="footer-item">
                                            <a href="#" class="footer-link">Support</a>
                                            <a href="#" class="footer-link">Terms of Use</a>
                                            <a href="https://roznahub.com/privacy.html" class="footer-link">Privacy Policy</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4 col-6">
                                    <div class="footer-link-wrapper">
                                        <div class="footer-item">
                                            <a href="#" class="footer-link">About Us</a>
                                            <a href="contact-us.html" class="footer-link">Contact </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>Copyright © 2023 RoznaHub. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer section end -->
    <!-- Jquery Js -->
    <script src="assets/js/jquery.js"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- Slick js -->
    <script src="assets/js/slick.min.js"></script>
    <!-- Main Js -->
    <script src="assets/js/main.js"></script>
</body>

</html>
