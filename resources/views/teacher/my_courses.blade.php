@extends('teacher.layout.teacher')
@section('main-content')
    <style>
        #course_search_loading {
            position: absolute;
            top: 10px;
            right: 10px;
            display: none;
        }

        .card-light .card-img {

            width: 100%;
            height: 190px;
        }
    </style>
    <div class="main-content">
        <div class="full_page_overlay">
            <div class="spinner-border text-dark" style="width: 3rem; height: 3rem;" role="status"><span
                    class="visually-hidden">Loading...</span></div>
        </div>
        <!-- Hero banner start -->
        <section class="hero-banner mycourses-search-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xxl-6 col-xl-4 col-md-4 col-sm-12">
                        <div class=" search-box-area">
                            <input type="search" class="mycourses-search-box" placeholder="Search courses here">
                            <span class="search-icon"><img
                                    src="{{ URL::asset('assets/images/create-cource/search-icon.svg') }}"
                                    alt=""></span>
                            <div id="course_search_loading" class="spinner-border text-dark"
                                style="width: 2rem; height: 2rem;" role="status"><span
                                    class="visually-hidden">Loading...</span></div>
                        </div>
                    </div>
                    <div class=" d-flex justify-content-end custom-flex col-xxl-6 col-xl-8 col-md-8 col-sm-12">
                        {{-- <a href="create-course.html" class="course-collection-btn">Your Course Collection <span
                                class="course-collection-dropdown"><img
                                    src="{{ URL::asset('assets/images/create-cource/round-dropdown.svg') }}"
                                    alt=""></span></a> --}}
                        <a href="{{ url('/teacher/add_new_course') }}" class="new-course-btn"><span
                                class="new-course-add"><img
                                    src="{{ URL::asset('assets/images/create-cource/plus-icon.svg') }}"
                                    alt=""></span>Add New Course </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Hero banner end -->

        <!-- Collection section start -->
        {{-- <section class="collection-section">
        <div class="collection-inner">
            <div class="container-fluid p-0">
                <div class="section-title-wrapper">
                    <h3 class="section-title">Popular Collections</h3>
                    <a href="#" class="section-header-link">See All</a>
                </div>
                <div class="recomendation-slider-wrapper popular-collection-slider">
                    <div class="popular-slider">
                        <div>
                            <div class="collection-box">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/collection-img1.png') }}"
                                        alt="collection-img">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="collection-box">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/collection-img2.png') }}"
                                        alt="collection-img">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="collection-box">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/collection-img3.png') }}"
                                        alt="collection-img">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="collection-box">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/collection-img4.png') }}"
                                        alt="collection-img">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="collection-box">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/collection-img1.png') }}"
                                        alt="collection-img">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="collection-box">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/collection-img2.png') }}"
                                        alt="collection-img">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="collection-box">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/collection-img3.png') }}"
                                        alt="collection-img">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="collection-box">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/collection-img4.png') }}"
                                        alt="collection-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
        <!-- Collection section end -->
        <!-- my course  section start -->
        <section class="reconmendation-section">
            <div class="reconmendation-inner">
                <div class="container-fluid p-0">
                    <div class="section-title-wrapper">
                        <h3 class="section-title">My course</h3>
                    </div>
                    <div class="recomendation-slider-wrapper">
                        <div class="my-course-slider">
                            @foreach ($category as $value)
                                <div>
                                    <div class="box course_category" id="{{ $value->id }}">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/agriculture-icon.svg') }}"
                                                alt="Agriculture">
                                        </div>
                                        {{ $value->name }}
                                    </div>
                                </div>
                            @endforeach

                            <!-- <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/law-icon.svg') }}" alt="Law">
                                        </div>
                                        Law
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/science-icon.svg') }}"
                                                alt="Sciences">
                                        </div>
                                        Sciences
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/economy-icon.svg') }}" alt="Economy">
                                        </div>
                                        Economy
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/english-icon.svg') }}"
                                                alt="English Language">
                                        </div>
                                        English Language
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/arts-icon.svg') }}" alt="Arts">
                                        </div>
                                        Arts
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/math-icon.svg') }}" alt="Math">
                                        </div>
                                        Math
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/geography-icon.svg') }}"
                                                alt="Geography">
                                        </div>
                                        Geography
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/humanity-icon.svg') }}"
                                                alt="Humanities">
                                        </div>
                                        Humanities
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/it-icon.svg') }}" alt="IT">
                                        </div>
                                        IT
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/general-intrest-icon.svg') }}"
                                                alt="General Interest">
                                        </div>
                                        General Interest
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/education-icon.svg') }}"
                                                alt="Education">
                                        </div>
                                        Education
                                    </div>
                                </div>
                                <div>
                                    <div class="box">
                                        <div class="box-icon">
                                            <img src="{{ URL::asset('assets/images/engineering-icon.svg') }}"
                                                alt="Engineering">
                                        </div>
                                        Engineering
                                    </div>
                                </div> -->
                        </div>
                    </div>
                    <div class="row course-data">

                    </div>
                </div>
            </div>
        </section>
        <!-- my course  section end -->


    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).on('click', '.pagination li a', function(event) {
            event.preventDefault();

            var page = $(this).attr('href').split('page=')[1];
            // var page = $(this).attr('href');
            // alert(page);
            fetch_data(page);
        })

        $(document).on('click', '.course_category', function(event) {

            let category = this.id;
            // alert(category);
            //fetch_data2(category);
            fetch_data('', category);
        })

        $(document).on('keypress', '.mycourses-search-box', function(e) {
            //alert(e.keyCode);
            if (e.keyCode == 13) {
                let course_name = $(this).val();

                fetch_data(course_name);
            }
        })

        function fetch_data(data, cat = '') {
            // alert(page);
            $('.full_page_overlay').css('display', 'block');
            $.ajax({
                url: '/teacher/coursefind',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    data: data,
                    cat: cat
                },
                dataType: 'text',
                success: function(d) {
                    $('.course-data').html(d);
                    $('.full_page_overlay').css('display', 'none');
                }
            })
        }

        fetch_data('');

        function fetch_data2(category) {
            // alert(page);
            $('.full_page_overlay').css('display', 'block');
            $.ajax({
                type: 'get',
                url: '/teacher/my_courses',
                data: {
                    category
                },
                success: function(data) {
                    $('.course-data').html(data);
                    $('.full_page_overlay').css('display', 'none');
                }
            })
        }

        function fetch_data3(course_name) {
            // alert(page);
            $('#course_search_loading').css('display', 'block');
            $.ajax({
                type: 'get',
                url: '/teacher/my_courses',
                data: {
                    course_name
                },
                success: function(data) {
                    $('.course-data').html(data);
                    $('#course_search_loading').css('display', 'none');
                }
            })
        }

        $(document).on('click', '.edit', function() {
            let course_id = this.id;
            window.location = "{{ url('teacher/edit_course') }}/" + course_id;
        })

        $(document).on('click', '.delete', function() {
            let course_id = this.id;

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
                    $('.full_page_overlay').css('display', 'block');
                    $.ajax({
                        type: 'get',
                        url: '/teacher/courseDel',
                        data: {
                            course_id
                        },
                        success: function(data) {
                            $('.course-data').html(data);
                            $('.full_page_overlay').css('display', 'none');
                            fetch_data('');
                            Swal.fire({
                                title: "Deleted!",
                                text: "Your file has been deleted.",
                                icon: "success"
                            });
                        }
                    })

                }
            });


        })
    </script>
@endsection
