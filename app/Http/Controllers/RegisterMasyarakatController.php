<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Masyarakat;
use App\Notifications\NewMasyarakatRegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class RegisterMasyarakatController extends Controller
{
    public function create()
    {
        return view('auth.register-masyarakat');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik'               => 'required|digits:16|unique:masyarakat,nik',
            'nama_lengkap'      => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|min:8|confirmed',
            'tempat_lahir'      => 'required|string',
            'tanggal_lahir'     => 'required|date',
            'jenis_kelamin'     => 'required|in:L,P',
            'alamat'            => 'required|string',
            'rt'                => 'required|string|max:5',
            'rw'                => 'required|string|max:5',
            'kelurahan'         => 'required|string',
            'kecamatan'         => 'required|string',
            'no_hp'             => 'required|string|max:15',
            'status_pernikahan' => 'required|string',
            'profesi'           => 'required|string',
            'pendapatan'        => 'required|numeric|min:0',
            'jumlah_tanggungan' => 'required|integer|min:0',
            'status_rumah'      => 'required|string',
            'foto_ktp'          => 'required|image|max:2048',
        ]);

        // Simpan foto KTP
        $fotoPath = $request->file('foto_ktp')->store('ktp', 'public');

        // Buat user
        $user = User::create([
            'name'     => $request->nama_lengkap,
            'email'    => $request->email,
            'username' => $request->nik,
            'password' => Hash::make($request->password),
            'role'     => 'masyarakat',
            'status'   => 'pending',
        ]);
        if (! Role::where('name', 'masyarakat')->where('guard_name', 'web')->exists()) {
            Role::create(['name' => 'masyarakat', 'guard_name' => 'web']);
        }

        $user->assignRole('masyarakat');

        // Buat profil masyarakat
        $masyarakat = Masyarakat::create([
            'user_id'           => $user->id,
            'nik'               => $request->nik,
            'nama_lengkap'      => $request->nama_lengkap,
            'tempat_lahir'      => $request->tempat_lahir,
            'tanggal_lahir'     => $request->tanggal_lahir,
            'jenis_kelamin'     => $request->jenis_kelamin,
            'alamat'            => $request->alamat,
            'rt'                => $request->rt,
            'rw'                => $request->rw,
            'kelurahan'         => $request->kelurahan,
            'kecamatan'         => $request->kecamatan,
            'no_hp'             => $request->no_hp,
            'status_pernikahan' => $request->status_pernikahan,
            'profesi'           => $request->profesi,
            'pendapatan'        => $request->pendapatan,
            'jumlah_tanggungan' => $request->jumlah_tanggungan,
            'status_rumah'      => $request->status_rumah,
            'foto_ktp'          => $fotoPath,
        ]);

        $admins = User::where('role', 'admin')->where('status', 'aktif')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewMasyarakatRegistrationNotification($user, $masyarakat));
        }

        return redirect()->route('login')
            ->with('status', 'Pendaftaran berhasil! Akun Anda sedang ditinjau admin selama 1x24 jam. Silakan masuk kembali setelah verifikasi disetujui.');
    }
}
