$(document).ready(function () {
    let iHapus = '';
    var iEdit = '';
    var nama = '';
    var terpasang = '';
    var spare = '';
    var spesifikasi = '';
    var lokasi = '';
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');
    getDataTabelPeralatan(baseUrlView);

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

    $('#btn-save').on('click', function () {
        var nama = $('#nama').val();
        var merk = $('#merk').val();
        var terpasang = $('#terpasang').val();
        var spare = $('#spare').val();
        var spesifikasi = $('#spesifikasi').val();
        var lokasi = $('#lokasiSelect').find('option:selected').text();

        if (nama == "" || merk == "" || terpasang == "" || spare == "" || spesifikasi == "" || lokasi == "Pilih Lokasi") {
            createAlert(' Peringatan!', 'Isi semua kolom data yang ada', '', 'warning', true, true, 'pageMessages');
            return;
        }

        var addData = {
            nama_alat: nama,
            merk_alat: merk,
            terpasang_alat: terpasang,
            spare_alat: spare,
            spesifikasi_alat: spesifikasi,
            lokasi: lokasi
        };

        $.ajax({
            url: '/tambah-peralatan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(addData),
            success: function (response) {
                if (response.success) {
                    createAlert(' Berhasil!', 'Data Alat berhasil ditambahkan', '', 'success', true, true, 'pageMessages');
                    $('#tambah_peralatan').modal('hide');
                    $('#addItemForm')[0].reset();
                    getDataTabelPeralatan(baseUrlView);
                } else {
                    createAlert(' Gagal!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            },
            error: function (response) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengirim data.", '', 'danger', false, true, 'pageMessages');
                $('#btn-save').prop('disabled', false);
            }
        });
    });

    $('#dataTable').on('click', '.edit-button', function () {
        iEdit = $(this).data('id');
        nama = $(this).data('nama_alat');
        merk = $(this).data('merk_alat');
        terpasang = $(this).data('terpasang_alat');
        spare = $(this).data('spare_alat');
        spesifikasi = $(this).data('spesifikasi_alat');
        lokasi = $(this).data('lokasi_alat');

        $('#e_nama').val(nama);
        $('#e_merk').val(merk);
        $('#e_terpasang').val(terpasang);
        $('#e_spare').val(spare);
        $('#e_spesifikasi').val(spesifikasi);
        $('#e_lokasiSelect').val(lokasi);
    });

    $('#btn-save-edit').on('click', function () {

        var editData = {
            id: iEdit,
            nama_alat: $('#e_nama').val(),
            merk_alat: $('#e_merk').val(),
            terpasang_alat: $('#e_terpasang').val(),
            spare_alat: $('#e_spare').val(),
            spesifikasi_alat: $('#e_spesifikasi').val(),
            lokasi_alat: $('#e_lokasiSelect').find('option:selected').text()
        };

        $.ajax({
            url: '/edit-peralatan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(editData),
            success: function (response) {
                if (response.success) {
                    createAlert(' Berhasil!', response.message, '', 'success', true, true, 'pageMessages');
                    $('#edit-modal').modal('hide');
                    getDataTabelPeralatan(baseUrlView);
                    $('#btn-save-edit').prop('disabled', false);
                } else {
                    createAlert(' Gagal!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            },
            error: function (response) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengirim data.", '', 'danger', false, true, 'pageMessages');
                $('#btn-save-edit').prop('disabled', false);
            }
        });
    });

    $('#dataTable').on('click', '.delete-button', function () {
        iHapus = $(this).data('id');
    });

    $('#btn-save-delete').on('click', function () {
        var deletedData = {
            id_item: iHapus
        };

        $.ajax({
            url: '/delete-peralatan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(deletedData),
            success: function (response) {
                if (response.success) {
                    createAlert(' Berhasil!', 'Data berhasil dihapus', '', 'success', true, true, 'pageMessages');
                    getDataTabelPeralatan(baseUrlView);
                } else {
                    createAlert(' Gagal!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            },
            error: function (response) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengirim data.", '', 'danger', false, true, 'pageMessages');
            }
        });
    });
});

var currentPage;
function getDataTabelPeralatan(baseUrlView) {
    $.ajax({
        url: '/data-peralatan',
        method: 'GET',
        dataType: 'json',
        success: function (response) {

            var mePeralatanTabel = $('#dataTable').DataTable();

            currentPage = mePeralatanTabel.page();
            mePeralatanTabel.clear().draw();
            response.data.forEach(function (item, index) {
                var noUrut = index + 1;

                var dropdownMenuHtml = `
                    <div class="btn-group">
                        <button type="button" class="btn btn-link font-24 " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item edit-button" data-id="${item.id}" data-nama_alat="${item.nama_alat}" data-merk_alat="${item.merk_alat}" data-spare_alat="${item.spare_alat}" data-terpasang_alat="${item.terpasang_alat}" data-spesifikasi_alat="${item.spesifikasi_alat}" data-lokasi_alat="${item.id_lokasi}" data-toggle="modal" data-target="#edit-modal" id="edit-btn">
                                <i class='fas fa-edit'></i> Edit
                            </a>
                            <a class="dropdown-item delete-button" data-id="${item.id}" data-toggle="modal" data-target="#delete-modal">
                                <i class='fas fa-trash-alt'></i> Delete
                            </a>
                        </div>
                    </div>
                `;

                mePeralatanTabel.row.add([
                    noUrut,
                    item.nama_alat,
                    item.merk_alat,
                    item.terpasang_alat + " Unit",
                    item.spare_alat + " Unit",
                    item.spesifikasi_alat,
                    item.lokasi_alat,
                    dropdownMenuHtml
                ]).draw(false);
            });

            mePeralatanTabel.page(currentPage).draw(false);
        },
        error: function (xhr, status, error) {
            console.error('Error:', error);
        }
    });
}