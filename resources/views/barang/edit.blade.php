@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">edit Data pengguna</div>
                <div class="card-body">
                    <form action="{{route('barang.update', $barang->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label  class="form-label">nama_barang</label>
                            <input type="text" class="form-control" name="nama_barang" value="{{$barang->nama_barang}}">
                        </div>
                         <div class="mb-3">
                            <label  class="form-label">merk</label>
                            <input type="text" class="form-control" name="merk" value="{{$barang->merk}}">
                        </div>
                         <div class="mb-3">
                            <label  class="form-label">harga</label>
                            <input type="number" class="form-control" name="harga" value="{{$barang->harga}}">
                        </div>
                         <div class="mb-3">
                            <label  class="form-label">stok</label>
                            <input type="number" class="form-control" name="stok" value="{{$barang->stok}}">
                        </div>
                        <button type="submit" class="btn btn-primary">save</button>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
