$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');

    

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


function getFormDataBoilclave() {
    const formData = {
        pilihanPerangkat: $('#cekba_pilihanperangkat').val(),
        tanggalPeriksa: $('#cekba_tanggalperiksa').val(),
        checker: $('#cekba_checker').val(),
        koordinator: $('#cekba_koordinator').val(),
        keterangan: $('#cekba_keterangan').val(),
        items: [],
        conditions: []
    };

    $('#item-list tr').each((index, row) => {
        const idBoilclave = $(row).find('select[name="cekba_item[]"]').val();
        const kondisiB = $(row).find('input[name="cekba_kondisi_b[]"]').is(':checked') ? 1 : 0;
        const kondisiC = $(row).find('input[name="cekba_kondisi_c[]"]').is(':checked') ? 1 : 0;
        const kondisiK = $(row).find('input[name="cekba_kondisi_k[]"]').is(':checked') ? 1 : 0;

        formData.items.push(idBoilclave);

        formData.conditions.push({
            B: kondisiB,
            C: kondisiC,
            K: kondisiK
        });
    });

    return formData;
}

$('#tambah-item').on('click', function () {
    $.ajax({
        url: "/get-items-boilclave",
        type: 'GET',
        dataType: 'json',
        success: function (data, response) {
            console.log(response); 
            const itemOptions = data.map(item => `<option value="${item.id_boilclave}">${item.nama_boilclave}</option>`).join('');
            const newRow = `
                <tr>
                    <td>
                        <select class="form-control" name="cekba_item[]">
                            <option value="">Pilih Item</option>
                            ${itemOptions}
                        </select>
                    </td>
                    <td><input type="checkbox" name="cekba_kondisi_b[]"></td>
                    <td><input type="checkbox" name="cekba_kondisi_c[]"></td>
                    <td><input type="checkbox" name="cekba_kondisi_k[]"></td>
                    <td>
                        <button type="button" class="btn btn-link hapus-item">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>`;
            $('#item-list').append(newRow);
        },
        error: function (xhr, status, error) {
            createAlert('Gagal!', 'Terjadi kesalahan saat mengirim data item', '', 'danger', false, true, 'pageMessages');
        }
    });
});

$(document).on('click', '.hapus-item', function () {
    $(this).closest('tr').remove();
});

function submitLaporanBoilclave() {
    const formData = getFormDataBoilclave();
        formData.cekba_tanggal = new Date().toLocaleString('en-GB', { timeZone: 'Asia/Jakarta' });

    $.ajax({
        url: "/tambah-laporan-ceklist-boilclave",
        type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        success: function (response) {
            console.log(response);
            if (response.success) {
                createAlert('Berhasil!', 'Laporan berhasil disimpan', '', 'success', true, true, 'pageMessages');
                resetFormBoilclave();
            } else {
                let alertType = response.alertType || 'danger';
                createAlert('Peringatan!', response.message, '', alertType, true, true, 'pageMessages');
            }
        },
        error: function (xhr, status, error) {
            console.log(xhr.responseText);
            createAlert('Gagal!', 'Terjadi kesalahan saat mengirim data laporan', '', 'danger', false, true, 'pageMessages');
        }
    });
}

function resetFormBoilclave() {
    $('#cekba_pilihanperangkat, #cekba_tanggalperiksa, #cekba_checker, #cekba_koordinator, #cekba_keterangan').val('');
    $('#item-list').empty();
}

$('#submit-boilclave').on('click', function (e) {
    e.preventDefault();
    submitLaporanBoilclave();
});

$(document).ready(function () {
    let table;

    $('#btn-riwayat').on('click', function () {
        loadRiwayatData();
    });

    function loadRiwayatData() {
        $.ajax({
            url: '/get-riwayat-ceklist',
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if ($.fn.DataTable.isDataTable('#modalDataTableRiwayat')) {
                    table.destroy();
                }

                table = $('#modalDataTableRiwayat').DataTable({
                    data: response,
                    order: [[3, 'desc']],
                    pageLength: 4,
                    columns: [
                        { data: null, className: "text-center", orderable: false },
                        { data: 'cekba_pilihanperangkat' },
                        { data: 'cekba_checker' },
                        { data: 'cekba_tanggalperiksa' },
                        { data: null, render: function (data) {
                            return `<button class="btn btn-link font-24 btn-detail" data-id="${data.id}">
                                        <i class="fas fa-eye" style="color: #9b9ea8;"></i>
                                        <span style="color: #9b9ea8;"> Detail</span>
                                    </button>`;
                        }}
                    ],
                    rowCallback: function(row, data, index) {
                        $('td:eq(0)', row).html(index + 1);
                    },
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    }
                });
            },
            error: function (xhr, status, error) {
                console.error('Terjadi kesalahan saat memuat data riwayat:', error);
                createAlert('Gagal!', 'Terjadi kesalahan saat memuat data riwayat', '', 'danger', true, true, 'pageMessages');
            }
        });
    }

    $('#btn-cek-tanggal').on('click', function () {
        const dateFrom = $('#dateFrom').val();
        const dateTo = $('#dateTo').val();

        if (dateFrom && dateTo) {
            filterRiwayatByDate(dateFrom, dateTo);
        } else {
            createAlert('Peringatan!', 'Harap isi tanggal "Dari" dan "Ke"', '', 'warning', true, true, 'pageMessages');
        }
    });

    $('#btn-cek-perangkat').on('click', function () {
        const perangkat = $('#pilihPerangkat').val();
        filterRiwayatByPerangkat(perangkat);
    });

    function filterRiwayatByDate(dateFrom, dateTo) {
        table.column(3).search('').draw();
        table.rows().every(function() {
            let rowData = this.data();
            let rowDate = rowData.cekba_tanggalperiksa;
            if (rowDate >= dateFrom && rowDate <= dateTo) {
                $(this.node()).show();
            } else {
                $(this.node()).hide();
            }
        });
    }

    function filterRiwayatByPerangkat(perangkat) {
        table.columns().search('').draw();
        table.column(1).search(perangkat).draw();
    }

    $(document).on('click', '.btn-detail', function () {
        const id = $(this).data('id');
        if (id) {
            window.location.href = `/detail-riwayat?id=${id}`;
        } else {
            console.error('ID tidak ditemukan');
        }
    });
});


});