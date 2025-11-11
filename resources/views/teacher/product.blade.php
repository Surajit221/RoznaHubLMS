@extends('teacher.layout.teacher')
@section('main-content')
    <style>

    </style>
    <div class="main-content">
        <!-- Product tab section start -->
        <section class="product-tab-wrapper">
            <button class="btn btn-ternary add-product-btn" data-bs-toggle="modal"
                data-bs-target="#addProductModal"><span>+</span> Add Product</button>
            <ul class="nav nav-pills mb-3 product-list-tab" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-shelf-book-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-shelf-book" type="button" role="tab" aria-controls="pills-shelf-book"
                        aria-selected="true">Rozna
                        Shelf Book</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-assignment-book-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-assignment-book" type="button" role="tab"
                        aria-controls="pills-assignment-book" aria-selected="false">Assignment Book</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-presentation-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-presentation" type="button" role="tab"
                        aria-controls="pills-presentation" aria-selected="false">Elevate Textbook</button>
                </li>
            </ul>
            <div class="tab-content product-list-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-shelf-book" role="tabpanel"
                    aria-labelledby="pills-shelf-book-tab" tabindex="0">
                    <div class="product-table-wrapper">
                        <div class="product-table-header">
                            <div class="row-wrapper">
                                <div class="product-row">
                                    <div class="product-col-1">
                                        <span class="header-title">COVER</span>
                                    </div>
                                    <div class="product-col-2">
                                        <span class="header-title">TITLE</span>
                                    </div>
                                    <div class="product-col-3">
                                        <span class="header-title">EXP. DATE</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="product-table-body">
                            @foreach ($shelf as $item)
                                <div class="row-wrapper">
                                    <div class="product-row">
                                        <div class="product-col-1">
                                            <span class="product-img">
                                                <img src="https://www.roznahub.com/admin/admin/cover_pic/{{ $item->cover_pic }}"
                                                    alt="">
                                            </span>
                                        </div>
                                        <div class="product-col-2">
                                            <span class="header-title">{{ $item->name }}</span>
                                        </div>
                                        <div class="product-col-3">
                                            <span
                                                class="header-title">{{ date('d M, Y', strtotime($item->exp_date)) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-assignment-book" role="tabpanel"
                    aria-labelledby="pills-assignment-book-tab" tabindex="0">
                    <div class="product-table-wrapper">
                        <div class="product-table-header">
                            <div class="row-wrapper">
                                <div class="product-row">
                                    <div class="product-col-1">
                                        <span class="header-title">COVER</span>
                                    </div>
                                    <div class="product-col-2">
                                        <span class="header-title">TITLE</span>
                                    </div>
                                    <div class="product-col-3">
                                        <span class="header-title">EXP. DATE</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="product-table-body">
                            @foreach ($html as $item)
                                <div class="row-wrapper">
                                    <div class="product-row">
                                        <div class="product-col-1">
                                            <span class="product-img">
                                                <img src="https://www.roznahub.com/admin/hub/{{ $item->icon }}"
                                                    alt="">
                                            </span>
                                        </div>
                                        <div class="product-col-2">
                                            <span class="header-title">{{ $item->name }}</span>
                                        </div>
                                        <div class="product-col-3">
                                            <span
                                                class="header-title">{{ date('d M, Y', strtotime($item->exp_date)) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-presentation" role="tabpanel" aria-labelledby="pills-presentation-tab"
                    tabindex="0">
                    <div class="product-table-wrapper">
                        <div class="product-table-header">
                            <div class="row-wrapper">
                                <div class="product-row">
                                    <div class="product-col-1">
                                        <span class="header-title">COVER</span>
                                    </div>
                                    <div class="product-col-2">
                                        <span class="header-title">TITLE</span>
                                    </div>
                                    <div class="product-col-3">
                                        <span class="header-title">EXP. DATE</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="product-table-body">
                            @foreach ($pre as $item)
                                <div class="row-wrapper">
                                    <div class="product-row">
                                        <div class="product-col-1">
                                            <span class="product-img">
                                                <img src="https://www.roznahub.com/admin/hub/{{ $item->icon }}"
                                                    alt="">
                                            </span>
                                        </div>
                                        <div class="product-col-2">
                                            <span class="header-title">{{ $item->name }}</span>
                                        </div>
                                        <div class="product-col-3">
                                            <span
                                                class="header-title">{{ date('d M, Y', strtotime($item->exp_date)) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Product tab section end -->

    </div>
    <!--Add products Modal -->
    <div class="modal fade add-product-modal" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="inputwi-wrapper">
                        <label class="form-label">Add New Product Key</label>
                        <div class="input-container">
                            <span class="icon-wrapper">
                                <img src="{{ URL::asset('assets/images/key-icon.svg') }}" alt="Master Key">
                            </span>
                            <input type="text" id="keys" class="form-control" placeholder="Enter Master Key" />
                        </div>
                    </div>
                    <div class="btn-wrapper">
                        <button class="btn btn-ternary add-product-btn" id="add_kry">Add Product</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        $(document).on('click', '#add_kry', function(d) {
            var pin = $('#keys').val();
            if (pin == '') {
                swal("Enter master key");
            } else {
                swal({
                    title: "Please Wait!",
                    text: "checking your master key!",
                    icon: "warning",
                    buttons: false,
                    dangerMode: true,
                });
                checkKeys(pin);
            }
        });

        function checkKeys(pin) {
            $.ajax({
                url: '/elevate_Key_check',
                method: 'post',
                data: {
                    _token: '{{ csrf_token() }}',
                    pin
                },
                success: function(d) {
                    if (d.pass) {
                        swal({
                            title: "Success!",
                            text: d.msg,
                            icon: "success",
                            button: "Dismiss",
                        });
                        location.reload();
                    } else {
                        swal({
                            title: "Error!",
                            text: d.msg,
                            icon: "error",
                            button: "Dismiss",
                        });
                    }
                }
            });
        }
    </script>
@endsection
