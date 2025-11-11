@extends('teacher.layout.teacher')
@section('main-content')
    <style>
        .space_area_radio {
            display: none;
        }

        #space_add_btn {
            cursor: pointer;
        }

        .invalid {
            border: 1px solid #f00;
        }

        .custom-input-group {
            position: relative;
        }

        .custom-space-group {
            position: relative;
        }

        .input_error {
            position: absolute;
            left: 0;
            bottom: -20px;
            color: #f00;
            font-weight: 600;
            font-size: 14px;
        }

        .rozna-sheif-card-img {
            width: 261px;
            height: 174px;
        }

        /*.rozna-sheif-card-img img{*/
        /*    width: 261px !important;*/
        /*    height:174px !important;*/
        /*}*/
        select.courses {
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("{{ URL::asset('assets/icon/dropdown_arrow.png') }}");
            background-repeat: no-repeat;
            background-position-x: 97%;
            background-position-y: 7px;
            cursor: pointer;
            appearance: none;
            padding: 15px;
        }

        select.courses option {
            padding: 15px
        }

        #shareContentModal {
            width: 20%;
            height: 200px;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            z-index: 9999;
            border-radius: 5px;
            display: none;
        }

        .shareContentModalHeader {
            display: flex;
            justify-content: space-between;
            padding: 10px 15px;
            border-bottom: 1px solid #ccc;
        }

        .contentTitle {
            font-size: 22px;
        }

        .contentClose {
            font-size: 20px;
            cursor: pointer;
        }

        .shareContentBody {
            padding: 10px;
        }

        .full_page_overlay2 {
            position: fixed;
            width: 100%;
            height: 100%;
            background: #706f6f54;
            top: 0;
            left: 0;
            z-index: 9999;
            display: none;
        }

        .shareContentBox {
            display: flex;
            gap: 16px;
            align-items: center;
            justify-content: center;
            height: 110px;
        }

        .shareContentBox .share-icon {
            font-size: 50pt;
            cursor: pointer;
        }

        .default_one {
            margin-left: 20px;
            background-color: rgb(5, 177, 5);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            width: fit-content;
            border-radius: 10px;
            cursor: pointer;
            padding: 10px;
        }

        .defaulted {
            margin-left: 20px;
            background-color: rgb(153, 173, 153);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            width: fit-content;
            border-radius: 10px;
            padding: 10px;
        }
    </style>
    <div class="full_page_overlay2"></div>
    <div class="main-content">
        <!-- Share content Modal -->
        <div id="shareContentModal">
            <div class="shareContentModalHeader">
                <div class="contentTitle">
                    Share Content
                </div>
                <div class="contentClose">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>
            <div class="shareContentBody">
                <div class="shareContentBox">
                    <i class="fa-brands fa-facebook share-icon"></i>
                    <i class="fa-brands fa-twitter share-icon"></i>
                    <i class="fa-brands fa-instagram share-icon"></i>
                </div>
            </div>
        </div>
        <!-- Hero banner start -->
        <section class="hero-banner mycourses-search-area ">
            <div class="container-fluid">
                <div class=" search-quizz-area">
                    {{-- <div style="display: flex; align-items: center; width: fit-content;"> --}}
                        <div class="select-courses-here">
                            <select class="assignment-list-search quizz-search-input courses" name="course_id"
                                id="course_id">
                                @if ($couse_count > 0)
                                    @foreach ($course as $value)
                                        <option @if ($search_course_id == $value->id) selected @endif
                                            value="{{ $value->id }}">
                                            {{ $value->name }}</option>
                                    @endforeach
                                @else
                                    <option value="">No course found</option>
                                @endif
                            </select>
                            <!-- <input type="search" class="assignment-list-search quizz-search-input" placeholder="Test">
                            <span class="assignment-search-list-dropdown ">
                                <i class="fa-solid fa-angle-down"></i>

                            </span> -->
                            @if ($search_course_id == $default_one)
                        {{-- <div class="add-speac-btn mt-2 df">
                            <button > Default</button>
                        </div> --}}
                        @else
                        <div class="add-speac-btn mt-2 df" onclick="makeDefault({{ $search_course_id }})">
                            <button> Set Default</button>
                        </div>
                        @endif
                        </div>

                    {{-- </div> --}}
                    {{-- <form action="/teacher/space_join">
                        <div class="add-speac-btn" style="display: flex">
                            <input type="number" name="code" class="form-control" style="background-color: #fff" required>
                            <button>Join with code</button>
                        </div>
                    </form> --}}
                    <div class="add-speac-btn" id="addSpacebtn">
                        <button><i class="fa-solid fa-plus"></i> Create Space</button>
                    </div>
                </div>
            </div>
        </section>


        <!-- Hero banner end -->

        <!--speac card area start -->
        <section class="hero-banner mycourses-search-area rozna-sheif-area">
            <div class="container-fluid">
                <div class="row">
                    @foreach ($space_data as $value)
                        @php
                            $id = $value->id;
                            if ($value->layout == 1) {
                                $url = "wall_space_view/$value->skey";
                            } else {
                                $url = "content_space_view/$value->skey";
                            }
                        @endphp
                        <!-- rozna sheif card -->
                        <div class=" col-xxl-3 col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                            <div class="card-light" style="height: unset;">
                                <a href="{{ url('/teacher/') }}/{{ $url }}" style="width:283px;height:174px">
                                    <div class="rozna-sheif-card-img" style="width:100%;height:180px;text-align:center">
                                        <img src="{{ $value->background }}" style="" alt="General Knowledge" />
                                    </div>
                                </a>

                                <div class="card-content">
                                    <div class="speac-card-main-content">
                                        <div class="space-card-header">
                                            <a href="{{ url('/teacher/') }}/{{ $url }}">
                                                <span class="speac-card-title">{{ $value->name }}</span>
                                            </a>
                                            <button class="speac-card-function-btn" id="speaccardbtn"
                                                data-space_id="{{ $value->id }}">
                                                <img src="{{ URL::asset('assets/images/rozna-space/three-dot.svg') }}"
                                                    alt="">
                                            </button>
                                            <div class="card-share-area active-card_{{ $value->id }}">

                                                <button class="sapce_delete_btn" id="space_delete-{{ $value->id }}"><img
                                                        src="{{ URL::asset('assets/images/rozna-space/circle-x-mark.svg') }}"
                                                        alt=""> Delete</button>
                                                <button class="sapce_share_btn" id="{{ $value->id }}"><img
                                                        src="https://cdn-icons-png.flaticon.com/512/54/54702.png"
                                                        alt="">Copy</button>
                                            </div>
                                        </div>
                                        <a href="{{ url('/teacher/') }}/{{ $url }}">
                                            <span class="wall-speac">
                                                @if ($value->layout == 1)
                                                    Wall Space
                                                @else
                                                    Content Space
                                                @endif
                                            </span>
                                        </a>
                                        <div class="speac-card-bottom">
                                            <span
                                                class="card-bottom-left">{{ date('j M Y', strtotime($value->created_at)) }}</span>
                                            <span class="publish">Publish
                                                <button class="publish-btn" id="publish_btn-{{ $value->id }}">
                                                    <!--$(".article[href='']").-->
                                                    <img id="publish"
                                                        @if ($value->status == 0) style="display:none" @endif
                                                        class="publish_notpublish"
                                                        src="{{ URL::asset('assets/images/rozna-space/publish-btn.svg') }}"
                                                        alt="">
                                                    <img id="notPublish"
                                                        @if ($value->status == 1) style="display:none" @endif
                                                        class="publish_notpublish"
                                                        src="{{ URL::asset('assets/images/rozna-space/not-publish.svg') }}"
                                                        alt="">
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- rozna sheif card -->
                    @endforeach
                </div>
            </div>
        </section>
        <!-- speac card area start -->



        <!-- ===================================================== -->
        <!-- =============add space section start=============== -->
        <!-- ===================================================== -->
        <div class="add-space-area">
            <div class="add-space-main-area">
                <div class="day-and-week-header add-new-student-header">
                    <div class="day-and-week-header-left">
                        <span class="addday-cross-area" id="addspaceCross"><img
                                src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                        <span>Create Space</span>
                    </div>

                    <div class="add-speac-btn">
                        <button id="space_add_btn">Save</button>
                    </div>
                </div>
                <div class="new-student-details-area space-save-details-area">
                    @csrf
                    <label for="">Title</label> <br>
                    <div class="custom-input-group">
                        <input type="text" placeholder="Enter Title" class="newstudent-input input-element title_error"
                            id="title">
                        <span class="invalid-message input_error title_error_message"></span>
                    </div>
                    <br> <br>
                    <label for="">Description</label> <br>
                    <div class="custom-input-group">
                        <textarea id="description" class="space-description input-element description_error" placeholder="Description"
                            style="width:100%; font-size: 1.0em"></textarea>
                        <span class="invalid-message input_error description_error_message"></span>
                    </div>
                    <br><br>
                    <span>What Would You Like To Create ?</span>
                    <div class="custom-space-group">
                        <div class="content-space-area space-area-type" id="content-space-area" data-toggle="tooltip"
                            data-placement="top" title="Click to select Content Space">
                            <span class="rozna-wall-img"><img
                                    src="{{ URL::asset('assets/images/rozna-space/wall-space.png') }}"
                                    alt=""></span>
                            <span class="wall-space-head">Content Space</span> <br>
                            <span class="wall-space-content">Create interactive learning experiences and collaborate with
                                peers</span>
                        </div>
                        <input type="radio" name="space_area_type" value="2" class="space_area_radio" checked
                            id="content_space">
                        <div class="wall-space-area space-area-type" id="wall-space-area" data-toggle="tooltip"
                            data-placement="top" title="Click to select Wall Space">
                            <span class="rozna-wall-img"><img
                                    src="{{ URL::asset('assets/images/rozna-space/wall-space.png') }}"
                                    alt=""></span>
                            <span class="wall-space-head">Wall Space</span> <br>
                            <span class="wall-space-content">create random posts, collaborate with classmates or
                                teachers</span>
                        </div>
                        <input type="radio" name="space_area_type" value="1" class="space_area_radio"
                            id="wall_space">

                        <span class="invalid-message input_error space_type_error_message"></span>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===================================================== -->
        <!-- =============add space section end=================== -->
        <!-- ===================================================== -->


    </div>

    <div class="modal fade" id="copyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Space Copy</h5>
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="">Copy To</label>
                <select class="form-control" name="" id="copyid">
                  <option value="">--select--</option>
                  @foreach ($course as $r)
                    <option value="{{$r->id}}">{{$r->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" id="space_copy">Copy</button>
            </div>
          </div>
        </div>
      </div>

@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()

            let isChecked = $("input[name='space_area_type']:checked").val();
            if (isChecked == '1') {
                $('.content-space-area').addClass('active-space-type');
            } else {
                $('.content-space-area').addClass('active-space-type');
            }

            $(document).on('click', '.space-area-type', function() {
                let id = this.id;
                if (id == 'wall-space-area') {
                    $('#content_space').prop('checked', 'false');
                    $('#wall_space').prop('checked', 'true');

                    $('.content-space-area').removeClass('active-space-type');
                    $('.wall-space-area').addClass('active-space-type');

                } else {
                    $('#wall_space').prop('checked', 'false');
                    $('#content_space').prop('checked', 'true');

                    $('.wall-space-area').removeClass('active-space-type');
                    $('.content-space-area').addClass('active-space-type');
                }
            })
        })

        $(document).on('change', '#course_id', function() {
            let id = $(this).val();
            window.location.href = "{{ url('teacher/rozna_space/') }}/" + id;
        })

        $(document).on('click', '#space_add_btn', function() {

            $(this).html(
                '<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>'
            )

            let course_id = $('#course_id').val();
            let title = $('#title').val();
            let description = $('#description').val();
            let space_type = $("input[name='space_area_type']:checked").val();
            let csrf_token = $('input[name="_token"]').val();

            var form_data = new FormData();
            form_data.append("course_id", course_id);
            form_data.append("title", title);
            form_data.append("description", description);
            form_data.append("space_type", space_type);
            form_data.append('_token', csrf_token);

            $.ajax({
                url: "{{ url('teacher/saved_space') }}",
                type: "POST",
                dataType: 'json',
                processData: false,
                contentType: false,
                data: form_data,
                success: function(response) {
                    // console.log(response);

                    $('.input-element').removeClass('invalid');
                    $('.invalid-message').html('');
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
                        $('#title').val('');
                        $('#description').val('');
                        if (space_type == 2) {
                            window.location = '/teacher/content_space_view/' + response.id;
                        } else {
                            window.location = '/teacher/wall_space_view/' + response.id;
                        }
                        // setTimeout(function() {
                        //     location.reload();
                        // }, 2000);

                        $('#title').val('');
                        $('#description').val('');
                    } else {
                        printErrorMsg(response.error);
                    }


                },
                complete: function() {
                    $('#space_add_btn').html('Save');
                }
            });

        });

        function printErrorMsg(msg) {

            $.each(msg, function(key, value) {
                $('.' + key + '_error').addClass('invalid');
                // $.toast('Toast message to be shown');

                $('.' + key + '_error_message').html(value);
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

        //publish button
        $('.publish-btn').click(function() {
            let id = this.id;
            let space_id = id.split('-')[1];
            $("#" + id + " #publish").toggle();
            $("#" + id + " #notPublish").toggle();

            let getId = $(".publish_notpublish[style='']").attr('id');
            if (getId == 'notPublish') {
                var status = 0;
            } else {
                var status = 1;
            }


            $.ajax({
                url: "{{ url('teacher/space_publish_notpublish') }}",
                type: "GET",
                data: {
                    space_id,
                    status
                },
                success: function(response) {
                    // console.log(response);
                }
            });

        });

        //   $("#speaccardbtn").click(function(){
        //  let space_id = $(this).attr('data-space_id');
        //  alert('space_id');
        // $('.active-card').fadeIn();
        //   });
        $(document).on('click', '#speaccardbtn', function() {
            let space_id = $(this).attr('data-space_id');
            $('.active-card_' + space_id).fadeIn();


        })

        $("body").click(
            function(e) {
                if (e.target.className !== "card-share-area") {
                    $(".card-share-area").hide();
                }
            }
        );

        $(document).on('click', '.sapce_delete_btn', function() {
            let id = this.id;
            let space_id = id.split('-')[1];

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        type: 'GET',
                        url: "{{ url('teacher/delete_space') }}",
                        data: {
                            space_id
                        },
                        success: function(data) {
                            location.reload();
                        }
                    })

                    // Swal.fire({
                    //   title: "Deleted!",
                    //   text: "Your file has been deleted.",
                    //   icon: "success"
                    // });
                }
            });
        })


        function makeDefault(id){
                    $.ajax({
                        type: 'POST',
                        url: "{{ url('teacher/spaceMakeDefault') }}",
                        data: {
                            _token: '{{csrf_token()}}',
                            id
                        },
                        success: function(data) {
                            $('.df').html(' <div class="defaulted">Default</div>');
                            //location.reload();
                        }
                    })
        }

        var copyid = '';
        $(document).on('click', '.sapce_share_btn', function() {
            copyid = this.id;
            $('#copyModal').modal('toggle');
            // $('.full_page_overlay2').css('display', 'block');
            // $('#shareContentModal').css('display', 'block');
        })

        $(document).on('click', '#space_copy', function() {
            var cidd = $('#copyid').val();
            if(cidd == ''){
                alert('Select course first');
            }else{
                $.ajax({
                    url: '/teacher/space_copy',
                    method: 'post',
                    data: {
                        _token: '{{csrf_token()}}',
                        cid: cidd,
                        id: copyid
                    },
                    success: function(d){
                        console.log(d);
                        location.reload();
                    }
                });
            }
        })

        $(document).on('click', '.contentClose', function() {
            $('.full_page_overlay2').css('display', 'none');
            $('#shareContentModal').css('display', 'none');
        })
    </script>
@endsection
