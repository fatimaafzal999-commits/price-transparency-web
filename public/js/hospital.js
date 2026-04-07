let hospitalList = (params, map = undefined) => {
    $('#paginationLoader').addClass('intrnal-loader');

    if (params['hospitalSearch'] == '' && map != undefined) {
        let coords = map.getBounds();
        getGeoBoundingProcedures(coords._ne.lat, coords._ne.lng, coords._sw.lat, coords._sw.lng);
    }

    $.post(params.route, params, function(response) {
        // console.log(response);
        $('#hospitalList').html(response);

        $('#paginationLoader').removeClass('intrnal-loader');
        $('body').removeClass('loader');
    });
}
