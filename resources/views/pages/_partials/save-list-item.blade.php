<style> 
#list-items-table{
    table-layout: fixed !important;
    word-wrap:break-word;
}
</style>

<div class="card">
    <div class="card-body f9-rad-10 mt-4">
        <div class="row">
            <div class="col-md-6 text-left">
                <h3 id="listTableTitle">
                    {{ $list->name ?? '' }} 
                    <a href="javascript:void(0)" id="editNewList" data-name="{{ $list->name ?? '' }}" data-id="{{ Crypt::encrypt($list->id) }}" data-toggle="modal" data-target="#editListModal">
                        <span class="fa fa-pencil ml-2"></span>
                    </a>
                </h3>
            </div>
            <div class="col-md-6 text-right">
                <a href="javascript:void(0)" id="printListTable" class="btn rem-btn pb-0 pt-0">Print</a>
                <a href="javascript:void(0)" id="removeSelectedItems" class="btn rem-btn pb-0 pt-0">Remove Selected</a>
            </div>
        </div>
        
        <table id="listTable" class="table hard-width my-files-table overflowed-table table-default table-border mt-0 mb-2 list-items-table">
            <thead class="pb-3">
                <tr class="text-center">
                    <th scope="check" class="check-col pr-0 line" id=>
                        <div class="form-check pl-2 pr-2 shoppinglistitem-checkall">
                            <input  type="checkbox" value="" id="flexCheckDefault" >
                        </div>
                    </th>
                    <th scope="itemName" class="text-left pl-4">Name</th>
                    <th scope="itemType" class="text-left pl-4">Type</th>
                    <th scope="itemLocation" class="text-left pl-4">Location</th>
                    <th scope="itemCost" class="text-left pl-4 pr-4 item-cost">
                        Cost
                    </th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $listItems = $list->items ?? [];
                    $grandTotal = 0;
                    $priceArray = [];
                @endphp 
        
                @forelse ($listItems as $item)
                @php 
        
                    $itemName = "";
                    $itemPrice = "";
                    $itemLocation = "";
        
                    if (!is_null($item->detail)) {
                        $itemData = json_decode($item->detail->item_data ?? '');
                        if ($item->type == 'procedure') {
                            $itemName = $itemData->description ?? '';
                            $itemPrice = $itemData->price ?? '';
                            $itemLocation = $itemData->address ?? '';
                        }
                        else if ($item->type == 'medication') {
                            $proprietaryName = $itemData->proprietary_name ?? ''; 
                            $nonProprietaryName = $itemData->non_proprietary_name ?? ''; 
                            $routeName = $itemData->route ?? ''; 
                            $itemName = "{$proprietaryName} {$nonProprietaryName} {$routeName}";
                        }
                    }

                    if ($itemPrice != '') {
                        $grandTotal += $itemPrice;
                        $priceArray[]['price'] = $itemPrice;
                    }
                    else {
                        $priceArray[]['price'] = 0;
                    }
        
                @endphp 
                <tr>
                    <td class=" text-center line">
                        <div class="form-check pl-2 pr-2">
                            <input class="shoppinglistitem-check"  type="checkbox" name="items[]" value="{{ Crypt::encrypt($item->id) }}">
                        </div>
                    </td>
                    <td class="text-left pl-4">
                        {{ $itemName ?? '' }}
                    </td>
                    <td class="text-left pl-4">
                        {{ $item->type ?? '' }}
                    </td>
                    <td class="text-left pl-4">
                        {{ $itemLocation ?? '' }}
                    </td>
                    <td class="text-left pl-4 pr-4">
                        @if ($itemPrice != "")
                        ${{ number_format($itemPrice, 2) }}
                        @endif
                    </td>
                </tr>
                @empty
                @endforelse
            
            </tbody>
            <tfoot>
                <tr>
                    <td class="text-left pl-4" colspan="4">
                        <h3>Total</h3>
                    </td>
                    <td class="text-left pl-4 pr-4">
                        ${{ number_format($grandTotal, 2) ?? 0 }}
                    </td>
                </tr>
            </tfoot>
        </table>
        
    </div>
</div>
