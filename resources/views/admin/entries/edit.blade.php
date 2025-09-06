@extends('layouts.app')
@section('content')
<h3>Edit Entry — {{ $content_type->name }}</h3>

<form method="POST" action="{{ route('admin.content-types.entries.update', [$content_type->id, $entry->id]) }}" enctype="multipart/form-data">
  @csrf @method('PUT')

  <div class="form-group">
    <label>Slug</label>
    <input name="slug" class="form-control" value="{{ old('slug', $entry->slug) }}">
  </div>

  @foreach($fields as $field)
    <div class="form-group">
      <label>{{ $field->name }}</label>
      @php $val = old($field->key, $entry->data[$field->key] ?? '') @endphp

      @if(in_array($field->type, ['string','number']))
        <input type="{{ $field->type=='number'?'number':'text' }}" name="{{ $field->key }}" class="form-control" value="{{ $val }}">
      @elseif(in_array($field->type, ['text','markdown']))
        <textarea id="editor_{{ $field->key }}" name="{{ $field->key }}" class="form-control">{{ $val }}</textarea>
      @elseif($field->type === 'boolean')
        <div class="form-check">
          <input type="checkbox" class="form-check-input" name="{{ $field->key }}" {{ $val ? 'checked':'' }}>
          <label class="form-check-label">{{ $field->name }}</label>
        </div>
      @elseif($field->type === 'datetime')
        <input type="datetime-local" name="{{ $field->key }}" class="form-control" value="{{ $val ? \Carbon\Carbon::parse($val)->format('Y-m-d\TH:i') : '' }}">
      @endif
    </div>
  @endforeach

  <div class="form-row">
    <div class="form-group col-md-6">
      <label>Publish at</label>
      <input type="datetime-local" name="publish_at" class="form-control" value="{{ optional($entry->publish_at)->format('Y-m-d\TH:i') }}">
    </div>
    <div class="form-group col-md-6">
      <label>Status</label>
      <select name="status" class="form-control">
        <option value="draft" {{ $entry->status==='draft'?'selected':'' }}>Draft</option>
        <option value="published" {{ $entry->status==='published'?'selected':'' }}>Publish</option>
        <option value="scheduled" {{ $entry->status==='scheduled'?'selected':'' }}>Scheduled</option>
      </select>
    </div>
  </div>

  <button class="btn btn-primary">Update</button>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  tinymce.init({
    selector: 'textarea[id^="editor_"]',
    height: 300,
    menubar: true,
    plugins: 'lists link image code',
    toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | code',
    relative_urls: false,
    images_upload_handler: function (blobInfo, success, failure) {
      var fd = new FormData();
      fd.append('file', blobInfo.blob(), blobInfo.filename());

      $.ajax({
        url: "{{ route('admin.upload') }}",
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        success: function(res) { success(res.location); },
        error: function() { failure('Upload gagal'); }
      });
    }
  });
});
</script>
@endpush
