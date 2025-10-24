@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add Data Post</div>
                <div class="card-body">
                    <form action="{{route('kelas.store')}}" method="post" enctype="multipart/form-data">
                    @csrf

                        <div class="mb-3">
                            <label  class="form-label">nama kelas</label>
                            <input type="text" class="form-control" name="nama_kelas" placeholder="nama kelas">
                            @error('content')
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
