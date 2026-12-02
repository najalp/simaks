{{-- resources/views/admin/kompetitor/hasiltes/_periode_form_kategori.blade.php --}}

<div class="card shadow-sm">
  <div class="card-body">

    <ul class="nav nav-tabs mb-1">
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

            <ul class="nav nav-pills mb-3">
                @foreach($k->jenis as $j)
                    <li class="nav-item">
                        <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                data-bs-toggle="pill"
                                data-bs-target="#jenis-{{ $j->id }}">
                            {{ $j->nama_jenis }}
                        </button>
                    </li>
                @endforeach
            </ul>

            <div class="tab-content">

                @foreach($k->jenis as $j)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                         id="jenis-{{ $j->id }}">

                        <form action="{{ route('admin.kompetitor.hasiltes.nilai.store', [
                            'kompetitor' => $kompetitor->id,
                            'periode'    => $periode->id
                        ]) }}" method="POST">

                            @csrf

                            <div class="row g-3">

                                @foreach($j->items as $item)
                                    @php
                                        $ex   = $existing[$item->id] ?? null;
                                        $tipe = $ex->tipe_nilai ?? $item->tipe ?? 'number';
                                    @endphp

                                    <div class="col-md-4">
                                        <label class="form-label small">{{ $item->nama_item }}</label>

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
                                                        class="form-select" style="max-width:110px;">
                                                    <option value="">{{ $ex->satuan ?? '-' }}</option>
                                                    @foreach(['cm','kg','m','s','%','bpm'] as $s)
                                                        <option value="{{ $s }}"
                                                            {{ ($ex->satuan ?? '') == $s ? 'selected' : '' }}>
                                                            {{ $s }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif

                                        <input type="hidden" name="values[{{ $item->id }}][tipe]" value="{{ $tipe }}">
                                        <input type="hidden" name="values[{{ $item->id }}][item_id]" value="{{ $item->id }}">

                                        <input type="text"
                                               name="values[{{ $item->id }}][catatan]"
                                               class="form-control form-control-sm mt-1"
                                               placeholder="Catatan (opsional)"
                                               value="{{ $ex->catatan ?? '' }}">
                                    </div>
                                @endforeach

                            </div>

                            <div class="mt-3 d-flex justify-content-end">
                                <button class="btn btn-primary btn-sm">
                                    Simpan {{ $j->nama_jenis }}
                                </button>
                            </div>

                        </form>

                    </div>
                @endforeach

            </div>

        </div>
      @endforeach

    </div>

  </div>
</div>
