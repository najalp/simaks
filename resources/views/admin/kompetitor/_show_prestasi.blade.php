{{-- resources/views/admin/kompetitor/_show_prestasi.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.kompetitor._edit_prestasi', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $kompetitor->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.kompetitor.edit', ['kompetitor' => $kompetitor->id, 'tab' => 'prestasi']) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Kelola Prestasi
    </a>
</div>
@endif