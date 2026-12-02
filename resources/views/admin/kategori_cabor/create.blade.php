{{-- resources/views/admin/kategori_cabor/create.blade.php --}}
@extends('layouts.admin')
@section('title', 'Tambah Kategori Cabor')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
  <div>
    <h3 class="fw-bold mb-3">Tambah Kategori Cabor</h3>
    <h6 class="op-7 mb-2">Isi nama kategori, pilih gender, lalu pilih cabor sesuai gender.</h6>
  </div>
</div>

<div class="mb-3">
    @include('admin.cabor._navbar')
</div>

<div class="card shadow-sm border-0">
  <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="card-title mb-0">
          <i class="fa fa-layer-group me-2"></i> Formulir Tambah Kategori Cabor
      </h4>
      <a href="{{ route('admin.kategori-cabor.index') }}" class="btn btn-secondary">
          <i class="fa fa-arrow-left"></i> Kembali
      </a>
  </div>

  <div class="card-body">
      <form action="{{ route('admin.kategori-cabor.store') }}" method="POST">
          @csrf
          <div class="mb-3">
              <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori Cabor</label>
              <input type="text" 
                     id="nama_kategori" 
                     name="nama_kategori" 
                     class="form-control @error('nama_kategori') is-invalid @enderror"
                     value="{{ old('nama_kategori') }}" 
                     placeholder="Masukkan nama kategori"
                     required>

              @error('nama_kategori')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
          </div>

          <div class="mb-3">
              <label for="gender" class="form-label fw-semibold">Pilih Gender</label>
              <select id="gender"
                      name="gender" 
                      class="form-select @error('gender') is-invalid @enderror"
                      required>
                  <option value="">-- Pilih Gender --</option>
                  <option value="putra" {{ old('gender') === 'putra' ? 'selected' : '' }}>Putra</option>
                  <option value="putri" {{ old('gender') === 'putri' ? 'selected' : '' }}>Putri</option>
              </select>

              @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
          </div>
          <div class="mb-3">
              <label for="cabor_id" class="form-label fw-semibold">Pilih Cabor Terkait</label>
              <select id="cabor_id" 
                      name="cabor_id" 
                      class="form-select @error('cabor_id') is-invalid @enderror"
                      required disabled>
                  <option value="">-- Pilih Gender Terlebih Dahulu --</option>
              </select>
              @error('cabor_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
          </div>
          <div class="text-end mt-4">
              <button type="submit" class="btn btn-success">
                  <i class="fa fa-save"></i> Simpan Kategori
              </button>
          </div>
      </form>
  </div>
</div>

{{-- AJAX SCRIPT --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const genderSelect = document.getElementById('gender');
    const caborSelect  = document.getElementById('cabor_id');

    genderSelect.addEventListener('change', function () {
        const gender = this.value;
        caborSelect.innerHTML = '<option>Memuat data...</option>';
        caborSelect.disabled = true;

        if (!gender) {
            caborSelect.innerHTML = '<option>-- Pilih Gender Terlebih Dahulu --</option>';
            return;
        }

        fetch(`/admin/cabor/by-gender/${gender}`)
            .then(response => response.json())
            .then(data => {
                caborSelect.innerHTML = '<option value="">-- Pilih Cabor --</option>';

                if (data.length > 0) {
                    data.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item.nama_cabor;
                        caborSelect.appendChild(opt);
                    });
                    caborSelect.disabled = false;
                } else {
                    caborSelect.innerHTML = '<option value="">Tidak ada cabor untuk gender ini</option>';
                }
            })
            .catch(() => {
                caborSelect.innerHTML = '<option value="">Gagal memuat data</option>';
            });
    });
});
</script>
@endpush

@endsection
