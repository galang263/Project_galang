<?php

namespace App\Http\Controllers;

use App\Models\post;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = post::all();
        return view('post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
        [
            'title' => 'required|string|max:225',
            'content' => 'required|string|max:225',
        ],
        [
            'title.min:10' => 'title tidak oleh kosong',
            'content.required' => 'content tidak boleh kosong',
        ]);
        
        
            $posts =new post;
            $posts->title = $request->title;
            $posts->content = $request->content;
            $posts->cover = $request->cover;

            if($request->hasfile('cover')) {
                $img = $request->file('cover');
                $name = rand(1000, 9999).$img->getClientOriginalName();
                $img->move('images/post', $name);
                $posts->cover = $name;
            }
        
            $posts->save();

            session()->flash('success', 'data berhasil di tambahkan');

            return redirect()->route('post.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $posts = Post::findOrFail($id);
        return view('post.show', compact('posts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $posts = Post::findOrFail($id);
        return view('post.edit', compact('posts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {


        $posts = Post::findOrFail($id);
        $posts->title = $request->title;
        $posts->content = $request->content;
         if($request->hasfile('cover')) {
                $img = $request->file('cover');
                $name = rand(1000, 9999).$img->getClientOriginalName();
                $img->move('images/post', $name);
                $posts->cover = $name;
            }
        $posts->save();


            session()->flash('success', 'data berhasil di update');
            return redirect()->route('post.index');
         
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $posts = post::findOrFail($id);
        if($posts->cover)
            $filePath=public_Path('images/post'.$posts->cover);
        if(file::exists($filePath)) {
            (file::delete($filePath));
        }
        $posts->delete();
        return redirect()->route('post.index')->with('success', 'data berhasil di hapus');
    }
}
