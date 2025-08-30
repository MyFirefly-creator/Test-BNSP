<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $news->judul }} - Sekolah Unggulan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* === GLOBAL STYLE === */
        body {
            background: linear-gradient(135deg, #eef2ff, #f8faff);
            font-family: 'Poppins', sans-serif;
            color: #2c3e50;
        }

        /* === HERO BERITA === */
        .news-hero {
            background: linear-gradient(120deg, #4e73df, #7b61ff);
            padding: 60px 25px;
            border-radius: 18px;
            color: white;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
            margin-bottom: 40px;
            transition: transform 0.3s ease;
        }

        .news-hero:hover {
            transform: scale(1.015);
        }

        .news-hero h1 {
            font-weight: 800;
            font-size: 2.5rem;
            letter-spacing: 1px;
        }

        .news-hero small {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        /* === GAMBAR UTAMA === */
        .news-img {
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            max-height: 500px;
            object-fit: cover;
            width: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .news-img:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 35px rgba(0,0,0,0.3);
        }

        /* === CARD BERITA === */
        .card {
            border: none;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.18);
        }

        .news-content {
            font-size: 1.1rem;
            line-height: 1.9;
            color: #2c3e50;
        }

        /* === BERITA LAINNYA === */
        .other-news-title {
            font-weight: 700;
            color: #2d3e50;
            margin-bottom: 25px;
            font-size: 1.4rem;
        }

        .card-img-top {
            height: 210px;
            object-fit: cover;
            border-top-left-radius: 18px;
            border-top-right-radius: 18px;
            transition: transform 0.3s ease;
        }

        .card:hover .card-img-top {
            transform: scale(1.05);
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }

        .card-text {
            font-size: 0.92rem;
            color: #555;
            flex-grow: 1;
        }

        /* === TOMBOL KEMBALI === */
        .back-btn {
            border-radius: 10px;
            padding: 8px 15px;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .back-btn:hover {
            transform: translateX(-6px);
            background-color: #e9efff;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.2);
        }

        /* === BUTTON CUSTOM === */
        .btn-primary {
            background: linear-gradient(135deg, #4e73df, #7b61ff);
            border: none;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.25s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3e5fd3, #6a4eff);
            box-shadow: 0 5px 18px rgba(78,115,223,0.5);
        }
    </style>
</head>
<body>
    @include('component.welcome.navbar')

    <div class="container my-5">
        {{-- Tombol Kembali --}}
        <a href="{{ route('news') }}" class="btn btn-outline-secondary mb-4 back-btn">
            ← Kembali
        </a>

        {{-- Hero Judul Berita --}}
        <div class="news-hero text-center">
            <h1 class="fw-bold">{{ $news->judul }}</h1>
            <p class="mb-0">
                <small>Dipublikasikan pada {{ $news->created_at->translatedFormat('d F Y') }}</small>
            </p>
        </div>

        {{-- Konten Berita --}}
        <div class="card p-4 mb-5">
            @if($news->foto)
                <img src="{{ asset('storage/' . $news->foto) }}"
                     class="img-fluid mb-4 news-img"
                     alt="{{ $news->judul }}">
            @endif

            <div class="news-content">
                {!! nl2br(e($news->deskripsi)) !!}
            </div>
        </div>

        {{-- Bagian Berita Lainnya --}}
        @if($otherNews->count() > 0)
            <div class="mt-5">
                <h4 class="other-news-title">Berita Lainnya</h4>
                <div class="row">
                    @foreach($otherNews as $item)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <img src="{{ $item->foto ? asset('storage/' . $item->foto) : 'https://placehold.co/400' }}"
                                    class="card-img-top"
                                    alt="{{ $item->judul }}">
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">{{ Str::limit($item->judul, 40) }}</h6>
                                    <p class="card-text text-muted flex-grow-1">
                                        {{ Str::limit(strip_tags($item->deskripsi), 80) }}
                                    </p>
                                    <a href="{{ route('news.show', $item->id) }}" class="btn btn-primary btn-sm mt-auto">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
