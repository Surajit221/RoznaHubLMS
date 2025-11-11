<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('assets/l_r/images/favicon.png') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/bootstrap.min.css') }}">
    <!-- Slick css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/slick.min.css') }}" />
    <link rel="stylesheet" href="{{ url('assets/std_lr/css/style.css') }}">
    <!-- Custom css -->

    <!--Select2 Menu CSS-->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/slider.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/common.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/home.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/rozna-l-r.css') }}">
    <title>Rozna Hub</title>
</head>

<body>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <div class="top-header">
                        <div class="header d-flex justify-content-between align-items-center">
                            <div class="d-flex">
                                <a href="#" onclick="history.back()" class="icon text-center">
                                    <img clas="img-fluid me-0"
                                        src="{{ URL::asset('assets/l_r/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>
                                <span class="ps-3 fs-3">{{ $as->name }}</span>
                            </div>


                        </div>
                        <div class="d-flex align-items-center">
                            {{-- <div class="input-group">
                                <input type="date" class="form-control border-end-0" placeholder="Username"
                                    aria-label="Username">
                                <span class="input-group-text bg-white fw-bold">OR</span>
                                <input type="date" class="form-control  border-start-0" placeholder="Server"
                                    aria-label="Server">
                            </div> --}}
                        </div>
                    </div>
                    <div class="main-content">
                        <div class="top_statistic_wrapper">
                            <div class="row nav nav-pills mb-3 analytic-active" id="pills-tab" role="tablist">
                                <div class="nav-item col-md-6 col-xl-3" role="presentation">
                                    <button class="nav-link w-100 text-start" id="pills-total-student-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-total-student" type="button"
                                        role="tab" aria-controls="pills-total-student" aria-selected="true">
                                        <div class="top_statistic d-flex">
                                            <div class="pe-3">
                                                <img src="{{ URL::asset('assets/l_r/images/icon/profile-2user.svg') }}"
                                                    width="64" srcset="">
                                            </div>
                                            <div class="statistic_content">
                                                <p>{{ count(collect($std)) }}</p>
                                                <span>Total Students</span>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                                <div class="nav-item col-md-6 col-xl-3" role="presentation">
                                    <button class="nav-link w-100 text-start active" id="pills-average-grade-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-average-grade" type="button"
                                        role="tab" aria-controls="pills-average-grade" aria-selected="false">
                                        <div class="top_statistic d-flex">
                                            <div class="pe-3">
                                                <img src="{{ URL::asset('assets/l_r/images/icon/chirt-up.jpg') }}"
                                                    width="64" srcset="">
                                            </div>
                                            <div class="statistic_content">
                                                <p>{{ count(collect($att)) }}</p>
                                                <span>Total attendee</span>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                                <div class="nav-item col-md-6 col-xl-3" role="presentation">
                                    <button class="nav-link w-100 text-start" id="pills-poor-grade-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-poor-grade" type="button"
                                        role="tab" aria-controls="pills-poor-grade" aria-selected="false">
                                        <div class="top_statistic d-flex">
                                            <div class="pe-3">
                                                <img src="{{ URL::asset('assets/l_r/images/icon/diagram-down.svg') }}"
                                                    width="64" srcset="">
                                            </div>
                                            <div class="statistic_content">
                                                <p>{{ count(collect($std)) - count(collect($att)) }}</p>
                                                <span>Total absent</span>
                                            </div>
                                        </div>
                                    </button>
                                </div>

                            </div>
                        </div>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-average-grade" role="tabpanel"
                                aria-labelledby="pills-average-grade-tab" tabindex="0">
                                <div class="row my-4">
                                    <div class="col-12">
                                        <div class="table-responsive rozna_table reports">
                                            <table class="table table-borderless">
                                                <thead class="mb-3">
                                                    <tr>
                                                        <th scope="col">STUDENT NAME</th>
                                                        <th scope="col">TARGET WORDS</th>
                                                        <th scope="col">COMPLETE WORDS</th>
                                                        <th scope="col">WORDS LEFT</th>
                                                        <th scope="col">START D./END D.</th>
                                                        <th scope="col">SCORE</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($att as $item)
                                                        @php
                                                            $score = 0;
                                                            $wscore = 0;
                                                            $total = 0;
                                                            $date1 = new DateTime($item->start); // First date
                                                            $date2 = new DateTime($item->end); // Second date
                                                            $interval = $date1->diff($date2);
                                                            //$spent = $interval->format('%d days, %h hours, %i minutes, %s seconds');
                                                            $spent = $interval->format('%i minutes, %s seconds');
                                                            if ($as->score == 2) {
                                                                $sc = DB::table('answer_attempts')
                                                                    ->where('aid', request()->id)
                                                                    ->orderBy('id', 'desc')
                                                                    ->where('uid', $item->uid)
                                                                    ->first();
                                                                $score = $sc->score;
                                                                $scc = $sc->score;
                                                                $total = $sc->total;
                                                                $wscore = $sc->word;
                                                            } else {
                                                                $sc = DB::table('answer_attempts')
                                                                    ->where('aid', request()->id)
                                                                    ->orderBy('score', 'desc')
                                                                    ->where('uid', $item->uid)
                                                                    ->first();
                                                                    $score = $sc->score;
                                                                    $scc = $sc->score;
                                                                    $total = $sc->total;
                                                                    $wscore = $sc->word;
                                                            }
                                                            if ($score > 0 && $total > 0) {
                                                                $sc = ($score / $total) * 100;
                                                                $sc = round($sc);
                                                                $scc = $sc;
                                                            }
                                                            $left = $as->words;
                                                            if ($scc < $as->passing) {
                                                                $wscore = 0;
                                                            }
                                                        @endphp
                                                        <tr>
                                                            <td><a href="/teacher/lr_report_view/{{request()->id}}">
                                                                {{ $item->name }}
                                                            </a></td>
                                                            <td>{{ $as->words }}</td>
                                                            <td>{{ $wscore }}</td>
                                                            <td>{{ $left }}</td>
                                                            <td>{{ date('H:i:s a', strtotime($item->start)) }} -
                                                                {{ date('H:i:s a', strtotime($item->end)) }}</td>
                                                            @if ($scc >= $as->passing)
                                                                <td>
                                                                    <span class="badge-green"><img
                                                                            src="{{ url('assets/images/icon/dot-green.svg') }}"
                                                                            alt="" srcset="">
                                                                        {{ $score }}/{{ $total }}</span>

                                                                    <small class="d-block">Time spent
                                                                        {{ $spent }}</small>
                                                                </td>
                                                            @else
                                                                <td>
                                                                    <span class="badge-red"><img
                                                                            src="{{ url('assets/images/icon/dot-red.svg') }}"
                                                                            alt="" srcset="">
                                                                        {{ $score }}/{{ $total }}</span>

                                                                    <small class="d-block">Time spent
                                                                        {{ $spent }}</small>
                                                                </td>
                                                            @endif

                                                            {{-- <td class="details-btn">Details</td> --}}
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-total-student" role="tabpanel"
                                aria-labelledby="pills-total-student-tab" tabindex="0">
                                <div class="row my-4">
                                    <div class="col-12">
                                        <div class="table-responsive rozna_table">
                                            <table class="table table-borderless">
                                                <thead class="mb-3">
                                                    <tr>
                                                        <th scope="col">STUDENT NAME</th>
                                                        <th scope="col">TARGET WORDS</th>
                                                        <th scope="col">START D./END D.</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($std as $item)
                                                        <tr>
                                                            <td>{{ $item->name }}</td>
                                                            <td>{{ $as->words }}</td>
                                                            <td>{{ date('d M', strtotime($as->start)) }} -
                                                                {{ date('d M', strtotime($as->end)) }}</td>

                                                            {{-- <td class="details-btn">Details</td> --}}
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-poor-grade" role="tabpanel"
                                aria-labelledby="pills-poor-grade-tab" tabindex="0">
                                <div class="row my-4">
                                    <div class="col-12">
                                        <div class="table-responsive rozna_table">
                                            <table class="table table-borderless">
                                                <thead class="mb-3">
                                                    <th scope="col">STUDENT NAME</th>
                                                    <th scope="col">TARGET WORDS</th>
                                                    <th scope="col">START D./END D.</th>
                                                </thead>
                                                <tbody>
                                                    @foreach ($std as $item)
                                                        <tr>
                                                            <td>{{ $item->name }}</td>
                                                            <td>{{ $as->words }}</td>
                                                            <td>{{ date('d M', strtotime($as->start)) }} -
                                                                {{ date('d M', strtotime($as->end)) }}</td>

                                                            {{-- <td class="details-btn">Details</td> --}}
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
            </div>
        </div>
        <!-- Jquery Js -->
        <script src="{{ URL::asset('assets/l_r/js/jquery.js') }}"></script>
        <script src="{{ URL::asset('assets/l_r/js/select2.min.js') }}"></script>
        <!-- Bootstrap Bundle Js -->
        <script src="{{ URL::asset('assets/l_r/js/bootstrap.bundle.min.js') }}"></script>
        <!-- Slick js -->
        <script src="{{ URL::asset('assets/l_r/js/slick.min.js') }}"></script>
        <script src="{{ URL::asset('assets/l_r/js/main.js') }}"></script>
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            const ctx = document.getElementById('total_content');
            const doughnutLabel = {
                id: 'doughnutLabel',
                beforeDatasetsDraw(chart, args, pluginOptions) {
                    const {
                        ctx,
                        data
                    } = chart;
                    ctx.save();
                    const xCoor = chart.getDatasetMeta(0).data[0].x;
                    const yCoor = chart.getDatasetMeta(0).data[0].y;
                    ctx.font = 'bold 18px';
                    ctx.fillStyle = '#313145';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('50', xCoor, yCoor);
                    ctx.fillText('Content', xCoor, yCoor + 20);
                }
            };
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['2 Test', '30 Courses', '4 Assignment', '5 Quiz'],

                    datasets: [{
                        label: '# of Votes',
                        data: [2, 30, 4, 5],
                        backgroundColor: [

                            '#FFC300',
                            '#203864',
                            '#F5772D',
                            '#008081',
                        ],
                        borderWidth: 1
                    }]
                },


                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                boxHeight: '100',
                                boxWidth: '50',
                                padding: 30,
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                // pointStyleWidth: '50',
                                font: {
                                    size: 18,
                                    color: '#313145'
                                }

                            },
                            title: {}
                        }
                    }

                },
                plugins: [doughnutLabel]
            });


            // Total Expend time
            const sst = document.getElementById('total_time_spent');

            const barTracker = {
                id: 'barTracker',
                beforeDatasetsDraw(chart, args, plugins) {
                    const {
                        ctx,
                        data,
                        chartArea: {
                            top,
                            bottom,
                            left,
                            right,
                            width,
                            height
                        },
                        scales: {
                            x,
                            y
                        }
                    } = chart;
                    const barThickness = chart.getDatasetMeta(0).data[0].width;
                    ctx.save();
                    ctx.fillStyle = '#D6DFF1';
                    ctx.borderRadius = "10";
                    data.datasets[0].data.forEach((datapoint, index) => {
                        ctx.fillRect(x.getPixelForValue(index) - (barThickness / 2), top, barThickness, height);
                    })
                }
            }


            new Chart(sst, {
                type: 'bar',
                data: {
                    labels: ['S', 'M', 'T', 'W', 'T', 'F', 'S'],

                    datasets: [{
                        data: [3, 5, 2, 4, 5, 1.5, 7],
                        backgroundColor: "#203864",
                        borderRadius: 15,
                        borderWidth: 1,
                        barPercentage: 0.3,
                        categoryPercentage: 0.4,
                    }]
                },


                options: {
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            ticks: {
                                callback: function(value, index, ticks) {
                                    return value + 'h';
                                }
                            },
                            beginAtZero: false,
                            grid: {
                                drawOnChartArea: false,
                            }
                        },
                        x: {
                            grid: {
                                drawOnChartArea: false,
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false,
                        }
                    }

                },
                plugins: [barTracker]
            });


            //Total time spent in assignment

            const data = {
                labels: ['12 jun', '13 jun', '14 jun', '15 jun',
                    '16 jun', '17 jun', '18 jun', '19 jun', '20 jun',
                    '21 jun', '22 jun', '23 jun', '24 jun', '25 jun',
                    '26 jun', '27 jun', '28 jun', '29 jun', '30 jun',
                    '1 jul', '2 jul', '3 jul', '4 jul', '5 jul', '6 jul',
                    '7 jul', '8 jul', '9 jul', '10 jul', '11 jul', '12 jul'
                ],
                datasets: [{
                    // label: 'Total Time Spent',
                    data: [1, 2, 6, 9, 5, 3, 5, 6, 2, 6, 4, 5, 6, 2, 1, 3, 6, 5, 4, 3, 6, 3, 6, 9, 5, 3, 5, 5, 6,
                        6
                    ],
                    backgroundColor: [
                        '#D7DBFF',
                        '#FFC300',
                    ],
                }],
                visitor: [23, 2, 6, 9, 5, 3, 5, 6, 2, 6, 4, 5, 6, 2, 1, 3, 6, 5, 4, 3, 6, 3, 6, 9, 5, 3, 5, 5, 6, 6]
            };

            // config
            const config = {
                type: 'bar',
                data,
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            ticks: {
                                callback: (value, index, values) => {
                                    console.log(index);
                                    if (index === 0 || index === 3 || index === 7 || index === 11 || index === 15 ||
                                        index === 18 || index === 22 || index === 26 || index === 30) {
                                        return data.labels[index];
                                    }
                                }
                            },
                            grid: {
                                drawOnChartArea: false,
                            }
                        },
                        y: {
                            display: false,
                        }
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {

                            // backgroundColor:'white',
                            // bodyColor:'black',
                            callback: {
                                beforeTitle: function(context) {
                                    return data.labels;
                                },
                                afterBody: function(context) {
                                    return data.labels2;
                                },

                            }

                        }

                    }
                }
            };

            // render init block
            const myChart = new Chart(
                document.getElementById('myChart'),
                config
            );


            //Total time spent in assignment

            const data2 = {
                labels: ['12 jun', '13 jun', '14 jun', '15 jun',
                    '16 jun', '17 jun', '18 jun', '19 jun', '20 jun',
                    '21 jun', '22 jun', '23 jun', '24 jun', '25 jun',
                    '26 jun', '27 jun', '28 jun', '29 jun', '30 jun',
                    '1 jul', '2 jul', '3 jul', '4 jul', '5 jul', '6 jul',
                    '7 jul', '8 jul', '9 jul', '10 jul', '11 jul', '12 jul'
                ],
                datasets: [{
                    // label: 'Total Time Spent',
                    data: [1, 2, 6, 9, 5, 3, 5, 6, 2, 6, 4, 5, 6, 2, 1, 3, 6, 5, 4, 3, 6, 3, 6, 9, 5, 3, 5, 5, 6,
                        6
                    ],
                    backgroundColor: [
                        '#D7DBFF',
                        '#203864',
                    ],
                }],
                visitor: [23, 2, 6, 9, 5, 3, 5, 6, 2, 6, 4, 5, 6, 2, 1, 3, 6, 5, 4, 3, 6, 3, 6, 9, 5, 3, 5, 5, 6, 6]
            };

            // config
            const config2 = {
                type: 'bar',
                data: data2,
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            ticks: {
                                callback: (value, index, values) => {
                                    console.log(index);
                                    if (index === 0 || index === 3 || index === 7 || index === 11 || index === 15 ||
                                        index === 18 || index === 22 || index === 26 || index === 30) {
                                        return data.labels[index];
                                    }
                                }
                            },
                            grid: {
                                drawOnChartArea: false,
                            }
                        },
                        y: {
                            display: false,
                        }
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {

                            // backgroundColor:'white',
                            // bodyColor:'black',
                            callback: {
                                beforeTitle: function(context) {
                                    return data.labels;
                                },
                                afterBody: function(context) {
                                    return data.labels2;
                                },

                            }

                        }

                    }
                }
            };

            // render init block
            const myChart2 = new Chart(
                document.getElementById('myChart2'),
                config2
            );
        </script>
</body>

</html>
