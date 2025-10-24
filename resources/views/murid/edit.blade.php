@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">edit Data pengguna</div>
                <div class="card-body">
                    <form action="{{route('murid.update', $murid->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">nama_lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap" value="{{$murid->nama_lengkap}}">
                            @error('nama_lengkap')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">jenis_kelamin</label>
                            <div class="p-1">
                                <input type="radio" id="jk"  name="jenis_kelamin" placeholder="jenis_kelamin" value="{{$murid->jenis_kelamin}}">
                                <span for="jk">laki-laki</span>
                            </div>
                            <div class="p-1">
                                <input type="radio" id="jk" name="jenis_kelamin" placeholder="jenis_kelamin" value="{{$murid->jenis_kelamin}}">
                                <span for="jk">perempuan</span>
                            </div>
                            @error('jenis_kelamin')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">tanggal_lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir" value="{{$murid->tanggal_lahir}}">
                             @error('tanggal_lahir')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">tempat_lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir" value="{{$murid->tempat_lahir}}">
                             @error('tempat_lahir')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">

                           <label  class="form-label">agama</label>
                            <div>
                                <select name="agama" class="form-control">
                                    <option value="islam">islam</option>
                                    <option value="kristen">kristen</option>
                                    <option value="budha">budha</option>
                                    <option value="hindu">hindu</option>
                                    <option value="katolik">katolik</option>
                                </select>
                                @error('agama')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                            </div>
                        <div class="mb-3">
                            <label  class="form-label">alamat</label>
                           <textarea name="alamat" class="form-control" id="" cols="30" rows="8" placeholder="alamat" value="{{$murid->alamat}}" ></textarea>
                           @error('alamat')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">telpon</label>
                            <input type="number" class="form-control" name="telpon" value="{{$murid->telpon}}">
                            @error('telpon')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">email</label>
                            <input type="email" class="form-control" name="email" value="{{$murid->email}}">
                             @error('email')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                         <div class="form-grup">
                            <label for="">nama pengguna</label>
                            <select name="id_kelas" class="form-control" id="">
                                @foreach($kelas as $data)
                                <option value="{{$data->id}}"{{$data->id == $murid->id_kelas ? 'selected' :''}}>{{$data->nama_kelas}}</option>
                                @endforeach
                            </select>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">update</button>
                         <a href="{{route('murid.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
