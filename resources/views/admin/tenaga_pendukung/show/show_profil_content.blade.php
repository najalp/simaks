{{-- resources/views/admin/tenaga_pendukung/show/show_profil_content.blade.php --}}

<div>
    @include('admin.tenaga_pendukung.show.show_biodata', ['tenaga' => $tenaga])
</div>

<div class="mt-4">
    @include('admin.tenaga_pendukung.show.show_alamat', ['tenaga' => $tenaga])
</div>
