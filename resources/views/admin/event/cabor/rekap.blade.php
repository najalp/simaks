{{-- resources/views/admin/event/cabor/rekap.blade.php --}}

<div class="card shadow-sm border-0">

    <div class="card-header bg-light">
        <h4 class="card-title mb-0">
            <i class="fa fa-table me-2 text-primary"></i>
            Rekap Atlet — {{ $event->nama_event }}
        </h4>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Atlet</th>
                        <th>Gender</th>
                        <th>Cabor</th>
                        <th>Nomor</th>
                        <th>Spesialis</th>
                        <th>Medali</th>
                        <th>Nilai</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rekapData as $row)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="text-start">{{ $row['atlet'] }}</td>

                            <td>{{ $row['gender'] ?? '-' }}</td>

                            <td>{{ $row['cabor'] }}</td>

                            <td>{{ $row['nomor'] }}</td>

                            <td>{{ $row['spesialis'] }}</td>

                            {{-- badge medali --}}
                            <td>
                                @php
                                    $med = strtolower($row['medali'] ?? 'none');
                                    $map = [
                                        'none'     => ['label' => 'Tidak Ada',  'class' => 'medali-none',     'icon' => '❗'],
                                        'emas'     => ['label' => 'Emas',       'class' => 'medali-emas',     'icon' => '🥇'],
                                        'perak'    => ['label' => 'Perak',      'class' => 'medali-perak',    'icon' => '🥈'],
                                        'perunggu' => ['label' => 'Perunggu',   'class' => 'medali-perunggu', 'icon' => '🥉'],
                                    ];
                                @endphp

                                <span class="badge-medali {{ $map[$med]['class'] }}">
                                    {{ $map[$med]['icon'] }} {{ $map[$med]['label'] }}
                                </span>
                            </td>

                            <td>{{ $row['nilai'] ?? '-' }}</td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-muted py-4">
                                Tidak ada atlet terdaftar pada event ini.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>
