{{-- resources/views/profile/partials/delete-user-form.blade.php --}}

<section>
    
    <button 
        type="button" 
        class="btn btn-danger"
        data-bs-toggle="modal" 
        data-bs-target="#confirmUserDeletionModal"
    >
        {{ __('Hapus Akun') }}
    </button>

    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header border-0 pb-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body pt-0 px-4">
                        
                        <h2 class="h5 fw-bold">
                            {{ __('Apakah Anda yakin ingin menghapus akun Anda?') }}
                        </h2>

                        <p class="mt-2 text-muted small">
                            {{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Mohon masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun Anda secara permanen.') }}
                        </p>

                        <div class="mt-4">
                            <label for="password" class="form-label visually-hidden">{{ __('Password') }}</label>
                            
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                placeholder="{{ __('Password') }}"
                                autofocus
                            />
                            
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between border-0 pt-0 px-4 pb-4">
                        
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            {{ __('Batal') }}
                        </button>

                        <button type="submit" class="btn btn-danger">
                            {{ __('Hapus Akun') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
   

</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if ($errors->userDeletion->isNotEmpty())
            var myModal = new bootstrap.Modal(document.getElementById('confirmUserDeletionModal'));
            myModal.show();
        @endif
    });
</script>
@endpush