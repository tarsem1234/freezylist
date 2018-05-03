@if(!empty($services))
@foreach($services as $service)
<div class="service-checkbox">
    <input type="checkbox" name="services[]" data-rule-required="true" value="{{ $service->id }}"> {{ $service->service }}
</div>
@endforeach
@endif