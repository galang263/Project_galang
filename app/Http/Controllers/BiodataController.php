<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;
use App\Models\Biodata;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $biodatas = Biodata::all();
        return view('biodata.index', compact('biodatas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('biodata.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate(
        [
            'nama_lengkap' =>  'required|string|max:225',
            'jenis_kelamin' => 'required|string|max:225',
             'tanggal_lahir' =>'required|date|max:225',
            'tempat_lahir' =>  'required|string|max:225',
             'agama' =>        'required|string|max:225',
            'alamat' =>        'required|string|max:225',
             'telpon' =>       'required|string|max:225',
            'email' =>         'required|email|max:225',
        ],
        [
             'nama_lengkap.required' => 'isi nama',
            'jenis_kelamin.required' => 'isi jenis kelamin',
            'tanggal_lahir.required' => 'isi tanggal',
            'tempat_lahir.required' => 'isi tempat lahir',
            'agama.required' => 'agama tidak boleh kosong',
            'alamat.required' => ' alamat tidak boleh kosong',
            'telpon.required' => 'telpon tidak oleh kosong',
            'email.required' => 'email tidak boleh kosong',

        ]);

            $biodatas = new Biodata;
            $biodatas->nama_lengkap = $request->nama_lengkap;
            $biodatas->jenis_kelamin = $request->jenis_kelamin;
            $biodatas->tanggal_lahir = $request->tanggal_lahir;
            $biodatas->tempat_lahir = $request->tempat_lahir;
            $biodatas->agama = $request->agama;
            $biodatas->alamat = $request->alamat;
            $biodatas->telpon = $request->telpon;
            $biodatas->email = $request ->email;
            $biodatas->cover = $request ->cover;

            if($request->hasfile('cover')) {
                $img = $request->file('cover');
                $name = rand(1000, 9999).$img->getClientOriginalName();
                $img->move('images/biodata', $name);
                $biodatas->cover = $name;
            }
        
            $biodatas->save();

            session()->flash('success', 'data berhasil di tambahkan');

            return redirect()->route('biodata.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $biodatas = Biodata::findOrFail($id);
        return view('biodata.show', compact('biodatas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
          $biodatas = Biodata::findOrFail($id);
        return view('biodata.edit', compact('biodatas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
        [
            'nama_lengkap' =>  'required|string|max:225',
            'jenis_kelamin' => 'required|string|max:225',
             'tanggal_lahir' =>'required|date|max:225',
            'tempat_lahir' =>  'required|string|max:225',
             'agama' =>        'required|string|max:225',
            'alamat' =>        'required|string|max:225',
             'telpon' =>       'required|string|max:225',
            'email' =>         'required|email|max:225',
        ],
        [
             'nama_lengkap.required' => 'isi nama',
            'jenis_kelamin.required' => 'isi jenis kelamin',
            'tanggal_lahir.required' => 'isi tanggal',
            'tempat_lahir.required' => 'isi tempat lahir',
            'agama.required' => 'agama tidak boleh kosong',
            'alamat.required' => ' alamat tidak boleh kosong',
            'telpon.required' => 'telpon tidak oleh kosong',
            'email.required' => 'email tidak boleh kosong',

        ]);


         $biodatas = Biodata::findOrFail($id);
        $biodatas->nama_lengkap = $request->nama_lengkap;
            $biodatas->jenis_kelamin = $request->jenis_kelamin;
            $biodatas->tanggal_lahir = $request->tanggal_lahir;
            $biodatas->tempat_lahir = $request->tempat_lahir;
            $biodatas->agama = $request->agama;
            $biodatas->alamat = $request->alamat;
            $biodatas->telpon = $request->telpon;
            $biodatas->email = $request ->email;


         if($request->hasfile('cover')) {
                $img = $request->file('cover');
                $name = rand(1000, 9999).$img->getClientOriginalName();
                $img->move('images/biodata', $name);
                $biodatas->cover = $name;
            }

        $biodatas->save();

            session()->flash('success', 'data berhasil di update');
            return redirect()->route('biodata.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $biodatas = Biodata::findOrFail($id);
        if($biodatas->cover)
            $filePath=public_Path('images/post'.$biodatas->cover);
        if(file::exists($filePath)) {
            (file::delete($filePath));
        }
        // $biodatas = Biodata::findOrFail($id);
        $biodatas->delete();
        return redirect()->route('biodata.index')->with('success', 'data berhasil di hapus');
    }
}
