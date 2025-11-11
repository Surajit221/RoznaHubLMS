// Discover Slider js
$(document).ready(function () {
  $(".profile-dropdown .dropdown-menu").on("click", function (e) {
    e.stopPropagation();
  });

  $(".discover-slider").slick({
    arrows: false,
    dots: false,
    slidesToShow: 1.5,
    slidesToScroll: 1,
    vertical: true,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 0,
    speed: 6000,
    cssEase: "linear",
    pauseOnFocus: false,
    pauseOnHover: false,
  });
  $(".discover-slider2").slick({
    arrows: false,
    dots: false,
    slidesToShow: 1.5,
    slidesToScroll: 1,
    vertical: true,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 0,
    speed: 7000,
    cssEase: "linear",
    pauseOnFocus: false,
    pauseOnHover: false,
  });
  $(".recomendation-slider").slick({
    arrows: false,
    dots: false,
    slidesToScroll: 3,
    variableWidth: true,
    infinite: false,
    responsive: [
      {
        breakpoint: 576,
        settings: {
          slidesToScroll: 1,
        },
      },
    ],
  });
  $(".content-slider").slick({
    arrows: true,
    dots: false,
    slidesToScroll: 3,
    variableWidth: true,
    infinite: false,
    prevArrow:
      "<span class='content-slider-prev'><img class='slick-prev' src='assets/images/left-arrow-light.svg'></span>",
    nextArrow:
      "<span class='content-slider-next'><img class='slick-next' src='assets/images/left-arrow-light.svg'></span>",
    responsive: [
      {
        breakpoint: 576,
        settings: {
          slidesToScroll: 1,
        },
      },
    ],
  });
  $(".accordion-button").click(function () {
    if ($(".accordion-collapse.collapse.show")) {
      $(this).parent().parent().addClass("shadow-full");
      $(".accordion-button[ aria-expanded= false ]")
        .parent()
        .parent()
        .removeClass("shadow-full");
    }
  });

  $(function () {
    $(".accordion-collapse.collapse").parent().addClass("shadow-none");
    $(".accordion-collapse.collapse.show").parent().addClass("shadow-full");
  });

  // Sidebar menu js
  $(".menu-btn").click(function () {
    $(".page-left").addClass("show-sidemenu");
  });
  $(".close-btn").click(function () {
    $(".page-left").removeClass("show-sidemenu");
  });
});
