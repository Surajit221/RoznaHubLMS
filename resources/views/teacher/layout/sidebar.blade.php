<style>
    .logo-wrapper{
        display:flex;
        justify-content:space-between;
        align-items:center;
    }
    #sidemenutoggle{
        cursor: pointer;
    }
    .sidebar-menu-list .list-item{
        margin-bottom:12px;
    }
</style>
<div id="sideMenu" class="col-lg-3 p-0">
    <!-- Sidebar menu start -->
    <div class="page-left custom-scroll">
        <button class="btn close-btn" onclick="closeMenuBar()">
            <img src="{{ URL::asset('assets/images/close-circle-icon.svg') }}" alt="Close" />
        </button>
        <div>
            <div class="logo-wrapper">
                <span class="side-menu-toggle" id="sidemenutoggle">
                    <i class="fa-solid fa-bars fa-2x"></i>
                    <!-- <i class="fa-solid fa-angles-left menuleft-arrow"></i>
                    <i class="fa-solid fa-angles-right menuright-arrow"></i> -->
                </span>
                <img src="{{ URL::asset('assets/images/logo-dark.svg') }}" style="max-width:70%" alt="logo" />
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="sidebar-menu-list">
                <li class="list-item">
                    <a href="{{ url('teacher/dashboard') }}" class="list-link  @if($navActive=='home') active @endif">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/home-icon-dark.svg') }}" alt="Home"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/home-icon.svg') }}" alt="Home" class="active">
                        </span>
                        <span class="menu-item-hide-show">Home</span>

                    </a>
                </li>
                <li class="list-item">
                    <a href="{{ url('teacher/my_courses') }}" class="list-link @if($navActive=='my_courses') active @endif">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/teacher-dark.svg') }}" alt="My Courses"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/teacher.svg') }}" alt="My Courses" class="active">
                        </span>
                        <span class="menu-item-hide-show"> My Courses</span>

                    </a>
                </li>
                <li class="list-item">
                    <a href="{{ url('teacher/students') }}" class="list-link @if($navActive=='students') active @endif">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/user-square-dark.svg') }}" alt="Students"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/user-square.svg') }}" alt="Students" class="active">
                        </span>
                        <span class="menu-item-hide-show"> Students</span>

                    </a>
                </li>
                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/medal-star-dark.svg') }}" alt="Grades"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/medal-star.svg') }}" alt="Grades" class="active">
                        </span>
                        <span class="menu-item-hide-show">  Grades</span>

                    </a>
                </li> --}}
                <!-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/document-text-dark.svg') }}" alt="Assignment"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/document-text.svg') }}" alt="Assignment"
                                class="active">
                        </span>
                        <span class="menu-item-hide-show">  Assignment</span>

                    </a>
                </li> -->
                <li class="list-item">
                    <a href="{{ url('teacher/rozna_shelf') }}" class="list-link @if($navActive=='rozna_shelf') active @endif">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/book-dark.svg') }}" alt="Rozna Shelf"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/book.svg') }}" alt="Rozna Shelf" class="active">
                        </span>
                        <span class="menu-item-hide-show">Rozna Shelf</span>

                    </a>
                </li>
                <!-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/idea-dark.svg') }}" alt="Rozna Quizable"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/idea.svg') }}" alt="Rozna Quizable" class="active">
                        </span>
                        <span class="menu-item-hide-show">Rozna Quizable</span>

                    </a>
                </li> -->
                <li class="list-item">
                    <a href="/teacher/elevate" class="list-link @if($navActive=='elevate') active @endif">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/mirroring-screen-dark.svg') }}" alt="Elevate"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/mirroring-screen.svg') }}" alt="Elevate"
                                class="active">
                        </span>
                        <span class="menu-item-hide-show">Elevate</span>

                    </a>
                </li>
                <li class="list-item">
                    <a href="{{ url('teacher/rozna_space') }}" class="list-link @if($navActive=='rozna_space') active @endif">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/messages-icon-dark.svg') }}" alt="Rozna Space"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/messages-icon.svg') }}" alt="Rozna Space"
                                class="active">
                        </span>
                        <span class="menu-item-hide-show">Rozna Space</span>

                    </a>
                </li>

                <!-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/analytics-dark.svg') }}" alt="Analytics"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/analytics.svg') }}" alt="Analytics" class="active">
                        </span>
                        <span class="menu-item-hide-show">Analytics</span>

                    </a>
                </li> -->
                {{-- <li class="list-item">
                    <a href="{{ url('teacher/my_notes') }}" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/add-square-dark.svg') }}" alt="Create Notes"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/add-square.svg') }}" alt="Create Notes"
                                class="active">
                        </span>
                        <span class="menu-item-hide-show">Rozna Notes</span>

                    </a>
                </li> --}}
                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/presention-chart-dark.svg') }}" alt="Rozna Breeze"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/presention-chart.svg') }}" alt="Rozna Breeze"
                                class="active">
                        </span>
                        <span class="menu-item-hide-show">Rozna Breeze</span>

                    </a>
                </li> --}}
                <li class="list-item">
                    <a href="{{ url('teacher/rozna_l_r') }}" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/reader-dark.svg') }}" alt="Rozna L & R"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/reader.svg') }}" alt="Rozna L & R" class="active">
                        </span>
                        <span class="menu-item-hide-show">Rozna L & R</span>

                    </a>
                </li>
                <li class="list-item">
                    <a href="https://stream.roznahub.com/" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/approval_dark.png') }}" alt="Stream Tests"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/approval.png') }}" alt="Stream Tests " class="active">
                        </span>
                        <span class="menu-item-hide-show">Stream Tests</span>

                    </a>
                </li>
                <li class="list-item">
                    <a href="{{ url('teacher/product') }}" class="list-link @if($navActive=='product') active @endif">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/shopping-cart-dark.svg') }}" alt="Product"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/shopping-cart.svg') }}" alt="Product" class="active">
                        </span>
                        <span class="menu-item-hide-show">Product</span>

                    </a>
                </li>
                <!-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/solar_key-dark.svg') }}" alt="Product & Key"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/solar_key.svg') }}" alt="Product & Key"
                                class="active">
                        </span>
                        <span class="menu-item-hide-show">Product & Key</span>

                    </a>
                </li> -->
            </ul>
        </div>
    </div>
    <!-- Sidebar menu end -->
</div>
