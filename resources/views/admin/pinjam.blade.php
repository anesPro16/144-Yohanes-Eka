@extends('layouts.admin')
@section('title', 'Data Pinjam')
@section('content')

<main id="main" class="main">
	<h2>Data Pinjam</h2>

	@if (session()->get('message'))
	<div class="alert alert-primary alert-dismissible fade show" role="alert">
    <i class="bi bi-star me-1"></i>
		{{ session()->get('message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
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
		<?php $i=1 ?>
		@foreach($pinjam as $key => $p)
		<tr align="center">
			<td>{{ $i++ }} </td>
			<td align="left">{{ $p->nama }} </td>
			<td align="left">{{ $p->alasan_pinjam }} </td>
			<td align="right">Rp{{ number_format($p->jumlah_pinjam, 0, ',', '.') }} </td>
			<td align="right">Rp{{ number_format($p->sisa_angsuran, 0, ',', '.') }} </td>
			<td>{{ date('d-m-Y', strtotime($p->waktu_pinjam)) }} </td>
			<td align="right">{{ $p->jangka_waktu }} Bulan</td>
			<td>{{ $p->status }} </td>
			<td>
				@if ($p->status == 'Disetujui' && $p->sisa_angsuran == 0)
					<form action="{{ route('adminAccLunas') }}" class="m-0" method="POST">
					@csrf
					<input type="hidden" name="id"  value="{{ $p->id }}">
					<button type="submit" class="tom tom-buy">Konfirmasi</button>
				</form>
				@elseif ($p->status == 'Lunas')
					<button class="tom tom-sar">Selesai</button>
				@elseif ($p->status == 'Disetujui')
					<button class="btn btn-primary disabled p-1">Menunggu</button>
				@else					
				<form action="{{ route('adminAcc') }}" method="POST">
					@csrf
					<input type="hidden" name="id"  value="{{ $p->id }}">
					<button type="submit" class="tom tom-buy mt-3">Terima Ajuan</button>
				</form>
				@endif
			</td>
		</tr>
		@endforeach
	</table>

</main>
@endsection