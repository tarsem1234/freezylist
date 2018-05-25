@extends ('backend.layouts.app')
@section ('title', ('Vacation Details'))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection
<?php // dd($sales->toArray()); ?>
@section('page-header')
<h1>Vacation Details</h1>
@endsection

@section('content')



@endsection

@section('after-scripts')
{{ Html::script("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.js") }}
{{ Html::script("js/backend/plugin/datatables/dataTables-extend.js") }}

<script>
</script>
@endsection
