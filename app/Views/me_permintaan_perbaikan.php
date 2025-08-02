<?php include('templates/header.php'); ?>
<?php include('templates/sidebar.php'); ?>

<link rel="stylesheet" href="<?= base_url() ?>/real/css/table.css">
<link rel="stylesheet" href="<?= base_url() ?>/real/css/toastalert.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <!-- Baris Pertama: Judul + Tombol Perbaikan & Pengajuan -->
            <div class="row">
                <div class="col-md-6">
                    <h1 class="text-judul mb-0">Perbaikan Alat Listrik dan Mesin</h1>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <a class="tambah text-asli btn-sm btn-icon-split" id="btn-pengajuan"
                        style="background-color: #436054; cursor: pointer;" title="Tambah Peralatan">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-plus-circle"></i>
                        </span>
                        <span class="text">Pengajuan</span>
                    </a>

                    <a class="tambah text-asli btn-sm btn-icon-split ml-2" id="btn-perbaikan"
                        style="background-color: #436054; cursor: pointer;" title="Tambah Peralatan">
                        <span class="icon" style="color: #fff;">
                            <i class="fas fa-plus-circle"></i>
                        </span>
                        <span class="text">Perbaikan</span>
                    </a>
                </div>
            </div>

            <!-- Baris Kedua: Tombol Riwayat (Di bawah tombol Perbaikan) -->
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
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="model"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Merk</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="merk"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">No.Alat</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="nomor"></option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Unit Aplikasi</label>
                        <input type="text" class="form-control" id="unit">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Area</label>
                        <input type="text" class="form-control" id="area">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="jenis-kerusakan">Jenis Kerusakan</label>
                        <select class="form-control" id="jenis-kerusakan" name="jenis-kerusakan" multiple>
                            <?php foreach ($jenis_kerusakan as $jenis): ?>
                                <option value="<?= $jenis['id'] ?>"><?= $jenis['nama_jenisrusak'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row d-analisa d-none">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="jenisSelect">Analisa penyebab kerusakan</label>
                        <textarea class="form-control" rows="4" cols="50" id="analisa"></textarea>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Target Waktu (Jam)</label>
                        <input type="number" class="form-control" id="target_waktu">
                    </div>
                </div>
                <?php foreach ($pilihan_perbaikan as $pilper): ?>
                    <div class="col-md-perbaiki">
                        <div class="form-check d-flex justify-content-start mb-3">
                            <input class="form-check-input pilihan-perbaikan" type="radio"
                                value="<?= $pilper['id'] ?>"
                                id="<?= $pilper['id'] ?>"
                                name="pilihan_perbaikan" />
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

                <div class="col-md-6 p-alat d-none">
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
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="idPengajuan"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Nama Akun</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="namaAkun"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Jenis Alat</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="jenisAlat"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Model/Type</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="modelP"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Merk</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="merkP"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Unit Aplikasi</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="unitAplikasi"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Area</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="areaP"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Tanggal</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="tanggal"></option>
                        </select>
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
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="analisaP"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Target Waktu</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="waktuP"></option>
                        </select>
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
            <h4 class="mb-0-head">Perbaikan</h4>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="form-group col-md-12">
                    <h5 class="mb-2">Tipe Perbaikan</h5>
                    <div class="col-md-12">
                        <div class="custom-card compact">
                            <div class="table-container">
                                <div class="row">
                                    <div class="col-md-4">
                                        <table class="table custom-table">
                                            <tbody id="item-list-left">
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-4">
                                        <table class="table custom-table">
                                            <tbody id="item-list-center">
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-4">
                                        <table class="table custom-table">
                                            <tbody id="item-list-right">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <button type="button" class="btn btn-tipe mt-2" id="tambah-item-tipe">
                    <i class="fas fa-plus-circle"></i> Tambah Tipe Baru
                   </button>
                </div>
            </div>
        </div>
    </div>

        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="form-group col-md-12">
                    <h5 class="mb-2">Penggantian Komponen</h5>
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabel-item">
                                <tbody id="komponen-list">
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-tipe mt-2" id="tambah-komponen"><i class="fas fa-plus-circle"></i> Tambah Komponen</button>
                        <div class="input-komponen d-flex align-items-stretch mt-2">
                            <button type="button" class="btn btn-tipe2" id="tambah-itembaru">
                                <i class="fas fa-plus-circle"></i> Tambah Item Baru
                            </button>
                            <input type="text" id="add-dropdown" placeholder="Nama Item">
                            <input type="text" id="add-satuan" placeholder="Satuan">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6 equal-padding">
                <h5 class="mb-2 mt-2">Test & Trial</h5>
                <div>
                <!-- Ampere -->
                <div class="form-row ampere-fields mb-4">
                    <h6 class="mb-2">Hisapan Vacuum</h6>
                    <div class="row w-100 mb-2">
                        <div class="col-md-12 d-flex">
                            <div class="parameter-box bg-light border rounded-left d-flex align-items-center px-3" style="border-right: none !important;">
                                <span class="font-weight-bold">Parameter >-40CmHg</span>
                            </div>
                            <input type="number" class="form-control-ampere" placeholder="Terukur" id="ampere" style="flex-grow: 1;">
                        </div>
                    </div>
                </div>
                <!-- Suara -->
                <div class="form-row suara-checkbox mb-4">
                    <h6 class="mb-2">Suara</h6>
                    <div class="row w-100 mb-2">
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input test-suara" type="checkbox" value="sr1" id="sr1" />
                            <label class="form-check-label" for="sr1">Kasar</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input test-suara" type="checkbox" value="sr2" id="sr2" />
                            <label class="form-check-label" for="sr2">Halus</label>
                        </div>
                    </div>
                    </div>
                </div>
                <!-- Baut -->
                <div class="form-row baut-checkbox">
                    <h6 class="mb-2">Baut Pengikat</h6>
                    <div class="row w-100 mb-2">
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input test-baut" type="checkbox" value="bp1" id="bp1" />
                            <label class="form-check-label" for="bp1">Komplit</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input test-baut" type="checkbox" value="bp2" id="bp2" />
                            <label class="form-check-label" for="bp2">Kurang</label>
                        </div>
                    </div>
                    </div>
                    <div class="text-right mt-3">
                        <button type="button" class="btn btn-info btn-custom-width" id="btn-save-perbaiki">Simpan</button>
                    </div>
                </div>
                </div>
            </div>
                <div class="col-md-6 equal-padding">
                    <h5 class="mt-2 mb-2">Periode Perbaikan</h5>
                    <!-- Target -->
                    <div class="mb-2">
                        <input type="number" class="form-control" id="target" placeholder="Target">
                    </div>
                    <!-- Mulai -->
                    <div class="mb-2">
                        <label for="mulai">Mulai</label>
                        <input type="date" class="form-control" id="mulai" placeholder="Mulai">
                    </div>
                    <!-- Selesai -->
                    <div class="mb-2">
                        <label for="selesai">Selesai</label>
                        <input type="date" class="form-control" id="selesai" placeholder="Selesai">
                    </div>
                    <!-- Jeda -->
                    <div class="mb-2">
                        <input type="number" class="form-control" id="jeda" placeholder="Jeda">
                    </div>
                    <!-- Penyebab Jeda -->
                    <div class="mb-2">
                        <textarea class="form-control" rows="4" id="penyebab-jeda"  placeholder="Penyebab Jeda"></textarea>
                    </div>
                </div>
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

<!-- Modal History Unit -->
<div class="modal fade" id="pilihItem" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-gray-800" id="exampleModalLabel">Riwayat Laporan Pengajuan Perbaikan Alat
                </h5>
            </div>
            <div class="modal-body">
                <form id="filterForm" style="margin-top: -10px;">
                    <div class="row mb-1 align-items-end">
                        <!-- Date Dari -->
                        <div class="col-md-3">
                            <label for="dateFrom">Dari</label>
                            <input type="date" class="form-control date-dari" id="dateFrom" name="dateFrom">
                        </div>
                        <!-- Date Ke -->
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
                            <label for="namaAlatSelect">Pilih Alat</label>
                            <select class="form-control kendaraan-select" id="namaAlatSelect" name="alat">
                                <option value="">Pilih Alat</option>
                                <?php foreach ($daftar_alat as $item): ?>
                                    <option value="<?= $item['id'] ?>"><?= $item['nama_alat'] ?></option>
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
                                <th>Nama Alat</th>
                                <th>Lokasi</th>
                                <th>Jenis Kerusakan</th>
                                <th>Waktu</th>
                                <th>Status</th>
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

<div id="baseUrl" data-baseurl="<?= base_url() ?>"></div>
<div id="pageMessages"></div>

<!-- Bootstrap core JavaScript-->
<script src="<?= base_url() ?>/real/vendor/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>/real/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
        iaElements.forEach(function(element) {
            element.classList.toggle('active');
        });

        var isElements = document.querySelectorAll('.MES');
        isElements.forEach(function(element) {
            element.classList.toggle('show');
        });

        var iaElements = document.querySelectorAll('.MEPP');
        iaElements.forEach(function(element) {
            element.classList.toggle('active');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleClasses();
    });
</script>

</body>

</html>