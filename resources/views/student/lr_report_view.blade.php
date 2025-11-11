<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('assets/images/favicon.png') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/bootstrap.min.css') }}">
    <!-- Slick css -->
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/slick.min.css') }}" />
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/style.css') }}">
    <!-- Custom css -->

    <!--Select2 Menu CSS-->
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/custom.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/slider.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/common.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/home.css') }}">
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/rozna-l-r.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>L&R Report Detils</title>
</head>

<body>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <div class="top-header">
                        <div class="header d-flex justify-content-between align-items-center">
                            <div class="d-flex">
                                <a href="#!" class="icon text-center" onclick="history.back()">
                                    <img clas="img-fluid me-0" src="{{ url('assets/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>
                                <span class="ps-3 fs-3 asignment-header">{{ $as->name }}</span>
                            </div>


                        </div>
                    </div>
                    <div class="main-content" style="min-height: 92vh;">
                        {{-- <div class="top_statistic_wrapper">
                            <div class="row">
                                <div class="col-md-6 col-xl-3">
                                    <div class="top_statistic d-flex">
                                        <div class="pe-3">
                                            <img src="../assets/images/icon/profile-2user.svg" width="64"
                                                srcset="">
                                        </div>
                                        <div class="statistic_content">
                                            <p>345</p>
                                            <span>Total Students</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xl-3">
                                    <div class="top_statistic d-flex">
                                        <div class="pe-3">
                                            <img src="../assets/images/icon/attendence.svg" width="64"
                                                srcset="">
                                        </div>
                                        <div class="statistic_content">
                                            <p>125</p>
                                            <span>Total attendee</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xl-3">
                                    <div class="top_statistic d-flex">
                                        <div class="pe-3">
                                            <img src="../assets/images/icon/absense.svg" width="64" srcset="">
                                        </div>
                                        <div class="statistic_content">
                                            <p>23</p>
                                            <span>Total absent</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="table-responsive rozna_table reports">
                                    <table class="table table-borderless">
                                        <thead class="mb-3">
                                            <tr>
                                                <th class="text-start" scope="col">Resouces Name</th>
                                                <th scope="col">Target Words</th>
                                                <th scope="col">Complete Words</th>
                                                <th scope="col">Score</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($res as $item)
                                                @php
                                                    $sc = 0;
                                                    $date1 = new DateTime($item->start); // First date
                                                    $date2 = new DateTime($item->end); // Second date
                                                    $interval = $date1->diff($date2);
                                                    //$spent = $interval->format('%d days, %h hours, %i minutes, %s seconds');
                                                    $spent = $interval->format('%i minutes, %s seconds');
                                                    if ($item->score > 0) {
                                                        $sc = ($item->score / $item->total) * 100;
                                                        $sc = round($sc);
                                                    }
                                                @endphp
                                                <tr>
                                                    <td class="text-start">{{ $item->title }}</th>
                                                    <td>{{$as->words}}</td>
                                                    @if ($sc >= $as->passing)
                                                    <td>{{$item->word}}</td>
                                                        <td>
                                                            <span class="badge-green"><img
                                                                    src="{{ url('assets/images/icon/dot-green.svg') }}"
                                                                    alt="" srcset="">
                                                                {{ $item->score }}/{{ $item->total }}</span>

                                                            <small class="d-block">Time spent
                                                                {{ $spent }}</small>
                                                        </td>
                                                    @else
                                                    <td>0</td>
                                                        <td>
                                                            <span class="badge-red"><img
                                                                    src="{{ url('assets/images/icon/dot-red.svg') }}"
                                                                    alt="" srcset="">
                                                                {{ $item->score }}/{{ $item->total }}</span>

                                                            <small class="d-block">Time spent
                                                                {{ $spent }}</small>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Jquery Js -->
        <script src="{{ url('assets/std_lr/js/jquery.js') }}"></script>
        <script src="{{ url('assets/std_lr/js/select2.min.js') }}"></script>
        <!-- Bootstrap Bundle Js -->
        <script src="{{ url('assets/std_lr/js/bootstrap.bundle.min.js') }}"></script>
        <!-- Slick js -->
        <script src="{{ url('assets/std_lr/js/slick.min.js') }}"></script>
        <script src="{{ url('assets/std_lr/js/main.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
            integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        @if (Session::has('success'))
            <script>
                toastr.success('{{ Session::get('success') }}');
            </script>
        @endif
        @if (Session::has('error'))
            <script>
                toastr.error('{{ Session::get('error') }}');
            </script>
        @endif
        @if (Session::has('info'))
            <script>
                toastr.info('{{ Session::get('info') }}');
            </script>
        @endif

</body>

</html>
