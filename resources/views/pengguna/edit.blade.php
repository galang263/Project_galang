@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">edit Data pengguna</div>
                <div class="card-body">
                    <form action="{{route('pengguna.update', $penggunas->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label  class="form-label">nama</label>
                            <input type="text" class="form-control" name="nama" value="{{$penggunas->nama}}">
                        </div>
                         {{-- <div class="mb-3">
                            <label  class="form-label">cover</label>
                            <input type="file" class="form-control" name="cover" placeholder="cover">
                            @error('cover')
                                <small style="color: rebeccapurple">{{$message}}</small>
                            @enderror
                        </div> --}}
                        <button type="submit" class="btn btn-primary">save</button>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
