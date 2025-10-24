@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add Data Post</div>
                <div class="card-body">
                    <form action="{{route('pembeli.store')}}" method="post" enctype="multipart/form-data">
                    @csrf

                        <div class="mb-3">
                            <label  class="form-label">nama_pembeli</label>
                            <input type="text" class="form-control" name="nama_pembeli" placeholder="nama_pembeli">
                            @error('nama_pembeli')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">jenis_kelamin</label>
                            <div class="p-1">
                                <input type="radio" id="jk"  name="jenis_kelamin" placeholder="jenis_kelamin" value="laki-laki">
                                <span for="jk">laki-laki</span>
                            </div>
                            <div class="p-1">
                                <input type="radio" id="jk" name="jenis_kelamin" placeholder="jenis_kelamin" value="perempuan ">
                                <span for="jk">perempuan</span>
                            </div>
                            @error('jenis_kelamin')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">telpon</label>
                            <input type="text" class="form-control" name="telpon" placeholder="telpon">
                            @error('telpon')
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
