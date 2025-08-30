<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — Aplikasi</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <main class="d-flex align-items-center justify-content-center vh-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4">
          <!-- Card -->
          <div class="card shadow-sm">
            <div class="card-body p-4">
              <h4 class="card-title mb-3 text-center">Masuk</h4>

              <!-- Success message -->
              @if(session('success'))
                <div class="alert alert-success alert-sm" role="alert">{{ session('success') }}</div>
              @endif

              <!-- Validation errors -->
              @if($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <form method="POST" action="{{ route('auth.login') }}">
                @csrf

                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" name="password" id="password" class="form-control" required minlength="6">
                </div>

                <div class="d-grid mb-2">
                  <button type="submit" class="btn btn-primary">Masuk</button>
                </div>
              </form>
            </div>
          </div>
          <!-- end card -->
        </div>
      </div>
    </div>
  </main>

  <!-- Bootstrap 5 JS (optional for some components) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
