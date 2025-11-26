<?php

namespace App\Http\Controllers;

use App\Models\DaftarLaporan;
use Illuminate\Http\Request;
use App\Models\Manajemen;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class DaftarLaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function admin()
    {
        $daftar_laporans = DaftarLaporan::all();
        return view('admin.daftar_laporan', compact('daftar_laporans'));
    }
    public function user()
    {
        $daftar_laporans = DaftarLaporan::all();
        $manajemens = Manajemen::all();
        // kategori values are stored on the aset (aset_tabel) referenced by manajemens.barang_id
        // use the aset model to collect unique kategori values
        $kategori = \App\Models\tabel_aset_dasboard::distinct()->pluck('kategori');
        return view('user.laporan', compact('daftar_laporans', 'manajemens', 'kategori'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'manajemen_id' => 'required|exists:manajemens,id',
            'jenis_barang' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal_laporan' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ],[
            'manajemen_id.required' => 'Perangkat wajib dipilih.',
            'manajemen_id.exists' => 'Perangkat yang dipilih tidak valid.',
            'deskripsi.required' => 'Deskripsi laporan wajib diisi.',
            'tanggal_laporan.required' => 'Tanggal laporan wajib diisi.',
            'tanggal_laporan.date' => 'Tanggal laporan tidak valid.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus jpeg, png, jpg.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);
        $filename = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
        }
        DaftarLaporan::create([
            'user_id' => Auth::id(),
            'manajemen_id' => $request->manajemen_id,
            'jenis_barang' => $request->input('jenis_barang'),
            'deskripsi' => $request->deskripsi,
            'foto' => $filename ,
            'tanggal_laporan' => $request->tanggal_laporan,
            'slug' => Str::slug($request->tanggal_laporan . '-' . time()),
        ]);
        return redirect()->route('user.laporan')->with('success', 'Laporan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $daftar_laporan = DaftarLaporan::with('manajemen')->where('slug', $slug)->firstOrFail();

        if (Auth::check() && Auth::user()->role === 'admin') {
        return view('admin.detail.detail_laporan_admin', compact('daftar_laporan'));
    } elseif (Auth::check() && Auth::user()->role === 'user') {
        return view('user.detail.detail_laporan_user', compact('daftar_laporan'));
    }
        abort(404, 'Unauthorized');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $daftar_laporan = DaftarLaporan::where('slug', $slug)->firstOrFail();
        return view('admin.daftar_laporan', compact('daftar_laporan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
        ]);
        $daftar_laporan = DaftarLaporan::findOrFail($id);
        $daftar_laporan->status = $request->status;
        $daftar_laporan->save();
        return redirect()->route('admin.daftar_laporan')->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $daftar_laporan = DaftarLaporan::findOrFail($id);

        if ($daftar_laporan->status !== 'selesai') {
            return back()->with('error', 'Laporan hanya bisa dihapus jika statusnya selesai.');
        }
        if($daftar_laporan->foto && file_exists(public_path($daftar_laporan->foto))) {
            unlink(public_path($daftar_laporan->foto));
        }

        $daftar_laporan->delete();
        return redirect()->route('admin.daftar_laporan')->with('success', 'Laporan berhasil dihapus.');
    }
}
