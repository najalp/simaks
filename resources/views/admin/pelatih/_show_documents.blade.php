{{-- resources/views/admin/pelatih/_show_documents.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.pelatih._edit_documents', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $pelatih->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.pelatih.edit', ['pelatih' => $pelatih->id, 'tab' => 'documents']) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Edit Dokumen
    </a>
</div>
@endif