{{-- resources/views/admin/event/_show_scripts.blade.php --}}

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).ready(function() {
        const baseUrl = "{{ route('admin.event.show', $event->id) }}";

        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.has('cabor') || urlParams.get('tab') === 'peserta') {
            var triggerEl = document.querySelector('#peserta-tab');
            if(triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }
        }

        function fetchContent() {
            let cabor = $('#filter-cabor').val();
            let nomor = $('#filter-nomor').val();
            let spesialis = $('#filter-spesialis').val();

            $('#filter-loader').removeClass('d-none'); 
            $('#peserta-content-area').css('opacity', '0.5');

            $.ajax({
                url: baseUrl,
                type: "GET",
                data: { 
                    cabor: cabor, 
                    nomor: nomor, 
                    spesialis: spesialis,
                    tab: 'peserta' 
                },
                success: function(response) {
                    $('#peserta-content-area').html(response).css('opacity', '1');
                    $('#filter-loader').addClass('d-none');
                    initSearchAtlet(); 
                },
                error: function() {
                    alert('Gagal memuat data peserta. Silakan coba lagi.');
                    $('#filter-loader').addClass('d-none');
                    $('#peserta-content-area').css('opacity', '1');
                }
            });
        }

        $('#filter-cabor').change(function() {
            let caborId = $(this).val();
            
            $('#filter-nomor').html('<option value="">Loading...</option>').prop('disabled', true);
            $('#filter-spesialis').html('<option value="">-- Pilih Spesialis --</option>').prop('disabled', true);
            $('#peserta-content-area').empty(); 

            if(caborId) {
                $.ajax({
                    url: baseUrl,
                    type: "GET",
                    dataType: "json", 
                    data: { action: 'get_dropdown', cabor: caborId },
                    success: function(response) {
                        let opts = '<option value="">-- Pilih Nomor --</option>';
                        
                        if(response.nomors && response.nomors.length > 0) {
                            $.each(response.nomors, function(i, val) {
                                let isSelected = (val.id == "{{ $selectedNomor }}") ? 'selected' : '';
                                opts += `<option value="${val.id}" ${isSelected}>${val.text}</option>`;
                            });
                        } else {
                            opts = '<option value="">Tidak ada nomor di cabor ini</option>';
                        }
                        $('#filter-nomor').html(opts).prop('disabled', false);
                        
                        if ($('#filter-nomor').val()) {
                            $('#filter-nomor').trigger('change');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        $('#filter-nomor').html('<option value="">Error memuat data</option>').prop('disabled', false);
                    }
                });
            } else {
                $('#filter-nomor').html('<option value="">-- Pilih Nomor --</option>').prop('disabled', true);
            }
        });

        $('#filter-nomor').change(function() {
            let caborId = $('#filter-cabor').val();
            let nomorId = $(this).val();
            
            $('#filter-spesialis').html('<option value="">Loading...</option>').prop('disabled', true);
            $('#peserta-content-area').empty(); 

            if(nomorId) {
                $.ajax({
                    url: baseUrl,
                    type: "GET",
                    dataType: "json",
                    data: { action: 'get_dropdown', cabor: caborId, nomor: nomorId },
                    success: function(response) {
                        let opts = '<option value="">-- Pilih Spesialis --</option>';
                        
                        if(response.spesialis && response.spesialis.length > 0) {
                            $.each(response.spesialis, function(i, val) {
                                let isSelected = (val.id == "{{ $selectedSpesialis }}") ? 'selected' : '';
                                opts += `<option value="${val.id}" ${isSelected}>${val.text}</option>`;
                            });
                        } else {
                            opts = '<option value="">Tidak ada spesialisasi</option>';
                        }
                        $('#filter-spesialis').html(opts).prop('disabled', false);
                        
                        if ($('#filter-spesialis').val()) {
                            $('#filter-spesialis').trigger('change');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        $('#filter-spesialis').html('<option value="">Error memuat data</option>').prop('disabled', false);
                    }
                });
            } else {
                $('#filter-spesialis').html('<option value="">-- Pilih Spesialis --</option>').prop('disabled', true);
            }
        });

        $('#filter-spesialis').change(function() {
            if($(this).val()) {
                fetchContent();
            } else {
                $('#peserta-content-area').empty();
            }
        });

        if ($('#filter-cabor').val() && !$('#filter-spesialis').val()) {
            $('#filter-cabor').trigger('change');
        } 
        else if ($('#filter-cabor').val() && $('#filter-nomor').val() && $('#filter-spesialis').val()) {
            fetchContent();
        } else {
            fetchContent(); 
        }

        function initSearchAtlet() {
            let searchInput = document.getElementById('searchAtlet');
            if(searchInput) {
                searchInput.replaceWith(searchInput.cloneNode(true));
                searchInput = document.getElementById('searchAtlet');

                searchInput.addEventListener('keyup', function() {
                    let filter = this.value.toLowerCase();
                    let items = document.querySelectorAll('.atlet-item');
                    items.forEach(function(item) {
                        let text = item.textContent.toLowerCase();
                        item.style.display = text.includes(filter) ? "" : "none";
                    });
                });
            }
        }
        initSearchAtlet(); 
    });

    function submitRow(rowId) {
        let form = $('#form-update-' + rowId);
        let btn = form.find('button');
        let icon = btn.find('i');

        let originalIcon = icon.attr('class');
        icon.attr('class', 'fas fa-spinner fa-spin');
        btn.prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            type: "POST",
            data: form.serialize(), 
            success: function(response) {
                icon.attr('class', 'fas fa-check');
                btn.removeClass('btn-success').addClass('btn-outline-success');
                
                setTimeout(() => {
                    icon.attr('class', originalIcon);
                    btn.removeClass('btn-outline-success').addClass('btn-success');
                    btn.prop('disabled', false);
                }, 1500);
            },
            error: function() {
                alert("Gagal menyimpan data. Silakan coba lagi.");
                icon.attr('class', originalIcon);
                btn.prop('disabled', false);
            }
        });
    }

    function promptTolak(url) {
        let catatan = prompt("Masukkan alasan penolakan (Wajib diisi):", "Dokumen / Data Event Tidak Valid");
        if (catatan != null && catatan.trim() !== "") {
            let form = document.createElement('form'); form.method = 'POST'; form.action = url;
            
            let csrf = document.createElement('input'); csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}'; form.appendChild(csrf);
            let act = document.createElement('input'); act.type = 'hidden'; act.name = 'action'; act.value = 'reject'; form.appendChild(act);
            let note = document.createElement('input'); note.type = 'hidden'; note.name = 'catatan'; note.value = catatan; form.appendChild(note);
            
            document.body.appendChild(form);
            form.submit();
        } else if (catatan !== null) {
            alert("Alasan penolakan tidak boleh kosong!");
        }
    }
</script>

<style>
    .bg-orange { background-color: #fd7e14 !important; }
    .fade-in-animation { animation: fadeIn ease 0.5s; }
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>