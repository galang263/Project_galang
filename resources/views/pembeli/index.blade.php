@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Data pembeli</div>

                <div class="card-body">
                  @if(session('success'))
                  <div class="alert alert-succsess alert-dismissible fade show" role="alert">
                    {{session('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div >
                  @endif
                    <a href="{{route('pembeli.create')}}"  class="btn btn-primary"> Add</a>
                    <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">nama pembeli</th>
      <th scope="col">jenis kelamin</th>
      <th scope="col">telpon</th>
      <th scope="col">action</th>
    </tr>
  </thead>
  <tbody>
    @php $no =1; @endphp
    @foreach($pembeli as $data)
    <tr>
    <th>{{$no++}}</th>
      <td>{{$data->nama_pembeli}}</td>
      <td>{{$data->jenis_kelamin}}</td>
      <td>{{$data->telpon}}</td>
      <td><a href="{{route('pembeli.edit', $data->id)}}"  class="btn btn-primary">Edit</a>
        <a href="{{route('pembeli.show', $data->id)}}"  class="btn btn-warning"> Show</a>
        {{--  --}}
      <form action="{{route('pembeli.destroy', $data->id)}}" method="POST">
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
