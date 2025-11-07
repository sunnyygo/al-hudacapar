<?php

namespace App\Http\Controllers;

use App\Models\ProfilMasjid;
use Illuminate\Http\Request;
use App\Models\PengurusMasjid;
use Illuminate\Support\Facades\Storage;

class ProfilMasjidController extends Controller
{
    /**
     * Tampilkan semua data profil masjid.
     */
    public function index()
    {
        $masjid = ProfilMasjid::all();
        return view('profile-masjid', compact('masjid'));
    }

    /**
     * Tampilkan form tambah data.
     */
    public function create()
    {
        return view('admin.profile-masjid.create');
    }

    /**
     * Simpan data baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_masjid' => 'required|string|max:255',
            'alamat' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('masjid', 'public');
        }

        ProfilMasjid::create($data);

        return redirect()->route('profile-masjid-admin.index')
                         ->with('success', 'Profil masjid berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail satu masjid.
     */
    public function show($id)
    {
        $masjid = ProfilMasjid::findOrFail($id);
        return view('admin.profile-masjid.show', compact('masjid'));
    }

    /**
     * Tampilkan form edit data.
     */
    public function edit($id)
    {
        $masjid = ProfilMasjid::findOrFail($id);
        return view('admin.profile-masjid.edit', compact('masjid'));
    }

    /**
     * Update data di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_masjid' => 'required|string|max:255',
            'alamat' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $masjid = ProfilMasjid::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($masjid->foto && Storage::disk('public')->exists($masjid->foto)) {
                Storage::disk('public')->delete($masjid->foto);
            }
            $data['foto'] = $request->file('foto')->store('masjid', 'public');
        }

        $masjid->update($data);

        session()->flash('success', 'Profil Berhasil Diperbarui');
        return redirect()->back();
    }

    /**
     * Hapus data masjid.
     */
    public function destroy($id)
    {
        $masjid = ProfilMasjid::findOrFail($id);
        if ($masjid->foto && Storage::disk('public')->exists($masjid->foto)) {
            Storage::disk('public')->delete($masjid->foto);
        }

        $masjid->delete();

        return redirect()->route('profile-masjid-admin.index')
                         ->with('success', 'Profil masjid berhasil dihapus.');
    }

    public function profil()
    {
        $masjid = ProfilMasjid::all();
        
        $pengurus = PengurusMasjid::with('photos')
        ->orderByRaw("
        CASE 
            WHEN jabatan = 'Penasehat' THEN 1
            WHEN jabatan = 'Ketua' THEN 2
            WHEN jabatan = 'Sekretaris' THEN 3
            WHEN jabatan = 'Bendahara' THEN 4
            ELSE 5
        END
    ")
        ->get();

        $grouped = [
        'penasehat' => $pengurus->where('jabatan', 'Penasehat')->values(),
        'ketua' => $pengurus->where('jabatan', 'Ketua')->values(),
        'wakil_ketua' => $pengurus->where('jabatan', 'Wakil Ketua')->values(),
        'sekretaris' => $pengurus->where('jabatan', 'Sekretaris')->values(),
        'wakil_sekretaris' => $pengurus->where('jabatan', 'Wakil Sekretaris')->values(),
        'bendahara' => $pengurus->where('jabatan', 'Bendahara')->values(),
        'wakil_bendahara' => $pengurus->where('jabatan', 'Wakil Bendahara')->values(),
        'anggota' => $pengurus->where('jabatan', 'Anggota')->values(),
    ];
        return view('profile-masjid-user', compact('masjid', 'grouped'));
    }
}
