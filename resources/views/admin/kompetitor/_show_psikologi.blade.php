{{-- resources/views/admin/kompetitor/_show_psikologi.blade.php --}}
@include('admin.kompetitor._edit_psikologi', ['readonly' => true])

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $kompetitor->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.kompetitor.edit', ['kompetitor' => $kompetitor->id, 'tab' => 'psikologi']) }}" 
       class="btn btn-info fw-bold text-white shadow-sm">
        <i class="fas fa-edit me-1"></i> Kelola Tes Psikologi
    </a>
</div>
@endif