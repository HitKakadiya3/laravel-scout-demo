@extends('layout')

@section('content')
<form method="GET" action="{{ route('posts.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Search posts..." value="{{ $query }}">
        <button class="btn btn-primary">Search</button>
    </div>
</form>

<a href="{{ route('posts.create') }}" class="btn btn-success mb-3">Create Post</a>

@if($posts->isEmpty())
    <p>No posts found.</p>
@else
    <ul class="list-group">
        @foreach ($posts as $post)
            <li class="list-group-item">
                <h5>{{ $post->title }}</h5>
                <p>{{ $post->body }}</p>
                <form method="POST" action="{{ route('posts.destroy', $post) }}" class="mt-2" onsubmit="return confirm('Delete this post?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
@endif
@endsection
