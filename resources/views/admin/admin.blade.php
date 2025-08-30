<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="d-flex">
    
    @include('admin.component.admin-navbar')

    <div class="flex-grow-1 p-4">
      <h2 class="mb-4">Dashboard</h2>
      <div class="row g-3">
        <div class="col-md-4">
            <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Total Berita</h5>
                <p class="display-6">{{ $totalBerita }}</p>
                <a href="{{ route('manage-news.index') }}" class="btn btn-primary">Kelola</a>
            </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Total Kegiatan</h5>
                <p class="display-6">{{ $totalKegiatan }}</p>
                <a href="" class="btn btn-primary">Kelola</a>
            </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Total Reply</h5>
                <p class="display-6">{{ $totalReply }}</p>
                <a href="" class="btn btn-primary">Kelola</a>
            </div>
            </div>
        </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
