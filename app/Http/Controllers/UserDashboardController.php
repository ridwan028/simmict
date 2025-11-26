<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function getManajemensData()
    {
        try {
            // Query untuk mengambil semua data dari tabel manajemens berdasarkan status
            $totalAset = DB::table('manajemens')->count();

            // Asumsikan kolom status memiliki nilai: 'aktif', 'rusak', 'maintenance'
            $asetAktif = DB::table('manajemens')->where('status', 'aktif')->count();
            $asetRusak = DB::table('manajemens')->where('status', 'rusak')->count();
            $maintenance = DB::table('manajemens')->where('status', 'maintenance')->count();

            return response()->json([
                'total_aset' => $totalAset,
                'aset_aktif' => $asetAktif,
                'aset_rusak' => $asetRusak,
                'maintenance' => $maintenance
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'total_aset' => 0,
                'aset_aktif' => 0,
                'aset_rusak' => 0,
                'maintenance' => 0,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function getTotalAsetData()
    {
        try {
            // Query untuk mengambil total aset dari tabel manajemens
            $totalAset = DB::table('manajemens')->count();

            return response()->json([
                'total_aset' => $totalAset
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'total_aset' => 0,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getLaporanData()
    {
        try {
            // Query untuk mengambil data status laporan dari tabel daftar_laporan
            $laporanData = DB::table('daftar_laporan')
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->get();

            return response()->json($laporanData);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }

        // Query untuk mengambil data status laporan dari tabel daftar_laporan
        $laporanData = DB::table('daftar_laporan')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        return response()->json($laporanData);
    }
}