@extends('student.layout.student')
@section('main-content')
    <div class="full_page_overlay2"></div>
    <div class="main-content">
        <!-- Share content Modal -->
        <!-- Hero banner start -->
        <section class="hero-banner mycourses-search-area ">
            <div class="container-fluid">
                <div class=" search-quizz-area">
                    <div class="select-courses-here">

                        <!-- <input type="search" class="assignment-list-search quizz-search-input" placeholder="Test">
                                    <span class="assignment-search-list-dropdown ">
                                        <i class="fa-solid fa-angle-down"></i>

                                    </span> -->
                    </div>
                    {{-- <form action="/teacher/space_join">
                        <div class="add-speac-btn" style="display: flex">
                            <input type="number" name="code" class="form-control" style="background-color: #fff" required>
                            <button>Join with code</button>
                        </div>
                    </form> --}}
                    {{-- <div class="add-speac-btn" id="addSpacebtn">
                        <button><i class="fa-solid fa-plus"></i> Add space</button>
                    </div>
                </div> --}}
                </div>
        </section>


        <!-- Hero banner end -->

        <!--speac card area start -->
        <section class="hero-banner mycourses-search-area rozna-sheif-area">
            <div class="container-fluid">
                <div class="row">
                    @foreach ($pre as $item)
                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                            <div class="card"
                                style="box-shadow: 0px 4px 23px 0px rgba(0, 0, 0, 0.0705882353); background: #FFFFFF; border-radius: 20px; padding: 8px 8px 24px 8px; margin-bottom: 24px;">
                                <div class="card-img rozna-sheif-card-img">
                                    @if (env('APP_ENV') == 'local')
                                        <a href="http://192.168.29.191:5000/elevate_views?id={{ $item->id }}&uid={{ Auth::user()->uid }}"
                                            target="_blank">
                                        @else
                                            <a href="https://new.roznahub.com/elevate_views?id={{ $item->id }}&uid={{ Auth::user()->uid }}"
                                                target="_blank">
                                    @endif
                                    <img style="border-radius: 20px; height: 400px; width:100%"
                                        src="{{ asset('https://www.roznahub.com/admin/hub/' . $item->icon) }}"
                                        alt="{{ $item->name }}">
                                    <div class="watch-badge sheif-card-watch-badge mt-2">
                                        <span class="icon"><img src="{{ URL::asset('assets/images/watch-icon.svg') }}"
                                                alt="watch">{{ $item->views }}</span>
                                    </div>
                                    </a>
                                </div>
                                <div class="card-content view_book_title">
                                    {{-- <h5 class="card-title">{{ $item->name }}</h5> --}}
                                    <span class="sheif-card-head">{{ $item->auther_name }}</span>
                                    <div class="profile-details">
                                        <span class="sheif-card-details">{{ $item->name }}</span>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>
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
                        <span>Add Space</span>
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
                        <div class="wall-space-area space-area-type" id="wall-space-area" data-toggle="tooltip"
                            data-placement="top" title="Click to select Wall Space">
                            <span class="rozna-wall-img"><img
                                    src="{{ URL::asset('assets/images/rozna-space/wall-space.png') }}"
                                    alt=""></span>
                            <span class="wall-space-head">Wall Space</span> <br>
                            <span class="wall-space-content">create random posts, collaborate with classmates or
                                teachers</span>
                        </div>
                        <input type="radio" name="space_area_type" value="1" class="space_area_radio" checked
                            id="wall_space">
                        <div class="content-space-area space-area-type" id="content-space-area" data-toggle="tooltip"
                            data-placement="top" title="Click to select Content Space">
                            <span class="rozna-wall-img"><img
                                    src="{{ URL::asset('assets/images/rozna-space/wall-space.png') }}"
                                    alt=""></span>
                            <span class="wall-space-head">Content Space</span> <br>
                            <span class="wall-space-content">create random posts, collaborate with classmates or
                                teachers</span>
                        </div>
                        <input type="radio" name="space_area_type" value="2" class="space_area_radio"
                            id="content_space">
                        <span class="invalid-message input_error space_type_error_message"></span>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===================================================== -->
        <!-- =============add space section end=================== -->
        <!-- ===================================================== -->


    </div>
@endsection
