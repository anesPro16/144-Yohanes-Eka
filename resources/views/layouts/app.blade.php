<html>
<head>
	<title>@yield('title') </title>
	<style>
		.err{color: #f00;}
		.message{color: #0f0}
		.user-top {margin-top: 5em;}
	</style>

	<!-- Vendor CSS Files -->
	<link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
	
	{{-- <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.css')}}" rel="stylesheet"> --}}
	{{-- <link href="{{asset('assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/quill/quill.snow.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/quill/quill.bubble.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/simple-datatables/style.css')}}" rel="stylesheet"> --}}

	<!-- Template Main CSS File -->
	<link href="{{asset('assets/css/style.css')}}" rel="stylesheet">

	<!-- My CSS File -->
	<link rel="stylesheet" href="{{asset('css/style.css')}}">
  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>
<body>
	<!-- ======= Header ======= -->
	<header id="header" class="header fixed-top d-flex align-items-center navbar">

		<div class="d-flex align-items-center justify-content-between">
			<a href="index.html" class="logo d-flex align-items-center">
				{{-- <img src="{{asset('assets/img/logo.png')}}" alt=""> --}}
				<span class="d-flex d-lg-block">Sikopam</span>
			</a>
			{{-- <i class="bi bi-list toggle-sidebar-btn"></i> --}}
		</div><!-- End Logo -->

		{{-- <div class="search-bar">
			<form class="search-form d-flex align-items-center" method="POST" action="#">
				<input type="text" name="query" placeholder="Search" title="Enter search keyword">
				<button type="submit" title="Search"><i class="bi bi-search"></i></button>
			</form>
		</div> --}}
		<!-- End Search Bar -->

		<nav class="header-nav ms-auto">
			<ul class="d-flex align-items-center">
				<li class="nav-item d-block d-lg-flex">
					<a class="nav-link active mx-4" href="/">
						Beranda
					</a>
				</li>
				<!-- End Search Icon-->
				<li class="nav-item d-block d-lg-flex">
					@if (!session()->get('nama'))
					<a class="nav-link mx-4" href="{{ route('auth.login') }}">
						Login
					</a>
				</li>
				<!-- End Search Icon-->
				<li class="nav-item d-block d-lg-flex">
					<a class="nav-link mx-4" href="{{ route('auth.registerPage') }}">
						Daftar
					</a>
				</li>
				<!-- End Search Icon-->
				<p></p>
				@else
				<li class="nav-item d-block d-lg-flex">
					<a class="nav-link mx-4" href="{{ route('simpanPage') }}">
						Simpanan
					</a>
				</li>
				<!-- End Search Icon-->
				<li class="nav-item d-block d-lg-flex">
					<a class="nav-link mx-4" href="{{ route('dataPinjam') }}">
						Pinjaman
					</a>
				</li>
				<!-- End Search Icon-->
				<li class="nav-item d-block d-lg-flex">
					<a class="nav-link mx-4" href="{{ route('dataBayar') }}">
						Pembayaran
					</a>
				</li>
				<!-- End Search Icon-->

				<li class="nav-item dropdown pe-3">

					<a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
						{{-- <img src="{{asset('img/' . session()->get('foto') )}}" alt="Profile" class="rounded-circle"> --}}
						<span class="d-none d-md-block dropdown-toggle ps-3">{{ session()->get('nama') }}</span>
						@endif
					</a><!-- End Profile Iamge Icon -->

					<ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">

						<li>
							<a class="dropdown-item d-flex align-items-center" href="{{ route('userProfil') }}">
								<i class="bi bi-person"></i>
								<span>Profilku</span>
							</a>
						</li>
						<li>
							<hr class="dropdown-divider">
						</li>

						<li>
							<a class="dropdown-item d-flex align-items-center" href="{{ route('auth.logout') }}">
								<i class="bi bi-box-arrow-right"></i>
								<span>Sign Out</span>
							</a>
						</li>

						<li class="dropdown-item list-inline-item">
							<a id="color-theme-switch" class="p-2 p-md-0" href="javascript:void(0);" role="button" title="Switch sidebar color theme">
								<i class="la la-sun la-lg"></i>
							</a>
						</li>

					</ul><!-- End Profile Dropdown Items -->
				</li><!-- End Profile Nav -->

			</ul>
		</nav><!-- End Icons Navigation -->

	</header><!-- End Header -->

	@yield('content')

	<!-- ======= Footer ======= -->
	{{-- <footer id="footer" class="footer"> --}}
		<footer class="footer">
			<div class="copyright">
				&copy; Copyright <strong><span>Kelompok 2 19.5A.05</span></strong>. All Rights Reserved
			</div>
			<div class="credits">
				<!-- All the links in the footer should remain intact. -->
				<!-- You can delete the links only if you purchased the pro version. -->
				<!-- Licensing information: https://bootstrapmade.com/license/ -->
				<!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
				Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
			</div>
		</footer><!-- End Footer -->

		<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

		<!-- Vendor JS Files -->
		{{-- <script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script> --}}
		<script src="{{asset('assets/vendor/tinymce/tinymce.min.js')}}"></script>
		<script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
	{{-- <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
	<script src="{{asset('assets/vendor/chart.js/chart.umd.js')}}"></script>
	<script src="{{asset('assets/vendor/echarts/echarts.min.js')}}"></script>
	<script src="{{asset('assets/vendor/quill/quill.js')}}"></script>
	<script src="{{asset('assets/vendor/simple-datatables/simple-datatables.js')}}"></script>
	--}}
	<script src="{{asset('assets/vendor/php-email-form/validate.js')}}"></script>

	<!-- Template Main JS File -->
	<script src="{{asset('assets/js/main.js')}}"></script>

	<link rel="stylesheet" href="{{asset('assets/js/aos.css')}}">
	<noscript>
		<style type="text/css">
			[data-aos] {
				opacity: 1 !important;
				transform: translate(0) scale(1) !important;
			}
		</style>
	</noscript>

	<script src="{{asset('js/aos.js')}}"></script>
	<script src="{{asset('js/theme.js')}}"></script>

	<script>
		AOS.init();
	</script>

	<script>
		/*let form  = document.querySelector('form.row');
	  let sisa  = document.querySelector('.sisa');
	  let jum  = document.querySelector('#floatingBayar');
	  let bayar  = document.querySelector('.bayar');
	  console.log(sisa.textContent);
	  bayar.addEventListener('click', function() {
	    console.log(jum.value);
	    if (+jum.value > +sisa.textContent) {
	      console.log(jum.value);
	      console.log(form);
	      alert('Jumlah bayar terlalu banyak');
	      form.setAttribute('action', '{{-- route('pembayaranFail') --}} ')
	      return;
	    }

	  })*/
	  function previewImg() {
	  	const image = document.querySelector('#floatingFoto');
	  	const label = document.querySelector('.custom-file-label');
	  	const imgPreview = document.querySelector('.img-thumbnail');

	  	label.textContent = image.files[0].name;

	  	const fileImage = new FileReader();
	  	fileImage.readAsDataURL(image.files[0]);

	  	fileImage.onload = function(e) {
	  		imgPreview.src = e.target.result;
	  	}
	  }
	</script>

</body>
</html>

<div>
	<!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->
</div>
