@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Edit Content Type</h2>
    <form action="{{ route('admin.content-types.update', $contentType->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Content Type</label>
            <input type="text" name="name" value="{{ old('name', $contentType->name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $contentType->slug) }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.content-types.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
