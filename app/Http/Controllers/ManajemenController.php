<?php

namespace App\Http\Controllers;

use App\Models\Manajemen;
use App\Models\tabel_aset_dasboard;
use Illuminate\Database\Console\Migrations\StatusCommand;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;



class ManajemenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function admin()
    {
        $manajemens = Manajemen::with('aset')->get();
        $asets = tabel_aset_dasboard::all();
        return view('admin.manajemen', compact('manajemens', 'asets'));
    }
    public function user()
    {
        $manajemens = Manajemen::all();
        return view('user.daftar_perangkat', compact('manajemens'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'barang_id' => 'required|exists:aset_tabel,id',
                'kode_barang' => 'required|unique:manajemens,kode_barang',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'status' => 'required|in:maintenance,rusak,aktif',
            ],
            [
                'kode_barang.unique' => 'kode perangkat sudah digunakan,silahkan masukan kode lain',
                'nama_barang.required' => 'nama perangkat wajib di isi',
                'kategori.required' => 'kategori wajib di isi',
                'status.required' => 'status perangkat wajib dipilih',
            ],
        );

        // build slug from the linked aset's nama_barang
        $aset = tabel_aset_dasboard::find($request->barang_id);
        $slugSource = $aset->nama_barang ?? ($request->kode_barang ?? 'manajemen');
        $slug = Str::slug($slugSource);
        $originalSlug = $slug;
        $counter = 1;

        // loop kalau slug sudah ada di tabel
        while (Manajemen::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        if (\App\Models\Manajemen::where('kode_barang', $request->kode_barang)->exists()) {
            return redirect()->back()->with('error', 'Kode barang sudah digunakan, silakan pakai kode lain.');
        }

        $filename = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
        }

        Manajemen::create([
            'barang_id' => $request->barang_id,
            'kode_barang' => $request->kode_barang,
            'foto' => $filename,
            'status' => $request->status,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.manajemen')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Manajemen $manajemen) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $manajemens = Manajemen::with('aset')->get();
        $manajemensdetail = Manajemen::where('slug', $slug)->firstOrfail();
        $asets = tabel_aset_dasboard::all();
        $manajemensfoto = asset('uploads/' . $manajemensdetail->foto);
        return view('admin.manajemen', compact('manajemens', 'manajemensdetail', 'manajemensfoto', 'asets'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate(
            [
                'barang_id' => 'required|exists:aset_tabel,id',
                'kode_barang' => ['required', 'string', 'max:100', Rule::unique('manajemens', 'kode_barang')->ignore($id)],
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'status' => 'required|in:maintenance,rusak,aktif',
            ],
            [
                'kode_barang.unique' => 'Kode perangkat ini sudah dipakai perangkat lain.',
                'nama_barang.required' => 'Nama perangkat wajib diisi.',
                'kategori.required' => 'Kategori wajib diisi.',
                'status.required' => 'Status wajib dipilih.',
            ],
        );

        $manajemens = Manajemen::findOrFail($id);

        // ambil data dasar
        $data = $request->only(['barang_id', 'kode_barang', 'status']);

        // handle foto baru
        if ($request->hasFile('foto')) {
            if ($manajemens->foto && file_exists(public_path('uploads/' . $manajemens->foto))) {
                unlink(public_path('uploads/' . $manajemens->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['foto'] = $filename;
        }

        // regenerate slug if linked barang changed
        if ($request->barang_id && $request->barang_id != $manajemens->barang_id) {
            $aset = tabel_aset_dasboard::find($request->barang_id);
            $slug = Str::slug($aset->nama_barang ?? $request->kode_barang);
            $originalSlug = $slug;
            $counter = 1;

            while (Manajemen::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $data['slug'] = $slug;
        }

        $manajemens->update($data);

        return redirect()->route('admin.manajemen')->with('success', 'Data berhasil diperbarui');
    }
    /**
     * Remove the specified resource from storage.
     */
        public function destroy(string $id)
    {
        $manajemens = Manajemen::findOrFail($id);
           if ($manajemens->foto && file_exists(public_path('uploads/'.$manajemens->foto))) {
            unlink(public_path('uploads/'.$manajemens->foto));
        }
        $manajemens->delete();
        return redirect()->route('admin.manajemen')->with('success', 'Data berhasil dihapus.');
    }
}
