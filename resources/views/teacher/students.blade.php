@extends('teacher.layout.teacher')
@section('main-content')
    <style>
        .invalid {
            border: 1px solid #f00;
        }

        .input-email-sent {
            display: none;
        }

        .invalid-message {
            color: #f00;
            font-weight: 600
        }

        .active {
            z-index: 0;
        }

        #search_spinner {
            position: absolute;
            top: 10px;
            right: 10px;
            display: none;
        }

        .validation-error-alert {
            display: none;
        }
    </style>
    <div class="full_page_overlay">
        <div class="spinner-border text-dark" style="width: 3rem; height: 3rem;" role="status"><span
                class="visually-hidden">Loading...</span></div>
    </div>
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
    <div class="main-content">
        <!-- Hero banner start -->
        <section class="hero-banner mycourses-search-area student-page-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xxl-4 col-xl-4 col-md-4 col-sm-12">
                        <div class=" search-box-area">
                            <input type="text" id="student_search" class="mycourses-search-box"
                                placeholder="Search student here" autocomplete="off">
                            <span class="search-icon"><img
                                    src="{{ URL::asset('assets/images/create-cource/search-icon.svg') }}"
                                    alt=""></span>
                            <div id="search_spinner" class="spinner-border text-dark" role="status"><span
                                    class="visually-hidden">Loading...</span></div>
                        </div>
                    </div>
                    <div class=" d-flex justify-content-end custom-flex col-xxl-8 col-xl-8 col-md-8 col-sm-12">
                        <div class="select-courses-here">
                            <select class="assignment-list-search quizz-search-input courses" id="courses">
                                <option value="">--select course--</option>
                                @foreach ($courses as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        &nbsp;&nbsp;&nbsp;
                        <a href="javascript:void(0)" class="new-course-btn add-new-student-btn" id="addNewStudent"><span
                                class="new-course-add student-plus"><img
                                    src="{{ URL::asset('assets/images/create-cource/plus-icon.svg') }}"
                                    alt=""></span>Add New Student </a>
                        <a href="javascript:void(0)" class="course-collection-btn bulk-reg-btn" id="bulkRegbtn"><span
                                class="bulk-reg-icon"><img
                                    src="{{ URL::asset('assets/images/create-cource/bulk-reg-icon.svg') }}"
                                    alt=""></span>Bulk Registration</a>
                    </div>
                </div>
                <div class="student-data-table">
                    @include('teacher.student_record')
                </div>
            </div>
        </section>
        <!-- Hero banner end -->

    </div>

    <!-- ===================================================== -->
    <!-- =============student add section start=============== -->
    <!-- ===================================================== -->
    <div class="attendance-add-day-week-area">
        <div class="day-and-week-area add-new-student-area">
            <form id="save_std" method="post" enctype="multipart/form-data">
                <div class="day-and-week-header add-new-student-header">
                    <div class="day-and-week-header-left">
                        <span class="addday-cross-area" id="adddayCross"><img
                                src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                        <span>Add New Student</span>
                    </div>
                    <div class="day-and-week-header-right">
                        <button type="submit" class="save-btn newstudent-save" id="save_btn">Save</button>
                    </div>
                </div>
                <div class="new-student-details-area">
                    @csrf
                    <label for="">Enter First Name</label> <br>
                    <input type="text" name="first_name" placeholder="Enter your first name" id="first_name"
                        autocomplete="off" class="input-element newstudent-input first_name_error" required>
                    <span class="invalid-message first_name_error_message"></span>
                    <br> <br>
                    <label for="">Enter Last Name</label> <br>
                    <input type="text" name="last_name" placeholder="Enter your last name" id="last_name"
                        autocomplete="off" class="input-element newstudent-input last_name_error" required>
                    <span class="invalid-message last_name_error_message"></span>
                    <br><br>
                    <div class="new-student-email-input-area">
                        <label for="">Enter Email</label> <br>
                        <input type="email" name="student_email" placeholder="Enter your email" id="email"
                            autocomplete="off" class="input-element newstudent-input student_email_error" required>
                        <div class="input-email-sent"><img
                                src="{{ URL::asset('assets/images/student-page/thik-mark.svg') }}" alt=""> Sent
                        </div>
                        <span class="invalid-message student_email_error_message"></span>
                    </div>
                    <br><br>
                    <label for="">Choose Profile Picture (Optional)</label> <br>
                    <input type="file" name="student_image" accept="image/*" placeholder="Choose File"
                        id="student_image" class="newstudent-input">
                    <span class="invalid-message student_image_error_message"></span>
                    <br><br>
                    <label for="">Enter Password</label> <br>
                    <input type="password" name="password" placeholder="Enter your password" id="password"
                        class="input-element newstudent-input password_error" required>
                    <span class="invalid-message password_error_message"></span>
                    <br><br>
                    <label for="">Confirm Password</label> <br>
                    <input type="password" name="confirm_password" placeholder="Enter confirm password"
                        id="confirm_password" class="input-element newstudent-input confirm_password_error" required>
                    <span class="invalid-message confirm_password_error_message"></span>
                </div>
            </form>
        </div>
    </div>
    <!-- ===================================================== -->
    <!-- =============student add section start=============== -->
    <!-- ===================================================== -->



    <!-- ===================================================== -->
    <!-- =============student edit section start=============== -->
    <!-- ===================================================== -->
    <div class="attendance-edit-day-week-area">
        <div class="day-edit-and-week-area edit-new-student-area">
            <form id="update_std" method="post" enctype="multipart/form-data">
                @csrf
                <div class="day-and-week-header edit-new-student-header">
                    <div class="day-edit-and-week-header-left">
                        <span class="editday-cross-area" id="editdayCross"><img
                                src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                        <span>Edit New Student</span>
                    </div>
                    <div class="day-edit-and-week-header-right">
                        <button type="submit" class="save-btn newstudent-save" id="update_btn">Update</button>
                    </div>
                </div>
                <div class="new-student-details-area">
                    <input type="hidden" name="id" id="student_id">
                    <input type="hidden" id="current_page">
                    <label for="">Enter Full Name</label> <br>
                    <input type="text" name="update_full_name" placeholder="Enter your first name" id="update_full_name" autocomplete="off"
                        class="input-element newstudent-input full_name_error" required>
                    <span class="invalid-message update_full_name_error_message"></span>
                    <br><br>
                    <div class="new-student-email-input-area">
                        <label for="">Enter Email (Readonly)</label> <br>
                        <input type="email" name="update_student_email" placeholder="Enter your email" id="update_email" autocomplete="off"
                            class="input-element newstudent-input student_email_error" required readonly>
                        <div class="input-email-sent"><img
                                src="{{ URL::asset('assets/images/student-page/thik-mark.svg') }}" alt=""> Sent
                        </div>
                        <span class="invalid-message update_student_email_error_message"></span>
                    </div>
                    <br><br>
                    <label for="">Choose Profile Picture (Optional)</label> <br>
                    <input type="file" name="update_student_image" accept="image/*" placeholder="Choose File" id="update_student_image" class="newstudent-input">
                    <span class="invalid-message update_student_image_error_message"></span>
                    <br><br>
                    <label for="">Enter Password</label> <br>
                    <input type="password" name="password" placeholder="Enter your password" id="update_password"
                        class="input-element newstudent-input update_password_error">
                    <span class="invalid-message update_password_error_message"></span>
                    <br><br>
                    <label for="">Confirm Password</label> <br>
                    <input type="password" name="update_confirm_password" placeholder="Enter confirm password" id="update_confirm_password"
                        class="input-element newstudent-input update_confirm_password_error">
                    <span class="invalid-message update_confirm_password_error_message"></span>
                </div>
            </form>
        </div>
    </div>
    <!-- ===================================================== -->
    <!-- =============student edit section start=============== -->
    <!-- ===================================================== -->
    <div class="delete-pop-up">
        <div class="delete-sure-popup">
            <div class="delete-sure-popup-content-area">
                <div class="main-delete-icon">
                    <img src="{{ URL::asset('assets/images/student-page/red-delete-icon.png') }}" alt="">
                </div>
                <h1>Delete Article</h1>
                <input type="hidden" id="confirmDeleteId">
                <h2>Are you sure you want to delete this student ?</h2>
                <div class="delete-sure-btn-area">
                    <button id="deleteCancel" onclick="deleteCancel()">Cancel</button>
                    <button id="deleteConfirm" onclick="deleteConfirm()">Delete</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================ -->
    <!-- =============bulk registration section start=============== -->
    <!-- ============================================================ -->
    <div class="bulk-ragistration-full-area">
        <div class="bulk-ragistration-main-area">
            <div class="day-and-week-header add-new-student-header">
                <div class="day-and-week-header-left">
                    <span class="addday-cross-area" id="bulkRegCross"><img
                            src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                    <span>Bulk Registration</span>
                </div>
                <div class="day-and-week-header-right">
                    <buttton class="save-btn " id="upload_btn">Upload</buttton>
                </div>
            </div>
            <div class="validation-error-alert alert alert-danger alert-dismissible fade show" role="alert">

                <div id="validation_error"></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="new-student-details-area bulk-ragistration-details">
                <label for="">Choose File (Only Excel file accepted)</label> <br>
                <input type="file" placeholder="Choose File " class="newstudent-input" id="upload_student_file">
                <span class="invalid-message upload_student_file_error_message"></span>
                <span class="bulk-ragistration-file-download-header">
                    Download Sample File it's easy in bulk registration
                </span>
                <a href="/teacher/std_sample_download" download>
                    <button class="downloadbtn">
                        <img src="{{ URL::asset('assets/images/student-page/download-icon.svg') }}" alt="">
                        Download Smaple File
                    </button>
                </a>
            </div>
        </div>
    </div>
    <!-- ============================================================ -->
    <!-- =============bulk registration section start=============== -->
    <!-- ============================================================ -->
@endsection

@section('script')
    <script>
        function delete_row(id) {
            $('#confirmDeleteId').val(id);
            $(".delete-pop-up").fadeIn();
        }

        function deleteCancel() {
            $(".delete-pop-up").fadeOut();
        }
        $(function() {
            /*
            //delete sure popup massages
            $(".delete-it").click(function(){
                $('#confirmDeleteId').val(this.id);
                $(".delete-pop-up").fadeIn();
            });
            $("#deleteCancel").click(function(){
                $(".delete-pop-up").fadeOut();
            });

            //delete sure popup massages
            $(".deletit").click(function(){
                $(".ddelete-pop-up").fadeIn();
            });
            $("#deleteCancel").click(function(){
                $(".delete-pop-up").fadeOut();
            });
            $("#deleteConfirm").click(function(){
                $(".delete-pop-up").fadeOut();
            });
            */
        })

        // $(function(){
        //     let current_page = $('.pagination li.active span').html();
        // })

        $(document).on('click', '.pagination li a', function(event) {
            event.preventDefault();

            var page = $(this).attr('href').split('page=')[1];
            // var page = $(this).attr('href');
            // alert(page);
            fetch_data(page);
        })

        $(document).on('keyup', '#student_search', function() {
            var query = $(this).val();
            fetch_data2(1, query);
        })

        function fetch_data(page) {
            // alert(page);
            var query = $('#student_search').val();
            $('.full_page_overlay').css('display', 'block');
            $.ajax({
                url: '/teacher/students?page=' + page + '&query=' + query,
                success: function(data) {
                    $('.student-data-table').html(data);
                    $('.full_page_overlay').css('display', 'none');
                }
            })
        }

        function fetch_data2(page, query) {
            // alert(page);
            $('#search_spinner').css('display', 'block');
            $.ajax({
                url: '/teacher/students?page=' + page + '&query=' + query,
                success: function(data) {
                    $('.student-data-table').html(data);
                    $('#search_spinner').css('display', 'none');
                }
            })
        }

        $("#save_std").submit(function(e) {

            e.preventDefault(); // avoid to execute the actual submit of the form.
            $('#save_btn').html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            )
            var formData = new FormData(this);
            //var actionUrl = form.attr('action');

            $.ajax({
                url: '/teacher/saved_student',
                method: 'POST',
                data: formData, // Pass the FormData object
                processData: false, // Prevent jQuery from automatically transforming the data into a query string
                contentType: false, // Tell jQuery not to set contentType
                success: function(response) {
                    if ($.isEmptyObject(response.error)) {
                        $.toast({
                            heading: 'Success',
                            text: '<span style="font-size:14px">Add new student successfully.</span>',
                            icon: 'success',
                            bgColor: '#12AF1E',
                            // hideAfter : false,
                            hideAfter: 5000,
                            stack: 15,
                            textColor: '#fff',
                            textAlign: 'left',
                            position: 'top-right'
                        });

                        $('.day-and-week-area').animate({
                            "right": "-100%"
                        }, 300, function() {
                            $(this).hide();
                        });
                        $('.attendance-add-day-week-area').fadeOut();

                        location.reload();
                        //$('.student-data-table').html(response);

                    } else {
                        printErrorMsg(response.error);
                    }
                },
                complete: function() {
                    $('#save_btn').html('Save');
                }
            });

        });

        $("#update_std").submit(function(e) {

            e.preventDefault(); // avoid to execute the actual submit of the form.
            $('#update_btn').html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            )
            var formData = new FormData(this);
            //var actionUrl = form.attr('action');

            $.ajax({
                url: '/teacher/update_student',
                method: 'POST',
                data: formData, // Pass the FormData object
                processData: false, // Prevent jQuery from automatically transforming the data into a query string
                contentType: false, // Tell jQuery not to set contentType
                success: function(response) {
                    if ($.isEmptyObject(response.error)) {
                        $.toast({
                            heading: 'Success',
                            text: '<span style="font-size:14px">Student update successfully.</span>',
                            icon: 'success',
                            bgColor: '#12AF1E',
                            // hideAfter : false,
                            hideAfter: 5000,
                            stack: 15,
                            textColor: '#fff',
                            textAlign: 'left',
                            position: 'top-right'
                        });

                        $('.day-and-week-area').animate({
                            "right": "-100%"
                        }, 300, function() {
                            $(this).hide();
                        });
                        $('.attendance-add-day-week-area').fadeOut();

                        location.reload();
                        //$('.student-data-table').html(response);

                    } else {
                        printErrorMsg(response.error);
                    }
                },
                complete: function() {
                    $('#update_btn').html('Save');
                }
            });

        });

        // $(document).on('click', '#save_btns', function() {

        //     $(this).html(
        //         '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
        //     )

        //     let first_name = $('#first_name').val();
        //     let last_name = $('#last_name').val();
        //     let student_email = $('#email').val();
        //     let student_image = document.getElementById('student_image').files[0];
        //     let password = $('#password').val();
        //     let confirm_password = $('#confirm_password').val();
        //     let csrf_token = $('input[name="_token"]').val();

        //     var form_data = new FormData();
        //     form_data.append("first_name", first_name);
        //     form_data.append("last_name", last_name);
        //     form_data.append("student_email", student_email);
        //     form_data.append("student_image", student_image);
        //     form_data.append("password", password);
        //     form_data.append("confirm_password", confirm_password);
        //     form_data.append('_token', csrf_token);

        //     $.ajax({
        //         url: "{{ url('teacher/saved_student') }}",
        //         type: "POST",
        //         // dataType : 'json',
        //         processData: false,
        //         contentType: false,
        //         data: form_data,
        //         success: function(response) {
        //             // console.log(response);

        //             $('.input-email-sent').css('display', 'none');
        //             $('.input-element').removeClass('invalid');
        //             $('.invalid-message').html('');
        //             if ($.isEmptyObject(response.error)) {
        //                 $.toast({
        //                     heading: 'Success',
        //                     text: '<span style="font-size:14px">Your data seved successfully.</span>',
        //                     icon: 'success',
        //                     bgColor: '#12AF1E',
        //                     // hideAfter : false,
        //                     hideAfter: 5000,
        //                     stack: 15,
        //                     textColor: '#fff',
        //                     textAlign: 'left',
        //                     position: 'top-right'
        //                 });

        //                 $('.day-and-week-area').animate({
        //                     "right": "-100%"
        //                 }, 300, function() {
        //                     $(this).hide();
        //                 });
        //                 $('.attendance-add-day-week-area').fadeOut();

        //                 $('.student-data-table').html(response);

        //             } else {
        //                 printErrorMsg(response.error);
        //             }


        //         },
        //         complete: function() {
        //             $('#save_btn').html('Save');
        //         }
        //     });
        // })

        function edit_student(id, name, email) {
            $('#student_id').val(id);
            $('#update_full_name').val(name);
            $('#update_email').val(email);
            $('.full_page_overlay').css('display', 'none');
            let current_page = $('.pagination li.active span').html();
            $('#current_page').val(current_page);
            $('.day-edit-and-week-area').css({
                "right": "-100%"
            }); // Reset to initial position
            $('.attendance-edit-day-week-area').fadeIn();

            // // Show .day-and-week-area as well
            $('.day-edit-and-week-area').show().animate({
                "right": "0"
            }, 300);

            // $('.full_page_overlay').css('display', 'block');

            // $.getJSON("{{ url('teacher/getStudent') }}/" + id, function(result) {
            //     var data = result.data;
            //     $('#student_id').val(data.id);
            //     $('#update_full_name').val(data.name);
            //     $('#update_email').val(data.email);
            //     $('.full_page_overlay').css('display', 'none');
            //     console.log(data);
            // });
        }

        $(document).on('click', '#deleteConfirm', function() {

            let id = $('#confirmDeleteId').val();
            $('.full_page_overlay').css('display', 'block');

            $.getJSON("{{ url('teacher/delete_student') }}/" + id, function(result) {
                $('.full_page_overlay').css('display', 'none');
                window.location = "{{ url('teacher/students') }}";
            });
            $(".delete-pop-up").fadeOut();
        })


        $(document).on('click', '#update_btns', function() {

            $(this).html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            )

            let current_page = $('#current_page').val();
            let student_id = $('#student_id').val();
            let update_full_name = $('#update_full_name').val();
            let update_email = $('#update_email').val();
            let update_student_image = document.getElementById('update_student_image').files[0];
            let update_password = $('#update_password').val();
            let update_confirm_password = $('#update_confirm_password').val();
            let csrf_token = $('input[name="_token"]').val();

            var form_data = new FormData();
            form_data.append("id", student_id);
            form_data.append("update_full_name", update_full_name);
            form_data.append("update_student_email", update_email);
            form_data.append("update_student_image", update_student_image);
            form_data.append("update_password", update_password);
            form_data.append("update_confirm_password", update_confirm_password);
            form_data.append('_token', csrf_token);

            $.ajax({
                url: "{{ url('teacher/update_student') }}",
                type: "POST",
                // dataType : 'json',
                processData: false,
                contentType: false,
                data: form_data,
                success: function(response) {
                    // console.log(response);

                    $('.input-email-sent').css('display', 'none');
                    $('.input-element').removeClass('invalid');
                    $('.invalid-message').html('');
                    if ($.isEmptyObject(response.error)) {
                        $.toast({
                            heading: 'Success',
                            text: '<span style="font-size:14px">Your data updated successfully.</span>',
                            icon: 'success',
                            bgColor: '#12AF1E',
                            // hideAfter : false,
                            hideAfter: 5000,
                            stack: 15,
                            textColor: '#fff',
                            textAlign: 'left',
                            position: 'top-right'
                        });

                        $('.day-edit-and-week-area').animate({
                            "right": "-100%"
                        }, 300, function() {
                            $(this).hide();
                        });
                        $('.attendance-edit-day-week-area').fadeOut();

                        $('.student-data-table').html(response);

                        fetch_data(current_page);
                    } else {
                        printErrorMsg(response.error);
                    }

                },
                complete: function() {
                    $('#update_btn').html('Save');
                }
            });
        })

        $(document).on('click', '#upload_btn', function() {

            $(this).html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            )

            let upload_student_file = document.getElementById('upload_student_file').files[0];
            let csrf_token = $('input[name="_token"]').val();

            var form_data = new FormData();
            form_data.append("upload_student_file", upload_student_file);
            form_data.append('_token', csrf_token);

            $.ajax({
                url: "{{ url('teacher/upload_student') }}",
                type: "POST",
                // dataType : 'json',
                processData: false,
                contentType: false,
                data: form_data,
                success: function(response) {
                    // console.log(response);

                    $('.invalid-message').html('');

                    if ($.isEmptyObject(response.error)) {
                        if ($.isEmptyObject(response.validation_error)) {
                            $.toast({
                                heading: 'Success',
                                text: '<span style="font-size:14px">Your data Uploaded successfully.</span>',
                                icon: 'success',
                                bgColor: '#12AF1E',
                                // hideAfter : false,
                                hideAfter: 5000,
                                stack: 15,
                                textColor: '#fff',
                                textAlign: 'left',
                                position: 'top-right'
                            });

                            $('.bulk-ragistration-main-area').animate({
                                "right": "-100%"
                            }, 300, function() {
                                $(this).hide();
                            });
                            $('.bulk-ragistration-full-area').fadeOut();

                            $('.student-data-table').html(response);

                        } else {
                            printErrorMsg2(response.validation_error);
                        }


                    } else {
                        printErrorMsg(response.error);
                    }


                },
                complete: function() {
                    $('#upload_btn').html('Upload');
                }
            });
        })


        function printErrorMsg(msg) {

            $.each(msg, function(key, value) {
                $('.' + key + '_error').addClass('invalid');
                // $.toast('Toast message to be shown');

                $('.' + key + '_error_message').html(value);
                if (key == 'student_image') {
                    $('.' + key + '_error_message').html(value[1]);
                }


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

        function printErrorMsg2(msg) {
            $('.validation-error-alert').css('display', 'block');
            let validation_error = "";
            $.each(msg, function(key, value) {
                validation_error += "<div>";
                validation_error += value.errors[0] + " Error at line : " + value.row;
                validation_error += "</div>";
                /*
                $('.'+key+'_error').addClass('invalid');
                // $.toast('Toast message to be shown');

                $('.'+key+'_error_message').html(value);
                if(key == 'student_image'){
                    $('.'+key+'_error_message').html(value[1]);
                }
                */

            })

            $('#validation_error').html(validation_error);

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

        $(document).on('click', '.student-invite-sent', function() {
            var std = $(this).data('id');
            var id = $('#courses').val();
            if (id == '') {
                alert('Please select your course');
            } else {
                $('#invite-' + std).text('Wait...');
                $.ajax({
                    url: '/email',
                    data: {
                        id: id,
                        std: std
                    },
                    success: function(d) {
                        console.log(d);
                        $('#invite-' + std).html(
                            '<img src="{{ URL::asset('assets/images/student-page/thik-mark.svg') }}" alt=""> Sent'
                        );
                    }
                });
            }
        });
    </script>
@endsection
