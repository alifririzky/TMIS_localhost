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
                    <h1 class="text-judul mb-0 mr-2">Perbaikan Alat Listrik dan Mesin</h1>
                </div>
                <div class="col-md-3">
                    <a class="tambah text-asli btn-sm btn-icon-split" id="btn-pengajuan"
                        style="float: right; background-color: #436054; cursor: pointer;" title="Tambah Peralatan">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-plus-circle"></i>
                        </span>
                        <span class="text">Pengajuan</span>
                    </a>
                </div>
                <div class="col-md-3">
                    <a class="tambah text-asli btn-sm btn-icon-split" id="btn-perbaikan"
                        style="float: right; background-color: #436054; cursor: pointer;" title="Tambah Peralatan">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-plus-circle"></i>
                        </span>
                        <span class="text">Perbaikan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4 d-none" id="pengajuan">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="text-judul mb-0 mr-2">Pengajuan Perbaikan</h1>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-6 d-lokasi">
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

                <div class="col-md-6 d-alat d-none">
                    <div class="form-group">
                        <label for="alatSelect">Alat</label>
                        <select class="form-control" id="alatSelect" name="alat">
                            <option value="">Pilih Alat</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row mt-2 d-detail d-none">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Jenis Alat</label>
                        <select class="form-control" id="jenisSelect" name="jenis">
                            <option value="">Pilih Jenis</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Model/Type</label>
                        <h4 class="detail-label" id="model"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Merk</label>
                        <h4 class="detail-label" id="merk"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">No.Alat</label>
                        <h4 class="detail-label" id="nomor"></h4>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="jenisSelect">Unit Aplikasi</label>
                        <input type="text" class="form-control" id="unit">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="jenisSelect">Area</label>
                        <input type="text" class="form-control" id="area">
                    </div>
                </div>
            </div>

            <div class="row d-kerusakan d-none">
                <?php foreach ($jenis_kerusakan as $jenis): ?>
                    <div class="col-md-rusak">
                        <div class="form-check d-flex justify-content-start mb-3">
                            <input class="form-check-input jenis-kerusakan" type="checkbox" value="<?= $jenis['id'] ?>"
                                id="<?= $jenis['id'] ?>" />
                            <label class="form-check-label" for="<?= $jenis['id'] ?>">
                                <?= $jenis['nama_jenisrusak'] ?>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="row d-analisa d-none">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="text-gray-800" for="jenis">Analisa penyebab kerusakan</label>
                        <textarea class="form-control" rows="4" cols="50" id="analisa"></textarea>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="text-gray-800" for="jenis">Target Waktu (Jam)</label>
                        <input type="number" class="form-control" id="target_waktu">
                    </div>
                </div>
                <?php foreach ($pilihan_perbaikan as $pilper): ?>
                    <div class="col-md-perbaiki">
                        <div class="form-check d-flex justify-content-start mb-3">
                            <input class="form-check-input pilihan-perbaikan" type="checkbox" value="<?= $pilper['id'] ?>"
                                id="<?= $pilper['id'] ?>" />
                            <label class="form-check-label" for="<?= $pilper['id'] ?>">
                                <?= $pilper['nama_pilihperbaiki'] ?>
                            </label>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

            <div class="row d-btn d-none">
                <div class="col-md-btn">
                    <button type="button" class="btn btn-info text-asli" id="btn-save-pengajuan">Simpan</button>
                </div>
            </div>
        </div>
    </div>


    <div class="card shadow mb-4 d-none" id="perbaikan">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="text-judul mb-0 mr-2">Langkah Perbaikan</h1>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-6 p-lokasi">
                    <div class="form-group">
                        <label for="lokasiPerbaiki">Lokasi</label>
                        <select class="form-control" id="lokasiPerbaiki" name="lokasi">
                            <option value="">Pilih Lokasi</option>
                            <?php foreach ($daftar_lokasi as $item): ?>
                                <option value="<?= $item['id'] ?>"><?= $item['nama_lokasi'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-3 p-tanggal">
                    <div class="form-group">
                        <label for="tanggalPerbaiki">Tanggal</label>
                        <div class="input-group">
                            <input type="date" class="form-control date-exporte" id="date" name="date">
                        </div>
                    </div>
                </div>

                <div class="col-md-3 p-alat d-none">
                    <div class="form-group">
                        <label for="alatPerbaiki">Alat</label>
                        <select class="form-control" id="alatPerbaiki" name="alat">
                            <option value="">Pilih Alat</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row mt-4 p-detail d-none">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">No. Pengajuan</label>
                        <h4 class="detail-label" id="idPengajuan"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Nama Akun</label>
                        <h4 class="detail-label" id="namaAkun"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Jenis Alat</label>
                        <h4 class="detail-label" id="jenisAlat"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Model/Type</label>
                        <h4 class="detail-label" id="modelP"></h4>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Merk</label>
                        <h4 class="detail-label" id="merkP"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Unit Aplikasi</label>
                        <h4 class="detail-label" id="unitAplikasi"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Area</label>
                        <h4 class="detail-label" id="areaP"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Tanggal</label>
                        <h4 class="detail-label" id="tanggal"></h4>
                    </div>
                </div>
            </div>


            <div class="row mt-4 p-kerusakan d-none">
                <?php foreach ($jenis_kerusakan as $jenis): ?>
                    <div class="col-md-cekrusak">
                        <img id="j<?= $jenis['id']; ?>" src="" class="gambar-logo" />
                        <p style="display: inline-block;"><?= $jenis['nama_jenisrusak']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="row mt-4 p-detail-2 d-none">
                <div class="col-md-9">
                    <div class="form-group">
                        <label for="jenisSelect">Analisa Penyebab Kerusakan</label>
                        <h4 class="detail-label" id="analisaP"></h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Target Waktu</label>
                        <h4 class="detail-label" id="waktuP"></h4>
                    </div>
                </div>
            </div>

            <div class="row mt-4 p-analisa d-none">
                <?php foreach ($pilihan_perbaikan as $pilper): ?>
                    <div class="col-md-cekperbaiki">
                        <img id="p<?= $pilper['id']; ?>" src="" class="gambar-logo" />
                        <p style="display: inline-block;"><?= $pilper['nama_pilihperbaiki']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="row p-btn d-none">
                <div class="col-md-4">
                    <button type="button" class="btn btn-info text-asli" id="btn-perbaiki">Perbaiki</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4 d-none" id="perbaiki">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">Perbaikan</h4>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="form-group mr-3">
                    <h5 class="mb-2">Tipe Perbaikan</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input tipe-perbaikan" type="checkbox" value="tp1" id="tp1" />
                        <label class="form-check-label" for="tp1">
                            Gulung Ulang
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input tipe-perbaikan" type="checkbox" value="tp2" id="tp2" />
                        <label class="form-check-label" for="tp2">
                            Total
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input tipe-perbaikan" type="checkbox" value="tp3" id="tp3" />
                        <label class="form-check-label" for="tp3">
                            Sebagian
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input tipe-perbaikan" type="checkbox" value="tp4" id="tp4" />
                        <label class="form-check-label" for="tp4">
                            Oven
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input tipe-perbaikan" type="checkbox" value="tp5" id="tp5" />
                        <label class="form-check-label" for="tp5">
                            Sirlak Ulang
                        </label>
                    </div>
                </div>

                <div class="form-group mr-3">
                    <h5 class="mb-2">Ganti Bearing</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input ganti-perbaikan" type="checkbox" value="gt1" id="gt1" />
                        <label class="form-check-label" for="gt1">
                            Depan
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input ganti-perbaikan" type="checkbox" value="gt2" id="gt2" />
                        <label class="form-check-label" for="gt2">
                            Belakang
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input ganti-perbaikan" type="checkbox" value="gt3" id="gt3" />
                        <label class="form-check-label" for="gt3">
                            Asentris
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input ganti-perbaikan" type="checkbox" value="gt4" id="gt4" />
                        <label class="form-check-label" for="gt4">
                            Slow Speed Shaft
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input ganti-perbaikan" type="checkbox" value="gt5" id="gt5" />
                        <label class="form-check-label" for="gt5">
                            High Speed Shaft
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <h5 class="mb-2">Aksesoris</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input aksesoris-perbaikan" type="checkbox" value="ak1" id="ak1" />
                        <label class="form-check-label" for="ak1">
                            Fan Coller
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input aksesoris-perbaikan" type="checkbox" value="ak2" id="ak2" />
                        <label class="form-check-label" for="ak2">
                            Kertas Nomex
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input aksesoris-perbaikan" type="checkbox" value="ak3" id="ak3" />
                        <label class="form-check-label" for="ak3">
                            Mur Baut
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input aksesoris-perbaikan" type="checkbox" value="ak4" id="ak4" />
                        <label class="form-check-label" for="ak4">
                            Tambah Daging/Bubut
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input aksesoris-perbaikan" type="checkbox" value="ak5" id="ak5" />
                        <label class="form-check-label" for="ak5">
                            Isolasi Kaliku
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input aksesoris-perbaikan" type="checkbox" value="ak6" id="ak6" />
                        <label class="form-check-label" for="ak6">
                            Filter Band
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input aksesoris-perbaikan" type="checkbox" value="ak7" id="ak7" />
                        <label class="form-check-label" for="ak7">
                            Sirlak
                        </label>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input aksesoris-perbaikan" type="checkbox" value="ak8" id="ak8" />
                        <label class="form-check-label" for="ak8">
                            Oil Seal
                        </label>
                    </div>
                </div>
            </div>



            <div class="text-right mt-3">
                <button type="button" class="btn btn-info" id="btn-save-perbaiki">Simpan</button>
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

<script src="<?= base_url() ?>TripilarJs/me_permintaan_perbaikan_view.js"></script>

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

        var iaElements = document.querySelectorAll('.MEPP');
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