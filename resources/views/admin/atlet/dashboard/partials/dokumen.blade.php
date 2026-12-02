{{-- resources/views/admin/atlet/dashboard/partials/dokumen.blade.php --}}
<div class="content-section">
    <h3 class="section-title">
        <i class="fas fa-file-alt"></i>
        Dokumen
    </h3>
    @if($atlet->dokumen && $atlet->dokumen->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 30%">Jenis Dokumen</th>
                        <th style="width: 35%">File</th>
                        <th style="width: 20%">Tanggal Upload</th>
                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($atlet->dokumen as $index => $dokumen)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $dokumen->jenis }}</td>
                            <td>
                                @php
                                    $extension = pathinfo($dokumen->file_path, PATHINFO_EXTENSION);
                                    $fileName = basename($dokumen->file_path);
                                @endphp
                                
                                @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'webp']))
                                    <i class="fas fa-image text-primary"></i>
                                @elseif(strtolower($extension) === 'pdf')
                                    <i class="fas fa-file-pdf text-danger"></i>
                                @else
                                    <i class="fas fa-file text-secondary"></i>
                                @endif
                                {{ Str::limit($fileName, 40) }}
                            </td>
                            <td>{{ $dokumen->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ asset('storage/' . $dokumen->file_path) }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-info" 
                                   title="Lihat Dokumen">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-file-alt"></i>
            <h3>Belum Ada Dokumen</h3>
            <p>Belum ada dokumen yang tersedia untuk atlet ini.</p>
        </div>
    @endif
</div>