<?php

namespace App\Http\Controllers;

use App\Exports\AdminPembayaranExport;
use App\Exports\DokterExport;
use App\Exports\JadwalPeriksaExport;
use App\Exports\ObatExport;
use App\Exports\PasienExport;
use App\Exports\PasienPembayaranExport;
use App\Exports\PasienRiwayatExport;
use App\Exports\PeriksaPasienExport;
use App\Exports\PoliExport;
use App\Exports\RiwayatPasienExport;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    /**
     * Export Data Dokter (Admin - Excel)
     */
    public function dokter()
    {
        return Excel::download(new DokterExport, 'data-dokter-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export Data Dokter (Admin - PDF)
     */
    public function dokterPdf()
    {
        $dokters = User::where('role', 'dokter')->with('poli')->get();
        $pdf = Pdf::loadView('exports.dokter-pdf', compact('dokters'))->setPaper('a4', 'landscape');
        return $pdf->download('data-dokter-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Pasien (Admin - Excel)
     */
    public function pasien()
    {
        return Excel::download(new PasienExport, 'data-pasien-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export Data Pasien (Admin - PDF)
     */
    public function pasienPdf()
    {
        $pasiens = User::where('role', 'pasien')->get();
        $pdf = Pdf::loadView('exports.pasien-pdf', compact('pasiens'))->setPaper('a4', 'landscape');
        return $pdf->download('data-pasien-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Obat (Admin - Excel)
     */
    public function obat()
    {
        return Excel::download(new ObatExport, 'data-obat-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export Data Obat (Admin - PDF)
     */
    public function obatPdf()
    {
        $obats = Obat::all();
        $pdf = Pdf::loadView('exports.obat-pdf', compact('obats'))->setPaper('a4', 'portrait');
        return $pdf->download('data-obat-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Poli (Admin - Excel)
     */
    public function polis()
    {
        return Excel::download(new PoliExport, 'data-poli-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export Data Poli (Admin - PDF)
     */
    public function polisPdf()
    {
        $polis = Poli::all();
        $pdf = Pdf::loadView('exports.polis-pdf', compact('polis'))->setPaper('a4', 'portrait');
        return $pdf->download('data-poli-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Verifikasi Pembayaran (Admin - Excel)
     */
    public function adminPembayaran()
    {
        return Excel::download(new AdminPembayaranExport, 'laporan-pembayaran-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export Data Verifikasi Pembayaran (Admin - PDF)
     */
    public function adminPembayaranPdf()
    {
        $tagihans = Periksa::with(['daftarPoli.pasien', 'daftarPoli.jadwalPeriksa.dokter.poli'])
            ->latest('tgl_periksa')
            ->get();
        $pdf = Pdf::loadView('exports.admin-pembayaran-pdf', compact('tagihans'))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-pembayaran-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Jadwal Periksa dokter yang login (Dokter - Excel)
     */
    public function jadwalPeriksa()
    {
        return Excel::download(
            new JadwalPeriksaExport(Auth::id()),
            'jadwal-periksa-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export Jadwal Periksa dokter yang login (Dokter - PDF)
     */
    public function jadwalPeriksaPdf()
    {
        $dokter = User::with('poli')->findOrFail(Auth::id());
        $jadwals = JadwalPeriksa::where('id_dokter', Auth::id())->get();
        $pdf = Pdf::loadView('exports.jadwal-periksa-pdf', compact('dokter', 'jadwals'))->setPaper('a4', 'portrait');
        return $pdf->download('jadwal-periksa-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Daftar Antrian Periksa Pasien dokter yang login (Dokter - Excel)
     */
    public function periksaPasien()
    {
        return Excel::download(
            new PeriksaPasienExport(Auth::id()),
            'daftar-periksa-pasien-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export Daftar Antrian Periksa Pasien dokter yang login (Dokter - PDF)
     */
    public function periksaPasienPdf()
    {
        $dokter = User::with('poli')->findOrFail(Auth::id());
        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) {
                $query->where('id_dokter', Auth::id());
            })
            ->orderBy('no_antrian')
            ->get();

        $pdf = Pdf::loadView('exports.periksa-pasien-pdf', compact('dokter', 'daftarPasien'))->setPaper('a4', 'landscape');
        return $pdf->download('daftar-periksa-pasien-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Riwayat Pasien yang pernah diperiksa dokter yang login (Dokter - Excel)
     */
    public function riwayatPasien()
    {
        return Excel::download(
            new RiwayatPasienExport(Auth::id()),
            'riwayat-pasien-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export Riwayat Pasien yang pernah diperiksa dokter yang login (Dokter - PDF)
     */
    public function riwayatPasienPdf()
    {
        $dokter = User::with('poli')->findOrFail(Auth::id());
        $riwayatPasien = Periksa::whereHas('daftarPoli.jadwalPeriksa', function ($query) {
            $query->where('id_dokter', Auth::id());
        })->with([
            'daftarPoli.pasien',
            'daftarPoli.jadwalPeriksa.dokter.poli',
            'detailPeriksas.obat',
        ])->orderBy('tgl_periksa', 'desc')->get();

        $pdf = Pdf::loadView('exports.riwayat-pasien-pdf', compact('dokter', 'riwayatPasien'))->setPaper('a4', 'landscape');
        return $pdf->download('riwayat-pasien-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Detail Pemeriksaan Pasien (Dokter - PDF)
     */
    public function riwayatPasienDetailPdf($id)
    {
        $periksa = Periksa::whereHas('daftarPoli.jadwalPeriksa', function ($query) {
            $query->where('id_dokter', Auth::id());
        })->with([
            'daftarPoli.pasien',
            'daftarPoli.jadwalPeriksa.dokter.poli',
            'detailPeriksas.obat',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('exports.detail-periksa-pdf', compact('periksa'))->setPaper('a4', 'portrait');
        return $pdf->download('detail-pemeriksaan-' . $periksa->id . '-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Riwayat Pendaftaran Poli milik pasien yang login (Pasien - Excel)
     */
    public function pasienRiwayat()
    {
        return Excel::download(
            new PasienRiwayatExport(Auth::id()),
            'riwayat-pendaftaran-poli-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export Riwayat Pendaftaran Poli milik pasien yang login (Pasien - PDF)
     */
    public function pasienRiwayatPdf()
    {
        $pasien = Auth::user();
        $daftarPolis = DaftarPoli::with(['jadwalPeriksa.dokter.poli', 'periksas'])
            ->where('id_pasien', Auth::id())
            ->latest()
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('exports.pasien-riwayat-pdf', compact('pasien', 'daftarPolis'))->setPaper('a4', 'landscape');
        return $pdf->download('riwayat-pendaftaran-poli-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Detail Hasil Pemeriksaan milik pasien yang login (Pasien - PDF)
     */
    public function pasienRiwayatDetailPdf($idDaftarPoli)
    {
        $periksa = Periksa::with([
            'detailPeriksas.obat',
            'daftarPoli.pasien',
            'daftarPoli.jadwalPeriksa.dokter.poli',
        ])->whereHas('daftarPoli', function ($query) {
            $query->where('id_pasien', Auth::id());
        })->where('id_daftar_poli', $idDaftarPoli)->firstOrFail();

        $pdf = Pdf::loadView('exports.detail-periksa-pdf', compact('periksa'))->setPaper('a4', 'portrait');
        return $pdf->download('hasil-pemeriksaan-' . $idDaftarPoli . '-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Daftar Pembayaran milik pasien yang login (Pasien - Excel)
     */
    public function pasienPembayaran()
    {
        return Excel::download(
            new PasienPembayaranExport(Auth::id()),
            'tagihan-pembayaran-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export Daftar Pembayaran milik pasien yang login (Pasien - PDF)
     */
    public function pasienPembayaranPdf()
    {
        $pasien = Auth::user();
        $tagihans = Periksa::with(['daftarPoli.jadwalPeriksa.dokter.poli'])
            ->whereHas('daftarPoli', function ($q) {
                $q->where('id_pasien', Auth::id());
            })
            ->latest('tgl_periksa')
            ->get();

        $pdf = Pdf::loadView('exports.pasien-pembayaran-pdf', compact('pasien', 'tagihans'))->setPaper('a4', 'portrait');
        return $pdf->download('tagihan-pembayaran-' . date('Y-m-d') . '.pdf');
    }
}

