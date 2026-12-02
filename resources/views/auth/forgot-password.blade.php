{{-- resources/views/auth/forgot-password.blade.php --}}
@extends('layouts.web')

@section('title', 'Lupa Password')

@section('content')

<section id="hero" class="section dark-background d-flex align-items-center"  style="min-height: calc(100vh - 70px); padding-top: 70px; position: relative;">
    <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" alt="" class="hero-bg"  style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; opacity: 0.5;">

    <div class="container" style="position: relative; z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="card-title text-center mb-4">Lupa Password?</h3>

                        <p class="text-center text-muted mb-4 small">
                            {{ __('Tidak masalah. Beri tahu kami alamat email Anda dan kami akan mengirimkan tautan pengaturan ulang kata sandi melalui email.') }}
                        </p>

                        @if (session('status'))
                            <div class="alert alert-success mb-4">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('Email') }}</label>
                                <input id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       type="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autofocus />
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                {{-- Link untuk kembali ke login --}}
                                <a class="text-decoration-none small" href="{{ route('login') }}">
                                    Kembali ke Login
                                </a>
                                
                                {{-- Tombol Submit --}}
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Kirim Link Reset Password') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection