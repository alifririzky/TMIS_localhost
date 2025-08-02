<?php include('templates/header.php'); ?>
<?php include('templates/sidebar.php'); ?>
<?php
    $userRole = session('userRole') ?? 'guest';
?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/table.css">
<link rel="stylesheet" href="<?= base_url() ?>/real/css/dashboard.css">

<!-- Begin Page Content -->
<div class="container-fluid">

<div class="card shadow mb-4">
    <div class="card-body p-0 position-relative">
        <div class="welcome-banner">
            <div class="overlay"></div>
            <div class="row align-items-center content">
                <div class="col-md-9 text-container">
                    <h2 class="welcome-title">Selamat Datang!</h2>
                    <p id="userName" class="welcome-text">UserName</p>
                    <p id="userRole" class="welcome-text">UserRole</p>
                </div>
                <div class="col-md-3 image-container">
                    <img src="/real/img/image-2-xmis.png" alt="User Icon" class="img-right">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Progress Otomotif -->
<?php if ($userRole === 'otomotif' || $userRole === 'admin') : ?>
    <div class="card shadow mb-4">
        <div class="card-body p-0">
            <div class="progress-wrapper d-flex align-items-center">
                <div class="progress-left">
                    <i class="fas fa-check-circle"></i>
                    <span class="progress-title">Cek Unit</span>
                </div>
                <div class="progress-container">
                    <div class="progress-bar" id="progressBar"></div>
                </div>
                <div class="progress-right">
                    <span class="progress-count" id="progressCount">0/0</span>
                    <span class="progress-percentage" id="progressPercentage">0%</span>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>


<?php if ($userRole === 'mekanik' || $userRole === 'admin') : ?>
    <div class="card shadow mb-4">
        <div class="task-reminder-background">
            <h4 class="task-reminder-header">Pengajuan Perbaikan Belum Ditindaklanjuti</h4>
            <div id="taskReminderContainer" class="task-reminder-container">
                <h6 class="task-reminder-title">Memuat Data....</h6>
                <ul id="taskReminderList" class="task-reminder-list"></ul>
            </div>
        </div>
    </div>
<?php endif; ?>


<?php if ($userRole === 'utilitas' || $userRole === 'admin') : ?>
<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="task-reminder-background">
                <h4 class="task-reminder-header">Laporan Pemeriksaan Mesin</h4>

                <div class="task-reminder-container d-flex align-items-center">
                    <div class="col-4 text-center border-right">
                        <h5 class="kompentext">Kompresor</h5>
                        <ul id="statusKompresor" class="status-list"></ul>
                    </div>

                    <div class="col-4 text-center d-flex flex-column align-items-center">
                    <p id="statusMessage" class="text-center font-weight-bold mt-2"></p>
                        <svg class="progress-ring" width="80" height="80">
                            <circle class="progress-ring-circle" stroke="#e0e0e0" stroke-width="5" fill="transparent" r="35" cx="40" cy="40"/>
                            <circle class="progress-ring-circle-progress" stroke="#4caf50" stroke-width="5" fill="transparent" r="35" cx="40" cy="40"/>
                            <text class="progress-ring-text" x="50%" y="50%" dominant-baseline="middle" text-anchor="middle">0%</text>
                        </svg>
                        <div class="text-center mt-3">
                            <a href="/TA/mPemMes" class="tombol-backring text-asli btn-sm btn-icon-split"> 
                                <span class="icon">
                                    <i class="fas fa-arrow-alt-circle-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>

                    <div class="col-4 text-center border-left">
                        <h5 class="kompentext">Pengering</h5>
                        <ul id="statusPengering" class="status-list"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="task-reminder-background">
                    <h4 class="task-reminder-header">Laporan Checklist Perangkat</h4>
                    <div id="checklistReminderContainer" class="task-reminder-container">
                        <h6 class="task-reminder-title">Memuat Data....</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>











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
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-log">
            <div class="modal-header">
                <h5 class="modal-title ti-log text-out1" id="exampleModalLabel">Keluar</h5>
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

<script src="<?= base_url() ?>TripilarJs/dashboard_view.js"></script>

<script>
    function toggleClasses() {
        var iaElements = document.querySelectorAll('.DA');
        iaElements.forEach(function(element) {
            element.classList.toggle('active');
        });

        var isElements = document.querySelectorAll('.ADS');
        isElements.forEach(function(element) {
            element.classList.toggle('collapsed');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleClasses();
    });
</script>

</body>

</html>
