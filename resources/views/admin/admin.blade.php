@extends('layouts.admin')
@section('title', 'Halaman Admin')
@section('content')

<main id="main" class="main">
	<h2>Halaman Admin</h2>

	@if (session()->get('message'))
	<div class="alert alert-primary alert-dismissible fade show" role="alert">
		<i class="bi bi-star me-1"></i>
		{{ session()->get('message') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
	@endif

	<section class="section dashboard">
		<div class="row">

			<!-- Left side columns -->
			<div class="col-lg-12">
				<div class="row">

					<!-- Sales Card -->
					<div class="col-xxl-4 col-md-4">
						<div class="card info-card sales-card">

							{{-- <div class="filter">
								<a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
								<ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
									<li class="dropdown-header text-start">
										<h6>Filter</h6>
									</li>

									<li><a class="dropdown-item" href="#">Today</a></li>
									<li><a class="dropdown-item" href="#">This Month</a></li>
									<li><a class="dropdown-item" href="#">This Year</a></li>
								</ul>
							</div> --}}

							<div class="card-body">
								<h5 class="card-title">Pengguna</span></h5>

								<div class="d-flex align-items-center">
									<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
										<a href="#user">
											<i class="bi bi-person"></i>
										</a>
									</div>
									<div class="ps-3">
										<h6>{{$pengguna}}</h6>
										<span class="text-muted small pt-2 ps-1">Bertambah</span>
										<span class="text-success small pt-1 fw-bold">{{(int)$usLast}}%</span> 

									</div>
								</div>
							</div>

						</div>
					</div><!-- End Sales Card -->

					<!-- Revenue Card -->
					<div class="col-xxl-4 col-md-4">
						<div class="card info-card revenue-card">

							<div class="card-body">
								<h5 class="card-title">Jumlah Simpanan</h5>

								<div class="d-flex align-items-center">
									<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
										<i class="bi bi-bank"></i>
										{{-- <i class="bi bi-currency-dollar"></i> --}}
									</div>
									<div class="ps-3">
										<h6>Rp.{{number_format($simpanan , 0, ',', '.')}}</h6>
										<span class="text-muted small pt-2 ps-1">Bertambah</span>
										<span class="text-success small pt-1 fw-bold">{{(int)$siPer}}%</span>

									</div>
								</div>
							</div>

						</div>
					</div><!-- End Revenue Card -->

					<!-- Revenue Card -->
					<div class="col-xxl-4 col-md-4">
						<div class="card info-card revenue-card">

							<div class="card-body">
								<h5 class="card-title">Jumlah Pinjaman</h5>

								<div class="d-flex align-items-center">
									<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
										<i class="ri ri-hand-coin-line"></i>
										{{-- <i class="bi bi-currency-dollar"></i> --}}
									</div>
									<div class="ps-3">
										<h6>Rp.{{number_format($pinjaman , 0, ',', '.')}}</h6>
										<span class="text-muted small pt-2 ps-1">Bertambah</span>
										<span class="text-success small pt-1 fw-bold">{{(int)$piPer}}%</span>

									</div>
								</div>
							</div>

						</div>
					</div><!-- End Revenue Card -->

					<!-- Revenue Card -->
					<div class="col-xxl-4 col-md-4">
						<div class="card info-card revenue-card">
							<div class="card-body">
								<h5 class="card-title">Jumlah Pembayaran</h5>

								<div class="d-flex align-items-center">
									<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
										<i class="bx bx-dollar"></i>
										{{-- <i class="bi bi-currency-dollar"></i> --}}
									</div>
									<div class="ps-3">
										<h6>Rp.{{number_format($pembayaran , 0, ',', '.')}}</h6>
										<span class="text-muted small pt-2 ps-1">Bertambah</span>
										<span class="text-success small pt-1 fw-bold">{{(int)$pePer}}%</span>
									</div>
								</div>
							</div>
						</div>
					</div><!-- End Revenue Card -->

					<!-- Revenue Card -->
					<div class="col-xxl-4 col-md-4">
						<div class="card info-card revenue-card">
							<div class="card-body">
								<h5 class="card-title">Jumlah Pinjaman Lunas</h5>

								<div class="d-flex align-items-center">
									<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
										{{-- <i class="bx bx-dollar"></i> --}}
										<i class="ri ri-checkbox-circle-line"></i>
									</div>
									<div class="ps-3">
										<h6>{{$lunasPi}}</h6>
										<span class="text-muted small pt-2 ps-1">Bertambah</span>
										<span class="text-success small pt-1 fw-bold">{{(int)$lunasPer}}%</span>
									</div>
								</div>
							</div>
						</div>
					</div><!-- End Revenue Card -->

					<div class="col-xxl-4 col-md-4">
						<div class="card info-card revenue-card">
							<div class="card-body">
								<h5 class="card-title">Defisit Pinjaman</h5>

								<div class="d-flex align-items-center">
									<div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
										{{-- <i class="bx bx-dollar"></i> --}}
										<i class="bi bi-currency-dollar"></i>
									</div>
									<div class="ps-3">
										<h6>Rp.{{number_format($pinjaman-$pembayaran , 0, ',', '.')}}</h6>
										<span class="text-muted small pt-2 ps-1">Bertambah</span>
										<span class="text-success small pt-1 fw-bold">{{(int)$deLast}}%</span>
									</div>
								</div>
							</div>
						</div>
					</div><!-- End Revenue Card -->

				</div>
			</div>
		</div>
	</section>

	<p id="user">Data Pengguna</p>
	<table class="table table-striped">
		<tr align="center">
			<th>No. </th>
			<th>Name </th>
			<th>Email</th>
			<th>Alamat</th>
			<th>Role</th>
			<th>Action</th>
		</tr>
		<?php $i=1 ?>
		@foreach($users as $user)
		<tr>
			<td align="center">{{ $i++ }} </td>
			<td>{{ $user['nama'] }} </td>
			<td>{{ $user['email'] }} </td>
			<td>{{ $user['alamat'] }} </td>
			<td align="center">{{ $user['role'] }} </td>
			
			<td  align="center">
				{{-- <a href="{{ route('users', $user['id']) }} ">Detail</a> --}}
				{{-- <a href="{{ route('users', $user['id']) }} ">Edit</a> --}}
				{{-- <a href="{{ route('users.destroy', $user['id']) }} ">Delete</a> --}}
				@if ($user['role'] == 1)
				<button class="tom tom-sar my-1" title="Admin">
					<i class="bi bi-person-check fs-5"></i>
				</button>
				@else

				<form class="my-0" action="{{ route('users.destroy', $user['id']) }}" method="POST">
					@csrf
					@method('DELETE')
					{{-- <button class="tom tom-buy" type="submit">Delete</button> --}}
					<button class="tom tom-buy my-1" type="submit" title="Hapus {{$user['nama']}} ">
						<i class="bx bx-trash fs-5"></i>
					</button>
				</form>
				@endif
			</td>
		</tr>
		@endforeach
	</table>

</main>
@endsection