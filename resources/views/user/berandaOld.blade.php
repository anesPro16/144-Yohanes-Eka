@extends('layouts.user')
@section('title', 'Halaman Beranda')
@section('content')

{{-- <main class="main"> --}}
	<header class="hero-3" title="hero-3">

		<div class="container">
			<div>
				<div class="row align-items-center justify-content-center text-center">
					<div class="col-lg-12">
						<h1 class="heading text-white mb-3 display-4" data-aos="fade-up" data-aos-delay="100">The next generation website builder</h1>
						<h2 class="text-white h3" data-aos="fade-up" data-aos-delay="100">Powerful and easy to use drag and drop website builder for blogs,
							<br /> presentation or ecommerce stores.
						</h2>

						<div class="buttons" data-aos="fade-up" data-aos-delay="300">
							<a href="https://www.vvveb.com" class="btn btn-primary text-white">
								<span>&#9889;</span>
								<span>Free Download</span>
								<b>›</b>
							</a>
							<a href="https://demo.vvveb.com" class="btn btn-white text-white">Live Demo</a>
						</div>


					</div>
				</div>
			</div>
		</div>

		<div class="separator bottom">

			<svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 41" width="100%" height="100" fill="var(--bs-body-bg)" preserveAspectRatio="none">
				<defs></defs>
				<title>rough-edges-bottom</title>
				<path d="M0,185l125-26,33,17,58-12s54,19,55,19,50-11,50-11l56,6,60-8,63,15v15H0Z" transform="translate(0 -159)" />
			</svg>

		</div>
    <!--
   <div class="separator top">
    
    <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 41" width="100%" height="200" preserveAspectRatio="none"><defs><style>.cls-1{fill:var(--bs-body-bg);}</style></defs><title>rough-edges-bottom</title><path class="cls-1" d="M0,185l125-26,33,17,58-12s54,19,55,19,50-11,50-11l56,6,60-8,63,15v15H0Z" transform="translate(0 -159)"/></svg>
    
    </div>
  -->
  <div class="overlay">
  </div>

  <div class="background-container">

  	<img src="img/demo/hero-3.jpg" alt="Hero background">

  </div>

</header>

<section class="showcase-3" title="showcase-3">
	<div class="container">
		<div class="row g-1 justify-content-center">
			<div class="col-12 col-sm-6 col-md-6 col-lg-3">
				<div class="feature" data-aos="fade-up" data-aos-delay="100">
					<div class="font-container text-center">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="72" height="72" color="#1064ea" fill="#1064ea">
							<polyline points="336 176 225.2 304 176 255.8" style="fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"></polyline>
							<path d="M463.1,112.37C373.68,96.33,336.71,84.45,256,48,175.29,84.45,138.32,96.33,48.9,112.37,32.7,369.13,240.58,457.79,256,464,271.42,457.79,479.3,369.13,463.1,112.37Z" style="fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"></path>
						</svg>
					</div>
					<h3>
						<a href="#">Better Security</a>
					</h3>
					<p class="text-center">Vvveb is 100% safe against sql injections, a vulerability that affects most CMS.</p>
				</div>
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-lg-3">
				<div class="feature" data-aos="fade-up" data-aos-delay="200">
					<div class="font-container text-center">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" id="icons" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" style="enable-background:new 0 0 512 512;" xml:space="preserve" width="72" height="72" color="#1064ea" fill="#1064ea">
							<path d="M419.1,337.45a3.94,3.94,0,0,0-6.1,0c-10.5,12.4-45,46.55-45,77.66,0,27,21.5,48.89,48,48.89h0c26.5,0,48-22,48-48.89C464,384,429.7,349.85,419.1,337.45Z" style="fill:none;stroke:currentColor;stroke-miterlimit:10;stroke-width:32px"></path>
							<path d="M387,287.9,155.61,58.36a36,36,0,0,0-51,0l-5.15,5.15a36,36,0,0,0,0,51l52.89,52.89,57-57L56.33,263.2a28,28,0,0,0,.3,40l131.2,126a28.05,28.05,0,0,0,38.9-.1c37.8-36.6,118.3-114.5,126.7-122.9,5.8-5.8,18.2-7.1,28.7-7.1h.3A6.53,6.53,0,0,0,387,287.9Z" style="fill:none;stroke:currentColor;stroke-miterlimit:10;stroke-width:32px"></path>
						</svg>
					</div>
					<h3>
						<a href="#">Unlimited customization</a>
					</h3>
					<p class="text-center">Vvveb uses only html for templating for maximum flexibility.</p>
				</div>
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-lg-3">
				<div class="feature" data-aos="fade-up" data-aos-delay="300">
					<div class="font-container text-center">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" id="icons" width="72" height="72" color="#1064ea" fill="#1064ea" stroke-width="28">
							<path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor" fill-rule="evenodd" d="M80,176a16,16,0,0,0-16,16V408c0,30.24,25.76,56,56,56H392c30.24,0,56-24.51,56-54.75V192a16,16,0,0,0-16-16Z"></path>
							<path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor" fill-rule="evenodd" d="M160,176V144a96,96,0,0,1,96-96h0a96,96,0,0,1,96,96v32"></path>
						</svg>
					</div>
					<h3>
						<a href="#">Advanced Ecommerce</a>
					</h3>
					<p class="text-center">Vvveb is a full featured ecommerce platform with advanced functionality.</p>
				</div>
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-lg-3">
				<div class="feature" data-aos="fade-up" data-aos-delay="400">
					<div class="font-container text-center">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="72" height="72" color="#1064ea" fill="#1064ea">
							<path d="M80,464V68.14a8,8,0,0,1,4-6.9C91.81,56.66,112.92,48,160,48c64,0,145,48,192,48a199.53,199.53,0,0,0,77.23-15.77A2,2,0,0,1,432,82.08V301.44a4,4,0,0,1-2.39,3.65C421.37,308.7,392.33,320,352,320c-48,0-128-32-192-32s-80,16-80,16" style="fill:none;stroke:currentColor;stroke-linecap:round;stroke-miterlimit:10;stroke-width:32px"></path>
						</svg>
					</div>
					<h3>
						<a href="#">Full Localization</a>
					</h3>
					<p class="text-center">Publish content in multiple languages or sell in different currencies.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="features-1 bg-alternate" title="features-1">
	<div class="container">
		<div class="row wrap">
			<div class="col-md-7 align-self-center">
				<div class="max-box">
					<span class="badge  bg-success rounded-pill px-3 opacity-50">new</span>
					<h3 class="mt-2">Code editor with syntax highglighting that updates in real time</h3>
					<div class="mt-4">
						<p>The html for sections blocks and components and this template are built using Bootstrap.</p>
						<p>Use any of the hundreds fonts from google fonts for your design.</p>
						<p>Powerful and easy to use drag and drop builder for blogs, websites or ecommerce stores.</p>
					</div>
					<a href="#" tile="Code editor features" role="button">
						<span>Learn More</span>
						<i class="la la-long-arrow-alt-right ms-1"></i>
					</a>
				</div>
			</div>
			<div class="col-md-5">
				<img src="img/demo/118-macbook.svg" alt="Macbook" loading="lazy" class="img-fluid" />
			</div>
		</div>
		<div class="row wrap">
			<div class="col-md-5">
				<img src="img/demo/day95-app-development.svg" alt="App development" loading="lazy" class="img-fluid" />
			</div>
			<div class="col-md-7 align-self-center">
				<div class="max-box ms-auto">
					<span class="badge  bg-success rounded-pill px-3 opacity-50">on sale</span>
					<h3 class="mt-2">Intuitive building with simple drag and drop for sections, components and blocks</h3>
					<div class="mt-4">
						<p>The html for sections blocks and components and this template are built using Bootstrap.</p>
						<p>Use any of the hundreds fonts from google fonts for your design.</p>
						<p>Powerful and easy to use drag and drop builder for blogs, websites or ecommerce stores.</p>
					</div>
					<a href="#" title="Drag and drop" role="button">
						<span>Learn More</span>
						<i class="la la-long-arrow-alt-right ms-1"></i>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
{{-- </main> --}}

@endsection
<div>
	<!-- Simplicity is an acquired taste. - Katharine Gerould -->
</div>
