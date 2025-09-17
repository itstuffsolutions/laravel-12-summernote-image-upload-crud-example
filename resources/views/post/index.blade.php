
@extends('layouts.app')
@section('content')
 <h1 class="text-center">Laravel 12 Summernote Image Upload CRUD Example</h1>
        <a href="{{ route('post.create') }}" class="btn btn-primary btn-sm" style="margin-bottom:15px;">
                <span class="glyphicon glyphicon-plus"></span> New Post
            </a>

     @session('success')
      <div class="alert alert-success alert-dismissible fade show">
          <strong>Success!</strong> {{ $value }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      
      </div>
     @endsession

     <table class="table table-striped table-bordered table-hover text-center">
        <thead class="bg-dark">
            <tr>
                <th class="text-center text-white">Title</th>
                <th class="text-center text-white">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($posts as $post)
          <tr>
            <td>{{ $post->title }}</td>
            <td>
               <!-- View button -->
                <a href="{{ route('post.show', $post) }}" class="btn btn-sm btn-success">
                  View
                </a>
             
                <a href="{{ route('post.edit', $post) }}" class="btn btn-sm btn-info">Edit</a> 
                <!-- Delete button -->
                <form action="{{ route('post.destroy', $post) }}" method="POST"  style="display:inline;" onsubmit="return confirm('Delete this post?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">  Delete</button>
                </form>
            
            </td>
            
          </tr>
        @endforeach
        </tbody>
    </table>

      @endsection