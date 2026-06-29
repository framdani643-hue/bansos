<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function edit()
    {
        /** @var User $user */
        $user       = Auth::user();
        $masyarakat = $user->masyarakat;
        return view('masyarakat.profil', compact('user', 'masyarakat'));
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user       = Auth::user();
        $masyarakat = $user->masyarakat;

        $request->validate([
            'nama_lengkap'      => 'required|string|max:255',
            'no_hp'             => 'required|string|max:15',
            'alamat'            => 'required|string',
            'rt'                => 'required|string|max:5',
            'rw'                => 'required|string|max:5',
            'kelurahan'         => 'required|string',
            'kecamatan'         => 'required|string',
            'profesi'           => 'required|string',
            'pendapatan'        => 'required|numeric|min:0',
            'jumlah_tanggungan' => 'required|integer|min:0',
            'status_rumah'      => 'required|string',
            'foto_ktp'          => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['foto_ktp', '_token', '_method']);

        if ($request->hasFile('foto_ktp')) {
            $data['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'public');
        }

        $masyarakat->update($data);
        $user->update(['name' => $request->nama_lengkap]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
