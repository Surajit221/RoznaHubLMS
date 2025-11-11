// var upload_file_id = '';
// var upload_direct = 0;
// $(document).on('keypress', '#search_img', function() {
//     if (event.key === "Enter") {
//         imgSearch(1);
//     }
// });

// setTimeout(function() {
//         $(".page_loader").addClass("body_activated")
//     }, 1500);

// $(document).on('click', '.page-item', function() {
//     $('.page-item').removeClass('active');
//     $(this).addClass('active');
//     var page = $(this).data('page');
//     imgSearch(page);
// });

// $(document).on('click', '.upload-icon', function() {
//     $('#upload_file').click();
// });

// function imgSel(type = 0) {
//     $('#upload_file').click();
//     upload_direct = type;
// }

// $(document).on('submit', '#submit_form', function(e) {
//     e.preventDefault();
//     var formData = new FormData(this);
//     $.ajax({
//         url: '/file_upload',
//         method: 'post',
//         data: formData,
//         async: false,
//         cache: false,
//         contentType: false,
//         enctype: 'multipart/form-data',
//         processData: false,
//         headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         },
//         success: function(response) {
//             console.log(response);
//             upload_file_id = response;
//             $('#upload_file').val('');
//             if (upload_direct == 1) {
//                 $('#upload_direct').attr('src', '{{env('APP_URL')}}'+upload_file_id);
//                 $('#icons').val(upload_file_id);

//             }
//             loadMedia();
//         }
//     });
// });

// function imgSearch(page) {
//     $("#loading_gif").css("display", "block");
//     var q = $("#search_img").val();
//     $("#img_result").html("");
//     $.ajax({
//         url:
//             "https://api.pexels.com/v1/search/?page=" +
//             page +
//             "&per_page=16&query=" +
//             q,
//         method: "get",
//         dataType: "json",
//         headers: {
//             Authorization:
//                 "563492ad6f9170000100000196388ef43731452bacd9bad8b8af977c",
//         },
//         success: function (data) {
//             console.log(data);
//             $("#loading_gif").css("display", "none");
//             if (data.photos.length > 0) {
//                 $("#pagination").css("visibility", "visible");
//             }
//             for (var i = 0; i < data.photos.length; i++) {
//                 var img =
//                     '<div class="col-md-3 my-2">' +
//                     '<img class="media-item" data-src="' +
//                     data.photos[i].src.landscape +
//                     '" src="' +
//                     data.photos[i].src.landscape +
//                     '" alt="' +
//                     data.photos[i].alt +
//                     '" width="100%" style="cursor: pointer; border-radius: 10px">';
//                 ("</div>");
//                 $("#img_result").append(img);
//             }
//         },
//     });
// }

// function loadMedia() {
//     $.ajax({
//         url: "/load_media",
//         method: "get",
//         dataType: "text",
//         success: function (data) {
//             console.log(data);
//             $("#img_galary").html(data);
//         },
//     });
// }

// loadMedia();
