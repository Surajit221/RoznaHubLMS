<div class="row">
    <input type="hidden" value="{{$category_id}}" id="category_id">
    @foreach($course as $value)
    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
        <div class="card-light">
            <div class="card-img">
                <img src="{{ $value->icon }}"
                    alt="General Knowledge" />
            </div>
            <div class="card-content">
                <span class="course-card-badge">{{ $value->category_name }}</span>
                <h5 class="course-card-title">{{ $value->course_name }}</h5>
                <div class="card-date-length">
                    <span>{{ date('d-m-Y', strtotime($value->start)) }} <span class="card-dot"></span> {{ date('d-m-Y', strtotime($value->end)) }}</span>
                </div>
                <div class="card-button">
                    <button class="card-btn">
                        <span class="card-delete" id="{{$value->course_id}}"><img src="{{ URL::asset('assets/images/create-cource/delete.svg') }}" alt="">Delete</span>
                    </button>
                    <button class="card-btn">
                        <span class="card-edit" id="{{$value->course_id}}"><img src="{{ URL::asset('assets/images/create-cource/edite.svg') }}" alt="">Edit</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- showing page number area start -->
<div class="showing-page-section">
    <div class="showing-page-left-side">
        <span>Showing</span>
        <button>10 <img src="{{ URL::asset('assets/images/create-cource/arrow-down.svg') }}" alt=""></button>
        <span>of {{ $course->total() }}</span>
    </div>
    <div class="showing-page-right-side">
        {{ $course->links() }}
        <!-- <span>First</span>
        <span>1</span>
        <span>2</span>
        <span>3</span>
        <span>4</span>
        <span>Last</span> -->
    </div>
</div>
<!-- showing page number area end -->