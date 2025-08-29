<html>
<head>
	<title>@yield('title') </title>
	<style>
		.err{color: #f00;}
		.message{color: #0f0}
	</style>

	<!-- Vendor CSS Files -->
	<link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
	{{-- 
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
	<header id="header" class="header fixed-top d-flex align-items-center">

		<div class="d-flex align-items-center justify-content-between">
			<a href="index.html" class="logo d-flex align-items-center">
				<img src="{{asset('assets/img/logo.png')}}" alt="">
				<span class="d-flex d-lg-block">Sikopam</span>
			</a>
			<i class="bi bi-list toggle-sidebar-btn"></i>
		</div><!-- End Logo -->

		{{-- <div class="search-bar mt-3">
			<form class="search-form d-flex align-items-center" method="POST" action="#">
				<input type="search" name="query" placeholder="Search" title="Enter search keyword">
				<button type="submit" title="Search"><i class="bi bi-search"></i></button>
			</form>
		</div> --}}
		<!-- End Search Bar -->

		<nav class="header-nav ms-auto">
			<ul class="d-flex align-items-center">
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

				<li class="nav-item dropdown pe-3">

					<a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
						{{-- <img src="{{asset('img/' . session()->get('foto') )}}" alt="Profile" class="rounded-circle"> --}}
						<span class="d-none d-md-block dropdown-toggle ps-3">{{ session()->get('nama') }}</span>
				@endif
					</a><!-- End Profile Iamge Icon -->

					<ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">

						{{-- <li>
							<a class="dropdown-item d-flex align-items-center" href="users-profile.html">
								<i class="bi bi-person"></i>
								<span>My Profile</span>
							</a>
						</li>
						<li>
							<hr class="dropdown-divider">
						</li> --}}

						<li>
							<a class="dropdown-item d-flex align-items-center" href="{{ route('auth.logout') }}">
								<i class="bi bi-box-arrow-right"></i>
								<span>Sign Out</span>
							</a>
						</li>

					</ul><!-- End Profile Dropdown Items -->
				</li><!-- End Profile Nav -->

			</ul>
		</nav><!-- End Icons Navigation -->

	</header><!-- End Header -->

	  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="{{route('admin')}}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-heading">Transaksi</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{route('adminSimpan')}}">
          {{-- <i class="ri ri-bank-line"></i> --}}
          <i class="bi bi-bank"></i>
          <span>Simpanan</span>
        </a>
      </li><!-- End Simpanan Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{route('adminPinjam')}}">
          <i class="ri ri-hand-coin-line"></i>
          <span>Pinjaman</span>
        </a>
      </li><!-- End Pinjaman Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{route('adminBayar')}}">
          <i class="bx bx-dollar"></i>
          <span>Pembayaran</span>
        </a>
      </li><!-- End Pembayaran Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->

	@yield('content')

	<!-- ======= Footer ======= -->
	<footer id="footer" class="footer">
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
	<script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
	{{-- <script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
	<script src="{{asset('assets/vendor/chart.js/chart.umd.js')}}"></script>
	<script src="{{asset('assets/vendor/echarts/echarts.min.js')}}"></script>
	<script src="{{asset('assets/vendor/quill/quill.js')}}"></script>
	<script src="{{asset('assets/vendor/simple-datatables/simple-datatables.js')}}"></script>
	<script src="{{asset('assets/vendor/tinymce/tinymce.min.js')}}"></script> --}}
	<script src="{{asset('assets/vendor/php-email-form/validate.js')}}"></script>

	<!-- Template Main JS File -->
	<script src="{{asset('assets/js/main.js')}}"></script>

</body>
</html>

<div>
    <!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->
</div>
