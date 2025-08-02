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
                    <h1 class="text-judul mb-0">Pemeriksaan Mesin</h1>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <a class="tambah text-asli btn-sm btn-icon-split mr-2" id="btn-kompresor"
                        style="background-color: #436054; cursor: pointer;" title="Tambah Laporan">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-plus-circle"></i>
                        </span>
                        <span class="text">Kompresor</span>
                    </a>

                    <a class="tambah text-asli btn-sm btn-icon-split" id="btn-pengering"
                        style="background-color: #436054; cursor: pointer;" title="Tambah Laporan">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-plus-circle"></i>
                        </span>
                        <span class="text">Pengering</span>
                    </a>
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

    <div class="card shadow mb-4 d-none" id="kompresor">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="text-judul mb-0 mr-2">Laporan Harian Mesin Kompresor</h1>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-6 d-lokasi" id="lokasikomp-container">
                    <div class="form-group">
                        <label for="lokasi-kompresor">Lokasi</label>
                        <select class="form-control" id="lokasi-kompresor" name="id_lokasi">
                            <option value="">Pilih Lokasi</option>
                            <?php foreach ($lokasi as $item): ?>
                                <option value="<?= $item['id'] ?>"><?= $item['nama_lokasi'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6" id="datekomp-container">
					<div class="form-group">
						<label for="tanggal-operasi">Tanggal Pemeriksaan</label>
						<input type="date" class="form-control" id="komp_tanggalpemeriksaan" name="komp_tanggalpemeriksaan">
					</div>
				</div>
            </div>

            <div id="form-komp1" class="row mt-4">
                <div class="col-md-12">
                    <table class="table table-bordered" id="kompresor-table-1">
                        <thead>
                            <tr>
                                <th rowspan="2" style="text-align: center; width: 20%;">Pengukur Waktu</th>
                                <th colspan="4" style="text-align: center;">Bersihkan</th>
                                <th colspan="2" style="text-align: center;">Tambah</th>
                                <th style="text-align: center;">Ukur</th>
                            </tr>
                            <tr>
                                <th style="text-align: center; width: 5%;">FU</th>
                                <th style="text-align: center; width: 5%;">C</th>
                                <th style="text-align: center; width: 5%;">FD</th>
                                <th style="text-align: center; width: 5%;">U</th>
                                <th style="text-align: center; width: 5%;">Gr</th>
                                <th style="text-align: center; width: 15%;">Oli (I)</th>
                                <th style="text-align: center; width: 15%;">AI (A)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <!-- Pengukur Waktu -->
                                <td><input type="text" class="form-control" name="komp_pengukurwaktu" placeholder="Masukkan nilai"></td>

                                <!-- Bersihkan -->
                                <td><input type="checkbox" class="form-check-input" name="komp_bersihkan_fu"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_bersihkan_c"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_bersihkan_fd"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_bersihkan_u"></td>

                                <!-- Tambah -->
                                <td><input type="checkbox" class="form-check-input" name="komp_tambah_gr"></td>
                                <td><input type="text" class="form-control" name="komp_tambah_oli" placeholder="Masukkan nilai"></td>

                                <!-- Ukur -->
                                <td><input type="text" class="form-control" name="komp_ukur" placeholder="Masukkan nilai"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="form-komp2" class="row mt-4">
                <div class="col-md-12">
                    <table class="table table-bordered" id="kompresor-table-2">
                        <thead>
                            <tr>
                                <th colspan="3" style="text-align: center;">Cek</th>
                                <th colspan="6" style="text-align: center;">Ganti</th>
                            </tr>
                            <tr>
                                <th style="text-align: center; width: 5%;">B</th>
                                <th style="text-align: center; width: 5%;">E</th>
                                <th style="text-align: center; width: 5%;">P</th>
                                <th style="text-align: center; width: 5%;">FU</th>
                                <th style="text-align: center; width: 5%;">FO</th>
                                <th style="text-align: center; width: 5%;">FS</th>
                                <th style="text-align: center; width: 5%;">S/G</th>
                                <th style="text-align: center; width: 5%;">O</th>
                                <th style="text-align: center; width: 5%;">B</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <!-- Cek -->
                                <td><input type="checkbox" class="form-check-input" name="komp_cek_b"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_cek_e"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_cek_p"></td>

                                <!-- Ganti -->
                                <td><input type="checkbox" class="form-check-input" name="komp_ganti_fu"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_ganti_fo"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_ganti_fs"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_ganti_sg"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_ganti_o"></td>
                                <td><input type="checkbox" class="form-check-input" name="komp_ganti_b"></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info text-asli" id="SaveReportButton1">Simpan Laporan</button>
                        </div>
                    </div>
                </div>
            </div>            
        </div>
    </div>

    <div class="card shadow mb-4 d-none" id="pengering">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="text-judul mb-0 mr-2">Laporan Harian Mesin Pengering</h1>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-6 d-lokasi" id="lokasipenge-container">
                    <div class="form-group">
                        <label for="lokasi-pengering">Lokasi</label>
                        <select class="form-control" id="lokasi-pengering" name="id_lokasi">
                            <option value="">Pilih Lokasi</option>
                            <?php foreach ($lokasi as $item): ?>
                                <option value="<?= $item['id'] ?>"><?= $item['nama_lokasi'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6" id="datepenge-container">
					<div class="form-group">
						<label for="tanggal-operasi">Tanggal Pemeriksaan</label>
						<input type="date" class="form-control" id="penge_tanggalpemeriksaan" name="penge_tanggalpemeriksaan">
					</div>
				</div>
            </div>
            <div id="form-penge" class="row mt-4">
                <div class="col-md-12"></div>

                    <table class="table mt-3" id="pengering-table">
                        <thead>
                            <tr>
                                <th>Bersihkan</th>
                                <th>Cek</th>
                                <th>Ukur</th>
                                <th>(+) Freon</th>
                                <th>Ganti Cp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <!-- Bersihkan-->
                                <td>
                                    <div class="form-group">
                                        <label for="cd">Cd</label>
                                        <input type="checkbox" id="penge_bersihkan_cd" name="penge_bersihkan_cd" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="ev">Ev</label>
                                        <input type="checkbox" id="penge_bersihkan_ev" name="penge_bersihkan_ev" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="u">U</label>
                                        <input type="checkbox" id="penge_bersihkan_u" name="penge_bersihkan_u" class="form-control">
                                    </div>
                                </td>
                                <!-- Cek -->
                                <td>
                                    <div class="form-group">
                                        <label for="ad">AD</label>
                                        <input type="checkbox" id="penge_cek_ad" name="penge_cek_ad" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="ts">Ts</label>
                                        <input type="checkbox" id="penge_cek_ts" name="penge_cek_ts" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="dp">Dp</label>
                                        <input type="checkbox" id="penge_cek_dp" name="penge_cek_dp" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="e">E</label>
                                        <input type="checkbox" id="penge_cek_e" name="penge_cek_e" class="form-control">
                                    </div>
                                </td>
                                <!-- Ukur-->
                                <td>
                                    <div class="form-group">
                                        <label for="i">I (A)</label>
                                        <input type="text" id="penge_ukur_i" name="penge_ukur_i" class="form-control" placeholder="Masukkan nilai">
                                    </div>
                                    <div class="form-group">
                                        <label for="cp">Cp (°F)</label>
                                        <input type="text" id="penge_ukur_cp" name="penge_ukur_cp" class="form-control" placeholder="Masukkan nilai">
                                    </div>
                                    <div class="form-group">
                                        <label for="nf">nF (rpm)</label>
                                        <input type="text" id="penge_ukur_nf" name="penge_ukur_nf" class="form-control" placeholder="Masukkan nilai">
                                    </div>
                                    <div class="form-group">
                                        <label for="p">P (bar)</label>
                                        <input type="text" id="penge_ukur_p" name="penge_ukur_p" class="form-control" placeholder="Masukkan nilai">
                                    </div>
                                </td>
                                <!-- (+) Freon-->
                                <td>
                                    <div class="form-group">
                                        <label for="freon">Freon</label>
                                        <input type="text" id="penge_freon" name="penge_freon" class="form-control" placeholder="Masukkan nilai">
                                    </div>
                                </td>
                                <!-- Ganti Cp-->
                                <td>
                                    <div class="form-group">
                                        <label for="ganti_cp">Ganti Cp</label>
                                        <input type="text" id="penge_ganticp" name="penge_ganticp" class="form-control" placeholder="Masukkan nilai">
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-info text-asli" id="SaveReportButton2">Simpan Laporan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="riwayatModal" tabindex="-1" role="dialog" aria-labelledby="riwayatModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="riwayatModalLabel">Riwayat Pemeriksaan Mesin</h5>
                </div>
                <div class="modal-body">
                    <form id="filterForm" style="margin-top: -10px;">

                        <div class="row mb-1 align-items-end">
                            <div class="col-md-3">
                                <label for="filterDateFrom">Dari</label>
                                <input type="date" class="form-control date-dari" id="filterDateFrom" name="filterDateFrom">
                            </div>
                            <div class="col-md-3">
                                <label for="filterDateTo">Ke</label>
                                <input type="date" class="form-control date-ke" id="filterDateTo" name="filterDateTo">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-primary" id="btnPeriksaTanggal">Periksa</button>
                            </div>

                            <div class="col-md-3">
                                <label for="filterJenisMesin">Pilih Jenis Mesin</label>
                                <select class="form-control filterJenisMesin" id="filterJenisMesin" name="filterJenisMesin">
                                    <option value="semua">Semua Mesin</option>
                                    <option value="kompresor">Kompresor</option>
                                    <option value="pengering">Pengering</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-primary" id="btnPeriksaJenis">
                                    Periksa
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="riwayatTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Mesin</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal Pemeriksaan</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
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

<script src="<?= base_url() ?>TripilarJs/me_pemeriksaan_mesin_view.js"></script>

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