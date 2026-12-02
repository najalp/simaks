{{-- resources/views/admin/pelatih/_show_profil.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.pelatih._edit_form', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $pelatih->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.pelatih.edit', ['pelatih' => $pelatih->id]) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Edit Data Profil
    </a>
</div>
@endif