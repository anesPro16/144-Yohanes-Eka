@extends('layouts.app')
@section('title', 'Form Pembayaran')
@section('content')

<main id="main" class="main mt-5">

	<section class="section mt-5">
		<div class="row jcc">

			<div class="col-lg-6">

				<div class="card">
					<div class="card-body">
						<h5 class="card-title text-center utama">Form Pembayaran</h5>
						<p class="text-center small">Masukkan Data untuk Pembayaran</p>
						<!-- Floating Labels Form -->
						<form class="row g-3 needs-validation" novalidate action="{{ route('pembayaran') }} " method="POST">
							@csrf

							<div class="col-md-6">
								<div class="form-floating">
									<input type="hidden" name="id_pengguna" value="{{ session()->get('userId') }}">
									<input type="text" class="form-control" name="nama" id="floatingName" spellcheck="false" value="{{ session()->get('nama') }}" readonly>
									<label for="floatingName">Nama</label>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-floating">
									<input type="email" class="form-control" name="email" id="floatingEmail" placeholder="Masukkan Email" spellcheck="false" value="{{ session()->get('email') }}" readonly>
									<label for="floatingEmail">Your Email</label>
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="number" class="form-control" name="jumlah_bayar" id="floatingCity" placeholder="Jumlah Bayar" value="{{ old('jumlah_bayar') }}" required>
										<label for="floatingCity">Jumlah Bayar</label>
										<div class="invalid-feedback">Tolong masukkan Jumlah Pembayaranmu!</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="text" class="form-control" name="metode_bayar" id="floatingCity" placeholder="Metode Bayar" value="{{ old('metode_bayar') }}" required>
										<label for="floatingCity">Metode Bayar</label>
										<div class="invalid-feedback">Tolong masukkan Metode bayar!</div>
									</div>
								</div>
							</div>

							<div class="text-center">
								<button type="submit" class="tom tom-buy w-100">Pinjam</button>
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
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
</div>
