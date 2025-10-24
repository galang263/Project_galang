<?php

namespace App\Http\Controllers;
use App\Models\Kelas;
use App\Models\Murid;
use Illuminate\Http\Request;

class MuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $murid = Murid::all();
        return view('murid.index', compact('murid'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        return view('murid.create', compact('kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->validate(
        //     // [
        //     //     'nomor' => 'required|min:2|string|max:225',
        //     // ],
        //     // [
        //     //     'nomor.required' => 'nama tidak boleh kosong',
        //     //     'nomor.min' => 'minimal 3 kata',
        //     // ]
        //     );
            $murid =new Murid;
            $murid->nama_lengkap = $request->nama_lengkap;
            $murid->jenis_kelamin = $request->jenis_kelamin;
            $murid->tanggal_lahir = $request->tanggal_lahir;
            $murid->tempat_lahir = $request->tempat_lahir;
            $murid->agama = $request->agama;
            $murid->alamat = $request->alamat;
            $murid->telpon = $request->telpon;
            $murid->email = $request->email;
            $murid->id_kelas = $request->id_kelas;

            $murid->save();

            session()->flash('success', 'data berhasil di tambahkan');

            return redirect()->route('murid.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $murid = Murid::findOrFail($id);
        return view('murid.show', compact('murid'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $murid = Murid ::findOrFail($id);
        $kelas = Kelas::all();
        return view('murid.edit', compact('murid', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $murid = Murid ::findOrFail($id);
        $murid->nama_lengkap = $request->nama_lengkap;
        $murid->jenis_kelamin = $request->jenis_kelamin;
        $murid->tanggal_lahir = $request->tanggal_lahir;
        $murid->tempat_lahir = $request->tempat_lahir;
        $murid->agama = $request->agama;
        $murid->alamat = $request->alamat;
        $murid->telpon = $request->telpon;
        $murid->email = $request->email;
        $murid-> id_kelas = $request->id_kelas;

        $murid->save();


            session()->flash('success', 'data berhasil di update');
            return redirect()->route('murid.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $murid = Murid::findOrFail($id);
        $murid->delete();
        return redirect()->route('murid.index')->with('success', 'data berhasil di hapus');
    }
}
