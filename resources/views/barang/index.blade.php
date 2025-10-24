@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Data barang</div>

                <div class="card-body">
                  @if(session('success'))
                  <div class="alert alert-succsess alert-dismissible fade show" role="alert">
                    {{session('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div >
                  @endif
                    <a href="{{route('barang.create')}}"  class="btn btn-primary"> Add</a>
                    <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">nama barang</th>
      <th scope="col">merk</th>
      <th scope="col">harga</th>
      <th scope="col">stok</th>
      <th scope="col">action</th>
    </tr>
  </thead>
  <tbody>
    @php $no =1; @endphp
    @foreach($barang as $data)
    <tr>
    <th>{{$no++}}</th>
      <td>{{$data->nama_barang}}</td>
      <td>{{$data->merk}}</td>
      <td>{{$data->harga}}</td>
      <td>{{$data->stok}}</td>
      <td><a href="{{route('barang.edit', $data->id)}}"  class="btn btn-primary">Edit</a>
        <a href="{{route('barang.show', $data->id)}}"  class="btn btn-warning"> Show</a>
        {{--  --}}
      <form action="{{route('barang.destroy', $data->id)}}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('apakah anda yakin')">delete</button>
            </form>
    </td>
    </tr>
     @endforeach
  </tbody>
</table>  
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
