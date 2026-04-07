var page = 1;
var _requestDetail = _patientName = _date = _request = _status = _priority = 'asc';

getTickets(1);

function genRow(hq) {
    let td = '<td class="col-md-1 x">';
    let baseUrl = bUrl;
    let img = `<img src="${bUrl}/html/assets/img/man.svg" class="call-req-user">`;
    let type = 'other';
    let fileLinks = '';
    let request = '';
    let status = 'N/A';
    let option = '';
    let priorty;
    let action = '<td class="col">';
    
    if (ticketAction || false)
        action += `<button type="button" class="btn btn-sm assign-ticket btn-block btn-sign-in" onclick="openAssignTicketModal(${hq.id})">
                    Assign Ticket
                </button>`;

    if (assigned || false) {
        if (hq.assigned_by != undefined && hq.assigned_to != undefined) {
            action += `${hq.assigned_by.first_name || ''} assigned ticket to ${hq.assigned_to.first_name || ''}`;

        }
    }

    action += `<button type="button" class="btn btn-primary btn-sm assign-ticket btn-block btn-primary" onclick="seeDetailModal('${hq.id}')">
                See Detail
            </button><td>`;

    if (hq.status == 1)
        td = '<td class="priority-low col-md-1 x">';
    else if (hq.status == 2) 
        td = '<td class="priority-normal col-md-1 x">';
    else if (hq.status == 3)
        td = '<td class="priority-high col-md-1 x">';

    if (hq.user && hq.user.picture != '')
        img = `<img width="50px" src="${baseUrl}${hq.user.picture || '/html/assets/img/man.svg'}" class="call-req-user">`;

    if(hq.type == 0)
        type = 'Question about my medical bill';
    else if(hq.type == 1)
        type = 'Procedure Questions';
    else if(hq.type == 2)
        type = 'Schedule Appointment';
    

    if (hq.files.length > 0) {
        hq.files.forEach(file => {
            fileLinks += `<a href="${baseUrl}${file.path}">
                            ${file.name}
                        </a>`;
        });
    }

    if (hq.status == 0) {
        request = `<a href="${baseUrl}/admin/help-hotline/status/3/${hq.id}" class="btn btn-success btn-sm">
                    Accept
                </a>
                <a href="${baseUrl}/admin/help-hotline/status/2/${hq.id}" class="btn btn-danger btn-sm">
                    Reject
                </a>`;
    }
    else if (hq.status == 3 || hq.status == 1) {
        if (hq.changed_by != undefined){
            request = `<span class="text-success d">Accepted</span> by ${hq.changed_by.first_name || ''}`;
        }
    }
    else if (hq.status == 2) {
        if (hq.changed_by != undefined){
            request = `<span class="text-danger d">Rejected</span> by ${hq.changed_by.first_name || ''}`;
        }
    }
    if(hq.status == 3) 
        status = `<span class="badge badge-pill badge-warning">Pending</span>`;
    else if(hq.status == 1)
        status = `<span class="badge badge-pill badge-success">Completed</span>`;
    else if(hq.status == 2)
        status = `<span class="badge badge-pill badge-danger">Rejected</span>`;
    

    if (hq.status == 1 || hq.status == 3) {
        if (hq.priorty == undefined) 
            priorty = 'N/A';
        else if (hq.priorty == 1)
            priorty = '<div class="col-md-6"><span class="priority-span high">high</span></div>';
        else if (hq.priorty == 2)
            priorty = '<div class="col-md-6"><span class="priority-span normal">normal</span></div>';
        else if (hq.priorty == 3)
            priorty = '<div class="col-md-6"><span class="priority-span low">low</span></div>';

        priorty += `<div class="col-md-6"> 
                        <a href="javascript:void(0)" onclick="openPriortyModel(${hq.id}, ${hq.priorty || '-1' }, '${hq.notes || "-1"}', ${hq.status});">
                            <img src="${baseUrl}/html/assets/img/dots.svg" />
                        </a>
                    </div>`; 
    }

    return `
    <tr class="row ml-0 mr-0">
        ${td}    
            #TK${uIdGen(hq.id)}
        </td>
        <td class="col-md-3 a">
            <div class="row">
                <div class="col-md-2">
                    ${img}
                </div>
                <div class="col-md-10">
                    <span class="p-title">
                        ${type}
                    </span>
                    <br>
                    <span class="span-desc">
                        ${hq.detail || ''}

                    ${fileLinks}
                    </span>
                </div>
            </div>
        </td>
        <td class="pName col b">
            ${hq.user.first_name || ''} ${hq.user.last_name || ''}
        </td>
        <td class="col-md-1 c">
            <div>${hq.created_at.split(' ')[1] || '--'}</div>
            <span class="col-time">${hq.created_at.split(' ')[0] || '--'}</span>
        </td>
        <td class="col-md-2 d">
            ${request}
        </td>
        <td class="col-md-1 e">
            ${status}
        </td>
        <td class="col f">
            <div class="row">
            ${priorty || ''}
            </div>
        </td>
        ${action}

    </tr>`;
}

function openPriortyModel(queryId, priorty = '', notes = '', status) {
    if (priorty != '-1')
        $('#priorty').val(priorty);

    if (notes == '-1') notes = '';

    $('#queryId').val(queryId);
    $('#notes').val(notes);
    $('#status').val(status);

    $('#priortyModel').modal('show');
}

function openAssignTicketModal(id) {
    $('#hqId').val(id);
    $('#assignModel').modal('show');
}

function uIdGen(id) {
    var str = "" + id;
    var pad = "0000"
    var ans = pad.substring(0, pad.length - str.length) + str
    return ans;
}



function getTickets(page) {
    let rows = '';
    $.get(ticketUrl + page, function(res) {
        
        res.data.forEach(row => {
            rows += genRow(row);
        })

        $('#ticketsTableResult').append(rows);
    });
}

function sortTable(table, order, attr) {
    var asc   = order === 'asc',
        tbody = table.find('tbody');

    tbody.find('tr').sort(function(a, b) {
        if (asc) {
            if (attr == 'c'){
                return $(`td.${attr}:first`, a).text().localeCompare($(`td.${attr}:first`, b).text(), 'en', {numeric: true});
            }

            return $(`.${attr}:first`, a).text().localeCompare($(`.${attr}:first`, b).text());
        } else {
            if (attr == 'c'){
                return $(`td.${attr}:first`, b).text().localeCompare($(`td.${attr}:first`, a).text(), 'en', {numeric: true});
            }

            return $(`.${attr}:first`, b).text().localeCompare($(`.${attr}:first`, a).text());
        }
    }).appendTo(tbody);
}

function searchTicket() {
    let query = $.trim($('#searchTicket').val()).toLowerCase();

    $('#tableCard').addClass('intrnal-loader');
    let data = {
        _token: csrf,
        query: query
    };

    $.post(searchTickets, data, function(res) {
        let rows = '';

        console.log(res);
        if (res != ''){
            res.forEach(row => {
                rows += genRow(row);
            })
        }


        $('#ticketsTableResult').html(rows);
        $('#tableCard').removeClass('intrnal-loader');

    })
}

$(document).ready(function() {
    $('#mywindow').on('scroll', function() {
        if($('#mywindow').scrollTop() + $('#mywindow').height() + 1 >= $('#evidenceTable').height() ){
            page++;
            console.log("loading page " + page);
            getTickets(page);


            return false;
        }
        
    });

    $('#searchTicket').keypress(function (e) {
        if (e.which == 13) {
            searchTicket();
            return false;    //<---- Add this line
        }
    });

    
    $('#sortId').on('click', function () {
        if (_requestDetail == 'asc'){
            sortTable($('#ticketTable'),'asc', 'x');
            _requestDetail = 'desc';
        }
        else {
            sortTable($('#ticketTable'),'desc', 'x');
            _requestDetail = 'asc';
        }
    })


    $('#sortRequestDetail').on('click', function () {
        if (_requestDetail == 'asc'){
            sortTable($('#ticketTable'),'asc', 'a');
            _requestDetail = 'desc';
        }
        else {
            sortTable($('#ticketTable'),'desc', 'a');
            _requestDetail = 'asc';
        }
    })

    $('#sortPatientName').on('click', function () {
        console.log("clicked");

        if (_patientName == 'asc'){
            sortTable($('#ticketTable'),'asc', 'b');
            _patientName = 'desc';
        }
        else {
            sortTable($('#ticketTable'),'desc', 'b');
            _patientName = 'asc';
        }
    })

    $('#sortDate').on('click', function () {
        console.log("clicked");

        if (_date == 'asc'){
            sortTable($('#ticketTable'),'asc', 'c');
            _date = 'desc';
        }
        else {
            sortTable($('#ticketTable'),'desc', 'c');
            _date = 'asc';
        }
    })

    $('#sortRequest').on('click', function () {
        console.log("clicked");

        if (_request == 'asc'){
            sortTable($('#ticketTable'),'asc', 'd');
            _request = 'desc';
        }
        else {
            sortTable($('#ticketTable'),'desc', 'd');
            _request = 'asc';
        }
    })

    $('#sortStatus').on('click', function () {
        console.log("clicked");

        if (_status == 'asc'){
            sortTable($('#ticketTable'),'asc', 'e');
            _status = 'desc';
        }
        else {
            sortTable($('#ticketTable'),'desc', 'e');
            _status = 'asc';
        }
    })

    $('#sortPriority').on('click', function () {
        console.log("clicked");

        if (_priority == 'asc'){
            sortTable($('#ticketTable'),'asc', 'f');
            _priority = 'desc';
        }
        else {
            sortTable($('#ticketTable'),'desc', 'f');
            _priority = 'asc';
        }
    })

});