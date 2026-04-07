<div class="row justify-content-end">
    <div class="col-md-4 text-right">
        
        <div class="mr-0 pull-right">
            {{-- @if(auth()->check() && $like)
                @if($liked > 0)
                <a href="javascript:void(0)" class="mr-3 item-fav" style="margin-top: -4px;" onclick="saveItem({{ $medication['product_id'] }}, this, true, 'medication');">
                    <i class="fa fa-heart"></i>
                </a>
                @else
                <a href="javascript:void(0)" class="mr-3 item-fav" style="margin-top: -4px;" onclick="saveItem({{ $medication['product_id'] }}, this, false, 'medication');">
                    <i class="fa fa-heart-o"></i>
                </a>
                @endif
            @endif --}}

            <span class="fa fa-times text-danger" onclick="$('.hospital-panel').removeClass('popup-block').addClass('d-none')"></span>
        </div>
    </div>
</div>


<div class="hospital-panel-head d-flex"></div>
  <div class="card mt-3">
    <div class="card-body hospital-card-info">
        <label>Proprietary Name:</label>
        <p class="mb-0">{{ $medication['proprietary_name'] ?? 'NA' }}</p>

        <label>Non Proprietary Name:</label>
        <p class="mb-0">{{ $medication['non_proprietary_name'] ?? 'NA' }}</p>

        <label>Substance Name:</label>
        <p class="mb-1">{{ $medication['substance_name'] ?? 'NA' }}</p>

        <label>Dosage Form Name:</label>
        <p class="mb-1">{{ $medication['dosage_form_name'] ?? 'NA' }}</p>

        <label>Route Name:</label>
        <p class="mb-1">{{ $medication['route_name'] ?? 'NA' }}</p>

        <label>Strength:</label>
        <p class="mb-1">{{ $medication['active_numerator_strength'] ?? 'NA' }} {{ $medication['active_ingred_unit'] ?? 'NA' }}</p>

        @if (auth()->check())
        @if (auth()->user()->insurance == 'UHC' && !is_null($drugTier))

        <label>Drug Tier:</label>
        <p class="mb-1">{{ $drugTier }}</p>

        @endif
        @endif
    </div>
</div>

@if (count($medication['products']) > 0)
    @foreach ($medication['products'] as $product)
    <div class="card mt-3">
        <div class="card-body hospital-card-info">
            <div class="row">
                <div class="col-md-10">
                    <label>Labeler Name:</label>
                    <p class="mb-1">{{ $product['labeler_name'] ?? 'NA' }}</p>
        
                    <label>Product NDC:</label>
                    <p class="mb-1">{{ $product['product_ndc'] ?? 'NA' }}</p>
        
                </div>
                <div class="col-md-2 text-right">
                    @if(auth()->check() && $like)
                        @if($product['liked'] > 0)
                        <a href="javascript:void(0)" class="item-fav" data-id="{{ $product['product_id'] }}" onclick="saveItem({{ $product['product_id'] }}, this, true, 'medication');">
                            <i class="fa fa-heart"></i>
                        </a>
                        @else
                        <a href="javascript:void(0)" class="item-fav" data-id="{{ $product['product_id'] }}" onclick="saveItem({{ $product['product_id'] }}, this, false, 'medication');">
                            <i class="fa fa-heart-o"></i>
                        </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endif