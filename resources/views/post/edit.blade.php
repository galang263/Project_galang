@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">edit Data Post</div>
                <div class="card-body">
                    <form action="{{route('post.update', $posts->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="{{$posts->title}}">
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">Content</label>
                            <input type="text" class="form-control" name="content" value="{{$posts->content}}">
                        </div>
                        <div class="mb-3"> 
                            <img src="{{ asset('/images/post/'.$posts->cover)}}" alt="" width="100">
                        </div>
                         <div class="mb-3">
                            <label  class="form-label">cover</label>
                            <input type="file" class="form-control" name="cover" placeholder="cover">
                            @error('cover')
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
