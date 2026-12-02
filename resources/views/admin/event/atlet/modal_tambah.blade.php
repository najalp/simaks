{{-- resources/views/admin/event/atlet/modal_tambah.blade.php --}}
<div class="modal fade" id="modalTambahAtlet" tabindex="-1">
    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    Tambah Atlet — {{ $parent->spesialis->spesialis }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">

                        <thead class="table-dark">
                            <tr>
                                <th width="40%">Nama Atlet</th>
                                <th width="20%">Gender</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($masterAtlets as $m)
                                <tr>

                                    <td class="text-start">{{ $m->nama_lengkap }}</td>

                                    <td>{{ ucfirst($m->gender) }}</td>

                                    <td>
                                        <form action="{{ route('admin.event.atlet.store') }}" method="POST">
                                            @csrf

                                            <input type="hidden" name="event_id" value="{{ $event->id }}">
                                            <input type="hidden" name="atlet_id" value="{{ $m->id }}">
                                            <input type="hidden" name="event_cabor_id" value="{{ $parent->eventCaborNomor->eventCabor->id }}">
                                            <input type="hidden" name="event_cabor_nomor_id" value="{{ $parent->event_cabor_nomor_id }}">
                                            <input type="hidden" name="event_cabor_nomor_sp_id" value="{{ $parent->id }}">

                                            <button class="btn btn-success btn-sm">
                                                <i class="fa fa-plus"></i> Tambah
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        Tidak ada atlet master yang cocok.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>
</div>
