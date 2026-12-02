{{-- resources/views/admin/wasit/_show_documents.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.wasit._edit_documents', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']))
<div class="text-end mb-4">
    <a href="{{ route('admin.wasit.edit', ['wasit' => $wasit->id, 'tab' => 'documents']) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Edit Dokumen
    </a>
</div>
@endif