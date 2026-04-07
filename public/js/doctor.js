let drList = (params, mode) => {
    $('#paginationLoader').addClass('intrnal-loader');
    doctorListScrollOffset += 1000;

    // console.log(params);

    $.post(params.route, params, function(response) {
        // console.log(response);
        if (mode == 'a') {
            $('#doctorsListResult').append(response.result);
        }
        else if (mode == 'w') {
            $('.custom-pin').css('display', 'none');
            $('#doctorsListResult').html(response.result);
        }

        // $('#paginationLoader').removeClass('small-loader');
        if (response.doctorsCount == 0) {
            doctorListScrollOffset += 1000;
        }
        doctorListScrollOffset -= 1000;



        $('#paginationLoader').removeClass('intrnal-loader');
        $('body').removeClass('loader');
    });
}