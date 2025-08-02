<?php include ('templates/header.php'); ?>
<?php include ('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/detail_pemermesin.css">

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="col-md-12 card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold card-title">Detail Formulir Laporan Pemeriksaan Mesin</h4>
                <a href="/TA/mPemMes" class="tombol-back text-asli btn-sm btn-icon-split">
                    <span class="icon">
                        <i class="fas fa-arrow-alt-circle-left"></i>
                    </span>
                </a>
            </div>
            <p class="mt-2 mb-0" id="detail-mesin-info"></p>
        </div>
        <div class="card-body">
            <div id="detail-kompresor" class="d-none">
                <table border="1" class="table table-bordered" id="detail-table">
                    <tr>
                        <th colspan="4" style="text-align: center;">Bersihkan</th>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 25%;">FU</td>
                        <td style="text-align: center; width: 25%;">C</td>
                        <td style="text-align: center; width: 25%;">FD</td>
                        <td style="text-align: center; width: 25%;">U</td>
                    </tr>
                    <tr id="komp-bersihkan">

                    </tr>
                </table>

                <table border="1" class="table table-bordered" id="detail-table">
                    <tr>
                        <th colspan="2" style="text-align: center;">Tambah</th>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 50%;">Gr</td>
                        <td style="text-align: center; width: 50%;">Oli (I)</td>
                    </tr>
                    <tr id="komp-tambah">

                    </tr>
                </table>

                <table border="1" class="table table-bordered" id="detail-table">
                    <tr>
                        <th colspan="3" style="text-align: center;">Cek</th>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 33.33%;">B</td>
                        <td style="text-align: center; width: 33.33%;">E</td>
                        <td style="text-align: center; width: 33.33%;">P</td>
                    </tr>
                    <tr id="komp-cek">

                    </tr>
                </table>

                <table border="1" class="table table-bordered" id="detail-table">
                    <tr>
                        <th colspan="6" style="text-align: center;">Ganti</th>
                    </tr>
                    <tr>
                        <td style="text-align: center; width: 16.66%;">FU</td>
                        <td style="text-align: center; width: 16.66%;">FO</td>
                        <td style="text-align: center; width: 16.66%;">FS</td>
                        <td style="text-align: center; width: 16.66%;">S/G</td>
                        <td style="text-align: center; width: 16.66%;">O</td>
                        <td style="text-align: center; width: 16.66%;">B</td>
                    </tr>
                    <tr id="komp-ganti">

                    </tr>
                </table>

                <table border="1" class="table table-bordered" id="detail-table">
                    <tr>
                        <th style="text-align: center;">Pengukur Waktu</th>
                    </tr>
                    <tr>
                        <td style="text-align: center;" id="komp-pengukurwaktu"></td>
                    </tr>
                </table>

                <table border="1" class="table table-bordered" id="detail-table">
                    <tr>
                        <th style="text-align: center;">Ukur</th>
                    </tr>
                    <tr>
                        <td style="text-align: center;" id="komp-ukur"></td>
                    </tr>
                </table>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="detail-item">
                    <p class="detail-label">Lokasi</p>
                    <p class="detail-value" id="komp-lokasi"></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <p class="detail-label">Tanggal</p>
                    <p class="detail-value" id="komp-tanggalpemeriksaan"></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="detail-item">
                    <p class="detail-label">Pemeriksa</p>
                    <p class="detail-value" id="komp-pemeriksa"></p>
                </div>
            </div>
        </div>
    </div>

        <div id="detail-pengering" class="d-none">
            <table border="1" class="table table-bordered" id="detail-table">
                <tr>
                    <th colspan="3" style="text-align: center;">Bersihkan</th>
                </tr>
                <tr>
                    <td style="text-align: center; width: 33.33%;">Cd</td>
                    <td style="text-align: center; width: 33.33%;">Ev</td>
                    <td style="text-align: center; width: 33.33%;">U</td>
                </tr>
                <tr id="penge-bersihkan">

                </tr>
            </table>

            <table border="1" class="table table-bordered" id="detail-table">
                <tr>
                    <th colspan="4" style="text-align: center;">Cek</th>
                </tr>
                <tr>
                    <td style="text-align: center; width: 25%;">AD</td>
                    <td style="text-align: center; width: 25%;">Ts</td>
                    <td style="text-align: center; width: 25%;">Dp</td>
                    <td style="text-align: center; width: 25%;">E</td>
                </tr>
                <tr id="penge-cek">

                </tr>
            </table>

            <table border="1" class="table table-bordered" id="detail-table">
                <tr>
                    <th colspan="4" style="text-align: center;">Ukur</th>
                </tr>
                <tr>
                    <td style="text-align: center; width: 25%;">I (A)</td>
                    <td style="text-align: center; width: 25%;">Cp</td>
                    <td style="text-align: center; width: 25%;">nF</td>
                    <td style="text-align: center; width: 25%;">P</td>
                </tr>
                <tr id="penge-ukur">

                </tr>
            </table>

            <table border="1" class="table table-bordered" id="detail-table">
                <tr>
                    <th style="text-align: center; ">(+) Freon</th>
                </tr>
                <tr>
                    <td style="text-align: center;" id="penge-freon"></td>
                </tr>
            </table>

            <table border="1" class="table table-bordered" id="detail-table"">
                <tr>
                    <th style="text-align: center;">Ganti Cp</th>
                </tr>
                <tr>
                    <td style="text-align: center;" id="penge-ganticp"></td>
                </tr>
            </table>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="detail-item">
                            <p class="detail-label">Lokasi</p>
                            <p class="detail-value" id="penge-lokasi"></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <p class="detail-label">Tanggal</p>
                            <p class="detail-value" id="penge-tanggalpemeriksaan"></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="detail-item">
                            <p class="detail-label">Pemeriksa</p>
                            <p class="detail-value" id="penge-pemeriksa"></p>
                        </div>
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
<script src="<?= base_url() ?>TripilarJs/detail_pemermesin_view.js"></script>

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

        var iaElements = document.querySelectorAll('.MEPC');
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