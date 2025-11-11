// Discover Slider js
$(document).ready(function () {
   $('.profile-dropdown .dropdown-menu').on('click', function (e) {
      e.stopPropagation();
   });

   $('.discover-slider').slick({
      arrows: false,
      dots: false,
      slidesToShow: 1.5,
      slidesToScroll: 1,
      vertical: true,
      infinite: true,
      autoplay: true,
      autoplaySpeed: 0,
      speed: 6000,
      cssEase: 'linear',
      pauseOnFocus: false,
      pauseOnHover: false,
   });
   $('.discover-slider2').slick({
      arrows: false,
      dots: false,
      slidesToShow: 1.5,
      slidesToScroll: 1,
      vertical: true,
      infinite: true,
      autoplay: true,
      autoplaySpeed: 0,
      speed: 7000,
      cssEase: 'linear',
      pauseOnFocus: false,
      pauseOnHover: false,
   });
   $('.recomendation-slider').slick({
      dots: false,
      slidesToScroll: 3,
      variableWidth: true,
      infinite: false,
      prevArrow:
         '<div class="left-arrow"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 320 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/></svg></div>',
      nextArrow:
         '<div class="right-arrow"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 320 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><style>svg{fill:#ffffff}</style><path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/></svg></div>',
      responsive: [
         {
            breakpoint: 576,
            settings: {
               slidesToScroll: 1,
            },
         },
      ],
   });
   $('.accordion-button').click(function () {
      if ($('.accordion-collapse.collapse.show')) {
         $(this).parent().parent().addClass('shadow-full');
         $('.accordion-button[ aria-expanded= false ]')
            .parent()
            .parent()
            .removeClass('shadow-full');
      }
   });

   $(function () {
      $('.accordion-collapse.collapse').parent().addClass('shadow-none');
      $('.accordion-collapse.collapse.show').parent().addClass('shadow-full');
   });

   // Sidebar menu js
   $('.menu-btn').click(function () {
      $('.page-left').addClass('show-sidemenu');
   });
   $('.close-btn').click(function () {
      $('.page-left').removeClass('show-sidemenu');
   });

   $('.custom-select').select2({
      minimumResultsForSearch: -1,
   });

   $(document).on('shown.bs.modal', () => {
     
      if ($.fn.select2 && $('.custom-select-modal').length > 0) {
         $('.custom-select-modal').select2({
            minimumResultsForSearch: Infinity,
            width: '100%',
            dropdownParent: $('#launch-modal')
         });
      }
   });

   let input = document.getElementById("inputFile");
   let fileName = document.getElementById("fileName")

   input.addEventListener("change", () => {
      let inputImage = document.querySelector("input[type=file]").files[0];

      fileName.innerText = inputImage.name;
   })  
   
});
