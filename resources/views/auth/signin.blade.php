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
    <link rel="stylesheet" href="{{ URL::asset('assets/css/signin.css') }}">
    <title>Rozna Hub</title>
    <style>
        .invlid {
            border: 1px solid #f00;
            border-radius: 5px;
        }

        .section-heading {
            position: relative;
        }

        .login-error-alert {
            position: absolute;
            width: 100%;
        }

        .inputwi-wrapper {
            position: relative;
        }

        .login-input-error {
            position: absolute;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <main>
        <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
            <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
            </symbol>
            <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
            </symbol>
            <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
            </symbol>
        </svg>
        <!-- Sign section start -->
        <section class="signin-section">
            <div class="signin-inner">
                <div class="container-fluid">
                    <div class="signin-content">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="signin-content-left">
                                    <div class="content-left-wrapper">
                                        <div class="section-heading">
                                            <h2 class="heading">Welcome Back...!</h2>
                                            <h6 class="subheading">Log in to continue with RoznaHub</h6>
                                            @if (\Session::has('error'))
                                                <div class="login-error-alert alert alert-danger alert-dismissible fade show"
                                                    role="alert">
                                                    <svg class="bi flex-shrink-0 me-2" width="24" height="24"
                                                        role="img" aria-label="Danger:">
                                                        <use xlink:href="#exclamation-triangle-fill" />
                                                    </svg>
                                                    <strong>{{ \Session::get('error') }}</strong>
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                        aria-label="Close"></button>
                                                </div>
                                            @endif
                                        </div>
                                        <form id="signin-form" action="{{ url('/signin') }}" method="POST">
                                            @csrf
                                            @if (request()->key)
                                                <input type="hidden" name="key" value="{{ request()->key }}">
                                            @endif
                                            @if (request()->live)
                                                <input type="hidden" name="live" value="{{ request()->live }}">
                                            @endif
                                            <div class="form-wrapper">
                                                <div class="form-input-wrapper">
                                                    <div class="inputwi-wrapper">
                                                        <label class="form-label">Email</label>
                                                        <div class="input-container @error('email') invlid @enderror">
                                                            <span class="icon-wrapper">
                                                                <img src="{{ URL::asset('assets/images/mail-outline-icon.svg') }}"
                                                                    alt="Username">
                                                            </span>
                                                            <input type="text" class="form-control"
                                                                placeholder="Enter email" id="email" name="email"
                                                                autocomplete="off" value="{{ old('email') }}" />
                                                        </div>
                                                        @error('email')
                                                            <div class="login-input-error text-danger">{{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                    <div class="inputwi-wrapper">
                                                        <label class="form-label">Password</label>
                                                        <div
                                                            class="input-container @error('password') invlid @enderror">
                                                            <span class="icon-wrapper">
                                                                <img src="{{ URL::asset('assets/images/password-icon.svg') }}"
                                                                    alt="Password">
                                                            </span>
                                                            <input type="password" name="password" class="form-control"
                                                                placeholder="Enter your password" />
                                                        </div>
                                                        @error('password')
                                                            <div class="login-input-error text-danger">{{ $message }}
                                                            </div>
                                                        @enderror
                                                        <a href="#!" onclick="forgetPass()">Forget Password</a>
                                                    </div>
                                                </div>
                                                <div class="button-wrapper">
                                                    <button type="submit" class="btn btn-primary btn-signin">LOG
                                                        IN</button>
                                                </div>
                                            </div>
                                        </form>
                                        <div class="bottom-content">
                                            <p>Don’t have an account ?
                                                @if (request()->key)
                                                    <a href="{{ url('/signup') }}?key={{request()->key}}">Sign up</a>
                                                @else
                                                    <a href="{{ url('/signup') }}">Sign up</a>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="signin-content-right">
                                    <div class="content-right-wrapper">
                                        <a href="index.html" class="logo-wrapper">
                                            <img src="{{ URL::asset('assets/images/logo-dark.svg') }}"
                                                alt="Logo" />
                                        </a>
                                        <div class="content-card">
                                            <p class="card-text">Learn at Your Own Pace with RoznaHub's Interactive
                                                <br />
                                                <span>Online Platform</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sign section end -->

    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        function forgetPass(){
            var email = $('#email').val();
            if(email == ''){
                swal("Error!", "Enter your email", "error");
            }else{
                $.ajax({
                    url: '/forget',
                    data: {
                        email
                    },
                    dataType: 'json',
                    success: function(d){
                        if(d.error==0){
                            swal("Password Reset", "A new password has been sent to your email.", "success");
                        }else{
                            swal("Error!", "User not found", "error");
                        }
                    }
                });
            }
        }
    </script>
</body>

</html>
