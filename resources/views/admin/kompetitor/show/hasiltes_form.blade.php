{{-- resources/views/admin/kompetitor/show/hasiltes_form.blade.php --}}

<div class="p-3 bg-light rounded border">
    <h6 class="fw-bold mb-2">
        Form Hasil Tes: {{ \App\Models\TesKategori::find($kategori_id)->nama_kategori }}
    </h6>

    <p class="text-muted">Form input hasil tes untuk kategori ini belum dibuat.</p>
</div>
