
@extends ('frontend.layouts.app')

@section ('title', ('Sent Offers'))
{{ Html::style(mix('css/dashboard.css')) }}
{{ Html::style(mix('css/forum.css')) }}

@section('content')

<div class="forum-page signer-page dashboard-page associates profile-view">    
    <div class="container">
        <div class="row content">
                @include('frontend.includes.sidebar')           
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <h4>Recieved Offers To Your Listings</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="table-responsive">
                                <table class="table table-striped ">
                                    <thead>
                                        <tr>
                                        <th>Offer From</th>
                                        <th>Offer Price</th>
                                        <th>Offer Date</th>
                                        <th>Listing Type</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    
                                         <tr>
                                        <td>Ben Lyon</td>
                                        <td>$22</td>
                                        <td>2018-06-12 21:04:32</td>
                                        <td>sale</td>
                                        <td>accepted</td>
                                        <td class="view"><a href="">View & Reply</a></td>                                   
                                        </tr>
                                         
                            
                                        
                                    </tbody>
                                </table><!--table-->

                            </div><!-- col-md-12 -->
                        </div>
                    </div>
                </div>
            </div>
          </div>
    </div>
</div>
@endsection
@section('after-scripts')
<script>
    $(document).ready(function () {


    });
</script>
@endsection

<!--@section('content')
<div class="container-fluid">
    <div class="col-md-9 col-sm-9">
        <h4>Recieved Offers To Your Listings</h4>
        <div class="table-responsive">
            <table class="tablemsg table-bordered">
                <thead>
                    <tr>
                        <th>Offer From</th>
                        <th>Offer Price</th>
                        <th>Offer Date</th>
                        <th>Listing Type</th>
                        <th>Status</th>
                        <th style="width: 160px;">Action</th>
                    </tr>
                </thead>
                <?php if ($offers) { ?>
                    <tbody>
                        @foreach($offers as $offer)
                        <tr>
                            <?php if ($offer->property_owner_user->user_profile) { ?>

                                <td>{{ $offer->property_owner_user->user_profile->full_name }}</td>
                            <?php } ?>
                            <?php if ($offer->property_owner_user->business_profile) { ?>
                                <td>{{ $offer->property_owner_user->business_profile->company_name }}</td>
                            <?php } ?>
                            <td>@if($offer->tentative_offer_price){{ $offer->tentative_offer_price }} @else NA @endif</td>
                            <td>{{ $offer->created_at }}</td>
                            <td>{{ config('constant.property_type.'.$offer->property->property_type) }}</td>
                            <td>@if($offer->status == 0)Pending @else Approved @endif</td>
                            <td>
                                {{ Form::open(['route' => 'frontend.view.offers', 'method'=>'get', 'class' => 'form-horizontal']) }}
                                <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                                <input type="hidden" name="type" value="{{ $offer->property->property_type }}">
                                <input type="hidden" name="property_id" value="{{ $offer->property->id }}">
                                <input type="hidden" name="owner_id" value="{{ $offer->property_sender_user->id }}">
                                <style>
                                    .single-btn-offer {
                                        border: none;
                                        background: #fff;
                                        color:red;
                                        text-decoration: underline;
                                    }
                                </style>
                                <button class="single-btn-offer" type="submit">View &amp; Reply </button>
                                {{ Form::close() }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                <?php } else { ?>
                    <tbody>
                        <tr>
                                No Offer available.
                        </tr>
                    </tbody>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
@endsection

@section('after-scripts')

<script>
    $(function () {


    });


</script>
@endsection-->