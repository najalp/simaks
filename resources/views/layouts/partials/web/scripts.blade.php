{{-- layouts/partials/web/scripts.blade.php --}}

<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<div id="preloader"></div>

<script src="{{ asset('web/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('web/assets/vendor/php-email-form/validate.js') }}"></script>
<script src="{{ asset('web/assets/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('web/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('web/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('web/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

<script src="{{ asset('web/assets/js/main.js') }}"></script>

@stack('scripts')