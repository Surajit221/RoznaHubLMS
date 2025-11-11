@extends('teacher.layout.teacher')
@push('js-code')
    <script>
        $(document).on('click', '.r_cover', function() {
            var id = $(this).data('id');
            window.location = "/teacher/create_resource/step1?id=" + id;
        })
        $(document).on('click', '.cuss', function() {
            var id = $(this).data('id');
            if({{env('APP_ENV') == 'local'}}){
                window.location = "http://192.168.29.191:5000/elevate_courses_view?id=1&cid="+id+"&uid={{ Auth::user()->uid }}";
            }else{
                window.location = "https://new.roznahub.com/elevate_courses_view?id=1&cid="+id+"&uid={{ Auth::user()->uid }}";
            }
        })
    </script>
@endpush
@section('main-content')
    <div class="main-content">
        <!-- Profile details section start -->
        <section class="profile-details-wrapper">
            <div class="profile-details-inner">
                <div class="profile-details-top">
                    <div class="cover-img">
                        @if ($user->cover)
                            <img src="{{ $user->cover }}" alt="cover-img" />
                        @else
                            <img src="{{ URL::asset('assets/images/cover-img.png') }}" alt="cover-img" />
                        @endif
                    </div>
                    <div class="profile-options-wrapper">
                        <a href="#" class="btn btn-light">
                            <span class="icon">
                                <img src="{{ URL::asset('assets/images/share-icon.svg') }}" alt="Share">
                            </span>
                            <span class="btn-value">Share Profile</span>
                        </a>
                        <a href="{{ url('teacher/edit_profile') }}" class="btn btn-light edit-profile-btn">
                            <span class="icon">
                                <img src="{{ URL::asset('assets/images/edit-icon.svg') }}" alt="edit">
                            </span>
                            <span class="btn-value">Edit Profile</span>
                        </a>
                    </div>
                </div>
                <div class="profile-details-bottom">
                    <div class="row">
                        <div class="col-lg-6 col-md-8 col-sm-10">
                            <div class="profile-info">
                                <div class="profile-photo">
                                    <img src="{{ $user->profile }}" alt="profile-photo" />
                                </div>
                                <div class="profile-meta">
                                    <h4 class="name">{{ $user->name }}</h4>
                                    <p class="description">{{ $user->about }}</p>
                                </div>
                                <div class="profile-statistics">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-3 col-6">
                                            <div class="stats-box">
                                                <span class="stats-count">{{ count(collect($c)) }}</span>
                                                <span class="stats-label">Courses</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-3 col-6">
                                            <div class="stats-box">
                                                <span class="stats-count">{{ count(collect($s)) }}</span>
                                                <span class="stats-label">Spaces</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-3 col-6">
                                            <div class="stats-box">
                                                <span class="stats-count">{{ count(collect($l)) }}</span>
                                                <span class="stats-label">L&R</span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-3 col-6">
                                            <div class="stats-box">
                                                <span class="stats-count">{{ count(collect($n)) }}</span>
                                                <span class="stats-label">Notes</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Profile details section end -->
        <!-- profile tab section start -->
        <section class="product-tab-wrapper profile-tab-wrapper">
            <ul class="nav nav-pills mb-3 product-list-tab" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-quiz-tab" data-bs-toggle="pill" data-bs-target="#pills-quiz"
                        type="button" role="tab" aria-controls="pills-quiz" aria-selected="true">Courses</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-collection-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-collection" type="button" role="tab" aria-controls="pills-collection"
                        aria-selected="false">Spaces</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-presentation-lr-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-presentation-lr" type="button" role="tab"
                        aria-controls="pills-presentation-lr" aria-selected="false">L&R</button>
                </li>
                {{-- <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-courses-tab" data-bs-toggle="pill" data-bs-target="#pills-courses"
                        type="button" role="tab" aria-controls="pills-courses" aria-selected="false">Notes</button>
                </li> --}}
            </ul>
            <div class="tab-content product-list-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-quiz" role="tabpanel" aria-labelledby="pills-quiz-tab"
                    tabindex="0">
                    <div class="row">
                        @foreach ($c as $item)
                            @php
                                $icon = $item->icon ? asset($item->icon) : env('COURSE_IMG');
                            @endphp
                            <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                                <div class="card-light cuss" data-id="{{$item->id}}">
                                    <div class="card-img">
                                        <img src="{{ $icon }}" alt="General Knowledge">
                                    </div>
                                    <div class="card-content">
                                        <span class="course-card-badge">{{ $item->category }}</span>
                                        <h5 class="course-card-title">{{ $item->name }}</h5>
                                        <div class="card-date-length">
                                            <span>{{ date('d M, Y', strtotime($item->start)) }} <span
                                                    class="card-dot"></span>
                                                {{ date('d M, Y', strtotime($item->end)) }}</span>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-collection" role="tabpanel" aria-labelledby="pills-collection-tab"
                    tabindex="0">
                    <div class="row">
                        @foreach ($s as $value)
                            @php
                                $id = $value->id;
                                if ($value->layout == 1) {
                                    $url = "wall_space_view/$id";
                                } else {
                                    $url = "content_space_view/$id";
                                }
                            @endphp
                            <!-- rozna sheif card -->
                            <div class=" col-xxl-3 col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                                <div class="card-light" style="height: unset;">
                                    <a href="{{ url('/teacher/') }}/{{ $url }}"
                                        style="width:283px;height:174px">
                                        <div class="rozna-sheif-card-img"
                                            style="width:100%;height:180px;text-align:center">
                                            <img src="{{ $value->background }}" style=""
                                                alt="General Knowledge" />
                                        </div>
                                    </a>

                                    <div class="card-content">
                                        <div class="speac-card-main-content">
                                            <div class="space-card-header">
                                                <a href="{{ url('/teacher/') }}/{{ $url }}">
                                                    <span class="speac-card-title">{{ $value->name }}</span>
                                                </a>
                                                {{-- <button class="speac-card-function-btn" id="speaccardbtn"
                                                    data-space_id="{{ $value->id }}">
                                                    <img src="{{ URL::asset('assets/images/rozna-space/three-dot.svg') }}"
                                                        alt="">
                                                </button>
                                                <div class="card-share-area active-card_{{ $value->id }}">
                                                    <button class="sapce_delete_btn" id="space_delete-{{ $value->id }}"><img
                                                            src="{{ URL::asset('assets/images/rozna-space/circle-x-mark.svg') }}"
                                                            alt=""> delete</button>
                                                    <button class="sapce_share_btn" id="space_share-{{ $value->id }}"><img
                                                            src="{{ URL::asset('assets/images/rozna-space/share-icon.svg') }}"
                                                            alt="">share</button>
                                                </div> --}}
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
                                                    {{-- <button class="publish-btn" id="publish_btn-{{ $value->id }}">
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
                                                    </button> --}}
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
                <div class="tab-pane fade" id="pills-presentation-lr" role="tabpanel"
                    aria-labelledby="pills-presentation-lr-tab" tabindex="0">
                    <div class="row">
                        @php
                            $data = '';
                            foreach ($l as $r) {
                                $cover = $r->cover ? asset($r->cover) : url('assets/l_r/images/logo-dark.svg');
                                if ($r->type == 1) {
                                    $type = '<span class="badge-orange">Audio</span>';
                                } elseif ($r->type == 2) {
                                    $type = '<span class="badge-purple">Video</span>';
                                } else {
                                    $type = '<span class="badge-green">Text</span>';
                                }
                                $data .=
                                    '<div class="col-xxl-3 col-lg-4  col-sm-6 card-col">
                <div class="card-light courses-card" style="position: relative;">
                <div class="popupMenu" id="popupMenu' .
                                    $r->id .
                                    '">
            <ul>

            </ul>
            </div>
                    <div class="card-img">
                        <img class="r_cover" data-id="' .
                                    $r->id .
                                    '" src="' .
                                    $cover .
                                    '" alt="General Knowledge">


                    </div>
                    <div class="card-content">
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <h5 class="card-title" style="height: 40px">' .
                                    $r->title .
                                    '
                                </h5>
                            </div>

                        </div>
                        <div class="d-flex justify-content-between  flex-wrap  mb-3 course-badge">
                            <div class="badge-group mb-2">
                                ' .
                                    $type .
                                    '
                            </div>
                            <div>
                                <span class="badge-yellow">Level ' .
                                    $r->level .
                                    '</span>
                            </div>

                        </div>

                        <div class="mb-4">
                            <span class="badge-skyblue">' .
                                    $r->category .
                                    '</span>
                        </div>
                        <div class="d-flex justify-content-between  flex-wrap profile_info">
                            <p>Created By: <span>' .
                                    $r->user_name .
                                    '</span>
                            </p>

                            <div class="course_details">
                                <span>' .
                                    $r->word_count .
                                    ' Wrods</span>
                                <span>' .
                                    $r->duration .
                                    ' Min</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
                            }
                        @endphp
                        {!! $data !!}
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-courses" role="tabpanel" aria-labelledby="pills-courses-tab"
                    tabindex="0">Courses</div>
            </div>
        </section>
        <!-- profile tab section end -->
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
    </script>
@endsection
