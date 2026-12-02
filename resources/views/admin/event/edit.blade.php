{{-- resources/views/admin/event/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Event')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Edit Data Event</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.event.index') }}">Event</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a>Edit</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-profile card-secondary border-0 shadow-sm" style="border-radius: 8px;">
                <div class="card-header position-relative" style="background-image: url('{{ asset('admin/assets/img/blogpost.jpg') }}'); background-size: cover; background-position: center; height: 180px; border-radius: 8px 8px 0 0;">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3); border-radius: 8px 8px 0 0;"></div>
                    <div class="position-absolute" style="bottom: -50px; left: 40px; z-index: 10;">
                        <div style="width: 130px; height: 130px;">
                            <img id="preview-foto" 
                                 src="{{ $event->gambar_event ? asset('storage/'.$event->gambar_event) : 'https://placehold.co/400x400/EFEFEF/AAAAAA?text=Poster+Event' }}" 
                                 alt="Poster" class="rounded-3 border-4 border-white shadow bg-white" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </div>
                </div>
                <div class="card-body bg-white pt-0 px-4 pb-3" style="border-radius: 0 0 8px 8px;">
                    <div class="d-flex align-items-center justify-content-between" style="margin-top: 15px; margin-left: 140px;">
                        <div>
                            <h4 class="fw-bold mb-0 text-dark">{{ $event->nama_event }}</h4>
                            <small class="text-muted"><i class="fas fa-calendar-day me-1"></i> {{ $event->tanggal_mulai }} s/d {{ $event->tanggal_selesai }}</small>
                        </div>
                        <div>
                            <label class="btn btn-warning text-dark fw-bold btn-sm mb-0 cursor-pointer shadow-sm">
                                <i class="fas fa-camera me-1"></i> Ganti Poster
                                <input type="file" name="gambar_event" form="form-edit" class="d-none" onchange="previewImage(this)" accept="image/*">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <form action="{{ route('admin.event.update', $event->id) }}" method="POST" enctype="multipart/form-data" id="form-edit">
                @csrf @method('PUT')
                <div class="card shadow-sm border-0 mb-4" style="border-radius: 8px;">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary-gradient p-2 rounded me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-edit text-white fa-lg"></i>
                            </div>
                            <h5 class="card-title fw-bold text-primary mb-0">Edit Informasi Event</h5>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="fw-bold mb-1">Nama Event <span class="text-danger">*</span></label>
                                <input type="text" name="nama_event" class="form-control" value="{{ $event->nama_event }}" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Jenis Kejuaraan <span class="text-danger">*</span></label>
                                <select name="rekam_jejak_jenis_id" class="form-select" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    @php
                                        $jenis = \App\Models\RekamJejakJenis::orderBy('nama_jenis')->get();
                                    @endphp
                                    @foreach($jenis as $j)
                                        <option value="{{ $j->id }}" {{ $event->rekam_jejak_jenis_id == $j->id ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="fw-bold mb-1">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $event->tanggal_mulai }}" required>
                            </div>

                            <div class="col-md-3">
                                <label class="fw-bold mb-1">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $event->tanggal_selesai }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body text-end">
                        <a href="{{ route('admin.event.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-warning px-5 shadow fw-bold text-dark"><i class="fas fa-save me-2"></i> Update Event</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { $('#preview-foto').attr('src', e.target.result); }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<style>
    .bg-primary-gradient { background: linear-gradient(-45deg, #1572e8, #48abf7); }
</style>
@endsection