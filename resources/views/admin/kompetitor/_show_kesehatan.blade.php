{{-- resources/views/admin/kompetitor/_show_kesehatan.blade.php --}}
@include('admin.kompetitor._edit_kesehatan', ['readonly' => true])

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $kompetitor->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.kompetitor.edit', ['kompetitor' => $kompetitor->id, 'tab' => 'kesehatan']) }}" 
       class="btn btn-danger fw-bold text-white shadow-sm">
        <i class="fas fa-edit me-1"></i> Kelola Tes Kesehatan
    </a>
</div>
@endif