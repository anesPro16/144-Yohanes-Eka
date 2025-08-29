<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Pembayaran;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AdminController extends Controller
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

	function _persen($var, $table, $field)
	{
		$var = DB::table($table)
		->orderBy('id', 'desc')
		->select($field)
		->limit('1')
		->first();
		return $var->$field;
	}

	function getUsers()
	{
		$users = Pengguna::all();
		$users = $users->toArray();
		$notif = '';
		$pengguna   = DB::table('pengguna')->count('id');
		$simpanan   = DB::table('simpanan')->sum('jumlah_simpan');
		$pinjaman   = DB::table('pinjaman')->sum('jumlah_pinjam');
		$pinjaman   = DB::table('pinjaman')->sum('jumlah_pinjam');
		$pembayaran = DB::table('pembayaran')->sum('jumlah_bayar');
		$lunasPi    = DB::table('pinjaman')->where('status', 'Lunas')->count('status');
		// $lunasPi   = DB::select("SELECT COUNT(status) FROM pinjaman WHERE status='Lunas' ");

		// var_dump($lunasPi); exit;
		$sPinjam = $pinjaman - $this->_persen('$piLast', 'pinjaman', 'jumlah_pinjam');
		$sBayar  = $pembayaran - $this->_persen('$peLast', 'pembayaran', 'jumlah_bayar');
		$usLast  = ($pengguna-($pengguna-1))/($pengguna-1)*100;
		$deLast  = ((($pinjaman-$pembayaran)-($sPinjam-$sBayar))/($sPinjam-$sBayar))*100;
		$lunasPer = ($lunasPi-($lunasPi-1))*100/$lunasPi;
		$siLast  = $this->_persen('$siLast', 'simpanan', 'jumlah_simpan');
		$piLast  = $this->_persen('$piLast', 'pinjaman', 'jumlah_pinjam');
		$peLast  = $this->_persen('$peLast', 'pembayaran', 'jumlah_bayar');
		$siPer = ($simpanan-($simpanan-$siLast))/($simpanan-$siLast)*100;
		$piPer = ($pinjaman-($pinjaman-$piLast))/($pinjaman-$piLast)*100;
		$pePer = ($pembayaran-($pembayaran-$peLast))/($pembayaran-$peLast)*100;
		// var_dump($siPer);
		return view('admin.admin', [
			'users'      => $users,
			'notif'      => $notif,
			'pengguna'   => $pengguna,
			'simpanan'   => $simpanan,
			'pinjaman'   => $pinjaman,
			'pembayaran' => $pembayaran,
			'lunasPi'    => $lunasPi,
			'usLast'     => $usLast,
			'siPer'      => $siPer,
			'piPer'      => $piPer,
			'pePer'      => $pePer,
			'lunasPer'   => $lunasPer,
			'deLast'     => $deLast,
		]);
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

	public function adminSimpan()
	{
		/*$simpan = Simpanan::all();
		$simpan = $simpan->toArray();
		return view('admin.simpan', ['simpan' => $simpan]);*/

		$id = session()->get('userId');
		$simpan = DB::table('simpanan')
		->join('pengguna', 'simpanan.id_pengguna', '=', 'pengguna.id')
		// ->join('pembayaran', 'pembayaran.id_simpanan', '=', 'simpanan.id')
		// ->select('simpanan.*', 'pengguna.nama', 'pembayaran.sisa_angsuran')->get();
		->select('simpanan.*', 'pengguna.nama')->get();
		/*->orderBy('pembayaran.id', 'desc')
		->limit('1')
		->where('id_pengguna', $id)->get();*/
		if ($simpan == false) {
			return view('admin.simpan', ['simpan' => $simpan]);
		}
		return view('admin.simpan', ['simpan' => $simpan]);
	}

	public function adminPinjam()
	{
		/*$pinjam = Pinjaman::all();
		$pinjam = $pinjam->toArray();
		return view('admin.pinjam', ['pinjam' => $pinjam]);*/
		$id = session()->get('userId');
		$pinjam = DB::table('pinjaman')
		->join('pengguna', 'pinjaman.id_pengguna', '=', 'pengguna.id')
		// ->join('pembayaran', 'pembayaran.id_pinjaman', '=', 'pinjaman.id')
		// ->select('pinjaman.*', 'pengguna.nama', 'pembayaran.sisa_angsuran')->get();
		->select('pinjaman.*', 'pengguna.nama')->get();
		/*->orderBy('pembayaran.id', 'desc')
		->limit('1')
		->where('id_pengguna', $id)->get();*/
		if ($pinjam == false) {
			return view('admin.pinjam', ['pinjam' => $pinjam]);
		}
		return view('admin.pinjam', ['pinjam' => $pinjam]);
	}

	public function adminBayar()
	{
		/*$bayar = Pembayaran::all();
		$bayar = $bayar->toArray();*/
		$bayar = DB::table('pinjaman')
		->join('pengguna', 'pinjaman.id_pengguna', '=', 'pengguna.id')
		->join('pembayaran', 'pembayaran.id_pinjaman', '=', 'pinjaman.id')
		->select('pembayaran.*', 'pengguna.nama', 'pinjaman.sisa_angsuran', 'pinjaman.jumlah_pinjam')->get();
		if ($bayar->first() == null) {
			return view('user.data_bayar', ['bayar' => $bayar]);
		}
		return view('admin.bayar', ['bayar' => $bayar]);
	}

	public function adminAcc(Request $request)
	{
		$payload = $request->all();
		$pinjam = New Pinjaman();
		$data['status'] = 'Disetujui';
		$data['jatuh_tempo']   = date('Y-m-d', strtotime('+1 month'));
		DB::table('pinjaman')->where('id', $payload['id'])->update($data);
		return redirect()->route('adminPinjam')->with('message', 'Berhasil Menyetujui Pinjam');
	}

	public function adminAccLunas(Request $request)
	{
		$payload = $request->all();
		$pinjam = New Pinjaman();
		$data['status'] = 'Lunas';
		DB::table('pinjaman')->where('id', $payload['id'])->update($data);
		return redirect()->route('adminPinjam')->with('message', 'Berhasil Mengkonfirmasi Pelunasan pinjaman');
	}

	public function adminKonfir(Request $request)
	{
		$payload = $request->all();
		$bayar = New Pembayaran();
		$data['status'] = 'Lunas';
		DB::table('Pembayaran')->where('id', $payload['id'])->update($data);
		return redirect()->route('adminBayar')->with('message', 'Berhasil Mengkonfirmasi Pembayaran');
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
			'user' => $user,
		]);
	}

	public function update(Request $request, $id)
	{
		$payload = $request->validate([
			'name'  => ['required', 'min:3'],
			'email' => ['required', 'email'],
			'image' => ['file', 'extensions:png,jpg,jpeg'],
  	]);

		$user = User::find($id);
		if (!$user) {
			return 'User not found';
		}

		if ($request->hasFile('image')) {
			$image = $request->file('image');
			$imageName = time() . '-' . $image->hashName();

			if (file_exists(public_path('img/' . $user->image)) && $user->image != 'profil.png') {
				unlink(public_path('img/' . $user->image));
			}

			$user->image = $imageName;
			$image->move('img/', $imageName);
		}

		$user->name = $payload['name'];
		$user->email = $payload['email'];
		$user->save();

		return redirect()->route('users', [
		]);
	}

	public function destroy(Request $request, $id)
	{
		$user= Pengguna::find($id);
		if (!$user) {
			return 'User not found';
		}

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
