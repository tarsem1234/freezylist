@extends ('frontend.layouts.app')
@section ('title', ('Recieved Offers'))
@section('after-styles') 
{{ Html::style(mix('css/dashboard.css')) }}
<style>#submenu-Offer{ font-weight: bold; color: #000;}</style>
@endsection
@section('content')
<div class="forum-page signer-page dashboard-page associates profile-view">
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')
            <div class="row col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row">
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <h4>Recieved Offers To Your Listings</h4>
                            </div>
                            {{--dd($offers[0]->property->property_type)--}}
                            <div id="tabs" class="">
                                <ul  class="nav nav-pills">
                                    <li class="active">
                                        <a  href="#Rent" data-toggle="tab">Rent</a>
                                    </li>
                                    <li><a href="#Sale" data-toggle="tab">Sale</a>
                                    </li>
                                </ul>

                                <div class="tab-content clearfix">
                                    <div class="tab-pane active" id="Rent">
                                        <div class="">
                                            <?php if ($rentOffers->count()) { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-striped ">
                                                        <thead>
                                                            <tr>
                                                                <th>Offer To</th>
                                                                <th>Offer Price</th>
                                                                <th>Offer Date</th>
                                                                <th>Listing Type</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($rentOffers as $offer)
                                                            <tr>
                                                                <?php if ($offer->sent_offer_user->user_profile) { ?>

                                                                    <td>{{ $offer->sent_offer_user->user_profile->full_name }}</td>
                                                                <?php } else if ($offer->sent_offer_user->business_profile) { ?>
                                                                    <td>{{ $offer->sent_offer_user->business_profile->company_name }}</td>
                                                                <?php } elseif ($offer->sent_offer_user) { ?>
                                                                    <?php
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                                <td>@if($offer->tentative_offer_price){{ $offer->tentative_offer_price }} @else NA @endif</td>
                                                                <td>{{date("d F Y", strtotime($offer->created_at))}}</td>
                                                                <td>{{ config('constant.property_type.'.$offer->property->property_type) }}</td>
                                                                <td>{{ config('constant.offer_status.'.$offer->status)}}</td>
                                                                <td>
                                                                    {{ Form::open(['route' => 'frontend.recieved.view.offer', 'method'=>'get', 'class' => 'form-horizontal']) }}
                                                                    <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                                                                    <input type="hidden" name="type" value="{{ config('constant.property_type.'.$offer->property->property_type) }}">
                                                                    <input type="hidden" name="property_id" value="{{ $offer->property->id }}">
                                                                    <input type="hidden" name="owner_id" value="{{ $offer->property_owner_user->id }}">
                                                                    <button class="single-btn-offer view" type="submit">View &amp; Reply </button>
                                                                    {{ Form::close() }}
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table><!--table-->

                                                </div><!-- col-md-12 -->
                                            <?php } else { ?>
                                                <h4 class="no-data">No Rent offer recieved</h4>
                                            <?php } ?>
                                        </div>

                                    </div>
                                    <div class="tab-pane" id="Sale">
                                        <div class="">
                                            <?php if ($saleOffers->count()) { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-striped ">
                                                        <thead>
                                                            <tr>
                                                                <th>Offer To</th>
                                                                <th>Offer Price</th>
                                                                <th>Offer Date</th>
                                                                <th>Listing Type</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($saleOffers as $offer)
                                                            <tr>
                                                                <?php if ($offer->property_sender_user->user_profile) { ?>

                                                                    <td>{{ $offer->property_sender_user->user_profile->full_name }}</td>
                                                                <?php } else if ($offer->property_sender_user->business_profile) { ?>
                                                                    <td>{{ $offer->property_sender_user->business_profile->company_name }}</td>
                                                                <?php } elseif ($offer->property_sender_user) { ?>
                                                                    {{$offer->property_sender_user}}
                                                                    <?php
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                                <td>@if($offer->tentative_offer_price){{ $offer->tentative_offer_price }} @else NA @endif</td>
                                                                <td>{{date("d F Y", strtotime($offer->created_at))}}</td>
                                                                <td>{{ config('constant.property_type.'.$offer->property->property_type) }}</td>
                                                                <td>{{ config('constant.offer_status.'.$offer->status)}}</td>
                                                                <td>
                                                                    {{ Form::open(['route' => 'frontend.recieved.view.offer', 'method'=>'get', 'class' => 'form-horizontal']) }}
                                                                    <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                                                                    <input type="hidden" name="type" value="{{ config('constant.property_type.'.$offer->property->property_type) }}">
                                                                    <input type="hidden" name="property_id" value="{{ $offer->property->id }}">
                                                                    <input type="hidden" name="owner_id" value="{{ $offer->property_owner_user->id }}">
                                                                    <button class="single-btn-offer view" type="submit">View &amp; Reply </button>
                                                                    {{ Form::close() }}
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table><!--table-->

                                                </div><!-- col-md-12 -->
                                            <?php } else { ?>
                                                <h4 class="no-data">No Sale offer recieved</h4>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
@endsection