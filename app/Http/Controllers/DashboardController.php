<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\manajemen;
use App\Models\tabel_aset_dasboard;

class DashboardController extends Controller
{
        public function index()
    {
            $manajemens = manajemen::all();
            $assets = tabel_aset_dasboard::all();

            // Hitung total aset berdasarkan kolom numerik di tabel aset_tabel
            // Struktur tabel aset_tabel: aktif, rusak, total, maintenance (nullable)
            try {
                $totalAset = (int) DB::table('aset_tabel')->sum('total');
                $asetAktif = (int) DB::table('aset_tabel')->sum('aktif');
                $asetRusak = (int) DB::table('aset_tabel')->sum('rusak');
                // maintenance bisa nullable, pastikan cast ke int
                $maintenance = (int) DB::table('aset_tabel')->sum('maintenance');
            } catch (\Exception $e) {
                // Jika terjadi error saat query, set semua ke 0 agar view tidak error
                $totalAset = 0;
                $asetAktif = 0;
                $asetRusak = 0;
                $maintenance = 0;
            }

            return view('admin.dashboard', [
                'manajemens' => $manajemens,
                'assets' => $assets,
                'total_aset' => $totalAset,
                'aset_aktif' => $asetAktif,
                'aset_rusak' => $asetRusak,
                'maintenance' => $maintenance,
            ]);
    }

    public function getManajemensData()
    {
        try {
            // Hitung total berdasarkan kolom numerik di tabel aset_tabel
            $totalAset = (int) DB::table('aset_tabel')->sum('total');
            $asetAktif = (int) DB::table('aset_tabel')->sum('aktif');
            $asetRusak = (int) DB::table('aset_tabel')->sum('rusak');
            $maintenance = (int) DB::table('aset_tabel')->sum('maintenance');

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
    public function getPerangkatData()
    {
        try {
            // Query untuk mengambil data statistik perangkat berdasarkan kategori_barang dan bulan
            // Gunakan case-insensitive matching dan dukung beberapa variasi nama kategori
            // kategori berada di tabel aset_tabel (relasi via barang_id), bukan langsung di manajemens
            $categoryVariants = [
                'elektronik' => ['elektronik'],
                // beberapa dataset menyimpan "alat" atau "perkakas" — gabungkan sebagai satu group
                'alat' => ['alat', 'perkakas'],
                'lainnya' => ['lainnya']
            ];

            $result = [];

            foreach ($categoryVariants as $key => $variants) {
                // Join manajemens -> aset_tabel to filter by the asset category stored in aset_tabel.kategori
                $query = DB::table('manajemens')
                    ->join('aset_tabel', 'manajemens.barang_id', '=', 'aset_tabel.id')
                    ->select(DB::raw('MONTH(manajemens.created_at) as bulan'), DB::raw('COUNT(*) as total'))
                    ->groupBy(DB::raw('MONTH(manajemens.created_at)'))
                    ->orderBy('bulan');

                // Buat kondisi OR case-insensitive untuk semua variasi nama kategori pada aset_tabel.kategori
                $query->where(function ($q) use ($variants) {
                    foreach ($variants as $i => $v) {
                        if ($i === 0) {
                            $q->whereRaw('LOWER(aset_tabel.kategori) = ?', [strtolower($v)]);
                        } else {
                            $q->orWhereRaw('LOWER(aset_tabel.kategori) = ?', [strtolower($v)]);
                        }
                    }
                });

                $result[$key] = $query->get();
            }

            return response()->json([
                'elektronik' => $result['elektronik'],
                'alat' => $result['alat'],
                'lainnya' => $result['lainnya']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'elektronik' => [],
                'alat' => [],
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


    public function store(Request $request)
    {

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'asal_aset' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'aktif' => 'required|integer|min:1',
            'rusak' => 'required|integer|min:1',
            'maintenance' => 'required|integer|min:1',
        ]);

        // dd($request->all());

        tabel_aset_dasboard::create([
            'nama_barang' => $request->nama_barang,
            'asal_aset' => $request->asal_aset,
            'kategori' => $request->kategori,
            'aktif' => $request->aktif,
            'rusak' => $request->rusak,
            'maintenance' => $request->maintenance,
            'total' => $request->aktif + $request->rusak + $request->maintenance,
        ]);

        return back()->with('message', 'Aset berhasil ditambahkan.');
    }

    public function show($id)
    {

    }

    public function edit($id)
    {
        $asset = tabel_aset_dasboard::findOrFail($id);
        return response()->json($asset);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'asal_aset'    => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'aktif' => 'required|integer|min:0',
            'rusak' => 'required|integer|min:0',
            'maintenance' => 'required|integer|min:0',
        ]);
        $aset = tabel_aset_dasboard::findOrFail($id);
        $aset->update([
            'nama_barang' => $request->nama_barang,
            'asal_aset'   => $request->asal_aset,
            'kategori'    => $request->kategori,
            'aktif'       => $request->aktif,
            'rusak'       => $request->rusak,
            'maintenance' => $request->maintenance,
            'total'       => $request->aktif + $request->rusak + $request->maintenance,
        ]);

        return back()->with('message', 'Aset berhasil diperbarui.');
    }

    public function destroy(tabel_aset_dasboard $aset)
    {
        $aset->delete();

        return back()->with('message', 'Aset berhasil dihapus.');
    }
}
