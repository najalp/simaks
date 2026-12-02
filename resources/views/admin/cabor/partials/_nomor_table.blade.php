{{-- resources/views/admin/cabor/partials/_nomor_table.blade.php --}}

<div class="card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center bg-light">
        <h4 class="card-title mb-0">
            <i class="fa fa-list me-2 text-primary"></i> Nomor Cabor
        </h4>

        <button class="btn btn-primary btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#addNomorModal">
            <i class="fa fa-plus"></i> Tambah Nomor
        </button>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Kode Nomor</th>
                        <th>Nomor Cabor</th>
                        <th>Nomor Spesialis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($cabor->nomors as $nomor)

                    @php
                        $kodeNomor = $nomor->cabor_id . $nomor->id;
                    @endphp

                    <tr class="text-center">

                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $kodeNomor }}
                        </td>

                        <td class="text-start fw-semibold">
                            {{ $nomor->no_cabor }}
                        </td>

                        <td class="text-start">
                            @if ($nomor->spesialis->count())
                                <ul class="mb-0 ps-3">
                                    @foreach ($nomor->spesialis as $sp)
                                        @php
                                            $kodeSpesialis = $nomor->cabor_id . $nomor->id . $sp->id;
                                        @endphp

                                        <li>
                                            {{ $sp->spesialis }}  
                                            <br>
                                            <small class="text-muted">
                                                Kode: {{ $kodeSpesialis }}
                                            </small>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-muted">- Belum ada spesialis</span>
                            @endif
                        </td>

                        <td>
                            <div class="btn-group">

                                <button class="btn btn-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#listSpesialisModal-{{ $nomor->id }}">
                                    <i class="fa fa-eye"></i>
                                </button>

                                <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editNomorModal-{{ $nomor->id }}">
                                    <i class="fa fa-edit"></i>
                                </button>

                                <form action="{{ route('admin.cabor.nomor.destroy', $nomor->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      data-confirm-delete
                                      data-item-name="{{ $nomor->no_cabor }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @empty

                    <tr>
                        <td colspan="5" class="text-center py-3 text-muted">
                            Belum ada nomor cabor.
                        </td>
                    </tr>

                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.cabor.partials._nomor_create_modal', ['cabor' => $cabor])
