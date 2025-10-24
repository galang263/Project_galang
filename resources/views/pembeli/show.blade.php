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
                            <label  class="form-label">nama_pembeli</label>
                            <input type="text" class="form-control" name="nama_pembeli" value="{{$pembeli->nama_pembeli}}" disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">jenis_kelamin</label>
                            <input type="text" class="form-control" name="jenis_kelamin" value="{{$pembeli->jenis_kelamin}}" disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">telpon</label>
                            <input type="text" class="form-control" name="telpon" value="{{$pembeli->telpon}}" disabled>
                        </div>
                        <a href="{{route('pembeli.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
