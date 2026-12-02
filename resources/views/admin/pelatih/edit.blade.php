{{-- resources/views/admin/pelatih/edit.blade.php --}}
@extends('layouts.admin')
@section('title', 'Edit Data Pelatih')

@section('content')
<div class="page-inner">
    <div class="page-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="page-title mb-0">Edit Data Pelatih</h4>
        <ul class="breadcrumbs mb-0">
            <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('admin.pelatih.index') }}">Data Pelatih</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Edit Data</a></li>
        </ul>
    </div>

    @include('admin.pelatih._edit_header')

    @include('admin.pelatih._sub_menu')

    <div class="row">
        <div class="col-md-12">
            
            <div id="section-identity" class="content-section">
                <form action="{{ route('admin.pelatih.update', $pelatih->id) }}" method="POST" enctype="multipart/form-data" id="form-edit">
                    @csrf
                    @method('PUT')
                    
                    @include('admin.pelatih._edit_form')
                    
                    @if(!isset($readonly) || !$readonly)
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 8px;">
                        <div class="card-body text-end">
                            <a href="{{ route('admin.pelatih.index') }}" class="btn btn-secondary me-2">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-warning px-5 shadow fw-bold text-dark">
                                <i class="fas fa-save me-2"></i>Update Profil
                            </button>
                        </div>
                    </div>
                    @endif
                </form>
            </div>

            <div id="section-documents" class="content-section d-none">
                @include('admin.pelatih._edit_documents')
            </div>

        </div>
    </div>
</div>

@include('admin.pelatih._form_scripts')

@push('scripts')
<script>
    function switchSection(sectionName) {
        document.querySelectorAll('.content-section').forEach(el => {
            el.classList.add('d-none');
        });

        document.getElementById('section-' + sectionName).classList.remove('d-none');

        document.querySelectorAll('#pelatih-tab-menu .nav-link').forEach(el => {
            el.classList.remove('active');
        });

        document.getElementById('menu-' + sectionName).classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('tab') == 'documents' || request('tab') == 'documents')
            switchSection('documents');
        @else
            switchSection('identity');
        @endif
    });
</script>
@endpush

@endsection