@if(!empty($services))
@foreach($services as $key=>$service)
<div class="service-checkbox checkbox">
    <input type="checkbox" class="styled-checkbox" id="styled-checkbox{{$key+1}}" name="services[]" data-rule-required="true" value="{{ $service->id }}"> {{ $service->service }}
    <label for="styled-checkbox{{$key+1}}"></label>
</div>
@endforeach
@endif