@extends('layouts.header')
@section('title', 'Form Login')
@section('content')

<main>
	<div class="container">

		<section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-6 col-md-6 d-flex flex-column align-items-center justify-content-center">

						<div class="d-flex justify-content-center py-4">
							<a href="/" class="logo d-flex align-items-center w-auto">
								{{-- <img src="assets/img/logo.png" alt=""> --}}
								<span class="d-none d-lg-block">Sikopam</span>
							</a>
						</div><!-- End Logo -->

						<div class="card mb-3">

							<div class="card-body">

								@if (session()->get('error'))
								<div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
									<i class="bi bi-exclamation-octagon me-1"></i>
									{{ session()->get('error') }}
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								</div>
								@endif

								@if (session()->get('message'))
								<div class="alert alert-primary alert-dismissible fade show mt-2" role="alert">
									<i class="bi bi-star me-1"></i>
									{{ session()->get('message') }}
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								</div>
								@endif

								<div class="pt-4 pb-2">
									<h5 class="card-title text-center pb-0 fs-4">Form Login</h5>
									<p class="text-center small">Harap masukkan Email & Password untuk login</p>
								</div>

								{{-- <form class="row g-3 needs-validation" novalidate> --}}
									<form class="row g-3 needs-validation" novalidate action="{{ route('auth.login') }} " method="POST">
										@csrf
										<div class="col-12">
											<label for="yourEmail" class="form-label">Email</label>
											<div class="input-group has-validation">
												<span class="input-group-text" id="inputGroupPrepend">@</span>
												<input type="text" name="email" class="form-control" id="yourEmail" required>
												<div class="invalid-feedback">Tolong masukkan Emailmu!</div>
											</div>
										</div>

										<div class="col-12">
											<label for="yourPassword" class="form-label">Password</label>
											<input type="password" name="password" class="form-control" id="yourPassword" required>
											<div class="invalid-feedback">Tolong masukkan Passwordmu!</div>
										</div>

										<div class="col-12">
											<div class="form-check">
												<input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
												<label class="form-check-label" for="rememberMe">Ingat Saya</label>
											</div>
										</div>
										
										<div class="col-12">
											<button class="tom tom-buy w-100" type="submit">Login</button>
										</div>
										<div class="col-12">
											<p class="small mb-0">Belum punya akun? <a href="{{ route('auth.registerPage') }}">Buat akun</a></p>
										</div>
									</form>

								</div>
							</div>

						</div>
					</div>
				</div>

			</section>

		</div>
	</main><!-- End #main -->

	<div>
		<!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->
	</div>
