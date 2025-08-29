@extends('layouts.app')
@section('title', 'Data Pinjam')
@section('content')

<main class="main user-top mx-5">
	<h2>Data Pinjam</h2>
	
	{{-- @foreach ($pinjam as $key => $p)
	<?= var_dump($p->status)  ?>
	@endforeach --}}
	@if (session()->get('error'))
	<div class="alert alert-danger alert-dismissible fade show" role="alert">
		<i class="bi bi-exclamation-octagon me-1"></i>
		{{ session()->get('error') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
	@endif

	@if (session()->get('message'))
	<div class="alert alert-primary alert-dismissible fade show" role="alert">
		<i class="bi bi-star me-1"></i>
		{{ session()->get('message') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
	@endif

	@if ($pinjam->first() == null)
	<p>Data Kosong</p>
	<a href="{{ route('pinjamPage') }}" class="">Ajukan Pinjaman</a>
	
		{{-- @if($lunas->status == 'Lunas' && $lunas->status != 'Disetujui' && $lunas->status == 'Diproses') --}}
		
	@elseif($pinjam != null)
		@if($lunas->status == 'Lunas' &&  $disetujui == NULL && $diproses == NULL)
		<a href="{{ route('pinjamPage') }}" class="mx-2 mb-2 tom tom-buy">Pinjam Lagi</a>
		{{-- <p>Boleh Pinjam </p> --}}
		@endif

	<table class="table table-striped">
		<tr align="center">
			<th>No. </th>
			<th>Nama </th>
			<th>Alasan Pinjam</th>
			<th>Jumlah Pinjam</th>
			<th>Sisa Angsuran</th>
			<th>Waktu Pinjam</th>
			<th>Jangka Waktu</th>
			<th>Status</th>
			<th>Aksi</th>
		</tr>
		
		<?php $i=1; ?>
		@foreach($pinjam as $key => $p)
		<tr align="center">
			<td>{{ $i++ }} </td>
			<td align="left">{{ $p->nama }} </td>
			<td align="left">{{ $p->alasan_pinjam }} </td>
			<td align="right">Rp{{ number_format($p->jumlah_pinjam, 0, ',', '.') }} </td>
			<td hidden="" class="sisa"> {{ $p->sisa_angsuran }} </td>
			<td align="right" >Rp{{ number_format($p->sisa_angsuran, 0, ',', '.') }} </td>
			<td>{{ date('d-m-Y', strtotime($p->waktu_pinjam)) }} </td>
			<td>{{ $p->jangka_waktu }} </td>
			<td>{{ $p->status }} </td>
			<td>
				@if ($p->status == 'Diproses')
				<button class="btn btn-primary disabled p-1">Bayar</button>
				@elseif ($p->status == 'Lunas')
				<button class="tom tom-sar">Selesai</button>
				@else
				<button type="button" class="tom tom-buy" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@getbootstrap">Bayar</button>

				<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<h1 class="modal-title fs-5" id="exampleModalLabel">Form Pembayaran</h1>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
							</div>
							<div class="modal-body">
								<form class="row g-3 needs-validation" novalidate action="{{ route('pembayaran') }} " method="POST">
									@csrf
									<div class="form-floating mb-1">
										<input type="hidden" name="id_pinjaman" value="{{ $p->id }} ">
										<input type="hidden" name="jumlah_pinjam" value="{{ $p->jumlah_pinjam }} ">
										<input type="text" class="form-control" name="nama" id="floatingName" spellcheck="false" value="{{ session()->get('nama') }}" readonly>
										<label for="floatingName">Nama</label>
									</div>
									<div class="form-floating mb-1">
										<input type="email" class="form-control" name="email" id="floatingEmail" placeholder="Masukkan Email" spellcheck="false" value="{{ session()->get('email') }}" readonly>
										<label for="floatingEmail">Your Email</label>
									</div>
									<div class="form-floating mb-1">
										<input type="number" class="form-control" name="jumlah_bayar" id="floatingBayar" placeholder="Jumlah Bayar" value="{{ old('jumlah_bayar') }}" required>
										<label for="floatingBayar">Jumlah Bayar</label>
										<div class="invalid-feedback">Tolong masukkan Jumlah Pembayaranmu!</div>
									</div>
									<div class="form-floating mb-1">
										<select name="metode_bayar" id="metode" class="form-control" required>
											<option value="">Pilih Metode</option>
											@foreach ($metode as $m)
											<option value="{{$m}}">{{$m}}</option>
											@endforeach
										</select>
										<label for="metode">Metode Bayar</label>
										<div class="invalid-feedback">Tolong masukkan Metode Pembayaranmu!</div>
									</div>
									<div class="text-center">
										<button type="submit" class="tom tom-buy w-100 bayar">Bayar</button>
									</div>
								</form>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
							</div>
						</div>
					</div>
				</div>

				@endif
			</td>
		</tr>
		@endforeach
		@elseif ($diproses == NULL && $disetujui == NULL)
		{{-- @elseif ($diproses == 'Diproses' && $diproses != 'Lunas') --}}


		@else
		<p></p>
		@endif
		{{-- <a href="{{ route('pinjamPage') }}" class="mx-2 tom tom-buy">Pinjam Lagi</a> --}}
		{{-- okk --}}
	</table>
	{{-- @endif --}}

</main>
@endsection