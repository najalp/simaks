{{-- resources/views/admin/event/_show_header.blade.php --}}
<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <h4 class="page-title mb-0">Detail Event</h4>
    <ul class="breadcrumbs mb-0">
        <li class="nav-home"><a href="{{ route('dashboard') }}"><i class="icon-home"></i></a></li>
        <li class="separator"><i class="icon-arrow-right"></i></li>
        <li class="nav-item"><a href="{{ route('admin.event.index') }}">Event</a></li>
        <li class="separator"><i class="icon-arrow-right"></i></li>
        <li class="nav-item"><a>{{ $event->nama_event }}</a></li>
    </ul>
</div>