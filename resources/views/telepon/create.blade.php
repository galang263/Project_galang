@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add Data Post</div>
                <div class="card-body">
                    <form action="{{route('telepon.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                        <div class="mb-3">
                            <label  class="form-label">nomor</label>
                            <input type="text" class="form-control" name="nomor" placeholder="nomor">
                            @error('nomor')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="form-grup">
                            <label for="">nama pengguna</label>
                            <select name="id_pengguna" class="form-control" id="">
                                @foreach($pengguna as $data)
                                <option value="{{$data->id}}">{{$data->nama}}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">save</button>
                        <a href="{{route('telepon.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection