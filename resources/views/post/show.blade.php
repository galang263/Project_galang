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
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="{{$posts->title}}" disabled>
                        </div>
                        <div class="mb-3">
                            <label  class="form-label">Content</label>
                            <input type="text" class="form-control" name="content" value="{{$posts->content}}" disabled>
                        </div>
                         <div class="mb-3">
                            <label  class="form-label">cover</label>
                            <input type="file" class="form-control" name="file" value="{{$posts->file}}" disabled>
                        </div>
                       <div class="mb-3"> 
                            <img src="{{ asset('/images/post/'.$posts->cover)}}" alt="" width="100">
                        </div>
                        <a href="{{route('post.index')}}" class="btn btn-primary">back</a>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
