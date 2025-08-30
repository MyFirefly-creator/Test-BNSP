<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage News</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="d-flex">

    @include('admin.component.admin-navbar')

    <div class="flex-grow-1 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Berita</h2>
        <a href="{{ route('manage-news.create') }}" class="btn btn-success">+ Tambah Berita</a>
      </div>
      <div class="card">
        <div class="card-body">
          <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Gambar</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($newsList as $index => $news)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $news->judul }}</td>
                        <td>
                            @if($news->foto)
                                <img src="{{ asset('storage/' . $news->foto) }}" alt="Gambar" width="100" style="border-radius:5px;">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{ Str::limit($news->deskripsi, 50) }}</td>
                        <td>
                            <a href="{{ route('manage-news.edit', $news->id) }}" class="btn btn-sm btn-info">Edit</a>
                            <form action="{{ route('manage-news.destroy', $news->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus berita ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
