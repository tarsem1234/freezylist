@section('content')
@extends ('frontend.layouts.app')
@section ('title', ('Sign Documents Buyer')) 
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
<style>#sign-documents{ font-weight: bold;color: #000;}</style>
@endsection 
@section('content')
<div class="forum-page signer-page dashboard-page associates profile-view">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="pull-left">Sign Documents</h4>                          
                            </div>
                        </div>
                         <div class="table-responsive">
                                <table class="table table-striped ">
                                    <thead>
                                        <tr>
                                            <th>Primary Buyer</th>
                                            <th>Offer To</th>
                                            <th>Listing Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(isset($buyers) && count($buyers)>0) {
                                            foreach($buyers as $buyer) {
                                            ?>
                                        <tr>
                                            <td>{{getFirstLastName($buyer->saleOffer->buyer)}}</td>
                                            <td>{{getFirstLastName($buyer->saleOffer->seller)}}</td>
                                            <td>Sale</td>
                                            <td class="blue-text"><a href="{{route('frontend.signOffersSaleBuyerPartner',$buyer->id)}}">View &amp; Sign Documents</a></td>
                                        </tr>
                                        <?php } } else { ?>
                                        <tr>
                                            <td>No Document Found.</td>
                                        </tr>
                                        <?php }  ?>
                                    </tbody>
                                </table><!--table-->
                            </div><!-- table-responsive -->
                    </div><!-- right-dashboard-div-text -->
                </div><!-- right-dashboard-div -->
            </div><!-- col-md-9 -->
        </div><!-- content -->
    </div><!-- container -->
</div><!-- dashboard-page -->
@endsection
@section('after-scripts')
<script>
    $(document).ready(function () {

    });

</script>
@endsection   
