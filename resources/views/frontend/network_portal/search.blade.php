@extends ('frontend.layouts.app')

@section ('title', ('network-portal'))
@section('after-styles')
{{ Html::style(mix('css/contact.css')) }}
{{ Html::style(mix('css/dashboard.css')) }}
<style>
    body {
        background-color: #fff !important;
    }
    .contact-page .form-list input.form-control {
        color: #444 !important;
        font-weight: normal;
    }
    .contact-page .form-list input.form-control::placeholder {
        color: #444 !important;
        text-transform: capitalize;
    }
   
</style>
@endsection 
@section('content')

<div class="contact-page body-color search">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">NETWORK</div>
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
                    <h2>Welcome to your Freezylist Network!</h2>
                    <h6></h6>
                    <p> At<a href=""> Freezylist,</a> we understand that Real Estate involves more than listings and contracts. Realtors are successful in their profession by surrounding themselves with a strong support network. Through this structure, they are able to facilitate an array of services, and aid in making your real estate transaction seamless.
                        Building a strong <a href="">"By Owner" support network </a>will help ensure your success! In addition to creating tools to facilitate your real estate contracts, we also developed our network of <a href="">Industry Service</a> Providers and other<a href=""> residential</a> members!
                        Imagine, connecting with potential neighbors and joining the local <a href="">Social Network</a> group before making a moving decision! The possibilities are limited to your imagination - Go ahead, <a href="">"Break the Ice"</a> and build your network!
                    </p>               
                </div><!-- panel -->
            </div><!-- col-md-12 -->



            <div class="form-list">
                {{ Form::open(['route' => 'frontend.searched.network', 'method'=>'get', 'class' => 'form-horizontal']) }}
                <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12" style="margin-top:2%;">
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="select formField">
                            <label>Neighbor or Business Lookup</label>
                            <select class="form-control orderby" name="userfor" id="userfor">
                                <option value="User" selected="selected">Neighbor</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="select__arrow"></div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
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
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="formField">
                            <label>Name/Zip</label>
                            <input type="text" class="form-control" name="name" id="inputPassword3" value="" placeholder="Name or Zip">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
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
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="" id="limit">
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
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="" id="serve">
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

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top:25px;">
                        <div class="formField form-group btns-green-blue">
                            <input type="submit" class="btn btn-primary button btn-blue" name="submit" id="inputbutton" value="Search">
                        </div>
                    </div>
                </div>
                {{ Form::close() }}
            </div>

        </div><!-- col-md-12 -->
    </div><!-- row -->
</div>

<?php if (isset($search)) { ?>
    {{-- dd($user->toArray()) --}}
    <div class="container network dashboard-page associates profile-view">

        <div class="row">
            @foreach($search as $user)
            <div class="col-md-6" id="left-col" class="profile-sidebar">
                <div class="bonus-pic">
                    <img src="{{asset('img/frontend/Novice.png')}}" width="100%" data-points="0">
                </div>
                <div class="col-md-3 col-sm-12 profile-userpics">
                    @if($user->image)
                    <img src="{{asset("storage/".$user->image)}}"  class="img-responsive img-circle" id="userimage" alt="Responsive image">
                    @else
                    <img src="{{asset("img/frontend/no_image_available.jpg")}}"  class="img-responsive img-circle" id="userimage" alt="Responsive image">
                    @endif

                </div>
                <div class="col-md-6 col-sm-12">
                    <?php // dump($user->toArray());?>
                    @if($user->user_profile)
                    <p>{{ $user->user_profile->full_name }}</p>
                    @elseif($user->business_profile)
                    <p>{{ $user->business_profile->company_name }}</p>
                    @else
                    <p>NA</p>
                    @endif
                    <p><span class="heading-head">City :</span> @if($user->city){{ $user->city }} @else NA @endif</p>
                    <p><span class="heading-head">State :</span> @if($user->city)<?php echo findState($user->state_id); ?> @else NA @endif</p>
                    <p><span class="heading-head">Zip :</span> @if($user->city){{ $user->zip_code }} @else NA @endif</p>
                    <p><span class="heading-head">County :</span> @if($user->city){{ $user->county }} @else NA @endif</p>
                    <p><span class="heading-head">Account Type :</span> 
                        <?php if(count($user->roles)>1){ echo $user->roles[1]->name; } else { echo $user->roles[0]->name; } ?></p>

                    <a href="{{ route('frontend.network.userDetails',$user->id) }}" class=" btn btn-default" >MORE INFO...</a>

                </div>



            </div>
            @endforeach

        </div>
    </div>
<?php } ?>
@endsection

@section('after-scripts')

<script>
    $(document).ready(function(){
        $('select').select2();
    });
</script>

@endsection
