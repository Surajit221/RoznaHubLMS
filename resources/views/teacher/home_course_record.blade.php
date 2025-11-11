@php
$recommendation_course_array = json_decode(json_encode($recommendation_course), true);
@endphp
@if(count($recommendation_course_array))
    @foreach($recommendation_course as $value)
    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
        <div class="card-light course-card0">
            <div class="card-img">
                <img src="{{$value->icon}}"
                    alt="General Knowledge" />
            </div>
            <div class="card-content">
                <span class="card-badge">{{$value->category_name}}</span>
                <span class="card-activity">7 Activities</span>
                <h5 class="card-title">{{$value->course_name}}</h5>
                <div class="profile-details">
                    <span class="profile-img">
                        <img src="{{ $value->teacher_image }}"
                            alt="Rajendra" class="profile-cir-img">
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
@else
    <h3 style="color:red;text-align:center">Course not found!</h3>
@endif
