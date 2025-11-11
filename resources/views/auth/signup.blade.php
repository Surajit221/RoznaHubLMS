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
    <!-- Custom css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/common.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/signup.css') }}">
    <!-- jquery ui -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <title>Rozna Hub</title>
</head>

<body>
    <main>
        <!-- Signup Section start -->
        <section class="signup-section">
            <div class="signup-inner">
                <ul class="nav nav-pills d-none" id="myTab">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#home">Menu-1</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#menu1">Menu-2</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#menu2">Menu-3</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#menu3">Menu-4</a>
                    </li>
                </ul>
                <!-- Tab panes -->
                <div class="signup-container">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane container-fluid active" id="home">
                            <form id="step1-form" method="post">
                                @csrf
                                <input type="hidden" value="{{ $cid }}" name="cid">
                                <div class="row">
                                    <div class="col-md-6 px-0">

                                        <div class="signup-left-content">
                                            <a href="#!" class="logo-wrapper">
                                                <img src="{{ URL::asset('assets/images/logo-dark.svg') }}"
                                                    alt="Logo">
                                            </a>
                                            <div class="heading-wrapper">
                                                <h3 class="heading">Welcome</h3>
                                                <h6 class="subheading">Sign up to continue with RoznaHub</h6>
                                            </div>
                                            <div class="form-input-wrapper">
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your First Name</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/profile.svg') }}"
                                                                alt="Your First Name">
                                                        </span>
                                                        <input type="text" name="first" value="{{ old('first') }}" class="form-control"
                                                            placeholder="Enter your first name" required />
                                                    </div>
                                                    @error('first')
                                                        <div class="login-input-error text-danger">{{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Last Name</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/profile.svg') }}"
                                                                alt="Your Last Name">
                                                        </span>
                                                        <input type="text" name="last" value="{{ old('last') }}" class="form-control"
                                                            placeholder="Enter your last name" required />
                                                    </div>
                                                    @error('last')
                                                        <div class="login-input-error text-danger">{{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Email Address</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/mail-outline-icon.svg') }}"
                                                                alt="Your Email Address">
                                                        </span>
                                                        <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                                            placeholder="Enter your email" required/>
                                                    </div>
                                                    @error('email')
                                                        <div class="login-input-error text-danger">{{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Phone Number</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/phone-icon.svg') }}"
                                                                alt="Your Phone Number">
                                                        </span>
                                                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control"
                                                            placeholder="Enter your phone number" required />
                                                    </div>
                                                    @error('phone')
                                                        <div class="login-input-error text-danger">{{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                @if ($ins)
                                                    <input type="hidden" name="ins"
                                                        value="{{ $ins }}">
                                                @else
                                                    <div class="inputwi-wrapper">
                                                        <label class="form-label">Your Institution name</label>
                                                        <div class="input-container">
                                                            <span class="icon-wrapper">
                                                                <img src="{{ URL::asset('assets/images/institution-icon.svg') }}"
                                                                    alt="Your Institution name">
                                                            </span>
                                                            <select name="ins" id=""
                                                                class="form-control" required>
                                                                <option value="">--select--</option>
                                                                @foreach ($inss as $item)
                                                                    <option value="{{ $item->id }}">
                                                                        {{ $item->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Password</label>
                                                    <div class="input-container password-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/password-icon.svg') }}"
                                                                alt="Password">
                                                        </span>
                                                        {{-- <span class="icon-wrapper-two">
                                                            <img src="{{ URL::asset('assets/images/password-eye-icon.svg') }}"
                                                                alt="Password">
                                                        </span> --}}
                                                        <input type="password" name="password" placeholder="Enter new password"
                                                            class="form-control" required />
                                                    </div>
                                                    @error('password')
                                                        <div class="login-input-error text-danger">{{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Confirm Password</label>
                                                    <div class="input-container password-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/password-icon.svg') }}"
                                                                alt="Password">
                                                        </span>
                                                        {{-- <span class="icon-wrapper-two">
                                                            <img src="{{ URL::asset('assets/images/password-eye-icon.svg') }}"
                                                                alt="Password">
                                                        </span> --}}
                                                        <input type="password" name="password_confirmation" placeholder="Confirm your password"
                                                            class="form-control" required />
                                                    </div>
                                                    @error('password_confirmation')
                                                        <div class="login-input-error text-danger">{{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                {{-- <div class="input-wrapper checkbox-wrapper">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="" id="remember-me-checkbox-four">
                                                        <label class="form-check-label"
                                                            for="remember-me-checkbox-four">
                                                            Remember Me
                                                        </label>
                                                    </div> --}}
                                            </div>
                                            <div class="button-wrapper">
                                                <button type="submit" class="btn btn-primary btn-signup">SIGN
                                                    UP</button>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-6 px-0">
                                        <div class="signup-right-content">
                                            <div class="img-wrapper">
                                                <img src="{{ URL::asset('assets/images/slider-img1.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="content">
                                                <h5 class="heading">make exam quiz easy and quickly and assign to
                                                    student group</h5>
                                                <h6 class="subheading">create random posts, collaborate with classmates
                                                    or teachers</h6>
                                            </div>
                                            <div class="steps-wrapper">
                                                <img src="{{ URL::asset('assets/images/form-step1.svg') }}"
                                                    alt="">
                                            </div>
                                            <p class="tagline">Made by @RoznaHub</p>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        {{-- <div class="tab-pane container-fluid fade" id="menu1">
                            <form id="step2-form">
                                <div class="row">
                                    <div class="col-md-6 px-0">
                                        <div class="signup-left-content">
                                            <a href="index.html" class="logo-wrapper">
                                                <img src="{{ URL::asset('assets/images/logo-dark.svg') }}"
                                                    alt="Logo">
                                            </a>
                                            <div class="heading-wrapper">
                                                <h3 class="heading">Welcome</h3>
                                                <h6 class="subheading">Sign up to continue with RoznaHub</h6>
                                            </div>
                                            <div class="form-input-wrapper">
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your First Name</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/profile.svg') }}"
                                                                alt="Your First Name">
                                                        </span>
                                                        <input type="text" class="form-control"
                                                            value="Admin@Roznahub.com" />
                                                    </div>
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Last Name</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/profile.svg') }}"
                                                                alt="Your Last Name">
                                                        </span>
                                                        <input type="text" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Email Address</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/mail-outline-icon.svg') }}"
                                                                alt="Your Email Address">
                                                        </span>
                                                        <input type="email" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Institution name</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/institution-icon.svg') }}"
                                                                alt="Your Institution name">
                                                        </span>
                                                        <input type="email" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Password</label>
                                                    <div class="input-container password-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/password-icon.svg') }}"
                                                                alt="Password">
                                                        </span>
                                                        <span class="icon-wrapper-two">
                                                            <img src="{{ URL::asset('assets/images/password-eye-icon.svg') }}"
                                                                alt="Password">
                                                        </span>
                                                        <input type="password" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="input-wrapper checkbox-wrapper">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="remember-me-checkbox-two">
                                                    <label class="form-check-label" for="remember-me-checkbox-two">
                                                        Remember Me
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="button-wrapper">
                                                <a href="#" class="btn btn-primary btn-signup btnNext">SIGN
                                                    UP</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 px-0">
                                        <div class="signup-right-content">
                                            <div class="img-wrapper">
                                                <img src="{{ URL::asset('assets/images/slider-img2.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="content">
                                                <h5 class="heading">Collaborate with your teacher or student and do
                                                    chat, fun activity and more</h5>
                                                <h6 class="subheading">create random posts, collaborate with classmates
                                                    or teachers</h6>
                                            </div>
                                            <div class="steps-wrapper">
                                                <img src="{{ URL::asset('assets/images/form-step2.svg') }}"
                                                    alt="">
                                            </div>
                                            <p class="tagline">Made by @RoznaHub</p>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane container-fluid fade" id="menu2">
                            <form id="step3-form">
                                <div class="row">
                                    <div class="col-md-6 px-0">
                                        <div class="signup-left-content">
                                            <a href="index.html" class="logo-wrapper">
                                                <img src="{{ URL::asset('assets/images/logo-dark.svg') }}"
                                                    alt="Logo">
                                            </a>
                                            <div class="heading-wrapper">
                                                <h3 class="heading">Welcome</h3>
                                                <h6 class="subheading">Sign up to continue with RoznaHub</h6>
                                            </div>
                                            <div class="form-input-wrapper">
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your First Name</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/profile.svg') }}"
                                                                alt="Your First Name">
                                                        </span>
                                                        <input type="text" class="form-control"
                                                            value="Admin@Roznahub.com" />
                                                    </div>
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Last Name</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/profile.svg') }}"
                                                                alt="Your Last Name">
                                                        </span>
                                                        <input type="text" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Email Address</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/mail-outline-icon.svg') }}"
                                                                alt="Your Email Address">
                                                        </span>
                                                        <input type="email" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Password</label>
                                                    <div class="input-container password-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/password-icon.svg') }}"
                                                                alt="Password">
                                                        </span>
                                                        <span class="icon-wrapper-two">
                                                            <img src="{{ URL::asset('assets/images/password-eye-icon.svg') }}"
                                                                alt="Password">
                                                        </span>
                                                        <input type="password" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="input-wrapper checkbox-wrapper">
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        id="remember-me-checkbox-three">
                                                    <label class="form-check-label" for="remember-me-checkbox-three">
                                                        Remember Me
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="button-wrapper">
                                                <a href="#" class="btn btn-primary btn-signup btnNext">SIGN
                                                    UP</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 px-0">
                                        <div class="signup-right-content">
                                            <div class="img-wrapper">
                                                <img src="{{ URL::asset('assets/images/slider-img3.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="content">
                                                <h5 class="heading">Unlock Your Potential with RoznaHub's Interactive
                                                    Learning Resources</h5>
                                                <h6 class="subheading">Get courses and grow your skills with our
                                                    verified educators. also we have ready to use courses you can boost
                                                    your skill anytime anywhere.</h6>
                                            </div>
                                            <div class="steps-wrapper">
                                                <img src="{{ URL::asset('assets/images/form-step3.svg') }}"
                                                    alt="">
                                            </div>
                                            <p class="tagline">Made by @RoznaHub</p>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane container-fluid fade" id="menu3">
                            <form id="step4-form">
                                <div class="row">
                                    <div class="col-md-6 px-0">
                                        <div class="signup-left-content">
                                            <a href="index.html" class="logo-wrapper">
                                                <img src="{{ URL::asset('assets/images/logo-dark.svg') }}"
                                                    alt="Logo">
                                            </a>
                                            <div class="form-input-wrapper">
                                                <div class="inputwi-wrapper">
                                                    <label class="form-label">Your Institution name</label>
                                                    <div class="input-container">
                                                        <span class="icon-wrapper">
                                                            <img src="{{ URL::asset('assets/images/institution-icon.svg') }}"
                                                                alt="Your Institution name">
                                                        </span>
                                                        <input type="email" class="form-control" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="role-box">
                                                <div class="heading-wrapper">
                                                    <h5 class="heading">Select your role</h5>
                                                </div>
                                                <div class="radio-selection-wrapper">
                                                    <div class="radio-box-wrapper">
                                                        <div class="form-group">
                                                            <input type="radio" id="teacher" name="role">
                                                            <label for="teacher"><img
                                                                    src="{{ URL::asset('assets/images/teacher-icon.svg') }}"
                                                                    alt="Teacher"></label>
                                                        </div>
                                                        <h6>Teacher</h6>
                                                    </div>
                                                    <div class="radio-box-wrapper">
                                                        <div class="form-group">
                                                            <input type="radio" id="student" name="role">
                                                            <label for="student"><img
                                                                    src="{{ URL::asset('assets/images/student-icon.svg') }}"
                                                                    alt="student"></label>
                                                        </div>
                                                        <h6>Student</h6>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="button-wrapper">
                                                <button class="btn btn-primary btn-signup  btn-info">Next</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 px-0">
                                        <div class="signup-right-content">
                                            <div class="img-wrapper">
                                                <img src="{{ URL::asset('assets/images/slider-img1.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="content">
                                                <h5 class="heading">make exam quiz easy and quickly and assign to
                                                    student group</h5>
                                                <h6 class="subheading">create random posts, collaborate with classmates
                                                    or teachers</h6>
                                            </div>
                                            <div class="steps-wrapper">
                                                <img src="{{ URL::asset('assets/images/form-step1.svg') }}"
                                                    alt="">
                                            </div>
                                            <p class="tagline">Made by @RoznaHub</p>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div> --}}
                    </div>
                </div>
            </div>
        </section>
        <!-- Signup Section end -->
    </main>

    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/js/jquery.js') }}"></script>
    <!-- jquery ui -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // $("#step1-form, #step2-form, #step3-form").submit(function(e) {
        //     e.preventDefault();
        // });
    </script>
</body>

</html>
