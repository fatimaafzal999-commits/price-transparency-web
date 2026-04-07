var progress = setInterval(function () {
    var $bar = $("#bar");

    if ($bar.width() <= 100 + "%") {
        clearInterval(progress);
    } else {
        $bar.width($bar.width() - 50);
    }
}, 800);

$(window).on('load', function () {
  $("#bar").width(0 + "%");
});