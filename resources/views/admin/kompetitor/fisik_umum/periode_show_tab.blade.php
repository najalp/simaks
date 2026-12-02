{{-- resources/views/admin/kompetitor/fisik_umum/periode_show_tab.blade.php --}}

<div class="mb-3 d-flex justify-content-between align-items-center">
    <h5>
        Input Tes Fisik Umum — Periode:
        {{ \Carbon\Carbon::parse($periode->tanggal_tes)->format('d M Y') }}
    </h5>

    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
        <i class="fa fa-upload me-1"></i> Upload Dokumen
    </button>
</div>

@include('admin.kompetitor.fisik_umum._periode_form_kategori')

<hr>

@include('admin.kompetitor.fisik_umum._periode_dokumen')
@include('admin.kompetitor.fisik_umum.modal_upload_dokumen')
