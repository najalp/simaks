{{-- resources/views/web/home.blade.php --}}
@extends('layouts.web')
@section('title', 'Beranda')
@section('content')

<style>
  .hero .hero-img {
    margin-top: -40px;
  }

  .header .logo .sitename {
    font-size: 25px !important;
    color: white !important;
  }
      .header .logo img {
      max-height: 50px !important; 
    }

  .article-card {
    transition: all 0.3s ease !important;
    border-radius: 12px;
    overflow: hidden;
  }

  .article-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15) !important;
  }

  .card-img {
    height: 250px;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  }

  .article-img {
    transition: transform 0.4s ease;
  }

  .article-card:hover .article-img {
    transform: scale(1.08);
  }

  .article-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .article-card:hover .article-overlay {
    opacity: 1;
  }

  .read-more-btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    font-size: 20px;
    transition: all 0.3s ease;
    text-decoration: none;
  }

  .read-more-btn:hover {
    background: #0d6efd;
    color: white;
    transform: scale(1.1);
  }

  .article-meta {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .article-meta .badge {
    font-size: 0.75rem;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: 500;
  }

  .article-title {
    font-size: 1.25rem;
    font-weight: 700;
    line-height: 1.4;
    min-height: 65px;
    display: flex;
    align-items: center;
  }

  .article-title a {
    transition: color 0.3s ease;
  }

  .article-title a:hover {
    color: #0d6efd;
  }

  .article-excerpt {
    font-size: 0.95rem;
    line-height: 1.6;
  }

  .article-footer .btn-outline-primary {
    transition: all 0.3s ease;
    font-weight: 500;
  }

  .article-footer .btn-outline-primary:hover {
    background: #0d6efd;
    border-color: #0d6efd;
    transform: translateX(3px);
  }

  .empty-state {
    padding: 60px 30px;
    background: linear-gradient(135deg, rgba(245, 247, 250, 0.8) 0%, rgba(195, 207, 226, 0.1) 100%);
    border-radius: 12px;
  }

  .transition-all {
    transition: all 0.3s ease;
  }

  /* Gaya untuk statistik di HERO */
  .hero-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 30px;
    justify-content: center;
  }
  .hero-stat-item {
    background: rgba(255, 255, 255, 0.9);
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    min-width: 120px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease;
  }
  .hero-stat-item:hover {
    transform: translateY(-5px);
  }
  .hero-stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #0d6efd;
    margin-bottom: 5px;
  }
  .hero-stat-label {
    font-size: 0.9rem;
    color: #555;
    font-weight: 500;
  }

  @media (max-width: 768px) {
    .article-title {
      font-size: 1.1rem;
      min-height: 55px;
    }

    .article-excerpt {
      font-size: 0.9rem;
    }

    .read-more-btn {
      width: 45px;
      height: 45px;
      font-size: 18px;
    }

    .hero-stat-number {
      font-size: 1.5rem;
    }

    .hero-stats {
      flex-direction: column;
      align-items: center;
    }
  }
</style>

<section id="hero" class="hero section dark-background">
  @if($hero && $hero->background_map)
    <img src="{{ asset('web/assets/img/' . $hero->background_map) }}" alt="" class="hero-bg" data-aos="fade-in">
  @else
    <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" alt="" class="hero-bg" data-aos="fade-in">
  @endif

  <div class="container">
    <div class="row gy-4 d-flex justify-content-between align-items-center">
      <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
        <h2 data-aos="fade-up">{{ $hero->title ?? 'Wadah Atlet Kalimantan Selatan' }}</h2>
        <p data-aos="fade-up" data-aos-delay="100">{{ $hero->description ?? 'Mendukung perjalanan atlet dari latihan hingga prestasi puncak.' }}</p>

        @if($hero && $hero->button_text)
        <!--<form action="{{ $hero->button_link ?? '#' }}" class="form-search d-flex align-items-stretch mb-3" data-aos="fade-up" data-aos-delay="200">-->
        <!--  <input type="text" class="form-control" placeholder="{{ $hero->search_placeholder ?? 'Cari cabang olahraga atau atlet...' }}">-->
        <!--  <button type="submit" class="btn btn-primary">{{ $hero->button_text }}</button>-->
        <!--</form>-->
        @endif
        <div class="hero-stats mt-4" data-aos="fade-up" data-aos-delay="300">
          <div class="hero-stat-item">
            <span class="hero-stat-number" data-purecounter-start="0" data-purecounter-end="{{ $stats['total_athletes'] }}" data-purecounter-duration="1" class="purecounter">{{ $stats['total_athletes'] }}</span>
            <span class="hero-stat-label">Atlet Terdaftar</span>
          </div>
          <div class="hero-stat-item">
            <span class="hero-stat-number" data-purecounter-start="0" data-purecounter-end="{{ $stats['total_sport_branches'] }}" data-purecounter-duration="1" class="purecounter">{{ $stats['total_sport_branches'] }}</span>
            <span class="hero-stat-label">Cabang Olahraga</span>
          </div>
          <div class="hero-stat-item">
            <span class="hero-stat-number" data-purecounter-start="0" data-purecounter-end="{{ $stats['total_certified_coaches'] }}" data-purecounter-duration="1" class="purecounter">{{ $stats['total_certified_coaches'] }}</span>
            <span class="hero-stat-label">Pelatih Bersertifikat</span>
          </div>
        </div>
      </div>

      <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
        @if($hero && $hero->hero_image)
          <img src="{{ asset('web/assets/img/' . $hero->hero_image) }}" class="img-fluid mb-3 mb-lg-0" alt="{{ $hero->title }}">
        @else
          <img src="{{ asset('web/assets/img/hero-img.svg') }}" class="img-fluid mb-3 mb-lg-0" alt="">
        @endif
      </div>
    </div>
  </div>
</section>
<section id="featured-services" class="featured-services section">
  <div class="container">
    <div class="row gy-4">
      @foreach($featuredServices as $index => $service)
      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
        <div class="icon flex-shrink-0"><i class="{{ $service->icon }}"></i></div>
        <div>
          <h4 class="title">{{ $service->title }}</h4>
          <p class="description">{{ $service->description }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@if($about)
<section id="about" class="about section">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-6 position-relative align-self-start order-lg-last order-first" data-aos="fade-up" data-aos-delay="200">
        @if($about->image)
          <img src="{{ asset('web/assets/img/' . $about->image) }}" class="img-fluid" alt="{{ $about->title }}">
        @else
          <img src="{{ asset('web/assets/img/about.jpg') }}" class="img-fluid" alt="About Us">
        @endif
        
        @if($about->video_url)
          <a href="{{ $about->video_url }}" class="glightbox pulsating-play-btn"></a>
        @endif
      </div>

      <div class="col-lg-6 content order-last order-lg-first" data-aos="fade-up" data-aos-delay="100">
        <h3>{{ $about->title }}</h3>
        <p>{{ $about->description }}</p>
        
        @if($about->features->count() > 0)
        <ul>
          @foreach($about->features as $feature)
          <li>
            <i class="{{ $feature->icon }}"></i>
            <div>
              <h5>{{ $feature->title }}</h5>
              <p>{{ $feature->description }}</p>
            </div>
          </li>
          @endforeach
        </ul>
        @endif
      </div>
    </div>
  </div>
</section>
@endif
<section id="services" class="services section">
  <div class="container section-title" data-aos="fade-up">
    <span>Artikel & Berita<br></span>
    <h2>Artikel & Berita Terbaru</h2>
    <p>Informasi Terbaru Keolahragaan Kalimantan Selatan</p>
  </div>

  <div class="container">
    @if($articles->count() > 0)
      <div class="row gy-4">
        @foreach($articles as $index => $article)
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
          <div class="card article-card h-100 shadow-sm border-0 transition-all">
            <div class="card-img position-relative overflow-hidden">
              @if($article->image)
                <img src="{{ asset('web/assets/img/articles/' . $article->image) }}" 
                     alt="{{ $article->title }}" 
                     class="img-fluid article-img"
                     style="width: 100%; height: 250px; object-fit: cover;">
              @else
                <img src="{{ asset('web/assets/img/service-1.jpg') }}" 
                     alt="{{ $article->title }}" 
                     class="img-fluid article-img"
                     style="width: 100%; height: 250px; object-fit: cover;">
              @endif
              <div class="article-overlay">
                <a href="{{ route('artikel.show', $article->slug) }}" class="read-more-btn">
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>

            <div class="card-body d-flex flex-column">
              <div class="article-meta mb-2">
                <span class="badge bg-primary">
                  <i class="bi bi-calendar3"></i>
                  {{ $article->published_at ? $article->published_at->format('d M Y') : 'Belum dipublikasi' }}
                </span>
              </div>

              <h3 class="article-title mb-3">
                <a href="{{ route('artikel.show', $article->slug) }}" class="text-decoration-none text-dark">
                  {{ Str::limit($article->title, 50) }}
                </a>
              </h3>

              <p class="article-excerpt text-muted flex-grow-1 mb-0">
                {{ Str::limit($article->excerpt ?? strip_tags($article->content), 100) }}
              </p>

              <div class="article-footer mt-3 pt-3 border-top">
                <a href="{{ route('artikel.show', $article->slug) }}" class="btn btn-outline-primary btn-sm">
                  Baca Selengkapnya <i class="bi bi-chevron-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      <div class="text-center mt-5" data-aos="fade-up">
        <a href="{{ route('artikel.index') }}" class="btn btn-primary btn-lg px-5">
          <i class="bi bi-arrow-right"></i> Lihat Semua Artikel
        </a>
      </div>
    @else
      <div class="row">
        <div class="col-12">
          <div class="empty-state text-center py-5">
            <i class="bi bi-newspaper" style="font-size: 5rem; color: #ddd;"></i>
            <h4 class="mt-4 text-muted">Belum Ada Artikel</h4>
            <p class="text-muted">Artikel akan ditampilkan di sini setelah admin menambahkannya</p>
          </div>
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
<section id="features" class="features section">
  <div class="container section-title" data-aos="fade-up">
    <span>Features</span>
    <h2>Features</h2>
    <p>Wadah bagi atlet di Kalimantan Selatan untuk tumbuh, bersinar, dan mengharumkan nama bangsa melalui olahraga.</p>
  </div>

  <div class="container">
    @foreach($features as $index => $feature)
      <div class="row gy-4 align-items-center features-item">
        @if($feature->image_position == 'left')
          <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="{{ ($index + 1) * 100 }}">
            @if($feature->image)
              <img src="{{ asset('web/assets/img/' . $feature->image) }}" class="img-fluid" alt="{{ $feature->title }}">
            @endif
          </div>
        @endif

        <div class="col-md-7 {{ $feature->image_position == 'right' ? 'order-2 order-md-1' : '' }}" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
          <h3>{{ $feature->title }}</h3>
          
          @if($feature->description)
            <p class="fst-italic">{{ $feature->description }}</p>
          @endif

          @if($feature->items && count($feature->items) > 0)
            <ul>
              @foreach($feature->items as $item)
                <li><i class="bi bi-check"></i><span> {{ $item }}</span></li>
              @endforeach
            </ul>
          @endif
        </div>

        @if($feature->image_position == 'right')
          <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="{{ ($index + 1) * 100 }}">
            @if($feature->image)
              <img src="{{ asset('web/assets/img/' . $feature->image) }}" class="img-fluid" alt="{{ $feature->title }}">
            @endif
          </div>
        @endif
      </div>
    @endforeach
  </div>
</section>
<section id="testimonials" class="testimonials section dark-background">
  <img src="{{ asset('web/assets/img/123.jpg') }}" class="testimonials-bg" alt="">

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": "auto",
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          }
        }
      </script>
      <div class="swiper-wrapper">
        @foreach($testimonials as $testimonial)
        <div class="swiper-slide">
          <div class="testimonial-item">
            @if($testimonial->image)
              <img src="{{ asset('web/assets/img/testimonials/' . $testimonial->image) }}" class="testimonial-img" alt="{{ $testimonial->name }}">
            @else
              <img src="{{ asset('web/assets/img/testimonials/testimonials-1.jpg') }}" class="testimonial-img" alt="{{ $testimonial->name }}">
            @endif
            
            <h3>{{ $testimonial->name }}</h3>
            <h4>{{ $testimonial->position }}</h4>
            
            <div class="stars">
              @for($i = 1; $i <= 5; $i++)
                <i class="bi bi-star-fill" style="{{ $i <= $testimonial->rating ? '' : 'color: #444;' }}"></i>
              @endfor
            </div>
            
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>{{ $testimonial->content }}</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
          </div>
        </div>
        @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</section>

<section id="faq" class="faq section">
  <div class="container section-title" data-aos="fade-up">
    <span>Pertanyaan yang Sering Diajukan</span>
    <h2>Pertanyaan yang Sering Diajukan</h2>
    <p>Dukung perjalanan atlet Indonesia dari latihan hingga prestasi puncak dengan layanan terstruktur, komunitas aktif, dan akses ke pelatih profesional.</p>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="faq-container">
          @foreach($faqs as $index => $faq)
          <div class="faq-item {{ $index == 0 ? 'faq-active' : '' }}" data-aos="fade-up" data-aos-delay="{{ ($index + 2) * 100 }}">
            <i class="faq-icon bi bi-question-circle"></i>
            <h3>{{ $faq->question }}</h3>
            <div class="faq-content">
              <p>{{ $faq->answer }}</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

@endsection