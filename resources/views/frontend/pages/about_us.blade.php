@extends ('frontend.layouts.app')
@section ('title', ('About Us'))
@section('after-styles')
{{ Html::style(mix('css/contact.css')) }}
{{ Html::style(mix('css/about-us.css')) }}
@endsection 

@section('content') 
<div class="contact-page about-style"> 
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">About Us</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center">
        @include('frontend.common-home-icon.common_home_icon')
    </div>  
    <div class="about-freezylist-div">
        <div class="container">
            <div class="col-sm-12">
                <h2>About Freezylist</h2>
                <h4>At FREEZYLIST, our passion is creating solutions that promote our values beyond our
                    organization!
                </h4>
                <div class="about-freezylist-para-div container">
                    <div class="col-sm-12 subdiv-freezylist-para">
                        <p>Our value proposition is derived from the foundation of <span>“FREE” (Free-zylist)</span>, which is 
                            commonly interpreted in a financial sense; however, the most significant distinction
                            is the <span>freedom of choice and the ability to control one’s own path</span>.
                        </p>
                        <p>In alignment to this ideology, we provide our members solutions for <span>Sale,
                                Rent, Vacation </span>and Timeshare property transactions!
                        </p>
                    </div>
                </div>
                <div class="btn-read-more">
                    <a href="{{route('frontend.contact')}}" class="btn">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <div class="our-vision-div">
        <div class="container col-sm-12 col-xs-12 our-vision-bg-img">
            <div class="col-lg-7 col-sm-12 col-xs-12 our-vision-text">
                <div class="col-sm-12 col-xs-12">
                    <img src="../../img/frontend/home_icon.png" class="img-responsive">
                    <h2>Our vision </h2>
                    <h4>Create an economic shift in how real property is exchanged!</h4>
                    <p>We envision a reality in which property <span>owners are free to choose 
                            true alternatives to hiring a Realtor!</span>
                    </p>
                    <p>We devise an existence where real property <span>transactions are demystied </span>by embracing 
                        information sharing and <span>integrated technology!</span>
                    </p>
                    <p>We <span>imagine an economy</span> where individuals are able to influence <span>healthy market competition!</span></p>
                    <p>We crave a future where a household is able to sell their <span>“at risk” 
                            (Marginal Equity/Underwater)</span> property without retaining their <span>mortgage </span>to pay a <span>commission!</span></p>
                </div>
            </div>
      <!--      <img src="/img/frontend/about_banner.png" class="img-responsive visibility-hidden"/>-->
        </div>
    </div>
    <div class="support-collaboration-row">
        <div class="container">
            <div class="subdiv-support-collaboration">
                <div class="col-md-6 col-md-push-6 support-right-img">
                    <h2>Support & Collaboration</h2>
                    <img src="../../img/frontend/network_portal.png" class="img-responsive">
                </div>
                <div class="col-md-6 col-md-pull-6 support-left-para">
                    <p>
                        The function of a Realtor is to deliver a <span>"Ready and Willing Buyer."</span>
                        As agents are specialists in marketing real property, they must rely on
                        the support of their network to facilitate the closing process.
                    </p>   
                    <p>
                        <span>Our services re-create the Realtor Network model, with Home Owners at the center!</span>
                        We provide a marketing interface, a service provider framework, a network of peers
                        and neighbors, scheduling tools, communication channels, and an integrated solution
                        that can prepare your contracts and facilitate the signing process!
                    </p>

                    <p>
                        Further, <span>Exclusive Listing Agreements allow simultaneously listing "By Owner"
                            and with a broker!</span> We challenge Home Owners to leverage this opportunity to strengthen
                        agent performance and potentially avoid a large commission.
                    </p>

                </div>
            </div> 
        </div>
    </div> 
    <div class="signup-join-div signup-join-banner">
        <div class="container">             
            <div class="col-md-12"> 
                <div class="col-md-3 col-sm-3 col-xs-12 join-movement-heading">
                    <div class="div_class">
                        <img src="../../img/frontend/signup_girl.png">
                    </div>
                </div>
                <div class="col-md-9 col-sm-9 col-xs-12 join-movement-text">
                    <div class="innerdiv">
                        <h2>Our services allow you to be the expert and we invite you to join the <span>movement!</span></h2>
                        <div class="btn-sign-up">
                            <a href="{{route('frontend.userCreate')}}" class="btn btn-user">Signup For User </a>
                            <a href="{{ route('frontend.businessCreate') }}" class="btn btn-business">Signup For Business</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('frontend.common-home-icon.common_home_icon')
    <div class="about-freezylist-book-div">
        <div class="container">
            <div class="col-sm-12">
                <h2>About Freezylist Book</h2>
                <h4>book is titled Animals</h4>
                <div class="about-freezylist-book-para container">
                    <div class="col-sm-12 nestediv-about-freezylist-book">
                        <p>
                            In our home, we have an evening ritual of reading stories to our young children.
                            On this particular evening [as we had done so many nights before] we were reading
                            an illustrative children’s book by one of our favorites, <span>Eric Carle.</span>
                        </p>
                        <p>
                            The book is titled <span>Animals, Animals</span> and in this book are a series of illustrious
                            paintings and a collection of short poems which seek to capture the essence of each
                            respective exhibit.
                        </p>
                        <p>
                            While reading this book, my daughter and I played a game to see how many
                            of the creatures she could recollect. Usually, she was able to name a good portion
                            of the common animals <span>[dog, cat, alligator, mouse, chicken, bird]</span> as they make normal
                            appearances in other children’s books; however, the more obscure  <span>[such as the eel or the barracuda]</span>
                            were harder to remember.
                        </p>
                        <p>What always surprised me was that she would always animate with excitement and
                            emphatically yell,<span>“NARWHAL!”</span> when the appropriate page was turned. In that moment
                            <span> [fueled by a toddler’s unabashed glee]</span>, the elation entrances any fortunate enough to
                            be nearby, brightening even the darkest of days!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="full-img-link layer">
        <div class="col-sm-12">
            <div class="nested-div text-center margin-bottom">
                <p>Full Image
                    <a href="{{asset('img/frontend/EC Narwhal.jpg')}}" class="img-responsive" target='_blank' >{{asset('img/frontend/EC Narwhal.jpg')}}</a></p>
            </div>
        </div>
    </div>

    <div class="upper-footer-row">
        <div class="container">
            <div class="col-sm-12 nested-div">
                <div class="row">
                    <div class="col-sm-4 col-xs-12">
                        <div class="particular-div">
                            <p>
                                It was during this moment that we realized the things that invoke passion
                                are not built on economics; they are built by the conglomeration of the
                                seemingly small moments of joy that surround us in life.
                            </p>
                        </div>
                    </div>

                    <div class="col-sm-4 col-xs-12 ">
                        <div class="particular-div">
                            <p>
                                The Narwhal [what it represents] infuses our company with purpose! It serves as
                                a constant reminder of our values, creates a deeply personal connection, and
                                guides the company’s code of ethics and strategy in consideration of families,
                                much like our own.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-4 col-xs-12 p-bottom-0">
                        <div class="particular-div">
                            <p>
                                Today, our company is integrated with philanthropic discussions for the
                                advancement of children’s education in reading, supporting the efforts to reduce
                                the risks to the diminishing Narwhal population, and ways to reduce the financial
                                burden of families with at risk properties.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection