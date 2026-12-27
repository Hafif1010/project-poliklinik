<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter.poli')
            ->where(function ($query) {
                $query->where('status', 'aktif')->orWhereNull('status');
            })
            ->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli'   => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan'   => 'required|string',
        ], [
            'id_poli.required'   => 'Poli wajib dipilih.',
            'id_jadwal.required' => 'Jadwal periksa wajib dipilih.',
            'keluhan.required'   => 'Keluhan wajib diisi.',
        ]);

        $jadwal = JadwalPeriksa::with('dokter')->findOrFail($request->id_jadwal);
        if ((int) ($jadwal->dokter?->id_poli) !== (int) $request->id_poli) {
            return back()
                ->withInput()
                ->withErrors(['id_jadwal' => 'Jadwal yang dipilih tidak sesuai dengan poli.']);
        }

        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $request->id_jadwal)->count();

        DaftarPoli::create([
            'id_pasien' => Auth::id(),
            'id_jadwal' => $request->id_jadwal,
            'keluhan' => $request->keluhan,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->route('pasien.riwayat.index')
            ->with('success', 'Berhasil mendaftar ke Poli! Nomor antrian Anda: ' . ($jumlahSudahDaftar + 1));
    }
}