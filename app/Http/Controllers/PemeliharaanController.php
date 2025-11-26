<?php

namespace App\Http\Controllers;

use App\Models\pemeliharaan;
use App\Models\manajemen;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function admin()
    {
        $pemeliharaans = pemeliharaan::with('manajemen')->get();
        $manajemens = manajemen::all();
        return view('admin.pemeliharaan', compact('pemeliharaans', 'manajemens'));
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
            'manajemen_id'    =>'required|exists:manajemens,id',
            'tanggal_jadwal'   =>'required|date',
            'status'           => 'required|in:dijadwalkan,sedang dikerjakan,selesai',
        ],[
            'manajemen_id.required'      =>'manajemen wajib di isi',
            'tanggal_jadwal.required'   =>'tanggal jadwal wajib di isi',
            'status.required'           =>'status perangkat wajib dipilih',

        ]);


        pemeliharaan::create([
            'manajemen_id'   => $request->manajemen_id,
            'tanggal_jadwal' => $request->tanggal_jadwal,
            'status'         => $request->status,
        ]);
        return redirect()->back()->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(pemeliharaan $pemeliharaan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pemeliharaan = pemeliharaan::with('manajemen')->findOrFail($id);
        $manajemens = manajemen::all();
        return view('admin.pemeliharaan', compact('pemeliharaan', 'manajemens'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:dijadwalkan,sedang dikerjakan,selesai',
        ], [
            'status.required' => 'Status perangkat wajib dipilih',
        ]);

        $pemeliharaan = Pemeliharaan::findOrFail($id);
        $pemeliharaan->update([
            'status' => strtolower($request->status), // biar seragam di DB
        ]);

        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pemeliharaans = pemeliharaan::findOrFail($id);

        $pemeliharaans->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}
