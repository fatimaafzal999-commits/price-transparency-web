let medicationList = (params) => {
    $('#medicationList').addClass('intrnal-loader');
    // console.log(params);

    $.post(params.route, params, function(response) {
        // console.log(response);
        if (response.location != undefined) {
            map.flyTo({
                center: [response.location['lng'], response.location['lat']],
                zoom: 11,
                speed: .7,
                curve: 1,
            });
        }

        $('#medicationList').html(response.result);
        
        $('#medicationList').removeClass('intrnal-loader');
        $('body').removeClass('loader');
    });
}