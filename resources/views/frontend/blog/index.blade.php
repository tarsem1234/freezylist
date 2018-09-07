@extends('frontend.layouts.app')
@section ('title', ('Blog'))
@section('after-styles')
{{ Html::style(mix('css/blog.css')) }}
@endsection 
@section('content')
<div class="contact-page blog-page blog-bg">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">Blog</div>
                    </div><!--content-banner-->
                </div>
            </div><!--coi-12-->
        </div><!--row-->
    </div><!--content-wrapper-->
    <div class="blog-pics">
        <div class="container">
            <div class="row" id="blog-data-append">
                <div class="col-lg-12">
                    <?php
                    // dump($blogs);
                    if ($blogs) {
                        ?>
                        @foreach($blogs as $blog)
                        <div class="col-md-6 col-sm-6">
                            <div class="blog-box">
                                <a href="{{ route('frontend.signle.blog',$blog->id) }}">
                                    <div class="blog-pic">
                                        <div class="blog-pic-1"><img src="{{asset('storage'.'/'. $blog->image )}}" style="height: 309px;" alt="blog-pic"/></div>
                                    </div><!--blog-pic-->
                                    <div class="blog-text">
                                        <h4>{{date("d F Y", strtotime($blog->created_at))}}</h4>
                                        <h5>{{$blog->title}}</h5>
                                        <p>{{strip_tags(substr($blog->content, 0, 150))}}..</p>
                                        @if(strlen($blog->content) > 150)
                                        <h6>Read more <span><i class="fa fa-long-arrow-right"></i></span></h6>
                                        @endif
                                    </div><!--blog-text-->
                                </a>
                            </div><!--blog-box-->
                        </div><!--col-6-->
                        @endforeach
                    <?php } else { ?>
                        <h2>No Blog Found.</h2>
                    <?php } ?>
                    <div class="col-md-12" id="blog-pagination">
                        {{ $blogs->links() }}
                    </div>
                    <div class="row">
                        <div class="col-lg-12">    
                            <div class="text-center" id="blog-pagination">
                                <ul class="pagination">
                                    <!-- Previous Page Link -->
                                    <li><a href="#" rel="prev">«</a></li>
                                    <li><a href="#">1</a></li>
                                    <li class="active"><span>2</span></li>
                                    <!-- Next Page Link -->
                                    <li class="disabled"><span>»</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!--row-->
        </div><!--container-->
    </div><!--blog-pics-->
</div>
@endsection

@section('after-scripts')
<!--<script>
    $(document).ready(function () {
        $('#blog-data-append').on('click','#blog-pagination ul li a', function (e) {
            e.preventDefault();
                    url = "{{route('frontend.loadMoreBlogs')}}?page="+$(this).text();
            $.ajax({
                type: 'GET',
//                dataType: 'json',
                url: url,
                success: function (data) {
                    console.log(data);
                    $('#blog-data-append').html(data);
//                    $('#blog-next').attr('data-count', page);
//                    $('#blog-previous').attr('data-count', page--);
//                    $("#blog-data-append").html(data.blogs);
                },
                error: function (data) {
                }
            });
        });
    });
</script>-->
@endsection