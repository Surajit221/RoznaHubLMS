<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('assets/images/favicon.png') }}">
    <!-- Bootstrap css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/bootstrap.min.css') }}">
    <!-- font awesome css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <link rel="stylesheet" href="{{ URL::asset('assets/css/star-rating-svg.css') }}">

    <!-- Slick css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/mycourse-slick-theme.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slick.min.css') }}" />
    <!-- Custom css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/fonts/urbanist/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/fonts/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/slider.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/common.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/home.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/attendance.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/css/styles.css') }}">
    <title>Space Report</title>
</head>

<body>
    <div class="space-report-full-wrapper">
        <div class="container-fluid no-padding">
            <div class="space-report-nav-header">
                <div class="page-back-arrow">
                    <a href="#" onclick="history.back()" class="back-arrow-link"><img
                            src="{{ URL::asset('assets/images/create-cource/arrow-left-long.svg') }}"
                            alt=""></a>
                </div>
            </div>

            <div class="space-report-area">
                <div class="space-report-head-area">
                    <span>Space Report</span>
                    <button onclick="ExportToExcel()">Export</button>
                </div>
                <div class="space-report-table-area">
                    <table class="table table-striped table-hover space-report-table-area" id="myTable">
                        <thead>
                            <tr class="space-report-table-head">
                                <th>NAME</th>
                                <th>POST</th>
                                <th>LIKE</th>
                                <th>RATING</th>
                                <th>SCORE</th>
                                <th>POLL</th>
                                <th>Quiz</th>
                                <th>COMMENT</th>
                                <th>Mark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($us as $r)
                                @php
                                    $uid = Auth::user()->uid;
                                    $c = DB::table('space_score')
                                        ->where('uid', $r['uid'])
                                        ->where('sid', request()->id)
                                        ->where('thr_id', $uid)
                                        ->first();
                                    if ($c != null) {
                                        $mark = $c->mark;
                                    } else {
                                        $mark = '';
                                    }
                                @endphp
                                <tr
                                    style="border-radius: 10px;
                            background: #FAFAFA; height: 70px;">
                                    <th>{{ $r['name'] }}</th>
                                    <td>{{ $r['post'] }}</td>
                                    <td>{{ $r['like'] }}</td>
                                    <td>{{ $r['rating'] }}</td>
                                    <td>{{ $r['score'] }}</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>{{ $r['comment'] }}</td>
                                    <td><input type="number" class="form-control mark" placeholder="Enter mark"
                                            value="{{ $mark }}" data-uid="{{ $r['uid'] }}"
                                            data-uid="{{ $r['uid'] }}" data-post="{{ $r['post'] }}"
                                            data-like="{{ $r['like'] }}" data-rating="{{ $r['rating'] }}"
                                            data-score="{{ $r['score'] }}" data-comment="{{ $r['comment'] }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>


    <!-- Jquery Js -->
    <script src="{{ url('assets/js/jquery.js') }}"></script>
    <!-- font awesome js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"
        integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ url('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ url('assets/js/slick.min.js') }}"></script>
    <script src="{{ url('assets/js/main.js') }}"></script>
    <script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script>
        $(document).on('blur', '.mark', function() {
            var mark = $(this).val();
            var uid = $(this).data('uid');
            var post = $(this).data('post');
            var like = $(this).data('like');
            var rating = $(this).data('rating');
            var score = $(this).data('score');
            var comment = $(this).data('comment');
            var tid = '{{ Auth::user()->uid }}';
            var sid = '{{ request()->id }}';
            $.ajax({
                url: '/teacher/space_score_add',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    uid: uid,
                    post: post,
                    like: like,
                    rating: rating,
                    score: score,
                    comment: comment,
                    mark: mark,
                    tid: tid,
                    sid: sid
                },
                dataType: 'text',
                success: function(data) {
                    console.log(data);
                }
            });
        });

        function ExportToExcel(type, fn, dl) {
            var elt = document.getElementById('myTable');
            var wb = XLSX.utils.table_to_book(elt, {
                sheet: "sheet1"
            });
            return dl ?
                XLSX.write(wb, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                }) :
                XLSX.writeFile(wb, fn || ('spcae_report' + Date.now() + '.' + (type || 'xlsx')));
        }
    </script>
</body>

</html>
