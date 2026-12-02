document.addEventListener('DOMContentLoaded', function () {
    const kategoriSelect = document.getElementById('kategori_tes');
    const formContainer = document.getElementById('parameter-form');
    const caborId = window.CABOR_ID;

    if (!kategoriSelect || !formContainer) return;

    kategoriSelect.addEventListener('change', async function () {
        const kategori = this.value;
        if (!kategori) {
            formContainer.innerHTML = '<p class="text-muted">Silakan pilih kategori tes terlebih dahulu.</p>';
            return;
        }

        try {
            formContainer.innerHTML = '<p class="text-info">Memuat parameter...</p>';
            const response = await fetch(`/admin/ajax/parameter-tests/${caborId}/${encodeURIComponent(kategori)}`);
            const parameters = await response.json();

            if (parameters.length === 0) {
                formContainer.innerHTML = `<p class="text-danger">Tidak ada parameter untuk kategori <b>${kategori}</b>.</p>`;
                return;
            }

            let html = '';
            parameters.forEach(param => {
                const satuan = param.satuan ? ` <small class="text-muted">(${param.satuan})</small>` : '';
                const keterangan = param.keterangan ? `<small class="text-muted d-block">${param.keterangan}</small>` : '';

                html += `<div class="mb-3">
                    <label class="form-label">${param.nama_parameter}${satuan}</label>`;

                switch (param.tipe_input) {
                    case 'number':
                        html += `<input type="number" name="parameter[${param.id}][nilai]" class="form-control">`;
                        break;
                    case 'date':
                        html += `<input type="date" name="parameter[${param.id}][nilai]" class="form-control">`;
                        break;
                    case 'textarea':
                        html += `<textarea name="parameter[${param.id}][nilai]" class="form-control"></textarea>`;
                        break;
                    case 'select':
                        const opsi = JSON.parse(param.opsi || '[]');
                        html += `<select name="parameter[${param.id}][nilai]" class="form-select">`;
                        opsi.forEach(o => html += `<option value="${o}">${o}</option>`);
                        html += `</select>`;
                        break;
                    default:
                        html += `<input type="text" name="parameter[${param.id}][nilai]" class="form-control">`;
                }

                html += `${keterangan}
                    <input type="text" name="parameter[${param.id}][catatan]" class="form-control mt-2" placeholder="Catatan (opsional)">
                </div>`;
            });

            formContainer.innerHTML = html;
        } catch (error) {
            console.error(error);
            formContainer.innerHTML = '<p class="text-danger">Gagal memuat parameter. Coba lagi.</p>';
        }
    });
});
