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

	<nav class="navigation-3 clearfix fixed-top transparent" title="navigation-3" data-v-save-global="index.html,.navigation-3">

    <div id="top" class="navbar navbar-expand-md clearfix" data-bs-theme="dark">

      <div class="container">

        <div data-v-component-site>
          <a class="navbar-brand" href="/" data-v-url-params='{"host":"www.*.*"}'>
            <span class="visually-hidden">Logo</span>
            <img src="{{ asset('img/demo/logo-white2.png') }}" alt="Site logo" loading="lazy" class="logo-default" data-v-site-logo>
            <img src="{{ asset('img/demo/logo2.png') }}" alt="Site logo sticky" loading="lazy" class="logo-sticky" data-v-site-logo-sticky>
            <img src="{{ asset('img/demo/logo-white2.png') }}" alt="Site logo dark" loading="lazy" class="logo-default-dark" data-v-site-logo-dark width="60">
            <img src="img/demo/logo-white.png" alt="Site logo dark sticky" loading="lazy" class="logo-default-dark-sticky" data-v-site-logo-dark-sticky>
              Sikopam
          </a>
        </div>


        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbar" data-v-component-menu="header" data-v-slug="main-menu">
          <ul class="navbar-nav ms-auto" data-v-menu-items>
            <li class="nav-item dropdown position-static" data-v-menu-item data-v-class-if-has-dropdown="category.children > 0" data-v-class-if-position-static="category.has-text">

             <a class="nav-link active" href="#"  data-v-class-if-active="category.active" aria-expanded="false" data-v-menu-item-url>
              <p class="">
                Beranda
              </p>
            </a>
          </li>
          @if (!session()->get('nama'))
          
          <li class="nav-item dropdown" data-v-menu-item>
            <a class="nav-link" href="{{route('auth.login')}}" data-v-menu-item-url>
              <span data-v-menu-item-name>Login</span>
            </a>

          </li>
          <li class="nav-item" data-v-menu-item>
            <a class="nav-link" href="{{ route('auth.registerPage') }}" data-v-menu-item-url>
              <span data-v-menu-item-name>Daftar</span>
            </a>
          </li>
          
          @else
          
          <!-- End Search Icon-->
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

          <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-3">{{ session()->get('nama') }}</span>
            {{-- @endif --}}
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
          <!-- End Search Icon-->  
          @endif


          <li class="nav-toggle">
            <!-- User Login Info -->
            <div class="dropdown user-box nav-item">
              <a class="nav-link " href role="button" id="user-dropdown" data-bs-toggle="dropdown" aria-expanded="false" data-v-url="user/index">
                <!-- <img src="img/user.svg" loading="lazy" width="20" alt> -->
                <!-- <i class="la la-lg la-user"></i> -->
                <span class="visually-hidden">User</span>
              </a>

            </div>

          </li>
        </ul>
      </div>

    </div>

  </div>

</div>

</nav>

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
