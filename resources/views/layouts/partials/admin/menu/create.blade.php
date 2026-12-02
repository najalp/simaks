@extends('layouts.admin')
@section('title', 'Tambah Menu')

@section('content')

<h3 class="fw-bold mb-3">Tambah Menu Baru</h3>

<form action="{{ route('admin.menu.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Menu *</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>URL</label>
        <input type="text" name="url" class="form-control" placeholder="/services">
    </div>

    <div class="mb-3">
        <label>Parent Menu (Opsional)</label>
        <select name="parent_id" class="form-control">
            <option value="">-- Menu Utama --</option>
            @foreach($parents as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Ordering</label>
        <input type="number" name="ordering" class="form-control" value="0">
    </div>

    <button class="btn btn-success">Simpan</button>
</form>

@endsection
