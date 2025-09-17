<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->get();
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
        $request->validate([
             'title' => 'required',
             'description' => 'required'
        ]);

        
  
        Post::create([
            'title' => $request->title,
            'description' => $request->description
            ]);

        return redirect()->route('post.index')->withSuccess( 'Post created successfully');
   
      
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('post.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('post.edit', compact('post'));
    }

     /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
             'title' => 'required',
             'description' => 'required',
             'deleted_images' => 'nullable|string'
        ]);
 
         // decode deleted images
        $deletedImages = json_decode($request->deleted_images, true) ?? [];
 
        // delete files
        if(count($deletedImages)>0){
            foreach ($deletedImages as $path) {
                $file = public_path(parse_url($path, PHP_URL_PATH));
                if (file_exists($file)) {
                    unlink($file);
                }
            }
        }
 
 
        $post->update([
            'title' => $request->title,
            'description' => $request->description
        ]);
        return redirect()->route('post.index')->with('success', 'Post updated successfully');
    }
 

   
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
       $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHtml($post->description, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $images = $dom->getElementsByTagName('img');

        foreach($images as $img) {
            $src = $img->getAttribute('src');
            if (strpos($src, '/uploads/') === 0) {
                $imagePath = public_path() . $src;
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
        }
        $post->delete();
        return redirect()->route('post.index')->with('success', 'Post deleted successfully');
    }

}
