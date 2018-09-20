@extends('frontend.layouts.app')
@section('title', app_name() . ' | User Details')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
@endsection 
@section('content')
<div class="dashboard-page profile-view">
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="profile-sidebar">
                            <?php // dd($user->toArray()); ?>                                                        
                            @if($user->user_profile)
                            <h4>User Profile</h4>
                            @endif
                            @if($user->business_profile)
                            <h4>Business Profile</h4>
                            @endif
                            <div class="profile-usertitle">
                                <div class="profile-usertitle-name">
                                    @if($user->user_profile)
                                    {{$user->user_profile->full_name}}
                                    @elseif($user->business_profile)
                                    {{$user->business_profile->company_name}}
                                    @else
                                    {{$user->full_name}}
                                    @endif
                                </div>
                            </div>
                            <!-- SIDEBAR USERPIC -->
                            <div class="profile-userpic">
                                <img src="user.jpg" class="img-responsive img-circle" alt="">
                                @if($user->image)
                                <img src="{{ asset('storage'.'/'. $user->image )}}" style="height: 100%;" class='img-responsive'alt="profile photo" class="preview">
                                @else
                                <img src="{{ asset('img/frontend/no_image_available.jpg' )}}" style="height: 100%;" class='img-responsive' alt="profile photo" class="preview">
                                @endif
                            </div>                                                       
                            @if(isset($user->business_profile))
                            <div class="user_rating text-center row" id="user_rating" v-cloak>
                                <div id="overall-rating mr-top"></div>
                                <div class="col-md-12">                                     
                                    <div class="btns-green-blue mr-top">
                                        <button class="btn button btn-green" @click="showRatingBox=true" v-if="allowedToRate=='true'">Rate business</button>
                                        <a class="btn button btn-blue" href="{{route("frontend.userReviews", $user->id)}}">Reviews</a>
                                    </div>
                                    <div class="rating-box" v-show="showRatingBox" v-if="allowedToRate=='true'">
                                        <h5 class="profile-usertitle-name"><b>Your Rating</b></h5>   
                                        <div id="rating"></div> 
                                        <div class="btns-green-blue mr-top">
                                            <textarea class="form-control text-height" v-model="rating.review" placeholder="wrtie review"></textarea>
                                            <div class="text text-danger" v-if="reviewTextInvalid">Review is required</div>
                                            <button class="btn button btn-green" @click='submitReview()'>Submit</button>
                                            <button class="btn button btn-blue" @click="resetToDefault()">cancel</button>
                                        </div>
                                    </div> 
                                </div> 
                            </div>
                            @endif
                            
                            <div class="row"> 
                                <div class="rating-div">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"> 
                                        <div class="average-rating text-center">
<!--                                            <span id="rating"></span> -->
                                            <i aria-hidden="true" class="fa fa-star"></i>
                                            <i aria-hidden="true" class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o" aria-hidden="true"></i>
                                            <i aria-hidden="true" class="fa fa-star-o"></i>
                                            <i aria-hidden="true" class="fa fa-star-o"></i>
                                            <p>Your Rating</p> 
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12  text-center recommendations">  
                                        <button type="submit" class="btn btn-like"><i class="fa fa-thumbs-up fa-lg"></i> Recommend </button>
                                        <p> 0 Recommendations</p>
                                    </div>

                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"> 
                                        <div class="average-rating text-center"> 
                                            <i aria-hidden="true" class="fa fa-star"></i>
                                            <i aria-hidden="true" class="fa fa-star"></i>                                            
                                            <i aria-hidden="true" class="fa fa-star"></i>
                                            <i aria-hidden="true" class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o" aria-hidden="true"></i>
                                            <p>Overall Rating</p>
                                        </div>
                                    </div>                  
                                </div>                                
                            </div>
                            
                            <div class="profile-usermenu">
                                <ul class="nav">
                                    <li>
                                        <p><span class="heading-head">Name: </span>
                                    @if($user->user_profile)
                                    {{$user->user_profile->full_name}}
                                    @elseif($user->business_profile)
                                    {{$user->business_profile->company_name}}
                                    @endif
                                    </p>
                                    </li>

                                    <?php if (isset($user->business_profile)) { ?>
                                        <li>
                                            <p> <span class="heading-head">City: </span>@if($user->city){{ $user->city }} @else NA @endif</p>
                                        </li>
                                        <li>
                                            <p> <span class="heading-head">State: </span><?php echo findState($user->state_id); ?></p>
                                        </li>
                                        <li>
                                            <p> <span class="heading-head">Zip Code: </span>@if($user->zip_code){{ $user->zip_code }} @else NA @endif</p>
                                        </li>
                                        <?php
                                        $industry = findIndustryWIthServices($user->business_profile->industry_id);

                                        foreach ($industry->services as $service) {
                                            $arrServices[] = $service->service;
                                        }
                                        $exploadedServices = implode(', ', $arrServices);
                                        ?>
                                        <li>
                                            <p> <span class="heading-head">Industry: </span>@if($user->business_profile->industry_id) {{ $industry->industry }} @else NA @endif</p>
                                        </li>
                                        <li>
                                            <p> <span class="heading-head">Services: </span>@if($exploadedServices) {{ $exploadedServices }} @else NA @endif</p>
                                        </li>
                                        <li>
                                            <p> <span class="heading-head">Company Website: </span>@if($user->business_profile->company_website) {{ $user->business_profile->company_website }} @else NA @endif</p>
                                        </li>
                                    <?php } ?>

                                    @if($user->user_profile)
                                    <li>
                                        <p> <span class="heading-head">Interests:</span>
                                    <?php if ($user->user_profile->user_interests->count()) { ?>
                                        @foreach($user->user_profile->user_interests as $interest)
                                        <span class="alert alert-info interest-buttons">{{ config('constant.interests.'.$interest->interest_type) }}</span>
                                        @endforeach
                                    <?php } else { ?>
                                        NA
                                    <?php } ?> 
                                    </p>
                                    </li>
                                    <li>
                                        <p><span class="heading-head">Member Since:</span> {{date("d F Y", strtotime($user->created_at))}}</p>
                                    </li>
                                    <li>
                                        <?php
                                        $points = 0;
                                        if (isset($user->lerning_points)) {
                                            foreach ($user->lerning_points as $point) {
                                                $points = $point->points + $points;
                                            }
                                        }
                                        ?>
                                        <p><span class="heading-head">Account Standing:</span>  {{$points}}</p>
                                    </li>
                                    <li>
                                        <p><span class="heading-head">Total Connections:</span> Total Connections: 0</p>
                                    </li>
                                    @endif

                                </ul>
                            </div>
                            <!-- END MENU -->

                            <div class="btns-green-blue text-center">
                                <?php if ($network) { ?>
                                    <?php
                                    if ($network->status != config('constant.inverse_network_request.pending')) {
                                        ?>
                                        <a type="button"class="button btn btn-blue">Friend</a>
                                        <a href="{{ route('frontend.messages.conversation',encrypt($user->id)) }}" type="button" class="button btn btn-green m-left">Send Message</a>
                                    <?php } else { ?>
                                        <a type="button" disabled="disabled" class="button btn btn-green">Request Sent</a>
                                    <?php } ?>
                                <?php } else { ?>
                                    <a href="{{route('frontend.request.sent',$user->id)}}" type="button"class="button btn btn-green m-left">Add to My Network</a>
                                <?php } ?>
                                <a href="{{ URL::previous() }}" type="button" class="button btn btn-blue">back</a>

                            </div>
                        </div><!--profile-sidebar-->
                    </div>
                </div>
            </div<!--right-dashboard-div-->
        </div><!--col-9-->
    </div><!--row-->
</div><!--container-->
</div><!--dashboard-->
@endsection
@section('after-scripts')
{{HTML::script('js/starr.min.js')}}
@if(isset($user->business_profile))
<script>
    new Vue({
        el: "#user_rating",
        data: {
            showRatingBox: false,
            rating: {review: '', rating: 0},
            overAllRating: "{{$user->rating}}",
            reviewTextInvalid: false,
            allowedToRate: "{{$allowedToRate}}"
        },
        methods: {
            resetToDefault() {
                this.showRatingBox = false;
                this.rating = {review: '', rating: 0};
            },
            submitReview() {
                if (this.rating.review == '') {
                    this.reviewTextInvalid = true;
                } else {
                    this.reviewTextInvalid = false;
                    this.rating.user_id = "{{$user->id}}";
                    var vr = this;
                    axios.post("{{route('frontend.rateUser')}}", this.rating).then(function (response) {
                        vr.overAllRating = response.data.rating;
                        vr.renderOverAllRating();
                        vr.allowedToRate = false;
                        window.location.reload();
                    });
                }
            },
            renderOverAllRating() {
                var r = this.overAllRating;
                $('#overall-rating').starrr({
                    rating: r,
                    readOnly: true
                });
            }
        },
        mounted() {
            this.renderOverAllRating();
            var vr = this;
            $('#rating').starrr({
                change(e, v) {
                    vr.rating.rating = v;
                }
            });
        }
    });
</script>
@endif
@endsection