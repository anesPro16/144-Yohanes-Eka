@extends('layouts.admin')
@section('title', 'Data Bayar')
@section('content')

<main id="main" class="main">
	<h2>Data Bayar</h2>

	@if (session()->get('message'))
	<div class="alert alert-primary alert-dismissible fade show" role="alert">
    <i class="bi bi-star me-1"></i>
		{{ session()->get('message') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
	@endif

	<table class="table table-striped">
		<tr align="center">
			<th>No.</th>
			<th>Nama </th>
			<th>Jumlah Bayar</th>
			<th>Sisa Angsuran</th>
			<th>Waktu Bayar</th>
			<th>Metode Bayar</th>
			<th>Status</th>
			<th>Bukti Bayar</th>
			<th>Aksi</th>
		</tr>
		<?php $i=1 ?>
		@foreach($bayar as $b)
		<tr align="center">
			<td>{{ $i++ }} </td>
			<td align="left">{{ $b->nama }} </td>
			<td align="right">Rp{{ number_format($b->jumlah_bayar, 0, ',', '.') }} </td>
			<td align="right">Rp{{ number_format($b->sisa_angsuran, 0, ',', '.') }} </td>
			<td>{{ date('d-m-Y', strtotime($b->waktu_bayar)) }} </td>
			<td>{{ $b->metode_bayar }} </td>
			<td>{{  $b->status }} </td>
			<td>
				@if ($b->bukti_bayar == null)
				<div class="ri-image-2-fill fs-1"></div>
				@else
				<img src="{{asset('img/' . $b->bukti_bayar) }}" alt="{{ $b->bukti_bayar }}" width="60">
				@endif
			</td>
			<td>
				@if ($b->status == 'Belum bayar')
				<form action="{{ route('adminKonfir') }}" class="m-0" method="POST">
					@csrf
					<input type="hidden" name="id"  value="{{ $b->id }}">
					<button type="submit" class="tom tom-buy">Konfirmasi</button>
				</form>
				@else
				<button class="tom tom-sar">Selesai</button>
			</td>
			@endif
		</tr>
		@endforeach
	</table>

</main>
@endsection