@extends('layout.app')

@push('style')
<link rel="stylesheet" href="{{ URL::to('css/app.css') }}">
    {{-- <link rel="stylesheet" href="//cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css"> --}}
    <style>
        .twitter-typeahead {
            display: block !important;
        }
    
        .tt-menu {
            width: 100%;
            padding: 0px !important;
        }
    
        .tt-dataset {
            width: 100% !important;
            padding: 5px;
            background-color: beige;
            overflow-y: auto;
            max-height: 300px;
        }
    
        .tt-suggestion.tt-selectable {
            padding: 5px;
            border: 1px solid #eee;
            margin-bottom: 2px;
            text-align: left;
        }
    
        .tt-suggestion.tt-selectable:hover {
            background-color: #eee;
    
        }

        .pt-100 {
            padding-top: 100px !important;
        }

        .tt-suggestion:hover {
            color: #000;
        }

        .about-us-bg-color {
            height: 150vh !important;
        }

        td {
            font-size: 13px !important;
            color: #000 !important;
        }

        footer {
            position: relative !important;
            bottom: 0 !important;
            width: 100% !important;
            /* z-index: -1000 !important; */
        }
    
    </style>
@endpush

@section('content')
<div class="container-fluid about-us-bg-color">
    <div class="row justify-content-center pt-4">
        <div class="col-md-8 text-center">
            <h1 class="pb-4 mb-4">Insurance Data</h1>
            @if (session('message') != '')
                <div class="alert alert-danger alert-dismissible fade show text-left" role="alert">
                    <strong>Error: </strong> {{ session('message') }} 
                </div>
            @endif
            <form action="{{ URL::to('insurance-data') }}" method="get">
                <div class="form-row mb-2">
                    <div class="form-check ml-1">
                        <label class="form-check-label">
                        <input type="radio" class="form-check-input" name="searchType" value="cptcode" {{ request()->get('searchType') == 'cptcode' ? 'checked' : '' }}>
                        Cpt Code
                        </label>
                    </div>
                    <div class="form-check ml-2">
                        <label class="form-check-label">
                        <input type="radio" class="form-check-input" name="searchType" value="procedure" {{ request()->get('searchType') == 'procedure' ? 'checked' : '' }}>
                        Procedure
                        </label>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-md-7 form-group">
                        <input type="text" name="cpt" class="form-control procedureSearch" value="{{ request()->get('cpt') }}" placeholder="Search">
                    </div>
                    <div class="col-md-3 form-group">
                        <select name="state" class="custom-select">
                            @foreach ($states as $state)
                            <option value="{{ $state['abbreviation'] ?? '' }}" {{ (request()->get('state') ?? 'CA') == ($state['abbreviation'] ?? '') ? 'selected' : '' }}>
                                {{ $state['name'] ?? '' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <button type="submit" class="btn btn-primary btn-block">
                            Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row gutters-sm">
        <div class="col-md-12 mb-3">
            @if (isset($insuranceData))
            {{-- {{ dd($insuranceData) }} --}}
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped table-bordered w-100">
                        <thead>
                            <tr>
                                <th>Facility ID</th>
                                <th>Facility Name</th>
                                <th>Procedure</th>
                                <th colspan="2" class="text-center">Aetna</th>
                                <th colspan="2" class="text-center">Anthem</th>
                                <th colspan="2" class="text-center">UHC</th>
                                <th colspan="2" class="text-center">Cigna</th>
                                <th colspan="2" class="text-center">BCBS</th>
                                <th colspan="2" class="text-center">Humana</th>
                                <th colspan="2" class="text-center">Optima</th>
                                <th colspan="2" class="text-center">Tricare</th>
                            </tr>
                            <tr>
                                <th colspan="3"></th>
                                <th>Min</th>
                                <th>Max</th>
                                <th>Min</th>
                                <th>Max</th>
                                <th>Min</th>
                                <th>Max</th>
                                <th>Min</th>
                                <th>Max</th>
                                <th>Min</th>
                                <th>Max</th>
                                <th>Min</th>
                                <th>Max</th>
                                <th>Min</th>
                                <th>Max</th>
                                <th>Min</th>
                                <th>Max</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($insuranceData['insurance'] as $ins)
                            <tr>
                                <td>{{ $ins['facility_id'] ?? '' }}</td>
                                <td>{{ $ins['facility_name'] ?? '' }}</td>
                                <td>{{ $ins['description'] ?? '' }}</td>


                                <td>{{ ($ins['aetna_min'] ?? 0) != 0 ? number_format($ins['aetna_min'] ?? 0, 2) : '' }}</td>
                                <td>{{ ($ins['aetna__max'] ?? 0) != 0 ? number_format($ins['aetna__max'] ?? 0, 2) : '' }}</td>

                                <td>{{ ($ins['Anthm_min'] ?? 0) != 0 ? number_format($ins['Anthm_min'] ?? 0, 2) : '' }}</td>
                                <td>{{ ($ins['Anthm_max'] ?? 0) != 0 ? number_format($ins['Anthm_max'] ?? 0, 2) : '' }}</td>

                                <td>{{ ($ins['UHC_MIN'] ?? 0) != 0 ? number_format($ins['UHC_MIN'] ?? 0, 2) : '' }}</td>
                                <td>{{ ($ins['UHC_MAX'] ?? 0) != 0 ? number_format($ins['UHC_MAX'] ?? 0, 2) : '' }}</td>

                                <td>{{ ($ins['Cigna_MIN'] ?? 0) != 0 ? number_format($ins['Cigna_MIN'] ?? 0, 2) : '' }}</td>
                                <td>{{ ($ins['Cigna_MAX'] ?? 0) != 0 ? number_format($ins['Cigna_MAX'] ?? 0, 2) : '' }}</td>

                                <td>{{ ($ins['BCBS_MIN'] ?? 0) != 0 ? number_format($ins['BCBS_MIN'] ?? 0, 2) : '' }}</td>
                                <td>{{ ($ins['BCBS_MAX'] ?? 0) != 0 ? number_format($ins['BCBS_MAX'] ?? 0, 2) : '' }}</td>

                                <td>{{ ($ins['Humana_MIN'] ?? 0) != 0 ? number_format($ins['Humana_MIN'] ?? 0, 2) : '' }}</td>
                                <td>{{ ($ins['Humana_MAX'] ?? 0) != 0 ? number_format($ins['Humana_MAX'] ?? 0, 2) : '' }}</td>

                                <td>{{ ($ins['Optima_MIN'] ?? 0) != 0 ? number_format($ins['Optima_MIN'] ?? 0, 2) : '' }}</td>
                                <td>{{ ($ins['Optima_MAX'] ?? 0) != 0 ? number_format($ins['Optima_MAX'] ?? 0, 2) : '' }}</td>

                                <td>{{ ($ins['Tricare_MIN'] ?? 0) != 0 ? number_format($ins['Tricare_MIN'] ?? 0, 2) : '' }}</td>
                                <td>{{ ($ins['Tricare_MAX'] ?? 0) != 0 ? number_format($ins['Tricare_MAX'] ?? 0, 2) : '' }}</td>


                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            @endif                     
        </div>
    </div>
</div>


@endsection


@push('script')
<script>
    var baseUrl = `{{ URL::to('/') }}`;
    var appToken = `{{ csrf_token() }}`;

    function stripHtml(html)
    {
        let tmp = document.createElement("DIV");
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || "";
    }

</script>
{{-- <script src="{{ asset('html/assets/js/jquery-3.5.1.js') }}"></script> --}}
<script src="{{ asset('/html/assets/js/jquery.dataTables.min.js') }}"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js" integrity="sha384-bX64nQ/u/Jovgh0rdhdtHy2BMWv9TOOds6b4reiVcJ0KcA76JdIxmwar1pN2NsUj" crossorigin="anonymous"></script>
<script src="{{ asset('/html/assets/js/typehead.js') }}"></script>
<script src="{{ asset('/html/assets/js/elasticsearch.js') }}"></script>
<script>
    $(document).ready(function() {
        $('table').DataTable();

        $('.procedureSearch').bind("typeahead:selected", function () {
            let $this = $(this);
            $(".procedureSearch").typeahead('val', stripHtml($this.val()))
        });

    });

</script>
@endpush