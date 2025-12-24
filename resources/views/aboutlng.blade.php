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
				<figure><img src="{{ $imagePath }}" alt=""></figure>
				<hgroup>
					<h1 class="wow fadeInDown">{{ __('message.About LNG') }}</h1>
					<ul class="breadcrumb wow fadeInDown">
						<li><a href="index.php">{{ __('message.home') }}</a></li>
						<li><span>|</span></li>
						<li><a>{{ __('message.about_us') }}</a></li>
						<li><span>|</span></li>
						<li><a>{{ __('message.About LNG') }}</a></li>
					</ul>
				</hgroup>
			</div>
		</div>
	</section>

	<section class="container">
		<div class="row">
			<div class="col-12  wrap-about wrap-aboutpage wow fadeInDown">
				<h2 class="txt-topic">{{ $textone }}</h2>
				<h3>{{ $texttwo }}</h3>
				<h4>{{$textthree}}</h4>
				<div class="content-editor">
					<p>
					{!!$textfour!!}
					</p>
				</div>
				<h2 class="txt-topic">{{$textfive}}</h2>
				<div class="content-editor">
					<p>
					{!!$textsix!!}
					</p>
				</div>
				
			</div>
		</div>
	</section>


	   @include('Layer.footer')


</body>

</html>
