<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\AntrianPoli;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Notifications\PasienSudahDiperiksaNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $dokterId = Auth::id();

        $daftarPoli = DaftarPoli::with('pasien')
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->findOrFail($id);

        if ($daftarPoli->periksas()->exists()) {
            return redirect()->route('periksa-pasien.index')
                ->with('error', 'Pasien ini sudah diperiksa.');
        }

        $obats = Obat::all();

        return view('dokter.periksa-pasien.create', compact('daftarPoli', 'obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'catatan'        => 'nullable|string',
            'obat'           => 'required|array|min:1',
            'obat.*'         => 'distinct|exists:obat,id',
        ], [
            'obat.required'   => 'Pilih minimal 1 obat.',
            'obat.min'        => 'Pilih minimal 1 obat.',
            'obat.*.distinct' => 'Tidak boleh memilih obat yang sama lebih dari sekali.',
        ]);

        $dokterId = Auth::id();
        $daftarPoli = DaftarPoli::with(['jadwalPeriksa.dokter.poli', 'pasien'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->findOrFail($request->id_daftar_poli);

        if ($daftarPoli->periksas()->exists()) {
            return redirect()->route('periksa-pasien.index')
                ->with('error', 'Pasien ini sudah diperiksa sebelumnya.');
        }

        $obatIds = $request->obat;

        $periksa = DB::transaction(function () use ($request, $obatIds) {
            $obats = Obat::whereIn('id', $obatIds)->lockForUpdate()->get()->keyBy('id');

            $totalHargaObat = 0;
            foreach ($obatIds as $idObat) {
                $obat = $obats->get($idObat);
                if (!$obat || $obat->stok < 1) {
                    $nama = $obat ? $obat->nama_obat : 'dipilih';
                    throw ValidationException::withMessages([
                        'obat' => "Stok obat {$nama} tidak mencukupi (habis).",
                    ]);
                }
                $totalHargaObat += $obat->harga;
            }

            $biayaPeriksa = $totalHargaObat + 150000; // biaya jasa dokter

            $periksa = Periksa::create([
                'id_daftar_poli' => $request->id_daftar_poli,
                'tgl_periksa'    => now(),
                'catatan'        => $request->catatan,
                'biaya_periksa'  => $biayaPeriksa,
            ]);

            foreach ($obatIds as $idObat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat'    => $idObat,
                ]);
                $obats->get($idObat)->decrement('stok');
            }

            return $periksa;
        });

        // Update nomor antrian yang dipanggil di poli terkait
        $idPoli = $daftarPoli->jadwalPeriksa?->dokter?->id_poli;
        if ($idPoli) {
            AntrianPoli::updateOrCreate(
                ['id_poli' => $idPoli],
                ['no_antrian_dipanggil' => $daftarPoli->no_antrian]
            );
        }

        // Kirim notifikasi ke pasien bahwa sudah selesai diperiksa
        $pasien = $daftarPoli->pasien;
        if ($pasien) {
            $periksa->load('daftarPoli.jadwalPeriksa.dokter.poli');
            $pasien->notify(new PasienSudahDiperiksaNotification($periksa));
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Pasien berhasil diperiksa! Data telah masuk ke riwayat pasien dan stok obat diperbarui.');
    }
}