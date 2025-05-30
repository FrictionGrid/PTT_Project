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
				<figure><img src="{{ asset('images/banner-procurements.jpg') }}" alt=""></figure>
				<hgroup>
					<h1 class="wow fadeInDown">Procurement</h1>
					<ul class="breadcrumb wow fadeInDown">
						<li><a href="{{ url('/') }}">Home</a></li>
						<li><span>|</span></li>
						<li><a>Procurement</a></li>
					</ul>
					<form class="procure-search wow fadeInDown" method="get" action="{{ route('procurement.index') }}">
						<span>ค้นหาประกาศ</span>
						<select name="" id="">
							<option>เลือกประกาศ</option>
							{{-- เพิ่ม Option ถ้ามีประเภทประกาศ --}}
						</select>
						<input type="text" name="q" placeholder="ค้นหาได้ตามชื่อโครงการ หรือ เลขที่โครงการ, เลขที่ประกาศ..." value="{{ request('q') }}">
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
							<div class="procure-result">ประกาศทั้งหมด :  <span>{{ $total }} รายการ</span></div>
							<div class="procure-table-head">
								<div class="row">
									<div class="col-12 col-md-3 col-lg-2 hide-tb">เลขที่ประกาศ</div>
									<div class="col-12 col-md-6 col-lg-7">ชื่อโครงการที่จะจัดซื้อจัดจ้าง</div>
									<div class="col-12 col-md-2 hide-tb">วันที่ประกาศ</div>
									<div class="col-12 col-md-1"></div>
								</div>
							</div>
							
							<!-- ดึงมาเป็น LOOP -->
							@forelse ($procurements as $procure)
							<a href="{{ asset($procure->file_path) }}" target="_blank" class="procure-table-item">
								<div class="row">
									<div class="col-12 col-md-3 col-lg-2 procure-no">
										<img src="{{ asset('images/pdf-yellow.svg') }}" alt="">
										{{ $procure->announce_no }}
									</div>
									<div class="col-12 col-md-6 col-lg-7">
										<div class="procure-name">{{ $procure->project_name }}</div>
									</div>
									<div class="col-9 col-md-2">
										{{ \Carbon\Carbon::parse($procure->announce_date)->format('d M Y') }}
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
					<div class="row">
						<div class="col-12 procure-navpage nav-page">
							{{-- Laravel Pagination --}}
							{{ $procurements->withQueryString()->links('pagination::bootstrap-4') }}
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	@include('Layer.footer')
</body>
</html>
