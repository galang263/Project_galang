@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">edit Data pengguna</div>
                <div class="card-body">
                    <form action="{{route('transaksi.update', $transaksi->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label  class="form-label">tanggal_transaksi</label>
                            <input type="date" class="form-control" name="tanggal_transaksi" value="{{$transaksi->tanggal_transaksi}}">
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">jumlah</label>
                            <input type="number" class="form-control" name="jumlah" value="{{$transaksi->jumlah}}">
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">total_harga</label>
                            <input type="number" class="form-control" name="total_harga" value="{{$transaksi->total_harga}}">
                        </div>
                         <div class="form-grup">
                            <label for="">nama barang</label>
                            <select name="id_barang" class="form-control" id="">
                                @foreach($barang as $data)
                                <option value="{{$data->id}}"{{$data->id == $transaksi->id_barang ? 'selected' :''}}>{{$data->nama_barang}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-grup">
                            <label for="">nama pemebeli</label>
                            <select name="id_pembeli" class="form-control" id="">
                                @foreach($pembeli as $data)
                                <option value="{{$data->id}}"{{$data->id == $transaksi->id_pembeli ? 'selected' :''}}>{{$data->nama_pembeli}}</option>
                                @endforeach
                            </select>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">update</button>
                         <a href="{{route('transaksi.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
