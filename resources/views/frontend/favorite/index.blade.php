@extends('frontend.layouts.app')

@section('title', app_name() . ' | Favorites')

@section('content').
{{ dump($favorites->toArray()) }}
Favorite view
@endsection

@section('after-scripts')
<script src="https://maps.googleapis.com/maps/api/js?region=usa&key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
<script>
</script>
@endsection
