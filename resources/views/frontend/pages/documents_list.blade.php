@extends ('frontend.layouts.app')
@section ('title', ('Document Portal'))
@section('after-styles')
{{ Html::style(mix('css/profile-edit.css')) }}
@endsection
@section('content')
<div class="login-page">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="login-banner">
                        <div class="text">Document Portal</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <h2>Instructions, Contracts and Disclosures</h2>
            <div class="">
                <div class="col-md-12">
                    <?php if(count($documents)>0){ ?>
                    @foreach($documents as $document)
                        <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12">
                            <div>
                            <a href="{{asset('documents/'.$document->document)}}">
                                <h4>{{$document->document}}</h4>
                            </a>
                            </div>
                        </div>
                    @endforeach
                    <?php } else { ?>
                    <h3>No Document Found.</h3>
                    <?php } ?>
                </div>
            </div>
            {{ $documents->links() }}
        </div>
    </div>
</div>
@endsection