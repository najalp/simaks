{{-- resources/views/admin/kompetitor/fisik_umum/_periode_dokumen.blade.php --}}

<h6>Dokumen Periode Tes Fisik Umum</h6>

<div class="row">

    @forelse($dokumen as $d)
        <div class="col-md-4 mb-2">
            <div class="card p-2">

                <div class="d-flex justify-content-between">

                    <div>
                        <strong>{{ $d->nama_file }}</strong>
                        <div class="small text-muted">
                            {{ \Illuminate\Support\Str::limit($d->keterangan, 60) }}
                        </div>
                    </div>

                    <div>

                        <a href="{{ asset('storage/' . $d->file_path) }}"
                           target="_blank"
                           class="btn btn-sm btn-outline-primary">
                            <i class="fa fa-download"></i>
                        </a>

                        <form action="{{ route('admin.kompetitor.fisikumum.dokumen.destroy', [
                                'kompetitor' => $kompetitor->id,
                                'periode'    => $periode->id,
                                'id'         => $d->id
                            ]) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus dokumen ini?')">
                                <i class="fa fa-trash"></i>
                            </button>

                        </form>

                    </div>

                </div>

            </div>
        </div>
    @empty

        <div class="col-12 text-muted">
            <em>Belum ada dokumen di periode ini.</em>
        </div>

    @endforelse

</div>
