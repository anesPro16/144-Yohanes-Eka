<html>
<head>
	<title>@yield('title') </title>
	<style>
		.err{color: #f00;}
		.message{color: #0f0}
	</style>

	<!-- Vendor CSS Files -->
	<link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
	<link href="{{asset('assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
	<link href="{{asset('assets/css/style.bundle.css')}}" rel="stylesheet">
	{{-- 
	<link href="{{asset('assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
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

	@yield('content')


	<!-- ======= Footer ======= -->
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
	<script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
	<script src="{{asset('assets/vendor/tinymce/tinymce.min.js')}}"></script> 
	{{-- <script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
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

</body>
</html>

<div>
    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
</div>
