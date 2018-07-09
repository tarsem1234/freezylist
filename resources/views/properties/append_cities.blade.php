<option>Select Country</option>
@foreach($cities as $city)
<option <?php
if (!empty($cityName)) {
    if ($city->city == $cityName) {
        ?>
            selected="selected"
            <?php
        }
    }
    ?> value="{{$city->city}}">{{$city->city}}</option>
@endforeach