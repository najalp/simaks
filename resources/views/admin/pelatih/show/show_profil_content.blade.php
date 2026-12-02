{{-- resources/views/admin/pelatih/show/show_profil_content.blade.php --}}


<div>
    @include('admin.pelatih.show.show_biodata', ['pelatih' => $pelatih])
</div>

<div class="mt-4">
    @include('admin.pelatih.show.show_alamat', ['pelatih' => $pelatih])
</div>