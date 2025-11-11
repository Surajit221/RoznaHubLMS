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
    <title>Led Assignment</title>
</head>

<body>
    <div class="wrapper" style="min-height: 100vh;">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <div class="top-header">
                        <div class="header d-flex justify-content-between align-items-center">
                            <div class="d-flex">
                                <a href="/student/rozna_lr" class="icon text-center">
                                    <img clas="img-fluid me-0" src="{{ url('assets/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>
                            </div>


                        </div>
                    </div>
                    <div class="main-content">
                        <div class="new-assignment my-3">
                            <h2 class="report-title">Current Assignment</h2>
                        </div>
                        <div class="row mt-5">
                            @foreach ($data as $item)
                                <div class="col-lg-3 col-md-6 col-sm-6">
                                    <a href="/student/lr_assinment_view/{{ $item->id }}">
                                        <div class="task-box current-box">
                                            <div class="task-box-body">
                                                <div class="task-header-left orrange">
                                                    <h4 class="task-box-title">{{ $item->name }}</h4>
                                                    <div class="task-box-word my-0">
                                                        <p>Target words</p>
                                                        <span class="badge-task">{{ $item->words }}</span>
                                                    </div>
                                                </div>
                                                @php
                                                    $score = 0;
                                                    $per = 0;
                                                    $per2 = -2;
                                                    $tscore = 0;
                                                    $wscore = 0;
                                                    $ss = DB::table('answer_attempts')
                                                        ->where('aid', $item->id)
                                                        ->groupBy('rid')
                                                        ->get();
                                                    foreach ($ss as $rr) {
                                                        $tscore += $rr->total;

                                                        if ($item->score == 2) {
                                                            $sc = DB::table('answer_attempts')
                                                                ->where('rid', $rr->rid)
                                                                ->orderBy('id', 'desc')
                                                                ->first();
                                                            $score += $sc->score;
                                                            if ($sc->score > 0) {
                                                                $pp = ($sc->score / $sc->total) * 100;
                                                                if ($pp >= $item->passing) {
                                                                    $wscore += $rr->word;
                                                                }
                                                            }
                                                        } else {
                                                            $sc = DB::table('answer_attempts')
                                                                ->where('rid', $rr->rid)
                                                                ->orderBy('id', 'desc')
                                                                ->max('score');
                                                            $score += $sc;
                                                            if ($sc > 0 && $rr->total > 0) {
                                                                $pp = ($sc / $rr->total) * 100;
                                                                if ($pp >= $item->passing) {
                                                                    $wscore += $rr->word;
                                                                }
                                                            }
                                                        }
                                                    }
                                                    if ($item->words > 0) {
                                                        $per = ($wscore / $item->words) * 100;
                                                        $per = round($per);
                                                        $per2 = $per - 5;
                                                    }
                                                    if ($per > 100) {
                                                        $per = 100;
                                                        $per2 = $per - 5;
                                                    }
                                                @endphp
                                                <div class="row my-4">
                                                    <div class="col-6 pe-0">
                                                        <div class="task-date border-right">
                                                            <img class="img-fluid me-2 mt-2" loading="lazy"
                                                                src="{{ url('assets/images/icon/calendar-2.svg') }}"
                                                                alt="calender" width="20" height="20">
                                                            <div class="task-date-item">
                                                                <p><small>Start Date</small></p>
                                                                <span>{{ date('d-m-Y', strtotime($item->start)) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6 ps-0">
                                                        <div class="task-date justify-content-end me-3">
                                                            <img class="img-fluid me-2 mt-2" loading="lazy"
                                                                src="{{ url('assets/images/icon/calendar-2.svg') }}"
                                                                alt="calender" width="20" height="20">
                                                            <div class="task-date-item">
                                                                <p><small>End Date</small></p>
                                                                {{ date('d-m-Y', strtotime($item->end)) }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="task-current-progress-box">
                                                    <div class="progress-title">Progress {{ $per }}%</div>
                                                    <div class="row align-items-center">
                                                        <div class="col-10">
                                                            <div class="progress compression-progress"
                                                                role="progressbar" aria-label="Basic example"
                                                                aria-valuenow="25" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                                <div class="progress-bar red compression-progress-bar"
                                                                    style="width: {{ $per }}%"><span
                                                                        class="box"
                                                                        style="left: {{ $per2 }}%"><span
                                                                            class="box-inner"></span></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-2">
                                                            <div class="progress-length">{{ $item->words }}</div>
                                                        </div>
                                                    </div>

                                                    <span class="progress-subtext red">{{ $wscore }}</span>
                                                </div>
                                                <div class="task-box-footer">

                                                    <a href="#" class="task-box-reports">
                                                        <p>Score</p>
                                                        <p>{{ $score }}/{{ $tscore }}</p>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach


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
        <script>
            //toastr.success('Are you the 6 fingered man?');
        </script>
</body>

</html>
