<!doctype html>
<html>

<head>
    @include('Layer.header')

</head>

<body>
    @include('Layer.menu')

    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-bannerinside">
                <figure><img src="{{ $imagePaths }}" alt=""></figure>
                <hgroup>
                    <h1 class="wow fadeInDown">{{ __('message.Company Profile') }}</h1>
                    <ul class="breadcrumb wow fadeInDown">
                        <li><a href="index.php">{{ __('message.home') }}</a></li>
                        <li><span>|</span></li>
                        <li><a>{{ __('message.about_us') }}</a></li>
                        <li><span>|</span></li>
                        <li><a>{{ __('message.Company Profile') }}</a></li>
                    </ul>
                </hgroup>
            </div>
        </div>
    </section>

    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-about">
                <div class="container">
                    <div class="row">
                        <div class="col-12 wow fadeInDown">
                            <h3>ข้อมูลบริษัท</h3>
                            <h2 class="txt-topic">บริษัท พีอี แอลเอ็นจี จำกัด</h2>
                            <div class="content-editor">
                                {!! $Textone !!}</div>
                            <div class="wrap-vision wow fadeInDown">
                                <div class="wrap-vision-desc">
                                    <h2 class="txt-topic"> {{ $Texttwo }}</h2>
                                    <h3>{{ $Textthree }} <br>{{ $Textfive }} </h3>
                                    <div class="content-editor">
                                        <p>
                                           {!! $Textfour !!}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-timeline">
                <div class="container">
                    <div class="row">
                        <div class="col-12 wow fadeInDown">
                            <h2 class="txt-topic">{{ $Texteight }}</h2>
                            <h3>{{ $Textnine }}</h3>
                            <div class="owl-history owl-carousel owl-theme">
                                @foreach ($timelines as $timeline)
                                    <div class="items">
                                        <div class="history-year">
                                            {{ $locale == 'th' ? $timeline->date_TH : $timeline->date_EN }}
                                        </div>
                                        <div class="photo-timeline">
                                            @if ($timeline->image)
                                                <img src="{{ asset($timeline->image) }}" alt="">
                                            @else
                                                <img src="{{ asset('images/no-image.png') }}" alt="No image">
                                            @endif
                                        </div>
                                        <p>
                                            {{ $locale == 'th' ? $timeline->text_TH : $timeline->text_EN }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="container-fluid">
        <div class="row">
            <div class="col-12 banner-about-bottom wow fadeInDown">
                <figure>
                    <div><img src="{{ $imagePathtwos }}" alt=""></div>
                    <figcaption>
                        {{ $Textsix }}<br>
                        {{ $Textseven }}
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    @include('Layer.footer')


</body>

</html>
