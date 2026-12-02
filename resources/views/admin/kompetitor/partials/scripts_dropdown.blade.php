{{-- resources/views/admin/kompetitor/partials/scripts_dropdown.blade.php --}}
<script>
/**
 * Dropdown cascade:
 * - /admin/ajax/nomor/{cabor_id}  -> returns nomor list
 * - /admin/ajax/spesialis/{nomor_id} -> returns spesialis list
 *
 * This script expects JSON arrays of objects with at least {id, no_cabor} or {id, spesialis}
 */

document.addEventListener('DOMContentLoaded', function () {
    const caborSelect = document.getElementById('caborSelect');
    const nomorSelect = document.getElementById('nomorSelect');
    const spesialisSelect = document.getElementById('spesialisSelect');

    if (!caborSelect) return;

    caborSelect.addEventListener('change', function () {
        const id = this.value;
        nomorSelect.innerHTML = '<option>Loading...</option>';
        nomorSelect.disabled = true;
        spesialisSelect.innerHTML = '<option value="">-- Pilih Nomor Terlebih Dahulu --</option>';
        spesialisSelect.disabled = true;

        if (!id) {
            nomorSelect.innerHTML = '<option value="">-- Pilih Cabor Terlebih Dahulu --</option>';
            nomorSelect.disabled = true;
            return;
        }

        fetch('/admin/ajax/nomor/' + id)
            .then(res => {
                if (!res.ok) throw new Error('Network response not ok');
                return res.json();
            })
            .then(data => {
                nomorSelect.innerHTML = '<option value="">-- Pilih Nomor --</option>';
                data.forEach(n => {
                    const opt = document.createElement('option');
                    opt.value = n.id;
                    opt.textContent = n.no_cabor ?? n.nama ?? ('Nomor ' + n.id);
                    nomorSelect.appendChild(opt);
                });
                nomorSelect.disabled = false;
            })
            .catch(err => {
                console.error(err);
                nomorSelect.innerHTML = '<option value="">-- Gagal Memuat Data --</option>';
                nomorSelect.disabled = true;
            });
    });

    if (nomorSelect) {
        nomorSelect.addEventListener('change', function () {
            const id = this.value;
            spesialisSelect.innerHTML = '<option>Loading...</option>';
            spesialisSelect.disabled = true;

            if (!id) {
                spesialisSelect.innerHTML = '<option value="">-- Pilih Nomor Terlebih Dahulu --</option>';
                spesialisSelect.disabled = true;
                return;
            }

            fetch('/admin/ajax/spesialis/' + id)
                .then(res => {
                    if (!res.ok) throw new Error('Network response not ok');
                    return res.json();
                })
                .then(data => {
                    spesialisSelect.innerHTML = '<option value="">-- Pilih Spesialis --</option>';
                    data.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s.id;
                        opt.textContent = s.spesialis ?? ('Spesialis ' + s.id);
                        spesialisSelect.appendChild(opt);
                    });
                    spesialisSelect.disabled = false;
                })
                .catch(err => {
                    console.error(err);
                    spesialisSelect.innerHTML = '<option value="">-- Gagal Memuat Data --</option>';
                    spesialisSelect.disabled = true;
                });
        });
    }

    const initialNomorDisabled = nomorSelect && nomorSelect.options.length <= 1;
    if (!initialNomorDisabled) {
        nomorSelect.disabled = false;
    }
    const initialSpDisabled = spesialisSelect && spesialisSelect.options.length <= 1;
    if (!initialSpDisabled) {
        spesialisSelect.disabled = false;
    }
});
</script>
