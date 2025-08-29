@extends('layouts.app')
@section('title', 'Form Simpanan')
@section('content')

<main class="main user-top">

	<section class="section mt-5">
		<div class="row jcc">

			<div class="col-lg-6">

				<div class="card">
					<div class="card-body">
						<h5 class="card-title text-center utama">Form Simpanan</h5>
						<p class="text-center small">Masukkan Data untuk Simpanan</p>
						<!-- Floating Labels Form -->
						<form class="row g-3 needs-validation" novalidate action="{{ route('simpanan') }} " method="POST">
							@csrf

							<div class="col-md-12">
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
										<input type="number" class="form-control" name="no_rekening" id="floatingCity" placeholder="No.Rekening" value="{{ session()->get('no_rek') }}" readonly>
										<label for="floatingCity">No.Rekening</label>
									</div>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-floating">
									{{-- <input type="text" class="form-control" name="jenis_simpan" id="floatingJenis" placeholder="Jenis" required> --}}
									<select name="jenis_simpan" id="jenis" class="form-control" required>
										<option value="">Pilih Jenis Simpanan</option>
										@foreach ($simpanan as $s)
											<option value="{{$s}}">{{$s}}</option>
										@endforeach
									</select>
									<label for="jenis">Jenis Simpanan</label>
									<div class="invalid-feedback">Tolong masukkan Jenis Simpanan!</div>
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
										<input type="number" class="form-control" name="jumlah_simpan" id="floatingCity" placeholder="Jumlah Simpan" spellcheck="false" value="{{ old('jumlah_simpan') }}" required>
										<label for="floatingCity">Jumlah Simpan</label>
										<div class="invalid-feedback">Tolong masukkan Jumlah Simpananmu!</div>
									</div>
								</div>
							</div>

							<div class="text-center">
								<button type="submit" class="tom tom-buy w-100">Simpan</button>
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
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->
</div>
