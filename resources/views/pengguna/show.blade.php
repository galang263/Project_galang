@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">show Data Post</div>
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label  class="form-label">nama</label>
                            <input type="text" class="form-control" name="nama" value="{{$penggunas->nama}}" disabled>
                        </div>
                        <a href="{{route('pengguna.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
