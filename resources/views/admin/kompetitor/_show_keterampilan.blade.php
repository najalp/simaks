{{-- resources/views/admin/kompetitor/_show_keterampilan.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.kompetitor._edit_keterampilan', ['readonly' => true])
</fieldset>

@if(auth()->user()->hasRole(['admin', 'super-admin']) || auth()->user()->id == $kompetitor->user_id)
<div class="text-end mb-4">
    <a href="{{ route('admin.kompetitor.edit', ['kompetitor' => $kompetitor->id, 'tab' => 'keterampilan']) }}" 
       class="btn btn-warning fw-bold text-dark shadow-sm">
        <i class="fas fa-edit me-1"></i> Input Data Keterampilan
    </a>
</div>
@endif