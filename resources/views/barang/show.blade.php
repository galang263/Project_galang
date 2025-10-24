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
                            <label  class="form-label">nama_barang</label>
                            <input type="text" class="form-control" name="nama_barang" value="{{$barang->nama_barang}}" disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">merk</label>
                            <input type="text" class="form-control" name="merk" value="{{$barang->merk}}" disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">harga</label>
                            <input type="number" class="form-control" name="harga" value="{{$barang->harga}}" disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">stok</label>
                            <input type="text" class="form-control" name="stok" value="{{$barang->stok}}" disabled>
                        </div>
                        <a href="{{route('barang.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
