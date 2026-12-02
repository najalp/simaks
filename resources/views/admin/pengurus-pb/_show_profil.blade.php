{{-- resources/views/admin/pengurus-pb/_show_profil.blade.php --}}
<fieldset disabled="disabled">
    @include('admin.pengurus-pb._edit_identity', ['readonly' => true])
    @include('admin.pengurus-pb._edit_leadership', ['readonly' => true])
    @include('admin.pengurus-pb._edit_legal', ['readonly' => true])
</fieldset>

@php
    $user = auth()->user();
    $canEdit = $user->hasRole(['admin', 'super-admin']);
    
    if ($user->hasRole('pemprov')) {
        $idPengurusUser = intval(substr($user->kode_pemprov, -3));
        if ($pengurusPb->id == $idPengurusUser) {
            $canEdit = true;
        }
    }
@endphp

@if($canEdit)
    <div class="text-end mb-4">
        <a href="{{ route('admin.pengurus-pb.edit', ['pengurus_pb' => $pengurusPb->id]) }}" 
           class="btn btn-warning fw-bold text-dark shadow-sm px-4">
            <i class="fas fa-edit me-1"></i> Edit Data Lengkap
        </a>
    </div>
@endif