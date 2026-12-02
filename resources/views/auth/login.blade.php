{{-- resources/views/auth/login.blade.php  --}}
@extends('layouts.web')
@section('title', 'Login')
@section('content')

<section id="hero" class="section dark-background d-flex align-items-center"
    style="min-height: calc(100vh - 70px); padding-top: 70px; position: relative;">
    
    <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" alt=""
         class="hero-bg"
         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;
                object-fit: cover; z-index: 0; opacity: 0.5;">

    <div class="container" style="position: relative; z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                @if (session('status'))
                    <div class="alert alert-success mb-4">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="card-title text-center mb-4">Login</h3>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="user_id" class="form-label">ID User</label>
                                <input id="user_id"
                                       class="form-control @error('user_id') is-invalid @enderror"
                                       type="text"
                                       name="user_id"
                                       value="{{ old('user_id') }}"
                                       required
                                       autofocus
                                       autocomplete="username" />
                                @error('user_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input id="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           type="password"
                                           name="password"
                                           required
                                           autocomplete="current-password" />

                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            id="togglePassword"
                                            tabindex="-1">
                                        <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20"
                                             height="20" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M16 8s-3-5.5-8-5.5S0 8 
                                                     0 8s3 5.5 8 5.5S16 8 16 8"/>
                                            <path d="M8 5.5a2.5 2.5 0 1 1 
                                                     0 5 2.5 2.5 0 0 1 0-5"/>
                                        </svg>

                                        <svg id="icon-eye-slash"
                                             xmlns="http://www.w3.org/2000/svg"
                                             width="20" height="20" fill="currentColor"
                                             viewBox="0 0 16 16" style="display: none;">
                                            <path d="M13.359 11.238C14.387 10.08 15 8.722 
                                                     15 8s-.613-2.08-1.641-3.238l.713-.712
                                                     C15.337 5.486 16 6.852 16 8s-.662 2.514
                                                     -1.928 3.95l-.713-.712z"/>
                                            <path d="M3.35 4.373l-.712-.712C.662 5.486 
                                                     0 6.852 0 8s.662 2.514 1.928 3.95l.712-.712
                                                     C1.613 10.08 1 8.722 1 8s.613-2.08 
                                                     1.35-3.627zm4.65-.873a5.5 5.5 0 0 1 
                                                     5.5 5.5c0 .936-.216 1.818-.599 2.586l.712.712
                                                     A6.5 6.5 0 0 0 8 3.5a6.5 6.5 0 0 0-5.114 
                                                     2.181l.712.712A5.5 5.5 0 0 1 8 3.5z"/>
                                        </svg>
                                    </button>
                                </div>

                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input id="remember_me" type="checkbox" class="form-check-input"
                                       name="remember">
                                <label class="form-check-label" for="remember_me">
                                    Ingat saya
                                </label>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <a class="text-decoration-none small"
                                       href="#" data-bs-toggle="modal" data-bs-target="#infoModal">
                                        Lupa password?
                                    </a>
                                    <a class="text-decoration-none small ms-3"
                                       href="#" data-bs-toggle="modal" data-bs-target="#infoModal">
                                        Belum Memiliki Akun?
                                    </a>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Login
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="infoModalLabel">Informasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Untuk dapat melakukan login silahkan hubungi Administrator SIMAKS
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const password = document.getElementById('password');
    const eye = document.getElementById('icon-eye');
    const eyeSlash = document.getElementById('icon-eye-slash');

    const isHidden = password.type === 'password';

    password.type = isHidden ? 'text' : 'password';
    eye.style.display = isHidden ? 'none' : 'inline';
    eyeSlash.style.display = isHidden ? 'inline' : 'none';
});
</script>
@endpush

@endsection