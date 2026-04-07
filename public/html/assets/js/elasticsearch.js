$(document).ready(function() {
    var procedure = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.obj.whitespace('description'),
        queryTokenizer: Bloodhound.tokenizers.whitespace,
        // local: procedureData,

        remote: {
            url: `${baseUrl}/elasticsearch/cdm/suggestion#%QUERY`,
            wildcard: '%QUERY',
            transport: function (opts, onSuccess, onError) {
                var url = opts.url.split("#")[0];
                var query = opts.url.split("#")[1];
                $.post({
                    url: url,
                    data: { _token: appToken, query: query },
                    success: onSuccessMethod,
                    error: onError,
                });

                function onSuccessMethod(response) {
                    // console.log(response);
                  onSuccess(response);

                }
            }
        }
    });

    $(".procedureSearch").typeahead(
        {
            hint: true,
            highlight: true /* Enable substring highlighting */,
            minLength: 3 /* Specify minimum characters required for showing result */
        },
        {
            name: "procedure",
            source: procedure,
            limit: Infinity,
            display: 'description',
            templates: {
                suggestion: function(data) {
                   return `<div>${data.description}</div>`;
                }

            }

        }
    ).on('keydown', this, function (event) {
        if (event.keyCode == 38 || event.keyCode == 40) {
            // console.log(event);
            let $this = $(this);
            //     console.log($this.val());
                $("#procedureSearch").val(stripHtml($this.val()))
            // $('#input').typeahead('close');
        }
    });


    // Hospital Suggestion
    var hospitals = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.whitespace,
        queryTokenizer: Bloodhound.tokenizers.whitespace,

        remote: {
            url: `${baseUrl}/elasticsearch/hospital/suggestion#%QUERY`,
            wildcard: '%QUERY',
            transport: function (opts, onSuccess, onError) {
                var url = opts.url.split("#")[0];
                var query = opts.url.split("#")[1];
                $.post({
                    url: url,
                    data: { _token: appToken, query: query },
                    success: onSuccessMethod,
                    error: onError,
                });

                function onSuccessMethod(response) {
                    // console.log(response);
                  onSuccess(response);

                }
            }
        }
    });

    $(".hospitalSearch").typeahead(
        {
            hint: true,
            highlight: true /* Enable substring highlighting */,
            minLength: 3 /* Specify minimum characters required for showing result */
        },
        {
            name: "hospitals",
            source: hospitals,
            limit: Infinity,
   
        }
    );

});
