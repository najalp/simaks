{{-- resources/views/admin/kategori_cabor/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Kategori Cabor')

@section('content')

<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
  <div>
    <h3 class="fw-bold mb-3">Edit Kategori Cabor</h3>
    <h6 class="op-7 mb-2">Perbarui nama kategori, gender, dan cabor terkait.</h6>
  </div>
</div>

<div class="mb-3">
    @include('admin.cabor._navbar')
</div>

<div class="card shadow-sm border-0">
  <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="card-title mb-0">
          <i class="fa fa-edit me-2"></i> Formulir Edit Kategori Cabor
      </h4>
      <a href="{{ route('admin.kategori-cabor.index') }}" class="btn btn-secondary">
          <i class="fa fa-arrow-left"></i> Kembali
      </a>
  </div>

  <div class="card-body">
      <form action="{{ route('admin.kategori-cabor.update', $kategoriCabor) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
              <label class="form-label fw-semibold">Nama Kategori Cabor</label>
              <input type="text" 
                     name="nama_kategori"
                     class="form-control @error('nama_kategori') is-invalid @enderror"
                     value="{{ old('nama_kategori', $kategoriCabor->nama_kategori) }}"
                     required>

              @error('nama_kategori')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
          </div>

          <div class="mb-3">
              <label class="form-label fw-semibold">Pilih Gender</label>
              <select id="gender"
                      name="gender"
                      class="form-select @error('gender') is-invalid @enderror"
                      required>
                  <option value="">-- Pilih Gender --</option>
                  <option value="putra" {{ $kategoriCabor->cabor->gender === 'putra' ? 'selected' : '' }}>Putra</option>
                  <option value="putri" {{ $kategoriCabor->cabor->gender === 'putri' ? 'selected' : '' }}>Putri</option>
              </select>

              @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
          </div>

          <div class="mb-3">
              <label class="form-label fw-semibold">Pilih Cabor Terkait</label>
              <select id="cabor_id"
                      name="cabor_id"
                      class="form-select @error('cabor_id') is-invalid @enderror"
                      required
                      disabled>
                  <option value="">Memuat data...</option>
              </select>

              @error('cabor_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
          </div>

          <div class="text-end mt-4">
              <button type="submit" class="btn btn-warning">
                  <i class="fa fa-save"></i>
                  Perbarui Data
              </button>
          </div>

      </form>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const genderSelect = document.getElementById('gender');
    const caborSelect  = document.getElementById('cabor_id');
    const selectedGender = "{{ $kategoriCabor->cabor->gender ?? '' }}";
    const selectedCabor  = "{{ $kategoriCabor->cabor_id ?? '' }}";

    if (selectedGender) {
        loadCabors(selectedGender, selectedCabor);
    }

    genderSelect.addEventListener('change', function () {
        const gender = this.value;
        caborSelect.innerHTML = '<option>Memuat data...</option>';
        caborSelect.disabled = true;

        if (gender) {
            loadCabors(gender);
        } else {
            caborSelect.innerHTML = '<option>-- Pilih Gender Terlebih Dahulu --</option>';
        }
    });

    function loadCabors(gender, selected = null) {
        fetch(`/admin/cabor/by-gender/${gender}`)
            .then(response => response.json())
            .then(data => {
                caborSelect.innerHTML = '<option value="">-- Pilih Cabor --</option>';

                if (data.length > 0) {
                    data.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item.nama_cabor;

                        if (selected && selected == item.id) {
                            opt.selected = true;
                        }

                        caborSelect.appendChild(opt);
                    });
                    caborSelect.disabled = false;
                } else {
                    caborSelect.innerHTML = '<option value="">Tidak ada cabor untuk gender ini</option>';
                }
            })
            .catch(() => {
                caborSelect.innerHTML = '<option value="">Gagal memuat data...</option>';
            });
    }

});
</script>
@endpush

@endsection
