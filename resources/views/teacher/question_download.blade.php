<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment</title>
    <link rel="stylesheet" href="{{ url('assets/l_r/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/l_r/assets/css/style.css') }}">
    <style>
        @media print {
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: "Gilroy", sans-serif;
                font-size: 16px;
                font-weight: 400;
                color: #203864;
            }

            a {
                text-decoration: none;
            }

            /* Reset form elements */
            input,
            button,
            textarea,
            select {
                outline: none;
                border: none;
                background: none;
            }

            *:focus {
                box-shadow: none !important;
            }

            .wrapper {
                background: #F8FAFF !important;
            }

            .btn-section {
                margin-top: 15px;
            }

            .btn-download {
                padding: 20px;
                border-radius: 10px;
                background: #F5772D;
                color: #FFFFFF;
                font-size: 25px;
                font-weight: 500;
            }

            .quiz-heading-title {
                font-size: 23px;
                font-weight: 500;
                line-height: 36px;
                letter-spacing: 0em;
                text-align: left;
                color: #1C3259;
                padding-top: 30px;
            }

            .quiz-heading-title span {
                font-weight: 700;
            }

            .quiz-date {
                font-size: 15px;
                font-weight: 500;
                color: #8F8F8F;
                margin-bottom: 0;
            }

            .question-card {
                background: #FFFFFF;
                padding: 12px;
            }

            .question-card-head {
                background: #F8F8F8 !important;
                padding: 28px;
            }

            .label-heading {
                font-size: 15px;
                font-weight: 500;
                color: #000000;
                margin-bottom: 0;
            }

            .label-heading span {
                font-size: 22px;
                font-weight: 500;
                color: #1C3259;
            }

            .fix {
                font-weight: 700;
                max-width: 405px;
                overflow: hidden;
            }

            hr {
                height: 1px;
                background-color: #000000;
            }

            .qustion-item {
                padding: 28px;
            }

            .question-title,
            .option-item {
                font-size: 15px;
                font-weight: 400;
                color: #000000;
            }

            .question-title {

                margin-bottom: 15px;
            }

            .question-title span {
                font-weight: 500;
            }

            .custom-form {
                display: flex;
                align-items: center;
            }

            .option-input {
                width: 28px;
                height: 28px;
                margin-right: 10px;
                border-radius: 0 !important;
            }

            .option-input:checked {
                background-color: #203a5f;
                border-color: #203a5f;
            }

            .answer-card {
                background: #FFFFFF;
                padding: 40px;
                min-height: 345px;
            }

            .answer-title {
                font-size: 30px;
                font-weight: 500;
                color: #000;
                text-align: center;
            }

            .answer-item {
                font-size: 15px;
                font-weight: 500;
                color: #000000;
                min-width: 78px;
                margin-bottom: 15px;
            }

            .cons {
                display: flex;
            }

            .col-md-4 {
                width: 30%;
                /* Each item takes 50% width to create a 2-column layout */
                /* box-sizing: border-box; */
                /* padding: 10px; */
                /* border: 1px solid #ccc;
                background-color: #F8F8F8 !important; */
            }

            .col-md-8 {
                width: 70%;
                /* Each item takes 50% width to create a 2-column layout */
                /* box-sizing: border-box; */
                /* padding: 10px; */
                /* border: 1px solid #ccc;
                background-color: #F8F8F8 !important; */
            }

            .wrapper {
                padding: 10px;
            }

            body {
                -webkit-print-color-adjust: exact;
            }

            @page {
                size: auto;
                /* auto is the initial value */
                margin: 0;
                /* this affects the margin in the printer settings */
            }
        }

        @media only screen and (min-width: 991px) {
            .wrapper {
                padding: 35px;
            }
        }

        @media only screen and (max-width: 990px) {
            .wrapper {
                padding: 35px 0;
            }

            .fix {
                max-width: 285px;
            }
        }
    </style>
</head>

<body id="first-page">
    <div class="wrapper">
        <div class="mx-3">
            <div class="text-end btn-section" id="print_btn">
                <a href="#" id="downloadBtn" class="btn-download"><img class="img-fluid" loading="lazy"
                        src="{{ url('assets/l_r/assets/images/octicon_download-24.svg') }}" width="24"
                        height="24"> Download Now</a>
            </div>
            <div class="row">
                <div class="col-9">
                    <h2 class="quiz-heading-title"><span>{{ $res->title }}</span></h2>
                </div>
                <div class="col-3">
                    @if ($res->type == 2)
                    <h2 class="quiz-heading-title"><span>{{ $qr }}</span></h2>
                    @endif
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <p class="quiz-date">{{ date('M d, Y', strtotime($res->created_at)) }} , created by
                        {{ $res->user_name }}</p>
                </div>
                <div class="col-6">
                    <p class="quiz-date text-end">1</p>
                </div>
            </div>
            <div class="question-card mt-4">
                <div class="question-card-head">
                    <img class="img-fluid d-block m-auto" loading="lazy"
                        src="{{ url('assets/l_r/assets/images/RoznaHub-logo.svg') }}" alt="logo" width="200"
                        height="75">
                    <div class="row mt-5 justify-content-between cons">
                        <div class="col-md-8">
                            <div class=" d-flex align-items-center justify-content-between">
                                <div class="label-heading">NAME : _______________________________________</div>
                                {{-- <div class="fix text-end"></div> --}}
                            </div>
                            <div class=" d-flex align-items-center justify-content-between">
                                <div class="label-heading">CLASS : ______________________________________</div>
                                {{-- <div class="fix text-end"></div> --}}
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="label-heading">DATE : _______________________________________</div>
                                {{-- <div class="fix text-end"></div> --}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            {{-- <div class="label-heading">Course title : <span>for primary and second students</span></div> --}}
                            <div class="label-heading">Questions: <span>{{ count(collect($qus)) }}</span></div>
                            <div class="label-heading">Marks : <span>{{ count(collect($qus)) }}</span></div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row mb-5">
                    <div class="col-lg-10">
                        @php
                            $count = 0;
                        @endphp
                        @foreach ($qus as $r)
                            @php
                                $op = json_decode($r->options);
                                $ck = '';
                                $ck1 = '';
                                $ck2 = '';
                                $ck3 = '';
                                $ck4 = '';
                                switch ($r->answer) {
                                    case 'A':
                                        $ck1 = 'checked';
                                        break;
                                    case 'B':
                                        $ck2 = 'checked';
                                        break;
                                    case 'C':
                                        $ck3 = 'checked';
                                        break;
                                    case 'D':
                                        $ck4 = 'checked';
                                        break;
                                    default:
                                        $ck = $r->answer;
                                        break;
                                }
                            @endphp
                            <div class="qustion-item pb-0">
                                <div class="question-title"><span>{{ ++$count }}.</span> {{ $r->question }}</div>
                                <div class="row">
                                    @if ($r->type == 'short_answer')
                                        <div class="form-group">
                                            <label for=""></label>
                                            <textarea class="form-control" name="" id="" rows="7" placeholder="Write your answer"></textarea>
                                        </div>
                                    @else
                                        @isset($op->A)
                                            <div class="col-6 mb-2">
                                                <div class="form-check custom-form">
                                                    <input class="form-check-input option-input" type="checkbox"
                                                        value="" id="a">
                                                    <label class="form-check-label option-item" for="a">
                                                        a)
                                                        {{ $op->A }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endisset
                                        @isset($op->B)
                                            <div class="col-6 mb-2">
                                                <div class="form-check custom-form">
                                                    <input class="form-check-input option-input" type="checkbox"
                                                        value="" id="a">
                                                    <label class="form-check-label option-item" for="a">
                                                        b)
                                                        {{ $op->B }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endisset
                                        @isset($op->C)
                                            <div class="col-6 mb-2">
                                                <div class="form-check custom-form">
                                                    <input class="form-check-input option-input" type="checkbox"
                                                        value="" id="a">
                                                    <label class="form-check-label option-item" for="a">
                                                        c)
                                                        {{ $op->C }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endisset
                                        @isset($op->D)
                                            <div class="col-6 mb-2">
                                                <div class="form-check custom-form">
                                                    <input class="form-check-input option-input" type="checkbox"
                                                        value="" id="a">
                                                    <label class="form-check-label option-item" for="a">
                                                        d)
                                                        {{ $op->D }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endisset
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @if ($ans == 1)

                <div class="answer-card mt-4">
                    <div class="answer-title">Answer Key</div>
                    <hr>
                    <div class="row">
                        <div class="col-lg-12 d-flex align-items-center justify-content-between flex-wrap">
                            @php
                                $cc = 0;
                            @endphp
                            @foreach ($qus as $item)
                                <div class="answer-item">{{ ++$cc }}. {{ $item->answer }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>

            @endif
        </div>
    </div>

    <script src="{{ url('assets/l_r/assets/js/jquery.js') }}"></script>
    <script src="{{ url('assets/l_r/assets/js/bootstrap.bundle.min.js') }}"></script>


    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script>
        setTimeout(function() {
            document.getElementById("downloadBtn").click();
        }, 500);
        document.getElementById('downloadBtn').addEventListener('click', function() {
            $('#print_btn').css('display', 'none');
            print();
            $('#print_btn').css('display', 'block');
            // var pdf = new jsPDF("a", "mm", "a4");
            // var firstPage;
            // var secondPage;
            // const d = new Date();
            // let time = d.getMilliseconds();
            // html2canvas($("#first-page"), {
            //     onrendered: function(canvas) {
            //         firstPage = canvas.toDataURL("image/jpeg", 1.0);
            //     }
            // });
            // var contentDiv = document.getElementById("first-page");
            // var htmlContent = contentDiv.innerHTML;
            // console.log(htmlContent);
            // setTimeout(function() {
            //     pdf.fromHTML(htmlContent, 10, 230);
            //     pdf.save("export_" + time + ".pdf");
            //     $('#downloadBtn').css('visibility', 'visible');
            // }, 150);
        });
    </script>
</body>

</html>
