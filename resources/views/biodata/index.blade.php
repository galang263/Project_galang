@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-15">
            <div class="card">
                <div class="card-header">Data biodata</div>

                <div class="card-body">
                  @if(session('success'))
                  <div class="alert alert-succsess alert-dismissible fade show" role="alert">
                    {{session('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div >
                  @endif
                    <a href="{{route('biodata.create')}}"  class="btn btn-primary"> Add</a>
                    <table class="table">
  <thead>
    <tr>
       
      <th scope="col">no</th>
      <th scope="col">nama_lengkap</th>
      <th scope="col">jenis_kelamin</th>
      <th scope="col">tanggal_lahir</th>
      <th scope="col">tempat_lahir</th>
      <th scope="col">agama</th>
      <th scope="col">alamat</th>
      <th scope="col">telpon</th>
      <th scope="col">email</th>
      <th scope="col">cover</th>
    </tr>
  </thead>
  <tbody>
    @php $no =1; @endphp
    @foreach($biodatas as $data)
    <tr>
    <th>{{$no++}}</th>
      <td>{{$data->nama_lengkap}}</td>
      <td>{{$data->jenis_kelamin}}</td>
      <td>{{$data->tanggal_lahir}}</td>
      <td>{{$data->tempat_lahir}}</td>
      <td>{{$data->agama}}</td>
      <td>{{$data->alamat}}</td>
      <td>{{$data->telpon}}</td>
      <td>{{$data->email}}</td>
      {{-- <td>{{$data->cover}}</td> --}}
      <td><img src="{{ asset('/images/biodata/'.$data->cover)}}" alt="" width="100"></td>
      <td><a href="{{route('biodata.edit', $data->id)}}"  class="btn btn-primary">Edit</a>
        <a href="{{route('biodata.show', $data->id)}}"  class="btn btn-warning"> Show</a>
      <form action="{{route('biodata.destroy', $data->id)}}" method="POST">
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