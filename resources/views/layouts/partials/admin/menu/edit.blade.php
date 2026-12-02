@extends('layouts.admin')
@section('title', 'Edit Menu')

@section('content')

<h3 class="fw-bold mb-3">Edit Menu</h3>

<form action="{{ route('admin.menu.update', $menu->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Menu *</label>
        <input type="text" name="name" class="form-control" value="{{ $menu->name }}" required>
    </div>

    <div class="mb-3">
        <label>URL</label>
        <input type="text" name="url" class="form-control" value="{{ $menu->url }}">
    </div>

    <div class="mb-3">
        <label>Parent Menu</label>
        <select name="parent_id" class="form-control">
            <option value="">-- Menu Utama --</option>
            @foreach($parents as $p)
                <option value="{{ $p->id }}" {{ $menu->parent_id == $p->id ? 'selected' : '' }}>
                    {{ $p->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Ordering</label>
        <input type="number" name="ordering" class="form-control" value="{{ $menu->ordering }}">
    </div>

    <div class="mb-3">
        <label>Status</label><br>
        <label><input type="checkbox" name="is_active" value="1" {{ $menu->is_active ? 'checked' : '' }}> Aktif</label>
    </div>

    <button class="btn btn-success">Update</button>
</form>

@endsection
