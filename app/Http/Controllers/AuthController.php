<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate([
            'nama_pengguna' => 'required',
            'password' => 'required'
        ]);

        if (!Auth::attempt([
            'nama_pengguna' => $data['nama_pengguna'],
            'password' => $data['password']
        ])) {
            return back()
                ->withErrors('Nama pengguna atau kata sandi salah.')
                ->onlyInput('nama_pengguna');
        }

        $r->session()->regenerate();
        $peran = $r->user()->peran;

        if ($peran === 'marketing') {
            return redirect()->route('dashboard');
        }

        if ($peran === 'ppic') {
            return redirect()->route('ppic.dashboard');
        }

        if ($peran === 'kepala_bagian') {
            return redirect()->route('produksi.dashboard');
        }

        Auth::logout();
        return redirect()->route('login')
            ->withErrors('Role pengguna tidak dikenali.');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}