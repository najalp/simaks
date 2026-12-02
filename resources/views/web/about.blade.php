{{-- resources/views/web/about.blade.php --}}
@extends('layouts.web')
@section('title', 'Tentang Kami')
@section('content')

<div class="page-title dark-background" data-aos="fade" style="background-image: url({{ asset('web/assets/img/page-title-bg.jpg') }});">
  <div class="container position-relative">
    <h1>Tentang Kami</h1>
    <p>Menyajikan informasi terpadu tentang cabang olahraga dan atlet kebanggaan Indonesia</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ route('home') }}">Beranda</a></li>
        <li class="current">Tentang Kami</li>
      </ol>
    </nav>
  </div>
</div>

<section id="about" class="about section">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
        <img src="{{ asset('web/assets/img/about.jpg') }}" class="img-fluid" alt="Tentang Kami">
        <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox pulsating-play-btn"></a>
      </div>

      <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
        <h3>Pusat Informasi Cabang Olahraga Indonesia</h3>
        <p class="fst-italic">
          Website ini hadir sebagai pusat informasi terpadu tentang cabang olahraga di Indonesia — 
          menyajikan data atlet, prestasi nasional, profil pelatih, dan perkembangan terkini dari berbagai cabor 
          yang menjadi kebanggaan bangsa.
        </p>
        <ul>
          <li>
            <i class="bi bi-check2-circle"></i>
            <div>
              <h5>Visi</h5>
              <p>Menjadi sumber informasi terpercaya dan terlengkap tentang cabang olahraga dan atlet Indonesia</p>
            </div>
          </li>
          <li>
            <i class="bi bi-check2-circle"></i>
            <div>
              <h5>Misi</h5>
              <p>Menghimpun, mengelola, dan menyebarluaskan data olahraga nasional agar mudah diakses oleh publik, media, dan pemangku kepentingan</p>
            </div>
          </li>
          <li>
            <i class="bi bi-check2-circle"></i>
            <div>
              <h5>Komitmen</h5>
              <p>Menampilkan informasi yang akurat, terkini, dan objektif untuk mempromosikan prestasi olahraga Indonesia</p>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>
<section class="stats section light-background">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span data-purecounter-start="0" data-purecounter-end="25" data-purecounter-duration="1" class="purecounter"></span>
          <p>Cabang Olahraga</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span data-purecounter-start="0" data-purecounter-end="1500" data-purecounter-duration="1" class="purecounter"></span>
          <p>Atlet Terdaftar</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span data-purecounter-start="0" data-purecounter-end="150" data-purecounter-duration="1" class="purecounter"></span>
          <p>Pelatih Profesional</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="stats-item text-center w-100 h-100">
          <span data-purecounter-start="0" data-purecounter-end="45" data-purecounter-duration="1" class="purecounter"></span>
          <p>Prestasi Internasional</p>
        </div>
      </div>
    </div>
  </div>
</section>

@include('web.partials.cabang-olahraga')
<section id="features" class="features section light-background">
  <div class="container section-title" data-aos="fade-up">
    <span>Keunggulan</span>
    <h2>Kelengkapan Informasi</h2>
    <p>Alasan mengapa platform ini menjadi referensi utama tentang olahraga Indonesia</p>
  </div>

  <div class="container">
    <div class="row gy-4 align-items-center features-item">
      <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="100">
        <img src="{{ asset('web/assets/img/features-1.svg') }}" class="img-fluid" alt="Data Lengkap">
      </div>
      <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
        <h3>Data Terstruktur & Terkini</h3>
        <p class="fst-italic">
          Semua informasi disusun secara sistematis dan diperbarui berkala untuk memastikan akurasi dan relevansi.
        </p>
        <ul>
          <li><i class="bi bi-check"></i><span> Profil lengkap tiap cabang olahraga</span></li>
          <li><i class="bi bi-check"></i><span> Daftar atlet nasional dan prestasinya</span></li>
          <li><i class="bi bi-check"></i><span> Informasi pelatih dan pembina</span></li>
          <li><i class="bi bi-check"></i><span> Update event dan kompetisi terbaru</span></li>
        </ul>
      </div>
    </div>

    <div class="row gy-4 align-items-center features-item">
      <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
        <img src="{{ asset('web/assets/img/features-2.svg') }}" class="img-fluid" alt="Akses Mudah">
      </div>
      <div class="col-md-7 order-2 order-md-1" data-aos="fade-up" data-aos-delay="200">
        <h3>Akses Cepat & Ramah Pengguna</h3>
        <p class="fst-italic">
          Dirancang agar siapa saja — dari jurnalis, pelatih, hingga masyarakat umum — bisa menemukan informasi yang dibutuhkan dalam hitungan detik.
        </p>
        <ul>
          <li><i class="bi bi-check"></i><span> Navigasi intuitif dan responsif</span></li>
          <li><i class="bi bi-check"></i><span> Optimasi untuk mobile & desktop</span></li>
          <li><i class="bi bi-check"></i><span> Pencarian berdasarkan cabor, wilayah, atau nama</span></li>
          <li><i class="bi bi-check"></i><span> Tampilan bersih tanpa iklan mengganggu</span></li>
        </ul>
      </div>
    </div>

    <div class="row gy-4 align-items-center features-item">
      <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out">
        <img src="{{ asset('web/assets/img/features-3.svg') }}" class="img-fluid" alt="Dukungan Nasional">
      </div>
      <div class="col-md-7" data-aos="fade-up">
        <h3>Dukungan untuk Ekosistem Olahraga Nasional</h3>
        <p>Platform ini dibangun untuk mendukung kebangkitan olahraga Indonesia melalui transparansi dan penyebaran informasi yang baik.</p>
        <ul>
          <li><i class="bi bi-check"></i><span> Mendorong apresiasi publik terhadap atlet</span></li>
          <li><i class="bi bi-check"></i><span> Membantu media dalam peliputan olahraga</span></li>
          <li><i class="bi bi-check"></i><span> Menjadi referensi bagi sekolah dan klub</span></li>
          <li><i class="bi bi-check"></i><span> Menginspirasi generasi muda lewat prestasi nyata</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section id="team" class="team section">
  <div class="container section-title" data-aos="fade-up">
    <span>Tim Kami</span>
    <h2>Di Balik Layar</h2>
    <p>Tim yang bekerja untuk menghadirkan informasi olahraga terbaik untuk Indonesia</p>
  </div>

  <div class="container">
    <div class="row gy-5">
      <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
        <div class="member-img">
          <img src="{{ asset('web/assets/img/team/team-1.jpg') }}" class="img-fluid" alt="Budi Santoso">
          <div class="social">
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
          </div>
        </div>
        <div class="member-info text-center">
          <h4>Budi Santoso</h4>
          <span>Founder & Editor</span>
          <p>Mantan jurnalis olahraga dengan pengalaman 10 tahun meliput event nasional dan internasional.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="200">
        <div class="member-img">
          <img src="{{ asset('web/assets/img/team/team-2.jpg') }}" class="img-fluid" alt="Siti Nurhaliza">
          <div class="social">
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
          </div>
        </div>
        <div class="member-info text-center">
          <h4>Siti Nurhaliza</h4>
          <span>Manajer Konten</span>
          <p>Bertanggung jawab atas akurasi data dan pembaruan informasi setiap cabang olahraga.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="300">
        <div class="member-img">
          <img src="{{ asset('web/assets/img/team/team-3.jpg') }}" class="img-fluid" alt="Ahmad Fauzi">
          <div class="social">
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
          </div>
        </div>
        <div class="member-info text-center">
          <h4>Ahmad Fauzi</h4>
          <span>Web Developer</span>
          <p>Mengembangkan platform digital yang cepat, aman, dan mudah diakses oleh semua kalangan.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<section id="call-to-action" class="call-to-action section dark-background">
  <img src="{{ asset('web/assets/img/cta-bg.jpg') }}" alt="">

  <div class="container">
    <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
      <div class="col-xl-10">
        <div class="text-center">
          <h3>Ada Informasi yang Kurang Akurat?</h3>
          <p>Kami sangat menghargai masukan dari Anda. Bantu kami memperbaiki dan melengkapi data olahraga Indonesia.</p>
          <a class="cta-btn" href="/contact">Kirim Masukan</a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection