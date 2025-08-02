<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

    <!-- Sidebar -->
    <?php
    $userRole = session('userRole') ?? 'guest';
    $userRole = strtolower($userRole);
    ?>

    <!-- Sidebar -->
    <ul class="navbar-nav color-bg sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand align-items-center justify-content-center">
            <div class="sidebar-brand-icon">
                <img src="<?= base_url() ?>real/img/image-3.png" class="gambar-atas sidebar-brand-icon" />
                <img src="<?= base_url() ?>real/img/logoxyz.png" class="gambar-togel sidebar-brand-text mx-3 gambarset " />
            </div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Dashboard - Semua Role Bisa Akses -->
        <li class="nav-item DA">
            <a class="nav-link" href="/TA/dash">
                <i><img src="<?= base_url() ?>real/img/dash_sideicon.png" class="gambar-das " /></i>
                <span class="text-asli1">Dashboard</span>
            </a>
        </li>

        <!-- Otomotif - Hanya Admin & Otomotif -->
        <?php if ($userRole === 'admin' || $userRole === 'otomotif') : ?>
            <li class="nav-item AD">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                    <i><img src="<?= base_url() ?>real/img/oto_sideicon.png" class="gambar-das " /></i>
                    <span class="text-asli1">Otomotif</span>
                </a>
                <div id="collapseTwo" class="collapse ADS" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="color-bg py-2 collapse-inner rounded">
                        <a class="text-asli1 collapse-item ADSM" href="/TA/oKed">Cek Unit Harian</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>

        <!-- Mekanik - Hanya Admin & Mekanik -->
        <?php if ($userRole === 'admin' || $userRole === 'mekanik') : ?>
            <li class="nav-item ME">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseTwo">
                    <i><img src="<?= base_url() ?>real/img/me_sideicon.png" class="gambar-das " /></i>
                    <span class="text-asli1">Mekanik</span>
                </a>
                <div id="collapseThree" class="collapse MES" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="color-bg py-2 collapse-inner rounded">
                        <a class="text-asli1 collapse-item MEDP" href="/TA/mPer">Daftar Alat</a>
                        <a class="text-asli1 collapse-item MEPP" href="/TA/mPerPer">Perbaikan Alat</a>
                        <a class="text-asli1 collapse-item MEPA" href="/TA/mPemAla">Pemeliharaan Alat</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>

        <!-- Utilitas - Hanya Admin & Utilitas -->
        <?php if ($userRole === 'admin' || $userRole === 'utilitas') : ?>
            <li class="nav-item UT">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseTwo">
                    <i><img src="<?= base_url() ?>real/img/uti_sideicon.png" class="gambar-das " /></i>
                    <span class="text-asli1">Utilitas</span>
                </a>
                <div id="collapseFour" class="collapse ME" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="color-bg py-2 collapse-inner rounded">
                        <a class="text-asli1 collapse-item MEPB" href="/TA/mOpeMes">Operasional Mesin</a>
                        <a class="text-asli1 collapse-item MEPC" href="/TA/mPemMes">Pemeriksaan Mesin</a>
                        <a class="text-asli1 collapse-item MEPD" href="/TA/mChePer">Ceklis Perangkat</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>

        <?php if ($userRole === 'admin') : ?>
            <li class="nav-item">
                <button type="button" id="btn-logbook-sidebar" class="nav-link" data-toggle="modal" data-target="#logbook-modal">
                    <i class="fas fa-book"></i>
                    <span class="text-asli1">Logbook</span>
                </button>
            </li>
        <?php endif; ?>


        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

        <!-- Sidebar Toggler -->
        <div class="kata d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

    </ul>

        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="img-profile rounded-circle mr-2" src="<?= base_url() ?>real/img/user-icon.png">
                                <span class="mr-2 text-admin">
                                    <?php echo session('userName'); ?>
                                </span>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <div class="dropdown-header d-flex align-items-center">
                                    <img class="img-profile rounded-circle drop-pro-img" src="<?= base_url() ?>/real/img/user-icon.png">
                                    <div class="drop-pro-text ml-2">
                                        <div class="text-admin2 font-weight-bold" style="font-size: 14px; color: #2a3e36;">
                                            <?php echo session('userName'); ?>
                                        </div>
                                        <div class="text-admin2 text-gray-500">
                                            <?php echo session('userEmail'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <?php if (session('userRole') === 'master') : ?>
                                    <a class=" text-admin1 dropdown-item" id="export-database" href="/Ar/AcSe">
                                        <i class="fas fa-database fa-lg fa-fw mr-2 clr1"></i>
                                        Manajemen Akun
                                    </a>
                                    <a class=" text-admin1 dropdown-item" href="/logout-user" data-toggle="modal"k data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-lg fa-fw mr-2 clr1"></i>
                                        Keluar
                                    </a>
                                <?php else : ?>
                                    <a class=" text-admin1 dropdown-item" href="/logout-user" data-toggle="modal" data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-lg fa-fw mr-2 clr1"></i>
                                        Keluar
                                    </a>
                                <?php endif; ?>

                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<!-- Modal Logbook -->
<div class="modal fade" id="logbook-modal" tabindex="-1" role="dialog" aria-labelledby="logbookModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logbookModalLabel">Logbook</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table id="logbookTable" class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Role</th>
                            <th>Fitur</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
    const baseUrlView = "<?= base_url() ?>";

    // Event saat tombol Logbook ditekan
    $('#btn-logbook-sidebar').on('click', function (e) {
        e.preventDefault();
        $('#logbook-modal').modal('show'); // Tampilkan modal
    });

    // Event saat modal Logbook sudah ditampilkan
    $('#logbook-modal').on('shown.bs.modal', function () {
        console.log("🔹 Modal Logbook Dibuka");

        $.ajax({
            url: baseUrlView + '/get-data-logbook',
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if ($.fn.DataTable.isDataTable('#logbookTable')) {
                    $('#logbookTable').DataTable().clear().destroy();
                }

                var logbookTable = $('#logbookTable').DataTable({
                    "pageLength": 5,
                    "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                    "autoWidth": false,
                    "responsive": true,
                    "destroy": true
                });

                logbookTable.clear().draw();

                let noU = 1;
                response.data.forEach(function (item) {
                    logbookTable.row.add([
                        noU,
                        item.user_name,
                        item.role,
                        item.fitur_name,
                        item.aksi_name
                    ]).draw(false);
                    noU++;
                });
            },
            error: function () {
                console.log("Terjadi kesalahan dalam mengambil data logbook");
            }
        });
    });
});
</script>