{{-- resources/views/auth/verify-email.blade.php --}}
@extends('layouts.web')

@section('title', 'Verifikasi Email')

@section('content')

<section id="hero" class="section dark-background d-flex align-items-center"  style="min-height: calc(100vh - 70px); padding-top: 70px; position: relative;">
    <img src="{{ asset('web/assets/img/world-dotted-map.png') }}" alt="" class="hero-bg"  style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0; opacity: 0.5;">

    <div class="container" style="position: relative; z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-7"> {{-- Sedikit lebih lebar untuk teks --}}
                
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="card-title text-center mb-4">Verifikasi Alamat Email Anda</h3>

                        <p class="text-center text-muted mb-4 small">
                            {{ __('Terima kasih telah mendaftar! Sebelum memulai, bisakah Anda memverifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan melalui email kepada Anda? Jika Anda tidak menerima email tersebut, kami dengan senang hati akan mengirimkan email lainnya.') }}
                        </p>

                        {{-- Menampilkan pesan status jika email baru telah dikirim --}}
                        @if (session('status') == 'verification-link-sent')
                            <div class="alert alert-success mb-4 small">
                                {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.') }}
                            </div>
                        @endif

                        {{-- 
                          Grup tombol di bagian bawah.
                          Kita gunakan d-flex justify-content-between untuk memisahkan tombol.
                        --}}
                        <div class="mt-4 d-flex justify-content-between align-items-center">
                            
                            {{-- Tombol Kirim Ulang Verifikasi --}}
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Kirim Ulang Email Verifikasi') }}
                                </button>
                            </form>

                            {{-- Tombol Logout --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                {{-- Kita gunakan btn-link agar tidak terlalu menonjol --}}
                                <button type="submit" class="btn btn-link text-decoration-none text-muted small">
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection