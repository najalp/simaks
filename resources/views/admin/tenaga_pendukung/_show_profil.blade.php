{{-- resources/views/admin/tenaga_pendukung/_show_profil.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.tenaga_pendukung._edit_identity', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $tenagaPendukung->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.tenaga-pendukung.edit', ['tenagaPendukung' => $tenagaPendukung->id]) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Edit Data Profil
    </a>
</div>
@endif