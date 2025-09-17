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

                    <form method="post" action="{{ route('post.store') }}" enctype="multipart/form-data" id="blog">
                        @csrf
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}"/>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea id="editor" name="description" class="form-control">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success btn-block">Publish</button>
                        </div>
                    </form>

                </div>
            </div>

@endsection
