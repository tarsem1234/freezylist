<option value="">{{empty($city_id) ? "US Cities" : "Select City"}}</option>
@foreach($cities as $city)
<option <?php
if (!empty($cityName)) {
    if ($city->city == $cityName) {
        ?>
            selected="selected"
            <?php
        } ?>value="{{$city->city}}">{{$city->city}}</option>
    <?php } ?>
        <?php if(!empty($city_id)){
        if ($city->id == $city_id) {
        ?>
            selected="selected"
            <?php
        }
    }
    ?> value="{{$city->city}}">{{$city->city}}</option>
@endforeach