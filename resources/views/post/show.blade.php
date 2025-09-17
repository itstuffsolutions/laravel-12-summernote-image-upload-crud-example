@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">{{ $post->title }}</h3>
                </div>
                <div class="card-body">
                    {!! $post->description !!}
                </div>
            </div>

            <a href="{{ route('post.index') }}" class="btn btn-secondary mt-3">Back to Posts</a>

        </div>
    </div>
</div>
@endsection
