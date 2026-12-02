{{-- resources/views/admin/artikel/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Manajemen Artikel')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h3 class="fw-bold mb-3">Manajemen Artikel</h3>
        <ul class="breadcrumbs mb-3">
            <li class="nav-home">
                <a href="{{ route('dashboard') }}"><i class="icon-home"></i></a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Konten Website</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item active">Artikel</li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Daftar Artikel</h4>
                        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary btn-round ms-auto">
                            <i class="fa fa-plus"></i> Tambah Artikel
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="10%">Gambar</th>
                                    <th width="30%">Judul</th>
                                    <th width="20%">Excerpt</th>
                                    <th width="12%">Tanggal Publish</th>
                                    <th width="8%">Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($articles as $index => $article)
                                <tr>
                                    <td>{{ $articles->firstItem() + $index }}</td>
                                    <td>
                                        @if($article->image)
                                            <img src="{{ asset('web/assets/img/articles/' . $article->image) }}" 
                                                 alt="{{ $article->title }}" 
                                                 class="img-thumbnail" 
                                                 style="width: 80px; height: 60px; object-fit: cover;">
                                        @else
                                            <span class="badge badge-secondary">No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $article->title }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $article->slug }}</small>
                                    </td>
                                    <td>{{ Str::limit($article->excerpt, 80) }}</td>
                                    <td>
                                        @if($article->published_at)
                                            {{ $article->published_at->format('d M Y H:i') }}
                                        @else
                                            <span class="badge badge-warning">Belum Publish</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.artikel.toggle', $article->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="badge {{ $article->is_active ? 'badge-success' : 'badge-danger' }}" 
                                                    style="border: none; cursor: pointer;">
                                                {{ $article->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('artikel.show', $article->slug) }}" 
                                               class="btn btn-info btn-sm" 
                                               target="_blank"
                                               title="Lihat">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.artikel.edit', $article->id) }}" 
                                               class="btn btn-warning btn-sm"
                                               title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.artikel.destroy', $article->id) }}" 
                                                  method="POST" 
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada artikel</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $articles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection