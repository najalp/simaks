{{-- resources/views/web/artikel/show.blade.php --}}
@extends('layouts.web')
@section('title', $article->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('web/assets/css/main.css') }}">
<style>
  .article-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #2c3e50;
  }
  .article-content p {
    margin-bottom: 1.5rem;
  }
  .article-content h2, .article-content h3 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 600;
  }
  .article-content img {
    border-radius: 12px;
    margin: 2rem 0;
  }
  .article-content a {
    color: #0066cc;
    text-decoration: underline;
  }
  .meta-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    font-size: 0.95rem;
  }
  .post-item:hover img {
    transform: scale(1.05);
  }
  .post-item h4 a:hover {
    color: #0066cc !important;
  }
  .btn-share {
    transition: all 0.3s ease;
  }
  .btn-share:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }
  .widget-modern {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
  }
  
  .excerpt-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 1.5rem;
    color: white;
    border: none;
  }
  .excerpt-box i {
    font-size: 1.8rem;
    opacity: 0.9;
  }
</style>
@endpush

@section('content')
<section class="page-title dark-background position-relative" style="padding: 120px 0 100px; overflow: hidden;">
  @if($hero && $hero->background_map)
    <img src="{{ asset('web/assets/img/' . $hero->background_map) }}" alt="" class="hero-bg" data-aos="fade-in" style="position: absolute; inset: 0; object-fit: cover; z-index: 0; opacity: 0.3;">
  @else
    <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" alt="" class="hero-bg" data-aos="fade-in" style="position: absolute; inset: 0; object-fit: cover; z-index: 0; opacity: 0.3;">
  @endif

  <div class="container position-relative" style="z-index: 1;">
    <div class="row justify-content-center text-center">
      <div class="col-lg-10">
        <div class="mb-3" data-aos="fade-up">
          <span class="meta-badge">
            <i class="bi bi-bookmark-fill"></i>
            <span>Artikel</span>
          </span>
        </div>
        <h1 class="text-white mb-4" data-aos="fade-up" data-aos-delay="100" style="font-size: 2.8rem; font-weight: 700; line-height: 1.3;">
          {{ $article->title }}
        </h1>
        <div class="d-flex justify-content-center align-items-center gap-4 text-white mb-4" data-aos="fade-up" data-aos-delay="200" style="opacity: 0.9; font-size: 0.95rem;">
          <span class="meta-badge">
            <i class="bi bi-calendar-event"></i>
            <time datetime="{{ $article->published_at->format('Y-m-d') }}">
              {{ $article->published_at->format('d F Y') }}
            </time>
          </span>
          <span class="meta-badge">
            <i class="bi bi-clock"></i>
            <span>{{ ceil(str_word_count(strip_tags($article->content)) / 200) }} min read</span>
          </span>
        </div>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
          <ol class="breadcrumb justify-content-center bg-transparent mb-0">
            <li class="breadcrumb-item">
              <a href="{{ route('home') }}" class="text-white text-decoration-none">
                <i class="bi bi-house-door"></i>
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('artikel.index') }}" class="text-white text-decoration-none">
                Artikel
              </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page" style="opacity: 0.8;">
              {{ Str::limit($article->title, 40) }}
            </li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</section>
<section class="section" style="padding: 80px 0; background: #f8f9fa;">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <article class="bg-white rounded-4 shadow-sm overflow-hidden mb-4" data-aos="fade-up">
          @if($article->image)
          <div class="position-relative">
            <img src="{{ asset('web/assets/img/articles/' . $article->image) }}" 
                 alt="{{ $article->title }}" 
                 class="img-fluid w-100"
                 style="height: auto; max-height: 500px; object-fit: cover;">
          </div>
          @endif
          <div class="p-4 p-md-5">
            @if($article->excerpt)
            <div class="excerpt-box mb-4">
              <div class="d-flex align-items-start gap-3">
                <i class="bi bi-lightbulb-fill"></i>
                <div>
                  <h6 class="mb-2" style="font-weight: 600; opacity: 0.9;">Ringkasan Artikel</h6>
                  <p class="mb-0" style="font-size: 1rem; line-height: 1.6;">{{ $article->excerpt }}</p>
                </div>
              </div>
            </div>
            @endif
            <div class="article-content">
              {!! nl2br(strip_tags($article->content, '<p><br><strong><b><em><i><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6><img><blockquote>')) !!}
            </div>
            <hr class="my-5" style="opacity: 0.1;">
            <div data-aos="fade-up">
              <h5 class="mb-3" style="font-weight: 600; color: #2c3e50;">
                <i class="bi bi-share-fill me-2"></i> Bagikan Artikel
              </h5>
              <div class="d-flex flex-wrap gap-2">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('artikel.show', $article->slug)) }}" 
                   target="_blank" 
                   class="btn btn-primary btn-share d-inline-flex align-items-center gap-2 px-4">
                  <i class="bi bi-facebook"></i> Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('artikel.show', $article->slug)) }}&text={{ urlencode($article->title) }}" 
                   target="_blank" 
                   class="btn btn-dark btn-share d-inline-flex align-items-center gap-2 px-4">
                  <i class="bi bi-twitter-x"></i> Twitter
                </a>
                <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . route('artikel.show', $article->slug)) }}" 
                   target="_blank" 
                   class="btn btn-success btn-share d-inline-flex align-items-center gap-2 px-4">
                  <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('artikel.show', $article->slug)) }}" 
                   target="_blank" 
                   class="btn btn-share d-inline-flex align-items-center gap-2 px-4"
                   style="background: #0077b5; border-color: #0077b5; color: white;">
                  <i class="bi bi-linkedin"></i> LinkedIn
                </a>
              </div>
            </div>
          </div>
        </article>
      </div>
      <div class="col-lg-4">
        <div class="sidebar" data-aos="fade-up" data-aos-delay="100">
          @if($relatedArticles->count() > 0)
          <div class="widget-modern p-4 mb-4">
            <h5 class="mb-4" style="font-weight: 600; color: #2c3e50;">
              <i class="bi bi-newspaper me-2 text-primary"></i> Artikel Terkait
            </h5>
            <div class="recent-posts">
              @foreach($relatedArticles as $related)
              <div class="post-item d-flex gap-3 mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                @if($related->image)
                <div class="flex-shrink-0">
                  <a href="{{ route('artikel.show', $related->slug) }}">
                    <img src="{{ asset('web/assets/img/articles/' . $related->image) }}" 
                         alt="{{ $related->title }}" 
                         class="rounded-3"
                         style="width: 85px; height: 85px; object-fit: cover; transition: transform 0.3s ease;">
                  </a>
                </div>
                @endif
                <div class="flex-grow-1">
                  <h6 class="mb-2" style="font-size: 0.95rem; line-height: 1.4; font-weight: 600;">
                    <a href="{{ route('artikel.show', $related->slug) }}" 
                       class="text-decoration-none text-dark"
                       style="transition: color 0.3s;">
                      {{ Str::limit($related->title, 60) }}
                    </a>
                  </h6>
                  <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar3 text-muted" style="font-size: 0.8rem;"></i>
                    <time datetime="{{ $related->published_at->format('Y-m-d') }}" 
                          class="text-muted" 
                          style="font-size: 0.85rem;">
                      {{ $related->published_at->format('d M Y') }}
                    </time>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
          @endif
          <div class="widget-modern p-0 overflow-hidden">
            <a href="{{ route('artikel.index') }}" 
               class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 py-3"
               style="font-weight: 500; border-radius: 16px;">
              <i class="bi bi-arrow-left-circle"></i> Kembali ke Semua Artikel
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection