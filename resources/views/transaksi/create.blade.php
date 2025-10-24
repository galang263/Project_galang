@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add Data Post</div>
                <div class="card-body">
                    <form action="{{route('transaksi.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                        <div class="mb-3">
                            <label  class="form-label">tanggal_transaksi</label>
                            <input type="date" class="form-control" name="tanggal_transaksi" placeholder="tanggal_transaksi">
                            @error('tanggal_transaksi')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">jumlah</label>
                            <input type="number" class="form-control" name="jumlah" placeholder="jumlah">
                            @error('jumlah')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">total_harga</label>
                            <input type="number" class="form-control" name="total_harga" placeholder="total_harga">
                            @error('total_harga')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="form-grup">
                            <label for="">nama barang</label>
                            <select name="id_barang" class="form-control" id="">
                                @foreach($barang as $data)
                                <option value="{{$data->id}}">{{$data->nama_barang}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-grup">
                            <label for="">nama pembeli</label>
                            <select name="id_pembeli" class="form-control" id="">
                                @foreach($pembeli as $data)
                                <option value="{{$data->id}}">{{$data->nama_pembeli}}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">save</button>
                        <a href="{{route('transaksi.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection