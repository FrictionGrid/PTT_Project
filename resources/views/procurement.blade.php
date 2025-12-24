<!doctype html>
<html>
<head>
    @include('Layer.header')
</head>
<body>
    @include('Layer.menu')

    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-bannerinside banner-procurement">
                <figure>
                    <img src="{{ asset('images/banner-procurements.jpg') }}" alt="">
                </figure>
                <hgroup>
                    <h1 class="wow fadeInDown">Procurement</h1>
                    <ul class="breadcrumb wow fadeInDown">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><span>|</span></li>
                        <li><a>Procurement</a></li>
                    </ul>
                    <form class="procure-search wow fadeInDown" method="get" action="{{ route('procurement.index') }}">
                        {{-- เลือกประเภทเพื่อกรอง --}}
                        <span>ค้นหาประกาศ</span>
                        <select name="category_id" id="category_id">
                            <option value="">-- ทุกประเภท --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (isset($categoryId) && $categoryId == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        {{-- ค้นหาด้วยคำ --}}
                        <input
                            type="text"
                            name="q"
                            placeholder="ค้นหาเลขที่ประกาศ หรือ ชื่อโครงการ..."
                            value="{{ old('q', $search) }}"
                        >
                        <button class="btn-default btn-blue" type="submit">
                            <img src="{{ asset('images/icon-search.svg') }}" alt="">
                            <span>ค้นหาประกาศ</span>
                        </button>
                    </form>
                </hgroup>
            </div>
        </div>
    </section>

    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-procurement">
                <div class="container">
                    <div class="row">
                        <div class="col-12 wow fadeInDown">
                            <h3>งานจัดซื้อจัดจ้าง</h3>
                            <h2 class="txt-topic">ประกาศราคากลาง</h2>
                            <div class="procure-result">
                                ประกาศทั้งหมด : <span>{{ $announcements->total() }} รายการ</span>
                            </div>

                            <div class="procure-table-head">
                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-2 hide-tb">เลขที่ประกาศ</div>
                                    <div class="col-12 col-md-6 col-lg-7">ชื่อโครงการ</div>
                                    <div class="col-12 col-md-2 hide-tb">วันที่ไทย</div>
                                    <div class="col-12 col-md-1"></div>
                                </div>
                            </div>

                            {{-- Loop ประกาศ --}}
                            @forelse ($announcements as $announcement)
                                <a
                                    href="{{ $announcement->pdf_file ? asset('storage/'.$announcement->pdf_file) : '#' }}"
                                    target="_blank"
                                    class="procure-table-item"
                                >
                                    <div class="row">
                                        <div class="col-12 col-md-3 col-lg-2 procure-no">
                                            <img src="{{ asset('images/pdf-yellow.svg') }}" alt="">
                                            {{ $announcement->announce_number }}
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-7">
                                            <div class="procure-name">{{ $announcement->name_th }}</div>
                                        </div>
                                        <div class="col-9 col-md-2">
                                            {{ $announcement->date_th }}
                                        </div>
                                        <div class="col-3 col-md-1 text-end">
                                            <img src="{{ asset('images/chev-yellow.svg') }}" alt="">
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="procure-table-item">ไม่พบข้อมูลประกาศ</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Pagination --}}
                    <div class="row">
                        <div class="col-12 procure-navpage nav-page">
                            {{ $announcements->withQueryString()->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('Layer.footer')
</body>
</html>
