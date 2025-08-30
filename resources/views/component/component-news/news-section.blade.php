<div class="row m-4" id="news-container">
    @foreach($newsList as $news)
        <div class="col-6 col-sm-4 col-md-2 mb-4" data-category="{{ strtolower($news->kategori ?? 'lainnya') }}">
            <div class="card card-news h-100">
                <img src="{{ $news->foto ? asset('storage/' . $news->foto) : 'https://placehold.co/400' }}" class="card-img-top" alt="{{ $news->judul }}">
                <div class="card-body p-2">
                    <h6 class="card-title mb-1">{{ $news->judul }}</h6>
                    <small class="text-muted">{{ $news->created_at->translatedFormat('d F Y') }}</small>
                    <br>
                    <a href="{{ route('news.show', $news->id) }}" class="btn btn-primary btn-sm mt-2">Show</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Pagination --}}
{{ $newsList->links() }}
