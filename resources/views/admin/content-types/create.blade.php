@extends('layouts.app')
@section('content')
<h3>Buat Content Type</h3>
<form method="POST" action="{{ route('admin.content-types.store') }}">
  @csrf
  <div class="form-group">
    <label>Nama</label>
    <input name="name" class="form-control" value="{{ old('name') }}" required>
  </div>
  <div class="form-group">
    <label>Slug (opsional)</label>
    <input name="slug" class="form-control" value="{{ old('slug') }}">
    <small class="form-text text-muted">Jika kosong, akan di-generate dari nama.</small>
  </div>
  <button class="btn btn-primary">Simpan</button>
</form>
@endsection
