<!doctype html>
<html>

<head>
    @include('Layer.header')
</head>

<body>
    @include('Layer.menu')

    @php
        // Initialize locale and determine suffix for field names
        $locale = app()->getLocale();
        $suffix = strtoupper($locale);
    @endphp

    {{-- Section: Board Member Name & Position --}}
    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-board-name">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-4"></div>
                        <div class="col-12 col-md-8 wow fadeInDown">
                            <hgroup>
                                    <h3>{{ $board->{ 'name' . $suffix } }}</h3>
                                <h4>{{ $board->{ 'position' . $suffix } }}</h4>
                            </hgroup>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section: Profile & Details --}}
    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-board wrap-board-desc">
                <div class="container">
                    <div class="row">
                        {{-- Profile Image --}}
                        <div class="col-12 col-md-4 wow fadeInDown">
                            <div class="board-profile">
                                <img src="{{ asset($board->image) }}" alt="{{ $board->{'name' . $suffix} }}">
                            </div>
                        </div>
                        <div class="col-12 col-md-8 wow fadeInDown">
                            @foreach ($board->details as $detail)
                                @php
                                    $title = $detail->{'title' . $suffix};
                                    $content = $detail->{'content' . $suffix};
                                @endphp

                                @if ($title || $content)
                                    <div class="board-desc-box text-start">
                                        @if ($title)
                                            <h3 class="text-start">{{ $title }}</h3>
                                        @endif
                                        @if ($content)
                                            <div class="content-editor text-start">
                                                {!! $content !!}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('Layer.footer')
</body>

</html>
