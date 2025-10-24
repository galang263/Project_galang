@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add Data Post</div>
                <div class="card-body">
                    <form action="{{route('barang.store')}}" method="post" enctype="multipart/form-data">
                    @csrf

                        <div class="mb-3">
                            <label  class="form-label">nama barang</label>
                            <input type="text" class="form-control" name="nama_barang" placeholder="nama_barang">
                            @error('nama_barang')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">merk</label>
                            <input type="text" class="form-control" name="merk" placeholder="merk">
                            @error('merk')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">harga</label>
                            <input type="number" class="form-control" name="harga" placeholder="harga">
                            @error('harga')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">stok</label>
                            <input type="number" class="form-control" name="stok" placeholder="stok">
                            @error('stok')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">save</button>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
