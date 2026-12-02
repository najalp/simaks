{{-- layouts/partials/web/footer.blade.php --}}
<footer id="footer" class="footer dark-background">

  <div class="container footer-top">
    <div class="row gy-4">
      <div class="col-lg-5 col-md-12 footer-about">
        <a href="{{ url('/') }}" class="logo d-flex align-items-center">
          <span class="sitename">{{ $site_settings->site_name ?? 'Logis' }}</span>
        </a>
        <p>{{ $site_settings->site_description }}</p>
        
        <div class="social-links d-flex mt-4">
          @if(!empty($site_settings->twitter_link))
            <a href="{{ $site_settings->twitter_link }}" target="_blank"><i class="bi bi-twitter-x"></i></a>
          @endif

          @if(!empty($site_settings->facebook_link))
            <a href="{{ $site_settings->facebook_link }}" target="_blank"><i class="bi bi-youtube"></i></a>
          @endif

          @if(!empty($site_settings->instagram_link))
            <a href="{{ $site_settings->instagram_link }}" target="_blank"><i class="bi bi-instagram"></i></a>
          @endif

          @if(!empty($site_settings->linkedin_link))
            <a href="{{ $site_settings->linkedin_link }}" target="_blank"><i class="bi bi-linkedin"></i></a>
          @endif
        </div>
      </div>
      <div class="col-lg-2 col-6 footer-links">
        <h4>Halaman</h4>
        <ul>
          @if(!empty($site_settings->footer_useful_links) && is_array($site_settings->footer_useful_links))
            @foreach($site_settings->footer_useful_links as $link)
              @if(isset($link['is_active']) && $link['is_active'])
                <li><a href="{{ $link['url'] ?? '#' }}">{{ $link['label'] ?? 'Link' }}</a></li>
              @endif
            @endforeach
          @else
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About us</a></li>
            <li><a href="{{ url('/services') }}">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          @endif
        </ul>
      </div>
      <div class="col-lg-2 col-6 footer-links">
        <h4>Data Keolahragaan</h4>
        <ul>
          @if(!empty($site_settings->footer_services) && is_array($site_settings->footer_services))
            @foreach($site_settings->footer_services as $service)
              @if(isset($service['is_active']) && $service['is_active'])
                <li><a href="{{ $service['url'] ?? '#' }}">{{ $service['label'] ?? 'Service' }}</a></li>
              @endif
            @endforeach
          @else
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          @endif
        </ul>
      </div>
      <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
        <h4>Contact Us</h4>
        <p>{!! nl2br(e($site_settings->address ?? '')) !!}</p>
        
        @if(!empty($site_settings->phone))
        <p class="mt-4">
            <strong>Phone:</strong> 
            <span>{{ $site_settings->phone }}</span>
        </p>
        @endif

        @if(!empty($site_settings->email))
        <p>
            <strong>Email:</strong> 
            <span>{{ $site_settings->email }}</span>
        </p>
        @endif
      </div>

    </div>
  </div>

  <div class="container copyright text-center mt-4">
    <p>© <span>Copyright</span> <strong class="px-1 sitename">{{ $site_settings->site_name ?? 'Logis' }}</strong> <span>All Rights Reserved</span></p>
    <div class="credits">
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </div>

</footer>