{{-- resources/views/admin/tenaga_pendukung/_show_documents.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.tenaga_pendukung._edit_documents', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $tenagaPendukung->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.tenaga-pendukung.edit', ['tenagaPendukung' => $tenagaPendukung->id, 'tab' => 'documents']) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Kelola Dokumen
    </a>
</div>
@endif