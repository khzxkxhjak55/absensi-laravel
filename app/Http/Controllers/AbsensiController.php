<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

/**
 * @class AbsensiController
 * @brief Menangani pencatatan absensi manual oleh Admin atau Guru.
 */
class AbsensiController extends Controller
{
    /**
     * Menampilkan daftar kelas untuk memilih sesi absensi.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $kelas = Kelas::all();
        return view('absensi.index', compact('kelas'));
    }

    public function show(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date'
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);
        $siswa = Siswa::where('kelas_id', $kelas->id)->get();

        return view('absensi.form', [
            'kelas' => $kelas,
            'siswa' => $siswa,
            'tanggal' => $request->tanggal
        ]);
    }

    public function store(Request $request)
    {
        foreach ($request->status as $siswa_id => $status) {

            Absensi::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                    'tanggal' => $request->tanggal
                ],
                [
                    'status' => $status
                ]
            );
        }

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil disimpan');
    }
}
