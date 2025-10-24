@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">show Data Post</div>
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label  class="form-label">nama kelas</label>
                            <input type="text" class="form-control" name="nama" value="{{$murid->nama_lengkap}}" disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">jenis_kelamin</label>
                            <input type="text" class="form-control" name="content" value="{{$murid->jenis_kelamin}}"disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">tanggal_lahir</label>
                            <input type="text" class="form-control" name="content" value="{{$murid->tanggal_lahir}}"disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">tempat_lahir</label>
                            <input type="text" class="form-control" name="content" value="{{$murid->tempat_lahir}}"disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">agama</label>
                            <input type="text" class="form-control" name="content" value="{{$murid->agama}}"disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">alamat</label>
                            <input type="text" class="form-control" name="content" value="{{$murid->alamat}}"disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">telpon</label>
                            <input type="text" class="form-control" name="content" value="{{$murid->telpon}}"disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">email</label>
                            <input type="text" class="form-control" name="content" value="{{$murid->email}}"disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">id_kelas</label>
                            <input type="text" class="form-control" name="nama" value="{{$murid->kelas->nama_kelas}}" disabled>
                        </div>
                        <a href="{{route('murid.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
