<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','CMS Admin')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    .sidebar { min-width: 200px; }
    .content-wrap { margin-left: 220px; }
    .sidebar .nav-link.active { font-weight: 600; }
  </style>
  @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="{{ route('admin.content-types.index') }}">CMS</a>
  <div class="ml-auto">
    @auth
      <span class="mr-3">Hi, {{ auth()->user()->name }}</span>
      <a href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="btn btn-sm btn-outline-secondary">Logout</a>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    @endauth
  </div>
</nav>

<div class="d-flex">
  <div class="sidebar bg-white border-right p-3" style="position:fixed; height:100vh;">
    <h6 class="text-muted">Admin</h6>
    <nav class="nav flex-column">
      <a class="nav-link {{ request()->routeIs('admin.content-types.*') ? 'active' : '' }}" href="{{ route('admin.content-types.index') }}">Content Types</a>
    </nav>
  </div>

  <div class="content-wrap flex-grow-1 p-4" style="width:100%;">
    <div class="container-fluid">
      @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
      @yield('content')
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('tinymce/tinymce.min.js') }}"></script>

<script>
function uploadFile(input, callback) {
  var fd = new FormData();
  fd.append('file', input.files[0]);
  $.ajax({
    url: "{{ route('admin.upload') }}",
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
    method: 'POST',
    data: fd,
    processData: false,
    contentType: false,
    success: function(res) {
      if (callback) callback(res);
      alert('Upload sukses: ' + res.url);
    },
    error: function(err) {
      alert('Upload error');
    }
  });
}

// Init TinyMCE untuk semua textarea id mulai dengan editor_
tinymce.init({
  selector: 'textarea[id^="editor_"]',
  height: 300,
  menubar: false,
  plugins: 'lists link image code',
  toolbar: 'undo redo | bold italic | alignleft aligncenter | bullist numlist | link image | code',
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
      success: function(res) { success(res.url); },
      error: function(err) { failure('Upload gagal'); }
    });
  }
});
</script>

@stack('scripts')
</body>
</html>
