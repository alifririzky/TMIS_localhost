$(document).ready(function () {
    var id_historypp = "";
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

    const dataDropdownKomponen = [
        {
            nama_komponen: 'Bearing Depan/Atas',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Bearing Belakang/Bawah',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Bearing Asentris',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Bearing Slow Speed Shaft',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Bearing High Speed Shaft',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Seal',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Impeler',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Pulley',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Seprocket',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Mur Baut',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Kawat Las',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Bushing',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Coupling',
            satuan: 'Pcs'
        },
        {
            nama_komponen: 'Gland/Remmes',
            satuan: 'Cm'
        },
        {
            nama_komponen: 'Oil',
            satuan: 'Ltr'
        },
        {
            nama_komponen: 'Wire Mesh',
            satuan: 'Mtr'
        }
    ];

    $('#btn-pengajuan').on('click', function () {
        $('#perbaikan').addClass('d-none');
        $('#pengajuan').removeClass('d-none');
        resetPerbaikan();
        resetLangkahPerbaikan();
        $('#lokasiPerbaiki').val('');
        $('.p-alat').addClass('d-none');
    });

    $('#btn-perbaikan').on('click', function () {
        $('#pengajuan').addClass('d-none');
        $('#perbaikan').removeClass('d-none');
        resetPengajuan();
    });

    $('#lokasiSelect').on('change', function () {
        var lokasiId = $(this).val();
        if (lokasiId) {
            resetPengajuanTL();
            var lokasiNama = $('#lokasiSelect').find('option:selected').text();
            var idData = {
                lokasi_alat: lokasiNama
            };
            $.ajax({
                url: '/data-alat-mesin',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(idData),
                success: function (response) {
                    if (response.success) {
                        if (response.data == null || response.data == "") {
                            $('.d-alat').add('d-none');
                        } else {
                            $('.d-alat.d-none').removeClass('d-none');
                        }
                        var alatSelect = $('#alatSelect');
                        alatSelect.empty().append('<option value="">Pilih Alat</option>');
                        response.data.forEach(function (alat) {
                            alatSelect.append('<option value="' + alat.id + '">' + alat.nama_alat + '</option>');
                        });
                    } else {
                        console.log("Error");
                    }
                },
                error: function (response) {
                    console.log("Error");
                }
            });
        } else {
            $('#alatSelect').empty().append('<option value="">Pilih Alat</option>');
            $('.d-alat').addClass('d-none');
        }
    });

    $('#alatSelect').on('change', function () {
        var alatId = $(this).val();
        if (alatId) {
            resetPengajuanTLA();
            var idData = {
                id_alat: alatId
            };
            $.ajax({
                url: '/cek-data-pengajuan',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(idData),
                success: function (response) {
                    if (response.success) {
                        $.ajax({
                            url: '/data-jenis-mesin',
                            type: 'POST',
                            dataType: 'json',
                            contentType: 'application/json',
                            data: JSON.stringify(idData),
                            success: function (response) {
                                if (response.success) {
                                    $('#model').text(response.data[0].model);
                                    $('#merk').text(response.data[0].merk);
                                    $('#nomor').text(response.data[0].id_alat);
                                    var jenisSelect = $('#jenisSelect');
                                    jenisSelect.empty().append('<option value="">Pilih Alat</option>');
                                    response.data.forEach(function (alat) {
                                        jenisSelect.append('<option value="' + alat.id + '">' + alat.nama_jenisalat + '</option>');
                                    });
                                    $('.d-detail.d-none').removeClass('d-none');
                                } else {
                                    createAlert(' Error!', response.message, '', 'danger', true, true, 'pageMessages');
                                }
                            },
                            error: function (response) {
                                createAlert(' Error!', "Terjadi kesalahan saat mengambil data.", '', 'danger', true, true, 'pageMessages');
                            }
                        });
                    } else {
                        $('.d-detail').addClass('d-none');
                        createAlert(' Peringatan!', response.message, '', 'Warning', true, true, 'pageMessages');
                    }
                },
                error: function (response) {
                    createAlert(' Error!', "Terjadi kesalahan saat mengambil data.", '', 'danger', true, true, 'pageMessages');
                }
            });
        } else {
            $('#jenisSelect').empty().append('<option value="">Pilih Alat</option>');
            $('.d-detail').addClass('d-none');
        }
    });

    $('#jenisSelect').on('change', function () {
        var jenisId = $(this).val();
        if (jenisId) {
            $('.d-kerusakan.d-none').removeClass('d-none');
            $('.d-analisa.d-none').removeClass('d-none');
            $('.d-btn.d-none').removeClass('d-none');
        }
    });

    $('#jenis-kerusakan').select2({
        theme: 'bootstrap-5',
        placeholder: "Pilih Jenis Kerusakan",
        closeOnSelect: false,
        width: '100%'
    });

    $('#btn-save-pengajuan').on('click', function () {
        var unit_aplikasi = $('#unit').val();
        var area = $('#area').val();
        var analisa = $('#analisa').val();
        var target_waktu = $('#target_waktu').val();
        var lokasi = $('#lokasiSelect').val();
        var alat = $('#alatSelect').val();
        var jenis = $('#jenisSelect').val();
        var jenis_kerusakan = $('#jenis-kerusakan').val().toString()
        var pilihan_perbaikan = "";
        $('.pilihan-perbaikan').each(function () {
            pilihan_perbaikan += $(this).prop('checked') ? $(this).val() + ":1," : $(this).val() + ":0,";
        });

        if (unit_aplikasi == "" || area == "" || analisa == "" || target_waktu == "" || lokasi == "Pilih Lokasi" || alat == "Pilih Alat" || jenis == "Pilih Jenis") {
            createAlert(' Peringatan!', 'Isi semua kolom data yang ada', '', 'warning', true, true, 'pageMessages');
            return;
        }

        var pengajuanData = {
            pp_unitaplikasi: unit_aplikasi,
            pp_area: area,
            pp_perbaiki: analisa,
            pp_targetwaktu: target_waktu,
            pp_jenisrusak: jenis_kerusakan,
            pp_pilihperbaikan: pilihan_perbaikan,
            id_lokasi: lokasi,
            id_jenisalat: jenis,
            id_alatmesin: alat
        };

        $.ajax({
            url: '/tambah-pengajuan-perbaikan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(pengajuanData),
            success: function (response) {
                if (response.success) {
                    createAlert(' Berhasil!', 'Laporan Permintaan berhasil ditambahkan', '', 'success', true, true, 'pageMessages');
                    resetPengajuan();
                } else {
                    createAlert(' Gagal!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            },
            error: function (response) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengambil data.", '', 'danger', true, true, 'pageMessages');
            }
        });
    });

    $('#lokasiPerbaiki').on('change', function () {
        var lokasi = $('#lokasiPerbaiki').val();

        if (lokasi) {
            var dataAlat = {
                id_lokasi: lokasi
            };
            $.ajax({
                url: '/data-pengajuan-pertanggal',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(dataAlat),
                success: function (response) {
                    if (response.data == null || response.data == "") {
                        $('.p-alat').addClass('d-none');
                        resetPerbaikan()
                    } else {
                        $('.p-alat.d-none').removeClass('d-none');
                        resetPerbaikan()
                    }
                    var alatSelect = $('#alatPerbaiki');
                    alatSelect.empty().append('<option value="">Pilih Alat</option>');
                    response.data.forEach(function (alat) {
                        alatSelect.append('<option value="' + alat.id + '">' + alat.nama_alat + '</option>');
                    });
                },
                error: function (xhr, status, error) {
                    createAlert(' Gagal!', "Terjadi kesalahan saat mengambil data.", '', 'danger', false, true, 'pageMessages');
                }
            });
        } else {
            $('.p-alat').addClass('d-none');
        }
    });

    $('#alatPerbaiki').on('change', function () {
        var historyId = $(this).val();
        if (historyId) {
            var idData = {
                id_history: historyId
            };
            $.ajax({
                url: '/data-history-perid',
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify(idData),
                success: function (response) {
                    id_historypp = response.data.id;
                    $('#idPengajuan').text(response.data.id);
                    $('#namaAkun').text(response.data.user_name);
                    $('#jenisAlat').text(response.data.jenisalat);
                    $('#modelP').text(response.data.model);

                    $('#merkP').text(response.data.merk);
                    $('#unitAplikasi').text(response.data.pp_unitaplikasi);
                    $('#areaP').text(response.data.pp_area);
                    $('#tanggal').text(response.data.pp_tanggal);

                    $('#analisaP').text(response.data.pp_perbaiki);
                    $('#waktuP').text(response.data.pp_targetwaktu + ' Jam');

                    var jenisRusak = response.data.pp_jenisrusak.split(',');
                    const idJenisRusakSemua = ['201', '202', '203', '204', '205', '206', '207', '208', '209', '210', '211', '212', '213', '214', '215'];
                    idJenisRusakSemua.forEach(function(id) {
                        const imageUrl = jenisRusak.includes(id) ? 'check_icon.png' : 'uncheck_icon.png';
                        $('#j' + id).attr('src', baseUrlView + 'real/img/' + imageUrl);
                    });

                    var pilihPerbaiki = response.data.pp_pilihperbaikan.split(',');
                    pilihPerbaiki.forEach(function (item) {
                        const [id, status] = item.split(':');
                        const imageUrl = (status == 1) ? 'check_icon.png' : 'uncheck_icon.png';
                        $('#p' + id).attr('src', baseUrlView + 'real/img/' + imageUrl);
                    });

                    $('.p-detail.d-none').removeClass('d-none');
                    $('.p-kerusakan.d-none').removeClass('d-none');
                    $('.p-detail-2.d-none').removeClass('d-none');
                    $('.p-analisa.d-none').removeClass('d-none');
                    $('.p-btn.d-none').removeClass('d-none');
                    resetPerbaikanSt();
                },
                error: function (response) {
                    createAlert(' Error!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            });
        } else {
            $('.p-detail').addClass('d-none');
            $('.p-kerusakan').addClass('d-none');
            $('.p-detail-2').addClass('d-none');
            $('.p-analisa').addClass('d-none');
            $('.p-btn').addClass('d-none');
        }
    });

    $('#btn-perbaiki').on('click', function () {
        var dataId = {
            id_historypp: id_historypp
        };

        $.ajax({
            url: '/cek-data-perbaikan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(dataId),
            success: function (response) {
                if (response.success) {
                    $('.p-btn').addClass('d-none');
                    $('#perbaiki').removeClass('d-none');
                    generateTipePerbaikan()
                } else {
                    createAlert(' Gagal!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            },
            error: function (xhr, status, error) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengambil data.", '', 'danger', false, true, 'pageMessages');
            }
        });

    });

    function generateTipePerbaikan() {
        const defaultItems = [
            { value: "Ganti Baru", name: "ganti-baru" },
            { value: "Tambah Daging", name: "tambah-daging" },
            { value: "Bubut", name: "bubut" },
            { value: "Resize", name: "resize" },
            { value: "Shock Ulang", name: "shock-ulang" },
            { value: "Jahit", name: "jahit" },
            { value: "Solder", name: "solder" }
        ];

        defaultItems.slice(0, 3).forEach(item => {
            $('#item-list-left').append(`
                <tr>
                    <td><input type="text" name="gulung-ulang" disabled value="${item.value}"></td>
                    <td><input type="checkbox" name="${item.name}"></td>
                    <td></td>
                </tr>
            `);
        });
    
        defaultItems.slice(3, 6).forEach(item => {
            $('#item-list-center').append(`
                <tr>
                    <td><input type="text" name="gulung-ulang" disabled value="${item.value}"></td>
                    <td><input type="checkbox" name="${item.name}"></td>
                    <td></td>
                </tr>
            `);
        });

        defaultItems.slice(6).forEach(item => {
            $('#item-list-right').append(`
                <tr>
                    <td><input type="text" name="gulung-ulang" disabled value="${item.value}"></td>
                    <td><input type="checkbox" name="${item.name}"></td>
                    <td></td>
                </tr>
            `);
        });
    }

    $('#tambah-item-tipe').on('click', function() {
        const newItemCount = $('#item-list-right tr').length - 1 + 1;
        
        $('#item-list-right').append(`
            <tr>
                <td><input type="text" name="gulung-ulang"></td>
                <td><input type="checkbox" name="new-item-${newItemCount}"></td>
                <td><span class="delete-row"><i class="fas fa-times"></i></span></td>
            </tr>
        `);
        
        $('#item-list-right tr:last input[type="text"]').focus();
    });

    $(document).on('click', '.delete-row', function() {
        $(this).closest('tr').remove();
    });

    function generateDropdownOptions() {
        return dataDropdownKomponen.map(item =>
            `<option value="${item.nama_komponen}">${item.nama_komponen}</option>`
        ).join('');
    }

    $('#tambah-komponen').on('click', function () {
        const newRow = `
        <tr>
            <td>
                <select class="form-control cekba-item" name="nama_komponen">
                    <option value="">Pilih Item</option>
                    <!-- Options akan diisi saat klik/focus -->
                </select>
            </td>
            <td><input type="text" name="type_ukuran" placeholder="Type / Ukuran"></td>
            <td><input type="text" name="merk" placeholder="Merk"></td>
            <td><input type="number" name="jumlah" placeholder="Jumlah"></td>
            <td><input type="text" name="satuan" class="form-control satuan" readonly></td>
        </tr>`;

        $('#komponen-list').append(newRow);
    });

    $(document).on('focus', '.cekba-item', function () {
        const options = generateDropdownOptions();
        $(this).html('<option value="">Pilih Item</option>' + options);
    });

    $(document).on('change', '.cekba-item', function () {
        const selectedNama = $(this).val();
        const row = $(this).closest('tr');

        const data = dataDropdownKomponen.find(item => item.nama_komponen === selectedNama);

        if (data) {
            row.find('.satuan').val(data.satuan);
        } else {
            row.find('.satuan').val('');
        }
    });

    $('#tambah-itembaru').on('click', function () {
        const valueAdd = $('#add-dropdown').val();
        const valueSatuan = $('#add-satuan').val();

        if (valueAdd == "" || valueSatuan == "") {
            createAlert(' Peringatan!', 'Form nama komponen dan satuan tidak boleh kosong', '', 'warning', true, true, 'pageMessages');
            return;
        }

        const newItem = {
            nama_komponen: valueAdd,
            satuan: valueSatuan
        };

        dataDropdownKomponen.push(newItem);
    });

    function ambilDataTabelKomponen() {
        const data = [];

        $('#komponen-list tr').each(function () {
            const row = $(this);

            const nama_komponen = row.find('select[name="nama_komponen"]').val();
            const type_ukuran = row.find('input[name="type_ukuran"]').val();
            const merk = row.find('input[name="merk"]').val();
            const jumlah = parseInt(row.find('input[name="jumlah"]').val(), 10) || 0;
            const satuan = row.find('input[name="satuan"]').val();

            if (nama_komponen) {
                data.push({
                    nk: nama_komponen,
                    tu: type_ukuran,
                    m: merk,
                    j: jumlah,
                    s: satuan
                });
            }
        });

        const resultString = data.map(item => {
            return `nk:${item.nk},tu:${item.tu},m:${item.m},j:${item.j},s:${item.s}`;
        }).join('; ');

        return resultString;
    }

    const checkboxes = document.querySelectorAll('.tipe-perbaikan');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                checkboxes.forEach(cb => {
                    if (cb !== this) {
                        cb.checked = false;
                    }
                });
            }
        });
    });

    const suaraCheckboxes = document.querySelectorAll('.test-suara');
    suaraCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                suaraCheckboxes.forEach(cb => {
                    if (cb !== this) {
                        cb.checked = false;
                    }
                });
            }
        });
    });

    const bautCheckboxes = document.querySelectorAll('.test-baut');
    bautCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                bautCheckboxes.forEach(cb => {
                    if (cb !== this) {
                        cb.checked = false;
                    }
                });
            }
        });
    });

    $('#btn-save-perbaiki').on('click', function () {

        const formData = {};

        formData.id_historypp = id_historypp;

        let hasil = [];
        $('#item-list-left tr, #item-list-center tr, #item-list-right tr').each(function() {
            const textInput = $(this).find('input[type="text"]');
            const checkbox = $(this).find('input[type="checkbox"]');
            
            if (textInput.prop('disabled')) {
                if (checkbox.is(':checked')) {
                    hasil.push(textInput.val());
                }
            } else if (textInput.val().trim() !== '') {
                hasil.push(textInput.val().trim());
            }
        });

        const hasilString = hasil.join(',');
        formData.lp_tipeperbaikan = hasilString;

        var ampere = $('input[placeholder="Terukur"]').val();
        formData.lp_ampere = ampere;

        var suara = "";
        $('.suara-checkbox .form-check-input').each(function () {
            if (suara !== "") {
                suara += ", ";
            }
            suara += $(this).prop('checked') ? $(this).val() + ":1" : $(this).val() + ":0";
        });
        formData.lp_suara = suara;

        var bautPengikat = "";
        $('.baut-checkbox .form-check-input').each(function () {
            if (bautPengikat !== "") {
                bautPengikat += ", ";
            }
            bautPengikat += $(this).prop('checked') ? $(this).val() + ":1" : $(this).val() + ":0";
        });
        formData.lp_bautpengikat = bautPengikat;

        formData.lp_target = $('#target').val();
        formData.lp_mulai = $('#mulai').val();
        formData.lp_jeda = $('#jeda').val() || "-";
        formData.lp_selesai = $('#selesai').val();
        formData.lp_penyebabjeda = $('#penyebab-jeda').val() || "-";
        formData.lp_penggantiankomponen = ambilDataTabelKomponen();

        var target = $('#target').val();
        var mulai = $('#mulai').val();
        var selesai = $('#selesai').val();

        if (target == "" || mulai == "" || selesai == "") {
            createAlert(' Peringatan!', 'Form target, mulai dan selesai tidak boleh kosong', '', 'warning', true, true, 'pageMessages');
            return;
        }

        $.ajax({
            url: '/tambah-perbaikan',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            success: function (response) {
                if (response.success) {
                    createAlert(' Berhasil!', 'Laporan Perbaikan berhasil ditambahkan', '', 'success', true, true, 'pageMessages');
                    resetPerbaikan();
                    resetLangkahPerbaikan();
                    $('#lokasiPerbaiki').val('');
                    $('.p-alat').addClass('d-none');
                } else {
                    createAlert(' Gagal!', response.message, '', 'danger', true, true, 'pageMessages');
                }
            },
            error: function (xhr, status, error) {
                createAlert(' Gagal!', "Terjadi kesalahan saat mengambil data.", '', 'danger', false, true, 'pageMessages');
            }
        });
    });

    $('#btn-riwayat').on('click', function () {
        getDataHistoryPPTabel(baseUrlView);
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
            url: '/cek-data-historypp-date',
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

                    noU = 1;
                    response.data.forEach(function (item) {

                        var statusHistory = '<span class="status-box" style="background-color: ' + item.status_color + ';">' + item.status_text + '</span>';

                        buttonDetail = '<button type="button" class="btn btn-link font-24 detail-button" data-id_ceklis="' + item.id + '"><i class="fas fa-eye" style="color: #9b9ea8;"><span style="color: #9b9ea8;"> Detail</span></button>';

                        modalTable.row.add([
                            noU,
                            item.nama_alat,
                            item.lokasi,
                            item.jenis_kerusakan,
                            item.waktu,
                            statusHistory,
                            buttonDetail
                        ]).draw(false);
                        noU++;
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

    $('#btn-cek-id').on('click', function () {
        var idCekHistory = $('#namaAlatSelect').val();

        if (!idCekHistory) {
            createAlert(' Peringatan!', 'Pilih alat sebelum periksa', '', 'warning', true, true, 'pageMessages');
            return;
        }

        var idData = {
            id_alatmesin: idCekHistory
        };

        $.ajax({
            url: '/cek-data-historypp-id-alat',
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

                    noU = 1;
                    response.data.forEach(function (item) {

                        var statusHistory = '<span class="status-box" style="background-color: ' + item.status_color + ';">' + item.status_text + '</span>';

                        buttonDetail = '<button type="button" class="btn btn-link font-24 detail-button" data-id_ceklis="' + item.id + '"><i class="fas fa-eye" style="color: #9b9ea8;"><span style="color: #9b9ea8;"> Detail</span></button>';

                        modalTable.row.add([
                            noU,
                            item.nama_alat,
                            item.lokasi,
                            item.jenis_kerusakan,
                            item.waktu,
                            statusHistory,
                            buttonDetail
                        ]).draw(false);
                        noU++;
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

    $('#modalDataTableStock').on('click', '.detail-button', function () {
        idPerbaikan = $(this).data('id_ceklis');
        cekStatus = $(this).data('status');

        if (cekStatus == "Belum") {
            createAlert(' Peringatan!', 'Pengajuan belum diperbaiki', '', 'warning', true, true, 'pageMessages');
            return;
        }

        getDataDetailPerbaikan(idPerbaikan);
    });
    function getDataDetailPerbaikan(idPerbaikan) {
        window.location = '/get-detail-perbaikan?dataId=' + idPerbaikan;
    }
});

function resetPengajuan() {
    $('#pengajuan').addClass('d-none');
    $('.d-alat').addClass('d-none');
    $('.d-detail').addClass('d-none');
    $('.d-kerusakan').addClass('d-none');
    $('.d-analisa').addClass('d-none');
    $('.d-btn').addClass('d-none');
    $('input[type=radio]').prop('checked', false);
    $('#unit').val('');
    $('#area').val('');
    $('#jenis-kerusakan').val(null).trigger('change');
    $('#analisa').val('');
    $('#target_waktu').val('');
    $('#lokasiSelect').val('');
}

function resetPengajuanTL() {
    $('.d-alat').addClass('d-none');
    $('.d-detail').addClass('d-none');
    $('.d-kerusakan').addClass('d-none');
    $('.d-analisa').addClass('d-none');
    $('.d-btn').addClass('d-none');
    $('input[type=radio]').prop('checked', false);
    $('#unit').val('');
    $('#area').val('');
    $('#jenis-kerusakan').val(null).trigger('change');
    $('#analisa').val('');
    $('#target_waktu').val('');
}

function resetPengajuanTLA() {
    $('.d-detail').addClass('d-none');
    $('.d-kerusakan').addClass('d-none');
    $('.d-analisa').addClass('d-none');
    $('.d-btn').addClass('d-none');
    $('input[type=radio]').prop('checked', false);
    $('#unit').val('');
    $('#area').val('');
    $('#jenis-kerusakan').val(null).trigger('change');
    $('#analisa').val('');
    $('#target_waktu').val('');
}

function resetPerbaikan() {
    $('.p-detail').addClass('d-none');
    $('.p-kerusakan').addClass('d-none');
    $('.p-detail-2').addClass('d-none');
    $('.p-analisa').addClass('d-none');
    $('.p-btn').addClass('d-none');
    $('#perbaiki').addClass('d-none');
    $('#date').val('');
    $('#item-list-left').empty();
    $('#item-list-center').empty();
    $('#item-list-right').empty();
    $('#komponen-list').empty();
    $('#ampere').val('');
    $('#target').val('');
    $('#mulai').val('');
    $('#jeda').val('');
    $('#selesai').val('');
    $('#penyebab-jeda').val('');
    $('input[type=checkbox]').prop('checked', false);
}
function resetPerbaikanSt() {
    $('#perbaiki').addClass('d-none');
    $('#lokasiPerbaiki').val('');
    $('#date').val('');
    $('#item-list-left').empty();
    $('#item-list-center').empty();
    $('#item-list-right').empty();
    $('#komponen-list').empty();
    $('#ampere').val('');
    $('#target').val('');
    $('#mulai').val('');
    $('#jeda').val('');
    $('#selesai').val('');
    $('#penyebab-jeda').val('');
    $('input[type=checkbox]').prop('checked', false);
}

function resetLangkahPerbaikan() {
    $('input[type=checkbox]').prop('checked', false);

    $('input[type=text], input[type=number], select, textarea').val('');

    $('.container').find('.row').remove();

    $('.item-container').each(function () {
        $(this).find('.item-row').remove();
    });
    $('#perbaiki').addClass('d-none');
}

function getDataHistoryPPTabel(baseUrlView) {
    $.ajax({
        url: '/get-data-history-pp',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            var modalTable = $('#modalDataTableStock').DataTable({
                "pageLength": 4,
                "lengthMenu": [[6, 10, 25, 50, -1], [6, 10, 25, 50, "All"]],
                "destroy": true
            });
            modalTable.clear().draw();

            noU = 1;
            response.data.forEach(function (item) {

                var statusHistory = '<span class="status-box" style="background-color: ' + item.status_color + ';">' + item.status_text + '</span>';

                buttonDetail = '<button type="button" class="btn btn-link font-24 detail-button" data-id_ceklis="' + item.id + '" data-status="' + item.status_text + '"><i class="fas fa-eye" style="color: #9b9ea8;"><span style="color: #9b9ea8;"> Detail</span></button>';

                modalTable.row.add([
                    noU,
                    item.nama_alat,
                    item.lokasi,
                    item.jenis_kerusakan,
                    item.waktu,
                    statusHistory,
                    buttonDetail
                ]).draw(false);
                noU++;
            });
        },
        error: function (response) {
            createAlert(' Gagal!', ' Terjadi kesalahan saat mengirim data ke server', '', 'danger', true, true, 'pageMessages');
        }
    });
}
