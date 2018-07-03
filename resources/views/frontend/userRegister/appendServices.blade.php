@if(!empty($services))
@foreach($services as $key=>$service)
<div class="service-checkbox checkbox">
    <input type="checkbox" class="styled-checkbox" id="styled-checkbox{{$key+1}}" name="services[]" data-rule-required="true" value="{{ $service->id }}">
    <label for="styled-checkbox{{$key+1}}">{{ $service->service }}</label>
</div>
@endforeach
@endif