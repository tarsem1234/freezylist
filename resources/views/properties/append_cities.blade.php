<option>Select City</option>
@foreach($cities as $city)
<option <?php
if (!empty($cityName)) {
    if ($city->city == $cityName) {
        ?>
            selected="selected"
            <?php
        }
    }
    ?> value="{{$city->id}}">{{$city->city}}</option>
@endforeach