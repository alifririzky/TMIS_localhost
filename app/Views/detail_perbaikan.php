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
                    <h5 class="card-title mb-0 mr-2">Detail Pengajuan Dan Perbaikan Alat</h5>
                    <h5 class="card-title mb-0 mr-2"><?= $data_alat['nama_alat']; ?></h5>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-8">
                    <h5 class="card-title mb-0 mr-2">Detail Pengajuan</h5>
                </div>
            </div>

            <div class="row mt-4 p-detail">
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
                        <label for="jenisSelect">Tanggal Pengajuan</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="tanggal"></option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row mt-4 p-kerusakan">
                <?php foreach ($jenis_kerusakan as $jenis): ?>
                    <div class="col-md-cekrusak">
                        <img id="j<?= $jenis['id']; ?>" src="" class="gambar-logo" />
                        <p style="display: inline-block;"><?= $jenis['nama_jenisrusak']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="row mt-4 p-detail-2">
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

            <div class="row mt-4 p-analisa">
                <?php foreach ($pilihan_perbaikan as $pilper): ?>
                    <div class="col-md-cekperbaiki">
                        <img id="p<?= $pilper['id']; ?>" src="" class="gambar-logo" />
                        <p style="display: inline-block;"><?= $pilper['nama_pilihperbaiki']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="row mt-4">
                <div class="col-md-8">
                    <h5 class="card-title mb-0 mr-2">Detail Perbaikan</h5>
                </div>
            </div>

            <div class="row mt-4 p-detail">
                <div class="col-md-3 perbaikan-id">
                    <div class="form-group">
                        <label for="jenisSelect">No. Perbaikan</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="idPerbaikan"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="jenisSelect">Lokasi Alat</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="lokasiAlat"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 perbaikan-tgl">
                    <div class="form-group">
                        <label for="jenisSelect">Tanggal Perbaikan</label>
                        <select class="form-control no-arrow" id="areaSelect" disabled>
                            <option id="tanggalPerbaikan"></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="tipePerbaikan">Tipe Perbaikan</label>
                        <select class="form-control no-arrow" id="tipePerbaikanSelect" disabled>
                            <option id="tipePerbaikanOption"></option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-8">
                    <h5 class="card-title mb-0 mr-2">Penggantian Komponen</h5>
                </div>
            </div>

            <div class="row mt-4 p-detail">

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Nama Komponen</label>
                        <div id="komponen-nama"></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Type / Ukuran</label>
                        <div id="komponen-ukuran"></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Merk</label>
                        <div id="komponen-merk"></div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Jumlah & Satuan</label>
                        <div id="komponen-jumlahsatuan"></div>
                    </div>
                </div>
            </div>

                <div class="row mt-4">
                    <div class="col-md-8">
                        <h5 class="card-title mb-0 mr-2">Test & Trial</h5>
                    </div>
                </div>

                <div class="row mt-4 p-detail">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="ampere">Ampere</label>
                            <select class="form-control no-arrow" id="ampere" disabled>

                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="suaraOption">Suara</label>
                            <select class="form-control no-arrow" id="suaraOption" disabled>
                                <option id="suaraOutput"></option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="bautOption">Baut Pengikat</label>
                            <select class="form-control no-arrow" id="bautOption" disabled>
                                <option id="bautOutput"></option>
                            </select>
                        </div>
                    </div>
                </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <h5 class="mb-2">Periode Perbaikan</h5>
                </div>

                <div class="col-md-3">
                    <label for="target">Target</label>
                    <input type="text" class="form-control" id="target" disabled>
                </div>
                <div class="col-md-3">
                    <label for="mulai">Mulai</label>
                    <input type="date" class="form-control" id="mulai" disabled>
                </div>
                <div class="col-md-3">
                    <label for="jeda">Jeda</label>
                    <input type="text" class="form-control" id="jeda" disabled>
                </div>
                <div class="col-md-3">
                    <label for="selesai">Selesai</label>
                    <input type="date" class="form-control" id="selesai" disabled>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <label for="penyebab-jeda">Penyebab Jeda</label>
                    <textarea class="form-control" rows="4" cols="50" id="penyebab-jeda" disabled></textarea>
                </div>
            </div>


                
            </div>
        </div>
    </div>
    </body>


    <div id="baseUrl" data-baseurl="<?= base_url() ?>"></div>
    <div id="idPP" data-id_pp="<?= $id_pp; ?>"></div>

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

    <script src="<?= base_url() ?>TripilarJs/detail_perbaikan_view.js"></script>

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