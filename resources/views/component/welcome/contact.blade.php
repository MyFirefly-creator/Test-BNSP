<section class="section-padding bg-light">
    <div class="container">
        <h2 class="text-center section-title mx-auto">Hubungi Kami</h2>
        <p class="text-center mb-5">Silakan menghubungi kami untuk informasi lebih lanjut</p>

        {{-- Pesan Sukses --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-6">
                <form id="contactForm" method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" id="nama" value="{{ old('nama') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Pesan</label>
                        <textarea name="message" class="form-control" id="message" rows="5" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-custom">Kirim Pesan</button>
                </form>
            </div>

            {{-- Informasi Kontak --}}
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Informasi Kontak</h5>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map-marker-alt me-3 text-primary-custom"></i>
                            <div>
                                <h6 class="mb-0">Alamat</h6>
                                <p class="mb-0">Jl. Pendidikan No. 123, Jakarta Selatan</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-phone me-3 text-primary-custom"></i>
                            <div>
                                <h6 class="mb-0">Telepon</h6>
                                <p class="mb-0">(021) 12345678</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope me-3 text-primary-custom"></i>
                            <div>
                                <h6 class="mb-0">Email</h6>
                                <p class="mb-0">info@sekolahunggulan.sch.id</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h6 class="mb-3">Jam Operasional</h6>
                            <p class="mb-1">Senin - Jumat: 07.00 - 16.00 WIB</p>
                            <p class="mb-0">Sabtu: 08.00 - 14.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
