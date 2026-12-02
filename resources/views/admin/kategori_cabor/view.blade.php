{{-- resources/views/admin/kategori_cabor/view.blade.php --}}
@extends('layouts.admin')
@section('title','Detail Kategori Cabor')

@section('content')
<div class="d-flex justify-content-between align-items-center pt-2 pb-3">
  <h3 class="fw-bold">Detail Kategori Cabor</h3>
  <a href="{{ route('admin.kategori-cabor.index') }}" class="btn btn-secondary btn-round"><i class="fa fa-arrow-left"></i> Kembali</a>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body">
    <h5><strong>Nama Kategori:</strong> {{ $kategoriCabor->nama_kategori }}</h5>
    <p><strong>Cabor Terkait:</strong> {{ $kategoriCabor->cabor->nama_cabor ?? '-' }}</p>
    <p><strong>Gender:</strong> {{ ucfirst($kategoriCabor->cabor->gender ?? '-') }}</p>
    <p><strong>Dibuat pada:</strong> {{ $kategoriCabor->created_at->translatedFormat('d F Y H:i') }}</p>
  </div>
</div>
@endsection
