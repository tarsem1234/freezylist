@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('content')
<div class="col-md-9">
    @if($user->user_profile)
    <h4>User Profile</h4>
    @endif
    @if($user->business_profile)
    <h4>Business Profile</h4>
    @endif
    <div role="alert" class="alert alert-success alert-dismissible fade in" id="alert-box" style="display:none;">
        <a class="close close-btn" type="button" style="margin-top: 9px;"><span aria-hidden="true">×</span><span class="sr-only">Close</span></a>
        <strong> </strong>
    </div>
    <div class="col-md-8" id="myprofile-text">
        <form class="form-horizontal" role="form">
            <div class="form-group">
                @if($user->user_profile)
                <label for="inputEmail3" class="col-sm-4 control-label">Name</label>
                <div class="col-sm-8">
                    <h5>{{ $user->user_profile->full_name }}</h5>
                </div>
                @endif
                @if($user->business_profile)
                <label for="inputEmail3" class="col-sm-4 control-label">Company Name</label>
                <div class="col-sm-8">
                    <h5>@if($user->business_profile->company_name){{ $user->business_profile->company_name }} @else NA @endif</h5>
                </div>
                @endif
            </div>
            <?php if (isset($user->business_profile)) { ?>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">City</label>
                    <div class="col-sm-8">
                        <h5>@if($user->zip_code){{ $user->city }} @else NA @endif</h5>
                    </div>
                </div>
            <?php } ?>
            <?php if (isset($user->business_profile)) { ?>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">State</label>
                    <div class="col-sm-8">
                        <h5><?php echo findState($user->state_id); ?></h5>
                    </div>
                </div>
            <?php } ?>
            <?php if (isset($user->business_profile)) { ?>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Zip Code</label>
                    <div class="col-sm-8">
                        <h5>@if($user->zip_code){{ $user->zip_code }} @else NA @endif</h5>
                    </div>
                </div>
            <?php } ?>
            <?php
            if (isset($user->business_profile)) {

                $industry = findIndustryWIthServices($user->business_profile->industry_id);

                foreach ($industry->services as $service) {
                    $arrServices[] = $service->service;
                }
                $exploadedServices = implode(', ', $arrServices);
                ?>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Industry</label>
                    <div class="col-sm-8">
                        <h5>@if($user->business_profile->industry_id) {{ $industry->industry }} @else NA @endif</h5>
                    </div>
                </div>
            <?php } ?>
            <?php if (isset($user->business_profile)) { ?>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Industry</label>
                    <div class="col-sm-8">
                        <h5>@if($exploadedServices) {{ $exploadedServices }} @else NA @endif</h5>
                    </div>
                </div>
            <?php } ?>
            <?php if (isset($user->business_profile)) { ?>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Company Website</label>
                    <div class="col-sm-8">
                        <h5>@if($user->business_profile->company_website) {{ $user->business_profile->company_website }} @else NA @endif</h5>
                    </div>
                </div>
            <?php } ?>
            <?php if (isset($user->user_profile)) { ?>
                <div class="form-group">
                    <label for="inputEmail3" class="col-sm-4 control-label">Interests</label>
                    <div class="col-sm-8">
                        @foreach($user->user_profile->user_interests as $interest)
                        <span class="alert alert-info" style="padding:6px;margin:1px;">{{ config('constant.interests.'.$interest->interest_type) }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-4 control-label">Member Since </label>
                    <div class="col-sm-8">
                        <h5>{{ date("d F Y", strtotime($user->created_at)) }}</h5>
                    </div>
                </div>
                <?php
                if (isset($user->lerning_points)) {
                    $points = 0;
                    foreach ($user->lerning_points as $point) {
                        $points = $point->points + $points;
                    }
                    ?>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Account Standing </label>
                        <div class="col-sm-8">
                            <h5 style="float: left;">{{ $points }}Pts</h5>
                            <span style="position: absolute; padding-left: 40;"><img src="http://www.freezylist.com/learning_center/user_level_images/Novice.png" width="33%"></span>
                        </div>
                    </div>
                <?php } ?>
                <div class="form-group">
                    <label class="col-sm-4 control-label">Total Connections </label>
                    <div class="col-sm-8">
                        <h5>0 </h5>
                    </div>
                </div>
            <?php } ?>
        </form>
        <div class="form-group">
            <div class="col-sm-4">
                <div id="previewmessage"></div>
            </div>
        </div>
        <div class="form-horizontal">
            <div class="form-group" id="pan">

                <div class="col-sm-12">
                    <button id="req_sent" style="margin-right: 15px; width:160px; cursor:auto; display: none">Request Sent</button>
                    <a href="{{ route('frontend.request.sent',$user->id) }}" class="btn btn-default" style="margin-right: 15px; width:160px; cursor:auto;">Request Sent</a>
                    <a href="{{ route('frontend.searched.network') }}" style="cursor:pointer;" class="btn btn-default">Back</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4" id="profile-pic-box">
        @if($user->profile_image)
        <img src="{{ asset('storage' . '/' . $user->profile_image->image) }}" class="img-responsive" id="propertyimage" alt="Profile image">
        @else
        <img src="http://www.freezylist.com/img/no_image_available.jpg" class="img-responsive" id="propertyimage" alt="Responsive image">
        @endif
        <br>
    </div>
</div>
@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {



</script>
@endsection