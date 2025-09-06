@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3>{{ $contentType->name }}</h3>
    <p class="text-muted">Slug: {{ $contentType->slug }}</p>
  </div>
  <div>
    <a href="{{ route('admin.content-types.entries.index', $contentType->id) }}" class="btn btn-primary">Lihat Entries</a>
    <a href="{{ route('admin.content-types.edit', $contentType->id) }}" class="btn btn-secondary">Edit Content Type</a>
  </div>
</div>

<hr>
<h5>Fields</h5>
<table class="table table-sm">
  <thead>
    <tr><th>Nama</th><th>Key</th><th>Tipe</th><th>Required</th><th>Aksi</th></tr>
  </thead>
  <tbody>
    @foreach($contentType->fields as $field)
      <tr>
        <td>{{ $field->name }}</td>
        <td>{{ $field->key }}</td>
        <td>{{ $field->type }}</td>
        <td>{{ $field->required ? 'Yes' : 'No' }}</td>
        <td>
          <form action="{{ route('admin.content-types.fields.destroy', [$contentType->id, $field->id]) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus field?')">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<h6>Tambah Field</h6>
<form method="POST" action="{{ route('admin.content-types.fields.store', $contentType->id) }}">
  @csrf
  <div class="form-row">
    <div class="form-group col-md-4">
      <input name="name" placeholder="Label (e.g. Title)" class="form-control" required>
    </div>
    <div class="form-group col-md-3">
      <input name="key" placeholder="key (e.g. title)" class="form-control" required>
    </div>
    <div class="form-group col-md-3">
      <select name="type" class="form-control">
        <option value="string">String</option>
        <option value="text">Text</option>
        <option value="markdown">Markdown</option>
        <option value="number">Number</option>
        <option value="boolean">Boolean</option>
        <option value="datetime">Datetime</option>
      </select>
    </div>
    <div class="form-group col-md-2">
      <div class="form-check">
        <input type="checkbox" class="form-check-input" name="required" id="requiredCheck">
        <label class="form-check-label" for="requiredCheck">Required</label>
      </div>
    </div>
  </div>
  <button class="btn btn-sm btn-success">Tambah Field</button>
</form>
@endsection
