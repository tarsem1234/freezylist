@extends('frontend.layouts.app')

@section('content')
<div class="row">
    {{-- dd($user->toArray()) --}}

    <div class="col-md-12 col-xs-12 col-lg-12 col-sm-12" id="myprofile-text">
        @if(isset($user->user_profile))
        <h4>Edit User Profile</h4>
        @endif
        @if(isset($user->business_profile))
        <h4>Edit Business Profile</h4>
        @endif

        <div class="row">
            <div class="col-md-8 col-xs-12 col-sm-9 col-lg-8">
                {{ Form::open(['route' => ['frontend.profileUpdateSave'], 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                @if($user->user_profile)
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
                @endif
                @if($user->business_profile)
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Company Name</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" data-rule-required="true" id="bcompany" name="company_name" value="{{ $user->business_profile->company_name }}" aria-required="true">
                    </div>

                </div>
                @endif
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Email</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="email" data-rule-required="true" data-rule-email="true" data-msg-required="Please enter email" name="email" value="{{ $user->email }}" readonly="readonly" aria-required="true">
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">New Password (optional)</label>
                    <div class="col-sm-8">
                        <input type="password" class="form-control" id="npassword" data-rule-minlength="5" data-rule-maxlength="20" data-msg-required="Please enter password" name="password" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Confirm Password (optional)</label>
                    <div class="col-sm-8">
                        <input type="password" class="form-control" id="ncpassword" data-rule-minlength="5" data-rule-maxlength="20" data-rule-equalto="#npassword" data-msg-equalto="Password and confirm password fields do not match" data-msg-required="Please confirm password" name="password_confirmation" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Zip Code</label>
                    <div class="col-sm-8">
                        {{ Form::number('zip_code', $user->zip_code, ['id' => 'postal_code', 'class' => 'form-control', 'placeholder' => 'Zip Code']) }}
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
                @if(isset($user->user_profile->address))
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Address</label>
                    <div class="col-sm-8">
                        <textarea id="address" name="address" rows="10" style="width: 100%;">{{ $user->user_profile->address }}</textarea>
                    </div>
                </div>
                @endif
                @if(isset($user->business_profile))
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Company Address</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter address" id="address" name="company_address" value="{{ $user->business_profile->company_address }}" aria-required="true">
                    </div>
                </div>
                @endif
                @if(isset($user->business_profile))
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Company Website</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="burl" name="company_website" value="{{ $user->business_profile->company_website }}">
                    </div>
                </div>
                @endif
                <!--                <div class="col-lg-12 col-md-12">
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
                                </div>-->
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Phone</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="phone" data-rule-required="true" data-rule-number="true" data-rule-minlength="10" data-rule-maxlength="10" data-msg-minlength="Keep typing, minimum 10 digits required" data-msg-required="Please enter phone number" name="phone_no" value="{{ $user->phone_no }}" aria-required="true">
                    </div>
                </div>

                @if(isset($user->business_profile))
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Industry:</label>
                    <div class="col-sm-8">
                        <select class="form-control valid" name="industry" id="industry">
                            <option value="">{{ $industry->industry }}</option>
                            @foreach($allIndustries as $inds)
                            <option id="" value="{{ $inds->id }}">{{ $inds->industry }}</option>;
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Services:</label>
                    <div class="col-sm-8" id="businesssignup-checkbox">
                        <div id="afererror">
                            <div class="selectBox">
                                <select style="padding:8px">
                                    <option disabled="disabled" selected="" hidden="">Select Service</option>
                                </select>
                                <div class="overSelect"></div>
                            </div>
                            @foreach($industry->services as $service)
                            <div id="checkboxes" style="padding: 8px; display: block;"><label><input type="checkbox" id="inlineCheckbox1" name="bservices[]" value="{{ $service->id }}"> {{ $service->service }}</label></div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 col-xs-12 control-label">Area of service:</label>
                    <div class="col-sm-8">
                        <select id="barea" name="area_of_service" class="form-control valid">
                            <option value="{{ $user->business_profile }}" selected="selected">{{ config('constant.area_of_service.'.$user->business_profile->area_of_service) }}</option>
                            @foreach(config('constant.area_of_service') as $area)
                            <option value="{{ $area }}">{{ $area }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @endif

                @if(isset($user->user_profile))
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Interests:</label>
                    <div class="col-sm-8">
                        <div id="afererror">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        @foreach(config('constant.interests') as $key=>$interest)
                                        <td>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="interest[]" data-rule-required="true" data-msg-required="You must check at least 1 box"
                                                       id="interest" value=" {{$interest}}"
                                                       <?php
                                                       foreach ($user->user_profile->user_interests as $savedInterest) {
                                                           if ($key == $savedInterest->interest_type) {
                                                               ?> checked="checked" <?php
                                                           }
                                                       }
                                                       ?> aria-required="true">
                                                {{ $interest }}
                                            </label>
                                        </td>
                                        @endforeach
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
                                @foreach(config('constant.share_profile') as $key=>$share)
                                <input type="radio" name="share_profile" id="sharep" data-rule-required="true" data-msg-required="You must select at least 1 option"
                                <?php
                                if ($key == $user->user_profile->share_profile) {
                                    ?> checked="checked" <?php } ?> value="{{ $share }}" aria-required="true">
                                {{$share}}
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Loan Status:</label>
                    <div class="col-sm-8">
                        <div id="afererrorlstatus">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tbody>
                                    <tr>
                                        @foreach(config('constant.loan_status') as $key=>$status)
                                        <td>
                                            <label class="radio-inline">
                                                <input type="radio" name="loan_status" data-rule-required="true" data-msg-required="Youmust select at least 1 option" id="lstatus"
                                                       value="Not Approved" <?php
                                                       if ($key == $user->user_profile->loan_status) {
                                                           ?> checked="checked" <?php } ?>   value="{{$status}}"  aria-required="true">
                                                {{$status}}
                                            </label>
                                        </td>
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-offset-0 col-sm-12">
                        <p style="padding-top: 0px;">(Pleaseenter yo                                                                                                                    ur full name as it appears on your drivers license - will be used in Official Contracts)</p                                                                                                                                      >
                        </di                                                                                                                                                                                                                   v>
                    </div>
                    <div class="form-group">
                        <label for="inputEmail3" class="col-sm-3 col-                                                                                                                                xs-12 control-label">Full (Legal) Name:</label>
                        <div class="col-sm-3 col-xs-4">
                            <input type="text" class="form-control" id="fname" data-rule-required="true" data-msg-required="Enter first name" name="first_name" value="{{ $user->user_profile->first_name }}" onblur="myFunction()" aria-required="true">
                        </div>
                        <div class="col-sm-3 col-xs-4">
                            <input type="text" class="form-control" id="mname" name="middle_name" data-rule-required="true" data-msg-required="Enter middle name" value="{{ $user->user_profile->middle_name }}" onblur="myFunction()" aria-required="true">
                        </div>
                        <div class="col-sm-3 col-xs-4">
                            <input type="text" class="form-control" id="lname" name="last_name" data-rule-required="true" data-msg-required="Enter last name" value="{{ $user->user_profile->last_name }}" onblur="myFunction()" aria-required="true">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="inputEmail3" class="col-sm-3 col-xs-12 control-label">Signature:</label>
                        <div class="col-sm-12 col-xs-12">
                            <input type="text" class="form-control valid" name="electronic_signature" id="signature" style="color: #ff0000; font-size: 18px; font-family: Segoe Script;" readonly="readonly" value="{{ $user->user_profile->electronic_signature}}" aria-invalid="false">
                        </div>
                    </div>
                </div>
                @endif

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
@section('after-scripts')

@endsection