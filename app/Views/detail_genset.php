<?php include ('templates/header.php'); ?>
<?php include ('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/detail_genset.css">

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="col-md-12 card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold card-title">Detail Formulir Laporan Operasional Mesin</h4>
                <a href="/TA/mOpeMes" class="tombol-back text-asli btn-sm btn-icon-split">
                    <span class="icon">
                        <i class="fas fa-arrow-alt-circle-left"></i>
                    </span>
                </a>
            </div>
            <p class="mt-2 mb-0" id="detail-mesin-info">Genset No. Laporan <?= $id_genset ?></p>
        </div>
        <div class="card-body">
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="detail-item">
                        <p class="detail-label">Operasi</p>
                        <p class="detail-value"><?= $operasi ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-item">
                        <p class="detail-label">Jam</p>
                        <p class="detail-value"><?= $jam ?></p>
                    </div>
                </div>
            </div>

            <table class="table table-bordered mt-4" id="detail-table">
                <thead>
                    <tr>
                        <th colspan="2">Pengukur Waktu</th>
                        <th colspan="3">Tegangan (V)</th>
                        <th rowspan="2">RPM</th>
                        <th rowspan="2">Frekuensi (Hz)</th>
                    </tr>
                    <tr>
                        <th>Awal</th>
                        <th>Akhir</th>
                        <th>R</th>
                        <th>S</th>
                        <th>T</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= $pengukur_waktu['awal'] ?? 'N/A' ?></td>
                        <td><?= $pengukur_waktu['akhir'] ?? 'N/A' ?></td>
                        <td><?= $tegangan['R'] ?? 'N/A' ?></td>
                        <td><?= $tegangan['S'] ?? 'N/A' ?></td>
                        <td><?= $tegangan['T'] ?? 'N/A' ?></td>
                        <td><?= $rpm ?></td>
                        <td><?= $frekuensi ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Lokasi</p>
                        <p class="detail-value"><?= $nama_lokasi ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Tanggal</p>
                        <p class="detail-value"><?= $tanggal_operasi ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Pemeriksa</p>
                        <p class="detail-value"><?= $nama_pemeriksa ?></p>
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
<script src="<?= base_url() ?>TripilarJs/detail_genset_view.js"></script>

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
