{{-- resources/views/profile/partials/update-profile-information-form.blade.php --}}

<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

{{-- Formulir utama untuk update informasi profil --}}
<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="mb-3">
        <label for="name" class="form-label">{{ __('Nama') }}</label>
        <input id="name" 
               name="name" 
               type="text" 
               class="form-control @error('name') is-invalid @enderror" 
               value="{{ old('name', $user->name) }}" 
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
        <label for="email" class="form-label">{{ __('Email') }}</label>
        <input id="email" 
               name="email" 
               type="email" 
               class="form-control @error('email') is-invalid @enderror" 
               value="{{ old('email', $user->email) }}" 
               required 
               autocomplete="username" />

        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        
        {{-- Logika Verifikasi Email --}}
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-2">
                <p class="text-sm text-muted">
                    {{ __('Alamat email Anda belum terverifikasi.') }}

                    <button form="send-verification" class="btn btn-link btn-sm p-0">
                        {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-success small">
                        {{ __('Tautan verifikasi baru telah dikirim ke alamat email Anda.') }}
                    </p>
                @endif
            </div>
        @endif
    </div>

    <div class="d-flex align-items-center justify-content-end gap-3 mt-4">
        
        <button type="submit" class="btn btn-primary me-2">
            {{ __('Simpan Perubahan') }}
        </button>

        {{-- Pesan "Tersimpan" --}}
        @if (session('status') === 'profile-updated')
            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="text-sm text-success"
            >{{ __('Berhasil disimpan.') }}</p>
        @endif
    </div>
</form>