<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Pinjaman;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
// use Carbon\Carbon;


class PinjamController extends Controller
{

	function _pinjam()
	{
		/*$date = Carbon::now();
		$date->addMonth();
		echo $date->format('Y-m-d');*/
		$id = session()->get('userId');
		$pinjam = DB::table('pinjaman')
		->join('pengguna', 'pinjaman.id_pengguna', '=', 'pengguna.id')
		->select('pinjaman.*', 'pengguna.nama')
		->where('id_pengguna', $id)->get();

		$diproses = DB::table('pinjaman')
		->where('status', 'Diproses')
		->where('id_pengguna', $id)
		->first();

		$disetujui = DB::table('pinjaman')
		->where('status', 'Disetujui')
		->where('id_pengguna', $id)
		->first();
		// var_dump($diproses->status); exit;
		$lunas = DB::table('pinjaman')->where('status', 'Lunas')->first();
		$metode = ['BCA', 'BRI', 'BNI', 'BII', 'Mandiri', 'DANA'];
		// $pinjam = $arrPin->toArray();
		// if ($pinjam->first() == null) {
		// 	return view('user.data_pinjam', ['pinjam' => $pinjam]);
		// }

		// var_dump($lunas);
		// exit();
		return view('user.dataPin', [
			'pinjam'    => $pinjam,
			'diproses'  => $diproses,
			'disetujui' => $disetujui,
			'lunas'     => $lunas,
			'metode'    => $metode,
		]);
		
	}
	public function getPinjam()
	{
		// $pinjam = Pinjaman::where('id_pengguna', $id);
		return $this->_pinjam();
	}
  public function pinjamPage()
  {
  	return view('user.pinjam');
  }

  public function pinjaman(Request $request)
  {
  	$payload = $request->all();
		$pinjaman = New Pinjaman();
		$pinjaman->id_pengguna   = $payload['id_pengguna'];
		$pinjaman->alasan_pinjam = $payload['alasan_pinjam'];
		$pinjaman->jumlah_pinjam = $payload['jumlah_pinjam'];
		$pinjaman->sisa_angsuran = $payload['jumlah_pinjam'];
		// $pinjaman->jatuh_tempo   = date('Y-m-d', strtotime('+1 month'));
		// $pinjaman->jatuh_tempo   = '0';
		$pinjaman->jangka_waktu  = $payload['jangka_waktu'];
		$pinjaman->status = 'Diproses';

		$pinjaman->save();

		return redirect()->route('dataPinjam')->with('message', 'Berhasil Mengajukan Pinjaman');
		// return $this->_pinjam()->with('message', 'Berhasil ');
  }

  public function pembayaranFail(Request $request)
  {
  	$payload = $request->all();
		return $this->_pinjam();
  }
  
}
