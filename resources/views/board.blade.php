<!doctype html>
<html>

<head>
  	 @include('Layer.header')
</head>

<body>
    @include('Layer.menu')

    {{-- แบนเนอร์ภายใน --}}
    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-bannerinside">
                <figure>
                    <img src="{{ $imagePaths }}"  alt="Board of Directors">
                </figure>
                <hgroup>
                    <h1 class="wow fadeInDown">{{ __('message.Board of Directors') }}</h1>
                    <ul class="breadcrumb wow fadeInDown">
                        <li><a href="{{ url('/') }}">{{ __('message.home') }}</a></li>
                        <li><span>|</span></li>
                        <li><a>{{ __('message.about_us') }}</a></li>
                        <li><span>|</span></li>
                        <li><a>{{ __('message.Board of Directors') }}</a></li>
                    </ul>
                </hgroup>
            </div>
        </div>
    </section>

    {{-- แผนผังโครงสร้างองค์กร --}}
    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-board">
                <div class="container">
                    <div class="row">
                        <div class="col-12 wow fadeInDown">
                            <h2 class="txt-topic">{{ __('message.Organizational structure diagram') }}</h2>
                            <div class="photo-boardchart">
                                <img src="{{ $structures }}" alt="โครงสร้างองค์กร">
                            </div>
                            <h3 class="txt-topic">{{ __('message.Board of Directors') }}</h3>

                            {{-- ประธานกรรมการ --}}
                            <div class="top-board">
                                @if($chairman)
                                <a href="{{ route('board.show', $chairman->id) }}" class="item-board">
                                    <figure>
                                        <div>
                                            <img src="{{ asset(  $chairman->image) }}" alt="{{ $chairman->nameTH }}">
                                        </div>
                                        <figcaption>
                                            <h4>{{ $chairman->nameTH }}</h4>
                                            <h5>{{ $chairman->positionTH }}</h5>
                                        </figcaption>
                                    </figure>
                                </a>
                                @endif
                            </div>

                            {{-- กรรมการคนอื่น ๆ --}}
                            <div class="wrap-boardmanager">
                                @foreach($directors as $director)
                                <a href="{{ route('board.show', $director->id) }}" class="item-board">
                                    <figure>
                                        <div>
                                            <img src="{{ asset(  $director->image) }}" alt="{{ $director->nameTH }}">
                                        </div>
                                        <figcaption>
                                            <h4>{{ $director->nameTH }}</h4>
                                            <h5>{{ $director->positionTH }}</h5>
                                        </figcaption>
                                    </figure>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

 @include('Layer.footer')


</body>

</html>
