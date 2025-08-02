<?php include ('templates/header.php'); ?>
<?php include ('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/detail_boiler.css">

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="col-md12 card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold card-title">Detail Formulir Laporan Operasional Mesin</h4>
                <a href="/TA/mOpeMes" class="tombol-back text-asli btn-sm btn-icon-split">
                    <span class="icon">
                        <i class="fas fa-arrow-alt-circle-left"></i>
                    </span>
                </a>
            </div>
            <p class="mt-2 mb=0" id="detail-mesin-info">Boiler No. Laporan <?= $id_boiler ?> - <?= $tanggal_operasi ?></p>
        </div>
        <div class="card-body">
        <table class="table table-bordered" id="detail-table">
            <thead>
                <tr>
                    <th colspan="2" rowspan="2">ITEM</th>
                    <th colspan="3">Shift</th>
                    <th rowspan="2">Total</th>
                </tr>
                <tr>
                    <th>1</th>
                    <th>2</th>
                    <th>3</th>
                </tr>
            </thead>
            <tbody>
                <!-- Bahan Bakar -->
                <tr>
                    <td colspan="2">Bahan Bakar (kg)</td>
                    <td id="bahan-bakar-shift1"><?= $data['shift_1']['bo_bahanbakar'] ?? '-' ?></td>
                    <td id="bahan-bakar-shift2"><?= $data['shift_2']['bo_bahanbakar'] ?? '-' ?></td>
                    <td id="bahan-bakar-shift3"><?= $data['shift_3']['bo_bahanbakar'] ?? '-' ?></td>
                    <td id="bahan-bakar-total"><?= $total_bahanbakar ?></td>
                </tr>
                <!-- Bottom Ash -->
                <tr>
                    <td colspan="2">Bottom Ash (kg)</td>
                    <td id="bottom-ash-shift1"><?= $data['shift_1']['bo_bottomash'] ?? '-' ?></td>
                    <td id="bottom-ash-shift2"><?= $data['shift_2']['bo_bottomash'] ?? '-' ?></td>
                    <td id="bottom-ash-shift3"><?= $data['shift_3']['bo_bottomash'] ?? '-' ?></td>
                    <td id="bottom-ash-total"><?= $total_bottomash ?></td>
                </tr>
                <!-- % Bottom Ash/Bahan Bakar -->
                <tr>
                    <td colspan="2">% Bottom Ash/Bahan Bakar</td>
                    <td id="bottom-ash-percent-shift1"><?= $data['shift_1']['bo_bottomashpercent'] ?? '-' ?></td>
                    <td id="bottom-ash-percent-shift2"><?= $data['shift_2']['bo_bottomashpercent'] ?? '-' ?></td>
                    <td id="bottom-ash-percent-shift3"><?= $data['shift_3']['bo_bottomashpercent'] ?? '-' ?></td>
                    <td id="bottom-ash-percent-total"><?= $total_bottomashpercent ?></td>
                </tr>
                <!-- Flow Meter -->
                <tr>
                    <td rowspan="3">Flow Meter (M<sup>2</sup>)</td>
                    <td>Awal</td>
                    <td><?= $data['shift_1']['bo_flowmeter']['awal'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_flowmeter']['awal'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_flowmeter']['awal'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Akhir</td>
                    <td><?= $data['shift_1']['bo_flowmeter']['akhir'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_flowmeter']['akhir'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_flowmeter']['akhir'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Jumlah</td>
                    <td><?= $data['shift_1']['bo_flowmeter']['jumlah'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_flowmeter']['jumlah'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_flowmeter']['jumlah'] ?? '-' ?></td>
                    <td><?= $total_flowmeter ?></td>
                </tr>
                <!-- Steam -->
                <tr>
                    <td colspan="2">Steam (kg/M<sup>2</sup>)</td>
                    <td id="steam-shift1"><?= $data['shift_1']['bo_steam'] ?? '-' ?></td>
                    <td id="steam-shift2"><?= $data['shift_2']['bo_steam'] ?? '-' ?></td>
                    <td id="steam-shift3"><?= $data['shift_3']['bo_steam'] ?? '-' ?></td>
                    <td id="steam-total"><?= $total_steam ?></td>
                </tr>
                <!-- Chain Grate -->
                <tr>
                    <td colspan="2">Putaran Chain Grate (rpm)</td>
                    <td id="chain-grate-shift1"><?= $data['shift_1']['bo_chaingrate'] ?? '-' ?></td>
                    <td id="chain-grate-shift2"><?= $data['shift_2']['bo_chaingrate'] ?? '-' ?></td>
                    <td id="chain-grate-shift3"><?= $data['shift_3']['bo_chaingrate'] ?? '-' ?></td>
                </tr>
                <!-- Tekanan -->
                <tr>
                    <td rowspan="3">Tekanan (bar)</td>
                    <td>Boiler</td>
                    <td><?= $data['shift_1']['bo_tekanan']['boiler'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_tekanan']['boiler'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_tekanan']['boiler'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Steam Header</td>
                    <td><?= $data['shift_1']['bo_tekanan']['steam_header'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_tekanan']['steam_header'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_tekanan']['steam_header'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Autoclave</td>
                    <td><?= $data['shift_1']['bo_tekanan']['autoclave'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_tekanan']['autoclave'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_tekanan']['autoclave'] ?? '-' ?></td>
                </tr>
                <!-- Suhu Feed Water -->
                <tr>
                    <td rowspan="3">Suhu Feed Water (°C)</td>
                    <td>Output</td>
                    <td><?= $data['shift_1']['bo_feedwater']['output'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_feedwater']['output'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_feedwater']['output'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Input</td>
                    <td><?= $data['shift_1']['bo_feedwater']['input'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_feedwater']['input'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_feedwater']['input'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Delta T</td>
                    <td><?= $data['shift_1']['bo_feedwater']['delta_T'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_feedwater']['delta_T'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_feedwater']['delta_T'] ?? '-' ?></td>
                </tr>
                <!-- Frekuensi -->
                <tr>
                    <td rowspan="2">Frekuensi (Hz)</td>
                    <td>FD</td>
                    <td><?= $data['shift_1']['bo_frekuensi']['FD'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_frekuensi']['FD'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_frekuensi']['FD'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>ID</td>
                    <td><?= $data['shift_1']['bo_frekuensi']['ID'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_frekuensi']['ID'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_frekuensi']['ID'] ?? '-' ?></td>
                </tr>

                <!-- Setelan Boiler -->
                <tr>
                    <td rowspan="2">Setelan Boiler</td>
                    <td>Hidup</td>
                    <td><?= $data['shift_1']['bo_setelanboiler']['hidup'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_setelanboiler']['hidup'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_setelanboiler']['hidup'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Mati</td>
                    <td><?= $data['shift_1']['bo_setelanboiler']['mati'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_setelanboiler']['mati'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_setelanboiler']['mati'] ?? '-' ?></td>
                </tr>
                <!-- Blowdown -->
                <tr>
                    <td colspan="2">Blowdown (kali/detik)</td>
                    <td id="blowdown-shift1"><?= $data['shift_1']['bo_blowdown'] ?? '-' ?></td>
                    <td id="blowdown-shift2"><?= $data['shift_2']['bo_blowdown'] ?? '-' ?></td>
                    <td id="blowdown-shift3"><?= $data['shift_3']['bo_blowdown'] ?? '-' ?></td>
                    <td id="blowdown-total"><?= $total_blowdown ?></td>
                </tr>
                <!-- Boiler Stop -->
                <tr>
                    <td colspan="2">Boiler Stop (menit)</td>
                    <td id="boiler-stop-shift1"><?= $data['shift_1']['bo_boilerstop'] ?? '-' ?></td>
                    <td id="boiler-stop-shift2"><?= $data['shift_2']['bo_boilerstop'] ?? '-' ?></td>
                    <td id="boiler-stop-shift3"><?= $data['shift_3']['bo_boilerstop'] ?? '-' ?></td>
                    <td id="boiler-stop-total"><?= $total_boilerstop ?></td>
                </tr>
                <!-- Softener -->
                <tr>
                    <td colspan="2">Softener (ppm)</td>
                    <td id="softener-shift1"><?= $data['shift_1']['bo_softener'] ?? '-' ?></td>
                    <td id="softener-shift2"><?= $data['shift_2']['bo_softener'] ?? '-' ?></td>
                    <td id="softener-shift3"><?= $data['shift_3']['bo_softener'] ?? '-' ?></td>
                </tr>
                <!-- Air Boiler -->
                <tr>
                    <td colspan="2">Air Boiler (pH)</td>
                    <td id="air-boiler-shift1"><?= $data['shift_1']['bo_airboiler'] ?? '-' ?></td>
                    <td id="air-boiler-shift2"><?= $data['shift_2']['bo_airboiler'] ?? '-' ?></td>
                    <td id="air-boiler-shift3"><?= $data['shift_3']['bo_airboiler'] ?? '-' ?></td>
                </tr>
                <!-- Pemakaian -->
                <tr>
                    <td rowspan="3">Pemakaian</td>
                    <td>SCT I</td>
                    <td><?= $data['shift_1']['bo_pemakaian']['SCT_I'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_pemakaian']['SCT_I'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_pemakaian']['SCT_I'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>BWT II</td>
                    <td><?= $data['shift_1']['bo_pemakaian']['BWT_II'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_pemakaian']['BWT_II'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_pemakaian']['BWT_II'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Garam</td>
                    <td><?= $data['shift_1']['bo_pemakaian']['garam'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_pemakaian']['garam'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_pemakaian']['garam'] ?? '-' ?></td>
                </tr>

                <!-- Persediaan -->
                <tr>
                    <td rowspan="4">Persediaan</td>
                    <td>SCT I</td>
                    <td><?= $data['shift_1']['bo_persediaan']['SCT_I'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_persediaan']['SCT_I'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_persediaan']['SCT_I'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>BWT II</td>
                    <td><?= $data['shift_1']['bo_persediaan']['BWT_II'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_persediaan']['BWT_II'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_persediaan']['BWT_II'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Garam</td>
                    <td><?= $data['shift_1']['bo_persediaan']['garam'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_persediaan']['garam'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_persediaan']['garam'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>Bahan Bakar</td>
                    <td><?= $data['shift_1']['bo_persediaan']['bahan_bakar'] ?? '-' ?></td>
                    <td><?= $data['shift_2']['bo_persediaan']['bahan_bakar'] ?? '-' ?></td>
                    <td><?= $data['shift_3']['bo_persediaan']['bahan_bakar'] ?? '-' ?></td>
                </tr>
                <!-- Hour Meter -->
                <tr>
                    <td colspan="2">Hour Meter (Awal)</td>
                    <td id="hour-meter-awal-shift1"><?= $data['shift_1']['bo_hourmeter']['awal'] ?? '-' ?></td>
                    <td id="hour-meter-awal-shift2"><?= $data['shift_2']['bo_hourmeter']['awal'] ?? '-' ?></td>
                    <td id="hour-meter-awal-shift3"><?= $data['shift_3']['bo_hourmeter']['awal'] ?? '-' ?></td>
                    <td id="hour-meter-awal-total"><?= $total_hourmeter_awal ?></td>
                </tr>
                <tr>
                    <td colspan="2">Hour Meter (Akhir)</td>
                    <td id="hour-meter-akhir-shift1"><?= $data['shift_1']['bo_hourmeter']['akhir'] ?? '-' ?></td>
                    <td id="hour-meter-akhir-shift2"><?= $data['shift_2']['bo_hourmeter']['akhir'] ?? '-' ?></td>
                    <td id="hour-meter-akhir-shift3"><?= $data['shift_3']['bo_hourmeter']['akhir'] ?? '-' ?></td>
                    <td id="hour-meter-akhir-total"><?= $total_hourmeter_akhir ?></td>
                </tr>
            </tbody>
        </table>

        <h4>Permasalahan</h4>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Shift 1</p>
                        <p class="detail-value"><?= $data['shift_1']['bo_lapmasalah'] ?? '-' ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Shift 2</p>
                        <p class="detail-value"><?= $data['shift_2']['bo_lapmasalah'] ?? '-' ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Shift 3</p>
                        <p class="detail-value"><?= $data['shift_3']['bo_lapmasalah'] ?? '-' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap core JavaScript-->
<script src="<?= base_url() ?>/real/vendor/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>/real/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url() ?>/real/vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url() ?>/real/js/sb-admin-2.min.js"></script>

<!-- Page level plugins -->
<script src="<?= base_url() ?>/real/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>/real/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<!-- Page level custom scripts -->
<script src="<?= base_url() ?>/real/js/demo/datatables-demo.js"></script>
<script src="<?= base_url() ?>real/vendor/sweet/sweet2.js"></script>

<!-- Custom script untuk detail pemermesin -->
<script src="<?= base_url() ?>TripilarJs/detail_boiler_view.js"></script>

<script>
	function toggleClasses() {
		var iaElements = document.querySelectorAll('.UT');
		iaElements.forEach(function(element) {
			element.classList.toggle('active');
		});

		var isElements = document.querySelectorAll('.ME');
		isElements.forEach(function(element) {
			element.classList.toggle('show');
		});

		var iaElements = document.querySelectorAll('.MEPB');
		iaElements.forEach(function(element) {
			element.classList.toggle('active');
		});
	}

	document.addEventListener('DOMContentLoaded', function() {
		toggleClasses();
	});
</script>

</body>
</html>
