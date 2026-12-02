{{-- resources/views/profile/partials/update-password-form.blade.php --}}

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')
    
    <div class="row">
        
        <div class="col-md-12 mb-3">
            <label for="update_password_current_password" class="form-label">{{ __('Password Saat Ini') }}</label>
            <div class="input-group" x-data="{ show: false }">
                <input id="update_password_current_password" 
                       name="current_password" 
                       :type="show ? 'text' : 'password'" 
                       class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                       autocomplete="current-password" />
                
                <button type="button" class="btn btn-outline-secondary" @click="show = !show" tabindex="-1">
                    <i class="fa" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-md-12 mb-3">
            <label for="update_password_password" class="form-label">{{ __('Password Baru') }}</label>
            <div class="input-group" x-data="{ show: false }">
                <input id="update_password_password" 
                       name="password" 
                       :type="show ? 'text' : 'password'" 
                       class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                       autocomplete="new-password" />
                
                <button type="button" class="btn btn-outline-secondary" @click="show = !show" tabindex="-1">
                    <i class="fa" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            
            @error('password', 'updatePassword')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="col-md-12 mb-3">
            <label for="update_password_password_confirmation" class="form-label">{{ __('Konfirmasi Password') }}</label>
            <div class="input-group" x-data="{ show: false }">
                <input id="update_password_password_confirmation" 
                       name="password_confirmation" 
                       :type="show ? 'text' : 'password'" 
                       class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" 
                       autocomplete="new-password" />
                
                <button type="button" class="btn btn-outline-secondary" @click="show = !show" tabindex="-1">
                    <i class="fa" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            
            @error('password_confirmation', 'updatePassword')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>
        
    </div>

    <div class="d-flex align-items-center gap-4 mt-4 justify-content-end">
        
        <button type="submit" class="btn btn-primary me-2">
            {{ __('Simpan Perubahan') }}
        </button>

        @if (session('status') === 'password-updated')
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