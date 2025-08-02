<?php include('templates/header.php'); ?>
<?php include('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/table.css">
<link rel="stylesheet" href="<?= base_url() ?>/real/css/toastalert.css">

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h1 class="text-judul mb-0 mr-2">Pemeliharaan Alat Mesin Bulanan</h1>
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-end align-items-center">
                        <a class="tambah text-asli btn-sm btn-icon-split mr-2" id="btn-tambah"
                            style="background-color: #436054; cursor: pointer;" title="Tambah Peralatan">
                            <span class="icon" style="color: #fff;">
                                <i class="fas fa-plus-circle"></i>
                            </span>
                            <span class="text">Tambah</span>
                        </a>
                        <div id="dropdown-lokasi" class="dropdown d-none">
                            <select class="form-control" id="lokasiSelect" name="lokasi">
                                <option value="">Pilih Lokasi</option>
                                <?php foreach ($daftar_lokasi as $item): ?>
                                    <option value="<?= $item['id'] ?>"><?= $item['nama_lokasi'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6 offset-md-6 d-flex justify-content-end">
                            <a class="tambah text-asli btn-sm btn-icon-split" id="btn-riwayat" data-toggle="modal"
                                data-target="#pilihItem" style="background-color: #436054; cursor: pointer;"
                                title="Lihat Riwayat Laporan">
                                <span class="icon" style="color: #fff;">
                                    <i class="fas fa-history"></i>
                                </span>
                                <span class="text">Riwayat</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive d-none mt-4">
            <div class="table-container" style="position: relative;">
                <table class="table table-hover table-bordered" id="tabelAlat" cellspacing="0" cellpadding="5">
                    <thead class="thead-dark">
                        <tr>
                            <th rowspan="2" class="align-middle text-center">NO</th>
                            <th rowspan="2" class="align-middle text-center">Jenis Pemeriksaan</th>
                            <th colspan="3" class="text-center">Bearing</th>
                            <th colspan="3" class="text-center">Remes</th>
                            <th colspan="3" class="text-center">Baut</th>
                            <th colspan="3" class="text-center">Rantai</th>
                            <th colspan="3" class="text-center">Oli</th>
                            <th colspan="3" class="text-center">V-belt</th>
                            <th colspan="3" class="text-center">Grease</th>
                            <th colspan="3" class="text-center">Spring</th>
                            <th colspan="3" class="text-center">Bushing</th>
                            <th colspan="3" class="text-center">Mount</th>
                            <th colspan="3" class="text-center">Impever</th>
                            <th colspan="3" class="text-center">Casing</th>
                            <th colspan="3" class="text-center">BL-Filter</th>
                            <th colspan="3" class="text-center">Jahitan</th>
                            <th rowspan="2" class="align-middle text-center">Aksi</th>
                        </tr>
                        <tr>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                            <th class="subheader">B</th>
                            <th class="subheader">R</th>
                            <th class="subheader">T</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>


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

<script src="<?= base_url() ?>TripilarJs/me_pemeliharaan_peralatan_view.js"></script>

<script>
    function toggleClasses() {
        var iaElements = document.querySelectorAll('.ME');
        iaElements.forEach(function (element) {
            element.classList.toggle('active');
        });

        var isElements = document.querySelectorAll('.MES');
        isElements.forEach(function (element) {
            element.classList.toggle('show');
        });

        var iaElements = document.querySelectorAll('.MEPA');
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