@extends('student.layout.student')
@section('main-content')
    <style>

    </style>
    <div class="main-content">
        <!-- Hero banner start -->
        <!-- Hero banner end -->

        <!-- rozna card area start -->
        <section class="hero-banner mycourses-search-area rozna-sheif-area">
            <div class="container-fluid">
                <div class="row">
                    @foreach ($data as $item)
                        <!-- rozna sheif card -->
                        <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                            <div class="card"
                                style="box-shadow: 0px 4px 23px 0px rgba(0, 0, 0, 0.0705882353); background: #FFFFFF; border-radius: 20px; padding: 8px 8px 24px 8px; margin-bottom: 24px;">
                                <div class="card-img rozna-sheif-card-img">
                                    <a href="/student/rozna_shelf_view/{{$item->id}}">
                                        <img style="border-radius: 20px;"
                                            src="https://www.roznahub.com/admin/admin/cover_pic/{{ $item->cover_pic }}"
                                            alt="General Knowledge" />
                                        <div class="watch-badge sheif-card-watch-badge mt-2">
                                            <span class="icon"><img src="{{ URL::asset('assets/images/watch-icon.svg') }}"
                                                    alt="watch">{{$item->views}}</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="card-content">
                                    <span class="sheif-card-head">{{ $item->auth_name }}</span>
                                    <div class="profile-details">
                                        <span class="sheif-card-details">{{ $item->name }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- rozna sheif card -->
                    @endforeach
                </div>

            </div>
        </section>
        <!-- rozna card area start -->

        <!-- showing page number area start -->
        {{-- <div class="showing-page-section">
            <div class="showing-page-left-side">
                <span>Showing</span>
                <button>10 <img src="{{ URL::asset('assets/images/create-cource/arrow-down.svg') }}"
                        alt=""></button>
                <span>of 100</span>
            </div>
            <div class="showing-page-right-side">
                <span>First</span>
                <span>1</span>
                <span>2</span>
                <span>3</span>
                <span>4</span>
                <span>Last</span>
            </div>
        </div> --}}
        <!-- showing page number area end -->
    </div>
@endsection

@section('script')
    <script></script>
@endsection
