<option value="">Select City</option>
@foreach($cities as $city)
    <option value="{{ $city['city']}}">{{$city['city'] .request()->get('state')}}</option>
@endforeach
