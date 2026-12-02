@extends('layouts.admin')

@section('title', 'Menu Website')

@section('content')

<h3 class="fw-bold mb-3">Pengaturan Menu Navigasi</h3>

<a href="{{ route('admin.menu.create') }}" class="btn btn-primary mb-3">
    + Tambah Menu Baru
</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <ul class="list-group">

            @foreach($menus as $menu)
                <li class="list-group-item">
                    <strong>{{ $menu->name }}</strong>
                    <span class="badge bg-secondary">{{ $menu->url }}</span>

                    <div class="float-end">
                        <a href="{{ route('admin.menu.edit', $menu->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('admin.menu.delete', $menu->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus menu?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                    @if($menu->children)
                        <ul class="list-group mt-2 ms-4">
                            @foreach($menu->children as $sub1)
                                <li class="list-group-item">
                                    ↳ {{ $sub1->name }}
                                    <span class="badge bg-secondary">{{ $sub1->url }}</span>

                                    <div class="float-end">
                                        <a href="{{ route('admin.menu.edit', $sub1->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.menu.delete', $sub1->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                    @if($sub1->children)
                                        <ul class="list-group mt-2 ms-4">
                                            @foreach($sub1->children as $sub2)
                                                <li class="list-group-item">
                                                    ↳ {{ $sub2->name }}
                                                    <span class="badge bg-secondary">{{ $sub2->url }}</span>

                                                    <div class="float-end">
                                                        <a href="{{ route('admin.menu.edit', $sub2->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                                        <form action="{{ route('admin.menu.delete', $sub2->id) }}" method="POST" class="d-inline">
                                                            @csrf @method('DELETE')
                                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                                        </form>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                </li>
                            @endforeach
                        </ul>
                    @endif

                </li>
            @endforeach

        </ul>
    </div>
</div>

@endsection
