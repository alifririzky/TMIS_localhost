$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');
    getDataTabelKendaraan(baseUrlView);
    getDataHistoryTabel(baseUrlView);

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

    $('#dataTable').on('click', '.edit-button', function () {
        idKendaraan = $(this).data('id_kendaraan');
        namaKendaraan = $(this).data('nama_kendaraan');

        $('#KendaraanCeklis').text("Formulir Pengecekan " + namaKendaraan);
    });

    $('#btn-batal-ceklis').on('click', function () {
        $('input[type=checkbox]').prop('checked', false);
        $('#totalJam').val('');
        $('#jamHari').val('');
    });

    $('#btn-cek-id').on('click', function () {
        var idCekHistory = $('#kendaraanSelect').val();

        var idData = {
            id_kendaraan: idCekHistory
        };
        
        $.ajax({
            url: '/cek-data-history-id',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(idData),
            success: function (response) {
                if (response.success) {
                    var modalTable = $('#modalDataTableStock').DataTable({
                        "pageLength": 4,
                        "lengthMenu": [[6, 10, 25, 50, -1], [6, 10, 25, 50, "All"]],
                        "destroy": true
                    });
                    modalTable.clear().draw();

                    response.data.forEach(function (item) {

                        buttonDetail = '<button type="button" class="btn btn-link font-24 detail-button" data-id_ceklis="' + item.id_ceklis + '"><i class="fas fa-eye" style="color: #9b9ea8;"><span style="color: #9b9ea8;"> Detail</span></button>';

                        modalTable.row.add([
                            item.id_kendaraan,
                            item.nama_kendaraan,
                            item.id_ceklis,
                            item.hu_tanggal,
                            buttonDetail
                        ]).draw(false);
                    });
                } else {
                    createAlert(' Gagal!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            },
            error: function (response) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengirim data.", '', 'danger', false, true, 'pageMessages');
            }
        });
    });

    $('#btn-save-ceklis').on('click', function () {

        var TotalJam = $('#totalJam').val();
        var jamHari = $('#jamHari').val();

        var hc_detail = "";

        $('.ceklis').each(function () {
            hc_detail += $(this).prop('checked') ? $(this).val() + ":1," : $(this).val() + ":0,";
        });

        if (TotalJam == "" || jamHari == "") {
            createAlert(' Peringatan!', 'Isi semua kolom data yang ada', '', 'warning', true, true, 'pageMessages');
            return;
        }

        var ceklisData = {
            id_kendaraan: idKendaraan,
            hc_detail: hc_detail,
            hc_totaljam: TotalJam,
            hc_jamhari: jamHari
        };

        $.ajax({
            url: '/tambah-ceklis-kendaraan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(ceklisData),
            success: function (response) {
                if (response.success) {
                    createAlert(' Berhasil!', 'Formulir laporan berhasil ditambahkan', '', 'success', true, true, 'pageMessages');
                    $('#bd-example-modal-lg').modal('hide');
                    $('input[type=checkbox]').prop('checked', false);
                    $('#totalJam').val('');
                    $('#jamHari').val('');
                    setTimeout(function () {
                        getDataTabelKendaraan(baseUrlView);
                    }, 500);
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

    $('#btn-cek-data').on('click', function () {
        var dateFrom = $('#dateFrom').val();
        var dateTo = $('#dateTo').val();

        if (dateFrom === "" || dateTo === "") {
            createAlert(' Peringatan!', 'Isi semua kolom data yang ada', '', 'warning', true, true, 'pageMessages');
            return;
        }

        if (dateFrom > dateTo) {
            createAlert(' Peringatan!', 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai', '', 'warning', true, true, 'pageMessages');
            return;
        }

        var dateData = {
            date_from: dateFrom,
            date_to: dateTo
        };

        $.ajax({
            url: '/cek-data-history',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(dateData),
            success: function (response) {
                if (response.success) {
                    var modalTable = $('#modalDataTableStock').DataTable({
                        "pageLength": 4,
                        "lengthMenu": [[6, 10, 25, 50, -1], [6, 10, 25, 50, "All"]],
                        "destroy": true
                    });
                    modalTable.clear().draw();

                    response.data.forEach(function (item) {

                        buttonDetail = '<button type="button" class="btn btn-link font-24 detail-button" data-id_ceklis="' + item.id_ceklis + '"><i class="fas fa-eye" style="color: #9b9ea8;"><span style="color: #9b9ea8;"> Detail</span></button>';

                        modalTable.row.add([
                            item.id_kendaraan,
                            item.nama_kendaraan,
                            item.id_ceklis,
                            item.hu_tanggal,
                            buttonDetail
                        ]).draw(false);
                    });
                } else {
                    createAlert(' Gagal!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            },
            error: function (response) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengirim data.", '', 'danger', false, true, 'pageMessages');
            }
        });
    });

    $('#btn-batal').on('click', function () {
        $('#dateFrom').val('');
        $('#dateTo').val('');
        var modalTable = $('#modalDataTableStock').DataTable();
        modalTable.clear().draw();
    });

    $('#dataTable').on('click', '.detail-button', function () {
        idCeklis = $(this).data('id_ceklis');
        cek_status = $(this).data('cek_status');

        if (cek_status == 'Selesai') {
            getDataDetailCeklis(idCeklis);
        } else {
            createAlert(' Terjadi Kesalahan!', 'Belum ada data yang ditambahkan untuk hari ini', '', 'danger', true, true, 'pageMessages');
        }
    });

    $('#modalDataTableStock').on('click', '.detail-button', function () {
        idCeklis = $(this).data('id_ceklis');

        getDataDetailCeklis(idCeklis);
    });
    function getDataDetailCeklis(idCeklis) {
        window.location = '/get-detail-ceklis?dataId=' + idCeklis;
    }

    $('#btn-riwayatoto').on('click', function () {
        getDataHistoryTabel(baseUrlView);
    });

    $('#btn-export').click(function () {
        var dateExport = $('#dateExport').val();
        var status = 0;

        if(dateExport){
            status = 1;
            exportDataHistory(status, dateExport);
        } else {
            exportDataHistory(status, dateExport);
        }
        
    });
    function exportDataHistory(status, dateExport) {
        window.location = '/export-data-history-today?status=' + status + '&dateExport=' + dateExport;
    }
});

var currentPage;
function getDataTabelKendaraan(baseUrlView) {
    $.ajax({
        url: '/data-kendaraan',
        method: 'GET',
        dataType: 'json',
        cache: false,
        success: function (response) {
            console.log("Data terbaru dari server:", response);
            var otoKendaraanTabel = $('#dataTable').DataTable();

            currentPage = otoKendaraanTabel.page();
            otoKendaraanTabel.clear().draw();
            response.data.forEach(function (item, index) {
                var noUrut = index + 1;
                var statusHistory = '<span class="status-box" style="background-color: ' + item.status_color + ';">' + item.status_text + '</span>';
                var actionDrop = '<td>' + 
                    '<button type="button" class="btn btn-link font-32 p-0 line-height-1 no-arrow mr-2 edit-button" data-id_kendaraan="' + item.id_kendaraan + '" data-nama_kendaraan="' + item.nama_kendaraan + '" data-kapasitas_kendaraan="' + item.kapasitas_kendaraan + '" data-toggle="modal" data-target="#bd-example-modal-lg" id="edit-btn">' + 
                    '<i class="fas fa-plus-circle" title="Tambah Laporan" style="color: #827e7f; font-size: 1.1em; border-radius: 50%; background-color: #ffffff; border: none; padding: 0.4rem;"></i>' + 
                    '</button>' + 
                    '<button type="button" class="btn btn-link font-32 p-0 line-height-1 no-arrow detail-button" data-id_ceklis="' + item.id_hu + '" data-cek_status="' + item.status_text + '">' + 
                    '<i class="fas fa-eye" title="Lihat Detail Laporan" style="color: #827e7f; font-size: 1.3em; border-radius: 50%; background-color: #ffffff; border: none; padding: 0.3rem;"></i>' + 
                    '</button>' + 
                    '</td>';
                var kapasitasKendaraanWithTon = item.kapasitas_kendaraan + ' Ton';

                otoKendaraanTabel.row.add([
                    item.id_kendaraan,
                    item.nama_kendaraan,
                    kapasitasKendaraanWithTon,
                    statusHistory,
                    actionDrop
                ]).draw(false);
                console.log("Data kendaraan berhasil diperbarui.");
            });

            otoKendaraanTabel.page(currentPage).draw(false);
        },
        error: function (xhr, status, error) {
            console.error('Error:', error);
            console.error("Error saat mengambil data kendaraan:", error);
        }
    });
}

function getDataHistoryTabel(baseUrlView) {
    $.ajax({
        url: '/get-data-history-all',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            console.log("Data dari server:", response);

            if (!response.data || response.data.length === 0) {
                console.warn("Tidak ada data untuk ditampilkan.");
                return;
            }

            if ($.fn.DataTable.isDataTable('#modalDataTableStock')) {
                $('#modalDataTableStock').DataTable().clear().destroy();
            }
            $('#modalDataTableStock tbody').empty();

            var modalTable = $('#modalDataTableStock').DataTable({
                "pageLength": 4,
                "lengthMenu": [[6, 10, 25, 50, -1], [6, 10, 25, 50, "All"]],
                "autoWidth": false,
                "responsive": true,
                "destroy": true
            });

            let noU = 1;
            response.data.forEach(function (item) {
                var buttonDetail = '<button type="button" class="btn btn-link font-24 detail-button" data-id_ceklis="' + item.id_ceklis + '">' +
                                   '<i class="fas fa-eye" style="color: #9b9ea8;"></i> <span style="color: #9b9ea8;">Detail</span>' +
                                   '</button>';

                modalTable.row.add([
                    noU,
                    item.nama_kendaraan,
                    item.id_ceklis,
                    item.hu_tanggal,
                    buttonDetail
                ]).draw(false);
                noU++;
            });

            console.log("Data berhasil dimasukkan ke dalam DataTables.");
        },
        error: function (response) {
            console.error("Error saat fetch data:", response);
        }
    });
}

$('#pilihItem').on('shown.bs.modal', function () {
    $('#modalDataTableStock').DataTable().columns.adjust().draw();
});
