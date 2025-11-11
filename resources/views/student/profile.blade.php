@extends('student.layout.student')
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
                        {{-- <a href="#" class="btn btn-light">
                            <span class="icon">
                                <img src="{{ URL::asset('assets/images/share-icon.svg') }}" alt="Share">
                            </span>
                            <span class="btn-value">Share Profile</span>
                        </a> --}}
                        <a href="{{ url('student/edit_profile') }}" class="btn btn-light edit-profile-btn">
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

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Profile details section end -->
        <!-- profile tab section start -->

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
