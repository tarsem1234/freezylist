<option>Select ZipCode</option>
@foreach($zipCodes as $zipCode)
<option <?php
if (!empty($zip_id)) {
    if ($zipCode->id == $zip_id) {
        ?>
            selected="selected"
            <?php
        }
    }
    ?> value="{{$zipCode->id}}">{{$zipCode->zipcode}}</option>
@endforeach