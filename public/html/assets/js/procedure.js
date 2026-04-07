$(document).ready(function() {
    var procedure = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.obj.whitespace('description'),
        queryTokenizer: Bloodhound.tokenizers.whitespace,
        // local: procedureData,
    
        // clinic/procedures') }}/${clinicId}/${page}

        remote: {
            url: `${baseUrl}/clinic/procedures#%QUERY`,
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
    );
    
});