{{-- resources/views/admin/kompetitor/partials/scripts_alamat_wilayah.blade.php --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    console.log("📌 Script alamat kompetitor aktif");

    const selectedProv = "{{ old('provinsi_kode', isset($kompetitor) ? $kompetitor->provinsi_kode : '') }}";
    const selectedKab  = "{{ old('kabupaten_kode', isset($kompetitor) ? $kompetitor->kabupaten_kode : '') }}";
    const selectedKec  = "{{ old('kecamatan_kode', isset($kompetitor) ? $kompetitor->kecamatan_kode : '') }}";
    const selectedDesa = "{{ old('desa_kode', isset($kompetitor) ? $kompetitor->desa_kode : '') }}";

    fetch('/admin/provinsi')
        .then(res => res.json())
        .then(data => {
            let prov = document.getElementById('provinsi');
            prov.innerHTML = '<option value="">-- Pilih Provinsi --</option>';

            data.forEach(item => {
                prov.innerHTML += `
                    <option value="${item.kode}" ${item.kode == selectedProv ? 'selected':''}>
                        ${item.nama}
                    </option>`;
            });

            if (selectedProv) loadKabupaten(selectedProv);
        });

    function loadKabupaten(kode) {
        fetch(`/admin/kabupaten/${kode}`)
            .then(res => res.json())
            .then(data => {
                let kab = document.getElementById('kabupaten');
                kab.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';

                data.forEach(item => {
                    kab.innerHTML += `
                        <option value="${item.kode}" ${item.kode == selectedKab ? 'selected':''}>
                            ${item.nama}
                        </option>`;
                });

                if (selectedKab) loadKecamatan(selectedKab);
            });
    }

    function loadKecamatan(kode) {
        fetch(`/admin/kecamatan/${kode}`)
            .then(res => res.json())
            .then(data => {
                let kec = document.getElementById('kecamatan');
                kec.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

                data.forEach(item => {
                    kec.innerHTML += `
                        <option value="${item.kode}" ${item.kode == selectedKec ? 'selected':''}>
                            ${item.nama}
                        </option>`;
                });

                if (selectedKec) loadDesa(selectedKec);
            });
    }

    function loadDesa(kode) {
        fetch(`/admin/desa/${kode}`)
            .then(res => res.json())
            .then(data => {
                let desa = document.getElementById('desa');
                desa.innerHTML = '<option value="">-- Pilih Desa/Kelurahan --</option>';

                data.forEach(item => {
                    desa.innerHTML += `
                        <option value="${item.kode}" ${item.kode == selectedDesa ? 'selected':''}>
                            ${item.nama}
                        </option>`;
                });
            });
    }

    document.getElementById('provinsi').addEventListener('change', function() {
        loadKabupaten(this.value);
    });

    document.getElementById('kabupaten').addEventListener('change', function() {
        loadKecamatan(this.value);
    });

    document.getElementById('kecamatan').addEventListener('change', function() {
        loadDesa(this.value);
    });

});
</script>
