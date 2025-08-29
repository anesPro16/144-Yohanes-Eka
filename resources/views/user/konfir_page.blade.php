@extends('layouts.app')
@section('title', 'Form Pembayaran')
@section('content')

<main class="main user-top">

	<section class="section mt-5">
		<div class="row jcc">

			<div class="col-lg-6">

				<div class="card">
					<div class="card-body">
						<h5 class="card-title text-center utama">Form Konfirmasi Pembayaran</h5>
						<p class="text-center small">Masukkan Data untuk Konfirmasi Pembayaran</p>
						<!-- Floating Labels Form -->
						<form class="row g-3 needs-validation" novalidate action="{{ route('konfirmasi', $pembayaran['id']) }} " enctype="multipart/form-data" method="POST">
							@csrf
							@method('PUT')

							<div class="col-md-6">
								<div class="form-floating">
									<input type="text" class="form-control" name="nama" id="floatingName" spellcheck="false" value="{{ session()->get('nama') }}" readonly>
									<label for="floatingName">Nama</label>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-floating">
									<input type="email" class="form-control" name="email" id="floatingEmail" placeholder="Masukkan Email" spellcheck="false" value="{{ session()->get('email') }}" readonly>
									<label for="floatingEmail"> Email</label>
								</div>
							</div>
							
								<div class="form-floating mb-1">
									<input type="hidden" name="id" value="{{ $pembayaran['id'] }} ">
									<input type="file" class="form-control" name="image" id="floatingName" required>
									<label for="floatingName">Bukti Bayar</label>
									<div class="invalid-feedback">Tolong masukkan bukti gambarmu!</div>
									{{-- <label for="img">Image</label> --}}
									{{-- <input type="file" name="img" id="img"> --}}
									@if ($errors->any())
										@foreach ($errors->all() as $error)
											<p class="err">{{ $error }} </p>
										@endforeach
									@endif
								</div>
								
								<div class="text-center">
									<button type="submit" class="tom tom-buy w-100">Konfirmasi Pembayaran</button>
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
