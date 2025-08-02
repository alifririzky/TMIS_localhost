$(document).ready(function () {
    const idRiwayat = new URLSearchParams(window.location.search).get('id');

    if (idRiwayat) {
        loadDetailRiwayat(idRiwayat);
    }

    function loadDetailRiwayat(id) {
        $.ajax({
            url: `/get-detail-riwayat?id=${id}`,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                console.log('Respons dari server:', response);
                if (response.success) {
                    const data = response.data;

                    $('#detail-perangkat-info').html(`
                        ${data.cekba_pilihanperangkat} No. Laporan <strong>${data.id}</strong>
                    `);

                    const itemList = $('#detail-item-list');
                    itemList.empty();
                    data.cekba_item.forEach((item, index) => {
                        const kondisiB = item.kondisiB ? 'check_icon.png' : 'uncheck_icon.png';
                        const kondisiC = item.kondisiC ? 'check_icon.png' : 'uncheck_icon.png';
                        const kondisiK = item.kondisiK ? 'check_icon.png' : 'uncheck_icon.png';
    
                        const row = `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${item.namaItem}</td>
                                <td><img src="http://localhost:8080/real/img/${kondisiB}" class="check-icon"></td>
                                <td><img src="http://localhost:8080/real/img/${kondisiC}" class="check-icon"></td>
                                <td><img src="http://localhost:8080/real/img/${kondisiK}" class="check-icon"></td>
                            </tr>
                        `;
                        itemList.append(row);
                    });

                    $('#detail-checker').text(data.cekba_checker);
                    $('#detail-koordinator').text(data.cekba_koordinator);
                    $('#detail-keterangan').text(data.cekba_keterangan);
                } else {
                    console.error('Pesan error dari server:', response.message);
                    alert('Gagal memuat detail riwayat');
                }
            },
            error: function (xhr, status, error) {
                console.error('Terjadi kesalahan:', error);
                console.log('Respons error dari server:', xhr.responseText);
                alert('Terjadi kesalahan saat memuat detail riwayat');
            }
        });
    }
});