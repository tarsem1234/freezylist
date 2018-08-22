@extends ('frontend.layouts.app')
@section ('title', ('Network-Portal'))
@section('after-styles')
{{ Html::style(mix('css/forum.css')) }}
@endsection 
@section('content')
<div class="contact-page body-color search network-portal login-page">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">Support Network</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="container">
            <div class="col-md-12">
                <div id="form_text_main">
                    <div class="row">
                        <div class="head-img">
                        </div>
                    </div>
                    <h2>WELCOME TO YOUR FREEZYLIST SUPPORT NETWORK!</h2>
                    <p class="m-zero mr-top"> As a part of<span class="blue-text"> Freezylist’s </span> comprehensive solutions, we have developed a platform to <span class="blue-text">connect</span> local businesses and consumers, to
                    help<span class="blue-text"> facilitate </span> the real estate process.
                    </p> 
                    <div class="icon-div">
                        <div class="location  forum-page">
                            <div class="col-md-12">
                                <div class="col-md-4 col-sm-4">
                                    <div class="">             
                                        <div class="icon-text">
                                            <div class="icon-one">
                                            </div>
                                            <h5>Find Local Businesses</h5> 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <div class="">             
                                        <div class="icon-text">
                                            <div class="icon-two">
                                            </div>
                                            <h5>Read Reviews and Ratings</h5> 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <div class="">             
                                        <div class="icon-text">
                                            <div class="icon-three">
                                            </div>
                                            <h5>Connect and Engage </h5> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                
                </div><!-- panel -->
            </div><!-- col-md-12 -->
            <div class="form-field-input">
            <div class="col-lg-12">
                {{ Form::open(['route' => 'frontend.searched.supportnetwork', 'method'=>'get', 'class' => 'form-horizontal']) }}
                <div class="row">                                    
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="select formField">
                            <label>State</label>
                            <select class="form-control orderby" name="state" id="state">
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                <option value="{{ $state->id }}">{{ $state->state }}</option>;
                                @endforeach
                            </select>
                        </div>
                        <div class="select__arrow"></div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="formField">
                            <label>Name/Zip</label>
                            <input type="text" class="form-control" name="name" id="inputPassword3" value="" placeholder="Name or Zip">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="select formField">
                            <label>Radius of search</label>
                            <select id="radius" name="radius" class="form-control orderby">
                                <option value="" selected="selected">Miles of zip</option>
                                <option value="10">10 Miles</option>
                                <option value="25">25 Miles</option>
                                <option value="50">50 Miles</option>
                                <option value="100">100 Miles</option>
                            </select>
                        </div>
                        <div class="select__arrow"></div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" id="limit">
                        <div class="select formField">
                            <label>Results per page</label>
                            <select class="form-control orderby" name="limit" id="limit">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div class="select__arrow"></div>
                    </div>
                </div>
                <div class="row">   
                    <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12" id="serve">
                        <div class="select formField">
                            <label>Industry</label>
                            <select class="form-control orderby" name="industry" id="industry">
                                <option  value="">Select Industry</option>
                                @foreach(config('constant.industry') as $key=>$ind)
                                <option value="{{ $key }}">{{ $ind }}</option>;
                                @endforeach
                            </select>
                            <input type="hidden" id="industry_selected" value="0">
                        </div>
                        <div class="select__arrow"></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="display:none;" id="services_container">
                    <div class="select formField">
                        <label>Services</label>
                        <select class="form-control" name="service" id="service">
                            <option value="">Select Service</option>
                        </select>
                        <input type="hidden" id="service_selected" value="0">
                    </div>
                    <div class="select__arrow"></div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="formField form-group btns-green-blue text-center mr-top">
                        <input type="submit" class="btn btn-primary button btn-blue" name="submit" id="inputbutton" value="Search">
                    </div>
                </div>
            </div>
            </div>
            {{ Form::close() }} 
        </div> 
    </div><!-- col-md-12 -->
</div><!-- row -->

<?php if (isset($search)) { ?>
    {{-- dd($user->toArray()) --}}
    <div class="network network-search-div">  
        <div class="container">
            <div class="row">
                @foreach($search as $user)

                <div class="col-md-6 col-sm-6">
                    <div id="left-col" class="search-user-div">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="profile-userpics-user-div">
                                    @if($user->image)
                                    <img src="{{asset("storage/".$user->image)}}"  class="img-responsive" id="userimage" alt="Responsive image">
                                    @else
                                    <img src="{{asset("img/frontend/no_image_available.jpg")}}"  class="img-responsive" id="userimage" alt="Responsive image">
                                    @endif
                                    <a href="{{ route('frontend.network.userDetails',$user->id) }}" class="more-info" >MORE INFO...</a>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 text-user-div">
                                <?php // dump($user->toArray());?>
                                @if($user->user_profile)
                                <p class="heading-text">{{ $user->user_profile->full_name }}</p>
                                @elseif($user->business_profile)
                                <p class="heading-text">{{ $user->business_profile->company_name }}</p>
                                @else
                                <p>NA</p>
                                @endif
                                <p class="para-text"><span class="text"><span class="info-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>City :</span> <span class="bold">@if($user->city){{ $user->city }} @else NA @endif</span></p>
                                <p class="para-text"><span class="text"><span class="info-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>State :</span> <span class="bold">@if($user->city)<?php echo findState($user->state_id); ?> @else NA @endif</span></p>
                                <p class="para-text"><span class="text"><span class="info-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>Zip :</span> <span class="bold">@if($user->city){{ $user->zip_code }} @else NA @endif</span></p>
                                <p class="para-text"><span class="text"><span class="info-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>County :</span> <span class="bold">@if($user->city){{ $user->county }} @else NA @endif</span></p>
            <!--                    <p><span class="heading-head">Account Type :</span> 
                                <?php
                                if (count($user->roles) > 1) {
                                    echo $user->roles[1]->name;
                                } else {
                                    echo $user->roles[0]->name;
                                }
                                ?></p>-->                    
                            </div>
                        </div>
                    </div>
                </div>

                @endforeach
            </div>
        </div>
    </div>
<?php } ?>
@endsection
@section('after-scripts')
<script>
    $(document).ready(function () {
        $('select').select2();
    });
</script>
@endsection