<?php include ('templates/header.php'); ?>
<?php include ('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/detail_cekba.css">

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- DataTales Example -->
    <div class="container-fluid">
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="col-md-12 card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold card-title">Detail Formulir Daftar Periksa Perangkat</h4>
                <a href="/TA/mChePer" class="tombol-back text-asli btn-sm btn-icon-split">
                    <span class="icon">
                        <i class="fas fa-arrow-alt-circle-left"></i>
                    </span>
                </a>
            </div>
            <p class="mt-2 mb-0" id="detail-perangkat-info"></p>
        </div>
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered" id="detail-table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th> 
                            <th>Item</th>
                            <th style="width: 10%;">B</th> 
                            <th style="width: 10%;">C</th> 
                            <th style="width: 10%;">K</th> 
                        </tr>
                    </thead>
                    <tbody id="detail-item-list">

                    </tbody>
                </table>
            </div>

            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Checker</p>
                        <p class="detail-value" id="detail-checker"></p>

                    </div>
                </div>
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Koordinator</p>
                        <p class="detail-value" id="detail-koordinator"></p>
                    </div>

                </div>
                <div class="col-md-4">
                    <div class="detail-item">
                        <p class="detail-label">Keterangan</p>
                        <p class="detail-value" id="detail-keterangan"></p>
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

<!-- Custom script untuk detail cekba -->
<script src="<?= base_url() ?>TripilarJs/detail_cekba_view.js"></script>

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