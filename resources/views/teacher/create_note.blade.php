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
    <link rel="stylesheet" href="{{ URL::asset('assets/css/addcourses.css') }}">
    <link href="
    https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.css
    " rel="stylesheet">
    <style>
        .text-area {
            outline:none;
        }

        .text-area[placeholder]:empty:before {
            content: attr(placeholder);
        }

        .text-area[placeholder]:empty:focus:before {
            content: "";
        }
        .text-area a{
            cursor: pointer;
            text-decoration: underline;
        }

        #description-background-color {
            -webkit-appearance: none;
            padding: 0;
            border: none;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            margin-right:5px;
        }
        #description-background-color::-webkit-color-swatch {
            border: none;
            border-radius: 50%;
            padding: 0;
        }
        #description-background-color::-webkit-color-swatch-wrapper {
            border: none;
            border-radius: 50%;
            padding: 0;
        }
        #todo_list{
            margin-top: 20px;
        }
        #todo_list label{
            font-weight: 600;
        }
        #todo_list .todo_label_input{
            font-weight: 600;
            font-size: 17px;
        }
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
                                        <a href="{{url('teacher/my_notes')}}" class="list-link active">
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
                                        <button class="back-arrow">
                                            <a href="{{ url('teacher/my_notes') }}">
                                            <img class="arrow" src="{{ URL::asset('assets/images/Notes/icons/left-arrow.svg') }}" alt="Arrow">
                                            </a>
                                        </button>
                                    </div>
                                </div>
                                <div class="header-right">
                                    <button class="notifivation-btn btn menu-btn">
                                        <img src="{{ URL::asset('assets/images/menu.svg') }}" alt="notification" />
                                    </button>
                                    <button class="save-button" id="save_note">
                                        Save
                                    </button>
                                </div>
                            </div>
                            <div class="main-content">
                                <!-- ========================== notepad Section Start====================== -->
                                <div class="notepad-header-section">
                                    <div class="left-header-area">
                                        <button class="description-button">
                                            <!-- <span class="description-color"></span> -->
                                            <input type="color" name="" value="#EDDBFF" id="description-background-color">
                                            <label for="description-background-color" style="cursor:pointer"><span class="btn-text">Change Color</span></label>
                                        </button>
                                        <button class="icon-button" onclick="create_todo_list()">
                                            <img class="icon-image" src="{{ URL::asset('assets/images/Notes/icons/note.svg') }}" alt="note">
                                        </button>
                                        <button class="icon-button" onclick="show_assign_modal()">
                                            <img class="icon-image" src="{{ URL::asset('assets/images/Notes/icons/user-add.svg') }}" alt="note">
                                        </button>
                                        <button class="icon-button">
                                            <img class="icon-image" src="{{ URL::asset('assets/images/Notes/icons/ic_baseline-share.svg') }}" alt="note">
                                        </button>
                                    </div>
                                    <div class="right-header-area">
                                        <div class="right-header-item">
                                            <button class="edit-button">
                                                <img class="edit-icon" src="{{ URL::asset('assets/images/Notes/icons/01.svg') }}" alt="Icon">
                                            </button>
                                            <button class="edit-button">
                                                <img class="edit-icon" src="{{ URL::asset('assets/images/Notes/icons/eraser.svg') }}" alt="Icon">
                                            </button>
                                        </div> <!-- Item End-->
                                        <!-- Line break -->
                                        <div class="line">
                                            <img class="line-icon" src="{{ URL::asset('assets/images/Notes/icons/line.svg') }}" alt="|">
                                        </div><!-- /// End Line break -->
                                        <div class="right-header-item">
                                            <button id="000000" onclick="formatDoc('foreColor', '#000000')" class="color-plate black active-color"></button>
                                            <button id="87CEEB" onclick="formatDoc('foreColor', '#87CEEB')" class="color-plate skyblue"></button>
                                            <button id="FF0000" onclick="formatDoc('foreColor', '#FF0000')" class="color-plate red"></button>
                                            <button id="008000" onclick="formatDoc('foreColor', '#008000')" class="color-plate green"></button>
                                            <!-- <button class="color-plate" id="color-plus-button"><img class="color-plus" src="{{ URL::asset('assets/images/Notes/icons/plus-02.svg') }}" alt="+"></button> -->
                                            <div class="custom-pen-color" style="position:relative">
                                                <label for="custom-pen-color" style="cursor:pointer"><img class="color-plus" src="{{ URL::asset('assets/images/Notes/icons/plus-02.svg') }}" alt="+"></label>
                                                <input type="color" name="" style="display:none " id="custom-pen-color">
                                            </div>
                                        </div> <!-- Item End-->
                                        <!-- Line break -->
                                        <div class="line">
                                            <img class="line-icon" src="{{ URL::asset('assets/images/Notes/icons/line.svg') }}" alt="|">
                                        </div><!-- /// End Line break -->
                                        <div class="right-header-item">
                                            <button class="text-style" onclick="formatDoc('bold')">
                                                <img class="style-icon" src="{{ URL::asset('assets/images/Notes/icons/bold.svg') }}" alt="Icon">
                                            </button>
                                            <button class="text-style" onclick="formatDoc('italic')">
                                                <img class="style-icon" src="{{ URL::asset('assets/images/Notes/icons/italic.svg') }}" alt="Icon">
                                            </button>
                                            <button class="text-style" onclick="addLink()">
                                                <img class="style-icon" src="{{ URL::asset('assets/images/Notes/icons/link.svg') }}" alt="Icon">
                                            </button>
                                            <button class="text-style" onclick="formatDoc('insertUnorderedList')">
                                                <img class="style-icon" src="{{ URL::asset('assets/images/Notes/icons/align-01.svg') }}" alt="Icon">
                                            </button>
                                            <button class="text-style" onclick="formatDoc('insertOrderedList')">
                                                <img class="style-icon" src="{{ URL::asset('assets/images/Notes/icons/align-02.svg') }}" alt="Icon">
                                            </button>
                                        </div> <!-- Item End-->
                                        <!-- Line break -->
                                        <div class="line">
                                            <img class="line-icon" src="{{ URL::asset('assets/images/Notes/icons/line.svg') }}" alt="|">
                                        </div><!-- /// End Line break -->
                                        <div class="right-header-item">
                                            <button class="text-style" onclick="insertImage()">
                                                <img class="style-icon" src="{{ URL::asset('assets/images/Notes/icons/img.svg') }}" alt="Icon">
                                                <input type="file" name="" id="note-content-image" style="display:none">
                                            </button>
                                            <button class="text-style">
                                                <img class="style-icon" src="{{ URL::asset('assets/images/Notes/icons/full-screen.svg') }}" alt="Icon">
                                            </button>
                                        </div> <!-- Item End-->
                                    </div>
                                </div>
                                <section class="main-notepad-section">
                                    <div class="left-area">
                                        <div class="left-description-item-area">
                                            <div class="left-description-item">
                                                <button class="left-description-button" style="justify-content: center;">
                                                    <img class="icon" src="{{ URL::asset('assets/images/Notes/icons/plus.svg') }}" alt="+">
                                                    <span class="note-text">New Note</span>
                                                </button>
                                                @foreach($notes as $value)
                                                <button class="left-description-button border-none" style="background: #EDDBFF;">
                                                    <p class="study-notes-name">{{$value->title}}</p>
                                                    <span class="note-date">{{ date('d-m-Y', strtotime($value->created_at)) }}</span>
                                                </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <div class="right-area">
                                        <!-- Main note Area -->
                                        <div class="main-notepad-area">
                                            <div class="notepad-box-area">
                                                <form class="note-form" action="">
                                                    @csrf
                                                    <div class="form-group">
                                                        <input class="input-box" type="text" placeholder="Enter Title" id="post_title">
                                                        <span class="input-date">
                                                            {{ date('d-m-Y') }}
                                                        </span>
                                                        <div style="height:10px"></div>
                                                        <!-- <input class="input-box" type="text" placeholder="Enter Label" id="label"> -->
                                                        <select class="form-select form-control custom-select" id="collection">
                                                            <option value="">--Select Collection--</option>
                                                            @foreach($category as $value)
                                                            <option value="{{$value->id}}">{{$value->name}}</option>
                                                            @endforeach
                                                        </select>
                                                        <div id="todo_list"></div>
                                                        <!-- <textarea class="text-area" name="" id="" cols="" rows="" placeholder="Start Typing....."></textarea> -->
                                                        <div id="note-text" class="text-area" placeholder="Type something..." contenteditable="true"></div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- Main note Area -->
                                    </div>
                                </section>
                                <!-- ========================== notepad Section End====================== -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--assain student and teacher popup section start -->
    <div class="popup-email-full-wrapper new-note-create-popup">
        <div class="popup-wraper">
            <div class="popup-add-course-main-area new-note-create-popup-main-area">
                <div class="popup-add-coure-header">
                    <div class="popup-add-coure-header-left">
                        <div class="student-and-teacher-btn">
                            
                        </div>
                    </div>
                    <div class="popup-add-coure-header-right">
                        <span class="cross-area" id="inviteEmailCross"><img src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                    </div>
                </div>
                <div class="search-area-and-save-btn-area">
                    <div class="student-search-area">
                        <input type="search" placeholder="Search Student Here" class="student-search">
                        <span><img src="{{ URL::asset('assets/images/create-cource/search-icon.svg') }}" alt=""></span>
                    </div>
                    <div class="popup-add-course-save-btn-area">
                        <button class="add-course-save-btn save-btn" id="save-assign-btn">Save</button>
                    </div>
                </div>
                <div class="group-student-list popup-group-student-list  " id="allStudentlist">
                    <span class=" student-list-header">
                        <span class="group-student-name">name</span>
                        <span class="group-student-email">email</span>
                        <span class="group-student-remove" >Action</span>
                    </span>
                    @foreach($data as $value)
                    <span class="student-details popup-student-details new-note-s-details">
                        <span class="group-student-name">{{$value->name}}</span>
                        <span class="group-student-email">{{$value->email}}</span>
                        <span class="group-student-remove" id="user_{{$value->id}}">
                            <!-- <button class="assignd">
                                <i class="fa-solid fa-check"></i>Assigned
                            </button> -->
                            <input type="checkbox" style="display:none" class="assign_check_box" name="" value="{{$value->id}}" id="check_box-{{$value->id}}">
                            <label for="check_box-{{$value->id}}" id="label_box-{{$value->id}}" class="assign">Assign</label>
                        </span>
                    </span>
                    @endforeach
                </div>
               
                    
                <div class="popup-footer">
                    <div class="showing-page-left-side">
                        <span>Showing</span>
                        <button>10 <img src="{{ URL::asset('assets/images/create-cource/arrow-down.svg') }}" alt=""></button>
                        <span>of {{$countData}}</span>
                    </div>
                    <div class="select-count">
                        <span><B>| </B><span id="count_assigned">0</span> Selected</span>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <!--assain student and teacher popup section end ---->

    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/js/jquery.js') }}"></script>
    <!-- font awesome js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js" integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/main.js') }}"></script>
    <script src="
    https://cdn.jsdelivr.net/npm/jquery-toast-plugin@1.3.2/dist/jquery.toast.min.js
    "></script>
    <script>

        jQuery(function($){
            $(".text-area").focusout(function(){
                var element = $(this);        
                if (!element.text().replace(" ", "").length) {
                    element.empty();
                }
            });
        });

        function formatDoc(cmd, value=null){
            if(value){
                document.execCommand(cmd, false, value);
            }else{
                document.execCommand(cmd);
            }
        }

        function addLink(){
            const url = prompt('Insert url');
            formatDoc('createLink', url);
        }

        const note_text = document.getElementById('note-text');

        note_text.addEventListener('mouseenter', function(){

            const a = note_text.querySelectorAll('a');

            const img = note_text.querySelectorAll('img');
            
            a.forEach(item =>{
                item.addEventListener('mouseenter', function(){
                    note_text.setAttribute('contenteditable', false);
                    item.target = '_blank';
                })

                item.addEventListener('mouseleave', function(){
                    note_text.setAttribute('contenteditable', true);
                })
            })

        })

        function insertImage(){
            const note_content_image = document.getElementById('note-content-image');
            note_content_image.click();

            readerInsFtImg = new FileReader();

            note_content_image.addEventListener('change', function(){
                chosenImage = this.files[0];

                readerInsFtImg.onload = function(e){
                    url = e.target.result;
                    // document.execCommand('insertHTML', false, `<img src='${url}'/>`);
                    formatDoc('insertHTML', `<img src='${url}'/>`);
                }
                readerInsFtImg.abort();
                if(chosenImage){
                    readerInsFtImg.readAsDataURL(chosenImage);
                }
            })
        }

        // $(document).on('click', '.color-plate', function(){
        //     let id = this.id;
        //     $('.text-area').css('background-color', '#'+id);
        // })

        $(document).on('input', '#description-background-color', function(){
            let color_code = $(this).val();
            $('.notepad-box-area').css('background-color', `${color_code}`);
        })

        $(document).on('input', '#custom-pen-color', function(){
            formatDoc('foreColor', $(this).val());
        })

        function show_assign_modal(){
            $('.new-note-create-popup').css('display','block');
        }

        $(document).on('change', '.assign_check_box', function(){
            let isChecked = $(this).is(":checked");
            let id = this.id;
            id = id.split('-')[1];
            let countChecked = $(":checkbox.assign_check_box:checked").length
            if(isChecked){
                $('#label_box-'+id).removeClass('assign').addClass('assignd').html('<i class="fa-solid fa-check"></i>Assigned');
            }else{
                $('#label_box-'+id).removeClass('assignd').addClass('assign').html('Assign');
            }
            $('#count_assigned').html(countChecked);
        })

        $(document).on('click', '#save-assign-btn', function(){
            $('.new-note-create-popup').css('display','none');
        })

        function create_todo_list(){
            let countChecked = $(":checkbox.todo_check_box").length;
            countChecked = parseInt(countChecked)+parseInt(1);
            let ele = '<div class="flex-box">';
            ele += '<input type="checkbox" class="todo_check_box checkbox-here" id="todo_check_box-'+countChecked+'"/>';
            ele += '<label class="label-text" for="todo_check_box-'+countChecked+'" style="display:none" id="todo_label_box-'+countChecked+'"></label>';
            ele += '<input type="text" placeholder="Start Typing..." class="todo_label_input" id="todo_label_input-'+countChecked+'"/>';
            ele += '</div>';
            $('#todo_list:last').append(ele);
        }

        $(document).on('change', '.todo_label_input', function(){
            let value = $(this).val();
            let id = this.id;
            id = id.split('-')[1];
            $('#todo_label_input-'+id).css('display', 'none');
            $('#todo_label_box-'+id).css('display', 'block').html(value);
        });

        $(document).on('click', '#save_note', function(){
           
            let todo_list = [];
            $('.todo_check_box').each(function(){
                var id = this.id;
                id = id.split('-')[1];
                var label = $('#todo_label_box-'+id).html();
                
                var isChecked = $(this).is(":checked") ? 1 : 0;
                var new_list = {isChecked,label};
                todo_list.push(new_list);
            })

            
            
            $(this).html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>')

            let title = $('#post_title').val();
            let collection = $('#collection').val();
            let note = $('#note-text').html();
            let background = $('#description-background-color').val();
            let csrf_token = $('input[name="_token"]').val();

            var form_data = new FormData();
            form_data.append("title", title);
            form_data.append("collection", collection);
            form_data.append("note", note);
            form_data.append("background", background);
            form_data.append("todo_list", JSON.stringify(todo_list));
            form_data.append('_token', csrf_token);

            $('input[class^="assign_check_box"').each(function(){
                if(this.checked){
                    form_data.append("assign[]", $(this).val());
                } 
            });

            $.ajax({
                url: "{{ url('teacher/saved_note') }}",
                type:"POST",
                dataType : 'json',
                processData : false,
                contentType: false,
                data: form_data,
                success: function(response){
                    console.log(response);
                    // $('.input-element').removeClass('invalid');
                    // $('.invalid-message').html('');
                    if($.isEmptyObject(response.error)){
                        $.toast({
                            heading: 'Success',
                            text: '<span style="font-size:14px">'+response.success+'</span>',
                            icon: 'success',
                            bgColor : '#12AF1E',
                            // hideAfter : false,
                            hideAfter : 2000,
                            stack : 15,
                            textColor : '#fff',
                            textAlign : 'left',
                            position : 'top-right'
                        });

                        setTimeout(function(){
                            location.reload();
                        }, 2000);
                    }else{
                        printErrorMsg(response.error);
                    }
                    

                },
                complete: function () {
                    $('#save_note').html('Save');
                }
            });
            

        })

        function printErrorMsg(msg){
            
            $.each(msg, function(key,value){
                // $('.'+key+'_error').addClass('invalid');
                // // $.toast('Toast message to be shown');
                
                // $('.'+key+'_error_message').html(value);
                // if(key == 'course_image1'){
                //     $('.'+key+'_error_message').html(value[1]);
                // }

                $.toast({
                    heading: 'Validation Error',
                    text: '<span style="font-size:14px">'+value+'</span>',
                    icon: 'error',
                    bgColor : '#C32F0F',
                    // hideAfter : false,
                    hideAfter : 5000,
                    stack : 15,
                    textColor : '#fff',
                    textAlign : 'left',
                    position : 'top-right'
                });
            })
            
            
        }

        
    </script>
</body>

</html>
