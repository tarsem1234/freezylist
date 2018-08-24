<option value="">{{isset($usCities) ? "US Cities" : "Select City"}}</option>
@foreach($cities as $city)
<option <?php
if (!empty($cityName)) {
    if ($city->city == $cityName) {
        ?>
            selected="selected"
            <?php
        } ?>value="{{$city->city_code}}">{{$city->city}}</option>
    <?php } ?>
        <?php if(isset($city_id)){
        if ($city->id == $city_id) {
        ?>
            selected="selected"
            <?php
        }
    }
    ?> value="{{$city->id}}">{{$city->city}}</option>
@endforeach