@extends('student.layout.student')
@section('main-content')
    <div class="main-content">
        <!-- Edit profile tab section start -->
        <section class="product-tab-wrapper edit-profile-tab-wrapper">
            {{-- <form>
                @csrf --}}
            {{-- <button class="btn btn-ternary edit-profile-btn" data-bs-toggle="modal"
                data-bs-target="#addProductModal">Save</button> --}}
            <ul class="nav nav-pills product-list-tab" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-profile-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                        aria-selected="true">Profile</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-change-password-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-change-password" type="button" role="tab"
                        aria-controls="pills-change-password" aria-selected="false">Change password</button>
                </li>
            </ul>
            <div class="tab-content product-list-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-profile" role="tabpanel"
                    aria-labelledby="pills-profile-tab" tabindex="0">
                    <div class="profile-content-wrapper">
                        <form action="/teacher/teacher_profile_update" method="post">
                            @csrf
                            <input type="hidden" id="profile_data" name="profile">
                            <input type="hidden" id="cover_data" name="cover">
                            <div class="row">
                                <div class="col-xl-5 col-lg-6 col-md-8 col-sm-10">
                                    <div class="inputwi-wrapper">
                                        <label class="form-label">Full Name</label>
                                        <div class="input-container">
                                            <input type="text" class="form-control input-element full_name_input_error"
                                                id="full_name" name="name" value="{{ $user->name }}">
                                        </div>
                                        <p class="full_name_error_message error-msg"></p>
                                    </div>
                                    <div class="inputwi-wrapper">
                                        <label class="form-label">Phone Number</label>
                                        <div class="input-container">
                                            <input type="text" id="phone" value="{{ $user->phone }}"
                                                class="form-control" name="phone" placeholder="Enter Your Number">
                                        </div>
                                    </div>
                                    <div class="inputwi-wrapper">
                                        <label class="form-label">Email ID (not
                                            editable)</label>
                                        <div class="input-container">
                                            <input type="email" id="email" value="{{ $user->email }}"
                                                class="form-control" readonly disabled placeholder="testuser@gmail.com">
                                        </div>
                                    </div>
                                    <div class="inputwi-wrapper">
                                        <label class="form-label">Gender</label>
                                        <div class="input-container">
                                            <select name="gender" class="form-control" required>
                                                <option value="">--select--</option>
                                                <option value="M" @if ($user->gender == 'M')
                                                    selected
                                                @endif>Male</option>
                                                <option value="F" @if ($user->gender == 'F')
                                                    selected
                                                @endif>Female</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="inputwi-wrapper">
                                        <label class="form-label">Enter BIO</label>
                                        <div class="input-container">
                                            <textarea class="form-control bio-textarea" name="bio" id="exampleFormControlTextarea1" rows="5"
                                                placeholder="Description">{{ $user->about }}</textarea>
                                            <p class="bio-text-info"><span id="bio_words_show">0</span> Words</p>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-xl-4 offset-xl-2 col-lg-6">
                                    <div class="form-right">
                                        <div class="upload-btn-wrapper uplaod-img">
                                            <span class="icon-box">
                                                <img id="profile_pic"
                                                    src="{{ URL::asset('assets/images/camera-icon.svg') }}" alt="Upload">
                                            </span>
                                            <span class="upload-btn-name">Upload Image</span>
                                            {{-- <input type="file" id="profile_image" name="myfile" /> --}}
                                            <p class="profile_image_error_message error-msg"></p>
                                        </div>
                                        <div class="upload-btn-wrapper uplaod-back">
                                            <span class="icon-box">
                                                <img id="background_image"
                                                    src="{{ URL::asset('assets/images/camera-icon.svg') }}" alt="Upload">
                                            </span>
                                            <span class="upload-btn-name">Background
                                                Image</span>
                                            {{-- <input type="file" name="myfile" id="background_image" /> --}}
                                            <p class="background_image_error_message error-msg"></p>
                                        </div>
                                    </div>
                                    <button class="btn btn-ternary" type="submit">Save</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-change-password" role="tabpanel"
                    aria-labelledby="pills-change-password-tab" tabindex="0">
                    <div class="change-password-content-wrapper">
                        <div class="row">
                            <div class="col-xl-5 col-lg-6 col-md-8">
                                <form action="/teacher/password_update" method="post">
                                    @csrf
                                    <div>
                                        <div class="inputwi-wrapper">
                                            <label class="form-label">Current Password</label>
                                            <div class="input-container">
                                                <input type="password"
                                                    class="form-control input-element current_password_input_error"
                                                    name="curr_pass" id="current_password">
                                            </div>
                                            <!--class=" error-input"-->
                                            <!--<p class="error-msg">Sorry..! this password doesn't-->
                                            <!--    match with your current password</p>-->
                                            <p class="current_password_error_message error-msg"></p>
                                        </div>
                                        <div class="inputwi-wrapper">
                                            <label class="form-label">New Password</label>
                                            <div class="input-container">
                                                <input type="password" class="form-control" name="pass"
                                                    id="new_password">
                                            </div>
                                        </div>
                                        <div class="inputwi-wrapper">
                                            <label class="form-label">Confirm Password</label>
                                            <div class="input-container">
                                                <input type="password" id="confirm_password"
                                                    class="form-control confirm_password_input_error" name="cpass">
                                            </div>
                                            <p class="confirm_password_error_message error-msg"></p>
                                        </div>
                                        <button class="btn btn-ternary" type="submit">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- </form> --}}
        </section>
        <!-- Edit profile tab section end -->
    </div>
@endsection

@section('script')
    <script>
        @if (\Session::has('success'))
            // alert("{{ \Session::get('success') }}")
            $.toast({
                heading: 'Success',
                text: "<span style='font-size:14px'>{{ \Session::get('success') }}</span>",
                icon: 'success',
                bgColor: '#12AF1E',
                // hideAfter : false,
                hideAfter: 2000,
                stack: 20,
                textColor: '#fff',
                textAlign: 'left',
                position: 'top-right'
            });
        @endif

        @if (\Session::has('error'))
            // alert("{{ \Session::get('success') }}")
            $.toast({
                heading: 'Error',
                text: "<span style='font-size:14px'>{{ \Session::get('error') }}</span>",
                icon: 'error',
                // bgColor: '#12AF1E',
                // hideAfter : false,
                hideAfter: 2000,
                stack: 20,
                textColor: '#fff',
                textAlign: 'left',
                position: 'top-right'
            });
        @endif

        $(function() {
            let text = document.getElementById("exampleFormControlTextarea1").value;

            // Initialize the word counter
            let numWords = 0;
            if (text.length > 0) {
                // Loop through the text
                // and count spaces in it
                for (let i = 0; i < text.length; i++) {
                    let currentCharacter = text[i];

                    // Check if the character is a space
                    if (currentCharacter == " ") {
                        numWords += 1;
                    }
                }

                // Add 1 to make the count equal to
                // the number of words
                // (count of words = count of spaces + 1)
                numWords += 1;
            }


            // Display it as output
            document.getElementById("bio_words_show")
                .innerHTML = numWords;
        })

        $(document).on('input', '#exampleFormControlTextarea1', function() {

            let text = document.getElementById("exampleFormControlTextarea1").value;

            // Initialize the word counter
            let numWords = 0;
            if (text.length > 0) {
                // Loop through the text
                // and count spaces in it
                for (let i = 0; i < text.length; i++) {
                    let currentCharacter = text[i];

                    // Check if the character is a space
                    if (currentCharacter == " ") {
                        numWords += 1;
                    }
                }

                // Add 1 to make the count equal to
                // the number of words
                // (count of words = count of spaces + 1)
                numWords += 1;
            }


            // Display it as output
            document.getElementById("bio_words_show")
                .innerHTML = numWords;
        })

        $(document).on('click', '.edit-profile-btn', function(e) {
            e.preventDefault();

            $(this).html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            )

            let full_name = $('#full_name').val();
            let phone = $('#phone').val();
            let email = $('#email').val();
            let bio = $('#exampleFormControlTextarea1').val();
            let profile_image = document.getElementById('profile_image').files[0];
            let background_image = document.getElementById('background_image').files[0];
            let csrf_token = $('input[name="_token"]').val();

            let current_password = $('#current_password').val();
            let new_password = $('#new_password').val();
            let confirm_password = $('#confirm_password').val();

            var form_data = new FormData();

            form_data.append("full_name", full_name);
            form_data.append("phone", phone);
            form_data.append("email", email);
            form_data.append("bio", bio);
            form_data.append("current_password", current_password);
            form_data.append("new_password", new_password);
            form_data.append("confirm_password", confirm_password);

            form_data.append("profile_image", profile_image);
            form_data.append("background_image", background_image);
            form_data.append('_token', csrf_token);

            $.ajax({
                url: "{{ url('teacher/edit_profile_save') }}",
                type: "POST",
                dataType: 'json',
                processData: false,
                contentType: false,
                data: form_data,
                success: function(response) {
                    console.log(response);

                    $('.input-element').removeClass('error-input');
                    $('.error-msg').html('');
                    if ($.isEmptyObject(response.error)) {
                        $.toast({
                            heading: 'Success',
                            text: '<span style="font-size:14px">' + response.success +
                                '</span>',
                            icon: 'success',
                            bgColor: '#12AF1E',
                            // hideAfter : false,
                            hideAfter: 2000,
                            stack: 15,
                            textColor: '#fff',
                            textAlign: 'left',
                            position: 'top-right'
                        });

                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        printErrorMsg(response.error);
                    }


                },
                complete: function() {
                    $('.edit-profile-btn').html('Save');
                }
            });


        })

        function printErrorMsg(msg) {

            $.each(msg, function(key, value) {
                $('.' + value.key + '_input_error').addClass('error-input');
                // $.toast('Toast message to be shown');

                $('.' + value.key + '_error_message').html(value.message);
                // if(key == 'course_image1'){
                //     $('.'+key+'_error_message').html(value[1]);
                // }


            })

            $.toast({
                heading: 'Validation Error',
                text: '<span style="font-size:14px">Please fix the following error.</span>',
                icon: 'error',
                bgColor: '#C32F0F',
                // hideAfter : false,
                hideAfter: 5000,
                stack: 15,
                textColor: '#fff',
                textAlign: 'left',
                position: 'top-right'
            });
        }

        var background = false;
        $(document).on('click', '.uplaod-img', function() {
            background = false;
            $('#singel_file').click();
        });
        $(document).on('click', '.uplaod-back', function() {
            background = true;
            $('#singel_file').click();
        });

        $(document).on('submit', '#attach_img_form', function(e) {
            e.preventDefault();
            //$('.course_submit').attr('disabled', 'disabled');
            var formData = new FormData(this);
            $.ajax({
                url: '/file_upload',
                method: 'post',
                data: formData,
                async: false,
                cache: false,
                contentType: false,
                enctype: 'multipart/form-data',
                processData: false,
                success: function(res) {
                    console.log(res);
                    if (background) {
                        $('#background_image').attr('src', '{{ env('APP_URL') }}' + res);
                        $('#cover_data').val('{{ env('APP_URL') }}' + res);
                    } else {
                        $('#profile_data').val('{{ env('APP_URL') }}' + res);
                        $('#profile_pic').attr('src', '{{ env('APP_URL') }}' + res);
                    }
                }
            });
        });
    </script>
@endsection
