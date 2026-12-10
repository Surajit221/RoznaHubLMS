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
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/style.css') }}">

    <!--Select2 Menu CSS-->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/select2.min.css') }}">
    <!-- Custom css -->
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/custom.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/user-header.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/l_r/css/common.css') }}">
    <title>Rozna Hub</title>

    <style>
        .select2-results__option--disabled {
            display: none;
        }

        .full_page_overlay {
            position: fixed;
            width: 100%;
            height: 100%;
            background: #706f6f54;
            top: 0;
            left: 0;
            z-index: 9999;
            display: none;
        }

        .full_page_overlay div {
            position: fixed;
            top: 50%;
            left: 50%;
        }
    </style>
</head>

<body>
    <div class="full_page_overlay">
        <div class="spinner-border text-dark" style="width: 3rem; height: 3rem;" role="status"><span
                class="visually-hidden">Loading...</span></div>
    </div>
    <div class="wrapper">
        <div class="page-container">
            <div class="container-fluid no-padding">
                <div class="page-right">
                    <div class="top-header">
                        <div class="header-left">
                            <div class="header d-flex align-items-center">
                                <a href="/teacher/create_resource/step2?id={{ request()->id }}"
                                    class="icon text-center">
                                    <img clas="img-fluid me-0"
                                        src="{{ URL::asset('assets/l_r/images/icon/arrow-left.svg') }}"
                                        alt="arrow-left-icon" width="24" height="24">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="main-content">
                        <!--Progress Section start-->
                        <div class="row mb-5 mt-3">
                            <div class="col-md-8 text-md-end text-center">
                                <img class="img-fluid"
                                    src="{{ URL::asset('assets/l_r/images/question-publish-progress.svg') }}"
                                    width="500" height="50">
                            </div>
                            <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                                <a href="javascript:void(0)" class="btn btn-ternary" id="publish">Publish</a>
                            </div>
                        </div><!--Progress Section End-->
                        <div class="row">
                            <div class="col-lg-8">
                                <!-- Question Published Section Start -->
                                @csrf
                                <section class="assignment-section new-assignment question">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-item">
                                                <label for="" class="form-label">Title</label>
                                                <input type="text" class="form-control" autocomplete="off"
                                                    id="content_title" placeholder="Study">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-item">
                                                <label for="exampleFormControlInput1"
                                                    class="form-label">Category</label>
                                                <select class="form-select form-control custom-select "
                                                    id="content_category" aria-label="Default select example">
                                                    <option value="">--Select Category--</option>
                                                    @foreach ($category as $value)
                                                        <option value="{{ $value->name }}">{{ $value->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-item">
                                                <label for="exampleFormControlInput1" class="form-label">Types</label>
                                                <select class="form-select form-control custom-select"
                                                    id="content_types" aria-label="Default select example">
                                                    <option value="">--Select Types--</option>
                                                    <option value="1">Audio</option>
                                                    <option value="2">Video</option>
                                                    <option value="3">Text</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-item">
                                                <label for="exampleFormControlInput1" class="form-label">Privacy</label>
                                                <select class="form-select form-control custom-select"
                                                    id="content_privacy" aria-label="Default select example">
                                                    <option value="">--Select Privacy--</option>
                                                    <option value="1">Public</option>
                                                    <option value="2">Private</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-item">
                                                <label for="exampleFormControlInput1" class="form-label">Level</label>
                                                <select class="form-select form-control custom-select"
                                                    id="content_level" aria-label="Default select example">
                                                    <option value="">--Select Level--</option>
                                                    <option value="Level 1">Level 1 (pre-A1)</option>
                                                    <option value="Level 2">Level 2 (A1)</option>
                                                    <option value="Level 3">Level 3 (A1-A2)</option>
                                                    <option value="Level 4">Level 4 (B1 low)</option>
                                                    <option value="Level 5">Level 5 (B1-B2)</option>
                                                    <option value="Level 6">Level 6 (B2)</option>
                                                    <option value="university">University (B2-C1)</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-item">
                                                <label for="exampleFormControlInput1"
                                                    class="form-label">Collection</label>
                                                <select class="form-select form-control custom-select"
                                                    id="content_collection" aria-label="Default select example">
                                                    <option value="">--select collection--</option>
                                                    @foreach ($collection as $item)
                                                        <option value="{{ $item->name }}"
                                                            data-name="{{ $item->name }}">{{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-item">
                                                <label for="" class="form-label">Duration (In Min)</label>
                                                <input type="number" class="form-control" autocomplete="off"
                                                    id="content_duration" placeholder="Duration" required>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                                <!-- Question Publish Section End -->
                            </div>
                            <div class="col-lg-4 mt-4 mt-lg-0">
                                <!--Course item Section Start-->
                                <div class="card-light courses-card p-4">
                                    <div class="card-img">
                                        <img id="thumbnails2" src="{{ URL::asset('assets/l_r/images/bg1.jpg') }}"
                                            alt="General Knowledge">

                                        {{-- <div class="favorite-badge">
                                            <a><img src="{{ URL::asset('assets/l_r/images/icon/red-heart.svg') }}"
                                                    width="20" srcset=""></a>
                                        </div>
                                        <div class="three-dot-badge">
                                            <a><img src="{{ URL::asset('assets/l_r/images/icon/three-dot-vertical.svg') }}"
                                                    width="20" srcset=""></a>
                                        </div> --}}
                                    </div>
                                    <div class="card-content">
                                        <div class="d-flex justify-content-between mb-3">
                                            <div>
                                                <h5 class="card-title"></h5>
                                            </div>
                                            <div>
                                                <img src="{{ URL::asset('assets/l_r/images/icon/like.svg') }}"
                                                    alt="" srcset=""><span class="likeCount"></span>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between  flex-wrap  mb-3 course-badge">
                                            <div class="badge-group mb-2">
                                                <span class="badge-green card-type" id="type2">Text</span>
                                            </div>
                                            <div>
                                                <span class="badge-yellow card-level" id="level2">Level 1</span>
                                            </div>

                                        </div>

                                        <div class="mb-4">
                                            <span class="badge-skyblue card-category" id="category2">Economics</span>
                                        </div>
                                        <div class="d-flex justify-content-between  flex-wrap profile_info">
                                            <p>Created By: <span>{{ Auth::user()->name }}</span></p>

                                            <div class="course_details">
                                                <span><span class="word-count"></span> Wrods</span>
                                                <span class="duration_details">0 Min</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--Course item Section End-->
                                <!--Resourse Checklist Section Start-->
                                <div class="resourse-checklist">
                                    <h3>Resourse Checklist</h3>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-valuenow="40"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>
                                    </div><span class="progress-value">0%</span>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input title_checkbox" type="checkbox"
                                                value="title" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Title
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input types_checkbox" type="checkbox"
                                                value="types" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Types
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input level_checkbox" type="checkbox"
                                                value="level" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Level
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input category_checkbox" type="checkbox"
                                                value="category" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Category
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input collection_checkbox" type="checkbox"
                                                value="category" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Collection
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input privacy_checkbox" type="checkbox"
                                                value="privacy" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Privacy
                                            </label>
                                        </div>
                                    </div>
                                    {{-- <div class="ms-0 resourse-checklist-item">
                      <div class="ps-0 form-check d-flex align-items-center">
                        <input class="form-check-input resource_checkbox" type="checkbox" value="resource" id="flexCheckDefault">
                        <label class="form-check-label" for="flexCheckDefault">
                          Choose a resource
                        </label>
                      </div>
                    </div> --}}
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input content_checkbox" type="checkbox"
                                                value="content" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Add resource content
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input description_checkbox" type="checkbox"
                                                value="description" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Add resource descritption
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input cover_image_checkbox" type="checkbox"
                                                value="cover_image" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Add a cover image
                                            </label>
                                        </div>
                                    </div>
                                    <div class="ms-0 resourse-checklist-item">
                                        <div class="ps-0 form-check d-flex align-items-center">
                                            <input class="form-check-input questions_checkbox" type="checkbox"
                                                value="questions" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                Add at least 5 Questions
                                            </label>
                                        </div>
                                    </div>

                                </div>
                                <!--Resourse Checklist Section End-->
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jquery Js -->
    <script src="{{ URL::asset('assets/l_r/js/jquery.js') }}"></script>
    <!--Select2 Menu JS-->
    <script src="{{ URL::asset('assets/l_r/js/select2.min.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ URL::asset('assets/l_r/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Slick js -->
    <script src="{{ URL::asset('assets/l_r/js/slick.min.js') }}"></script>
    <script src="{{ URL::asset('assets/l_r/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        var title = '';
        var category = '';
        var collection = '';
        var type = '';
        var privacy = '';
        var level = '';
        var cover_image = '';
        var videoId = '';
        var thumbnails = '';
        var subtitle = '';
        var duration = '';
        var likeCount = '';
        var path = '';

        var id = '{{ request()->id }}';
        $.ajax({
            url: '/teacher/load_resources',
            data: {
                id
            },
            dataType: 'json',
            success: function(res) {
                console.log(res);
                title = res.d.title;
                category = res.d.category;
                collection = res.d.collection;
                type = res.d.type;
                privacy = res.d.privacy;
                level = res.d.level;
                cover_image = res.d.cover;
                videoId = res.d.videoId;
                thumbnails = res.d.thumbnails;
                subtitle = res.d.content;
                duration = res.d.duration;
                likeCount = res.d.likeCount;
                path = res.d.path;

                if (res.owner == 0) {
                    $('#publish').css('display', 'none');

                }

                $('#content_title').val(res.d.title);
                $('#subtitle11').val(res.d.content);
                $('#subtitle2').html(res.d.content);
                $('#content_duration').val(res.d.duration);
                $('#content_category').val(res.d.category).trigger('change');
                $('#content_collection').val(res.d.collection).trigger('change');
                $('#content_types').val(res.d.type).trigger('change');
                $('#content_privacy').val(res.d.privacy).trigger('change');
                $('#content_level').val(res.d.level).trigger('change');
                $('#level2').html(res.d.level);
                if (res.d.title != '') {
                    $('.title_checkbox').prop('checked', true);
                } else {
                    $('.title_checkbox').prop('checked', false);
                }

                if (res.d.category != '') {
                    $('.category_checkbox').prop('checked', true);
                } else {
                    $('.category_checkbox').prop('checked', false);
                }

                if (res.d.collection != '') {
                    $('.collection_checkbox').prop('checked', true);
                } else {
                    $('.collection_checkbox').prop('checked', false);
                }

                if (res.d.type != '') {
                    $('.types_checkbox').prop('checked', true);
                } else {
                    $('.types_checkbox').prop('checked', false);
                }

                if (res.d.privacy != '') {
                    $('.privacy_checkbox').prop('checked', true);
                } else {
                    $('.privacy_checkbox').prop('checked', false);
                }

                if (res.d.level != '') {
                    $('.level_checkbox').prop('checked', true);
                } else {
                    $('.level_checkbox').prop('checked', false);
                }

                if (res.d.content == null || res.d.content == '') {
                    $('.content_checkbox').prop('checked', false);
                    $('.description_checkbox').prop('checked', false);
                } else {
                    $('.content_checkbox').prop('checked', true);
                    $('.description_checkbox').prop('checked', true);
                    var cc = res.d.content.length;
                    var ch = WordCount(res.d.content);
                    $('.word-count').html(ch);

                }

                if (res.d.cover == null || res.d.cover == '') {
                    $('.cover_image_checkbox').prop('checked', false);
                    $('#thumbnails2').prop('src', "{{ url('assets/l_r/images/bg1.jpg') }}");
                } else {
                    $('.cover_image_checkbox').prop('checked', true);
                    $('#thumbnails2').prop('src', res.d.cover);
                }


                $('.duration_details').html(duration + ' Min');

                if (res.qus.length > 4) {
                    $('.questions_checkbox').prop('checked', true);
                } else {
                    $('.questions_checkbox').prop('checked', false);
                }

                changeCard();
                changeCollection(res.d.type);
            }
        });


        $(document).on('change', '#content_title', function(e) {
            // alert('ok');
            e.preventDefault();
            title = $(this).val();
            if (title != '') {
                $('.title_checkbox').prop('checked', true);
            } else {
                $('.title_checkbox').prop('checked', false);
            }

            updateResourse('title', title);

        })

        $(document).on('change', '#content_category', function(e) {
            // alert('ok');
            e.preventDefault();
            category = $(this).val();
            if (category != '') {
                $('.category_checkbox').prop('checked', true);
            } else {
                $('.category_checkbox').prop('checked', false);
            }

            updateResourse('category', category);

        })

        $(document).on('change', '#content_collection', function(e) {
            // alert('ok');
            e.preventDefault();
            collection = $(this).val();
            if (collection != '') {
                $('.collection_checkbox').prop('checked', true);
            } else {
                $('.collection_checkbox').prop('checked', false);
            }
            var type = $('#content_types').val();
            changeCollection(type);
            updateResourse('collection', collection);

        })

        function changeCollection(type) {

            let options = document.querySelectorAll('#content_collection option');
            let select = document.getElementById('content_collection');

            options.forEach(option => {

                if (option.value === "") {
                    option.style.display = 'block';
                    option.disabled = false;
                    return;
                }

                let name = option.getAttribute('data-name');

                if (type == "3") {

                    if (name === 'Fiction' || name === 'Non-fiction') {
                        option.style.display = 'block';
                        option.disabled = false;
                    } else {
                        option.style.display = 'none';
                        option.disabled = true;
                    }

                } else {
                    option.style.display = 'block';
                    option.disabled = false;
                }

            });

            // reset selection
            select.value = "";
        }

        $(document).on('change', '#content_types', function(e) {
            // alert('ok');
            e.preventDefault();
            type = $(this).val();
            if (type != '') {
                // alert('ok');
                $('.types_checkbox').prop('checked', true);
            } else {
                $('.types_checkbox').prop('checked', false);
            }


            updateResourse('type', type);

        })

        $(document).on('change', '#content_privacy', function(e) {
            // alert('ok');
            e.preventDefault();
            privacy = $(this).val();
            if (privacy != '') {
                // alert('ok');
                $('.privacy_checkbox').prop('checked', true);
            } else {
                $('.privacy_checkbox').prop('checked', false);
            }


            updateResourse('privacy', privacy);

        })

        $(document).on('change', '#content_level', function(e) {
            // alert('ok');
            e.preventDefault();
            level = $(this).val();
            if (level != '') {
                // alert('ok');
                $('.level_checkbox').prop('checked', true);
            } else {
                $('.level_checkbox').prop('checked', false);
            }


            updateResourse('level', level);

        })

        $(document).on('change', '#content_duration', function(e) {
            // alert('ok');
            e.preventDefault();
            title = $(this).val();
            // if (title.length > 0) {
            //     $('.title_checkbox').prop('checked', true);
            // } else {
            //     $('.title_checkbox').prop('checked', false);
            // }

            updateResourse('duration', title);

        })


        function updateResourse(col, data) {
            var id = '{{ request()->id }}';
            $.ajax({
                type: 'post',
                url: '/teacher/update_resource',
                data: {
                    _token: '{{ csrf_token() }}',
                    id,
                    col,
                    data
                },
                success: function(data) {
                    // if (data != '') {
                    //     swal(data);
                    // }
                }
            });
        }


        function WordCount(str) {
            return str.split(" ").length;
        }


        function changeCard() {
            $('.card-title').html(title);

            $('#category2').html($('#content_category option:selected').text());

            if (type == 1) {
                $('#type2').html('<span class="badge-orange">Audio</span>');
            } else if (type == 2) {
                $('#type2').html('<span class="badge-purple">Video</span>');
            } else {
                $('#type2').html('<span class="badge-green">Text</span>');
            }
            if (level == 1) {
                $('#level2').html('Level 1');
            } else if (level == 2) {
                $('#level2').html('Level 2');
            } else if (level == 3) {
                $('#level2').html('Level 3');
            } else if (level == 4) {
                $('#level2').html('Level 4');
            }


            let count_check_box = $('.form-check-input').length;
            let count_checked_box = $('.form-check-input:checked').length;
            let percentage = parseFloat(parseInt(100) * parseInt(count_checked_box) / parseInt(count_check_box));
            let pp = Math.round(percentage);
            let percentage_style = pp + '%';
            $('.progress-bar').attr('style', 'width:' + percentage_style);
            $('.progress-value').html(percentage_style);

        }


        $(document).on('click', '#publish', function(e) {

            var tt = $('#content_duration').val();
            if (tt == '' || tt == 0) {
                Swal.fire({
                    icon: "error",
                    title: "Enter Duration (In Min)",
                })
            } else {
                $('.full_page_overlay').css('display', 'block');
                $.ajax({
                    type: 'POST',
                    url: "{{ url('teacher/resource_published') }}",
                    // dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id
                    },
                    success: function(res) {
                        $('.full_page_overlay').css('display', 'none');
                        console.log(res);
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: "Your resource has been published",
                            showConfirmButton: false,
                            timer: 1500
                        });

                        setTimeout(function() {
                            window.location.href = "{{ url('teacher/my_l_r') }}";
                        }, 1500);

                    }
                })
            }
        })
    </script>
</body>

</html>
