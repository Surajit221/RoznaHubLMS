$(document).ready(function () {
    
    // This is only for setting button
    $("#setting-icon, #back-button").click(function () {
        $(".testing-interface, .test-user-interface").toggle();
    });
    
    // This is only for wallpaper
    $("#set-wallpaper, #close-wallpaer").click(function () {
        $(".set-wallpaper-box, #overlay").toggle();
        $("body").css("overflow", "hidden");
    });
    $("#close-wallpaer").click(function () {
        $("#overlay").hide();
        $("body").css("overflow", "auto");
    });
    
    // This is only for post
    $(".p-button, .postbtn").click(function () {
        $(".write-post-content-area").show(500);
    });
    $(".m-button").click(function () {
        $(".write-post-content-area").hide(500);
    });

    $(".addContent").click(function(){
        $(".add-content-area").show();
    });
  
    $("#postClose").click(function(){
        $(".add-content-area").hide();
    });
    
});