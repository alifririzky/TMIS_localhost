$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');

    $('#btn-boiler').on('click', function () {
        resetGenset();
        $('#genset').addClass('d-none');
        $('#boiler').removeClass('d-none');
        $('#shift-container').addClass('d-none');
        $('#date-container').addClass('d-none');
        $('#form-boiler').addClass('d-none');
        resetBoiler;
    });

    $('#btn-genset').on('click', function () {
        resetBoiler();
        $('#boiler').addClass('d-none');
        $('#genset').removeClass('d-none');
        $('#kondisi-container').addClass('d-none');
        $('#tanggal-container').addClass('d-none');
        $('#jam-container').addClass('d-none');
        $('#form-genset').addClass('d-none');
        resetGenset;
    });

    $('#boilerSelect').on('change', function () {
        if ($(this).val() !== "") {
            $('#shift-container').removeClass('d-none');
        } else {
            $('#shift-container').addClass('d-none');
            $('#form-boiler').addClass('d-none');
        }
    });

    $('#shiftSelect').on('change', function () {
        if ($(this).val() !== "") {
            $('#date-container').removeClass('d-none');
        } else {
            $('#date-container').addClass('d-none'); 
            $('#form-boiler').addClass('d-none'); 
        }
    });

    $('#bo_tanggaloperasi').on('change', function () {
        if ($(this).val() !== "") {
            $('#form-boiler').removeClass('d-none');
        } else {
            $('#form-boiler').addClass('d-none'); 
        }
    });

    
    $('#lokasi-genset').on('change', function () {
        if ($(this).val() !== "") {
            $('#kondisi-container').removeClass('d-none');
        } else {
            $('#kondisi-container').addClass('d-none');
            $('#form-genset').addClass('d-none');
        }
    });

    $('#gen_operasi').on('change', function () {
        if ($(this).val() !== "") {
            $('#tanggal-container').removeClass('d-none');
        } else {
            $('#tanggal-container').addClass('d-none'); 
            $('#form-genset').addClass('d-none'); 
        }
    });

    $('#gen_tanggaloperasi').on('change', function () {
        if ($(this).val() !== "") {
            $('#jam-container').removeClass('d-none');
        } else {
            $('#jam-container').addClass('d-none');
            $('#form-genset').addClass('d-none'); 
        }
    });   
    
    $('#gen_jam').on('change', function () {
        if ($(this).val() !== "") {
            $('#form-genset').removeClass('d-none');
        } else {
            $('#form-genset').addClass('d-none'); 
        }
    });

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

    function getFormData2() {
        const lokasi = $('#lokasi-genset').val();
        const kondisiOperasi = $('#gen_operasi').val();
        const tanggalOperasi = $('#gen_tanggaloperasi').val();
        const jamOperasi = $('#gen_jam').val();
    
        const formData2 = {
            id_lokasi: lokasi,
            gen_operasi: kondisiOperasi,
            gen_tanggaloperasi: tanggalOperasi,
            gen_jam: jamOperasi,
            gen_pengukurwaktu: JSON.stringify({
                awal: $('input[name="gen_pengukurwaktu_awal"]').val(),
                akhir: $('input[name="gen_pengukurwaktu_akhir"]').val()
            }),
            gen_rpm: $('input[name="gen_rpm"]').val(),
            gen_frekuensi: $('input[name="gen_frekuensi"]').val(),
            gen_tengangan: JSON.stringify({
                R: $('input[name="gen_tegangan_r"]').val(),
                S: $('input[name="gen_tegangan_s"]').val(),
                T: $('input[name="gen_tegangan_t"]').val()
            })
        };
    
        return formData2;
    }
    

    function saveReport2() {
        const formData2 = getFormData2();
        formData2.gen_tanggal = new Date().toLocaleString('en-GB', { timeZone: 'Asia/Jakarta' });
    
        $.ajax({
            url: "/tambah-laporan-operasional-genset",
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(formData2),
            success: function (response) {
                if (response.success) {
                    createAlert('Berhasil!', 'Laporan berhasil disimpan', '', 'success', true, true, 'pageMessages');
                    $('#genset').addClass('d-none');
                    resetGenset();
                } else {
                    let alertType = response.alertType || 'danger';
                    createAlert('Peringatan!', response.message, '', alertType, true, true, 'pageMessages');
                }
            },
            error: function (xhr, status, error) {
                createAlert('Gagal!', 'Terjadi kesalahan saat mengirim data', '', 'danger', false, true, 'pageMessages');
            }
        });
    }

    $('#SaveReportButton2').on('click', function (e) {
        e.preventDefault();
        saveReport2();
    });

    function getFormData() {
        const boilerId = $('#boilerSelect').val();
        const shiftId = $('#shiftSelect').val();
        const tanggalOperasib = $('#bo_tanggaloperasi').val();
    
        const formData = {
            id_boiler: boilerId,
            id_shift: shiftId,
            bo_tanggaloperasi: tanggalOperasib,
            bo_bahanbakar: $('input[name="bo_bahanbakar"]').val(),
            bo_bottomash: $('input[name="bo_bottomash"]').val(),
            bo_bottomashpercent: $('input[name="bo_bottomashpercent"]').val(),
            bo_flowmeter: JSON.stringify({
                awal: $('input[name="bo_awal_flowmeter"]').val(),
                akhir: $('input[name="bo_akhir_flowmeter"]').val(),
                jumlah: $('input[name="bo_jumlah_flowmeter"]').val()
            }),
            bo_steam: $('input[name="bo_steam"]').val(),
            bo_chaingrate: $('input[name="bo_chaingrate"]').val(),
            bo_tekanan: JSON.stringify({
                boiler: $('input[name="bo_tekananboiler"]').val(),
                steam_header: $('input[name="bo_tekanansteam"]').val(),
                autoclave: $('input[name="bo_tekananautoclave"]').val()
            }),
            bo_feedwater: JSON.stringify({
                output: $('input[name="bo_suhuoutput"]').val(),
                input: $('input[name="bo_suhuinput"]').val(),
                delta_T: $('input[name="bo_selisihsuhu"]').val()
            }),
            bo_frekuensi: JSON.stringify({
                FD: $('input[name="bo_frekuensifd"]').val(),
                ID: $('input[name="bo_frekuensiid"]').val()
            }),
            bo_setelanboiler: JSON.stringify({
                hidup: $('input[name="bo_setelanhidup"]').val(),
                mati: $('input[name="bo_setelanmati"]').val()
            }),
            bo_blowdown: $('input[name="bo_blowdown"]').val(),
            bo_boilerstop: $('input[name="bo_boilerstop"]').val(),
            bo_softener: $('input[name="bo_softener"]').val(),
            bo_airboiler: $('input[name="bo_airboiler"]').val(),
            bo_pemakaian: JSON.stringify({
                SCT_I: $('input[name="bo_pemakaianscti"]').val(),
                BWT_II: $('input[name="bo_pemakaianbwtii"]').val(),
                garam: $('input[name="bo_pemakaiangaram"]').val()
            }),
            bo_persediaan: JSON.stringify({
                SCT_I: $('input[name="bo_persediaanscti"]').val(),
                BWT_II: $('input[name="bo_persediaanbwtii"]').val(),
                garam: $('input[name="bo_persediaangaram"]').val(),
                bahan_bakar: $('input[name="bo_persediaanbahanbakar"]').val()
            }),
            bo_hourmeter: JSON.stringify({
                awal: $('input[name="bo_hourmeterawal"]').val(),
                akhir: $('input[name="bo_hourmeterakhir"]').val(),
            }),
                
            bo_lapmasalah: $('#bo_lapmasalah').val()
        };
    
        return formData;
    }
    

    function saveReport() {
        const formData = getFormData();
        formData.created_at = new Date().toLocaleString('en-GB', { timeZone: 'Asia/Jakarta' });
    
        // console.log('Data yang akan dikirim ke server:', formData);
    
        $.ajax({
            url: "/tambah-laporan-operasional-boiler",
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            success: function (response) {
                if (response.success) {
                    createAlert('Berhasil!', 'Laporan berhasil disimpan', '', 'success', true, true, 'pageMessages');
                    $('#boiler').addClass('d-none');
                    resetBoiler();
                } else {
                    let alertType = response.alertType || 'danger';
                    createAlert('Peringatan!', response.message, '', alertType, true, true, 'pageMessages');
                }
            },
            error: function (xhr, status, error) {
                createAlert('Gagal!', 'Terjadi kesalahan saat mengirim data', '', 'danger', false, true, 'pageMessages');
            }
        });
    }


$(document).ready(function () {
    let table;

    $('#riwayatModal').appendTo("body");

    $('#btn-riwayat').on('click', function () {
        console.log("Menampilkan modal riwayat");
        $('#riwayatModal').modal('show');
        refreshTable();
    });

    $('#riwayatModal').on('hidden.bs.modal', function () {
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
    });

    $('#btnPeriksa').on('click', function () {
        const dateFrom = $('#filterDateFrom').val();
        const dateTo = $('#filterDateTo').val();
        const jenisMesin = $('#filterJenisMesin').val();

        if (dateFrom && dateTo) {
            if (jenisMesin === 'boiler') {
                $('#tableBoiler').show();
                $('#tableGenset').hide();
                loadRiwayatBoilerTable({ dateFrom: dateFrom, dateTo: dateTo });
            } else if (jenisMesin === 'genset') {
                $('#tableBoiler').hide();
                $('#tableGenset').show();
                loadRiwayatGensetTable({ dateFrom: dateFrom, dateTo: dateTo });
            }
        } else {
            createAlert(' Peringatan!', 'Harap isi tanggal "dari" dan "ke"', '', 'warning', false, true, 'pageMessages');
        }
    });

    function loadRiwayatBoilerTable(filterData = {}) {
        if ($.fn.DataTable.isDataTable('#riwayatBoilerTable')) {
            $('#riwayatBoilerTable').DataTable().destroy();
        }
    
        $('#riwayatBoilerTable').DataTable({
            pageLength: 4,
            lengthMenu: [[4, 10, 25, 50, -1], [4, 10, 25, 50, "Semua"]],
            ajax: {
                url: '/get-riwayat-boiler',
                type: 'GET',
                data: filterData,
                dataSrc: '',
                error: function (xhr, status, error) {
                    console.error('Terjadi kesalahan:', error);
                    alert('Terjadi kesalahan saat memuat data riwayat boiler.');
                }
            },
            columns: [
                { data: null, render: function (data, type, row, meta) {
                    return meta.row + 1;
                }},
                { data: 'nama_boiler' },
                { data: 'tanggal_operasi' },
                { data: 'shift_1', render: function (data) {
                    return `<img src="${data === '✓' ? 'http://localhost:8080/real/img/check_icon.png' : 'http://localhost:8080/real/img/uncheck_icon.png'}" width="20" height="20">`;
                }},
                { data: 'shift_2', render: function (data) {
                    return `<img src="${data === '✓' ? 'http://localhost:8080/real/img/check_icon.png' : 'http://localhost:8080/real/img/uncheck_icon.png'}" width="20" height="20">`;
                }},
                { data: 'shift_3', render: function (data) {
                    return `<img src="${data === '✓' ? 'http://localhost:8080/real/img/check_icon.png' : 'http://localhost:8080/real/img/uncheck_icon.png'}" width="20" height="20">`;
                }},
                { data: 'status', render: function (data) {
                    return `<div class="status-box ${data === 'Sudah' ? 'bg-sukses' : 'bg-bahaya'}">${data}</div>`;
                }},
                { data: null, render: function (data, type, row) {
                    if (data.status === 'Sudah') {
                        return `<a href="/get-detail-boiler/${data.id_boiler}/${data.tanggal_operasi}" 
                                    class="btn btn-link font-24 btn-detail">
                                    <i class="fas fa-eye" style="color: #9b9ea8;"></i>
                                    <span style="color: #9b9ea8;"> Detail</span>
                                </a>`;
                    } else {
                        return `<button class="btn btn-link font-24 btn-detail" disabled 
                                    style="color: #d1d1d1; cursor: not-allowed;">
                                    <i class="fas fa-eye" style="color: #d1d1d1;"></i>
                                    <span style="color: #d1d1d1;"> Detail</span>
                                </button>`;
                    }                    
                }}
            ],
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
    }

    function loadRiwayatGensetTable(filterData = {}) {
        if ($.fn.DataTable.isDataTable('#riwayatGensetTable')) {
            $('#riwayatGensetTable').DataTable().destroy();
        }

        $('#riwayatGensetTable').DataTable({
            ajax: {
                url: '/get-riwayat-genset',
                type: 'GET',
                data: filterData,
                dataSrc: '',
                error: function (xhr, status, error) {
                    console.error('Terjadi kesalahan:', error);
                    alert('Terjadi kesalahan saat memuat data riwayat genset.');
                }
            },
            columns: [
                { data: null, render: function (data, type, row, meta) {
                    return meta.row + 1;
                }},
                { data: 'genset' },
                { data: 'lokasi' },
                { data: 'tanggal_operasi' },
                { data: null, 
                    render: function (data, type, row) {
                        return `<button class="btn btn-link font-24 btn-detail" onclick="window.location.href='/detail_genset?id=${data.id}'"><i class="fas fa-eye" style="color: #9b9ea8;"></i><span style="color: #9b9ea8;"> Detail</span></button>`;
                    }
                }
            ],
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
    }
});

    $('#saveReportButton').on('click', function (e) {
        e.preventDefault();
        // console.log('Tombol Simpan Laporan ditekan');
        saveReport();
    });

    function resetGenset() {
        $('#genset input[type="text"]').val('');
        $('#genset input[type="date"]').val('');
        $('#genset input[type="time"]').val('');
        $('#genset select').val('');
    }

    function resetBoiler() {
        $('#boiler input[type="text"]').val('');
        $('#boiler input[type="date"]').val('');
        $('#boiler textarea').val('');
        $('#boilerSelect').val('');
        $('#shiftSelect').val(''); 
    }
});