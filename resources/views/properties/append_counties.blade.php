<option>Select County</option>
@foreach($counties as $county)
<option <?php
if (!empty($school_id)) {
    if ($county->id == $state_id) {
        ?>
            selected="selected"
            <?php
        }
    }
    ?> value="{{$county->id}}">{{$county->county}}</option>
@endforeach