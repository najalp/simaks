{{-- resources/views/admin/tenaga_pendukung/show/show_akun.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Informasi Akun Login</div>
    <div class="card-body">

        <div class="row">
            @php
                $field = fn($title, $value, $col=4) => "
                    <div class='col-md-{$col} mb-3'>
                        <strong>{$title}</strong>
                        <p>".($value ?: '-')."</p>
                    </div>";
                $user = $tenaga->user;
            @endphp

            {!! $field('Nama Pengguna', $user->name ?? '-') !!}
            {!! $field('Email Akun', $user->email ?? '-') !!}
            {!! $field('Role Akses', $user?->getRoleNames()->first() ?? '-') !!}

            {!! $field('ID Tenaga Pendukung', $tenaga->id) !!}
            {!! $field('ID User (Foreign Key)', $tenaga->user_id) !!}

            {!! $field('Tanggal Akun Dibuat', $user?->created_at?->translatedFormat('d F Y H:i')) !!}
            {!! $field('Terakhir Diperbarui', $user?->updated_at?->translatedFormat('d F Y H:i')) !!}
        </div>

    </div>
</div>
