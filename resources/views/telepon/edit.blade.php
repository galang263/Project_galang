@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">edit Data pengguna</div>
                <div class="card-body">
                    <form action="{{route('telepon.update', $telepon->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label  class="form-label">nomor</label>
                            <input type="text" class="form-control" name="nomor" value="{{$telepon->nomor}}">
                        </div>
                         <div class="form-grup">
                            <label for="">nama pengguna</label>
                            <select name="id_pengguna" class="form-control" id="">
                                @foreach($pengguna as $data)
                                <option value="{{$data->id}}"{{$data->id == $telepon->id_pengguna ? 'selected' :''}}>{{$data->nama}}</option>
                                @endforeach
                            </select>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">update</button>
                         <a href="{{route('telepon.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
