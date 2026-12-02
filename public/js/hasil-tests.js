document.addEventListener('DOMContentLoaded', () => {

    const sidebar = document.querySelector('#sidebar-cabor');
    const panelPlaceholder = document.querySelector('#panel-placeholder');
    const panelHeader = document.querySelector('#panel-header');
    const judulKategori = document.querySelector('#judul-kategori');
    const kategoriWrapper = document.querySelector('#kategori-wrapper');
    const tableContainer = document.querySelector('#table-container');
    const btnTambah = document.querySelector('#btn-tambah');

    /** CLICK CABOR */
    sidebar.addEventListener('click', async (ev) => {
        const cabor = ev.target.closest('.cabor-item');
        if (!cabor) return;

        const caborId = cabor.dataset.caborId;

        // collapse yang lain
        document.querySelectorAll('.kategori-container.show').forEach(el => {
            if (el.id !== `kategori-${caborId}`) {
                bootstrap.Collapse.getOrCreateInstance(el).hide();
            }
        });

        // toggle kategori
        const kontainer = document.getElementById(`kategori-${caborId}`);
        bootstrap.Collapse.getOrCreateInstance(kontainer).toggle();

        const list = kontainer.querySelector('.kategori-list');

        if (list.dataset.loaded === 'true') return;

        list.innerHTML = `<div class="p-2 small text-muted">Memuat kategori...</div>`;

        const url = window.routes.kategori.replace('__ID__', caborId);
        const res = await fetch(url);
        const data = await res.json();

        list.innerHTML = '';
        if (data.length === 0) {
            list.innerHTML = `<div class="p-2 small text-muted">Tidak ada kategori.</div>`;
            return;
        }

        data.forEach(k => {
            const a = document.createElement('a');
            a.href = "javascript:void(0)";
            a.className = "list-group-item list-group-item-action kategori-item";
            a.dataset.caborId = caborId;
            a.dataset.kategori = k.kategori_tes;
            a.innerHTML = k.kategori_tes;
            list.appendChild(a);
        });

        list.dataset.loaded = "true";
    });

    /** CLICK KATEGORI */
    sidebar.addEventListener('click', async (ev) => {
        const kt = ev.target.closest('.kategori-item');
        if (!kt) return;

        const caborId = kt.dataset.caborId;
        const kategori = kt.dataset.kategori;

        panelPlaceholder.style.display = 'none';
        panelHeader.style.display = 'block';

        judulKategori.innerHTML = `Kategori: ${kategori}`;
        kategoriWrapper.innerHTML = `Kategori: <b>${kategori}</b>`;

        btnTambah.href = `${window.routes.tambah}?cabor=${caborId}&kategori=${encodeURIComponent(kategori)}`;
        btnTambah.style.pointerEvents = 'auto';

        tableContainer.innerHTML =
            `<div class="text-center py-4"><div class="spinner-border"></div></div>`;

        const url = window.routes.data
            .replace('__CABOR__', caborId)
            .replace('__KAT__', encodeURIComponent(kategori));

        const res = await fetch(url);

        if (!res.ok) {
            tableContainer.innerHTML =
                `<div class="alert alert-danger text-center">Gagal memuat data hasil.</div>`;
            return;
        }

        const json = await res.json();
        renderTable(json);
    });

    /** RENDER TABEL */
    function renderTable(data) {

        const parameters = data.parameters;
        const rows = data.rows;

        let html = `
        <div class="table-responsive">
        <table class="table table-striped table-hover">
        <thead class="table-dark text-center">
        <tr>
            <th>No</th>
            <th class="text-start">Atlet</th>
            <th>Gender</th>
        `;

        parameters.forEach(p => {
            html += `<th>${p.nama}<br><small>${p.satuan ?? ''}</small></th>`;
        });

        html += `
            <th>Tanggal</th>
            <th>Penguji</th>
            <th class="text-start">Catatan</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        `;

        if (rows.length === 0) {
            html += `<tr><td colspan="12" class="text-center py-4 text-muted">Belum ada data</td></tr>`;
        } else {

            rows.forEach((r,i) => {

                html += `
                <tr class="text-center">
                    <td>${i+1}</td>
                    <td class="text-start fw-semibold">${r.atlet_nama}</td>
                    <td>${r.gender}</td>
                `;

                parameters.forEach(p => {
                    const cell = r.parameters[p.id];
                    html += `<td>${cell?.nilai ?? '-'}</td>`;
                });

                html += `
                    <td>${r.tanggal_tes_formatted ?? '-'}</td>
                    <td>${r.penguji ?? '-'}</td>
                    <td class="text-start">${r.catatan ?? '-'}</td>
                    <td>
                        <a class="btn btn-warning btn-sm"
                           href="${window.routes.edit.replace('__ID__', 
                           r.parameters[parameters[0].id]?.hasil_id ?? '')}">
                           <i class="fa fa-edit"></i>
                        </a>
                    </td>
                </tr>`;
            });
        }

        html += `</tbody></table></div>`;
        tableContainer.innerHTML = html;
    }
});
