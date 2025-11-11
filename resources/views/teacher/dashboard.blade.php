@extends('teacher.layout.teacher')
@section('main-content')
<style>
    .course-card0 {
    	height: 390px;
    	position: relative;
    }
    .course-card0 .card-content{
        position: absolute;
        left:10px;
        bottom:25px;
    }
    .courses-card{
        height:302px;
        position: relative;
    }
    .card-content{
        position: absolute;
        left:10px;
        bottom:25px;
    }
    .card-verified{
        height:326px;
        position: relative;
    }
    .card-verified .card-content{
        position: absolute;
        left:10px;
        bottom:6px;
    }
    .card-light .popular_courses {
    	margin-bottom: 12px;
    	position: relative;
    	width: 100%;
    	height: 190px;
    }
    .category_item{
        cursor:pointer;
    }
    .card-light .card-img {

	width: 100%;
	height: 190px;
}
</style>
<div class="main-content">
    <div class="full_page_overlay">
        <div class="spinner-border text-dark" style="width: 3rem; height: 3rem;" role="status"><span class="visually-hidden">Loading...</span></div>
    </div>
    <!-- Hero banner start -->
    <section class="hero-banner">
        <div class="container-fluid">
            <div class="row custom-row">
                <div class="col-sm-7">
                    <div class="content-left">
                        <h2 class="title">Welcome Back, {{Auth::user()->name}} !!</h2>
                        <h5 class="subtitle">{{Auth::user()->about}}</h5>
                        {{-- <button class="btn btn-update">Upgrade</button> --}}
                    </div>
                </div>
                <div class="col-sm-5">
                    <div class="img-wrapper">
                        <img src="{{ URL::asset('assets/images/welcome-banner-img.png') }}" alt="Welcome Back">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero banner end -->
    <!-- Recomendation section start -->
    {{-- <section class="reconmendation-section">
        <div class="reconmendation-inner">
            <div class="container-fluid p-0">
                <div class="section-title-wrapper">
                    <h3 class="section-title">Recommendation For You</h3>
                </div>
                <div class="recomendation-slider-wrapper">
                    <div class="recomendation-slider">
                        @foreach($category as $value)
                        <div>
                            <div class="box category_item" id="{{$value->id}}">
                                <div class="box-icon">
                                    <img src="{{ URL::asset('assets/images/agriculture-icon.svg') }}"
                                        alt="Agriculture">
                                </div>
                                {{$value->name}}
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
                <div class="row" id="home_course_record">
                    @include('teacher.home_course_record')
                </div>
            </div>
        </div>
    </section> --}}
    <!-- Recomendation section end -->
    <!-- educator section start -->
    <section class="educator-section">
        <div class="educator-inner">
            <div class="container-fluid p-0">
                <div class="section-title-wrapper">
                    <h3 class="section-title">Our Verified Educators</h3>
                </div>
                <div class="row">
                    @foreach($teachers as $value)
                    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                        <div class="card-verified">
                            <div class="card-img">
                                <img src="{{$value->profile}}"
                                    alt="{{$value->teacher_name}}" />
                            </div>
                            <div class="card-content">
                                <h5 class="card-title">{{$value->ins_name}}</h5>
                                <div class="profile-details">
                                    <span class="profile-img">
                                        <img src="{{$value->profile}}"
                                            alt="{{$value->teacher_name}}" class="profile-cir-img">
                                    </span>
                                    <span class="name">{{$value->teacher_name}} </span>
                                    <span class="verify-icon">
                                        <img src="{{ URL::asset('assets/images/verified-icon.svg') }}"
                                            alt="verified" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <!-- <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                        <div class="card-verified">
                            <div class="card-img">
                                <img src="{{ URL::asset('assets/images/card-img12.png') }}"
                                    alt="General Knowledge" />
                            </div>
                            <div class="card-content">
                                <h5 class="card-title">Physics & Science for
                                    middle school & High School</h5>
                                <div class="profile-details">
                                    <span class="profile-img">
                                        <img src="{{ URL::asset('assets/images/card-profile1.png') }}"
                                            alt="Rajendra Sir">
                                    </span>
                                    <span class="name">Rajendra Sir</span>
                                    <span class="verify-icon">
                                        <img src="{{ URL::asset('assets/images/verified-icon.svg') }}"
                                            alt="verified" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                        <div class="card-verified">
                            <div class="card-img">
                                <img src="{{ URL::asset('assets/images/card-img13.png') }}"
                                    alt="General Knowledge" />
                            </div>
                            <div class="card-content">
                                <h5 class="card-title">Physics & Science for
                                    middle school & High School</h5>
                                <div class="profile-details">
                                    <span class="profile-img">
                                        <img src="{{ URL::asset('assets/images/card-profile1.png') }}"
                                            alt="Rajendra Sir">
                                    </span>
                                    <span class="name">Rajendra Sir</span>
                                    <span class="verify-icon">
                                        <img src="{{ URL::asset('assets/images/verified-icon.svg') }}"
                                            alt="verified" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                        <div class="card-verified">
                            <div class="card-img">
                                <img src="{{ URL::asset('assets/images/card-img11.png') }}"
                                    alt="General Knowledge" />
                            </div>
                            <div class="card-content">
                                <h5 class="card-title">Physics & Science for
                                    middle school & High School</h5>
                                <div class="profile-details">
                                    <span class="profile-img">
                                        <img src="{{ URL::asset('assets/images/card-profile1.png') }}"
                                            alt="Rajendra Sir">
                                    </span>
                                    <span class="name">Rajendra Sir</span>
                                    <span class="verify-icon">
                                        <img src="{{ URL::asset('assets/images/verified-icon.svg') }}"
                                            alt="verified" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
    <!-- educator section end -->
    <!-- Collection section start -->
    {{-- <section class="collection-section">
        <div class="collection-inner">
            <div class="container-fluid p-0">
                <div class="section-title-wrapper">
                    <h3 class="section-title">Popular Collections</h3>
                    <a href="#" class="section-header-link">See All</a>
                </div>
                <div class="recomendation-slider-wrapper">
                    <div class="recomendation-slider">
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
    <!-- courses section start -->
    <section class="popular-courses-section">
        <div class="popular-courses-inner">
            <div class="container-fluid p-0">
                {{-- <div class="section-title-wrapper">
                    <h3 class="section-title">My Courses</h3>
                </div> --}}
                {{-- <div class="row">
                    @foreach($popular_courses as $value)
                    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                        <div class="card-light courses-card">
                            <div class="card-img popular_courses">
                                <img src="{{ $value->icon }}"
                                    alt="{{$value->course_name}}" />
                                <div class="watch-badge">
                                    <span class="icon"><img
                                            src="{{ URL::asset('assets/images/watch-icon.svg') }}"
                                            alt="watch">2.5K</span>
                                </div>
                                <div class="questions-badge">
                                    11 Questions
                                </div>
                            </div>
                            <div class="card-content">
                                <h5 class="card-title">{{$value->course_name}}</h5>
                                <div class="profile-details">
                                    <span class="profile-img">
                                        <img src="{{ $value->profile }}"
                                            alt="{{$value->teacher_name}}">
                                    </span>
                                    <span class="name">{{$value->teacher_name}}</span>
                                    <span class="verify-icon">
                                        <img src="{{ URL::asset('assets/images/verified-icon.svg') }}"
                                            alt="verified" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <!-- <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                        <div class="card-light courses-card">
                            <div class="card-img">
                                <img src="{{ URL::asset('assets/images/card-img2.png') }}"
                                    alt="General Knowledge" />
                                <div class="watch-badge">
                                    <span class="icon"><img
                                            src="{{ URL::asset('assets/images/watch-icon.svg') }}"
                                            alt="watch">2.5K</span>
                                </div>
                                <div class="questions-badge">
                                    11 Questions
                                </div>
                            </div>
                            <div class="card-content">
                                <h5 class="card-title">Mathematics Formula</h5>
                                <div class="profile-details">
                                    <span class="profile-img">
                                        <img src="{{ URL::asset('assets/images/card-profile1.png') }}"
                                            alt="Rajendra Sir">
                                    </span>
                                    <span class="name">Rajendra Sir</span>
                                    <span class="verify-icon">
                                        <img src="{{ URL::asset('assets/images/verified-icon.svg') }}"
                                            alt="verified" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                        <div class="card-light courses-card">
                            <div class="card-img">
                                <img src="{{ URL::asset('assets/images/card-img3.png') }}"
                                    alt="General Knowledge" />
                                <div class="watch-badge">
                                    <span class="icon"><img
                                            src="{{ URL::asset('assets/images/watch-icon.svg') }}"
                                            alt="watch">2.5K</span>
                                </div>
                                <div class="questions-badge">
                                    11 Questions
                                </div>
                            </div>
                            <div class="card-content">
                                <h5 class="card-title">Mathematics Formula</h5>
                                <div class="profile-details">
                                    <span class="profile-img">
                                        <img src="{{ URL::asset('assets/images/card-profile1.png') }}"
                                            alt="Rajendra Sir">
                                    </span>
                                    <span class="name">Rajendra Sir</span>
                                    <span class="verify-icon">
                                        <img src="{{ URL::asset('assets/images/verified-icon.svg') }}"
                                            alt="verified" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                        <div class="card-light courses-card">
                            <div class="card-img">
                                <img src="{{ URL::asset('assets/images/card-img4.png') }}"
                                    alt="General Knowledge" />
                                <div class="watch-badge">
                                    <span class="icon"><img
                                            src="{{ URL::asset('assets/images/watch-icon.svg') }}"
                                            alt="watch">2.5K</span>
                                </div>
                                <div class="questions-badge">
                                    11 Questions
                                </div>
                            </div>
                            <div class="card-content">
                                <h5 class="card-title">Mathematics Formula</h5>
                                <div class="profile-details">
                                    <span class="profile-img">
                                        <img src="{{ URL::asset('assets/images/card-profile1.png') }}"
                                            alt="Rajendra Sir">
                                    </span>
                                    <span class="name">Rajendra Sir</span>
                                    <span class="verify-icon">
                                        <img src="{{ URL::asset('assets/images/verified-icon.svg') }}"
                                            alt="verified" />
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div> --}}
            </div>

        </div>
    </section>
    <!-- courses section end -->
</div>
@endsection

@section('script')
<script>
    @if(\Session::has('success'))
        // alert("{{ \Session::get('success') }}")
        $.toast({
            heading: 'Success',
            text: "<span style='font-size:14px'>{{ \Session::get('success') }}</span>",
            icon: 'success',
            bgColor : '#12AF1E',
            // hideAfter : false,
            hideAfter : 2000,
            stack : 20,
            textColor : '#fff',
            textAlign : 'left',
            position : 'top-right'
        });
    @endif

    $(document).on('click', '.category_item', function(){
        let category_id = this.id;
        $('.full_page_overlay').css('display','block');
        $.ajax({
            type:'get',
            url: '/teacher/dashboard',
            data: {category_id},
            success: function(data){
                $('#home_course_record').html(data);
                // console.log(data);
                $('.full_page_overlay').css('display','none');
            }
        })
    })

</script>
@endsection
