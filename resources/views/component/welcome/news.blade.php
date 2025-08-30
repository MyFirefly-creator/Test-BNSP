<!-- News Section -->
<section class="section-padding">
    <div class="container">
        <h2 class="text-center section-title mx-auto">Berita Terbaru</h2>
        <p class="text-center mb-5">Informasi dan berita terbaru dari sekolah kami</p>

        <div class="row">
            @foreach ($news as $item)
                <div class="col-md-4 mb-4">
                    <div class="card card-news h-100">
                        <img src="{{ asset('storage/' . $item->foto) }}" class="card-img-top" alt="{{ $item->judul }}">
                        <div class="card-body">
                            <span class="news-date">
                                <i class="far fa-calendar me-2"></i>{{ $item->created_at->format('d M Y') }}
                            </span>
                            <h5 class="card-title mt-2">{{ $item->judul }}</h5>
                            <p class="card-text">{{ Str::limit($item->isi, 120) }}</p>
                            <a href="" class="btn btn-sm btn-primary-custom">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('news') }}" class="btn btn-outline-primary-custom">Lihat Semua Berita</a>
        </div>
    </div>
</section>
