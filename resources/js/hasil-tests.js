// resources/js/hasil-tests.js
// Full AJAX Hasil Tests (sidebar cabor -> kategori -> tabel kanan)
// Designed to be loaded with: <script src="{{ asset('js/hasil-tests.js') }}"></script>
// or via Vite (if you import it in app.js).

document.addEventListener('DOMContentLoaded', () => {
  console.log("HALAMAN HASIL TESTS — SCRIPT BERJALAN!");

  const sidebar = document.getElementById('sidebar-cabor');
  if (!sidebar) {
    console.warn('Sidebar cabor tidak ditemukan, abort script hasil-tests.js');
    return;
  }

  const panelPlaceholder = document.getElementById('panel-placeholder');
  const panelHeader = document.getElementById('panel-header');
  const judulKategori = document.getElementById('judul-kategori');
  const kategoriWrapper = document.getElementById('kategori-wrapper');
  const tableContainer = document.getElementById('table-container');
  const btnTambah = document.getElementById('btn-tambah');

  // Helper replace token in route template
  function routeReplace(template, key, val) {
    return template.replace(new RegExp(key, 'g'), val);
  }

  // Attach click on each cabor item
  sidebar.querySelectorAll('.cabor-item').forEach(item => {
    item.addEventListener('click', async (e) => {
      e.preventDefault();

      const caborId = item.dataset.caborId;
      const kategoriContainer = document.getElementById(`kategori-${caborId}`);
      if (!kategoriContainer) {
        console.error('Kategori container tidak ada untuk cabor:', caborId);
        return;
      }
      const kategoriList = kategoriContainer.querySelector('.kategori-list');

      // tutup kategori lain (collapse)
      document.querySelectorAll('.kategori-container.show').forEach(el => {
        if (el.id !== kategoriContainer.id) {
          const bs = bootstrap.Collapse.getInstance(el);
          if (bs) bs.hide();
        }
      });

      // toggle this
      const collapse = bootstrap.Collapse.getOrCreateInstance(kategoriContainer);
      collapse.toggle();

      // jika sudah pernah dimuat, skip
      if (kategoriList && kategoriList.dataset.loaded === 'true') {
        console.log('Kategori sudah dimuat untuk cabor', caborId);
        return;
      }

      // placeholder loading
      kategoriList.innerHTML = `<div class="text-center text-muted small py-2"><i class="fa fa-spinner fa-spin me-1"></i> Memuat kategori...</div>`;

      try {
        const url = routeReplace(window.routes.kategori, '__ID__', caborId);
        console.log('Fetch kategori URL:', url);
        const res = await fetch(url);
        if (!res.ok) throw new Error('Gagal memuat kategori');
        const data = await res.json();

        kategoriList.innerHTML = '';

        if (!Array.isArray(data) || data.length === 0) {
          kategoriList.innerHTML = `<div class="text-muted ps-2 py-2 small"><i class="fa fa-info-circle me-1"></i> Tidak ada kategori untuk cabor ini.</div>`;
          kategoriList.dataset.loaded = 'true';
          return;
        }

        data.forEach(k => {
          const a = document.createElement('a');
          a.href = '#';
          a.className = 'list-group-item list-group-item-action kategori-item small';
          a.dataset.caborId = caborId;
          a.dataset.kategori = k.kategori_tes;
          a.innerHTML = `<i class="fa fa-angle-right me-1 text-secondary"></i> ${k.kategori_tes}`;
          kategoriList.appendChild(a);

          a.addEventListener('click', onKategoriClick);
        });

        kategoriList.dataset.loaded = 'true';
      } catch (err) {
        kategoriList.innerHTML = `<div class="text-danger ps-2 py-2 small"><i class="fa fa-times-circle me-1"></i> Gagal memuat kategori.</div>`;
        console.error(err);
      }
    });
  });

  // Handle click kategori -> load table
  async function onKategoriClick(e) {
    e.preventDefault();

    // active UI
    document.querySelectorAll('.kategori-item').forEach(i => i.classList.remove('active','bg-primary','text-white'));
    this.classList.add('active','bg-primary','text-white');

    const caborId = this.dataset.caborId;
    const kategori = this.dataset.kategori;

    // show panel
    panelPlaceholder.style.display = 'none';
    panelHeader.style.display = 'block';
    judulKategori.textContent = `Kategori: ${kategori}`;
    kategoriWrapper.innerHTML = `<div class="small text-muted">Kategori: <strong>${kategori}</strong></div>`;

    // enable tambah button -> create-final route with query params
    const tambahUrl = `${window.routes.tambah}?cabor=${encodeURIComponent(caborId)}&kategori=${encodeURIComponent(kategori)}`;
    btnTambah.setAttribute('href', tambahUrl);
    btnTambah.style.pointerEvents = 'auto';

    // loading
    tableContainer.innerHTML = `<div class="text-center py-4 text-muted"><div class="spinner-border text-primary mb-2" role="status"></div> Memuat data...</div>`;

    try {
      const url = routeReplace(window.routes.data, '__CABOR__', caborId).replace('__KAT__', encodeURIComponent(kategori));
      console.log('Fetch data URL:', url);
      const res = await fetch(url);
      if (!res.ok) throw new Error('Gagal memuat data hasil');
      const rows = await res.json();

      renderTable(rows);
    } catch (err) {
      tableContainer.innerHTML = `<div class="alert alert-danger text-center">Gagal memuat data.</div>`;
      console.error(err);
    }
  }

  // Render table
  function renderTable(rows) {
    let html = `
      <div class="table-responsive">
      <table class="table table-striped table-hover align-middle mt-2">
        <thead class="table-dark text-center">
          <tr>
            <th width="5%">No</th>
            <th class="text-start">Atlet</th>
            <th>Gender</th>
            <th class="text-start">Parameter</th>
            <th>Nilai</th>
            <th>Satuan</th>
            <th>Tanggal Tes</th>
            <th>Penguji</th>
            <th class="text-start">Catatan</th>
            <th width="12%">Aksi</th>
          </tr>
        </thead>
        <tbody>
    `;

    if (!rows || rows.length === 0) {
      html += `<tr><td colspan="10" class="text-center text-muted py-4"><i class="fa fa-info-circle me-1"></i> Belum ada data.</td></tr>`;
    } else {
      rows.forEach((r, idx) => {
        const delRoute = window.routes.destroy.replace('__ID__', r.hasil_id ?? '');
        const nilai = r.nilai ?? '-';
        const catatan = r.catatan ? (r.catatan.length > 80 ? r.catatan.substring(0,80) + '...' : r.catatan) : '-';
        const editBtn = r.hasil_id ? `<a href="${window.routes.edit.replace('__ID__', r.hasil_id)}" class="btn btn-warning btn-sm mb-1" title="Edit"><i class="fa fa-edit"></i></a>` : '';
        const delForm = r.hasil_id ? `
          <form action="${delRoute}" method="POST" data-confirm-delete data-item-name="${(r.parameter_nama || '') + ' - ' + (r.atlet_nama || '')}" class="d-inline">
            <input type="hidden" name="_token" value="${window.csrfToken}">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fa fa-trash"></i></button>
          </form>` : '';

        html += `
          <tr class="text-center">
            <td>${idx + 1}</td>
            <td class="text-start fw-semibold">${r.atlet_nama ?? '-'}</td>
            <td>${r.gender ?? '-'}</td>
            <td class="text-start">${r.parameter_nama ?? '-'}</td>
            <td>${nilai}</td>
            <td>${r.satuan ?? '-'}</td>
            <td>${r.tanggal_tes_formatted ?? '-'}</td>
            <td>${r.penguji ?? '-'}</td>
            <td class="text-start">${catatan}</td>
            <td>
              <div class="d-flex flex-column align-items-center">
                ${editBtn}
                ${delForm}
              </div>
            </td>
          </tr>
        `;
      });
    }

    html += `</tbody></table></div>`;
    tableContainer.innerHTML = html;

    // initialize tooltips if exist
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
  }
});
