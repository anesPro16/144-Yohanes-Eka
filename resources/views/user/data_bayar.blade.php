@extends('layouts.app')
@section('title', 'Data Bayar')
@section('content')

<main class="main user-top mx-5">
	<h2>Data Bayar</h2>

	@if (session()->get('message'))
	<div class="alert alert-primary alert-dismissible fade show" role="alert">
		<i class="bi bi-star me-1"></i>
		{{ session()->get('message') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
	@endif

	@if ($bayar == false)
	{{-- <a href="{{ route('pinjamPage') }}" class="mx-2">Ajukan Pinjaman</a> --}}
	@else

	<table class="table table-striped">
		<tr align="center">
			<th>No. </th>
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
		{{-- <p> {{ var_dump($b->jumlah_bayar) }} </p>
		<p> {{ die() }} </p> --}}
		<tr align="center">
			<td>{{ $i++ }} </td>
			<td align="left">{{ session()->get('nama') }} </td>
			<td align="right">Rp{{ number_format($b->jumlah_bayar, 0, ',', '.') }} </td>
			<td align="right">Rp{{ number_format($b->sisa_angsuran, 0, ',', '.') }} </td>
			<td>{{ date('d-m-Y', strtotime($b->waktu_bayar)) }} </td>
			<td align="left">{{ $b->metode_bayar }} </td>
			<td>{{ $b->status }} </td>
			<td>
				@if ($b->bukti_bayar == null)
				<div class="ri-image-2-fill fs-1"></div>
				@else
				<img src="{{asset('img/' . $b->bukti_bayar) }}" alt="{{ $b->bukti_bayar }}" width="60">
				@endif
			</td>
			@if ($b->status == 'Diproses')
			@elseif ($b->status == 'Lunas')	
			<td>
				<button class="tom tom-sar">Selesai</button>
			</td>
			@else
			<td>
				<a class="tom tom-buy" href="{{ route('konfirmasi.bayar', $b->id) }} ">Konfirmasi</a>
			</td>
			@endif
		</tr>
		@endforeach
	</table>
	@endif

</main>
@endsection