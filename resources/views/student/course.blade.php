@extends('student.layout.student')
@section('main-content')
    <div class="main-content">
        <div class="row">
            @foreach ($data as $item)
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">
                    {{-- @if (env('APP_ENV') == 'local')
                        <a href="http://192.168.29.191:5000/elevate_courses_view?id=1&cid={{ $item['id'] }}&uid={{ Auth::user()->uid }}"
                            target="_blank">
                        @else
                            <a href="https://new.roznahub.com/elevate_courses_view?id=6&cid={{ $item['id'] }}&uid={{ Auth::user()->uid }}"
                                target="_blank">
                    @endif --}}

                    <div class="card-light">
                        <div class="card-img">
                            <img src="{{ asset($item['icon']) }}" alt="{{ $item['name'] }}">
                        </div>
                        <div class="card-content">
                            <span class="course-card-badge">{{ $item['category'] }}</span>
                            <h5 class="course-card-title">{{ $item['name'] }}</h5>
                            <div class="card-date-length">
                                <span>{{ date('d-M-Y', strtotime($item['start'])) }} <span class="card-dot"></span>
                                    {{ date('d-M-Y', strtotime($item['end'])) }}</span>
                            </div>

                        </div>
                    </div>
                    {{-- </a> --}}
                </div>
            @endforeach
        </div>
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
