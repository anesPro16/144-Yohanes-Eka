@extends('layouts.app')
@section('title', 'Form Pinjaman')
@section('content')

<main class="main user-top">

	<section class="section mt-5">
		<div class="row jcc mx-0">

			<div class="col-lg-6">

				<div class="card">
					<div class="card-body">
						<h5 class="card-title text-center utama">Form Pinjaman</h5>
						<p class="text-center small">Masukkan Data untuk Pinjaman</p>
						<!-- Floating Labels Form -->
						<form class="row g-3 needs-validation" novalidate action="{{ route('pinjam.pinjaman') }} " method="POST">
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
									<label for="floatingEmail">Email</label>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-floating">
									<input type="alamat" class="form-control" name="alamat" id="floatingalamat" placeholder="Masukkan alamat" spellcheck="false" value="{{ session()->get('alamat') }}" readonly>
									<label for="floatingalamat">Alamat</label>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-floating">
									<input type="text" class="form-control" name="alasan_pinjam" id="floatingAlasan" placeholder="Alasan" value="{{ old('alasan_pinjam') }}" required>
									<label for="floatingAlasan">Alasan Pinjam</label>
									<div class="invalid-feedback">Tolong masukkan Alasan Meminjam!</div>
									@if ($errors->any())
										@foreach ($errors->all() as $error)
										<div class="err">{{$error}}!</div>
										@endforeach
									@endif
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="number" class="form-control" name="jumlah_pinjam" id="floatingCity" placeholder="Jumlah Pinjam" value="{{ old('jumlah_pinjam') }}" required>
										<label for="floatingCity">Jumlah Pinjam</label>
										<div class="invalid-feedback">Tolong masukkan Jumlah Pinjamanmu!</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-12">
									<div class="form-floating">
										<input type="number" class="form-control" name="jangka_waktu" id="floatingCity" placeholder="Jangka Waktu" value="{{ old('jangka_waktu') }}" required>
										<label for="floatingCity">Jangka Waktu <small>(bulan)</small></label>
										<div class="invalid-feedback">Tolong masukkan Jangka Waktumu!</div>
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
    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
</div>
