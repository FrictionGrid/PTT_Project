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
				<figure><img src="images/banner-contact.jpg" alt=""></figure>
				<hgroup>
					<h1 class="wow fadeInDown">Contact Us</h1>
					<ul class="breadcrumb wow fadeInDown">
						<li><a href="index.php">Home</a></li>
						<li><span>|</span></li>
						<li><a>Contact Us</a></li>
					</ul>
				</hgroup>
			</div>
		</div>
	</section>

	<section class="container-fluid">
		<div class="row">
			<div class="col-12 wrap-contact">
				<div class="container">
					<div class="row">
						<div class="col-12 wow fadeInDown">
							<div class="wrap-contact-info">
								<div class="txt-contact">Contact Us</div>
								<h2 class="txt-topic">PE LNG CO., LTD.</h2>
							</div>
						</div>

						<div class="col-12 col-md-6 wow fadeInDown">
							<div class="contect-desc">
								<figure><img src="{{$picone}}" alt=""></figure>
								<div class="box-contact">
									<div class="box-contact-officename">{{$Nameone}}:</div>
									<address>{{$addressone}}</address>
									<div class="box-contact-icon"><img src="images/icon-telephone-yellow.svg" alt=""> Tel. : {{$telone}}</div>
									<div class="box-contact-icon"><img src="images/icon-locate-yellow.svg" alt=""> <a href="{{$mapone}}" target="_blank">View Google Maps</a></div>
								</div>
								<div class="box-contact">
									<div class="box-contact-title">Contact Info:</div>
									
									<div class="box-contact-icon"><img src="images/icon-envelope-yellow.svg" alt=""> Email: {{$mailone}}</div>
								</div>
								<div class="box-contact">
									<div class="box-contact-title">Open Hours:</div>
									<div class="box-contact-icon"><img src="images/icon-clock-yellow.svg" alt=""> <span>Monday - Friday</span>  08:30 am - 17:30 pm</div>
								</div>
							</div>
						</div>

						<div class="col-12 col-md-6  wow fadeInDown">
							<div class="contect-desc">
								<figure><img src="{{$pictwo}}" alt=""></figure>
								<div class="box-contact">
									<div class="box-contact-officename">{{$Nametwo}}:</div>
									<address>{{$addresstwo}}</address>
									<div class="box-contact-icon"><img src="images/icon-telephone-yellow.svg" alt=""> Tel. : {{$teltwo}}</div>
									<div class="box-contact-icon"><img src="images/icon-telephone-yellow.svg" alt=""> Emergency Call. :  +66(0) 3897 8466</div>
									<div class="box-contact-icon"><img src="images/icon-locate-yellow.svg" alt=""> <a href="{{$maptwo}}" target="_blank">View Google Maps</a></div>
								</div>
								<div class="box-contact">
									<div class="box-contact-title">Contact Info:</div>
									
									<div class="box-contact-icon"><img src="images/icon-envelope-yellow.svg" alt=""> Email: {{$mailtwo}}</div>
								</div>
								<div class="box-contact">
									<div class="box-contact-title">Open Hours:</div>
									<div class="box-contact-icon"><img src="images/icon-clock-yellow.svg" alt=""> <span>Monday - Friday</span>  08:30 am - 17:30 pm</div>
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
			<div class="col-12 bg-form-contact">
				<div class="container">
					<div class="row">
						<div class="col-12 wow fadeInDown">
							<div class="txt-topic">Get In Touch</div>
							<p>Please fill out the form in this section to contact me. Or Call between 08:30 a.m. - 17.30 p.m. ET, Monday - Friday</p>
							<form action="">
								<div class="row">
									<div class="col-12 col-lg-6 frm-contact">
										<input type="text" placeholder="Name - Surname">
									</div>
									<div class="col-12 col-lg-6 frm-contact">
										<input type="text" placeholder="Company Name">
									</div>
									<div class="col-12 col-lg-6 frm-contact">
										<input type="email" placeholder="Email">
									</div>
									<div class="col-12 col-lg-6 frm-contact">
										<input type="tel" placeholder="Phone Number">
									</div>
									<div class="col-12 frm-contact">
										<input type="text" placeholder="Topic">
									</div>
									<div class="col-12 frm-contact">
										<textarea rows="3" placeholder="Message"></textarea>
									</div>
									<div class="col-12 col-md-6 frm-contact">
										<img src="images/capcha.jpg" alt="">
									</div>
									<div class="col-12 col-md-6 frm-contact text-end">
										<button class="btn-default btn-blue">submit</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="container-fluid">
		<div class="row">
			<div class="col-12 wrap-gmaps">
				<div class="ratio ratio-21x9">
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3892.4896180997957!2d101.11185544427833!3d12.681434113545976!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3102f1f3846390ed%3A0xa736a73b9aa3bba6!2sPTTLNG%20(LMPT2)!5e0!3m2!1sth!2sth!4v1741679464415!5m2!1sth!2sth" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
			</div>
		</div>
	</section>



	@include('Layer.footer')


</body>

</html>
