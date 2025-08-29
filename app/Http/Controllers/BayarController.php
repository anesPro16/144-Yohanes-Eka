<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Pembayaran;
use App\Models\Pinjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class BayarController extends Controller
{
	function getBayar()
	{
		/*$bayar = Pembayaran::all();
		$bayar = $bayar->toArray();*/
		$id = session()->get('userId');
		$bayar = DB::table('pinjaman')
		->join('pengguna', 'pinjaman.id_pengguna', '=', 'pengguna.id')
		->join('pembayaran', 'pembayaran.id_pinjaman', '=', 'pinjaman.id')
		->select('pembayaran.*', 'pengguna.nama', 'pinjaman.sisa_angsuran', 'pinjaman.jumlah_pinjam')
		/*->orderBy('pembayaran.id', 'desc')
		->limit('2')*/
		->where('pinjaman.id_pengguna', $id)->get();
		if ($bayar->first() == null) {
			return view('user.data_bayar', ['bayar' => $bayar]);
		}
		$notif = '';
		return view('user.data_bayar', [
			'bayar' => $bayar,
			'notif' => $notif,
		]);
	}

  public function bayarPage()
  {
  	return view('user.bayar');
  }

  public function pembayaran(Request $request)
  {
  	$payload = $request->all();
		$pembayaran = New Pembayaran();
  	$pinjaman = Pinjaman::find($payload['id_pinjaman']);
		$pinjam = DB::table('pinjaman')
		->select('pinjaman.id', 'pinjaman.sisa_angsuran')
		->where('id', $payload['id_pinjaman'])->first();
		$pembayaran->id_pinjaman   = $payload['id_pinjaman'];
		// $pembayaran->jumlah_pinjam   = $payload['id_pinjaman'];
		$pembayaran->jumlah_bayar  = $payload['jumlah_bayar'];
		if ($pembayaran-> jumlah_bayar > $pinjam->sisa_angsuran) {
			return redirect()->route('dataPinjam')->with('error', 'Jumlah bayar melebihi sisa angsuran!!');
			
		} else {
			/*var_dump($pinjaman->first());
			var_dump($pinjaman->sisa_angsuran); 
			var_dump($pembayaran->jumlah_bayar); 
			var_dump($payload['id_pinjaman']);
			exit;*/
			
			// $sisa = DB::table('pembayaran')->orderBy('id', 'desc')->limit('1')->first();
			$pembayaran->metode_bayar  = $payload['metode_bayar'];
			$pembayaran->status        = 'Belum bayar';
			$pembayaran->save();

			$pinjaman->sisa_angsuran = $pinjam->sisa_angsuran - $pembayaran->jumlah_bayar;
			// $pinjaman->sisa_angsuran   = $pembayaran->sisa_angsuran;
			$pinjaman->save();

			return redirect()->route('dataBayar')->with('message', 'Berhasil Melakukan pembayaran');
		}

  }

  public function konfirPage(Request $request, $id)
	{
		$pembayaran = Pembayaran::all()->find($id);
		if (!$pembayaran) {
			return 'Pembayaran tak ada';
		}

		return view('user.konfir_page', [
			// 'user' => $user->toArray(),
			'pembayaran' => $pembayaran,
		]);
	}

  public function konfirmasi(Request $request, $id)
  {
  	$payload = $request->validate([
  		'image' => ['file', 'extensions:png,jpg,jpeg'],
  	]);
  	// $payload = $request->all();
  	// $id = $payload['id'];
  	$konfirmasi = Pembayaran::find($id);

  	if ($request->hasFile('image')) {
			$image = $request->file('image');
			// $imageName = date('H:i:s') . '-' . $image->hashName();
			$imageName = $image->hashName();
			$image->move('img/', $imageName);
		} else {
				$imageName = 'profil.png';
		}
		$konfirmasi->bukti_bayar = $imageName;
		$konfirmasi->save();
		return redirect()->route('dataBayar')->with('message', 'Berhasil Melakukan konfirmasi pembayaran');
  }


  
}
