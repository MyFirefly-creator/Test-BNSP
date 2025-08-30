<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Activity</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="d-flex">

        @include('admin.component.admin-navbar')

    <div class="flex-grow-1 p-4">
      <h2 class="mb-4">Tambah Activity</h2>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="card">
        <div class="card-body">
          <form action="{{ route('manage-activity.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label for="judul" class="form-label">Judul</label>
              <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" required>
            </div>
            <div class="mb-3">
              <label for="foto" class="form-label">Gambar </label>
              <input type="file" name="foto" id="foto" class="form-control">
            </div>
            <div class="mb-3">
              <label for="deskripsi" class="form-label">Deskripsi</label>
              <textarea name="deskripsi" id="deskripsi" rows="5" class="form-control" required>{{ old('deskripsi') }}</textarea>
            </div>
            <div class="d-flex justify-content-between">
              <a href="{{ route('manage-activity.index') }}" class="btn btn-secondary">Kembali</a>
              <button type="submit" class="btn btn-success">Simpan Activity</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
