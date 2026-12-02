{{-- resources/views/admin/cabor/partials/_menu_tabs.blade.php --}}

@php
$tabs = [
    'nomor'     => 'Nomor Cabor',
    'atlet'     => 'Atlet',
    'pelatih'   => 'Pelatih',
    'pendukung' => 'Tenaga Pendukung',
    'wasit'     => 'Wasit',
    'event'     => 'Event',  // tab baru aktif
];
@endphp

<ul class="nav nav-tabs mb-4">

    @foreach($tabs as $key => $label)

        @php
            $isActive = ($activeTab ?? 'nomor') === $key;
        @endphp

        <li class="nav-item">

            <a href="{{ route('admin.cabor.show', ['cabor' => $cabor->id, 'tab' => $key]) }}"
               class="nav-link {{ $isActive ? 'active' : '' }}">

                @switch($key)
                    @case('nomor')     <i class="fa fa-list me-1"></i> @break
                    @case('atlet')     <i class="fa fa-users me-1"></i> @break
                    @case('pelatih')   <i class="fa fa-user-tie me-1"></i> @break
                    @case('pendukung') <i class="fa fa-user-md me-1"></i> @break
                    @case('wasit')     <i class="fa fa-flag me-1"></i> @break
                    @case('event')     <i class="fa fa-calendar-alt me-1"></i> @break
                @endswitch

                {{ $label }}

            </a>

        </li>

    @endforeach

</ul>
