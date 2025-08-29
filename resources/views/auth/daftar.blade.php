@extends('layouts.header')
@section('title', 'Form Daftar')
@section('content')

<main class="main mt-4">

	<section class="section">
		<div class="row jcc mx-0">

			<div class="col-lg-6">
				<div class="d-flex justify-content-center py-4">
					<a href="/" class="logo d-flex align-items-center w-auto">
						{{-- <img src="assets/img/logo.png" alt=""> --}}
						<span class="d-none d-lg-block">Sikopam</span>
					</a>
				</div><!-- End Logo -->

				<div class="card">
					<div class="card-body">
						<h5 class="card-title text-center utama">Form Daftar</h5>
						<p class="text-center small">Masukkan Data dirimu untuk daftar akun</p>
						<!-- Floating Labels Form -->
						<form class="row g-3 needs-validation" enctype="multipart/form-data" novalidate action="{{ route('auth.store') }} " method="POST">
							@csrf
							<div class="col-md-6">
								<div class="form-floating">
									<input type="text" class="form-control" name="nama" id="floatingName" placeholder="Masukkan Nama" spellcheck="false" value="{{ old('nama') }}" required>
									<label for="floatingName">Nama</label>
									<div class="invalid-feedback">Tolong masukkan Namamu!</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-floating">
									<input type="email" class="form-control" name="email" id="floatingEmail" placeholder="Masukkan Email" spellcheck="false" value="{{ old('email') }}" required>
									<label for="floatingEmail">Your Email</label>
									<div class="invalid-feedback">Tolong masukkan Emailmu!</div>
									@if ($errors->any())
									@foreach ($errors->all() as $error)
									<div class="err">{{$error}}!</div>
									@endforeach
									@endif
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-floating">
									<input type="password" class="form-control" name="password" id="floatingPassword" placeholder="Password" required>
									<label for="floatingPassword">Password</label>
									<div class="invalid-feedback">Tolong masukkan Passwordmu!</div>
									@if ($errors->any())
									@foreach ($errors->all() as $error)
									<div class="err">{{$error}}!</div>
									@endforeach
									@endif
								</div>
							</div>
							<div class="col-6">
								<div class="form-floating">
									<textarea class="form-control" placeholder="Address" name="alamat" id="floatingTextarea" spellcheck="false" required style="height: 51px;"></textarea>
									<label for="floatingTextarea">Alamat</label>
									<div class="invalid-feedback">Tolong masukkan Alamatmu!</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="number" class="form-control" name="no_telepon" id="floatingCity" placeholder="No.Telepon" spellcheck="false" value="{{ old('no_telepon') }}" required>
										<label for="floatingCity">No.Telepon</label>
										<div class="invalid-feedback">Tolong masukkan No.Teleponmu!</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="text" class="form-control" name="pekerjaan" id="floatingJobs" placeholder="Pekerjaan" spellcheck="false" value="{{ old('pekerjaan') }}" required>
										<label for="floatingJobs">Pekerjaan</label>
										<div class="invalid-feedback">Tolong masukkan Pekerjaanmu!</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="number" class="form-control" name="gaji" id="floatingGaji" placeholder="Gaji" spellcheck="false" value="{{ old('gaji') }}" required>
										<label for="floatingGaji">Gaji</label>
										<div class="invalid-feedback">Tolong masukkan Gajimu!</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="number" class="form-control" name="no_rekening" id="floatingNorek" placeholder="No.Rekening" spellcheck="false" value="{{ old('no_rekening') }}" required>
										<label for="floatingNorek">No.Rekening</label>
										<div class="invalid-feedback">Tolong masukkan No.Rekeningmu!</div>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="file" class="form-control" name="foto_ktp" id="floatingKtp" placeholder="Ktp" spellcheck="false" value="{{ old('foto_ktp') }}" required>
										<label for="floatingKtp">Foto KTP</label>
										<div class="invalid-feedback">Tolong masukkan Foto KTPmu!</div>
									</div>
								</div>
							</div>
							<div class="col-12">
								<div class="form-check">
									<input class="form-check-input" name="terms" type="checkbox" value="" id="acceptTerms" required>
									<label class="form-check-label" for="acceptTerms">I agree and accept the <a href="#">terms and conditions</a></label>
									<div class="invalid-feedback">Harap diceklis sebelum daftar!</div>
								</div>
							</div>

							<div class="text-center">
								<button type="submit" class="tom tom-buy w-100">Daftar</button>
							</div>

							<div class="col-12">
								<p class="small mb-0 text-center">Sudah punya akun? <a href="{{ route('auth.login') }}">Log in</a></p>
							</div>
						</form><!-- End floating Labels Form -->

					</div>
				</div>

			</div>
		</div>
	</section>

</main><!-- End #main -->

@endsection
<div>
	<!-- Nothing worth having comes easy. - Theodore Roosevelt -->
</div>
