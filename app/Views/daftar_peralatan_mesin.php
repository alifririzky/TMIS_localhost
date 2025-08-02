<?php include ('templates/header.php'); ?>
<?php include ('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/table.css">
<link rel="stylesheet" href="<?= base_url() ?>/real/css/toastalert.css">

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="text-judul mb-0 mr-2">Daftar Peralatan Mesin</h1>
                </div>
                <div class="col-md-6">
                    <a class="tambah text-asli btn-sm btn-icon-split" id="btn-tambah" data-toggle="modal"
                        data-target="#tambah_peralatan"
                        style="float: right; background-color: #436054; cursor: pointer;" title="Tambah Peralatan">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-plus-circle"></i>
                        </span>
                        <span class="text">Tambah</span>
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-custom" id="dataTable" width="100%" cellspacing="0">
                    <thead class="text-center head-tefont">
                        <tr>
                            <th>No</th>
                            <th>Nama Alat</th>
                            <th>Merk Alat</th>
                            <th>Terpasang</th>
                            <th>Spare</th>
                            <th>Spesifikasi</th>
                            <th>Lokasi</th>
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

<div class="modal fade bs-example-modal-lg" id="tambah_peralatan" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="text-asli modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Peralatan Mesin</h4>
            </div>
            <div class="modal-body">
                <form id="addItemForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Nama Alat</label>
                                <input type="text" class="form-control" id="nama">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Merk Alat</label>
                                <input type="text" class="form-control" id="merk">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Terpasang</label>
                                <input type="number" class="form-control" id="terpasang">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Spare</label>
                                <input type="number" class="form-control" id="spare">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Spesifikasi</label>
                                <input type="text" class="form-control" id="spesifikasi">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lokasiSelect">Lokasi</label>
                                <select class="form-control" id="lokasiSelect" name="lokasi">
                                    <option value="">Pilih Lokasi</option>
                                    <?php foreach ($daftar_lokasi as $item): ?>
                                        <option value="<?= $item['id'] ?>"><?= $item['nama_lokasi'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-asli" id="btn-batal"
                    data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-info text-asli" id="btn-save">Tambah</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bs-example-modal-lg" id="edit-modal" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="text-asli modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Edit Data Peralatan</h4>
            </div>
            <div class="modal-body">
                <form id="editItemForm">
                <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Nama Alat</label>
                                <input type="text" class="form-control" id="e_nama">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Merk Alat</label>
                                <input type="text" class="form-control" id="e_merk">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Terpasang</label>
                                <input type="number" class="form-control" id="e_terpasang">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Spare</label>
                                <input type="number" class="form-control" id="e_spare">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-gray-800" for="jenis">Spesifikasi</label>
                                <input type="text" class="form-control" id="e_spesifikasi">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lokasiSelect">Lokasi</label>
                                <select class="form-control" id="e_lokasiSelect" name="lokasi">
                                    <?php foreach ($daftar_lokasi as $item): ?>
                                        <option value="<?= $item['id'] ?>"><?= $item['nama_lokasi'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-asli" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-info text-asli" id="btn-save-edit">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="delete-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center font-18">
                <h4 class="padding-top-30 mb-30 weight-500">Are you sure you want to delete this data?</h4>
                <div class="padding-bottom-30 row" style="max-width: 170px; margin: 0 auto;">
                    <div class="col-6">
                        <button type="button" class="btn btn-secondary border-radius-100 btn-block confirmation-btn"
                            data-dismiss="modal"><i class="fa fa-times"></i></button>
                        NO
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-info border-radius-100 btn-block confirmation-btn"
                            data-dismiss="modal" id="btn-save-delete"><i class="fa fa-check"></i></button>
                        YES
                    </div>
                </div>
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

<script src="<?= base_url() ?>TripilarJs/daftar_peralatan_mesin_view.js"></script>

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

        var iaElements = document.querySelectorAll('.MEDP');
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