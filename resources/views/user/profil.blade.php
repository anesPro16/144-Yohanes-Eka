@extends('layouts.app')

@section('title', 'Profilku')
@section('content')

@if ($errors->any())
@foreach ($errors->all() as $error)
<p class="err">{{ $error }} </p>
@endforeach
@endif

@if (session()->get('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
	<i class="bi bi-exclamation-octagon me-1"></i>
	{{ session()->get('error') }}
	<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<a href="/">Home</a>

@if (session()->get('message'))
<div class="alert alert-primary alert-dismissible fade show" role="alert">
	<i class="bi bi-star me-1"></i>
	{{ session()->get('message') }}
	<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<main id="main" class="main">

	<div class="pagetitle">
		<h1>Profile</h1>
		<nav>
			<ol class="breadcrumb">
				{{-- <li class="breadcrumb-item"><a href="/">Home</a></li> --}}
				<li class="breadcrumb-item">Users</li>
				<li class="breadcrumb-item active">Profile</li>
			</ol>
		</nav>
	</div><!-- End Page Title -->

	<section class="section profile">
		<div class="row">
			{{-- <div class="col-xl-4">

				<div class="card">
					<div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

						<img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
						<h2>{{ $user->nama }}</h2>
						<h3>{{ $user->pekerjaan }}</h3>
						<div class="social-links mt-2">
							<a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
							<a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
							<a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
							<a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
						</div>
					</div>
				</div>

			</div> --}}

			<div class="col-xl-8">

				<div class="card">
					<div class="card-body pt-3">
						<!-- Bordered Tabs -->
						<ul class="nav nav-tabs nav-tabs-bordered">

							<li class="nav-item">
								<button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Profil</button>
							</li>

							<li class="nav-item">
								<button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profil</button>
							</li>

						</ul>
						<div class="tab-content pt-2">

							<div class="tab-pane fade show active profile-overview" id="profile-overview">

								<h5 class="card-title">Detail Profil </h5>

								<div class="row">
									<div class="col-lg-3 col-md-4 label ">Nama</div>
									<div class="col-lg-9 col-md-8">{{$user->nama}}</div>
								</div>
								
								<div class="row">
									<div class="col-lg-3 col-md-4 label">Email</div>
									<div class="col-lg-9 col-md-8">{{$user->email}} </div>
								</div>

								<div class="row">
									<div class="col-lg-3 col-md-4 label">Alamat</div>
									<div class="col-lg-9 col-md-8">{{$user->alamat}} </div>
								</div>

								<div class="row">
									<div class="col-lg-3 col-md-4 label">No. Telepon</div>
									<div class="col-lg-9 col-md-8">(+62) 8{{$user->no_telepon}} </div>
								</div>

								<div class="row">
									<div class="col-lg-3 col-md-4 label">Pekerjaan</div>
									<div class="col-lg-9 col-md-8">{{$user->pekerjaan}} </div>
								</div>
								<div class="row">
									<div class="col-lg-3 col-md-4 label">No. Rekening</div>
									<div class="col-lg-9 col-md-8">{{$user->no_rekening}}</div>
								</div>
								<div class="row">
									<div class="col-lg-3 col-md-4 label">Jumlah Simpanan</div>
									<div class="col-lg-9 col-md-8">Rp{{ number_format($saldo_simpan, 0, ',', '.') }}</div>
								</div>

							</div>

							<div class="tab-pane fade profile-edit pt-3" id="profile-edit">

								<!-- Profile Edit Form -->
								<form action="{{ route('userUpdate', $user->id) }} " method="POST" enctype="multipart/form-data">
									@csrf
									@method('PUT')
									<div class="row mb-3">
										<label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Foto Profil</label>
										<div class="col-md-8 col-lg-9">
											<img src="{{ asset('img/' . $user->foto) }}" class="img-thumbnail" alt="Profile">
											<div class="custom-file pt-3">
												<input type="file" name="image" id="floatingFoto" class="form-control w-75" value="{{$user->foto}}" onchange="previewImg()">
												<label for="floatingFoto" class="custom-file-label mx-3" hidden>
													Pilih File
												</label>
											</div>
										</div>
									</div>

									<div class="row mb-3">
										<label for="fullName" class="col-md-4 col-lg-3 col-form-label">Nama</label>
										<div class="col-md-8 col-lg-9">
											<input name="nama" type="text" class="form-control" id="fullName" required value="{{$user->nama}}">
										</div>
									</div>

									<div class="row mb-3">
										<label for="alamat" class="col-md-4 col-lg-3 col-form-label">Alamat</label>
										<div class="col-md-8 col-lg-9">
											<input name="alamat" type="text" class="form-control" id="alamat" required value="{{$user->alamat}}">
										</div>
									</div>

									<div class="row mb-3">
										<label for="no_telepon" class="col-md-4 col-lg-3 col-form-label">No. Telepon</label>
										<div class="col-md-8 col-lg-9">
											<input name="no_telepon" type="number" class="form-control" id="no_telepon" required value="{{$user->no_telepon}}">
										</div>
									</div>

									<div class="row mb-3">
										<label for="pekerjaan" class="col-md-4 col-lg-3 col-form-label">Pekerjaan</label>
										<div class="col-md-8 col-lg-9">
											<input name="pekerjaan" type="text" class="form-control" id="pekerjaan" required value="{{$user->pekerjaan}}">
										</div>
									</div>

									<div class="row mb-3">
										<label for="no_rekening" class="col-md-4 col-lg-3 col-form-label">No. Rekening</label>
										<div class="col-md-8 col-lg-9">
											<input name="no_rekening" type="number" class="form-control" id="no_rekening" required value="{{$user->no_rekening}}">
										</div>
									</div>

									<div class="text-center">
										<button type="submit" class="tom tom-buy w-50">Ubah</button>
									</div>
								</form><!-- End Profile Edit Form -->

							</div>

						</div><!-- End Bordered Tabs -->

					</div>
				</div>

			</div>
		</div>
	</section>

</main><!-- End #main -->

@endsection

<div>
	<!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->
</div>
