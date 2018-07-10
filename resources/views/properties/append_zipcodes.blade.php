<option>Select County</option>
@foreach($zipCodes as $zipCode)
<option <?php
if (!empty($school_id)) {
    if ($zipCode->id == $state_id) {
        ?>
            selected="selected"
            <?php
        }
    }
    ?> value="{{$zipCode->id}}">{{$zipCode->zipcode}}</option>
@endforeach