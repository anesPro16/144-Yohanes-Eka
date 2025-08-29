@extends('layouts.admin')
@section('title', 'List Users')
@section('content')

<main id="main" class="main">
	<a href="/" class="mx-2 mb-3">Home</a>
	@if (session()->get('isLogged'))
	<a href="{{ route('auth.logout') }} " class="mx-2">Logout </a>
	@endif
	<a href="{{ route('users.create') }}" class="mx-2">Create</a>

	@if (session()->get('message'))
	<p class="message">{{ session()->get('message') }}</p>
	@endif

	<table border="1" class="mt-2" cellpadding="4" cellspacing="0">
		<tr>
			<th>Id </th>
			<th>Name </th>
			<th>Email</th>
			<th>Action</th>
		</tr>
		@foreach($users as $user)
		<tr>
			<td>{{ $user['id'] }} </td>
			<td>{{ $user['nama'] }} </td>
			<td>{{ $user['email'] }} </td>
			
			<td>
				{{-- <a href="{{ route('users', $user['id']) }} ">Detail</a> --}}
				{{-- <a href="{{ route('users', $user['id']) }} ">Edit</a> --}}
				{{-- <a href="{{ route('users.destroy', $user['id']) }} ">Delete</a> --}}
				<form action="{{ route('users.destroy', $user['id']) }}" method="POST">
					@csrf
					@method('DELETE')
					<button type="submit">Delete</button>
				</form>
			</td>
		</tr>
		@endforeach
	</table>

</main>
@endsection