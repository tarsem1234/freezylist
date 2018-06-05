@extends('frontend.layouts.app')

@section('content')
<div class="row">
    {{-- dd($user->toArray()) --}}

    <div class="col-md-9 col-xs-12 col-lg-9 col-sm-9" id="myprofile-text">
        <h4><img src="img/informationarrow1.png" id="informationarrow" alt="Responsive image">Edit Profile</h4>
        <img src="img/bar.png" width="75%" style="margin-bottom: 15px;" class="img-responsive" alt="Responsive image">
        <div class="row">
            <div class="col-md-8 col-xs-12 col-sm-9 col-lg-8">
                {{ Form::open(['route' => ['frontend.profileUpdateSave'], 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}

                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Name</label>
                    <div class="col-sm-8">
                        @if(isset($user->user_profile))
                        <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter the name" data-rule-minlength="1" id="name" name="name" value="{{ $user->user_profile->full_name }}" aria-required="true">
                        @endif
                        @if(isset($user->business_profile))
                        <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter the name" data-rule-minlength="1" id="name" name="name" value="{{ $user->business_profile->company_name }}" aria-required="true">
                        @endif
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Email</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="email" data-rule-required="true" data-rule-email="true" data-msg-required="Please enter email" name="email" value="{{ $user->email }}" readonly="readonly" aria-required="true">
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">New Password (optional)</label>
                    <div class="col-sm-8">
                        <input type="password" class="form-control" id="npassword" data-rule-minlength="5" data-rule-maxlength="20" data-msg-required="Please enter password" name="npassword" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Confirm Password (optional)</label>
                    <div class="col-sm-8">
                        <input type="password" class="form-control" id="ncpassword" data-rule-minlength="5" data-rule-maxlength="20" data-rule-equalto="#npassword" data-msg-equalto="Password and confirm password fields do not match" data-msg-required="Please confirm password" name="ncpassword" value="">
                    </div>
                </div>

                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">State</label>
                    <div class="col-sm-8">
                        <select class="form-control valid" name="state" id="state" data-rule-required="true" data-msg-required="Please select state" aria-required="true" aria-invalid="false">
                            <option value="{{ $state->id }}">{{ $state->state }}</option>
                            @foreach($allStates as $state)
                            <option id="Alabama" value="{{ $state->id }}">{{ $state->state }}</option>;
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">County</label>
                    <div class="col-sm-8">
                        <select class="form-control valid" name="county" id="county" data-rule-required="true" data-msg-required="Please select county" aria-required="true" aria-invalid="false">
                            <option value="{{ $user->county }}">{{ $user->county }}</option>
                            @foreach($counties as $county)
                            <option id="Alabama" value="{{ $county->county }}">{{  $county->county }}</option>;
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">City</label>
                    <div class="col-sm-8">
                        <select class="form-control" name="city" id="city" data-rule-required="true" data-msg-required="Please select city" aria-required="true">
                            <option value="{{ $user->city }}">{{ $user->city }}</option>
                            @foreach($cities as $city)
                            <option id="Ackley" value="{{ $city->city }}">{{ $city->city }}</option>;
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Zip Code</label>
                    <div class="col-sm-8">
                        <select class="form-control" data-rule-required="true" data-msg-required="Please select zip code" name="zip" id="zip" aria-required="true">
                            <option value="{{ $user->zip_code }}">{{ $user->zip_code }}</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Address</label>
                    <div class="col-sm-8">
                         @if(isset($user->user_profile->address))
                        <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter address" id="address" name="address" value="{{ $user->user_profile->address }}" aria-required="true">
                        @endif
                        @if(isset($user->business_profile))
                        <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter address" id="address" name="address" value="{{ $user->business_profile->company_address }}" aria-required="true">
                        @endif
                    </div>
                </div>
                <div class="col-lg-12 col-md-12">
                    <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                        <div class="formField form-group">
                            <input type="hidden" class="form-control" id="latitude" name="latitude" value="">
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                        <div class="formField form-group">
                            <input type="hidden" class="form-control" id="longitude" name="longitude" value="">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Phone</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="phone" data-rule-required="true" data-rule-number="true" data-rule-minlength="10" data-rule-maxlength="10" data-msg-minlength="Keep typing, minimum 10 digits required" data-msg-required="Please enter phone number" name="phone" value="{{ $user->phone_no }}" aria-required="true">
                    </div>
                </div>

                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Interests:</label>
                    <div class="col-sm-8">
                        <div id="afererror">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody><tr>
                                        <td>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="interest[]" data-rule-required="true" data-msg-required="You must check at least 1 box" id="interest" checked="checked" value="buying" aria-required="true">
                                                Buying </label>
                                        </td>
                                        <td>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="interest[]" data-rule-required="true" data-msg-required="You must check at least 1 box" id="interest" checked="checked" value="selling" aria-required="true">
                                                Selling </label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="interest[]" data-rule-required="true" data-msg-required="You must check at least 1 box" id="interest" checked="checked" value="renting" aria-required="true">
                                                Renting </label>
                                        </td>
                                        <td>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="interest[]" data-rule-required="true" data-msg-required="You must check at least 1 box" id="interest" checked="checked" value="leasing" aria-required="true">
                                                Leasing </label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="interest[]" data-rule-required="true" data-msg-required="You must check at least 1 box" id="interest" checked="checked" value="timesharerentals" aria-required="true">
                                                Timeshare rentals </label>
                                        </td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </tbody></table>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Share Profile:</label>
                    <div class="col-sm-8">
                        <div id="afererrorsharep">
                            <label class="radio-inline">
                                <input type="radio" name="sharep" id="sharep" data-rule-required="true" data-msg-required="You must select at least 1 option" value="Y" aria-required="true">
                                Yes </label>
                            <label class="radio-inline">
                                <input type="radio" name="sharep" id="sharep" data-rule-required="true" data-msg-required="You must select at least 1 option" value="N" checked="" aria-required="true">
                                No </label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Loan Status:</label>
                    <div class="col-sm-8">
                        <div id="afererrorlstatus">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody><tr>
                                        <td>
                                            <label class="radio-inline">
                                                <input type="radio" name="lstatus" data-rule-required="true" data-msg-required="You must select at least 1 option" id="lstatus" value="Not Approved" aria-required="true">
                                                Not approved </label>
                                        </td>
                                        <td>
                                            <label class="radio-inline">
                                                <input type="radio" name="lstatus" data-rule-required="true" data-msg-required="You must select at least 1 option" id="lstatus" value="Pre-Approved" aria-required="true">
                                                Pre-approved </label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <label class="radio-inline">
                                                <input type="radio" data-rule-required="true" data-msg-required="You must select at least 1 option" name="lstatus" id="lstatus" value="Pre-Qualified" checked="" aria-required="true">
                                                Pre-qualified </label>
                                        </td>
                                        <td>&nbsp; </td>
                                    </tr>
                                </tbody></table>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-offset-0 col-sm-12">
                        <p style="padding-top: 0px;">(Please enter your full name as it appears on your drivers license - will be used in Official Contracts)</p>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-3 col-xs-12 control-label">Full (Legal) Name:</label>
                    <div class="col-sm-3 col-xs-4">
                        <input type="text" class="form-control" id="fname" data-rule-required="true" data-msg-required="Enter first name" name="fname" value="testrrry" onblur="myFunction()" aria-required="true">
                    </div>
                    <div class="col-sm-3 col-xs-4">
                        <input type="text" class="form-control" id="mname" name="mname" data-rule-required="true" data-msg-required="Enter middle name" value="aaa" onblur="myFunction()" aria-required="true">
                    </div>
                    <div class="col-sm-3 col-xs-4">
                        <input type="text" class="form-control" id="lname" name="lname" data-rule-required="true" data-msg-required="Enter last name" value="wqd" onblur="myFunction()" aria-required="true">
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-3 col-xs-12 control-label">Signature:</label>
                    <div class="col-sm-12 col-xs-12">
                        <input type="text" class="form-control valid" name="signature" id="signature" style="color: #ff0000; font-size: 18px; font-family: Segoe Script;" readonly="readonly" value="testrrry aaa wqd" aria-invalid="false">
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-sm-offset-4 col-sm-8">
                        <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Update">
                        <a href="myprofile.php" class="buttonfie">Cancel</a>
                    </div>
                </div>
                {{ Form::close() }}
            </div>
            <div class="col-md-4 col-xs-12 col-sm-3 col-lg-4" id="profile-pic-box">
                <div id="preview">
                    <img src="http://www.freezylist.com/img/nophoto.jpg" alt="profile photo" class="preview">
                </div>
                <br>
                <button type="submit" class="btn btn-default" onclick="$('#target').toggle();">Upload</button><br>

                <div id="target" style="display:none;" class="row">
                    <form id="imageform" method="post" enctype="multipart/form-data" action="ajaximage.php">
                        <div class="form-group">
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                <input type="file" name="photoimg" id="photoimg" class="form-control">
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
