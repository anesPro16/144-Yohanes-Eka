@extends('layouts.admin')
@section('title', 'Data Pinjam')
@section('content')

<main id="main" class="main">
	<h2>Data Pinjam</h2>

	@if (session()->get('message'))
	<p class="message">{{ session()->get('message') }}</p>
	@endif

	<table border="1" class="mt-2" cellpadding="4" cellspacing="0">
		<tr align="center">
			<th>No. </th>
			<th>Nama </th>
			<th>Alasan Pinjam</th>
			<th>Jumlah Pinjam</th>
			<th>Waktu Pinjam</th>
			<th>Jangka Waktu</th>
			<th>Status</th>
			<th>Aksi</th>
		</tr>
		<?php $i=1 ?>
		@foreach($pinjam as $key => $p)
		<tr>
			<td>{{ $i++ }} </td>
			<td>{{ session()->get('nama') }} </td>
			<td>{{ $p['alasan_pinjam'] }} </td>
			<td align="right">Rp{{ number_format($p['jumlah_pinjam'], 0, ',', '.') }} </td>
			<td>{{ $p['waktu_pinjam'] }} </td>
			<td align="center">{{ $p['jangka_waktu'] }} Bulan</td>
			<td>{{ $p['status'] }} </td>
			<td>
				@if ($p['status'] == 'Disetujui')
					<form action="{{ route('adminAccLunas') }}" method="POST">
					@csrf
					<input type="hidden" name="id"  value="{{ $p['id'] }}">
					<button type="submit" class="tom tom-buy mt-3">Konfirmasi Lunas</button>
				</form>
				@elseif ($p['status'] == 'Lunas')
					<button class="tom tom-sar">Selesai</button>
				@else					
				<form action="{{ route('adminAcc') }}" method="POST">
					@csrf
					<input type="hidden" name="id"  value="{{ $p['id'] }}">
					<button type="submit" class="tom tom-buy mt-3">Terima Ajuan</button>
				</form>
				@endif
			</td>
		</tr>
		@endforeach
	</table>

</main>
@endsection