{{-- resources/views/admin/atlet/_show_keterampilan.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.atlet._edit_keterampilan', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $atlet->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.atlet.edit', ['atlet' => $atlet->id, 'tab' => 'keterampilan']) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Input Data Keterampilan
    </a>
</div>
@endif