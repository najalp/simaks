// resources/js/parameter-test-ajax.js
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('sidebar-cabor');
  const tableContainer = document.getElementById('parameter-table-container');

  if (!sidebar) return;

  // === 1️⃣ Klik CABOR ===
  sidebar.querySelectorAll('.cabor-item').forEach(item => {
    item.addEventListener('click', async e => {
      e.preventDefault();

      const caborId = item.dataset.caborId;
      const kategoriContainer = document.getElementById(`kategori-${caborId}`);
      const kategoriList = kategoriContainer.querySelector('.kategori-list');

      // Tutup kategori lain
      document.querySelectorAll('.kategori-container').forEach(c => {
        if (c.id !== `kategori-${caborId}`) c.classList.remove('show');
      });

      // Toggle tampil/sembunyi
      kategoriContainer.classList.toggle('show');

      // Jika sudah pernah dimuat, jangan fetch ulang
      if (kategoriList.dataset.loaded === 'true') return;

      kategoriList.innerHTML = `
        <div class="text-center text-muted small py-2">
          <i class="fa fa-spinner fa-spin me-1"></i> Memuat kategori...
        </div>
      `;

      try {
        const res = await fetch(`/admin/ajax/kategori-by-cabor/${caborId}`);
        const data = await res.json();

        kategoriList.innerHTML = '';

        if (!data.length) {
          kategoriList.innerHTML = `<div class="text-muted ps-3 py-2 small">
            <i class="fa fa-info-circle me-1"></i> Tidak ada kategori untuk cabor ini.
          </div>`;
          return;
        }

        // Render kategori dinamis
        data.forEach(k => {
          const a = document.createElement('a');
          a.href = '#';
          a.className = 'list-group-item list-group-item-action kategori-item small';
          a.dataset.caborId = caborId;
          a.dataset.kategori = k.kategori_tes;
          a.innerHTML = `<i class="fa fa-chevron-right me-1"></i> ${k.kategori_tes}`;
          kategoriList.appendChild(a);
        });

        kategoriList.dataset.loaded = 'true';

        // Tambahkan event listener ke setiap kategori
        kategoriList.querySelectorAll('.kategori-item').forEach(kt => {
          kt.addEventListener('click', onKategoriClick);
        });
      } catch (error) {
        kategoriList.innerHTML = `<div class="text-danger ps-3 py-2 small">
          <i class="fa fa-times-circle me-1"></i> Gagal memuat kategori.
        </div>`;
      }
    });
  });

  // === 2️⃣ Klik KATEGORI TES ===
  async function onKategoriClick(e) {
    e.preventDefault();
    const caborId = this.dataset.caborId;
    const kategori = this.dataset.kategori;

    // Highlight kategori aktif
    document.querySelectorAll('.kategori-item').forEach(i => i.classList.remove('active', 'bg-primary', 'text-white'));
    this.classList.add('active', 'bg-primary', 'text-white');

    // Placeholder loading
    tableContainer.innerHTML = `
      <div class="text-center py-5 text-muted">
        <div class="spinner-border text-primary mb-2" role="status"></div>
        <div>Memuat parameter tes...</div>
      </div>
    `;

    try {
      const res = await fetch(`/admin/parameter-tests/ajax/${caborId}/${encodeURIComponent(kategori)}`);
      const html = await res.text();
      tableContainer.innerHTML = html;

      // Reaktifkan tooltip Bootstrap
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.map(el => new bootstrap.Tooltip(el));
    } catch (error) {
      tableContainer.innerHTML = `
        <div class="alert alert-danger text-center my-3">
          <i class="fa fa-times-circle me-1"></i> Gagal memuat data parameter tes.
        </div>`;
    }
  }
});
