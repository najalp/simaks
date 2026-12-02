{{-- resources/views/admin/pelatih/show/show_akun.blade.php --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-bold">Informasi Akun Login</div>
    <div class="card-body">

        <div class="row">
            @php
                // Helper function untuk menampilkan field data
                $field = fn($title, $value, $col = 4) => "
                    <div class='col-md-{$col} mb-3'>
                        <strong>{$title}</strong>
                        <p>".($value ?: '-')."</p>
                    </div>
                ";
                $user = $pelatih->user;
            @endphp
            
            {!! $field('Nama Pengguna (Tabel Users)', $user->name ?? '-') !!}
            {!! $field('Email Akun (Tabel Users)', $user->email ?? '-') !!}
            {!! $field('Role Akses', $user->getRoleNames()->first() ?? '-') !!}

            {!! $field('ID Pelatih (Tabel Pelatih)', $pelatih->id) !!}
            {!! $field('ID User (Foreign Key)', $pelatih->user_id) !!}
            
            {!! $field('Tanggal Akun Dibuat', $user->created_at->translatedFormat('d F Y H:i') ?? '-') !!}
            {!! $field('Terakhir Diperbarui', $user->updated_at->translatedFormat('d F Y H:i') ?? '-') !!}

        </div>
    </div>
</div>