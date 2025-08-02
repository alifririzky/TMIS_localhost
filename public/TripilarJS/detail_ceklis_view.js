$(document).ready(function () {
    const baseUrlView = document.getElementById('baseUrl').getAttribute('data-baseurl');
    const idHu = document.getElementById('idHu').getAttribute('data-id_hu');

    $.ajax({
        url: '/data-detail-ceklis-view',
        type: 'POST',
        dataType: 'json',
        contentType: 'application/json',
        data: JSON.stringify({ id_hu: idHu }),
        success: function (response) {
            const ceklisString = response.data.ceklis.replace(/^"|"$/g, '');

            const ceklisArray = ceklisString.split(',');

            $('#total_jam').text(response.data.total_jam);
            $('#jam_hari').text(response.data.jam_hari);

            ceklisArray.forEach(function (item) {
                const [id, status] = item.split(':');

                const imageUrl = (status == 1) ? 'check_icon.png' : 'uncheck_icon.png';
                $('#' + id).attr('src', baseUrlView + 'real/img/' + imageUrl);
            });
        },
        error: function (response) {
            Toast.fire({
                icon: 'error',
                title: "Terjadi kesalahan saat mengirim data."
            }).then(() => {
                $('#btn-save-edit').prop('disabled', false);
            });
        }
    });
});
