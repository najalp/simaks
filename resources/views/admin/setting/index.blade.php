{{-- resources/views/admin/setting/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Identitas Website')

@section('content')
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Identitas Website</h3>
        <h6 class="op-7 mb-2">Kelola informasi umum, logo, favicon, navbar, kontak, dan media sosial website.</h6>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Formulir Pengaturan</h4>
            </div>

            <div class="card-body">
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <ul class="nav nav-tabs mb-3" id="settingsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="identity-tab" data-bs-toggle="tab" data-bs-target="#identity" type="button">
                                <i class="fas fa-info-circle me-1"></i> Identitas & Logo
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="navbar-tab" data-bs-toggle="tab" data-bs-target="#navbar" type="button">
                                <i class="fas fa-bars me-1"></i> Menu Navbar
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer" type="button">
                                <i class="fas fa-link me-1"></i> Footer Links
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#social" type="button">
                                <i class="fas fa-globe me-1"></i> Media Sosial & SEO
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="settingsTabContent">
                        <div class="tab-pane fade show active" id="identity" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-muted border-bottom pb-2 mb-3">Identitas Utama</h5>

                                    <div class="mb-3">
                                        <label for="site_name" class="form-label">Nama Website</label>
                                        <input type="text" 
                                               class="form-control @error('site_name') is-invalid @enderror" 
                                               name="site_name" 
                                               value="{{ old('site_name', $setting->site_name) }}" 
                                               required>
                                        @error('site_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Logo Website</label>
                                        @if($setting->logo)
                                            <div class="mb-2">
                                                <img src="{{ asset('web/img/' . $setting->logo) }}" alt="Logo" style="max-height: 80px;" class="border p-2">
                                            </div>
                                        @endif
                                        <input type="file" class="form-control @error('logo') is-invalid @enderror" name="logo" accept="image/*">
                                        <small class="text-muted">Format: JPG, PNG, SVG (Max: 2MB)</small>
                                        @error('logo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="show_logo_text" id="show_logo_text" value="1" {{ old('show_logo_text', $setting->show_logo_text) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="show_logo_text">
                                                Tampilkan nama website di samping logo
                                            </label>
                                        </div>
                                        <small class="text-muted">Jika dicentang, nama website akan muncul di sebelah logo navbar</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Favicon</label>
                                        @if($setting->favicon)
                                            <div class="mb-2">
                                                <img src="{{ asset('web/img/' . $setting->favicon) }}" alt="Favicon" style="max-height: 32px;" class="border p-1">
                                            </div>
                                        @endif
                                        <input type="file" class="form-control @error('favicon') is-invalid @enderror" name="favicon" accept=".ico,.png">
                                        <small class="text-muted">Format: ICO, PNG (Max: 1MB)</small>
                                        @error('favicon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h5 class="text-muted border-bottom pb-2 mb-3">Informasi Kontak</h5>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Kontak</label>
                                        <input type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               name="email" 
                                               value="{{ old('email', $setting->email) }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon</label>
                                        <input type="text" 
                                               class="form-control @error('phone') is-invalid @enderror" 
                                               name="phone" 
                                               value="{{ old('phone', $setting->phone) }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Alamat</label>
                                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                                  name="address" 
                                                  rows="3">{{ old('address', $setting->address) }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="site_description" class="form-label">Deskripsi Website (Footer & SEO)</label>
                                        <textarea class="form-control" name="site_description" rows="3">{{ old('site_description', $setting->site_description) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="navbar" role="tabpanel">
                            <h5 class="text-muted border-bottom pb-2 mb-3">Pengaturan Menu Navigasi</h5>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Petunjuk:</strong> Atur menu navigasi yang tampil di header website. Anda dapat menambah, mengedit, atau menonaktifkan menu.
                            </div>

                            <div id="navbar-menu-container" class="mb-3">
                            </div>

                            <button type="button" class="btn btn-primary btn-sm" id="add-menu-btn">
                                <i class="fas fa-plus me-1"></i> Tambah Menu
                            </button>

                            <input type="hidden" name="navbar_menus" id="navbar_menus_input">
                        </div>
                        <div class="tab-pane fade" id="footer" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-muted border-bottom pb-2 mb-3">Useful Links</h5>
                                    
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Petunjuk:</strong> Atur link yang tampil di kolom "Useful Links" pada footer website.
                                    </div>

                                    <div id="useful-links-container" class="mb-3"></div>

                                    <button type="button" class="btn btn-primary btn-sm" id="add-useful-link-btn">
                                        <i class="fas fa-plus me-1"></i> Tambah Link
                                    </button>

                                    <input type="hidden" name="footer_useful_links" id="footer_useful_links_input">
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-muted border-bottom pb-2 mb-3">Our Services</h5>
                                    
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Petunjuk:</strong> Atur service yang tampil di kolom "Our Services" pada footer website.
                                    </div>

                                    <div id="services-container" class="mb-3"></div>

                                    <button type="button" class="btn btn-primary btn-sm" id="add-service-btn">
                                        <i class="fas fa-plus me-1"></i> Tambah Service
                                    </button>

                                    <input type="hidden" name="footer_services" id="footer_services_input">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="social" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-muted border-bottom pb-2 mb-3">Media Sosial</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Link Facebook</label>
                                        <input type="url" class="form-control" name="facebook_link" value="{{ old('facebook_link', $setting->facebook_link) }}" placeholder="https://facebook.com/...">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Link Instagram</label>
                                        <input type="url" class="form-control" name="instagram_link" value="{{ old('instagram_link', $setting->instagram_link) }}" placeholder="https://instagram.com/...">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Link Twitter/X</label>
                                        <input type="url" class="form-control" name="twitter_link" value="{{ old('twitter_link', $setting->twitter_link) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Link LinkedIn</label>
                                        <input type="url" class="form-control" name="linkedin_link" value="{{ old('linkedin_link', $setting->linkedin_link) }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h5 class="text-muted border-bottom pb-2 mb-3">SEO Settings</h5>
                                    
                                    <div class="mb-3">
                                        <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" name="meta_keywords" value="{{ old('meta_keywords', $setting->meta_keywords) }}" placeholder="logistik, pengiriman, cepat">
                                        <small class="text-muted">Pisahkan dengan koma (,)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="card-action d-flex justify-content-end mt-3 pt-3 border-top">
                        <button type="submit" class="btn btn-success me-2">
                            <i class="fa fa-save"></i> Simpan Perubahan
                        </button>
                        <button type="reset" class="btn btn-danger">
                            Batal
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
function escapeHtml(text) {
    if (typeof text !== 'string') return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

document.addEventListener('DOMContentLoaded', function () {
    const menuContainer = document.getElementById('navbar-menu-container');
    const addMenuBtn = document.getElementById('add-menu-btn');
    const navbarMenusInput = document.getElementById('navbar_menus_input');
    let menus = @json($setting->navbar_menus ?? []);
    if (menus.length === 0) {
        menus = [{ label: 'Home', url: '/', is_active: true, children: [] }];
    }

    function renderMenus() {
        menuContainer.innerHTML = '';
        menus.forEach((menu, index) => {
            const card = document.createElement('div');
            card.className = 'card mb-3';
            card.innerHTML = `
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <label class="form-label small">Label Menu</label>
                            <input type="text" class="form-control form-control-sm"
                                   value="${escapeHtml(menu.label)}"
                                   oninput="window.updateMenu(${index}, 'label', this.value)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">URL</label>
                            <input type="text" class="form-control form-control-sm"
                                   value="${escapeHtml(menu.url)}"
                                   oninput="window.updateMenu(${index}, 'url', this.value)">
                            <small class="text-muted">Gunakan <code>#</code> jika ada submenu</small>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox"
                                       ${menu.is_active ? 'checked' : ''}
                                       onchange="window.updateMenu(${index}, 'is_active', this.checked)">
                                <label class="form-check-label small">Aktif</label>
                            </div>
                        </div>
                        <div class="col-md-2 text-end">
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        onclick="window.addSubMenu(${index})">
                                    <i class="fas fa-plus"></i> Sub
                                </button>
                                <button type="button" class="btn btn-sm btn-danger"
                                        onclick="window.deleteMenu(${index})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Submenu List -->
                    <div class="mt-3 ps-3 border-start" id="submenu-container-${index}">
                        ${renderSubMenus(menu.children || [], index)}
                    </div>
                </div>
            `;
            menuContainer.appendChild(card);
        });

        navbarMenusInput.value = JSON.stringify(menus);
    }
    function renderSubMenus(children, parentIndex) {
        if (!children.length) {
            return '<p class="text-muted small mb-0">Tidak ada submenu.</p>';
        }

        return children.map((sub, subIndex) => `
            <div class="card mb-2" style="background:#f8f9fa; border-color:#dee2e6;">
                <div class="card-body p-2">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm"
                                   placeholder="Label Submenu"
                                   value="${escapeHtml(sub.label)}"
                                   oninput="window.updateSubMenu(${parentIndex}, ${subIndex}, 'label', this.value)">
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm"
                                   placeholder="URL"
                                   value="${escapeHtml(sub.url)}"
                                   oninput="window.updateSubMenu(${parentIndex}, ${subIndex}, 'url', this.value)">
                        </div>
                        <div class="col-md-1">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox"
                                       ${sub.is_active ? 'checked' : ''}
                                       onchange="window.updateSubMenu(${parentIndex}, ${subIndex}, 'is_active', this.checked)">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-danger"
                                    onclick="window.deleteSubMenu(${parentIndex}, ${subIndex})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }
    window.updateMenu = function (index, field, value) {
        menus[index][field] = value;
        navbarMenusInput.value = JSON.stringify(menus);
    };

    window.deleteMenu = function (index) {
        if (confirm('Hapus menu ini beserta semua submennya?')) {
            menus.splice(index, 1);
            renderMenus();
        }
    };

    window.addMenu = function () {
        menus.push({ label: 'Menu Baru', url: '#', is_active: true, children: [] });
        renderMenus();
    };

    window.addSubMenu = function (parentIndex) {
        if (!menus[parentIndex].children) menus[parentIndex].children = [];
        menus[parentIndex].children.push({
            label: 'Submenu Baru',
            url: '#',
            is_active: true
        });
        renderMenus();
    };

    window.updateSubMenu = function (parentIndex, subIndex, field, value) {
        menus[parentIndex].children[subIndex][field] = value;
        navbarMenusInput.value = JSON.stringify(menus);
    };

    window.deleteSubMenu = function (parentIndex, subIndex) {
        if (confirm('Hapus submenu ini?')) {
            menus[parentIndex].children.splice(subIndex, 1);
            renderMenus();
        }
    };

    addMenuBtn.addEventListener('click', window.addMenu);
    renderMenus();
    const usefulLinksContainer = document.getElementById('useful-links-container');
    const addUsefulLinkBtn = document.getElementById('add-useful-link-btn');
    const usefulLinksInput = document.getElementById('footer_useful_links_input');
    
    let usefulLinks = @json($setting->footer_useful_links ?? []);
    if (usefulLinks.length === 0) {
        usefulLinks = [
            { label: 'Home', url: '/', is_active: true },
            { label: 'About us', url: '/about', is_active: true },
            { label: 'Services', url: '/services', is_active: true },
            { label: 'Terms of service', url: '#', is_active: true },
            { label: 'Privacy policy', url: '#', is_active: true }
        ];
    }

    function renderUsefulLinks() {
        usefulLinksContainer.innerHTML = '';
        usefulLinks.forEach((link, index) => {
            const linkItem = document.createElement('div');
            linkItem.className = 'card mb-2';
            linkItem.innerHTML = `
                <div class="card-body p-2">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" 
                                   placeholder="Label" 
                                   value="${escapeHtml(link.label)}" 
                                   oninput="window.updateUsefulLink(${index}, 'label', this.value)">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" 
                                   placeholder="URL" 
                                   value="${escapeHtml(link.url)}" 
                                   oninput="window.updateUsefulLink(${index}, 'url', this.value)">
                        </div>
                        <div class="col-md-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       ${link.is_active ? 'checked' : ''} 
                                       onchange="window.updateUsefulLink(${index}, 'is_active', this.checked)">
                                <label class="form-check-label small">Aktif</label>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-sm" onclick="window.deleteUsefulLink(${index})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            usefulLinksContainer.appendChild(linkItem);
        });
        usefulLinksInput.value = JSON.stringify(usefulLinks);
    }

    window.updateUsefulLink = function(index, field, value) {
        usefulLinks[index][field] = value;
        usefulLinksInput.value = JSON.stringify(usefulLinks);
    };

    window.deleteUsefulLink = function(index) {
        if (confirm('Hapus link ini?')) {
            usefulLinks.splice(index, 1);
            renderUsefulLinks();
        }
    };

    addUsefulLinkBtn.addEventListener('click', function() {
        usefulLinks.push({ label: 'Link Baru', url: '#', is_active: true });
        renderUsefulLinks();
    });

    renderUsefulLinks();
    const servicesContainer = document.getElementById('services-container');
    const addServiceBtn = document.getElementById('add-service-btn');
    const servicesInput = document.getElementById('footer_services_input');
    
    let services = @json($setting->footer_services ?? []);
    if (services.length === 0) {
        services = [
            { label: 'Web Design', url: '#', is_active: true },
            { label: 'Web Development', url: '#', is_active: true },
            { label: 'Product Management', url: '#', is_active: true },
            { label: 'Marketing', url: '#', is_active: true },
            { label: 'Graphic Design', url: '#', is_active: true }
        ];
    }

    function renderServices() {
        servicesContainer.innerHTML = '';
        services.forEach((service, index) => {
            const serviceItem = document.createElement('div');
            serviceItem.className = 'card mb-2';
            serviceItem.innerHTML = `
                <div class="card-body p-2">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" 
                                   placeholder="Nama Service" 
                                   value="${escapeHtml(service.label)}" 
                                   oninput="window.updateService(${index}, 'label', this.value)">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" 
                                   placeholder="URL" 
                                   value="${escapeHtml(service.url)}" 
                                   oninput="window.updateService(${index}, 'url', this.value)">
                        </div>
                        <div class="col-md-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" 
                                       ${service.is_active ? 'checked' : ''} 
                                       onchange="window.updateService(${index}, 'is_active', this.checked)">
                                <label class="form-check-label small">Aktif</label>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-sm" onclick="window.deleteService(${index})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            servicesContainer.appendChild(serviceItem);
        });
        servicesInput.value = JSON.stringify(services);
    }

    window.updateService = function(index, field, value) {
        services[index][field] = value;
        servicesInput.value = JSON.stringify(services);
    };

    window.deleteService = function(index) {
        if (confirm('Hapus service ini?')) {
            services.splice(index, 1);
            renderServices();
        }
    };

    addServiceBtn.addEventListener('click', function() {
        services.push({ label: 'Service Baru', url: '#', is_active: true });
        renderServices();
    });

    renderServices();
});
</script>

@endsection