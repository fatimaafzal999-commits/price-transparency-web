let proceduresList = (params, map = undefined) => {
    $('#sidebar').addClass('intrnal-loader');
    $('.tt-menu').css('display', 'none');
    $('.tt-dataset-procedure').html('');

    if (params['procedureSearch'] == '' && map != undefined) {
        console.log("true: getting started the map...");
        // map.on('load', function (e) {
            let coords = map.getBounds();
            getGeoBoundingProcedures(coords._ne.lat, coords._ne.lng, coords._sw.lat, coords._sw.lng);
        // });

    }


    $.post(params.route, params, function(response) {
        console.log(response.test);
        if (response.status == 'error')
            toastr.error(response.message);

        $('#proceduresList').html(response.data);
        $('#relatedProceduresList').html(response.relatedProcedures);
        $("#relatedProceduresTitle").html("");
        if (response.relatedProceduresCount > 0) {
            $("#relatedProceduresTitle").html("<row><div class='col-md-12 text-info text-left'>Related Procedures</div></row>")
            $('#relatedProceduresTitle').show();
        }
        else if (response.relatedProceduresCount == 0 && response.proceduresCount == 0) {
            $('#relatedProceduresTitle').show();
            $('#relatedProceduresTitle').html("<row><div class='col-md-12 text-info text-center'>We couldn't find any procedure in 500 Miles radius!</div></row>");

        }


        $('#sidebar').removeClass('intrnal-loader');
        $('body').removeClass('loader');

        if (!(params['procedureSearch'] == '' && map != undefined)) {
            $('.custom-pin').css('display', 'none');
            $('.tt-menu').css('display', 'none');
            $('.tt-dataset-procedure').html('');

        }


    });
}
