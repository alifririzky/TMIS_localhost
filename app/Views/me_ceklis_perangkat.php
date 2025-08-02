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
                <div class="col-md-6">
                    <h1 class="text-judul mb-0">Daftar Periksa Perangkat Mesin</h1>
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


    <div class="card shadow mb-4" id="cekba">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="text-judul mb-0 mr-2">Daftar Periksa Perangkat</h1>
                </div>
            </div>

        <div class="row mt-2">
            <div class="col-md-6" id="pilihan-perangkat-container">
                <div class="form-group">
                    <label for="pilihan-perangkat">Pilihan Perangkat</label>
                    <select class="form-control" id="cekba_pilihanperangkat" name="cekba_pilihanperangkat">
                        <option value="">Pilih Perangkat</option>
                        <option value="boiler">Boiler</option>
                        <option value="autoclave">Autoclave</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6" id="tanggal-container">
                <div class="form-group">
                    <label for="tanggal-periksa">Tanggal Pemeriksaan</label>
                    <input type="date" class="form-control" id="cekba_tanggalperiksa" name="cekba_tanggalperiksa">
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-bordered" id="tabel-item">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>B</th>
                                <th>C</th>
                                <th>K</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="item-list">
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-primary mt-2" id="tambah-item"><i class="fas fa-plus-circle"></i> Tambah Item Baru</button>
            </div>   
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="checker">Checker</label>
                    <input type="text" class="form-control" id="cekba_checker" name="cekba_checker" placeholder="Nama Checker">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="koordinator">Koordinator</label>
                    <input type="text" class="form-control" id="cekba_koordinator" name="cekba_koordinator" placeholder="Nama Koordinator">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" class="form-control" id="cekba_keterangan" name="cekba_keterangan" placeholder="Keterangan">
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <button type="submit" class="btn btn-info text-asli" id="submit-boilclave">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pilihItem" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-gray-800" id="exampleModalLabel">Riwayat Laporan Pengecekan Perangkat</h5>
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

                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" id="btn-cek-tanggal">
                                Periksa
                            </button>
                        </div>

                        <div class="col-md-3">
                            <label for="pilihPerangkat">Pilih Perangkat</label>
                            <select class="form-control pilihPerangkat" id="pilihPerangkat" name="pilihPerangkat">
                                <option value="">Semua Perangkat</option>
                                <option value="boiler">Boiler</option>
                                <option value="autoclave">Autoclave</option>
                            </select>
                        </div>

                        <div class="col-md-1">
                            <button type="button" class="btn btn-primary" id="btn-cek-perangkat">
                                Periksa
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm" id="modalDataTableRiwayat" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pilihan Perangkat</th>
                                <th>Checker</th>
                                <th>Tanggal Pemeriksaan</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="modal-tabel-riwayat">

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

<script src="<?= base_url() ?>TripilarJs/me_ceklis_perangkat_view.js"></script>

<script>
    function toggleClasses() {
        var iaElements = document.querySelectorAll('.UT');
        iaElements.forEach(function (element) {
            element.classList.toggle('active');
        });

        var isElements = document.querySelectorAll('.ME');
        isElements.forEach(function (element) {
            element.classList.toggle('show');
        });

        var iaElements = document.querySelectorAll('.MEPD');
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