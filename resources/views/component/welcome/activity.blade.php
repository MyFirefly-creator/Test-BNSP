<section class="section-padding bg-light">
    <div class="container">
        <h2 class="text-center section-title mx-auto">Kegiatan Terbaru</h2>
        <p class="text-center mb-5">Berbagai kegiatan menarik yang telah dilaksanakan di sekolah kami</p>

        <div class="row">
            @foreach ($activities as $item)
                <div class="col-md-4 mb-4">
                    <div class="card card-activity h-100">
                        <img src="{{ asset('storage/' . $item->foto) }}" class="card-img-top" alt="{{ $item->judul }}">
                        <div class="card-body">
                            <div class="activity-icon">
                                <i class="fas fa-medal"></i>
                            </div>
                            <h5 class="card-title">{{ $item->judul }}</h5>
                            <p class="card-text">{{ Str::limit($item->deskripsi, 100) }}</p>
                            <a href="" class="btn btn-sm btn-primary-custom">Baca Selengkapnya</a>
                        </div>
                        <div class="card-footer">
                            <small class="text-muted">
                                <i class="far fa-calendar me-2"></i>{{ $item->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('activity') }}" class="btn btn-outline-primary-custom">Lihat Semua Kegiatan</a>
        </div>
    </div>
</section>
