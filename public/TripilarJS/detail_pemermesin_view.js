$(document).ready(function () {
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');
    const jenis = urlParams.get('jenis');

    if (id && jenis) {
        loadDetailPemermesin(id, jenis);
    }

    function loadDetailPemermesin(id, jenis) {
        $.ajax({
            url: `/get-detail-pemermesin?id=${id}&jenis=${jenis}`,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    const data = response.data;

                    $('#detail-mesin-info').html(`
                        ${jenis === 'kompresor' ? 'Kompresor' : 'Pengering'} No. Laporan <strong>${data.id}</strong>
                    `);

                    if (jenis === 'kompresor') {
                        $('#detail-kompresor').removeClass('d-none');
                        $('#komp-pengukurwaktu').text(data.komp_pengukurwaktu);

                        const bersihkan = JSON.parse(data.komp_bersihkan)[0];
                        $('#komp-bersihkan').html(`
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${bersihkan.FU == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${bersihkan.C == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${bersihkan.FD == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${bersihkan.U == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                        `);

                        const tambah = JSON.parse(data.komp_tambah);
                        $('#komp-tambah').html(`
                            <td style="text-align: center";><img src="http://localhost:8080/real/img/${tambah.Gr == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center";>${tambah.Oli}</td>
                        `);

                        const cek = JSON.parse(data.komp_cek)[0];
                        $('#komp-cek').html(`
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${cek.B == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${cek.E == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${cek.P == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                        `);

                        const ganti = JSON.parse(data.komp_ganti)[0];
                        $('#komp-ganti').html(`
                            <td style="text-align: center";><img src="http://localhost:8080/real/img/${ganti.FU == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center";><img src="http://localhost:8080/real/img/${ganti.FO == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center";><img src="http://localhost:8080/real/img/${ganti.FS == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center";><img src="http://localhost:8080/real/img/${ganti.SG == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${ganti.O == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${ganti.B == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                        `);

                        $('#komp-ukur').text(data.komp_ukur);
                        $('#komp-lokasi').text(data.nama_lokasi);
                        $('#komp-tanggalpemeriksaan').text(data.komp_tanggalpemeriksaan);
                        $('#komp-pemeriksa').text(data.nama_user);
                    } else if (jenis === 'pengering') {
                        $('#detail-pengering').removeClass('d-none');

                        const bersihkan = JSON.parse(data.penge_bersihkan)[0];
                        $('#penge-bersihkan').html(`
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${bersihkan.Cd == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${bersihkan.Ev == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${bersihkan.U == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                        `);

                        const cek = JSON.parse(data.penge_cek)[0];
                        $('#penge-cek').html(`
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${cek.AD == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${cek.TS == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${cek.DP == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                            <td style="text-align: center;"><img src="http://localhost:8080/real/img/${cek.E == 1 ? 'check_icon.png' : 'uncheck_icon.png'}" width="20"></td>
                        `);

                        const ukur = JSON.parse(data.penge_ukur);
                        $('#penge-ukur').html(`
                            <td style="text-align: center;">${ukur.I || '-'}</td>
                            <td style="text-align: center;">${ukur.Cp || '-'}</td>
                            <td style="text-align: center;">${ukur.nF || '-'}</td>
                            <td style="text-align: center;">${ukur.P || '-'}</td>
                        `);

                        $('#penge-freon').text(data.penge_freon);
                        $('#penge-ganticp').text(data.penge_ganticp);
                        $('#penge-lokasi').text(data.nama_lokasi);
                        $('#penge-tanggalpemeriksaan').text(data.penge_tanggalpemeriksaan);
                        $('#penge-pemeriksa').text(data.nama_user);
                    }
                } else {
                    alert(response.message || 'Gagal memuat detail laporan');
                }
            },
            error: function (xhr, status, error) {
                console.error('Terjadi kesalahan:', error);
                console.log('Response error:', xhr.responseText);
                alert('Terjadi kesalahan saat memuat detail laporan. Silakan cek console untuk detailnya.');
            }
        });
    }
});