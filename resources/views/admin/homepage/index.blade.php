@extends('layouts.admin')

@section('title', 'Homepage Hero Section')

@section('content')
<div class="page-header">
    <h3 class="fw-bold mb-3">Homepage Hero Section</h3>
    <ul class="breadcrumbs mb-3">
        <li class="nav-home">
            <a href="{{ route('dashboard') }}"><i class="icon-home"></i></a>
        </li>
        <li class="separator"><i class="icon-arrow-right"></i></li>
        <li class="nav-item">Konten Website</li>
        <li class="separator"><i class="icon-arrow-right"></i></li>
        <li class="nav-item active">Homepage Hero</li>
    </ul>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Hero Section</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.homepage.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- TABS NAVIGATION --}}
                    <ul class="nav nav-pills nav-secondary mb-3" id="heroTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="content-tab" data-bs-toggle="pill" href="#content" role="tab">
                                <i class="fas fa-align-left me-1"></i> Konten Utama
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="images-tab" data-bs-toggle="pill" href="#images" role="tab">
                                <i class="fas fa-images me-1"></i> Gambar Hero
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="stats-tab" data-bs-toggle="pill" href="#stats" role="tab">
                                <i class="fas fa-chart-bar me-1"></i> Statistik
                            </a>
                        </li>
                    </ul>

                    {{-- TABS CONTENT --}}
                    <div class="tab-content" id="heroTabContent">
                        
                        {{-- TAB 1: KONTEN UTAMA --}}
                        <div class="tab-pane fade show active" id="content" role="tabpanel">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="title">Judul Hero <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('title') is-invalid @enderror" 
                                               id="title" 
                                               name="title" 
                                               value="{{ old('title', $hero->title ?? '') }}" 
                                               required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="description">Deskripsi</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                  id="description" 
                                                  name="description" 
                                                  rows="3">{{ old('description', $hero->description ?? '') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="button_text">Teks Tombol</label>
                                                <input type="text" 
                                                       class="form-control" 
                                                       id="button_text" 
                                                       name="button_text" 
                                                       value="{{ old('button_text', $hero->button_text ?? '') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="button_link">Link Tombol</label>
                                                <input type="text" 
                                                       class="form-control" 
                                                       id="button_link" 
                                                       name="button_link" 
                                                       value="{{ old('button_link', $hero->button_link ?? '') }}" 
                                                       placeholder="#about">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="search_placeholder">Placeholder Search Box</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="search_placeholder" 
                                               name="search_placeholder" 
                                               value="{{ old('search_placeholder', $hero->search_placeholder ?? '') }}" 
                                               placeholder="Your ZIP code or City. e.g. New York">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- TAB 2: GAMBAR HERO --}}
                        <div class="tab-pane fade" id="images" role="tabpanel">
                            <div class="row">
                                {{-- HERO IMAGE --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Hero Image (Gambar Utama)</label>
                                        
                                        @if($hero && $hero->hero_image)
                                            <div class="mb-3 text-center border rounded p-3" style="background: #f8f9fa;">
                                                <p class="text-muted mb-2"><small>Preview Gambar Saat Ini:</small></p>
                                                <img src="{{ asset('web/assets/img/' . $hero->hero_image) }}" 
                                                     alt="Hero Image" 
                                                     class="img-fluid" 
                                                     style="max-height: 200px; object-fit: contain;">
                                            </div>
                                        @else
                                            <div class="mb-3 text-center border rounded p-3" style="background: #f8f9fa;">
                                                <p class="text-muted mb-2"><small>Gambar Default:</small></p>
                                                <img src="{{ asset('web/assets/img/hero-img.svg') }}" 
                                                     alt="Hero Image Default" 
                                                     class="img-fluid" 
                                                     style="max-height: 200px; object-fit: contain;">
                                            </div>
                                        @endif

                                        <input type="file" 
                                               class="form-control @error('hero_image') is-invalid @enderror" 
                                               name="hero_image" 
                                               accept="image/*">
                                        <small class="text-muted">Format: JPG, PNG, SVG (Max: 2MB). Gambar utama yang tampil di hero section.</small>
                                        @error('hero_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- BACKGROUND MAP --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Background Map (Peta Latar)</label>
                                        
                                        @if($hero && $hero->background_map)
                                            <div class="mb-3 text-center border rounded p-3" style="background: #1a2035;">
                                                <p class="text-white mb-2"><small>Preview Background Saat Ini:</small></p>
                                                <img src="{{ asset('web/assets/img/' . $hero->background_map) }}" 
                                                     alt="Background Map" 
                                                     class="img-fluid" 
                                                     style="max-height: 200px; object-fit: contain; opacity: 0.6;">
                                            </div>
                                        @else
                                            <div class="mb-3 text-center border rounded p-3" style="background: #1a2035;">
                                                <p class="text-white mb-2"><small>Background Default:</small></p>
                                                <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" 
                                                     alt="Background Map Default" 
                                                     class="img-fluid" 
                                                     style="max-height: 200px; object-fit: contain; opacity: 0.6;">
                                            </div>
                                        @endif

                                        <input type="file" 
                                               class="form-control @error('background_map') is-invalid @enderror" 
                                               name="background_map" 
                                               accept="image/*">
                                        <small class="text-muted">Format: JPG, PNG, SVG (Max: 2MB). Peta atau pattern background di belakang hero.</small>
                                        @error('background_map')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Tips:</strong>
                                <ul class="mb-0 mt-2">
                                    <li><strong>Hero Image:</strong> Gunakan gambar ilustrasi, foto produk, atau icon yang relevan dengan bisnis Anda</li>
                                    <li><strong>Background Map:</strong> Gunakan peta dunia atau pattern dengan warna gelap untuk background hero section</li>
                                    <li>Kosongkan jika ingin menggunakan gambar default</li>
                                </ul>
                            </div>
                        </div>

                        {{-- TAB 3: STATISTIK --}}
                        <div class="tab-pane fade" id="stats" role="tabpanel">
                            <div class="row">
                                {{-- Clients --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stats_clients">Jumlah Clients</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="stats_clients" 
                                               name="stats_clients" 
                                               value="{{ old('stats_clients', $hero->stats_clients ?? 232) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stats_clients_label">Label Clients</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="stats_clients_label" 
                                               name="stats_clients_label" 
                                               value="{{ old('stats_clients_label', $hero->stats_clients_label ?? 'Clients') }}">
                                    </div>
                                </div>

                                {{-- Projects --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stats_projects">Jumlah Projects</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="stats_projects" 
                                               name="stats_projects" 
                                               value="{{ old('stats_projects', $hero->stats_projects ?? 521) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stats_projects_label">Label Projects</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="stats_projects_label" 
                                               name="stats_projects_label" 
                                               value="{{ old('stats_projects_label', $hero->stats_projects_label ?? 'Projects') }}">
                                    </div>
                                </div>

                                {{-- Support --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stats_support">Jumlah Support</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="stats_support" 
                                               name="stats_support" 
                                               value="{{ old('stats_support', $hero->stats_support ?? 1453) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stats_support_label">Label Support</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="stats_support_label" 
                                               name="stats_support_label" 
                                               value="{{ old('stats_support_label', $hero->stats_support_label ?? 'Support') }}">
                                    </div>
                                </div>

                                {{-- Workers --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stats_workers">Jumlah Workers</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="stats_workers" 
                                               name="stats_workers" 
                                               value="{{ old('stats_workers', $hero->stats_workers ?? 32) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stats_workers_label">Label Workers</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="stats_workers_label" 
                                               name="stats_workers_label" 
                                               value="{{ old('stats_workers_label', $hero->stats_workers_label ?? 'Workers') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card-action">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Simpan Perubahan
                        </button>
                        <button type="reset" class="btn btn-danger">
                            Reset
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection