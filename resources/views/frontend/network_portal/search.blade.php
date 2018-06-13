@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('content')
<div class="col-md-9 col-sm-9">
    <div class="row">
        {{ Form::open(['route' => 'frontend.searched.network', 'method'=>'get', 'class' => 'form-horizontal']) }}
        <div class="col-md-12 col-lg-12 col-xs-12 col-sm-12" style="margin-top:2%;">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="formField">
                    <label>Neighbor or Business Lookup</label>
                    <select class="form-control" name="userfor" id="userfor">
                        <option value="user" selected="selected">Neighbor</option>
                        <option value="business">Business</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="formField">
                    <label>State</label>
                    <select class="form-control" name="state" id="state">
                        <option value="">Select State</option>
                        @foreach($states as $state)
                        <option value="{{ $state->id }}">{{ $state->state }}</option>;
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="formField">
                    <label>Name/Zip</label>
                    <input type="text" class="form-control" name="name" id="inputPassword3" value="" placeholder="Name or Zip">
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="formField">
                    <label>Radius of search</label>
                    <select id="radius" name="radius" class="form-control">
                        <option value="" selected="selected">Miles of zip</option>
                        <option value="10">10 Miles</option>
                        <option value="25">25 Miles</option>
                        <option value="50">50 Miles</option>
                        <option value="100">100 Miles</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="" id="limit">
                <div class="formField">
                    <label>Results per page</label>
                    <select class="form-control" name="limit" id="limit">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="" id="serve">
                <div class="formField">
                    <label>Industry</label>
                    <select class="form-control" name="industry" id="industry">
                        <option  value="">Select Industry</option>
                        @foreach(config('constant.industry') as $key=>$ind)
                        <option value="{{ $key }}">{{ $ind }}</option>;
                        @endforeach
                    </select>
                    <input type="hidden" id="industry_selected" value="0">
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="services_container">
                <div class="formField">
                    <label>Services</label>
                    <select class="form-control" name="service" id="service">
                        <option value="">Select Service</option>
                    </select>
                    <input type="hidden" id="service_selected" value="0">
                </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top:25px;">
                <div class="formField">
                    <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Search">
                </div>
            </div>
        </div>
        {{ Form::close() }}
    </div>
</div>
@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {



</script>
@endsection