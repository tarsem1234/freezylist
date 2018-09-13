<option value="">Select District</option>
@foreach($schoolDistricts as $key=>$district)
<option <?php
if (isset($district_id) && $district_id) {
    if ($district->id == $district_id) {
        ?>
            selected="selected"
            <?php
        }
    }
    ?> value="{{$district->id}}">{{$district->district}}</option>
@endforeach