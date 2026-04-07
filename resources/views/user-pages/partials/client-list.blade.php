<div class="row">
    <div class="col-12">
        <div class="table-responsive">
            <table  class="table table-condensed">
                <thead>
                <tr class="table-head">
                    <th scope="e">#</th>
                    <th scope="org">Organization</th>
                    <th scope="web">Website</th>
                    <th scope="contact">Contact Person</th>
                    <th scope="enable">Enable</th>
                    <th scope="status">Status</th>
                    <th scope="running">Running</th>
                    <th scope="action">Actions</th>
                </tr>
                </thead>
                <tbody>
                @if(count($clients))
                    @foreach($clients as $client)

                        <tr class="table-body">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ !is_null($client) ? $client->name : '-- -- --'  }}
                                <a data-toggle="tooltip" data-placement="top" title="{{ !is_null($client) ?$client->phone : '-- -- --'  }}" href="tel:{{ !is_null($client) ?$client->phone : '-- -- --'  }}"><i class="fa fa-lg fa-phone" aria-hidden="true"></i></a></td>
                            <td>{{ !is_null($client) ?$client->website : '-- -- --'  }}</td>
                            <td>{{ $client->person->first_name .' '.$client->person->last_name}}</td>
                            <td><input class="toggle-client" type="checkbox" data-id="{{ $client->id }}" data-toggle="toggle" data-on="Enabled" data-size="mini" data-onstyle="success" data-offstyle="warning" data-off="Disabled" {{ $client->enable == 1 ? 'checked' : '' }} ></td>
                            <td>
                                @if(!empty($client->end_point_url) && $client->configured == 0)
                                    <a data-toggle="tooltip" data-placement="top" title="Configure Client Application"
                                       href="{{ $client->web_url.'/admin/config.app?orgName='.$client->name.'&orgPhone='.$client->phone.'&orgEmail='.$client->email
                                               .'&orgWebsite='.$client->website.'&orgFax='.$client->fax
                                               .'&personFirstName='.$client->person->first_name.'&personLastName='.$client->person->last_name.'&personEmail='.$client->person->email.'&personPhone='.$client->person->phone
                                               .'&'.(!is_null($client->domains)?'domain='.$client->domains->pluck('domain')->join(','):'') }}"
                                       class="config-app-btn" target="_blank" rel="noopener">Config</a>
                                @else
                                    <i class="fa fa-check text-success fa-lg" data-toggle="tooltip" data-placement="top" title="Instance already configured." aria-hidden="true"></i>
                                @endif
                            </td>
                            <td>
                                @if($client->running == 1)
                                    <i class="fa fa-check text-success fa-lg" data-toggle="tooltip" data-placement="top" title="Last checked: {{ $client->last_checked_running_timestamp }}" aria-hidden="true"></i>
                                @else
                                    <i class="fa fa-times text-danger fa-lg" data-toggle="tooltip" data-placement="top" title="Instance is not running. Last checked: {{ $client->last_checked_running_timestamp }}" aria-hidden="true"></i>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-info btn-sm check-app-statuses" data-toggle="tooltip" data-placement="top" title="Click here to get latest statuses of this Instance." data-action="{{ $client->web_url }}" data-id="{{$client->id}}" ><i class="fa fa-refresh"></i></button>
                                <a href="{{ url('admin/corporateclients/'.$client->id.'/edit') }}" class="btn btn-sm btn-warning"><i class="fa fa-pencil"></i></a>
                                <button type="button" class="deleteClient btn btn-danger btn-sm"  data-id="{{$client->id}}" ><i class="fa fa-trash"></i></button></td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-center" colspan="5">No Data Found!</td>
                    </tr>
                @endif

                </tbody>

            </table>
        </div><!--table-responsive-->
    </div>
</div>
