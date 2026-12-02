{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')

@php
    $defaultCover = asset('admin/assets/img/coverimage.jpg');
    $defaultAvatar = asset('admin/assets/img/iconuser.png');

    $displayCoverUrl = (isset(Auth::user()->cover_path) && Auth::user()->cover_path)
                       ? asset('storage/' . Auth::user()->cover_path)
                       : $defaultCover;

    $displayAvatarUrl = (isset(Auth::user()->avatar_path) && Auth::user()->avatar_path)
                        ? asset('storage/' . Auth::user()->avatar_path)
                        : $defaultAvatar;

    $initialsAvatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) .
                         '&background=177dff&color=fff&size=128&bold=true';

    $finalAvatarUrl = $displayAvatarUrl;
@endphp


<form id="coverUpdateForm" method="POST" action="{{ route('profile.media.update') }}" enctype="multipart/form-data">
    @csrf @method('patch')
    <input type="hidden" name="media_type" value="cover">
    <input type="file" name="file" id="coverFileInput" class="d-none" accept="image/*">
</form>

<form id="avatarUpdateForm" method="POST" action="{{ route('profile.media.update') }}" enctype="multipart/form-data">
    @csrf @method('patch')
    <input type="hidden" name="media_type" value="avatar">
    <input type="file" name="file" id="avatarFileInput" class="d-none" accept="image/*">
</form>


<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Profil Pengguna</h3>
        <h6 class="op-7 mb-2">Lihat dan kelola pengaturan akun Anda.</h6>
    </div>
</div>


@if (session('status'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ __('Berhasil disimpan.') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row">
    <div class="col-md-12">
        <div class="card card-profile">
            <div class="card-header"
                style="background-image:url('{{ $displayCoverUrl }}'); background-size:cover; background-position:center; height:200px; position:relative;">

                <div class="position-absolute top-0 end-0 p-3">
                    <button type="button" class="btn btn-sm btn-light text-primary"
                        onclick="document.getElementById('coverFileInput').click()">
                        <i class="fa fa-camera"></i> Ubah Cover
                    </button>
                </div>

                <div class="profile-picture">
                    <div class="avatar avatar-xxl">

                        <img src="{{ $finalAvatarUrl }}" alt="avatar"
                             class="avatar-img rounded-circle border-white"
                             style="border-width:4px;" id="avatarPreview">

                        <button type="button" class="btn btn-sm btn-secondary btn-upload-avatar"
                            onclick="document.getElementById('avatarFileInput').click()">
                            <i class="fa fa-camera"></i>
                        </button>

                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="user-profile text-center mt-3">
                    <div class="name">{{ Auth::user()->name }}</div>
                    <div class="job">{{ Auth::user()->email }}</div>
                    <div class="desc">Role: <b>{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</b></div>
                </div>
            </div>

            <div class="card-footer p-0">
                <ul class="nav nav-tabs nav-line nav-color-secondary justify-content-center" role="tablist">

                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#tabProfile" role="tab">
                            Informasi Profil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#tabPassword" role="tab">
                            Keamanan Akun
                        </a>
                    </li>

                </ul>
            </div>
        </div>

        <div class="tab-content mt-4">

            {{-- TAB 1 --}}
            <div class="tab-pane fade show active" id="tabProfile">
                <div class="card">
                    <div class="card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            {{-- TAB 2 --}}
            <div class="tab-pane fade" id="tabPassword">
                 <div class="card">
                    <div class="card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.getElementById('avatarFileInput')?.addEventListener('change', function (event) {
            if (event.target.files && event.target.files[0]) {
                let reader = new FileReader();
                reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
                reader.readAsDataURL(event.target.files[0]);
                avatarUpdateForm.submit();
            }
        });

        const cover = document.getElementById('coverFileInput');
        const coverHeader = document.querySelector('.card-profile .card-header');
        cover?.addEventListener('change', function (event) {
            if (event.target.files && event.target.files[0]) {
                let reader = new FileReader();
                reader.onload = e => coverHeader.style.backgroundImage = `url('${e.target.result}')`;
                reader.readAsDataURL(event.target.files[0]);
                coverUpdateForm.submit();
            }
        });
    });
</script>
@endpush

@endsection
