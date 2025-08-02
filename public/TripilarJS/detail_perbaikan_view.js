$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');
    const idPP = document.getElementById('idPP').getAttribute('data-id_pp');

    var idData = {
        id_history: idPP
    };

    $.ajax({
        url: '/data-history-pengajuan-perbaikan',
        type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
        data: JSON.stringify(idData),
        success: function (response) {
            console.log(response.data)
            if (response.data.id_historylp == null || response.data.id_historylp == "") {
                console.log("tes")
                $('.perbaikan').addClass('d-none')
                $('.perbaikan-id').addClass('d-none')
                $('.perbaikan-tgl').addClass('d-none')
            }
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
            $('#waktuP').text(response.data.pp_targetwaktu + " Jam");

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

            $('#idPerbaikan').text(response.data.id_historylp);
            $('#lokasiAlat').text(response.data.lokasi);
            $('#tanggalPerbaikan').text(response.data.lp_tanggal);

            if (response.data.id_historylp) {
                var tipePerbaikan = response.data.lp_tipeperbaikan.split(',');
                tipePerbaikan.forEach(function (item) {
                    const [id, status] = item.split(':');
                    const imageUrl = (status == 1) ? 'check_icon.png' : 'uncheck_icon.png';
                    $('#c' + id).attr('src', baseUrlView + 'real/img/' + imageUrl);
                });

                var tipePerbaikan = response.data.lp_tipeperbaikan.split(',');
                var teksGabung = tipePerbaikan.map(item => item.trim()).join(', ');

                $('#tipePerbaikanOption').text(teksGabung);

                var ampereValue = response.data.lp_ampere;
                $('#ampere').empty().append(
                    $('<option>', {
                        text: ampereValue,
                        selected: true
                    })
                );

                var penggantiankomponen = response.data.lp_penggantiankomponen.split(';');
                $('#komponen-nama, #komponen-ukuran, #komponen-merk, #komponen-jumlahsatuan').empty();

                penggantiankomponen.forEach(function (item) {
                    if (item.trim() === '') return;

                    var fields = item.split(',');
                    var data = {};
                    fields.forEach(function (field) {
                        var [key, value] = field.split(':');
                        if (key && value) {
                            data[key.trim()] = value.trim();
                        }
                    });

                    $('#komponen-nama').append(`
                        <select class="form-control no-arrow mb-2" disabled>
                            <option>${data.nk || '-'}</option>
                        </select>
                    `);
                    $('#komponen-ukuran').append(`
                        <select class="form-control no-arrow mb-2" disabled>
                            <option>${data.tu || '-'}</option>
                        </select>
                    `);
                    $('#komponen-merk').append(`
                        <select class="form-control no-arrow mb-2" disabled>
                            <option>${data.m || '-'}</option>
                        </select>
                    `);
                    $('#komponen-jumlahsatuan').append(`
                        <select class="form-control no-arrow mb-2" disabled>
                            <option>${(data.j || '0') + ' ' + (data.s || '')}</option>
                        </select>
                    `);
                });


                var suara = response.data.lp_suara.split(',');
                var selectedItems = [];
                suara.forEach(function (item) {
                    item = item.trim();
                    const [id, status] = item.split(':');

                    if (status == '1') {
                        if (id === 'sr1') selectedItems.push('Kasar');
                        else if (id === 'sr2') selectedItems.push('Halus');
                    }
                });
                $('#suaraOutput').text(selectedItems.join(', '));


                var bautPengikat = response.data.lp_bautpengikat.split(',');
                var selectedBaut = [];
                bautPengikat.forEach(function (item) {
                    item = item.trim();
                    const [id, status] = item.split(':');

                    if (status == '1') {
                        if (id === 'bp1') selectedBaut.push('Komplit');
                        else if (id === 'bp2') selectedBaut.push('Kurang');
                    }
                });
                $('#bautOutput').text(selectedBaut.join(', '));


                $('#target').val(response.data.lp_target + " Hari");
                $('#mulai').val(response.data.lp_mulai);
                $('#jeda').val(response.data.lp_jeda + " Hari");
                $('#selesai').val(response.data.lp_selesai);
                $('#penyebab-jeda').val(response.data.lp_penyebabjeda);
            }
        },
        error: function (response) {
            createAlert(' Error!', response.message, '', 'danger', true, true, 'pageMessages');
        }
    });
});
