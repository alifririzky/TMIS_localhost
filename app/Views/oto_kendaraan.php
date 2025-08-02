<?php include ('templates/header.php'); ?>
<?php include ('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/table.css">
<link rel="stylesheet" href="<?= base_url() ?>/real/css/toastalert.css">

<!-- Begin Page Content -->
<div class="container-fluid">

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h1 class="text-judul mb-0 mr-2">Laporan Pengecekan Unit</h1>
            </div>
            <div class="col-md-6 d-flex justify-content-end align-items-center">
                <div class="export-combined mr-3">
                    <a class="tambah text-asli btn-sm btn-icon-split" id="btn-export" title="Export File Laporan">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-file-export"></i>
                        </span>
                    </a>
                    <input type="date" class="form-control date-exporter" id="dateExport" name="dateTo" title="Pilih Waktu">
                </div>

                <a class="tambah text-asli btn-sm btn-icon-split" id="btn-riwayatoto" data-toggle="modal"
                    data-target="#pilihItem" style="background-color: #436054; cursor: pointer;" 
                    title="Lihat Riwayat Laporan">
                    <span class="icon" style="color: #fff;">
                        <i class="fas fa-history"></i>
                    </span>
                    <span class="text">Riwayat</span>
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-custom" id="dataTable" width="100%" cellspacing="0">
                <thead class="text-center head-tefont">
                    <tr>
                        <th>No</th>
                        <th>Nama Kendaraan</th>
                        <th>Kapasitas Kendaraan</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="body-tefont">
                </tbody>
            </table>
        </div>
    </div>
</div>



</div>
<!-- /.container-fluid -->


</div>
<!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="<?= base_url() ?>#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-log">
            <div class="modal-header">
                <h5 class="modal-title ti-log text-out1" id="exampleModalLabel">Konfirmasi</h5>
            </div>
            <div class="modal-body bo-log text-out">
                Apakah anda yakin untuk keluar?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-log" data-dismiss="modal">Batal</button>
                <a class="btn btn-out btn-log" href="/logout-user">Keluar</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pilihItem" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-gray-800" id="exampleModalLabel">Riwayat Laporan Pengecekan</h5>
            </div>
            <div class="modal-body">
                <form id="filterForm" style="margin-top: -10px;">
                    <div class="row mb-1 align-items-end">

                        <div class="col-md-3">
                            <label for="dateFrom">Dari</label>
                            <input type="date" class="form-control date-dari" id="dateFrom" name="dateFrom">
                        </div>

                        <div class="col-md-3">
                            <label for="dateTo">Ke</label>
                            <div class="input-group">
                                <input type="date" class="form-control date-ke" id="dateTo" name="dateTo">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-primary" id="btn-cek-data">
                                Periksa
                            </button>
                        </div>
                        <div class="col-md-3">
                            <label for="kendaraanSelect">Pilih Kendaraan</label>
                            <select class="form-control kendaraan-select" id="kendaraanSelect" name="kendaraan">
                                <?php foreach ($kendaraan as $item): ?>
                                    <option value="<?= $item['id_kendaraan'] ?>"><?= $item['nama_kendaraan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-primary" id="btn-cek-id">
                                Periksa
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm" id="modalDataTableStock" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kendaraan</th>
                                <th>Id Ceklis</th>
                                <th>Waktu</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="modal-tabel">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button id="btn-batal" type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bs-example-modal-lg" id="bd-example-modal-lg" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="text-asli modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="KendaraanCeklis"></h4>
            </div>
            <div class="modal-body">
                <form id="editItemForm">
                    <div class="row">
                        <?php $jumlah = ceil(count($daftar_ceklis) / 3); ?>
                        <?php for ($i = 0; $i < $jumlah; $i++): ?>
                            <div class="col-md-4">
                                <?php foreach (array_slice($daftar_ceklis, $i * $jumlah, $jumlah) as $cek): ?>
                                    <div class="form-check d-flex justify-content-start mb-4">
                                        <input class="form-check-input ceklis" type="checkbox" value="<?= $cek['id'] ?>"
                                            id="<?= $cek['id'] ?>" />
                                        <label class="form-check-label" for="<?= $cek['id'] ?>">
                                            <?= $cek['cek_nama'] ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endfor; ?>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Total Jam</label>
                                <input type="number" class="form-control" id="totalJam">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Jam/Hari</label>
                                <input type="number" class="form-control" id="jamHari">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-asli" id="btn-batal-ceklis"
                    data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-info text-asli" id="btn-save-ceklis">Simpan Laporan</button>
            </div>
        </div>
    </div>
</div>



<div id="baseUrl" data-baseurl="<?= base_url() ?>"></div>
<div id="pageMessages"></div>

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

<script src="<?= base_url() ?>TripilarJs/oto_kendaraan_view.js"></script>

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