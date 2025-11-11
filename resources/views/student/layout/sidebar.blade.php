<div class="col-lg-3 p-0">
    <!-- Sidebar menu start -->
    <div class="page-left custom-scroll">
        <button class="btn close-btn" onclick="closeMenuBar()">
            <img src="{{ URL::asset('assets/images/close-circle-icon.svg') }}" alt="Close" />
        </button>
        <div>
            <div class="logo-wrapper">
                <img src="{{ URL::asset('assets/images/logo-dark.svg') }}" alt="logo" />
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="sidebar-menu-list">
                <li class="list-item">
                    <a href="/student/dashboard" class="list-link @if($navActive=='dashboard') active @endif">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/home-icon-dark.svg') }}" alt="Home"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/home-icon.svg') }}" alt="Home" class="active">
                        </span>
                        Home
                    </a>
                </li>
                <li class="list-item">
                    <a href="/student/my_courses" class="list-link @if($navActive=='my_courses') active @endif">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/teacher-dark.svg') }}" alt="My Courses"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/teacher.svg') }}" alt="My Courses" class="active">
                        </span>
                        My Courses
                    </a>
                </li>

                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/medal-star-dark.svg') }}" alt="Grades"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/medal-star.svg') }}" alt="Grades" class="active">
                        </span>
                        Grades
                    </a>
                </li> --}}
                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/document-text-dark.svg') }}" alt="Assignment"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/document-text.svg') }}" alt="Assignment"
                                class="active">
                        </span>
                        Assignment
                    </a>
                </li> --}}
                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/book-dark.svg') }}" alt="Rozna Shelf"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/book.svg') }}" alt="Rozna Shelf" class="active">
                        </span>
                        Rozna Shelf
                    </a>
                </li> --}}
                <li class="list-item">
                    <a href="{{ url('student/rozna_shelf') }}" class="list-link @if($navActive=='rozna_shelf') active @endif">
                        <span class="icon icon-m-right">
                            <img src="{{ URL::asset('assets/images/book-dark.svg') }}" alt="Rozna Shelf"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/book.svg') }}" alt="Rozna Shelf" class="active">
                        </span>
                        <span class="menu-item-hide-show">Rozna Shelf</span>

                    </a>
                </li>
                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/idea-dark.svg') }}" alt="Rozna Quizable"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/idea.svg') }}" alt="Rozna Quizable" class="active">
                        </span>
                        Rozna Quizable
                    </a>
                </li> --}}
                <li class="list-item">
                    <a href="/student/elevate" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/mirroring-screen-dark.svg') }}" alt="Elevate"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/mirroring-screen.svg') }}" alt="Elevate"
                                class="active">
                        </span>
                        Elevate
                    </a>
                </li>
                <li class="list-item">
                    <a href="/student/rozna_space" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/messages-icon-dark.svg') }}" alt="Rozna Space"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/messages-icon.svg') }}" alt="Rozna Space"
                                class="active">
                        </span>
                        Rozna Space
                    </a>
                </li>
                {{-- <li class="list-item">
                    <a href="products.html" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/shopping-cart-dark.svg') }}" alt="Product"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/shopping-cart.svg') }}" alt="Product" class="active">
                        </span>
                        Product
                    </a>
                </li> --}}
                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/analytics-dark.svg') }}" alt="Analytics"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/analytics.svg') }}" alt="Analytics" class="active">
                        </span>
                        Analytics
                    </a>
                </li> --}}
                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/add-square-dark.svg') }}" alt="Create Notes"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/add-square.svg') }}" alt="Create Notes"
                                class="active">
                        </span>
                        Create Notes
                    </a>
                </li> --}}
                {{-- <li class="list-item">
                    <a href="#" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/presention-chart-dark.svg') }}" alt="Rozna Breeze"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/presention-chart.svg') }}" alt="Rozna Breeze"
                                class="active">
                        </span>
                        Rozna Breeze
                    </a>
                </li> --}}
                <li class="list-item">
                    <a href="/student/rozna_lr" class="list-link">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/reader-dark.svg') }}" alt="Rozna L & R"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/reader.svg') }}" alt="Rozna L & R" class="active">
                        </span>
                        Rozna L & R
                    </a>
                </li>
                <li class="list-item">
                    <a href="/student/product" class="list-link @if($navActive=='product') active @endif">
                        <span class="icon">
                            <img src="{{ URL::asset('assets/images/solar_key-dark.svg') }}" alt="Product & Key"
                                class="non-active">
                            <img src="{{ URL::asset('assets/images/solar_key.svg') }}" alt="Product & Key"
                                class="active">
                        </span>
                        Product & Key
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- Sidebar menu end -->
</div>
