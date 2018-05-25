@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('after-styles')
{{ Html::style(mix('css/home.css')) }}
@endsection 

@section('content')
<div class="container-fluid">
   <div class="row properties-for-sale">
      <div>
         <a>
            <h1>Properties For Sale</h1>
            <p>Listings Will Help You <span>Relax!</span></p>
         </a>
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
