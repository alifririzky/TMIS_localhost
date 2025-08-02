$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');

    $('#btn-kompresor').on('click', function () {
        resetPengering();
        $('#pengering').addClass('d-none');
        $('#kompresor').removeClass('d-none');
        $('#datekomp-container').addClass('d-none');
        $('#form-komp1').addClass('d-none');
        $('#form-komp2').addClass('d-none');
        resetKompresor;
    });

    $('#btn-pengering').on('click', function () {
        resetKompresor();
        $('#kompresor').addClass('d-none');
        $('#pengering').removeClass('d-none');
        $('#datepenge-container').addClass('d-none');
        $('#form-penge').addClass('d-none');
        resetPengering;
    });

    $('#lokasi-kompresor').on('change', function () {
        if ($(this).val() !== "") {
            $('#datekomp-container').removeClass('d-none');
        } else {
            $('#datekomp-container').addClass('d-none');
            $('#form-komp1').addClass('d-none');
            $('#form-komp2').addClass('d-none');
        }
    });

    $('#komp_tanggalpemeriksaan').on('change', function () {
        if ($(this).val() !== "") {
            $('#form-komp1').removeClass('d-none');
            $('#form-komp2').removeClass('d-none');
        } else {
            $('#form-komp1').addClass('d-none');
            $('#form-komp2').addClass('d-none');
        }
    });

    $('#lokasi-pengering').on('change', function () {
        if ($(this).val() !== "") {
            $('#datepenge-container').removeClass('d-none');
        } else {
            $('#datepenge-container').addClass('d-none');
            $('#form-penge').addClass('d-none');
        }
    });

    $('#penge_tanggalpemeriksaan').on('change', function () {
        if ($(this).val() !== "") {
            $('#form-penge').removeClass('d-none');
        } else {
            $('#form-penge').addClass('d-none');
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

    function getFormData1() {
        const formData = {
            id_lokasi: $('#lokasi-kompresor').val(),
            komp_tanggalpemeriksaan: $('#komp_tanggalpemeriksaan').val(),
            komp_pengukurwaktu: $('input[name="komp_pengukurwaktu"]').val(),
            komp_bersihkan: [],
            komp_tambah: {},
            komp_cek: [],
            komp_ganti: []
        };

        $('#kompresor-table-1 tbody tr').each((index, row) => {
            formData.komp_bersihkan.push({
                FU: $(row).find('input[name="komp_bersihkan_fu"]').is(':checked') ? 1 : 0,
                C: $(row).find('input[name="komp_bersihkan_c"]').is(':checked') ? 1 : 0,
                FD: $(row).find('input[name="komp_bersihkan_fd"]').is(':checked') ? 1 : 0,
                U: $(row).find('input[name="komp_bersihkan_u"]').is(':checked') ? 1 : 0
            });

            formData.komp_tambah = {
                Gr: $(row).find('input[name="komp_tambah_gr"]').is(':checked') ? 1 : 0,
                Oli: $(row).find('input[name="komp_tambah_oli"]').val()
            };

            formData.komp_ukur = $(row).find('input[name="komp_ukur"]').val();
        });

        $('#kompresor-table-2 tbody tr').each((index, row) => {
            formData.komp_cek.push({
                B: $(row).find('input[name="komp_cek_b"]').is(':checked') ? 1 : 0,
                E: $(row).find('input[name="komp_cek_e"]').is(':checked') ? 1 : 0,
                P: $(row).find('input[name="komp_cek_p"]').is(':checked') ? 1 : 0
            });

            formData.komp_ganti.push({
                FU: $(row).find('input[name="komp_ganti_fu"]').is(':checked') ? 1 : 0,
                FO: $(row).find('input[name="komp_ganti_fo"]').is(':checked') ? 1 : 0,
                FS: $(row).find('input[name="komp_ganti_fs"]').is(':checked') ? 1 : 0,
                SG: $(row).find('input[name="komp_ganti_sg"]').is(':checked') ? 1 : 0,
                O: $(row).find('input[name="komp_ganti_o"]').is(':checked') ? 1 : 0,
                B: $(row).find('input[name="komp_ganti_b"]').is(':checked') ? 1 : 0
            });
        });

        return formData;
    }

    function saveReport1() {
        const formData1 = getFormData1();
        formData1.komp_tanggal = new Date().toLocaleString('en-GB', { timeZone: 'Asia/Jakarta' });

        $.ajax({
            url: '/tambah-laporan-pemeriksaan-kompresor',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(formData1),
            success: function (response) {
                if (response.success) {
                    createAlert('Berhasil!', 'Laporan berhasil disimpan', '', 'success', true, true, 'pageMessages');
                    $('#kompresor').addClass('d-none');
                    resetKompresor();
                } else {
                    let alertType = response.alertType || 'danger';
                    createAlert(' Peringatan!', response.message, '', alertType, true, true, 'pageMessages');
                }
            },
            error: function (xhr, status, error) {
                createAlert('Gagal!', 'Terjadi kesalahan saat mengirim data', '', 'danger', false, true, 'pageMessages');
            }
        });
    }

    $('#SaveReportButton1').on('click', function (e) {
        e.preventDefault();
        saveReport1();
    });



    function getFormData2() {
        const formData = {
            id_lokasi: $('#lokasi-pengering').val(),
            penge_tanggalpemeriksaan: $('#penge_tanggalpemeriksaan').val(),
            penge_bersihkan: [],
            penge_cek: [],
            penge_ukur: {},
            penge_freon: '',
            penge_ganticp: ''
        };

        $('#pengering-table tbody tr').each((index, row) => {
            formData.penge_bersihkan.push({
                Cd: $(row).find('input[name="penge_bersihkan_cd"]').is(':checked') ? 1 : 0,
                Ev: $(row).find('input[name="penge_bersihkan_ev"]').is(':checked') ? 1 : 0,
                U: $(row).find('input[name="penge_bersihkan_u"]').is(':checked') ? 1 : 0
            });

            formData.penge_cek.push({
                AD: $(row).find('input[name="penge_cek_ad"]').is(':checked') ? 1 : 0,
                TS: $(row).find('input[name="penge_cek_ts"]').is(':checked') ? 1 : 0,
                DP: $(row).find('input[name="penge_cek_dp"]').is(':checked') ? 1 : 0,
                E: $(row).find('input[name="penge_cek_e"]').is(':checked') ? 1 : 0
            });

            formData.penge_ukur = {
                I: $(row).find('input[name="penge_ukur_i"]').val(),
                Cp: $(row).find('input[name="penge_ukur_cp"]').val(),
                nF: $(row).find('input[name="penge_ukur_nf"]').val(),
                P: $(row).find('input[name="penge_ukur_p"]').val()
            };

            formData.penge_freon = $(row).find('input[name="penge_freon"]').val();
            formData.penge_ganticp = $(row).find('input[name="penge_ganticp"]').val();
        });

        return formData;
    }


    function saveReport2() {
        const formData2 = getFormData2();
        formData2.penge_tanggal = new Date().toLocaleString('en-GB', { timeZone: 'Asia/Jakarta' });

        $.ajax({
            url: '/tambah-laporan-pemeriksaan-pengering',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(formData2),
            success: function (response) {
                if (response.success) {
                    createAlert('Berhasil!', 'Laporan berhasil disimpan', '', 'success', true, true, 'pageMessages');
                    $('#pengering').addClass('d-none');
                    resetPengering();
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


    $(document).ready(function () {
        let table;

        $('#btn-riwayat').on('click', function () {
            $('#riwayatModal').modal('show');
            loadRiwayatData("semua");
        });

        function loadRiwayatData(jenisMesin = "semua", dateFrom = null, dateTo = null) {
            $.ajax({
                url: '/get-riwayat-pemeriksaan-mesin',
                type: 'GET',
                dataType: 'json',
                data: { jenisMesin: jenisMesin, dateFrom: dateFrom, dateTo: dateTo },
                success: function (response) {
                    console.log("Response dari server:", response);

                    if ($.fn.DataTable.isDataTable('#riwayatTable')) {
                        table.destroy();
                    }

                    table = $('#riwayatTable').DataTable({
                        data: response,
                        order: [[3, 'desc']],
                        pageLength: 4,
                        columns: [
                            { data: null, className: "text-center", orderable: false },
                            { data: 'nama_mesin' },
                            { data: 'lokasi' },
                            { data: 'tanggal_pemeriksaan' },
                            {
                                data: null, render: function (data) {
                                    return `<button class="btn btn-link font-24 btn-detail" data-id="${data.id}" data-jenis="${data.nama_mesin.toLowerCase()}">
                                            <i class="fas fa-eye" style="color: #9b9ea8;"></i>
                                            <span style="color: #9b9ea8;"> Detail</span>
                                        </button>`;
                                }
                            }
                        ],
                        rowCallback: function (row, data, index) {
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
                    console.error("Error AJAX:", error);
                    alert('Terjadi kesalahan saat memuat data riwayat.');
                }
            });
        }

        $('#btnPeriksaJenis').on('click', function () {
            const jenisMesin = $('#filterJenisMesin').val();
            loadRiwayatData(jenisMesin);
        });

        $('#btnPeriksaTanggal').on('click', function () {
            const dateFrom = $('#filterDateFrom').val();
            const dateTo = $('#filterDateTo').val();

            if (dateFrom && dateTo) {
                loadRiwayatData("semua", dateFrom, dateTo);
            } else {
                alert('Harap isi tanggal "Dari" dan "Ke" sebelum memfilter.');
            }
        });

        $('#riwayatTable').on('click', '.btn-detail', function () {
            const id = $(this).data('id');
            const jenis = $(this).data('jenis');
            window.location.href = `/detail_pemermesin?id=${id}&jenis=${jenis}`;
        });

    });







    function resetKompresor() {
        $('#kompresor input[type="text"]').val('');
        $('#kompresor input[type="date"]').val('');
        $('#kompresor select').prop('selectedIndex');
        $('#kompresor textarea').val('');
        $('#kompresor input[type="checkbox"]').prop('checked', false);
        $('#lokasi-kompresor').prop('selectedIndex', 0);
        $('#kompresor select').prop('selectedIndex', 0);
        $('#datekomp-container').addClass('d-none');
        $('#form-komp1').addClass('d-none');
        $('#form-komp2').addClass('d-none');
    }

    function resetPengering() {
        $('#pengering input[type="text"]').val('');
        $('#pengering input[type="date"]').val('');
        $('#pengering select').prop('selectedIndex', 0);
        $('#pengering textarea').val('');
        $('#pengering input[type="checkbox"]').prop('checked', false);
        $('#lokasi-pengering').prop('selectedIndex', 0);
        $('#pengering select').prop('selectedIndex', 0);
        $('#datepenge-container').addClass('d-none');
        $('#form-penge').addClass('d-none');
    }


})