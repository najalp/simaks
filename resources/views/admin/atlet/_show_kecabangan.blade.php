{{-- resources/views/admin/atlet/_show_kecabangan.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.atlet._edit_kecabangan', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $atlet->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.atlet.edit', ['atlet' => $atlet->id, 'tab' => 'kecabangan']) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Input Data Kecabangan
    </a>
</div>
@endif