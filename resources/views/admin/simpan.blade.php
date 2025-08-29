@extends('layouts.admin')
@section('title', 'Data Simpan')
@section('content')

<main id="main" class="main">
	<h2>Data Simpan</h2>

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
			<th>Jumlah simpan</th>
			<th>Jenis simpan</th>
			<th>Waktu simpan</th>
			<th>Saldo</th>
		</tr>
		<?php $i=1; ?>
		@foreach($simpan as $key => $p)
		{{-- <p>{{ var_dump($p->nama) }} </p>
		<p>{{ die() }} </p> --}}
		<tr>
			<td align="center">{{ $i++ }} </td>
			<td>{{ $p->nama }} </td>
			<td align="right">Rp{{ number_format($p->jumlah_simpan, 0, ',', '.') }} </td>
			<td>Simpanan {{ $p->jenis_simpan }} </td>
			<td align="center">{{ date('d-m-Y', strtotime($p->waktu_simpan)) }} </td>
			<td align="right">Rp{{ number_format($p->saldo, 0, ',', '.') }} </td>
		</tr>
		@endforeach
	</table>

</main>
@endsection