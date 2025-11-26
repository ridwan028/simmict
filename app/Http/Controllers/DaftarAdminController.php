<?php

namespace App\Http\Controllers;

use App\Http\Middleware\admin;
use App\Models\user;
use Illuminate\Http\Request;

class DaftarAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function admin()
    {
        $users = user::all();
        return view('admin.tambah_admin', compact('users'));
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
        request()->validate([
            'name'=>'required|string|max:155',
            'email'=>'required|string|email|max:155|unique:users',
            'password'=>'required|string|min:7|confirmed',
            'role'=>'required|in:admin,user',
        ]);

        user::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password),
            'role'=>$request->role,
        ]);
        return redirect()->route('admin.tambah_admin')->with('success','Admin berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        request()->validate([
            'password'=>'nullable|string|min:7|confirmed',
            'role'=>'required|in:admin,user',
        ]);

        $user= User::findOrFail($id);
        $user->role=$request->role;

        if($request->password){
            $user->password=bcrypt($request->password);
        }

        $user->save();
        return redirect()->route('admin.tambah_admin')->with('success','Admin berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user=user::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.tambah_admin')->with('success','Admin berhasil dihapus');
    }
}
