@extends('layout')

@section('content')
<form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Body</label>
        <textarea name="body" class="form-control" rows="5" required></textarea>
    </div>
    <button class="btn btn-primary">Save Post</button>
</form>
@endsection
