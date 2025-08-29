@extends('layouts.app')
@section('title', 'Data Pinjam')
@section('content')

<main class="main user-top mx-5">
	<h2>Data Pinjam</h2>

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

	@foreach ($pinjam as $p)
		<p>{{$p}} </p>
	@endforeach

</main>
@endsection