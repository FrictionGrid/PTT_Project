<!doctype html>
<html>

<head>
    @include('Layer.header')
</head>

<body>
    @include('Layer.menu')

    <section class="container-fluid">
        <section class="row">
            <div class="col-12 wrap_banner">
                <div class="owl-bannerslide owl-carousel owl-theme">
                    <div class="items">
                        <img src="{{ $picone }}" alt="">
                    </div>
                    <div class="items">
                        <img src="{{ $pictwo }}" alt="">
                    </div>
                    <div class="items">
                        <img src="{{ $picthree }}" alt="">
                    </div>
                    <div class="items">
                        <img src="{{ $picfour }}" alt="">
                    </div>
                </div>
                <div class="caption-banner">
                    <hgroup>
                        <h2>{{ $Textone }}</h2>
                        <h3>{{ $Texttwo }}</h3>
                    </hgroup>
                </div>
            </div>
        </section>

        <section class="row">
            <div class="col-12 home-about">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-xl-6 wow fadeInLeft">
                            <div class="desc-homeabout">
                                <div class="txt-welcome">{{ __('message.welcome to') }}</div>
                                <h2>PE LNG CO., LTD.</h2>
                                <h3>{{ $Textthree }}</h3>
                                <p>
                                   {{ $Textfour }}
                                </p>
                                <div class="wrap-btnabout">
                                    <a href="services.php" class="btn-default">{{ __('message.Our services') }}<img
                                            src="images/chev-white.svg" alt=""></a>
                                    <a href="company-profile.php"
                                        class="btn-blue btn-default">{{ __('message.about PE LNG') }}<img
                                            src="images/chev-white.svg" alt=""></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-xl-6 wow fadeInRight photo-homeabout">
                            <img src="{{ $picfive }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="row">
            <div class="col-12 home-aboutlng">
                <div class="container">
                    <div class="row">
                        <div class="col-12 wow fadeInDown">
                            <h2 class="txt-topic">{{ __('message.about PE LNG') }} </h2>
                            <p>
                                {{ __('message.The use of liquefied natural gas (LNG) Energy companies will require different operational investments.') }}
                                <br>
                                {{ __('message.which will have to depend on each other The main stages of the LNG value chain exclude pipeline operations.What is LNG?') }}
                            </p>
                            <div class="wrap-item-lng">
                                <a href="about-lng.php" class="home-item-lng">
                                    <figure>
                                        <figcaption>
                                            <img src="images/icon-lng03.svg" alt="">
                                            <div>
                                                <h3>{{ __('message.What is LNG?') }} </h3>
                                                <p>{{ __('message.Most of the constituents of liquefied natural gas.') }}
                                                </p>
                                            </div>
                                        </figcaption>
                                    </figure>
                                </a>
                                <a href="LNG-Identity.php" class="home-item-lng">
                                    <figure>
                                        <figcaption>
                                            <img src="images/icon-lng01.svg" alt="">
                                            <div>
                                                <h3>{{ __('message.LNG Identity') }} </h3>
                                                <p>{{ __('message.Liquefied natural gas (LNG) is an environmentally friendly fuel.') }}
                                                </p>
                                            </div>
                                        </figcaption>
                                    </figure>
                                </a>
                                <a href="benenfit-LNG.php" class="home-item-lng">
                                    <figure>
                                        <figcaption>
                                            <img src="images/icon-lng02.svg" alt="">
                                            <div>
                                                <h3>{{ __('message.Benefits of LNG') }} </h3>
                                                <p>{{ __('message.Liquefied natural gas (LNG) is a fuel in various processes.') }}
                                                </p>
                                            </div>
                                        </figcaption>
                                    </figure>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container">
            <div class="row home-service">
                <div class="col-12 col-md-6 wow fadeInLeft">
                    <div class="photo-service"><img src="images/photo-service-home.jpg" alt=""></div>
                </div>
                <div class="col-12 col-md-6 wow fadeInRight">
                    <h2 class="txt-topic">{{ __('message.Our services') }}</h2>
                    <p>
                        {{ __('message.PE LNG, an international liquefied natural gas receiving and distribution station service provider ready to join in building energy security for the country') }}
                    </p>
                    <div class="home-service-link">
                        <a href="services-TPAcode.php">{{ __('message.Service Request Documents and TPA Code') }}</a>
                        <a href="services-capabilities.php">{{ __('message.Service Capability') }}</a>
                        <a href="services-fees.php">{{ __('message.Service Fees') }}</a>
                        <a href="services-existing-capacity.php">{{ __('message.Service Request Information') }}</a>
                    </div>
                </div>
            </div>
        </section>
        

        <section class="container">
            <div class="row home-procurement wow fadeInDown">
                <div class="col-12 col-lg-6 wow fadeInRight">
                    <h2 class="txt-topic">{{ __('message.Procurement Anouncement ') }}</h2>
                    <h3>{{ __('message.Business Opportunities PE LNG') }}</h3>
                    <p>{{ __('message.is open for you to develop and expand your business.') }}</p>
                    <a href="procurement.php" class="btn-blue btn-default">{{ __('message.more detail') }} <img
                            src="images/chev-white.svg" alt=""></a>
                </div>
            </div>
        </section>

        <section class="container wrap-news-home wow fadeInDown">
            <div class="row">
                <div class="col-12 col-md-7">
                    <h3>{{ __('message.Latest Update') }}</h3>
                    <h2 class="txt-topic">{{ __('message.News & Activities') }}</h2>
                </div>
                <div class="col-12 col-md-5 text-end btn-viewall-pc">
                    <a href="news.php" class="btn-blue btn-default">{{ __('message.view all') }}</a>
                </div>
                <div class="col-12 recent-news wow fadeInDown">
                    <div class="owl-news owl-carousel owl-theme">

                        <div class="items-recentnews">
                            <a href="news-detail.php">
                                <figure><img src="images/image-2.jpg" alt=""></figure>
                                <div class="items-recentnews-desc">
                                    <div class="news-date">24 April 2024</div>
                                    <div class="items-recentnews-desc-content">
                                        <h2>Cheerful Map Ta Phut Let's Enjoy Together 2024​</h2>
                                        <p>
                                            On April 24, 2024, the Recreation Club and Sports Club organized the
                                            "Songkran Festival 2024" under the name "Cheerful Map Ta Phut Let's Enjoy
                                            Together 2024" in a Lanna New Year theme atmosphere.
                                        </p>
                                    </div>
                                    <div class="btn-more-news">{{ __('message.read more') }}<img
                                            src="images/icon-arrow.svg" alt=""></div>
                                </div>
                            </a>
                        </div>
                        <div class="items-recentnews">
                            <a href="news-detail.php">
                                <figure><img src="images/image.jpg" alt=""></figure>
                                <div class="items-recentnews-desc">
                                    <div class="news-date">11 January 2024</div>
                                    <div class="items-recentnews-desc-content">
                                        <h2>Bowling Friendship Game 2024</h2>
                                        <p>
                                            On January 11, 2024, NS-Siam United Steel Co., Ltd. organized the annual
                                            Bowling Friendship Game 2024 to strengthen relationships with government
                                            agencies (BOI IC Laem Chabang) at The Wave Bowl, Jomtien Palm Beach Hotel &
                                            Resort. The event was full of fun and warmth.
                                        </p>
                                    </div>
                                    <div class="btn-more-news">{{ __('message.read more') }} <img
                                            src="images/icon-arrow.svg" alt=""></div>
                                </div>
                            </a>
                        </div>
                        <div class="items-recentnews">
                            <a href="news-detail.php">
                                <figure><img src="images/image-1.jpg" alt=""></figure>
                                <div class="items-recentnews-desc">
                                    <div class="news-date">29 พฤศจิกายน 2023</div>
                                    <div class="items-recentnews-desc-content">
                                        <h2>NS-SUS Sports Friendship Game (Oct - Nov 23)</h2>
                                        <p>
                                            NS-SUS Sports Friendship Game (October-November 2023) Opening Sports
                                            Friendship Game in October 25, 2023
                                        </p>
                                    </div>
                                    <div class="btn-more-news">{{ __('message.read more') }}<img
                                            src="images/icon-arrow.svg" alt=""></div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
                <div class="col-12 btn-viewall-mb">
                    <a href="news.php" class="btn-blue btn-default">view all</a>
                </div>
            </div>
        </section>
    </section>

    @include('Layer.footer')

</body>

</html>
