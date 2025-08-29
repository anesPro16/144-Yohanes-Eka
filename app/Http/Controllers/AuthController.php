<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AuthController extends Controller
{
  private $userValidation;

  function __construct()
  {
    $this->userValidation = [
      'nama'        => 'required|min:3|max:15',
      'email'       => 'required|min:6|max:20|unique:pengguna',
      'password'    => 'required|min:8|max:15',
      'no_telepon'  => 'required|min:3|max:14|unique:pengguna',
      'alamat'      => 'required|min:5|max:35',
      'no_rekening' => 'required|min:5|max:18|unique:pengguna',
      // 'foto_ktp'    => 'required|file|extensions:png,jpg,jpeg',
    ];
  }

  public function loginPage()
  {
    return view('auth.login');
  }

  public function registerPage()
  {
    // return view('auth.register');
    return view('auth.daftar');
  }

  public function store(Request $request)
  {
    // $payload = $request->validate($this->userValidation);

    $payload = $request->all();
    if ($request->hasFile('foto_ktp')) {
      $image = $request->file('foto_ktp');
      $imageName = $image->hashName();
      $image->move('img/', $imageName);
    } else {
        $imageName = '';
    }

    $user = New Pengguna();
    $user->nama        = $payload['nama'];
    $user->email       = $payload['email'];
    $user->password    = Hash::make($payload['password']);
    $user->alamat      = $payload['alamat'];
    $user->no_telepon  = $payload['no_telepon'];
    $user->pekerjaan   = $payload['pekerjaan'];
    $user->gaji        = $payload['gaji'];
    $user->no_rekening = $payload['no_rekening'];
    $user->role        = 2; //ubah jadi "1" untuk akses admin
    $user->foto        = ($user->role == 1) ? 'admin.png' : 'user.jpg';
    $user->foto_ktp    = $imageName;
    /*var_dump($user);
    var_dump($imageName); exit;*/
    $user->save();

    return redirect()->route('auth.login')->with('message', 'Behasil Daftar Akun');
  }

  public function login(Request $request)
  {
    $user = Pengguna::where('email', $request->email)->first();

    if ($user == null) {
      return redirect()->back()->with('error', 'Pengguna Tak ada!!');
    }

    if (!Hash::check($request->password, $user->password)) {
      return redirect()->back()->with('error', 'Password salah!!');
    }

    $request->session()->regenerate();
    $request->session()->put('isLogged', true);
    $request->session()->put('userId', $user->id);
    $request->session()->put('nama', $user->nama);
    $request->session()->put('email', $user->email);
    $request->session()->put('alamat', $user->alamat);
    $request->session()->put('no_rek', $user->no_rekening);
    $request->session()->put('foto', $user->foto);

    if ($user->role == 1) {
      // admin
      $request->session()->put('role', 'admin');
      return redirect()->route('admin')->with('message', 'Admin Berhasil Login');
    } else {
      // user
      $request->session()->put('role', 'user');
      return redirect()->route('users')->with('message', 'Pengguna Berhasil Login');
    }
  }

  public function logout(Request $request)
  {
    session()->flush();

    return redirect()->route('auth.login')->with('message', 'Berhasil Logout');
  }
}
