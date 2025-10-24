@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">edit Data biodata</div>
                <div class="card-body">
                    <form action="{{route('biodata.update', $biodatas->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">nama_lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap" value="{{$biodatas->nama_lengkap}}">
                            @error('nama_lengkap')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">jenis_kelamin</label>
                            <div class="p-1">
                                <input type="radio" id="jk"  name="jenis_kelamin" placeholder="jenis_kelamin" value="{{$biodatas->jenis_kelamin}}">
                                <span for="jk">laki-laki</span>
                            </div>
                            <div class="p-1">
                                <input type="radio" id="jk" name="jenis_kelamin" placeholder="jenis_kelamin" value="{{$biodatas->jenis_kelamin}}">
                                <span for="jk">perempuan</span>
                            </div>
                            @error('jenis_kelamin')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">tanggal_lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir" value="{{$biodatas->tanggal_lahir}}">
                             @error('tanggal_lahir')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">tempat_lahir</label>
                            <input type="text" class="form-control" name="tempat_lahir" value="{{$biodatas->tempat_lahir}}">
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
                           <textarea name="alamat" class="form-control" id="" cols="30" rows="8" placeholder="alamat" value="{{$biodatas->alamat}}" ></textarea>
                           @error('alamat')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">telpon</label>
                            <input type="number" class="form-control" name="telpon" value="{{$biodatas->telpon}}">
                            @error('telpon')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">email</label>
                            <input type="email" class="form-control" name="email" value="{{$biodatas->email}}">
                             @error('email')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                         <div class="mb-3"> 
                            <img src="{{ asset('/images/post/'.$biodatas->cover)}}" alt="" width="100">
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">cover</label>
                            <input type="file" class="form-control" name="cover" placeholder="cover">
                            @error('cover')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">update</button>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
