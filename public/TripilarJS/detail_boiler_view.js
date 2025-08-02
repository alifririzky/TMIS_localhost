$(document).ready(function () {

    console.log("Halaman detail boiler dimuat.");

    const pathSegments = window.location.pathname.split("/");

    const idBoiler = pathSegments[2];
    const tanggalOperasi = pathSegments[3];

    console.log("ID Boiler:", idBoiler, "Tanggal Operasi:", tanggalOperasi);

    loadDetailBoiler(idBoiler, tanggalOperasi);

    function loadDetailBoiler(idBoiler, tanggalOperasi) {
        $.ajax({
            url: `/get-detail-boiler/${idBoiler}/${tanggalOperasi}`,
            type: 'GET',
            dataType: 'text',
            success: function (response) {
                console.log("Respon dari server:", response);
                if (response.success) {
                    displayData(response.data);
                } else {
                    console.error("AJAX Error:", status, error);
                    alert(response.message);
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", status, error);
                console.error("Response Text:", xhr.responseText);
                console.error('Terjadi kesalahan:', error);
                alert('Terjadi kesalahan saat memuat data detail boiler.');
            }
        });
    }

    

    function displayData(data) {
        console.log("Data yang diterima di JavaScript:", data);

        console.log("Flowmeter Shift 1:", data.shift_1.bo_flowmeter);
        console.log("Flowmeter Shift 2:", data.shift_2.bo_flowmeter);
        console.log("Flowmeter Shift 3:", data.shift_3.bo_flowmeter);


        function parseJsonValue(obj, key) {
            if (!obj || typeof obj !== 'object') return 0;
            return parseFloat(obj[key]) || 0;
        }
        
    
        function calculateTotal(...values) {
            return values.reduce((acc, val) => acc + (parseFloat(val) || 0), 0);
        }

        $('#bahan-bakar-shift1').text(data.shift_1.bo_bahanbakar || '-');
        $('#bahan-bakar-shift2').text(data.shift_2.bo_bahanbakar || '-');
        $('#bahan-bakar-shift3').text(data.shift_3.bo_bahanbakar || '-');
        $('#bahan-bakar-total').text(calculateTotal(data.shift_1.bo_bahanbakar, data.shift_2.bo_bahanbakar, data.shift_3.bo_bahanbakar));

        $('#bottom-ash-shift1').text(data.shift_1.bo_bottomash || '-');
        $('#bottom-ash-shift2').text(data.shift_2.bo_bottomash || '-');
        $('#bottom-ash-shift3').text(data.shift_3.bo_bottomash || '-');
        $('#bottom-ash-total').text(calculateTotal(data.shift_1.bo_bottomash, data.shift_2.bo_bottomash, data.shift_3.bo_bottomash));

        $('#bottom-ash-percent-total').text(
            calculateTotal(data.shift_1.bo_bottomashpercent, data.shift_2.bo_bottomashpercent, data.shift_3.bo_bottomashpercent)
        );

        $('#flow-meter-total').text(
            calculateTotal(
                parseJsonValue(data.shift_1.bo_flowmeter, 'jumlah'),
                parseJsonValue(data.shift_2.bo_flowmeter, 'jumlah'),
                parseJsonValue(data.shift_3.bo_flowmeter, 'jumlah')
            )
        );

        $('#steam-total').text(
            calculateTotal(data.shift_1.bo_steam, data.shift_2.bo_steam, data.shift_3.bo_steam)
        );

        $('#chain-grate-shift1').text(data.shift_1.bo_chaingrate || '-');
        $('#chain-grate-shift2').text(data.shift_2.bo_chaingrate || '-');
        $('#chain-grate-shift3').text(data.shift_3.bo_chaingrate || '-');

        $('#tekanan-shift1').text(data.shift_1.bo_tekanan || '-');
        $('#tekanan-shift2').text(data.shift_2.bo_tekanan || '-');
        $('#tekanan-shift3').text(data.shift_3.bo_tekanan || '-');

        $('#feed-water-shift1').text(data.shift_1.bo_feedwater || '-');
        $('#feed-water-shift2').text(data.shift_2.bo_feedwater || '-');
        $('#feed-water-shift3').text(data.shift_3.bo_feedwater || '-');

        $('#frekuensi-shift1').text(data.shift_1.bo_frekuensi || '-');
        $('#frekuensi-shift2').text(data.shift_2.bo_frekuensi || '-');
        $('#frekuensi-shift3').text(data.shift_3.bo_frekuensi || '-');

        $('#setelan-boiler-shift1').text(data.shift_1.bo_setelanboiler || '-');
        $('#setelan-boiler-shift2').text(data.shift_2.bo_setelanboiler || '-');
        $('#setelan-boiler-shift3').text(data.shift_3.bo_setelanboiler || '-');

        $('#blowdown-total').text(
            calculateTotal(data.shift_1.bo_blowdown, data.shift_2.bo_blowdown, data.shift_3.bo_blowdown)
        );

        $('#boiler-stop-total').text(
            calculateTotal(data.shift_1.bo_boilerstop, data.shift_2.bo_boilerstop, data.shift_3.bo_boilerstop)
        );

        $('#softener-shift1').text(data.shift_1.bo_softener || '-');
        $('#softener-shift2').text(data.shift_2.bo_softener || '-');
        $('#softener-shift3').text(data.shift_3.bo_softener || '-');

        $('#air-boiler-shift1').text(data.shift_1.bo_airboiler || '-');
        $('#air-boiler-shift2').text(data.shift_2.bo_airboiler || '-');
        $('#air-boiler-shift3').text(data.shift_3.bo_airboiler || '-');

        $('#pemakaian-shift1').text(data.shift_1.bo_pemakaian || '-');
        $('#pemakaian-shift2').text(data.shift_2.bo_pemakaian || '-');
        $('#pemakaian-shift3').text(data.shift_3.bo_pemakaian || '-');

        $('#persediaan-shift1').text(data.shift_1.bo_persediaan || '-');
        $('#persediaan-shift2').text(data.shift_2.bo_persediaan || '-');
        $('#persediaan-shift3').text(data.shift_3.bo_persediaan || '-');

        $('#hour-meter-awal-total').text(
            calculateTotal(
                parseJsonValue(data.shift_1.bo_hourmeter, 'awal'),
                parseJsonValue(data.shift_2.bo_hourmeter, 'awal'),
                parseJsonValue(data.shift_3.bo_hourmeter, 'awal')
            )
        );

        $('#hour-meter-akhir-total').text(
            calculateTotal(
                parseJsonValue(data.shift_1.bo_hourmeter, 'akhir'),
                parseJsonValue(data.shift_2.bo_hourmeter, 'akhir'),
                parseJsonValue(data.shift_3.bo_hourmeter, 'akhir')
            )
        );

        $('#permasalahan-shift1').text(data.shift_1.bo_lapmasalah || '-');
        $('#permasalahan-shift2').text(data.shift_2.bo_lapmasalah || '-');
        $('#permasalahan-shift3').text(data.shift_3.bo_lapmasalah || '-');
    }

    function calculateTotal(val1, val2, val3) {
        const total = (parseFloat(val1) || 0) + (parseFloat(val2) || 0) + (parseFloat(val3) || 0);
        return isNaN(total) ? '-' : total;
    }
});