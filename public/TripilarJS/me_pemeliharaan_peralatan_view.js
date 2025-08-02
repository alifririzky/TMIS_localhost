$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');
    var IDLokasi = '';

    // Alert
    function createAlert(title, summary, details, severity, dismissible, autoDismiss, appendToId) {
        var iconMap = {
            info: "fa fa-info-circle",
            success: "fas fa-check-circle",
            warning: "fa fa-exclamation-triangle",
            danger: "fa fa-exclamation-circle"
        };

        var iconAdded = false;

        var alertClasses = ["alert", "animated", "flipInX"];
        alertClasses.push("alert-" + severity.toLowerCase());

        if (dismissible) {
            alertClasses.push("alert-dismissible");
        }

        var msgIcon = $("<i />", {
            "class": iconMap[severity]
        });

        var msg = $("<div />", {
            "class": alertClasses.join(" ")
        });

        if (title) {
            var msgTitle = $("<h4 />", {
                html: title,
                style: "font-size: 20px;"
            }).appendTo(msg);

            if (!iconAdded) {
                msgTitle.prepend(msgIcon);
                iconAdded = true;
            }
        }

        if (summary) {
            var msgSummary = $("<strong />", {
                html: summary
            }).appendTo(msg);

            if (!iconAdded) {
                msgSummary.prepend(msgIcon);
                iconAdded = true;
            }
        }

        if (details) {
            var msgDetails = $("<p />", {
                html: details
            }).appendTo(msg);

            if (!iconAdded) {
                msgDetails.prepend(msgIcon);
                iconAdded = true;
            }
        }


        if (dismissible) {
            var msgClose = $("<span />", {
                "class": "close",
                "data-dismiss": "alert",
                html: "<i class='fa fa-times-circle'></i>"
            }).appendTo(msg);
        }

        $('#' + appendToId).prepend(msg);

        if (autoDismiss) {
            setTimeout(function () {
                msg.addClass("flipOutX");
                msg.one('animationend', function () {
                    $(this).remove();
                });
            }, 5000);
        }
    }

    $('#btn-tambah').on('click', function () {
        var dropdown = document.getElementById("dropdown-lokasi");
        if (dropdown.classList.contains("d-none")) {
            dropdown.classList.remove("d-none");
        } else {
            dropdown.classList.add("d-none");
        }
    });

    $('#lokasiSelect').on('change', function () {
        var idLokasi = $(this).val();
        if (idLokasi) {
            var idData = {
                id_lokasi: idLokasi
            };
            $.ajax({
                url: '/cek-laporan-pemeliharaan',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(idData),
                success: function (response) {
                    if (response.success) {
                        $('.table-responsive').removeClass('d-none');
                        dataTabelAlatMesin(idData);
                    } else {
                        $('.table-responsive').addClass('d-none');
                        $('.btn-sv').addClass('d-none');
                    }
                },
                error: function (response) {
                    createAlert(' Gagal!', "Terjadi kesalahan saat mengirim data.", '', 'danger', false, true, 'pageMessages');
                    $('#btn-save-edit').prop('disabled', false);
                }
            });
        }
    });

function dataTabelAlatMesin(idData) {
    $.ajax({
        url: '/get-alat-belum-dipelihara',
        type: 'GET',
        data: idData,
        dataType: 'json',
        success: function (response) {
            if (response.data && response.data.length > 0) {
                $('.btn-sv').removeClass('d-none');
                IDLokasi = response.data[0].id_lokasi;
            } else {
                $('.btn-sv').addClass('d-none');
            }
            
            var tabelAlat = $('#tabelAlat tbody');
            tabelAlat.empty();

            var noU = 1;
            
            response.data.forEach(function (item) {
                var row = `
                <tr id="row_${item.id}">
                    <td>${noU}</td>
                    <td>${item.nama_alat}</td>
                    
                    <!-- Bearing -->
                    <td><input type="checkbox" class="bearing" id="bearing_baik_${item.id}"></td>
                    <td><input type="checkbox" class="bearing" id="bearing_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="bearing" id="bearing_tidak_${item.id}"></td>
                    
                    <!-- Remes -->
                    <td><input type="checkbox" class="remes" id="remes_baik_${item.id}"></td>
                    <td><input type="checkbox" class="remes" id="remes_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="remes" id="remes_tidak_${item.id}"></td>
                    
                    <!-- Baut -->
                    <td><input type="checkbox" class="baut" id="baut_baik_${item.id}"></td>
                    <td><input type="checkbox" class="baut" id="baut_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="baut" id="baut_tidak_${item.id}"></td>
    
                    <!-- Rantai -->
                    <td><input type="checkbox" class="rantai" id="rantai_baik_${item.id}"></td>
                    <td><input type="checkbox" class="rantai" id="rantai_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="rantai" id="rantai_tidak_${item.id}"></td>
    
                    <!-- Oli -->
                    <td><input type="checkbox" class="oli" id="oli_baik_${item.id}"></td>
                    <td><input type="checkbox" class="oli" id="oli_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="oli" id="oli_tidak_${item.id}"></td>
    
                    <!-- V-belt -->
                    <td><input type="checkbox" class="vbelt" id="vbelt_baik_${item.id}"></td>
                    <td><input type="checkbox" class="vbelt" id="vbelt_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="vbelt" id="vbelt_tidak_${item.id}"></td>
    
                    <!-- Grease -->
                    <td><input type="checkbox" class="grease" id="grease_baik_${item.id}"></td>
                    <td><input type="checkbox" class="grease" id="grease_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="grease" id="grease_tidak_${item.id}"></td>
    
                    <!-- Spring -->
                    <td><input type="checkbox" class="spring" id="spring_baik_${item.id}"></td>
                    <td><input type="checkbox" class="spring" id="spring_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="spring" id="spring_tidak_${item.id}"></td>
    
                    <!-- Bushing -->
                    <td><input type="checkbox" class="bushing" id="bushing_baik_${item.id}"></td>
                    <td><input type="checkbox" class="bushing" id="bushing_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="bushing" id="bushing_tidak_${item.id}"></td>
    
                    <!-- Mounting -->
                    <td><input type="checkbox" class="mounting" id="mounting_baik_${item.id}"></td>
                    <td><input type="checkbox" class="mounting" id="mounting_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="mounting" id="mounting_tidak_${item.id}"></td>
    
                    <!-- Impever -->
                    <td><input type="checkbox" class="impever" id="impever_baik_${item.id}"></td>
                    <td><input type="checkbox" class="impever" id="impever_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="impever" id="impever_tidak_${item.id}"></td>
    
                    <!-- Casing -->
                    <td><input type="checkbox" class="casing" id="casing_baik_${item.id}"></td>
                    <td><input type="checkbox" class="casing" id="casing_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="casing" id="casing_tidak_${item.id}"></td>
    
                    <!-- Blower-Filter -->
                    <td><input type="checkbox" class="blowerfilter" id="blowerfilter_baik_${item.id}"></td>
                    <td><input type="checkbox" class="blowerfilter" id="blowerfilter_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="blowerfilter" id="blowerfilter_tidak_${item.id}"></td>
    
                    <!-- Jahitan -->
                    <td><input type="checkbox" class="jahitan" id="jahitan_baik_${item.id}"></td>
                    <td><input type="checkbox" class="jahitan" id="jahitan_rusak_${item.id}"></td>
                    <td><input type="checkbox" class="jahitan" id="jahitan_tidak_${item.id}"></td>
                    
                    <!-- Save button for individual equipment -->
                    <td><button class="btn btn-primary btn-save-alat" data-id="${item.id}">Simpan</button></td>
                </tr>
                `;
                tabelAlat.append(row);
                noU++;
            });
            
            addCheckboxListeners();

            if (response.data.length === 0) {
                createAlert('Info', 'Semua alat di lokasi ini sudah dilakukan pemeliharaan bulan ini', '', 'info', true, true, 'pageMessages');
            }
        },
        error: function (response) {
            createAlert('Gagal!', 'Terjadi kesalahan saat mengirim data ke server', '', 'danger', true, true, 'pageMessages');
        }
    });
}

    function addCheckboxListeners() {
        $('.bearing').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.bearing').not(this).prop('checked', false);
            }
        });

        $('.remes').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.remes').not(this).prop('checked', false);
            }
        });

        $('.baut').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.baut').not(this).prop('checked', false);
            }
        });

        $('.rantai').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.rantai').not(this).prop('checked', false);
            }
        });

        $('.oli').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.oli').not(this).prop('checked', false);
            }
        });

        $('.vbelt').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.vbelt').not(this).prop('checked', false);
            }
        });

        $('.grease').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.grease').not(this).prop('checked', false);
            }
        });

        $('.spring').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.spring').not(this).prop('checked', false);
            }
        });

        $('.bushing').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.bushing').not(this).prop('checked', false);
            }
        });

        $('.mounting').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.mounting').not(this).prop('checked', false);
            }
        });

        $('.impever').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.impever').not(this).prop('checked', false);
            }
        });

        $('.casing').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.casing').not(this).prop('checked', false);
            }
        });

        $('.blowerfilter').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.blowerfilter').not(this).prop('checked', false);
            }
        });

        $('.jahitan').change(function () {
            if ($(this).is(':checked')) {
                $(this).closest('tr').find('.jahitan').not(this).prop('checked', false);
            }
        });
    }

    $(document).on('click', '.btn-save-alat', function() {
        let btn = $(this);
        let idAlat = btn.data('id');
        let tr = btn.closest('tr');
        let statusArray = [];
        let isValid = true;

        btn.prop('disabled', true).text('Menyimpan...');
    
        const categories = [
            "bearing", "remes", "baut", "rantai", "oli",
            "vbelt", "grease", "spring", "bushing",
            "mounting", "impever", "casing", "blowerfilter", "jahitan"
        ];
    
        categories.forEach(category => {
            let baik = tr.find(`input[id="${category}_baik_${idAlat}"]`).is(':checked');
            let rusak = tr.find(`input[id="${category}_rusak_${idAlat}"]`).is(':checked');
            let tidak = tr.find(`input[id="${category}_tidak_${idAlat}"]`).is(':checked');
    
            if (!baik && !rusak && !tidak) {
                isValid = false;
            }
    
            if (baik) {
                statusArray.push(1);
            } else if (tidak) {
                statusArray.push(2);
            } else if (rusak) {
                statusArray.push(0);
            }
        });
    
        if (!isValid) {
            btn.prop('disabled', false).text('Simpan');
            createAlert('Peringatan!', 'Isi semua kolom checklist untuk alat ini', '', 'warning', true, true, 'pageMessages');
            return;
        }
    
        let dataAlat = {
            id_alatmesin: idAlat,
            id_lokasi: IDLokasi,
            pmb_detail: statusArray
        };
    
        $.ajax({
            url: '/tambah-pemeiliharaan-peralatan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(dataAlat),
            success: function (response) {
                if (response.success) {
                    tr.find('input[type="checkbox"]').prop('disabled', true);
                    btn.removeClass('btn-primary')
                       .addClass('btn-success')
                       .text('Tersimpan');
                    
                    createAlert('Berhasil!', response.message, '', 'success', true, true, 'pageMessages');
                } else {
                    btn.prop('disabled', false).text('Simpan');
                    if (response.message === 'Alat ini sudah dilakukan pemeliharaan bulan ini') {
                        tr.find('input[type="checkbox"]').prop('disabled', true);
                        btn.removeClass('btn-primary')
                           .addClass('btn-secondary')
                           .text('Sudah Disimpan');
                    }
                    createAlert('Info', response.message, '', 'info', true, true, 'pageMessages');
                }
            },
            error: function (xhr, status, error) {
                btn.prop('disabled', false).text('Simpan');
                createAlert('Gagal!', 'Terjadi kesalahan saat mengirim data.', '', 'danger', false, true, 'pageMessages');
            }
        });
    });

$('#lokasiSelect').on('change', function () {
    var idLokasi = $(this).val();
    if (idLokasi) {
        var idData = {
            id_lokasi: idLokasi
        };
        $.ajax({
            url: '/cek-laporan-pemeliharaan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(idData),
            success: function (response) {
                if (response.success) {
                    $('.table-responsive').removeClass('d-none');
                    dataTabelAlatMesin(idData);
                } else {
                    $('.table-responsive').addClass('d-none');
                    $('.btn-sv').addClass('d-none');
                    createAlert(' Info!', response.message, '', 'info', true, true, 'pageMessages');
                }
            },
            error: function (response) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengirim data.", '', 'danger', false, true, 'pageMessages');
            }
        });
    }
    });

    $('#btn-save').on('click', function () {
        if ($('#tabelAlat tbody tr').length > 0) {
            createAlert('Info', 'Masih ada alat yang belum dipelihara. Gunakan tombol Simpan di setiap baris alat.', '', 'info', true, true, 'pageMessages');
        } else {
            createAlert('Info', 'Semua alat di lokasi ini sudah dilakukan pemeliharaan bulan ini', '', 'info', true, true, 'pageMessages');
        }
    });

});

