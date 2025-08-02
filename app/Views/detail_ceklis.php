<?php include ('templates/header.php'); ?>
<?php include ('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/detail_ceklis.css">

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="card-title mb-0 mr-2">Detail Formulir Pengecekan Unit</h5>
                    <h5 class="card-title mb-0 mr-2">Laporan No. <?= $id_hu; ?></h5>
                </div>
                <div class="col-md-3">
                    <a href="/TA/oKed" class="tombol-back text-asli btn-sm btn-icon-split">
                        <span class="icon">
                            <i class="fas fa-arrow-alt-circle-left"></i>
                        </span>
                     </a>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="detail-itemup">
                        <p class="detail-label">Nama Kendaraan</p>
                        <p class="detail-value"><?= $detail_kendaraan['nama_kendaraan']; ?></p>
                    </div>
                    <div class="detail-item">
                        <p class="detail-label">Nomor Kendaraan</p>
                        <p class="detail-value"><?= $detail_kendaraan['id_kendaraan']; ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-itemup">
                        <p class="detail-label">Kapasitas Kendaraan</p>
                        <p class="detail-value"><?= $detail_kendaraan['kapasitas_kendaraan']; ?> Ton</p>
                    </div>
                    <div class="detail-item">
                        <p class="detail-label">Waktu Pembuatan Laporan</p>
                        <p class="detail-value"><?= $waktu; ?></p>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <?php $counter = 0; ?>
                <?php foreach ($daftar_ceklis as $cek): ?>
                    <?php if ($counter % $jumlah == 0 && $counter > 0): ?>
                    </div>
                    <div class="row">
                    <?php endif; ?>
                    <div class="col-md-4">
                        <img id="<?= $cek['id']; ?>" src="" class="gambar-logo" />
                        <p style="display: inline-block;"><?= $cek['cek_nama']; ?></p>
                    </div>
                    <?php $counter++; ?>
                <?php endforeach; ?>
            </div>
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="detail-item">
                        <p class="detail-label">Total Jam</p>
                        <p class="detail-value" id="total_jam">Jam</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-item">
                        <p class="detail-label">Jam/Hari</p>
                        <p class="detail-value" id="jam_hari">Jam</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>


<div id="baseUrl" data-baseurl="<?= base_url() ?>"></div>
<div id="idHu" data-id_hu="<?= $id_hu; ?>"></div>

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

<script src="<?= base_url() ?>TripilarJs/detail_ceklis_view.js"></script>

<script>
    function toggleClasses() {
        var iaElements = document.querySelectorAll('.AD');
        iaElements.forEach(function (element) {
            element.classList.toggle('active');
        });

        var isElements = document.querySelectorAll('.ADS');
        isElements.forEach(function (element) {
            element.classList.toggle('show');
        });

        var iaElements = document.querySelectorAll('.ADSM');
        iaElements.forEach(function (element) {
            element.classList.toggle('active');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleClasses();
    });
</script>

</body>

</html>