{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.web')

@section('title', 'Register')

@section('content')

<section id="hero" class="section dark-background d-flex align-items-center" 
         style="min-height: calc(100vh - 70px); padding-top: 70px; position: relative;">
    
    <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" alt="" class="hero-bg" 
         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; opacity: 0.5;">

    <div class="container" style="position: relative; z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="card-title text-center mb-4">Buat Akun Baru</h3>
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input id="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       type="text" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required 
                                       autofocus 
                                       autocomplete="name" />
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       type="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autocomplete="username" />
                                @error('email')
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
                                           autocomplete="new-password" />
                                    {{-- Tombol untuk password --}}
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword" tabindex="-1">
                                        <svg id="icon-eye-pass" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                          <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8"/>
                                          <path d="M8 5.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5"/>
                                        </svg>
                                        <svg id="icon-eye-slash-pass" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" style="display: none;">
                                          <path d="M13.359 11.238C14.387 10.08 15 8.722 15 8s-.613-2.08-1.641-3.238l.713-.712C15.337 5.486 16 6.852 16 8s-.662 2.514-1.928 3.95l-.713-.712z"/>
                                          <path d="M3.35 4.373l-.712-.712C.662 5.486 0 6.852 0 8s.662 2.514 1.928 3.95l.712-.712C1.613 10.08 1 8.722 1 8s.613-2.08 1.35-3.627zm4.65-.873a5.5 5.5 0 0 1 5.5 5.5c0 .936-.216 1.818-.599 2.586l.712.712A6.5 6.5 0 0 0 8 3.5a6.5 6.5 0 0 0-5.114 2.181l.712.712A5.5 5.5 0 0 1 8 3.5z"/>
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <div class="input-group">
                                    <input id="password_confirmation" 
                                           class="form-control"
                                           type="password"
                                           name="password_confirmation" 
                                           required 
                                           autocomplete="new-password" />
                                    {{-- Tombol untuk konfirmasi password (ID unik) --}}
                                    <button type="button" class="btn btn-outline-secondary" id="togglePasswordConfirmation" tabindex="-1">
                                        <svg id="icon-eye-confirm" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                          <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8"/>
                                          <path d="M8 5.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5"/>
                                        </svg>
                                        <svg id="icon-eye-slash-confirm" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" style="display: none;">
                                          <path d="M13.359 11.238C14.387 10.08 15 8.722 15 8s-.613-2.08-1.641-3.238l.713-.712C15.337 5.486 16 6.852 16 8s-.662 2.514-1.928 3.95l-.713-.712z"/>
                                          <path d="M3.35 4.373l-.712-.712C.662 5.486 0 6.852 0 8s.662 2.514 1.928 3.95l.712-.712C1.613 10.08 1 8.722 1 8s.613-2.08 1.35-3.627zm4.65-.873a5.5 5.5 0 0 1 5.5 5.5c0 .936-.216 1.818-.599 2.586l.712.712A6.5 6.5 0 0 0 8 3.5a6.5 6.5 0 0 0-5.114 2.181l.712.712A5.5 5.5 0 0 1 8 3.5z"/>
                                        </svg>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a class="text-decoration-none" href="{{ route('login') }}">
                                    Sudah punya akun?
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Register
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Buat fungsi yang bisa dipakai ulang
    function setupPasswordToggle(buttonId, inputId, eyeId, eyeSlashId) {
        const toggleButton = document.getElementById(buttonId);
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(eyeId);
        const eyeSlashIcon = document.getElementById(eyeSlashId);

        toggleButton.addEventListener('click', function () {
            const isPasswordHidden = passwordInput.type === 'password';

            passwordInput.type = isPasswordHidden ? 'text' : 'password';
            eyeIcon.style.display = isPasswordHidden ? 'none' : 'inline';
            eyeSlashIcon.style.display = isPasswordHidden ? 'inline' : 'none';
        });
    }

    // Terapkan fungsi ke input Password
    setupPasswordToggle('togglePassword', 'password', 'icon-eye-pass', 'icon-eye-slash-pass');
    
    // Terapkan fungsi ke input Konfirmasi Password
    setupPasswordToggle('togglePasswordConfirmation', 'password_confirmation', 'icon-eye-confirm', 'icon-eye-slash-confirm');
</script>
@endpush

@endsection