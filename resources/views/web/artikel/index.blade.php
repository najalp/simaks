{{-- resources/views/web/artikel/index.blade.php --}}
@extends('layouts.web')
@section('title', 'Artikel & Berita')
@section('content')

<section class="page-title dark-background position-relative" style="padding: 100px 0 80px; overflow: hidden;">
  @if($hero && $hero->background_map)
    <img src="{{ asset('web/assets/img/' . $hero->background_map) }}" alt="" class="hero-bg" data-aos="fade-in" style="position: absolute; inset: 0; object-fit: cover; z-index: 0; opacity: 0.3;">
  @else
    <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" alt="" class="hero-bg" data-aos="fade-in" style="position: absolute; inset: 0; object-fit: cover; z-index: 0; opacity: 0.3;">
  @endif

  <div class="container position-relative" style="z-index: 1;">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <h1 class="text-white mb-3" data-aos="fade-up" style="font-size: 3rem; font-weight: 700;">
          Artikel & Berita
        </h1>
        <p class="text-white mb-4" data-aos="fade-up" data-aos-delay="100" style="font-size: 1.1rem; opacity: 0.9;">
          Informasi terbaru seputar logistik, pengiriman, dan layanan kami
        </p>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb justify-content-center bg-transparent mb-0">
            <li class="breadcrumb-item">
              <a href="{{ route('home') }}" class="text-white text-decoration-none">
                <i class="bi bi-house-door me-1"></i> Home
              </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page" style="opacity: 0.8;">
              Artikel
            </li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>
<section id="artikel-list" class="artikel-list section" style="padding: 80px 0;">
  <div class="container">
    @if($articles->count() > 0)
      <div class="row gy-4">
        @foreach($articles as $index => $article)
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
          <div class="card h-100 border-0 shadow-sm" style="transition: all 0.3s ease;">
            <div class="card-img position-relative overflow-hidden">
              @if($article->image)
                <img src="{{ asset('web/assets/img/articles/' . $article->image) }}" 
                     alt="{{ $article->title }}" 
                     class="img-fluid w-100"
                     style="height: 250px; object-fit: cover;">
              @else
                <img src="{{ asset('web/assets/img/service-1.jpg') }}" 
                     alt="{{ $article->title }}" 
                     class="img-fluid w-100"
                     style="height: 250px; object-fit: cover;">
              @endif
              <div class="position-absolute top-0 start-0 m-3">
                <span class="badge bg-primary">
                  <i class="bi bi-newspaper me-1"></i> Artikel
                </span>
              </div>
            </div>
            
            <div class="card-body d-flex flex-column">
              <div class="text-muted small mb-2">
                <i class="bi bi-calendar me-1"></i> 
                {{ $article->published_at ? $article->published_at->format('d M Y') : 'Belum dipublikasi' }}
              </div>
              <h3 class="h5 mb-3">
                <a href="{{ route('artikel.show', $article->slug) }}" 
                   class="text-decoration-none text-dark stretched-link"
                   style="transition: color 0.3s ease;">
                  {{ Str::limit($article->title, 60) }}
                </a>
              </h3>
              <p class="text-muted mb-3 flex-grow-1">
                {{ Str::limit($article->excerpt ?? strip_tags($article->content), 120) }}
              </p>
              <div class="mt-auto">
                <span class="text-primary small">
                  Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      <div class="row mt-5" data-aos="fade-up">
        <div class="col-12">
          <div class="d-flex justify-content-center">
            {{ $articles->links() }}
          </div>
        </div>
      </div>
    @else
      <div class="row">
        <div class="col-12 text-center py-5">
          <i class="bi bi-newspaper" style="font-size: 5rem; color: #ccc;"></i>
          <h4 class="mt-4 text-muted">Belum Ada Artikel</h4>
          <p class="text-muted mb-4">Artikel akan ditampilkan di sini setelah admin menambahkannya</p>
          <a href="{{ route('home') }}" class="btn btn-primary">
            <i class="bi bi-house me-2"></i> Kembali ke Beranda
          </a>
        </div>
      </div>
    @endif
  </div>
</section>
@if($cta)
<section id="call-to-action" class="call-to-action section dark-background">
  @if($cta->background_image)
    <img src="{{ asset('web/assets/img/' . $cta->background_image) }}" alt="">
  @else
    <img src="{{ asset('web/assets/img/cta-bg.jpg') }}" alt="">
  @endif

  <div class="container">
    <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
      <div class="col-xl-10">
        <div class="text-center">
          <h3>{{ $cta->title }}</h3>
          <p>{{ $cta->description }}</p>
          <a class="cta-btn" href="{{ $cta->button_link }}">{{ $cta->button_text }}</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

<style>
/* Card Hover Effect */
.artikel-list .card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
}

.artikel-list .card:hover h3 a {
  color: #0d6efd !important;
}

/* Image Zoom on Hover */
.artikel-list .card-img img {
  transition: transform 0.3s ease;
}

.artikel-list .card:hover .card-img img {
  transform: scale(1.05);
}

/* Breadcrumb Custom Style */
.breadcrumb-item + .breadcrumb-item::before {
  color: rgba(255, 255, 255, 0.5);
}

/* Pagination Custom Style */
.pagination {
  gap: 5px;
}

.pagination .page-link {
  border-radius: 5px;
  border: 1px solid #dee2e6;
  color: #0d6efd;
  padding: 8px 15px;
}

.pagination .page-link:hover {
  background-color: #0d6efd;
  color: white;
  border-color: #0d6efd;
}

.pagination .active .page-link {
  background-color: #0d6efd;
  border-color: #0d6efd;
}
</style>

@endsection