@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">edit Data pengguna</div>
                <div class="card-body">
                    <form action="{{route('pembeli.update', $pembeli->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label  class="form-label">nama_pembeli</label>
                            <input type="text" class="form-control" name="nama_pembeli" value="{{$pembeli->nama_pembeli}}">
                        </div>
                         <div class="mb-3">
                            <label  class="form-label">jenis_kelamin</label>
                            <input type="text" class="form-control" name="jenis_kelamin" value="{{$pembeli->jenis_kelamin}}">
                        </div>
                         <div class="mb-3">
                            <label  class="form-label">telpon</label>
                            <input type="text" class="form-control" name="telpon" value="{{$pembeli->telpon}}">
                        </div>
                        <button type="submit" class="btn btn-primary">save</button>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
