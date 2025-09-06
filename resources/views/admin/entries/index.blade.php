@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Entries — {{ $content_type->name }}</h3>
  <a href="{{ route('admin.content-types.entries.create', $content_type->id) }}" class="btn btn-primary">Buat Entry</a>
</div>

<table class="table table-sm">
  <thead>
    <tr>
      <th>Title</th>
      <th>Slug</th>
      <th>Status</th>
      <th>Publish At</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($entries as $e)
    <tr>
      <td>{{ $e->data['title'] ?? '-' }}</td>
      <td>{{ $e->slug }}</td>
      <td>{{ $e->status }}</td>
      <td>{{ optional($e->publish_at)->toDateTimeString() }}</td>
      <td>
        <a href="{{ route('admin.content-types.entries.edit', [$content_type->id, $e->id]) }}" class="btn btn-sm btn-secondary">Edit</a>
        <form action="{{ route('admin.content-types.entries.destroy', [$content_type->id, $e->id]) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus entry?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

{{ $entries->links() }}
@endsection
