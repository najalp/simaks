{{-- resources/views/admin/menus/_form.blade.php --}}
<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white py-3">
        <h5 class="card-title fw-bold text-dark mb-0">
            @if($menuEdit) 
                <i class="fa fa-edit text-warning me-2"></i> Edit Menu
            @else 
                <i class="fa fa-plus text-primary me-2"></i> Tambah Menu
            @endif
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ $menuEdit ? route('admin.menus.update', $menuEdit->id) : route('admin.menus.store') }}" method="POST">
            @csrf
            @if($menuEdit) @method('PUT') @endif

            <div class="form-group mb-3">
                <label class="fw-bold small text-uppercase">Tipe Menu</label>
                <div class="d-flex gap-3 mt-1">
                    <div class="form-check p-0 me-3">
                        <input class="form-check-input" type="radio" name="is_section" id="type_menu" value="0" 
                            {{ old('is_section', $menuEdit->is_section ?? 0) == 0 ? 'checked' : '' }} 
                            onclick="toggleFields(false)">
                        <label class="form-check-label" for="type_menu">Link</label>
                    </div>
                    <div class="form-check p-0">
                        <input class="form-check-input" type="radio" name="is_section" id="type_section" value="1" 
                            {{ old('is_section', $menuEdit->is_section ?? 0) == 1 ? 'checked' : '' }} 
                            onclick="toggleFields(true)">
                        <label class="form-check-label" for="type_section">Section (Judul)</label>
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="fw-bold small text-uppercase">Nama Menu <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Data Cabor" 
                       value="{{ old('name', $menuEdit->name ?? '') }}" required>
            </div>

            <div id="link_fields" style="{{ old('is_section', $menuEdit->is_section ?? 0) == 1 ? 'display:none' : 'display:block' }}">
                <div class="form-group mb-3">
                    <label class="fw-bold small text-uppercase">Icon Class</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="{{ $menuEdit->icon ?? 'fas fa-icons' }}"></i></span>
                        <input type="text" name="icon" class="form-control" placeholder="fas fa-home" 
                               value="{{ old('icon', $menuEdit->icon ?? '') }}">
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold small text-uppercase">Route Name</label>
                    <input type="text" name="route" class="form-control font-monospace small" placeholder="admin.cabor.index" 
                           value="{{ old('route', $menuEdit->route ?? '') }}">
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold small text-uppercase">Route Param (Opsional)</label>
                    <input type="text" name="route_param" class="form-control font-monospace small" placeholder="Contoh: cabor" 
                           value="{{ old('route_param', $menuEdit->route_param ?? '') }}">
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group mb-3">
                        <label class="fw-bold small text-uppercase">Urutan</label>
                        <input type="number" name="order" class="form-control" value="{{ old('order', $menuEdit->order ?? 0) }}">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group mb-3">
                        <label class="fw-bold small text-uppercase">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ old('is_active', $menuEdit->is_active ?? 1) == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active', $menuEdit->is_active ?? 1) == 0 ? 'selected' : '' }}>Mati</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="fw-bold small text-uppercase mb-2">Hak Akses Role <span class="text-danger">*</span></label>
                <div class="card bg-light border-0">
                    <div class="card-body p-2" style="max-height: 200px; overflow-y: auto;">
                        @foreach($roles as $role)
                            <div class="form-check p-0 mb-1">
                                <input class="form-check-input me-2" type="checkbox" 
                                       name="roles[]" 
                                       value="{{ $role->id }}" 
                                       id="role_{{ $role->id }}"
                                       {{ ($menuEdit && $menuEdit->roles->contains($role->id)) ? 'checked' : '' }}>
                                <label class="form-check-label small text-uppercase fw-bold" for="role_{{ $role->id }}">
                                    {{ $role->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <small class="text-muted fst-italic" style="font-size: 10px;">Menu ini akan tampil di sidebar role yang dicentang.</small>
            </div>

            <div class="form-group mt-3 d-grid gap-2">
                <button type="submit" class="btn btn-primary fw-bold">
                    <i class="fa fa-save me-1"></i> {{ $menuEdit ? 'Simpan Perubahan' : 'Simpan Menu Baru' }}
                </button>
                
                @if($menuEdit)
                    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">
                        <i class="fa fa-times me-1"></i> Batal Edit
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>