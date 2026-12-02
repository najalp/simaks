{{-- resources/views/admin/wasit/_show_profil.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.wasit._edit_form', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']))
<div class="text-end mb-4">
    <a href="{{ route('admin.wasit.edit', ['wasit' => $wasit->id]) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Edit Data Profil
    </a>
</div>
@endif