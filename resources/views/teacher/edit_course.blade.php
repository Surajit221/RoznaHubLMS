@extends('teacher.layout.teacher')

@push('css')
    <style>

        .groups.active {
            border: solid 1px black;
        }
        .groups {
            cursor: pointer;
        }
        .group-student-remove{
            display: flex;
            justify-content: start;
            width: 100%;
        }
    </style>
@endpush


@section('main-content')
    <div class="main-content">
        <!-- Hero banner start -->
        <section class="hero-banner add-courses-progress-area">
            <div class="container-fluid">
                <div class="add-progress-area">
                    {{-- <div class="page-back-arrow float-left">
                        <a href="#" class="back-arrow-link">
                            <img
                                src="{{ url('assets/images/create-cource/back-arrow-circle.svg') }}" alt=""></a>
                    </div> --}}
                    {{-- <div class="text-align">
                        <div class="process">
                            <div class="stepper-wrapper">
                                <div class="stepper-item completed">
                                    <div class="step-counter"><img src="{{ url('assets/images/create-cource/tick.svg') }}"
                                            alt=""></div>
                                    <div class="step-name">Create Course</div>
                                </div>
                                <div class="stepper-item ast">
                                    <div class="step-counter steep_item2">2</div>
                                    <div class="step-name">Create Group</div>
                                </div>
                                <div class="stepper-item ast3">
                                    <div class="step-counter steep_item3">3</div>
                                    <div class="step-name light-gray">Assign Student</div>
                                </div>
                                <div class="stepper-item ast4">
                                    <div class="step-counter steep_item4">4</div>
                                    <div class="step-name light-gray">Assign Co-Teacher</div>
                                </div>

                            </div>
                        </div>
                    </div> --}}

                </div>
            </div>
        </section>
        <!-- Hero banner end -->

        <!-- course  save section start -->
        <section class="course-save-section">
            <div class="reconmendation-inner">
                <div class="container-fluid p-0">
                    <form action="/teacher/update_course" method="post">
                        @csrf
                        <input type="hidden" name="cid" value="{{$cid}}">
                        <input type="hidden" name="icon" id="icons" value="{{$c->icon}}">
                    <!-- information area start -->
                    <div class="course-save-main-area">
                        <div class="save-btn-area">
                            <button class="save-btn" type="submit" id="fsave" >Save</button>
                        </div>
                        <div class="row">
                            <div class="col-sm-5 col-12">
                                <span>Course Name</span> <br>
                                <input type="text" class="input" name="name" value="{{$c->name}}" placeholder="Enter name" onkeydown="disableEnterKey(event)" required>
                                <span>Start Date</span> <br>
                                <div class="date-input">
                                    <input type="date" class="input" name="start" value="{{$c->start}}" required>

                                </div>
                                <span>End Date</span> <br>
                                <div class="date-input">
                                    <input type="date" class="input" name="end" value="{{$c->end}}" required>

                                </div>
                                <span>Category</span> <br>
                                <div class="select">
                                    <select class="input" id="select" name="category" required>
                                        <option value="">--Select--</option>
                                        @foreach ($category as $item)
                                        @php
                                            $sel = ($item->name == $c->category)? 'selected':'';
                                        @endphp
                                            <option value="{{ $item->name }}" {{$sel}}>{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="col-sm-7 col-12">
                                <div class="inner_search_upload_images_area">
                                    <div class="add-cover-photo-area">
                                        <div class="cover-photo-browes">
                                            <a href="#!"> <img src="{{asset($c->icon)}}"
                                                    class="course-img" alt="">
                                                Add a Cover Image
                                            </a>

                                        </div>
                                        <div class="search-upload-btn">
                                            <a href="#!" class="cover-images-search" data-bs-target="#image_search"
                                                data-bs-toggle="modal">
                                                <img src="assets/images/create-cource/search-icon.svg" alt="">
                                                Search
                                            </a>
                                            <a href="#" class="cover-images-upload" onclick="imgSel(1)">
                                                <img src="assets/images/create-cource/upload.svg" alt="">
                                                Upload
                                            </a>
                                        </div>
                                    </div>
                                    <br>
                                    <br>
                                    <label for="">INVITE CODE</label>
                                    <div class="row mt-2">
                                        <div class="col-6">Class code</div>
                                        <div class="col-6">{{ $c->ckey }}</div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-6">Invite link</div>
                                        <div class="col-6"><input type="text" id="myInput"
                                                value="lms.roznahub.com/std_join/{{ $c->ckey }}"
                                                style="width: 100px" /> <i class="fas fa-copy" onclick="linkCopy()"></i>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-6">Qr code</div>
                                        <div class="col-6" style="cursor: pointer" data-bs-toggle="modal"
                                            data-bs-target="#qrcode_modelId">{{ $qr }}
                                            Click to enlarge
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- calender start -->
                        <div class="calendar" id="calendar-popup">
                            <div class="calender-main-content">
                                <div class="year-month">
                                    <button><svg class="svg-inline--fa fa-angle-left" aria-hidden="true" focusable="false"
                                            data-prefix="fas" data-icon="angle-left" role="img"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" data-fa-i2svg="">
                                            <path fill="currentColor"
                                                d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z">
                                            </path>
                                        </svg><!-- <i class="fa-solid fa-angle-left"></i> Font Awesome fontawesome.com --></button>
                                    <span>May 2019</span>
                                    <button><svg class="svg-inline--fa fa-angle-right" aria-hidden="true" focusable="false"
                                            data-prefix="fas" data-icon="angle-right" role="img"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" data-fa-i2svg="">
                                            <path fill="currentColor"
                                                d="M278.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-160 160c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L210.7 256 73.4 118.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l160 160z">
                                            </path>
                                        </svg><!-- <i class="fa-solid fa-angle-right"></i> Font Awesome fontawesome.com --></button>
                                </div>
                                <div class="day-name">
                                    <span>sun</span>
                                    <span>mon</span>
                                    <span>tue</span>
                                    <span>wed</span>
                                    <span>thu</span>
                                    <span>fri</span>
                                    <span>sat</span>
                                </div>
                                <div class="date">
                                    <span class="black">28</span>
                                    <span class="black">29</span>
                                    <span class="black">30</span>
                                    <span>1</span>
                                    <span>2</span>
                                    <span>3</span>
                                    <span>4</span>
                                </div>
                                <div class="date">
                                    <span>5</span>
                                    <span>6</span>
                                    <span>7</span>
                                    <span>8</span>
                                    <span>9</span>
                                    <span>10</span>
                                    <span>11</span>
                                </div>
                                <div class="date">
                                    <span>12</span>
                                    <span>13</span>
                                    <span>14</span>
                                    <span>15</span>
                                    <span>16</span>
                                    <span>17</span>
                                    <span>18</span>
                                </div>
                                <div class="date">
                                    <span>19</span>
                                    <span>20</span>
                                    <span>21</span>
                                    <span>22</span>
                                    <span>23</span>
                                    <span>24</span>
                                    <span>25</span>
                                </div>
                                <div class="date">
                                    <span>26</span>
                                    <span>27</span>
                                    <span>28</span>
                                    <span>29</span>
                                    <span>30</span>
                                    <span>31</span>
                                    <span class="black">1</span>
                                </div>
                            </div>
                        </div>
                        <!-- calendar end -->
                    </div>
                    <!-- information area end -->
                </form>
                </div>
            </div>
        </section>
        <!-- course save  section end -->

        <!-- create group section start -->
        <section class="course-save-section">
            <div class="reconmendation-inner">
                <div class="container-fluid p-0">
                    <div class="course-save-main-area">
                        <div class="save-btn-area">
                            <button class="group-btn" data-bs-toggle="modal" data-bs-target="#group_modelId">
                                <img src="assets/images/create-cource/group-icon.svg" alt="">
                                Create Group
                            </button>
                        </div>
                        <div id="group_people_wraper"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- create group  section end -->

        <section class="course-save-section std">
            <div class="reconmendation-inner">
                <div class="container-fluid p-0">
                    <!-- section button area start -->
                    <div class="add-course-section-button-area">
                        <button class="assign-btn">
                            Assign Student
                        </button>
                        <button class="assign-btn" data-bs-target="#assign_modelId" data-bs-toggle="modal">
                            Bulk Assign Student
                        </button>
                        {{-- <button class="bulk-reg-btn">
                            <img src="{{ url('assets/images/create-cource/bulk-reg-icon.svg') }}" alt="">
                            Bulk Registration
                        </button> --}}
                        <button class="assign-btn assign-co-teacher-btn" onclick="asThr()">

                            Assign Co-Teacher
                        </button>
                        {{-- <button class="attendance-btn" id="attendancePage">
                            <img src="{{url('assets/images/create-cource/attendance.png')}}" alt="">
                            Attendance
                        </button> --}}
                    </div>
                    <!-- section button area end -->

                    <!-- group details area start -->
                    <div class="group-header">
                        <span>Search by name and email</span> <br>
                        <input type="text" id="searchbox" placeholder="Search..." class="group-name">
                    </div>
                    {{-- <div class="student-or-coteacher-select">
                        <a href="student-group-list.html" class="student">Students</a>
                        <a href="co-teacher-group-list.html" class="co-teacher">Co-Teacher</a>
                   </div> --}}
                    <div class="group-student-list">
                        <span class=" student-list-header">
                            <span class="group-student-remove">name</span>
                            <span class="group-student-remove">email</span>
                            <span class="group-student-remove">remove</span>
                        </span>
                        <div id="std_list">

                        </div>
                    </div>
                    <!-- group details area end ---->
                </div>
            </div>
        </section>

        <section class="course-save-section thr" style="display: none">
            <div class="reconmendation-inner">
                <div class="container-fluid p-0">
                    <!-- section button area start -->
                    <div class="add-course-section-button-area">
                        <button class="assign-btn assign-co-teacher-btn" onclick="asStd()">
                            Assign Student
                        </button>

                        <button class="assign-btn">

                            Assign Co-Teacher
                        </button>
                        {{-- <button class="attendance-btn" id="attendancePage">
                            <img src="{{url('assets/images/create-cource/attendance.png')}}" alt="">
                            Attendance
                        </button> --}}
                    </div>
                    <!-- section button area end -->

                    <!-- group details area start -->
                    <div class="group-header">
                        <span>Search by name and email</span> <br>
                        <input type="text" id="searchbox2" placeholder="Search..." class="group-name">
                    </div>
                    {{-- <div class="student-or-coteacher-select">
                        <a href="student-group-list.html" class="student">Students</a>
                        <a href="co-teacher-group-list.html" class="co-teacher">Co-Teacher</a>
                   </div> --}}
                    <div class="group-student-list">
                        <span class=" student-list-header">
                            <span class="group-student-remove">name</span>
                            <span class="group-student-remove">email</span>
                            <span class="group-student-remove">Assign/Remove</span>
                            <span class="group-student-remove">Add Option</span>
                            <span class="group-student-remove">Edit Option</span>
                        </span>
                        <div id="std_list2">

                        </div>
                    </div>
                    <!-- group details area end ---->
                </div>
            </div>
        </section>
    </div>



    <!-- Modal -->
    <div class="modal fade" id="group_modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New Group</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" id="g-btn-close" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <input type="hidden" name="temp" value="{{ $cid }}">
                <input type="hidden" name="cid" id="g_cid">
                <input type="hidden" name="_token" value="jz58xwE373f0chf8BOD7a5EYKgh96UjXZDJVssZs">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Group Name*</label>
                        <input type="text" class="form-control" name="name" id="g_name"
                            aria-describedby="helpId" placeholder="Enter group name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="group_c">Save</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="assign_modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New Group</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" id="std-btn-close" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="assign_std" method="post">
                    @csrf
                    <input type="hidden" id="std_cid" name="cid" value="{{$cid}}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-8"></div>
                            <div class="col-4">
                                <a href="/teacher/bulkStdDownload">Sample Download</a>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">CSV File*</label>
                            <input type="file" accept=".csv" class="form-control" name="file" id="" aria-describedby="helpId" placeholder="Enter group name" required="">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Upload</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div class="modal fade" id="qrcode_modelId" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">QR Code</h5>
                    <button type="button" id="std-btn-close" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="qr-code p-4" style="justify-content: center; display: flex">
                    {{ $qr2 }}
                </div>
                <span class="invitation-url">
                    https://lms.roznahub.com/std_join/{{ $c->ckey }}
                </span>
            </div>
        </div>
    </div>

    <form id="submit_form">
        @csrf
        <input type="file" name="file" id="upload_file" accept="image/*" style="display: none;" />
        <input type="submit" value="upload" name="upload_button" id="upload_btn" style="display: none;">
    </form>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()

            let isChecked = $("input[name='space_area_type']:checked").val();
            if (isChecked == '1') {
                $('.wall-space-area').addClass('active-space-type');
            } else {
                $('.wall-space-area').addClass('active-space-type');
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
        var upload_file_id = '';
        var upload_direct = 0;
        var group = '';
        var cid = '{{ $cid }}';
        $(document).on('click', '.media-item', function() {
            upload_file_id = $(this).data('src');
            $('.course-img').attr('src', upload_file_id);
            $('#icons').val(upload_file_id);
        });

        function imgSel(type = 0) {
            $('#upload_file').click();
            upload_direct = type;
        }

        $(document).on('change', '#upload_file', function() {
            if (upload_direct == 1) {
                $('#upload_direct').attr('src', '{{ url('Loading_icon.gif') }}');
            }
            $('#upload_btn').click();
        });

        $(document).on('click', '#group_c', function() {
            var name = $('#g_name').val();
            if (name == '') {
                alert('Enter group name');
            } else {
                $.ajax({
                    url: '{{ route('group.store') }}',
                    method: 'post',
                    data: {
                        _token: '{{ csrf_token() }}',
                        name,
                        cid
                    },
                    success: function(response) {
                        group = response;
                        $('#gid').val(group);
                        $('#g_name').val('');
                        loadGroup();
                        // assignStd('', 0);
                        // scrollButtom();
                        $('.std').css('display', 'block');
                        $('.ast').addClass('completed');
                        $('#g-btn-close').click();
                        $('.steep_item2').html(
                            '<img src="{{ url('assets/images/create-cource/tick.svg') }}" alt="">');
                    }
                });
            }
        });

        $(document).on('submit', '#submit_form', function(e) {
            e.preventDefault();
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

                success: function(response) {
                    console.log(response);
                    upload_file_id = response;
                    $('#upload_file').val('');
                    //if (upload_direct == 1) {
                    $('.course-img').attr('src', '{{ env('APP_URL') }}' + upload_file_id);
                    $('#icons').val(upload_file_id);
                    // }
                    // loadMedia();
                }
            });
        });

        $(document).on('click', '.groups', function() {
            $('.groups').removeClass('active');
            if(group == $(this).data('id')){
                group = '';
            }else{
                group = $(this).data('id');
                $(this).addClass('active');
            }
            $('#gid').val(group);
            assignStudent('');
        });

        function disableEnterKey(event) {
      if (event.key === "Enter") {
        event.preventDefault();  // Prevents the form from being submitted
      }
    }

        $(document).on('keyup', '#searchbox', function(e) {
            var data = $(this).val();
            assignStudent(data);
        });

        $(document).on('keyup', '#searchbox2', function(e) {
            var data = $(this).val();
            assignTeacher(data);
        });

        function asThr() {
            $('.std').css('display', 'none');
            $('.thr').css('display', 'block');
        }

        function asStd() {
            $('.thr').css('display', 'none');
            $('.std').css('display', 'block');
        }

        $(document).on('submit', '#assign_std', function(e) {
            e.preventDefault();
            //$('.course_submit').attr('disabled', 'disabled');
            var formData = new FormData(this);

            $.ajax({
                url: '/teacher/assignBulkStd',
                method: 'post',
                data: formData,
                async: false,
                cache: false,
                contentType: false,
                enctype: 'multipart/form-data',
                processData: false,
                success: function(response) {
                    $('#std-btn-close').click();
                    $(this).trigger('reset');
                    assignStudent('');
                }
            });
        });

        function assignStudent(data, limit = 20) {
            $.ajax({
                url: '/teacher/assignStudent',
                method: 'get',
                data: {
                    cid,
                    data,
                    group,
                    limit
                },
                dataType: 'json',
                success: function(d) {
                    $('#std_list').html(d.data);
                    //$('.std_count').text('of ' + d.count);
                    //$('.all_pagrrr').text(d.selected + ' Selected');
                    loadGroup();
                    // if (step == 1) {
                    //     $('.steep_item3').html('<div class="steep_point steep_comp">' +
                    //         '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">' +
                    //         '<path d="M4.125 13.125L9.375 18.375L19.875 7.125" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />' +
                    //         '</svg>' +
                    //         '</div>' +
                    //         '<label class="item_st_label active_text_yt">Assign Student</label>');
                    // }
                }
            });
        }

        assignStudent('');
        assignTeacher('');

        function assignTeacher(data, limit = 20) {
            $.ajax({
                url: '/teacher/assignTeacher',
                method: 'get',
                data: {
                    cid,
                    data,
                    group,
                    limit
                },
                dataType: 'json',
                success: function(d) {
                    $('#std_list2').html(d.data);
                    //$('.std_count').text('of ' + d.count);
                    //$('.all_pagrrr').text(d.selected + ' Selected');
                    loadGroup();
                    // if (step == 1) {
                    //     $('.steep_item3').html('<div class="steep_point steep_comp">' +
                    //         '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">' +
                    //         '<path d="M4.125 13.125L9.375 18.375L19.875 7.125" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />' +
                    //         '</svg>' +
                    //         '</div>' +
                    //         '<label class="item_st_label active_text_yt">Assign Student</label>');
                    // }
                }
            });
        }

        $(document).on('change', '.std_ck', function() {
            var uid = $(this).data('id');
            $('.std_ck').attr("disabled", true);
            $.ajax({
                url: '/teacher/assignStd',
                method: 'get',
                data: {
                    uid: uid,
                    gid: group,
                    cid: cid
                },
                dataType: 'json',
                success: function(d) {
                    $('.std_ck').removeAttr("disabled");
                    $('.ast3').addClass('completed');
                    $('.steep_item3').html(
                        '<img src="{{ url('assets/images/create-cource/tick.svg') }}" alt="">');
                    loadGroup();
                    $('#fsave').removeAttr("disabled");
                    //  $('.all_pagrrr').text(d.selected + ' Selected');
                }
            });
        });

        $(document).on('change', '.thr_ck', function() {
            var uid = $(this).data('id');
            var type = $(this).data('type');
            if ($(this).is(':checked')) {
                var ck = 1;
            } else {
                var ck = 0;
            }
            $('.thr_ck').attr("disabled", true);
            $.ajax({
                url: '/teacher/assignThr',
                method: 'get',
                data: {
                    uid: uid,
                    gid: group,
                    cid: cid,
                    type: type,
                    ck: ck,
                },
                dataType: 'json',
                success: function(d) {
                    $('.thr_ck').removeAttr("disabled");
                    $('.ast4').addClass('completed');
                    $('.steep_item4').html(
                        '<img src="{{ url('assets/images/create-cource/tick.svg') }}" alt="">');
                    //$('.all_pagrrr2').text(d.selected + ' Selected');
                }
            });
        });

        function loadGroup() {
            $.ajax({
                url: '{{ route('group.index') }}',
                method: 'get',
                data: {
                    group,
                    cid
                },
                success: function(d) {
                    $('#group_people_wraper').html(d);
                }
            });
        }
        loadGroup();

        // $(document).on('submit', '#group_from', function(e) {
        //     e.preventDefault();
        //     //$('.course_submit').attr('disabled', 'disabled');
        //     var formData = new FormData(this);
        //     $.ajax({
        //         url: '{{ route('group.store') }}'
        //         data: formData,
        //         async: false,
        //         cache: false,
        //         contentType: false,
        //         enctype: 'multipart/form-data',
        //         processData: false,
        //         success: function(response) {
        //             group = response;
        //             $('#gid').val(group);
        //             $('#g_name').val('');
        //             loadGroup();
        //             assignStd('', 0);
        //             scrollButtom();
        //             $('.ast').css('display', 'block');
        //             $('#g-btn-close').click();
        //             $('.steep_item2').html('<div class="steep_point steep_comp">' +
        //                 '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">' +
        //                 '<path d="M4.125 13.125L9.375 18.375L19.875 7.125" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />' +
        //                 '</svg>' +
        //                 '</div>' +
        //                 '<label class="item_st_label active_text_yt">Create Group</label>');
        //         }
        //     });
        // });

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

                        setTimeout(function() {
                            location.reload();
                        }, 2000);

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

        $(document).on('click', '.sapce_share_btn', function() {
            let id = this.id;
            $('.full_page_overlay2').css('display', 'block');
            $('#shareContentModal').css('display', 'block');
        })

        $(document).on('click', '.contentClose', function() {
            $('.full_page_overlay2').css('display', 'none');
            $('#shareContentModal').css('display', 'none');
        })
    </script>
@endsection
