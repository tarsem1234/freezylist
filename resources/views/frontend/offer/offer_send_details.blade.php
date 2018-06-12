@extends ('frontend.layouts.app')

@section ('title', ('Sent Offers'))

@section('content')
<div class="container-fluid">
    <div class="col-md-9 col-sm-9">
        <h4><img src="img/informationarrow1.png" id="informationarrow" alt="Responsive image">Offers Sent By You</h4>
        <img src="img/bar.png" width="100%" style="margin-bottom: 15px;" class="img-responsive" alt="Responsive image">
        <div class="table-responsive">
            <table class="tablemsg table-bordered">
                <thead>
                    <tr>
                        <th>Offer To</th>
                        <th>Offer Price</th>
                        <th>Offer Date</th>
                        <th>Listing Type</th>
                        <th>Status</th>
                        <th style="width: 160px;">Action</th>
                    </tr>
                </thead>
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
                            <input type="hidden" name="owner_id" value="{{ $offer->property_owner_user->id }}">

                            <button class="btn" type="submit">View &amp; Reply </button>
                            {{ Form::close() }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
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
@endsection