{{-- resources/views/admin/atlet/_show_kesehatan.blade.php --}}
@include('admin.atlet._edit_kesehatan', ['readonly' => true])

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $atlet->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.atlet.edit', ['atlet' => $atlet->id, 'tab' => 'kesehatan']) }}" 
       class="btn btn-danger fw-bold text-white shadow-sm">
        <i class="fas fa-edit me-1"></i> Kelola Tes Kesehatan
    </a>
</div>
@endif