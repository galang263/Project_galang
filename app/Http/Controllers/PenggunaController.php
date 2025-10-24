<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\pengguna;

class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $pengguna = pengguna::all();
        return view('pengguna.index', compact('pengguna'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('pengguna.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //  $request->validate(
        // [
        //     'title' => 'required|string|max:225',
        //     'content' => 'required|string|max:225',
        // ],
        // [
        //     'title.min:10' => 'title tidak oleh kosong',
        //     'content.required' => 'content tidak boleh kosong',
        // ]);
        
        
            
           

            // if($request->hasfile('cover')) {
            //     $img = $request->file('cover');
            //     $name = rand(1000, 9999).$img->getClientOriginalName();
            //     $img->move('images/post', $name);
            //     $posts->cover = $name;
            // }
        $penggunas =new Pengguna;
            $penggunas->nama = $request->nama;
            $penggunas->save();

            session()->flash('success', 'data berhasil di tambahkan');

            return redirect()->route('pengguna.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penggunas = Pengguna ::findOrFail($id);
        return view('pengguna.show', compact('penggunas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $penggunas = Pengguna ::findOrFail($id);
        return view('pengguna.edit', compact('penggunas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $penggunas = Pengguna ::findOrFail($id);
        $penggunas->nama = $request->nama;
        //  if($request->hasfile('cover')) {
        //         $img = $request->file('cover');
        //     //     $name = rand(1000, 9999).$img->getClientOriginalName();
        //     //     $img->move('images/post', $name);
        //     //     $posts->cover = $name;
        //     // }
        $penggunas->save();


            session()->flash('success', 'data berhasil di update');
            return redirect()->route('pengguna.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penggunas = pengguna::findOrFail($id);
         $penggunas->delete();
        return redirect()->route('pengguna.index')->with('success', 'data berhasil di hapus');
    }
}
