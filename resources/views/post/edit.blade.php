@extends('layouts.app')
@section('content')


            <div class="card card-primary mt-3" > 
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Create Post</h3>
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
            <form method="post" action="{{ route('post.update', $post) }}" enctype="multipart/form-data" id="blog">
                @csrf
                @method('PUT')
               
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control"   value="{{ old('title', $post->title) }}" />
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="editor" name="description">{{ old('description', $post->description) }}</textarea>
                </div>
                 <input type="hidden" id="deleted_images" name="deleted_images">

                <div class="form-group mt-2">
                    <button type="submit" class="btn btn-success btn-block">Publish</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
      onMediaDelete : function(target) {
            let imagePath = target[0].src;

            deletedImages.push(imagePath);

            console.log("Deleted:", imagePath);
            console.log("All deleted images:", deletedImages);

            // Update hidden input
            $('#deleted_images').val(JSON.stringify(deletedImages));
              }
    @endpush
    @endsection

