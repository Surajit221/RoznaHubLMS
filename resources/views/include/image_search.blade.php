<div class="modal fade" id="image_search" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Media</h5>
                <button type="button" id="image_search_close" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <input type="text" class="form-control" name="" id="search_img" placeholder="Search images.." autofocus>
                </div>
                <div class="row justify-content-center">
                    <img src="{{ url('Loading_icon.gif') }}" id="loading_gif" alt="loading..."
                        style="display: none;">
                </div>
                <div class="row" id="img_result">

                </div>
                <div id="pagination" class="float-right">
                    <nav aria-label="...">
                        <ul class="pagination">
                            <li class="page-item active" data-page="1"><a class="page-link"
                                    href="#">1</a></li>
                            <li class="page-item" data-page="2"><a class="page-link" href="#">2</a></li>
                            <li class="page-item" data-page="3"><a class="page-link" href="#">3</a></li>
                            <li class="page-item" data-page="4"><a class="page-link" href="#">4</a></li>
                            <li class="page-item" data-page="5"><a class="page-link" href="#">5</a></li>
                            <li class="page-item" data-page="6"><a class="page-link" href="#">6</a></li>
                            <li class="page-item" data-page="7"><a class="page-link" href="#">7</a></li>
                            <li class="page-item" data-page="8"><a class="page-link" href="#">8</a></li>
                            <li class="page-item" data-page="9"><a class="page-link" href="#">9</a></li>
                            <li class="page-item" data-page="10"><a class="page-link" href="#">10</a>
                            </li>
                            <li class=" page-item" data-page="11"><a class="page-link" href="#">11</a>
                            </li>
                            <li class=" page-item" data-page="12"><a class="page-link"
                                    href="#">12</a></li>
                            <li class=" page-item" data-page="13"><a class="page-link"
                                    href="#">13</a></li>
                            <li class=" page-item" data-page="14"><a class="page-link"
                                    href="#">14</a></li>
                            <li class=" page-item" data-page="15"><a class="page-link"
                                    href="#">15</a></li>
                        </ul>
                    </nav>
                </div>
                {{-- <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="home-tab" data-bs-toggle="tab" href="#home" role="tab"
                            aria-controls="home" aria-selected="true">Search</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab"
                            aria-controls="profile" aria-selected="false">Galary</a>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <div class="form-group">
                            <input type="text" class="form-control" name="" id="search_img" placeholder="Search images..">
                        </div>
                        <div class="row justify-content-center">
                            <img src="{{ url('Loading_icon.gif') }}" id="loading_gif" alt="loading..."
                                style="display: none;">
                        </div>
                        <div class="row" id="img_result">

                        </div>
                        <div id="pagination" class="float-right">
                            <nav aria-label="...">
                                <ul class="pagination">
                                    <li class="page-item active" data-page="1"><a class="page-link"
                                            href="#">1</a></li>
                                    <li class="page-item" data-page="2"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item" data-page="3"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item" data-page="4"><a class="page-link" href="#">4</a></li>
                                    <li class="page-item" data-page="5"><a class="page-link" href="#">5</a></li>
                                    <li class="page-item" data-page="6"><a class="page-link" href="#">6</a></li>
                                    <li class="page-item" data-page="7"><a class="page-link" href="#">7</a></li>
                                    <li class="page-item" data-page="8"><a class="page-link" href="#">8</a></li>
                                    <li class="page-item" data-page="9"><a class="page-link" href="#">9</a></li>
                                    <li class="page-item" data-page="10"><a class="page-link" href="#">10</a>
                                    </li>
                                    <li class=" page-item" data-page="11"><a class="page-link" href="#">11</a>
                                    </li>
                                    <li class=" page-item" data-page="12"><a class="page-link"
                                            href="#">12</a></li>
                                    <li class=" page-item" data-page="13"><a class="page-link"
                                            href="#">13</a></li>
                                    <li class=" page-item" data-page="14"><a class="page-link"
                                            href="#">14</a></li>
                                    <li class=" page-item" data-page="15"><a class="page-link"
                                            href="#">15</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class=" tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="row justify-content-center">
                            <form id="submit_form">
                                @csrf
                                <input type="file" name="file" id="upload_file" accept="image/*"
                                    style="display: none;" />
                                <input type="submit" value="upload" name="upload_button" id="upload_btn"
                                    style="display: none;">
                            </form>
                            <i class="fa-solid fa-upload upload-icon"
                                style="font-size: 4.0em; background-color: #F7E6DD; padding: 10px; border-radius: 10px; cursor: pointer;"></i>
                        </div>
                        <div class="row" id="img_galary">

                        </div>
                    </div>
                </div> --}}

            </div>
        </div>
    </div>
</div>


<div style="display: none">
    <form method="post" id="attach_img_form">
        @csrf
        <input type="file" class="form-control" name="upload" id="singel_file" accept="image/*" required>
        <button type="submit" name="" id="singel_file_btn" class="btn btn-primary">Submit</button>
    </form>
</div>

<div style="display: none">
    <form method="post" id="ppt_attach_img_form">
        @csrf
        <input type="file" class="form-control" name="upload" id="ppt_singel_file" accept=".pptx" required>
        <input type="hidden" name="file_type" value="ppt">
        <button type="submit" name="" id="ppt_singel_file_btn" class="btn btn-primary">Submit</button>
    </form>
</div>


<script>
    var upload_file_id = '';
    var upload_direct = 0;
    $(document).on('keypress', '#search_img', function() {
        if (event.key === "Enter") {
            imgSearch(1);
        }
    });

    setTimeout(function() {
        $(".page_loader").addClass("body_activated")
    }, 1500);

    $(document).on('click', '.page-item', function() {
        $('.page-item').removeClass('active');
        $(this).addClass('active');
        var page = $(this).data('page');
        imgSearch(page);
    });

    $(document).on('click', '.upload-icon', function() {
        $('#upload_file').click();
    });

    function imgSel(type = 0) {
        $('#upload_file').click();
        upload_direct = type;
    }

    $(document).on('change', '#upload_file', function() {
        if (upload_direct == 1) {
            $('#upload_direct').attr('src', '{{ url('Loading_icon.gif') }}');
        }
        $('#upload_btn').click();
    });

    $(document).on('change', '#singel_file', function() {
        $('#singel_file_btn').click();
    });

    $(document).on('change', '#ppt_singel_file', function() {
        $('#ppt_singel_file_btn').click();
    });

    $(document).on('submit', '#submit_form', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: '/file_upload',
            method: 'post',
            data: formData,
            async: false,
            cache: false,
            contentType: false,
            enctype: 'multipart/form-data',
            processData: false,
            success: function(response) {
                console.log(response);
                upload_file_id = response;
                $('#upload_file').val('');
                if (upload_direct == 1) {
                    $('#upload_direct').attr('src', '{{ env('APP_URL') }}' + upload_file_id);
                    $('#icons').val(upload_file_id);

                }
                loadMedia();
            }
        });
    });

    function imgSearch(page) {
        $("#loading_gif").css("display", "block");
        var q = $("#search_img").val();
        if(q == ''){
            q = 'education';
        }
        $("#img_result").html("");
        $.ajax({
            url: "https://api.pexels.com/v1/search/?page=" +
                page +
                "&per_page=16&query=" +
                q,
            method: "get",
            dataType: "json",
            headers: {
                Authorization: "563492ad6f9170000100000196388ef43731452bacd9bad8b8af977c",
            },
            success: function(data) {
                console.log(data);
                $("#loading_gif").css("display", "none");
                if (data.photos.length > 0) {
                    $("#pagination").css("visibility", "visible");
                }
                for (var i = 0; i < data.photos.length; i++) {
                    var img =
                        '<div class="col-md-3 my-2">' +
                        '<img class="media-item" data-src="' +
                        data.photos[i].src.landscape +
                        '" src="' +
                        data.photos[i].src.landscape +
                        '" alt="' +
                        data.photos[i].alt +
                        '" width="100%" style="cursor: pointer; border-radius: 10px">';
                    ("</div>");
                    $("#img_result").append(img);
                }
            },
        });
    }

    function loadMedia() {
        $.ajax({
            url: "/load_media",
            method: "get",
            dataType: "text",
            success: function(data) {
                //console.log(data);
                $("#img_galary").html(data);
            },
        });
    }

    loadMedia();
</script>
