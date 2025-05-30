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
				<figure><img src="images/banner-about.jpg" alt=""></figure>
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
								<p>บริษัท พีทีที แอลเอ็นจี จำกัด (PTTLNG) ได้ดำเนินการจัดตั้ง บริษัท พีอี แอลเอ็นจี จำกัด (PE LNG) เมื่อวันที่ 16 มิถุนายน 2566</p>
								<p style="color: #000;">
								โดยมีวัตถุประสงค์หลักเพื่อประกอบกิจการให้บริการและจัดการเกี่ยวกับการปฏิบัติการและการบำรุงรักษาท่าเรือขนถ่ายก๊าซธรรมชาติเหลว (LNG)
								คลังสำรอง LNG สถานีรับ-จ่ายก๊าซธรรมชาติ และการเปลี่ยนสถานะ รวมถึงการบริหารจัดการความเย็นและธุรกิจอื่นที่เกี่ยวเนื่อง
								</p>
								<p>
								เพื่อรองรับการเข้าร่วมทุนของการไฟฟ้าฝ่ายผลิตแห่งประเทศไทย ให้เป็นไปตามมติคณะรัฐมนตรี เมื่อวันที่ 6 ธันวาคม 2565
								</p>
								<p>
								โดยในเดือนเมษายน 2567 PTTLNG ได้โอนสินทรัพย์ หนี้สิน และใบอนุญาตที่เกี่ยวข้อง เพื่อใช้ในการดำเนินธุรกิจให้บริการของสถานีแอลเอ็นจี มาบตาพุด แห่งที่ 2 (LMPT2) ซึ่งตั้งอยู่ ณ บ้านหนองแฟบ ต.มาบตาพุด อ.เมืองระยอง จ.ระยอง ให้แก่บริษัทฯ และต่อมา กฟผ. ได้เข้าร่วมถือหุ้นร้อยละ 50 ตั้งแต่วันที่ 30 เมษายน 2567 เป็นต้นไป
								</p>
							</div>
							<div class="photo-about-center wow fadeInDown"><img src="images/photo-about2.jpg" alt=""></div>
							<div class="wrap-vision wow fadeInDown">
								<div class="wrap-vision-desc">
									<h2 class="txt-topic">วิสัยทัศน์ พันธกิจและเป้าหมายองค์กร</h2>
									<h3>การมุ่งสร้างเสถียรภาพทางด้านพลังงานให้กับประเทศไทย <br>และสร้างความยั่งยืนให้กับสังคม</h3>
									<div class="content-editor">
										<p>
										PE LNG มีวิสัยทัศน์ พันธกิจและเป้าหมายองค์กรรายละเอียดดังภาพที่แสดงด้านล่าง โดยวิสัยทัศน์ของบริษัทคือการมุ่งสร้างเสถียรภาพทางด้านพลังงานให้กับประเทศไทย และสร้างความยั่งยืนให้กับสังคม โดยบริษัทได้ตั้งเป้าหมายในการเป็น Best-in-class สำหรับ LNG Terminal ในปี 2573 และ เป้าหมายทางด้านการปลดปล่อยก๊าซคาร์บอนเป็นกลาง ในปี 2578 เพื่อให้มีความท้าทายในการดำเนินงาน
										</p>
										<p>
											<img src="images/photo-vision.jpg" alt="">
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
                        <h2 class="txt-topic">ไทม์ไลน์ขององค์กร</h2>
                        <h3>บนเส้นทางแห่งการสร้างเสถียรภาพพลังงานไทย PE LNG จากจุดเริ่มต้นจวบจนปัจจุบัน</h3>
                        <div class="owl-history owl-carousel owl-theme">
                            @foreach($timelines as $timeline)
                                <div class="items">
                                    <div class="history-year">
                                        {{ $locale == 'th' ? $timeline->date_TH : $timeline->date_EN }}
                                    </div>
                                    <div class="photo-timeline">
                                        @if($timeline->image)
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
					<div><img src="images/photo-about-bottom.jpg" alt=""></div>
					<figcaption>
						Strengthening Thailand’s Energy Security and <br>
						Enabling a Sustainable Society
					</figcaption>
				</figure>
			</div>
		</div>
	</section>

	@include('Layer.footer')


</body>

</html>
