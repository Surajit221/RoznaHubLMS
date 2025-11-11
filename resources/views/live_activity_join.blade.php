<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Live Acitivity</title>
    <style>
        body {
            background: rgba(220, 186, 254, 1);
        }

        .angel2 {
            top: 0;
            right: 0;
            position: absolute;
        }

        .angel1 {
            top: 0;
            left: 0;
            position: absolute;
        }

        .angel3 {
            bottom: 0;
            left: 40%;
            position: absolute;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            width: 100%;
        }

        .card {
            width: 100%;
            border-radius: 10px;
            background-color: #fff;
        }

        .card-body {
            display: flex;
            align-items: center;
        }

        .card img {
            border-radius: 5px;
            width: 180px;
            height: 150px;
        }

        .card .category {
            background-color: #D7DBFF;
            color: #BDC1E5;
            width: fit-content;
            font-size: 0.8em;
            padding: 3px 6px;
            border-radius: 3px;
        }

        .created img {
            border-radius: 50%;
            width: 40px;
            height: 40px;
        }

        .join {
            width: 120px;
            padding: 5px 0;
            background-color: red;
            color: #fff;
            border-radius: 20px;
            margin-left: 10px;
            border: 1px solid white;
            transition: 0.5s;
        }

        .join:hover {
            transition: 0.5s;
            transform: scale(1.1);
            cursor: pointer;
        }

        .logo {
            width: 183px;
            height: 39px;
            top: 33px;
            left: 43px;
            gap: 0px;
            position: relative;
        }
    </style>
</head>

<body>
    <img class="angel1" src="{{ url('assets/images/angel_1.svg') }}" alt="">
    <img class="angel2" src="{{ url('assets/images/angel_2.svg') }}" alt="">
    <img class="angel3" src="{{ url('assets/images/angel_3.svg') }}" alt="">
    <img class="logo" src="{{ url('assets/images/logo-dark.svg') }}" alt="">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3">
                        @if ($c->icon)
                            <img src="{{ asset('https://www.roznahub.com/admin/hub/' . $c->icon) }}" alt="">
                        @else
                            <img src="{{ url('logo.png') }}" alt="">
                        @endif
                    </div>
                    <div class="col-lg-9">
                        {{-- <div class="row m-0" style="width: 100%">
                    <div class="col-12"> --}}
                        <h3>{{ $c->name }} > Page No. {{ $c->indexing }}</h3>

                        {{-- <div class="date">Due Date: </div> --}}
                        <div class="created mt-2">Created By: &nbsp;
                            @if ($c->profile)
                                <img src="{{ asset($c->profile) }}" alt="">
                            @else
                                <img src="https://roznahub.com/images/profile/download.png" alt="">
                            @endif
                            <font color="black"> {{ $c->user }}</font>
                        </div>
                        {{-- </div>
                </div> --}}
                        <div style="display: flex; justify-content: end; width: 100%" id="joins">
                            @if (isset(request()->guest) && request()->guest == $uid)
                                Joined! Wait for the teacher to start the activity
                            @else
                                @if ($c->status == 0)
                                    @if ($uid == '')
                                        <form action="/live_activity_save" method="post" style="width: 100%">
                                            @csrf
                                            <div style="display: flex; justify-content: end; width: 100%">
                                                <input type="hidden" name="id" value="{{ request()->id }}">
                                                <input type="text" class="form-control" name="name" required
                                                    id="name" placeholder="Enter your name">
                                                <button class="join">Join Live</button>
                                            </div>
                                        </form>
                                    @else
                                        <button class="join" id="join">Join Live</button>
                                    @endif
                                @else
                                    You can’t join
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Optional JavaScript -->
            <!-- jQuery first, then Popper.js, then Bootstrap JS -->
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
                integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
            </script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
                integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
            </script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
                integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
            </script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
                integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
                crossorigin="anonymous" referrerpolicy="no-referrer"></script>
            <script>
                $(document).on('click', '#join', function() {
                    $.ajax({
                        url: '/live_activity_join',
                        method: 'post',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: 0,
                            id: '{{ request()->id }}'
                        },
                        success: function(d) {
                            //$('#joins').attr('disabled', true);
                            $('#joins').text(d);
                        }
                    });
                });

                function checkStatus() {
                    $.ajax({
                        url: '/live_activity_join',
                        method: 'post',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: 1,
                            id: '{{ request()->id }}'
                        },
                        success: function(d) {
                            if (d == 1) {
                                if ('{{ env('APP_ENV') }}' == 'local') {
                                    window.location =
                                        'http://192.168.29.191:5000/elevate_live_view?id=1&lid={{ request()->id }}&uid={{ $uid }}';
                                } else {
                                    window.location =
                                        'https://new.roznahub.com/elevate_live_view?id=6&lid={{ request()->id }}&uid={{ $uid }}';
                                }
                            }
                        }
                    });
                }
                const interval = setInterval(function() {
                    checkStatus();
                }, 1500);
            </script>
</body>

</html>
