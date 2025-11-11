<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rozna Hub</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('assets/images/favicon.png') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/bootstrap.min.css') }}">
    <!-- font awasome css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Slick css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slick.min.css') }}" />
    <!-- Custom css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slider.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/common.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/home.css') }}">
    <!-- ===========Note CSS=========== -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/note.css') }}">

    <style>
         .sidebar-menu-list .list-item{
        margin-bottom:12px;
    }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="row">
                    <div id="sideMenu" class="col-lg-3 p-0">
                        <!-- Sidebar menu start -->
                        <div class="page-left custom-scroll">
                            <span class="side-menu-toggle" id="sidemenutoggle">
                                <i class="fa-solid fa-angles-left menuleft-arrow"></i>
                                <i class="fa-solid fa-angles-right menuright-arrow"></i>
                            </span>
                            <button class="btn close-btn">
                                <img src="{{ URL::asset('assets/images/close-circle-icon.svg') }}" alt="Close" />
                            </button>
                            <div>
                                <div class="logo-wrapper">
                                    <a href="{{url('teacher/dashboard')}}">
                                        <img src="{{ URL::asset('assets/images/logo-dark.svg') }}" alt="logo" />
                                    </a>
                                </div>
                            </div>
                            <div class="sidebar-menu">
                                <ul class="sidebar-menu-list">
                                    <li class="list-item">
                                        <a href="{{ url('teacher/my_notes') }}" class="list-link active">
                                            <span class="icon icon-m-right">
                                                <img src="{{ URL::asset('assets/images/home-icon-dark.svg') }}" alt="Home" class="non-active">
                                                <img src="{{ URL::asset('assets/images/home-icon.svg') }}" alt="Home" class="active">
                                            </span>
                                            <span class="menu-item-hide-show">Home</span>
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="mycourses.html" class="list-link">
                                            <span class="icon icon-m-right">
                                                <img src="{{ URL::asset('assets/images/Notes/my-task.svg') }}" alt="My Courses" class="non-active">
                                                <img src="{{ URL::asset('assets/images/Notes/my-task-dark.svg') }}" alt="My Courses" class="active">
                                            </span>
                                            <span class="menu-item-hide-show"> My Task</span>
                                        </a>
                                    </li>
                                    <li class="list-item">
                                        <a href="student-main-page.html" class="list-link">
                                            <span class="icon icon-m-right">
                                                <img src="{{ URL::asset('assets/images/Notes/share.svg') }}" alt="Students" class="non-active">
                                                <img src="{{ URL::asset('assets/images/Notes/share-dark.svg') }}" alt="Students" class="active">
                                            </span>
                                            <span class="menu-item-hide-show"> Share Notes</span>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <!-- Sidebar menu end -->
                    </div>
                    <div id="fullPage" class="col-lg-9 p-0">
                        <div class="page-right">
                            <div class="top-header">
                                <div class="header-left">
                                    <div class="logo-wrapper">
                                        <img src="{{ URL::asset('assets/images/symbols_verified.svg') }}" alt="EDUNITED">
                                        EDUNITED
                                    </div>
                                </div>
                                <div class="header-right">
                                    <button class="notifivation-btn btn menu-btn">
                                        <img src="{{ URL::asset('assets/images/menu.svg') }}" alt="notification" />
                                    </button>
                                    <button class="notifivation-btn btn">
                                        <img src="{{ URL::asset('assets/images/notification-icon.svg') }}" alt="notification" />
                                    </button>
                                    <div class="dropdown profile-dropdown">
                                        <button class="btn btn-profile dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <div class="profile-img-wrapper">
                                                <img src="{{Auth::user()->profile}}" alt="{{Auth::user()->name}}">
                                            </div>
                                            <div class="profile-text">
                                                <span class="msg">Welcome back,</span>
                                                <span class="name">{{Auth::user()->name}}</span>
                                            </div>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li class="dropdown-item">
                                                <div class="dropdown-top">
                                                    <a href="{{ url('teacher/profile') }}">
                                                        <div class="profile-img">
                                                            <img src="{{Auth::user()->profile}}" alt="">
                                                        </div>
                                                        <h5 class="name">{{Auth::user()->name}}</h5>
                                                    </a>
                                                </div>
                                                <button class="btn btn-logout" onclick="signout()">
                                                    Logout
                                                    <img src="{{ URL::asset('assets/images/logout-icon.svg') }}" alt="Logout" />
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="main-content">
                                <!-- ========================== note Section Start====================== -->
                                <section class="main-note-section">
                                    <div class="flex-box-one">
                                        <div class="note-item-area">
                                            <button onclick="note_button_link('note')" class="note-button @if($active=='note') active-note-button @endif">Notes</button>
                                            <button onclick="note_button_link('todo_list')" class="note-button @if($active=='todo_list') active-note-button @endif">To-Do-List</button>
                                            <button onclick="note_button_link('collection')" class="note-button @if($active=='collection') active-note-button @endif">Collection</button>
                                        </div>
                                        <div class="create-new-button">
                                            <a href="{{url('teacher/create_note')}}">
                                            <button class="create-button"><img src="{{ URL::asset('assets/images/Notes/icons/plus-03.svg') }}" alt="+"><span>Create Note</span></button>
                                            </a>
                                        </div>
                                    </div>
                                    <!-- Note Details Box Area -->
                                    <div class="note-details-box-area">
                                        @foreach($data as $value)
                                        <div class="note-box-item">
                                            <div class="note-box-image">
                                                <img class="note-image" src="{{ URL::asset('assets/images/Notes/note-item/01.png') }}" alt="img">
                                                <img class="dot-icon" src="{{ URL::asset('assets/images/Notes/dot.svg') }}" alt="dot">
                                            </div>
                                            <div class="note-box-details">
                                                <h2 class="note-heading-text">
                                                    {{$value->title}}
                                                </h2>
                                                <p class="details-text" style="background: {{$value->background}}">
                                                    {!! $value->note !!}
                                                </p>
                                                <div class="assign-area">
                                                    <a class="assing-link" href="#" style="position: relative; z-index: 9;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/01.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 8;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/02.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 7;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/03.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 6;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/04.png') }}" alt="img">
                                                    </a>
                                                    <p class="assign-text">
                                                    @php
                                                    $assign = json_decode($value->assign, true);
                                                    @endphp
                                                    @if (is_array($assign))

                                                    {{ count($assign) }} Assign</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        <!-- End Item-->
                                        <!-- <div class="note-box-item" style="background: #FFF6E7;">
                                            <div class="note-box-image">
                                                <img class="note-image" src="{{ URL::asset('assets/images/Notes/note-item/01.png') }}" alt="img">
                                                <img class="dot-icon" src="{{ URL::asset('assets/images/Notes/dot.svg') }}" alt="dot">
                                            </div>
                                            <div class="note-box-details">
                                                <h2 class="note-heading-text">I should complete the assignment tomorrow</h2>
                                                <p class="details-text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, </p>
                                                <div class="assign-area">
                                                    <a class="assing-link" href="#" style="position: relative; z-index: 9;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/01.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 8;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/02.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 7;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/03.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 6;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/04.png') }}" alt="img">
                                                    </a>
                                                    <p class="assign-text">35 Assign</p>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- End Item-->
                                        <!-- <div class="note-box-item" style="background: #E5FFE6;">
                                            <div class="note-box-image">
                                                <img class="note-image" src="{{ URL::asset('assets/images/Notes/note-item/01.png') }}" alt="img">
                                                <img class="dot-icon" src="{{ URL::asset('assets/images/Notes/dot.svg') }}" alt="dot">
                                            </div>
                                            <div class="note-box-details">
                                                <h2 class="note-heading-text">I should complete the assignment tomorrow</h2>
                                                <p class="details-text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, </p>
                                                <div class="assign-area">
                                                    <a class="assing-link" href="#" style="position: relative; z-index: 9;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/01.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 8;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/02.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 7;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/03.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 6;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/04.png') }}" alt="img">
                                                    </a>
                                                    <p class="assign-text">35 Assign</p>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- End Item-->
                                        <!-- <div class="note-box-item" style="background: #EDDBFF;">
                                            <div class="note-box-image">
                                                <img class="note-image" src="{{ URL::asset('assets/images/Notes/note-item/01.png') }}" alt="img">
                                                <img class="dot-icon" src="{{ URL::asset('assets/images/Notes/dot.svg') }}" alt="dot">
                                            </div>
                                            <div class="note-box-details">
                                                <h2 class="note-heading-text">I should complete the assignment tomorrow</h2>
                                                <p class="details-text">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, </p>
                                                <div class="assign-area">
                                                    <a class="assing-link" href="#" style="position: relative; z-index: 9;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/01.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 8;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/02.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 7;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/03.png') }}" alt="img">
                                                    </a>
                                                    <a class="assing-link cusotm-margin" href="#" style="position: relative; z-index: 6;">
                                                        <img class="assing-image" src="{{ URL::asset('assets/images/Notes/Assign/04.png') }}" alt="img">
                                                    </a>
                                                    <p class="assign-text">35 Assign</p>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- End Item-->
                                    </div>
                                    <!--/// End Note Details Box Area -->
                                </section>
                                <!-- ========================== note Section End====================== -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/js/jquery.js') }}"></script>
    <!-- font awesome js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js" integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/main.js') }}"></script>

    <script>
        function note_button_link(search_type){
            if(search_type == 'note'){
                window.location = "{{url('teacher/my_notes')}}";
            }else{
                window.location = "{{url('teacher/my_notes')}}/"+search_type;
            }

        }
        function signout(){
            window.location = "{{ url('/signout') }}";
        }
    </script>
</body>

</html>
