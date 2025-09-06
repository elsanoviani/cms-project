@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Content Types</h3>
  <a href="{{ route('admin.content-types.create') }}" class="btn btn-primary">Buat Content Type</a>
</div>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>#</th>
      <th>Nama</th>
      <th>Slug</th>
      <th>Entries</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($cts as $ct)
    <tr>
      <td>{{ $loop->iteration + ($cts->currentPage()-1)*$cts->perPage() }}</td>
      <td><a href="{{ route('admin.content-types.show', $ct->id) }}">{{ $ct->name }}</a></td>
      <td>{{ $ct->slug }}</td>
      <td>{{ $ct->entries_count }}</td>
      <td>
        <a href="{{ route('admin.content-types.edit', $ct->id) }}" class="btn btn-sm btn-secondary">Edit</a>
        <form action="{{ route('admin.content-types.destroy', $ct->id) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

{{ $cts->links() }}
@endsection
