@extends('teacher.layout.teacher')
@section('main-content')
<style>
    .ui-datepicker-calendar td{
        padding:2px !important;
        margin:0px !important;
    }
    #file_input{
        display:none;
    }
    #course_image_label{
        display:flex;
        flex-direction:column;
        justify-content:center;
        align-items:center;
        cursor: pointer;
    }
    #course_image_label img{
        width:22px;
    }
    .course-img-add-link a img{
        width:22px;
    }
    .custom-input-group{
        position: relative;
    }
    #course_image_label{
        position: relative;
    }
    .invalid{
        border:1px solid #f00;
    }
    .input_error{
        position: absolute;
        left:0;
        bottom: 0;
        color: #f00;
        font-weight:600;
        font-size:14px;
    }
    .input_error2{
        position: absolute;
        left:0;
        bottom: 0;
        color: #f00;
        font-weight:600;
        font-size:14px;
        bottom: -24px
    }
    .input_image_error{
        position: absolute;
        left:0;
        bottom: -25px;
        color: #f00;
        font-weight:600;
        font-size:14px;
    }
    .assign-btn-area{
        display:flex;
        justify-content:flex-end;
    }
    .assign_button_group{
        position: relative;
        margin-right:10px;
    }
    .assign_button_group:last-child{
        margin-right:0px;
    }
    .assign_error{
        position: absolute;
        left:0;
        bottom: -25px;
        color: #f00;
        font-weight:600;
        font-size:14px;
    }
    .input_image_error{
        width:500px;
    }
    .search_image_box{
        display:flex;
        justify-content:flex-start;
        align-items:center;
        flex-wrap:wrap;
        gap: 10px;
    }
    .search_image_item{
        width: 185px;
        height: 150px;
        cursor:pointer;
    }
    .search_image_item img{
        width:100%;
        height:100%;
        object-fit:cover;
        border-radius:10px;
    }
    .load_more {
        text-align: center;
        margin-top: 20px
    }
    .load_more_btn {
        background: #1a1352;
        color: #fff;
        padding: 6px 10px;
        border-radius: 7px;
        display:none;
    }
    .load_more_btn:hover{
        
    }
</style>
<!--search image popup section start -->
<div class="popup-full-wrapper popup-search-image-full-wrapper">
    <div class="popup-wraper">
        <div class="popup-add-course-main-area">
            <div class="popup-add-coure-header">
                <div class="popup-add-coure-header-left">
                    <span>Search Image</span>
                </div>
                <div class="popup-add-coure-header-right">
                    <span class="cross-area" id="popupCross2"><img src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                </div>
            </div>
            <div class="search-area-and-save-btn-area">
                <div class="student-search-area">
                    <input type="search" placeholder="Search Image Here" class="student-search" id="image_search">
                    <span><img src="{{ URL::asset('assets/images/create-cource/search-icon.svg') }}" alt=""></span>
                </div>
                <div class="popup-add-course-save-btn-area">
                    <button class="add-course-save-btn save-btn" id="popupSearch" onclick="search_image_api()">Search</button>
                </div>
            </div>
            <div class="group-student-list popup-group-student-list ">
                <div class="search_image_box"></div>
                <input type="hidden" id="query_hit"/>
                <input type="hidden" id="total_hits"/>
                <input type="hidden" id="show_hits"/>
                <input type="hidden" id="page_number"/>
                <div class="load_more"><button class="load_more_btn" onclick="search_image_api()">Load more</button></div>
            </div>
        </div>
    </div>
</div>
<!--search image popup section end ---->
<!--assain student popup section start -->
<div class="popup-full-wrapper popup-add-course-full-wrapper">
    <div class="popup-wraper">
        <div class="popup-add-course-main-area">
            <div class="popup-add-coure-header">
                <div class="popup-add-coure-header-left">
                    <span>Group 1 <b>|</b> All Students</span>
                </div>
                <div class="popup-add-coure-header-right">
                    <span class="cross-area" id="popupCross"><img src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                </div>
            </div>
            <div class="search-area-and-save-btn-area">
                <div class="student-search-area">
                    <input type="search" placeholder="Search Student Here" class="student-search">
                    <span><img src="{{ URL::asset('assets/images/create-cource/search-icon.svg') }}" alt=""></span>
                </div>
                <div class="popup-add-course-save-btn-area">
                    <button class="add-course-save-btn save-btn" id="popupSave">Save</button>
                </div>
            </div>
            <div class="group-student-list popup-group-student-list ">
                <span class=" student-list-header">
                    <span class="group-student-name">name</span>
                    <span class="group-student-email">email</span>
                    <span class="group-student-remove" >
                        <span class="checkbox-area">
                            <input type="checkbox" id="student-check" class="number-of-date-checkbox prasent-check-box check-bg-gray">
                        </span>
                        <label for="check"> select</label>
                    </span>
                </span>
                @foreach($students_data as $value)
                    <span class="student-details popup-student-details">
                        <span class="group-student-name">{{ $value->name }}</span>
                        <span class="group-student-email">{{ $value->email }}</span>
                        <span class="group-student-remove">
                            <span class="checkbox-area student-check-items">
                                <input type="checkbox" id="student-check-items" value="{{ $value->id }}" class="number-of-date-checkbox prasent-check-box check-bg-gray">
                            </span>
                        </span>
                    </span>
                @endforeach
            </div>
            <div class="popup-footer">
                <div class="showing-page-left-side">
                    <span>Showing</span>
                    <button>10 <img src="{{ URL::asset('assets/images/create-cource/arrow-down.svg') }}" alt=""></button>
                    <span>of {{ $countAllStudent }}</span>
                </div>
                <div class="select-count">
                    <span><B>| </B><span class="student-checked-count">0</span> Selected</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!--assain student popup section end ---->

<!--assain co teacher popup section start -->
<div class="popup-full-wrapper popup-co-teacher-add-course-full-wrapper">
    <div class="popup-wraper">
        <div class="popup-add-course-main-area popup-co-teacher-add-course-main-area">
            <div class="popup-add-coure-header">
                <div class="popup-add-coure-header-left">
                    <span>Assign Co-Teacher</span>
                </div>
                <div class="popup-add-coure-header-right">
                    <span class="cross-area" id="popupcoteacherCross"><img src="{{ URL::asset('assets/images/create-cource/cross.svg') }}" alt=""></span>
                </div>
            </div>
            <div class="search-area-and-save-btn-area">
                <div class="student-search-area">
                    <input type="search" placeholder="Search Student Here" class="student-search">
                    <span><img src="{{ URL::asset('assets/images/create-cource/search-icon.svg') }}" alt=""></span>
                </div>
                <div class="popup-add-course-save-btn-area">
                    <button class="add-course-save-btn save-btn" id="coTeacherPopupSave">Save</button>
                </div>
            </div>
            <div class="group-student-list popup-group-student-list ">
                <span class=" student-list-header co-teacher-list-header">
                    <span class="group-coteacher-name">name</span>
                    <span class="group-coteacher-email">email</span>
                    <span class="group-coteacher-assain" >assign/remove</span>
                    <span class="group-coteacher-add" >add option</span>
                    <span class="group-coteacher-edit" >edit option</span>
                </span>
                @foreach($teachers_data as $value)
                <span class="student-details co-teacher-details">
                    <span class="group-coteacher-name">{{ $value->name }}</span>
                    <span class="group-coteacher-email">{{ $value->email }}</span>
                    <span class="group-coteacher-assain">
                        <span class="checkbox-area teacher-check-items">
                            <input type="checkbox" id="teacher-check-items" value="{{ $value->id }}" class="number-of-date-checkbox prasent-check-box check-bg-gray">
                        </span>
                    </span>
                    <span class="group-coteacher-add">
                        <span class="checkbox-area teacher-add-check-items">
                            <input type="checkbox" id="teacher-add-check-items" value="{{ $value->id }}" class="number-of-date-checkbox prasent-check-box check-bg-gray">
                        </span>
                    </span>
                    <span class="group-coteacher-edit">
                        <span class="checkbox-area teacher-edit-check-items">
                            <input type="checkbox" id="teacher-edit-check-items" value="{{ $value->id }}" class="number-of-date-checkbox prasent-check-box check-bg-gray">
                        </span>
                    </span>
                </span>
                @endforeach
            </div>
            <div class="popup-footer">
                <div class="showing-page-left-side">
                    <span>Showing</span>
                    <button>10 <img src="{{ URL::asset('assets/images/create-cource/arrow-down.svg') }}" alt=""></button>
                    <span>of {{ $countAllTeacher }}</span>
                </div>
                <div class="select-count">
                    <span><B>|</B> <span class="teacher-checked-count">0</span> Selected</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!--assain co teacher popup section end ---->

<div class="main-content">
    <!-- Hero banner start -->
    <section class="hero-banner add-courses-progress-area add-new-course-banner">
        <div class="container-fluid">
            <div class="add-progress-area">
                <div class="page-back-linkandheader">
                    <a href="{{ url('teacher/my_courses') }}" class="back-arrow-link"><img src="{{ URL::asset('assets/images/create-cource/back-arrow-circle.svg') }}" alt=""></a>
                    <span class="gray">My Course > </span>
                    <span>Add New Course</span>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero banner end -->

    <!-- course  save section start -->
    <section class="course-save-section">
        <div class="reconmendation-inner">
            <div class="container-fluid p-0">
                    <!-- information area start -->
                <div class="course-save-main-area">
                    <div class="save-btn-area">
                        <button class="save-btn" id="save_course_details" >Save</button>
                    </div>
                    <div class="row information-bottm-border">
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-5">
                                <div class="form-item">
                                    <label for="exampleFormControlInput1" class="form-label">Category</label>
                                    <div class="custom-input-group">
                                        <select class="form-select form-control category_error" id="category">
                                        <option value="">--Select Category--</option>
                                        @foreach($category as $value)
                                        <option value="{{$value->id}}">{{$value->name}}</option>
                                        @endforeach
                                        </select>
                                        <span class="invalid-message input_error2 category_error_message"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-md-6  col-sm-6 col-12">
                            <span>Course Name</span> <br>
                            <div class="custom-input-group">
                                <input type="text" class="input input-element course_name_error" id="course_name" placeholder="Enter course name">
                                <span class="invalid-message input_error course_name_error_message"></span>
                            </div>
                            <span>End Date</span> <br>
                            <div class="date-input">
                                <input type="text" readonly="true" id="end-date" class="date-input1 input-element end_date_error" placeholder="DD-MM-YYYY">
                                <span class="invalid-message input_error end_date_error_message"></span>
                            </div>
                            
                        </div>
                        <div class="col-xl-5 col-md-6 col-sm-6 col-12">
                            <span>Start Date</span> <br>
                            <div class="date-input">
                                <input type="text" readonly="true" id="start-date" class="date-input1 input-element start_date_error" placeholder="DD-MM-YYYY">
                                <span class="invalid-message input_error start_date_error_message"></span>
                            </div>
                            <span>Course Image</span> <br>
                            <div class="course-img-add-link">
                                <input type="file" name="file" id="file_input" accept="image/png, image/gif, image/jpeg"/>
                                @csrf
                                <label for="file_input" id="course_image_label">
                                    <img src="{{ URL::asset('assets/images/create-cource/circle-plus.svg') }}" alt="">
                                    <span>Upload an Image</span>
                                    <span class="invalid-message input_image_error course_image1_error_message"></span>
                                </label>
                                <a href="javascript:void(0)" onclick="show_search_image_popup()">
                                    <img src="{{ URL::asset('assets/images/create-cource/circle-plus.svg') }}" alt="">
                                    Choose Image from Google
                                </a>
                                <input type="hidden" id="api_image_link"/>
                            </div>
                        </div>
                        
                    </div>

                    <div class="save-btn-area assign-btn-area">
                        <div class="assign_button_group">
                            <button class="group-btn assign-sandtbtn active-btn" id="assignSandtbtn">
                                Assign Student
                            </button>
                            <span class="invalid-message assign_error student_assign_error_message"></span>
                        </div>
                        <div class="assign_button_group">
                            <button class="group-btn assign-sandtbtn" id="assignCoTeacherbtn">
                                Assign Co-Teacher
                            </button>
                            <span class="invalid-message assign_error teacher_assign_error_message"></span>
                        </div>
                    </div>
                        <!-- calender start -->
                        <div class="calendar" id="calendar-popup">
                        <div class="calender-main-content">
                            <div class="year-month">
                                <button><i class="fa-solid fa-angle-left"></i></button>
                                <span>May 2019</span>
                                <button ><i class="fa-solid fa-angle-right"></i></button>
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
            </div>
        </div>
    </section>
    <!-- course save  section end -->



    
</div>
@endsection

@section('script')

<script>
    
    $(document).on('click', '#save_course_details', function(){

        $(this).html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>')

        let category = $('#category').val();
        let course_name = $('#course_name').val();
        let start_date = $('#start-date').val();
        let end_date = $('#end-date').val();
        let uploadedFile = document.getElementById('file_input').files[0];
        let api_image_link = $('#api_image_link').val();
        let csrf_token = $('input[name="_token"]').val();

        let student_select_items = $('#student-check-items');

        var form_data = new FormData();
        form_data.append("category", category);
        form_data.append("course_name", course_name);
        form_data.append("start_date", start_date);
        form_data.append("end_date", end_date);
        form_data.append("api_image_link", api_image_link);
        $('input[id^="student-check-items"').each(function(){
            if(this.checked){
                form_data.append("student_assign[]", $(this).val());
            } 
        });

        $('input[id^="teacher-check-items"').each(function(){
            if(this.checked){
                form_data.append("teacher_assign[]", $(this).val());
            } 
        });

        $('input[id^="teacher-add-check-items"').each(function(){
            if(this.checked){
                form_data.append("teacher_add_option[]", $(this).val());
            } 
        });

        $('input[id^="teacher-edit-check-items"').each(function(){
            if(this.checked){
                form_data.append("teacher_edit_option[]", $(this).val());
            } 
        });

        form_data.append("course_image1", uploadedFile);
        form_data.append('_token', csrf_token);

        $.ajax({
            url: "{{ url('teacher/saved_course') }}",
            type:"POST",
            dataType : 'json',
            processData : false,
            contentType: false,
            data: form_data,
            success: function(response){
                console.log(response);
                $('.input-element').removeClass('invalid');
                $('.invalid-message').html('');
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
                        window.location = "{{ url('teacher/my_courses') }}";
                    }, 2000);
                }else{
                    printErrorMsg(response.error);
                }
                

            },
            complete: function () {
                $('#save_course_details').html('Save');
            }
        });
    });

    function printErrorMsg(msg){
        
        $.each(msg, function(key,value){
            $('.'+key+'_error').addClass('invalid');
            // $.toast('Toast message to be shown');
            
            $('.'+key+'_error_message').html(value);
            if(key == 'course_image1'){
                $('.'+key+'_error_message').html(value[1]);
            }

            
        })
        
        $.toast({
            heading: 'Validation Error',
            text: '<span style="font-size:14px">Please fix the following error.</span>',
            icon: 'error',
            bgColor : '#C32F0F',
            // hideAfter : false,
            hideAfter : 5000,
            stack : 15,
            textColor : '#fff',
            textAlign : 'left',
            position : 'top-right'
        });
    }

    $(function(){
        
        var startDate;
        var endDate;

        $("#start-date").datepicker({
            numberOfMonths:1,
            showOn: "button",
            buttonImage: "{{ URL::asset('assets/images/calendar2.png') }}",
            buttonText: "Show Calendar",
            dateFormat: "dd-mm-yy",
            changeYear: true,
            changeMonth: true,
            
        });
        $("#end-date").datepicker({
            numberOfMonths:1,
            showOn: "button",
            buttonImage: "{{ URL::asset('assets/images/calendar2.png') }}",
            buttonText: "Show Calendar",
            dateFormat: "dd-mm-yy",
            changeYear: true,
            changeMonth: true,
            
        });

        $('#start-date').change(function(){
            startDate = $(this).datepicker('getDate');
            $('#end-date').datepicker('option', 'minDate', startDate);
        });

        $('#end-date').change(function(){
            endDate = $(this).datepicker('getDate');
            $('#start-date').datepicker('option', 'maxDate', endDate);
        });
        
        $("#student-check").click(function(){
            $('.student-check-items input:checkbox').not(this).prop('checked', this.checked);
            var student_checked_count = $('.student-check-items input:checkbox:checked').length;
            $('.student-checked-count').html(student_checked_count);
        });


        var studentCheckBoxes = $('.student-check-items input[type="checkbox"]');
        
        studentCheckBoxes.change(function(){
            var student_checked_count = studentCheckBoxes.filter(':checked').length;
            
            $('.student-checked-count').html(student_checked_count);
        });

        var teacherCheckBoxes = $('.teacher-check-items input[type="checkbox"]');
        
        teacherCheckBoxes.change(function(){
            var teacher_checked_count = teacherCheckBoxes.filter(':checked').length;
            
            $('.teacher-checked-count').html(teacher_checked_count);
        });

    });
    
    function show_search_image_popup(){
        $('.search_image_box').empty();
        $('#image_search').val('');
        $('#total_hits').val('');
        $('#show_hits').val('');
        $('#page_number').val('');
        $('.load_more_btn').css('display','none');
        $('.popup-search-image-full-wrapper').fadeIn();
        $('body').css('overflow', 'hidden');
    }
    
    $('#popupCross2').on('click', function() {
      $('.popup-search-image-full-wrapper').fadeOut();
      $('body').css('overflow', 'auto'); 
    });

    
    async function search_image_api(){
        let page = 0;
        let query = $('#image_search').val();
        let query_hit = $('#query_hit').val();
        if(query == query_hit){
            page = $('#page_number').val() == '' ? 1 : parseInt($('#page_number').val())+parseInt(1);
        }else{
            page = 1;
            $('.search_image_box').empty();
        }
        
        if(parseInt(page) > 1){
            $('.load_more_btn').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');
        }else{
            $('#popupSearch').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');    
        }
        
        
        $('#query_hit').val(query)
        
        let headersList = {
         "Accept": "*/*",
         "User-Agent": "Thunder Client (https://www.thunderclient.com)"
        }
        
        let response = await fetch("https://pixabay.com/api/?key=41734543-3f9928ea9949c779f9e7b2a70&q="+query+"&image_type=photo&per_page=50&page="+page, { 
          method: "GET",
          headers: headersList
        });
        
        let data = await response.json();
        let show_hits = 0;
        if(query == query_hit){
            show_hits = $('#show_hits').val() == '' ? 0 : $('#show_hits').val();
        }
        
        let images = data.hits
        let countHits = parseInt(Object.keys(images).length) + parseInt(show_hits);
        $('#total_hits').val(data.totalHits);
        $('#show_hits').val(countHits);
        $('#page_number').val(page);
        let image_data = '';
        $.each(images, function(key,val){
            // console.log(key);
            image_data += `
                <div class="search_image_item">
                    <img src="${val.previewURL}"/>
                </div>
            `;
        })
        $('.search_image_box').append(image_data);
        if(parseInt(data.totalHits) == parseInt(countHits)){
            $('.load_more_btn').css('display','none');
        }else{
            $('.load_more_btn').css('display','inline-block');
        }
        console.log(data);
        if(parseInt(page) > 1){
            $('.load_more_btn').html('Load more');
        }else{
            $('#popupSearch').html('Search');    
        }
        
    }
    
    $(document).on('click', '.search_image_item img', function(){
        $('.popup-search-image-full-wrapper').fadeOut();
        $('body').css('overflow', 'auto'); 
        let image_link = $(this).attr('src');
        $('#api_image_link').val(image_link);
    })

</script>
@endsection