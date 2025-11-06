<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\ModeControl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        return view('dashboard', [
            'user' => $user
        ]);
    }

    public function karyawan_all()
    {
        $data = Admin::all();
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        return view('karyawan.karyawan_list', [
            'user' => $user,
            'data' => $data
        ]);
    }

    public function karyawanAdd()
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        $bulan = array("", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

        return view('karyawan.karyawan_add', [
            'user' => $user,
            'bulan' => $bulan
        ]);
    }

    public function editKaryawan($id)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        $karyawan = Admin::findOrFail($id);

        $bulan = array("", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

        $waktu = explode("-", $karyawan->tanggal_lahir);

        return view('karyawan.karyawan_edit', [
            'user' => $user,
            'karyawan' => $karyawan,
            'bulan' => $bulan,
            'waktu' => $waktu
        ]);
    }

    public function createKaryawan(Request $request)
    {
        $tahunSekarang = date('y');

        $nipTerakhir = Admin::where('nip', 'like', $tahunSekarang . '%')
            ->orderBy('nip', 'desc')
            ->value('nip');

        if ($nipTerakhir) {
            $nomorUrutTerakhir = (int) substr($nipTerakhir, 2);
            $nomorUrutBaru = str_pad($nomorUrutTerakhir + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nomorUrutBaru = '0001';
        }

        $nipBaru = $tahunSekarang . $nomorUrutBaru;

        $admin = Admin::create([
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tahun . '-' . $request->bulan . '-' . $request->tanggal,
            'jabatan' => $request->jabatan,
            'nip' => $nipBaru,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        ModeControl::create([
            'karyawan_id' => $admin->id,
        ]);

        return redirect('/karyawan');
    }

    public function updateKaryawan(Request $request)
    {
        Admin::where('id', $request->id)->update([
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tahun . '-' . $request->bulan . '-' . $request->tanggal,
            'jabatan' => $request->jabatan,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect('/karyawan');
    }

    public function enroll(Request $request)
    {
        Admin::where('id', $request->id)->update([
            'status' => 'sudah',
        ]);

        ModeControl::where('karyawan_id', $request->id)->update([
            'mode' => 'enroll',
        ]);

        return redirect('/karyawan');
    }

    // public function setmode(Request $request)
    // {
    //     Http::asForm()->post('https://abseniot.stainaa.ac.id/enroll.php', [
    //         'karyawan_id' => $request->id,
    //         'page_id' => 1
    //     ]);
    //     return redirect('/karyawan');
    // }

    public function presensi()
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        return view('absen.presensi', [
            'user' => $user
        ]);
    }

    public function rekapitulasi()
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        return view('rekap.rekapitulasi', [
            'user' => $user
        ]);
    }
}
