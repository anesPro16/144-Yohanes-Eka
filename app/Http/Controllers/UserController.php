<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Simpanan;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class UserController extends Controller
{
	private $userValidation;

	function __construct()
	{
		$this->userValidation = [
			'nama'     => 'required|min:3|max:15',
			'email'    => 'required|min:8|max:20|unique:users',
			'password' => 'required|min:8|max:15',
		];
		
	}

	function getUsers()
	{
		/*$users = Pengguna::all();
		$users = $users->toArray();
		$notif = '';
		return view('user.pengguna', [
			'users' => $users,
			'notif' => $notif,
		]);*/
		return view('user.beranda');
	}

	public function detailUser($id)
	{
		$user = Pengguna::find($id);
		if (!$user) {
			return 'User not found';
		}
		$tasks = Task::all();
		$tasks = $tasks->toArray();

		return view('users.detail_user', [
			'user' => $user,
			'tasks' => $tasks,
		]);
	}

	public function create()
	{
		return view('users.create_user');
	}

	public function simpanPage()
	{
		$simpanan = ['Wajib', 'Sukarela', 'Hari raya'];
		return view('user.simpanan', [
			'simpanan' => $simpanan,
		]);
	}

	public function simpanan(Request $request)
	{

		$payload = $request->all();
		$simpanan = New Simpanan();
		$simpanan->id_pengguna   = $payload['id_pengguna'];
		$simpanan->jumlah_simpan = $payload['jumlah_simpan'];
		$simpanan->jenis_simpan  = $payload['jenis_simpan'];
		// $cekSaldo = DB::select("SELECT SUM(saldo) FROM simpanan WHERE id_pengguna = '$simpanan->id_pengguna' ");
		$cekSaldo = DB::table('simpanan')->where('id_pengguna', $simpanan->id_pengguna)->sum('saldo');
		if ($cekSaldo == 0 || $cekSaldo == null) {
			$simpanan->saldo = $payload['jumlah_simpan'];
		} else {
			$saldoDb = DB::table('simpanan')->where('id_pengguna', $simpanan->id_pengguna)->sum('jumlah_simpan');	
			$saldoInt = (int)$saldoDb;
			$simpanan->saldo = $payload['jumlah_simpan'] + $saldoInt;
		}
		
		$simpanan->save();

		return redirect()->route('users')->with('message', 'Berhasil Menyimpan Simpanan');
	}

	public function userProfil()
	{
		$id           = session()->get('userId');
		$user         = DB::table('pengguna')->where('id', $id)->first();
		$saldo_simpan = DB::table('simpanan')->where('id_pengguna', $id)->sum('jumlah_simpan');
		// var_dump($saldo_simpan); exit;
		return view('user.profil', [
			'user'         => $user,
			'saldo_simpan' => $saldo_simpan,
		]);
	}

	public function store(Request $request)
	{

		$payload = $request->validate($this->userValidation);

		if ($request->hasFile('image')) {
			$image = $request->file('image');
			$imageName = time() . '-' . $image->hashName();
			$image->move('img/', $imageName);
		} else {
				$imageName = 'profil.png';
		}

		$payload = $request->all();
		$user = New User();
		$user->name              = $payload['name'];
		$user->email             = $payload['email'];
		$user->email_verified_at = now();
		$user->password          = $payload['password'];
		$user->remember_token    = Str::random(10);
		$user->image             = $imageName;
		$user->save();

		return redirect()->route('users');
	}

	public function edit(Request $request, $id)
	{
		$user = User::all()->find($id);
		if (!$user) {
			return 'User not found';
		}

		return view('users.edit_user', [
			// 'user' => $user->toArray(),
			'user' => $user,
		]);
	}

	public function update(Request $request, $id)
	{
		/*$payload = $request->validate([
			'nama'  => ['required', 'min:3'],
			'email' => ['required', 'email'],
			'image' => ['file', 'extensions:png,jpg,jpeg'],
  	]);*/

		$user = Pengguna::find($id);
		if (!$user) {
			return 'User not found';
		}

		$payload = $request->all();

		if ($request->hasFile('image')) {
			$image = $request->file('image');
			$imageName = $image->hashName();
			// var_dump($imageName);

			if (file_exists(public_path('img/' . $user->foto)) && $user->foto != 'user.jpg') {
				unlink(public_path('img/' . $user->foto));
			}

			$user->foto = $imageName;
			$image->move('img/', $imageName);
		}
		/*var_dump($payload); exit;*/

		$user->nama = $payload['nama'];
		$user->alamat = $payload['alamat'];
		$user->no_telepon = $payload['no_telepon'];
		$user->pekerjaan = $payload['pekerjaan'];
		$user->no_rekening = $payload['no_rekening'];
		$user->save();

		return redirect()->route('userProfil');
	}

	public function destroy(Request $request, $id)
	{
		$user= Pengguna::find($id);
		if (!$user) {
			return 'User not found';
		}

		/*$user->delete();

		return 'Data has been deleted';*/

		if (file_exists(public_path('img/' . $user->image)) && $user->image != 'profil.png') {
				unlink(public_path('img/' . $user->image));	
		}

		User::destroy($id);

		$notif = 'Data has been deleted';
		return redirect()->route('users', [
			'notif' => $notif,
		]);
	}


}
