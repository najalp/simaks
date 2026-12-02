{{-- layouts/partials/admin/scripts.blade.php --}}

<script src="{{ asset('admin/assets/js/plugin/webfont/webfont.min.js') }}"></script>
<script>
    WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
            families: [
                "Font Awesome 5 Solid",
                "Font Awesome 5 Regular",
                "Font Awesome 5 Brands",
                "simple-line-icons",
            ],
            urls: ["{{ asset('admin/assets/css/fonts.min.css') }}"],
        },
        active: function () {
            sessionStorage.fonts = true;
        },
    });
</script>

<script src="{{ asset('admin/assets/js/core/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/chart.js/chart.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/chart-circle/circles.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/jsvectormap/world.js') }}"></script>
<script src="{{ asset('admin/assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/kaiadmin.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    
    if ($.fn.select2) {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
    }

    if ($.fn.summernote) {
        $('.summernote').summernote({
            placeholder: 'Tulis konten disini...',
            tabsize: 2,
            height: 200
        });
    }

    @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal!',
            html: `Harap periksa kembali isian form Anda.<br><br>
                   <ul style="text-align: left; margin-bottom: 0; font-size: 14px;">
                       @foreach ($errors->all() as $error)
                           <li>{{ $error }}</li>
                       @endforeach
                   </ul>`,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#d33',
            background: '#f8d7da',
            color: '#842029'
        });
    @endif

    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            html: `{!! session('success') !!}`,
            timer: 2500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
            background: '#d1e7dd',
            color: '#0f5132'
        });
    @elseif (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: `{!! session('error') !!}`,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#d33',
            background: '#f8d7da',
            color: '#842029'
        });
    @elseif (session('warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            html: `{!! session('warning') !!}`,
            timer: 3000,
            showConfirmButton: true,
            confirmButtonColor: '#f6c23e',
            background: '#fff3cd',
            color: '#664d03'
        });
    @elseif (session('info'))
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            html: `{!! session('info') !!}`,
            timer: 2500,
            showConfirmButton: false,
            toast: true,
            position: 'bottom-end',
            background: '#cff4fc',
            color: '#055160'
        });
    @endif

    $(document).on('submit', '.delete-form', function(e) {
        e.preventDefault(); 
        var form = this;

        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',     
            cancelButtonColor: '#6c757d',  
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true 
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menghapus...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });
                form.submit(); 
            }
        });
    });

});
</script>