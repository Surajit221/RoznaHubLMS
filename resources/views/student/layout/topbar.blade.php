<div class="top-header user-profile-header">
    <div class="header-left">
        <div class="logo-wrapper">
            <img src="{{ URL::asset('assets/images/symbols_verified.svg') }}" alt="EDUNITED">
            @php
                $ins = DB::table('hub_users')
                    ->where('id', Auth::user()->ins_id)
                    ->first();
            @endphp
            {{ $ins->name }}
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
            <button class="btn btn-profile dropdown-toggle" type="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                <div class="profile-img-wrapper">
                    <img class="profile-cir-img" src="{{ \App\Helpers\MyHelper::getProfile(Auth::user()->profile, Auth::user()->gender) }}" alt="{{ Auth::user()->name }}">
                </div>
                <div class="profile-text">
                    <span class="msg">Welcome back,</span>
                    <span class="name">
                        @if (strlen(Auth::user()->name) > 10)
                            {{substr(Auth::user()->name, 0, 10)}}...
                        @else
                            {{ substr(Auth::user()->name, 0, 10) }}
                        @endif
                    </span>
                </div>
            </button>
            <ul class="dropdown-menu">
                <li class="dropdown-item">
                    <div class="dropdown-top">
                        <a href="{{ url('student/profile') }}">
                            <div class="profile-img">
                                <img src="{{ \App\Helpers\MyHelper::getProfile(Auth::user()->profile, Auth::user()->gender) }}" class="profile-big-cir-img">
                            </div>
                            <h5 class="name">{{ Auth::user()->name }}</h5>
                            <h6>Student</h6>
                        </a>
                    </div>
                    <!-- <a href="{{ url('/signout') }}"> -->
                    <button class="btn btn-logout" onclick="signout()">
                        Logout
                        <img src="{{ URL::asset('assets/images/logout-icon.svg') }}" alt="Logout" />
                    </button>
                    <!-- </a> -->
                </li>
            </ul>
        </div>
    </div>
</div>
