{{-- resources/views/admin/kompetitor/fisik_umum/_periode_form_kategori.blade.php --}}

<div class="card shadow-sm">
    <div class="card-body">

        <ul class="nav nav-tabs mb-3">
            @foreach($kategori as $k)
                <li class="nav-item">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                            data-bs-toggle="tab"
                            data-bs-target="#kat-{{ $k->id }}">
                        {{ $k->nama_kategori }}
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content">

            @foreach($kategori as $k)

                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                     id="kat-{{ $k->id }}">

                    <form action="{{ route('admin.kompetitor.fisikumum.nilai.store', [
                        'kompetitor' => $kompetitor->id,
                        'periode'    => $periode->id
                    ]) }}" method="POST">

                        @csrf

                        <div class="row g-3">

                            @forelse($k->items as $item)

                                @php
                                    $ex   = $existing[$item->id] ?? null;
                                    $tipe = $ex->tipe_nilai ?? 'number';
                                @endphp

                                <div class="col-md-4">

                                    <label class="form-label small fw-semibold">
                                        {{ $item->nama_item }}
                                    </label>

                                    @if($tipe === 'text')

                                        <input type="text"
                                            name="values[{{ $item->id }}][value]"
                                            class="form-control"
                                            value="{{ $ex->nilai ?? '' }}">

                                    @else

                                        <div class="input-group">
                                            <input type="text"
                                                name="values[{{ $item->id }}][value]"
                                                class="form-control"
                                                value="{{ $ex->nilai ?? '' }}">

                                            <select name="values[{{ $item->id }}][satuan]"
                                                    class="form-select"
                                                    style="max-width:110px;">
                                                <option value="">
                                                    {{ $ex->satuan ?? '-' }}
                                                </option>

                                                @foreach(['cm','kg','m','s','%','bpm'] as $s)
                                                    <option value="{{ $s }}"
                                                        {{ ($ex->satuan ?? '') == $s ? 'selected' : '' }}>
                                                        {{ $s }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    @endif

                                    <input type="hidden" 
                                           name="values[{{ $item->id }}][tipe]" 
                                           value="{{ $tipe }}">

                                    <input type="hidden" 
                                           name="values[{{ $item->id }}][item_id]" 
                                           value="{{ $item->id }}">

                                    <input type="text"
                                        name="values[{{ $item->id }}][catatan]"
                                        class="form-control form-control-sm mt-1"
                                        placeholder="Catatan (opsional)"
                                        value="{{ $ex->catatan ?? '' }}">

                                </div>

                            @empty

                                <div class="col-12 text-muted">
                                    <em>Tidak ada item untuk kategori ini.</em>
                                </div>

                            @endforelse

                        </div>

                        <div class="mt-3 d-flex justify-content-end">
                            <button class="btn btn-primary btn-sm">
                                Simpan Nilai {{ $k->nama_kategori }}
                            </button>
                        </div>

                    </form>

                </div>

            @endforeach

        </div>

    </div>
</div>
