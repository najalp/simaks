{{-- resources/views/admin/kompetitor/_show_profil.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.kompetitor._edit_identity', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $kompetitor->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.kompetitor.edit', ['kompetitor' => $kompetitor->id, 'tab' => 'identity']) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Edit Data Identitas
    </a>
</div>
@endif