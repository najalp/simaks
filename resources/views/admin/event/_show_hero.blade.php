{{-- resources/views/admin/event/_show_hero.blade.php --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-profile card-secondary border-0 shadow-sm" style="border-radius: 8px;">
            
            <div class="card-header position-relative" style="background-image: url('{{ asset('admin/assets/img/blogpost.jpg') }}'); background-size: cover; background-position: center; height: 180px; border-radius: 8px 8px 0 0;">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3); border-radius: 8px 8px 0 0;"></div>
                
                <div class="position-absolute" style="bottom: -50px; left: 40px; z-index: 10;">
                    <div class="position-relative" style="width: 130px; height: 130px;">
                        <img src="{{ $event->gambar_event ? asset('storage/'.$event->gambar_event) : 'https://placehold.co/400x400/EFEFEF/AAAAAA?text=Poster' }}" 
                             alt="{{ $event->nama_event }}" 
                             class="rounded-3 border-4 border-white shadow bg-white" 
                             style="width: 100%; height: 100%; object-fit: cover;">
                        
                        @if(($event->status_verifikasi ?? '') == 'verified')
                            <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle p-1 mb-1 me-1 shadow-sm d-flex align-items-center justify-content-center" 
                                  title="Terverifikasi" style="width: 30px; height: 30px;">
                                <i class="fas fa-check text-white small"></i>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body bg-white pt-0 px-4 pb-4" style="border-radius: 0 0 8px 8px;">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between" style="margin-top: 15px; margin-left: 190px;">
                    
                    <div class="flex-grow-1 pe-3">
                        <h3 class="fw-bold mb-1 text-dark">{{ $event->nama_event }}</h3>
                            <span class="badge bg-warning text-dark shadow-sm" style="font-size: 11px;">
                                <i class="fas fa-tag me-1"></i> {{ $event->jenis->nama_jenis ?? 'Umum' }}
                            </span>
                            <span class="text-muted small fw-bold">
                                <i class="fas fa-calendar-alt me-1 text-secondary"></i> 
                                {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('d M Y') }}
                            </span>

                        <div class="d-flex flex-wrap gap-4 text-muted small mt-2">
                            <span title="Total Cabang Olahraga">
                                <i class="fas fa-running me-1 text-primary"></i> <strong>{{ $event->total_cabor }}</strong> Cabor
                            </span>
                            <span title="Total Atlet Terdaftar">
                                <i class="fas fa-users me-1 text-info"></i> <strong>{{ $event->total_atlet }}</strong> Atlet
                            </span>
                        </div>
                    </div>

                    @if(!auth()->user()->hasRole('atlet'))
                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('admin.event.edit', $event->id) }}" class="btn btn-warning btn-sm fw-bold text-dark shadow-sm px-3">
                            <i class="fas fa-edit me-1"></i> Edit Event
                        </a>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>