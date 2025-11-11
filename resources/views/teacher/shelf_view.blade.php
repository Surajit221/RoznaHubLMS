<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Rozna Book</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>
        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }

        iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        a {
            position: absolute;
            z-index: 999;
            top: 0;
            left: 0;
        }
    </style>
    <style>
        .overlay {
            position: fixed;
            /* Fixed position to cover the whole viewport */
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            /* Transparent black color */
            z-index: 9999;
            /* Ensure the overlay is on top of other content */
            display: flex;
            justify-content: center;
            align-items: center;
            animation: none;
        }

        /* Style for the content inside the overlay */
        .overlay-content {
            text-align: center;
            color: white;
        }

        .auth_sel {
            text-align: center;
        }

        @keyframes shake {
            0% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-10px);
            }

            20%,
            40%,
            60%,
            80%,
            100% {
                transform: translateX(10px);
            }
        }

        /* Apply shake animation when overlay has the shake class */
        .shake {
            animation: shake 0.5s ease-in-out;
        }
    </style>
</head>

<body>

    <a href="/teacher/rozna_shelf">
        <button type="button" class="btn btn-danger"><i class="fa fa-arrow-left" aria-hidden="true"></i></button></a>
    <iframe src="https://www.roznahub.com/teacher/view2.php?id={{ request()->id }}" title="description"></iframe>

    <div class="overlay" id="overlay" @if (Session::has('has_key')) style="display: none" @endif>
        <div class="overlay-content">
            <h2>{{ Auth::user()->name }}</h2>
            <img class="mb-3" id="passcode_img" src="{{ env('LOCK_IMG') }}" alt="" width="80">
            <p>Need Access Key</p>
            <input type="text" name="passcode" id="auth_passcode" class="form-control" placeholder="Enter access key"
                style="text-align: center">
            <span class="badge rounded-pill text-bg-danger mt-2" id="auth_msg"></span>
            <br>
            <button type="button" id="auth_sub" class="btn btn-primary mt-2">Submit</button>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).on('keypress', '#auth_passcode', function(e) {
        if (e.keyCode == 13) {
            var pin = $(this).val();
            checkKey(pin);
        }
    });

    $(document).on('click', '#auth_sub', function(e) {
        var pin = $('#auth_passcode').val();
        if(pin != ''){
            checkKey(pin);
        }else{
            $('#auth_msg').text('Enter access key');
        }
    });

    function checkKey(pin) {
        $('#overlay').removeClass('shake');
        $('#auth_msg').text('');
        var pass = 0;
        var timerInt
        $.ajax({
            url: '/elevate_Key_check',
            method: 'post',
            data: {
                _token: '{{ csrf_token() }}',
                id: '{{ Auth::user()->id }}',
                pin: pin
            },
            dataType: 'json',
            success: function(res) {
                pass = res.pass;
                console.log("Res " + pass);
                $('#auth_msg').text(res.msg);
                if (pass == 0) {
                    $('#overlay').addClass('shake');
                } else {
                    $('#auth_passcode').val('');
                    $('#passcode_img').attr('src', '{{ env('UNLOCK_IMG') }}');
                    timerInt = setInterval(function() {
                        $('#overlay').css('display', 'none');
                        clearTimeout(timerInt);
                    }, 1000);
                }
            },
            error: function() {
                pass = 0;
            }

        });

        return pass;
    }
</script>

</body>

</html>
