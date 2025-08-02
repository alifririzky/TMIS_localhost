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
					<h1 class="text-judul mb-0">Operasional Mesin</h1>
				</div>
				<div class="col-md-6 d-flex justify-content-end">
					<a class="tambah text-asli btn-sm btn-icon-split mr-2" id="btn-boiler"
						style="background-color: #436054; cursor: pointer;" title="Tambah Laporan">
						<span class="icon" style="color: #fff;">
							<i class="fas fa-plus-circle"></i>
						</span>
						<span class="text">Boiler</span>
					</a>

					<a class="tambah text-asli btn-sm btn-icon-split" id="btn-genset"
						style="background-color: #436054; cursor: pointer;" title="Tambah Laporan">
						<span class="icon" style="color: #fff;">
							<i class="fas fa-plus-circle"></i>
						</span>
						<span class="text">Genset</span>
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

	<div class="card shadow mb-4 d-none" id="genset">
		<div class="card-body">
			<div class="row">
				<div class="col-md-12">
					<h1 class="text-judul mb-0 mr-2">Laporan Harian Operasional Genset</h1>
				</div>
			</div>
			<div class="row mt-2">
				<div class="col-md-3">
					<div class="form-group">
						<label for="lokasi-genset">Lokasi</label>
						<select class="form-control" id="lokasi-genset" name="id_lokasi">
							<option value="">Pilih Lokasi</option>
							<?php foreach ($lokasi as $item): ?>
								<option value="<?= $item['id'] ?>"><?= $item['nama_lokasi'] ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
				<div class="col-md-3" id="kondisi-container">
					<div class="form-group">
						<label for="operasiSelect">Kondisi Operasi Genset</label>
						<select class="form-control" id="gen_operasi" name="gen_operasi">
							<option value="">Pilih Kondisi Operasi</option>
							<option value="dijalankan">Dijalankan</option>
							<option value="dipanaskan">Dipanaskan</option>
						</select>
					</div>
				</div>
				<div class="col-md-3" id="tanggal-container">
					<div class="form-group">
						<label for="tanggalSelect">Tanggal Operasi</label>
						<input type="date" class="form-control" id="gen_tanggaloperasi" name="gen_tanggaloperasi">
					</div>
				</div>
				<div class="col-md-3" id="jam-container">
					<div class="form-group">
						<label for="jamSelect">Jam Operasi</label>
						<input type="time" class="form-control" id="gen_jam" name="gen_jam">
					</div>
				</div>
			</div>
		</div>
		<div id="form-genset" class="row mt-4">
            <div class="col-md-12">
                <table class="table table-bordered" id="genset-table">
                    <thead>
                        <tr>
                            <th colspan="2">Pengukur Waktu</th>
                            <th rowspan="2">RPM</th>
                            <th rowspan="2">Freq (Hz)</th>
                            <th colspan="3">Tegangan (V)</th>
                        </tr>
                        <tr>
                            <th>Awal</th>
                            <th>Akhir</th>
                            <th>R</th>
                            <th>S</th>
                            <th>T</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <td><input type="text" class="form-control" name="gen_pengukurwaktu_awal" placeholder="Awal"></td>
                            <td><input type="text" class="form-control" name="gen_pengukurwaktu_akhir" placeholder="Akhir"></td>

                            <td><input type="text" class="form-control" name="gen_rpm" placeholder="RPM"></td>

                            <td><input type="text" class="form-control" name="gen_frekuensi" placeholder="Freq (Hz)"></td>

                            <td><input type="text" class="form-control" name="gen_tegangan_r" placeholder="R"></td>
                            <td><input type="text" class="form-control" name="gen_tegangan_s" placeholder="S"></td>
                            <td><input type="text" class="form-control" name="gen_tegangan_t" placeholder="T"></td>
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

	<div class="card shadow mb-4 d-none boiler-report" id="boiler">
		<div class="card-body">
			<div class="row">
				<div class="col-md-12">
					<h1 class="text-judul mb-0 mr-2">Laporan Harian Operasional Boiler</h1>
				</div>
			</div>
			<div class="row mt-2">
				<div class="col-md-6">
					<div class="form-group">
						<label for="boilerSelect">Boiler</label>
						<select class="form-control" id="boilerSelect" name="boiler">
							<option value="">Pilih Boiler</option>
							<?php foreach ($data_boiler as $item): ?>
								<option value="<?= $item['id_boiler'] ?>"><?= $item['nama_boiler'] ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
					<div class="col-md-3" id="shift-container">
						<div class="form-group">
							<label for="shiftSelect">Shift</label>
							<select class="form-control" id="shiftSelect" name="shift">
								<option value="">Pilih Shift</option>
								<?php foreach ($data_shift as $item): ?>
									<option value="<?= $item['id_shift'] ?>"><?= $item['nama_shift'] ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="col-md-3" id="date-container">
						<div class="form-group">
							<label for="dateSelect">Tanggal Operasi</label>
							<input type="date" class="form-control" id="bo_tanggaloperasi" name="tanggaloperasi">
						</div>
					</div>
				</div>
			</div>	
		<div id="form-boiler" class="mt-4">
			<div class="col-md-12">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>ITEM</th>
							<th>Nilai</th>
							<th>Total</th>
						</tr>
					</thead>
					<tbody>
						<!-- Bahan Bakar -->
						<tr>
							<td>Bahan Bakar (kg)</td>
							<td><input type="text" class="form-control" name="bo_bahanbakar" placeholder="Masukkan nilai"></td>
							<td><input type="text" class="form-control" name="bo_total_bahanbakar" readonly></td>
						</tr>

						<!-- Bottom Ash -->
						<tr>
							<td>Bottom Ash (kg)</td>
							<td><input type="text" class="form-control" name="bo_bottomash" placeholder="Masukkan nilai"></td>
							<td><input type="text" class="form-control" name="bo_total_bottomash" readonly></td>
						</tr>

						<!-- % Bottom Ash / Bahan Bakar -->
						<tr>
							<td>% Bottom Ash / Bahan Bakar</td>
							<td><input type="text" class="form-control" name="bo_bottomashpercent" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Pemakaian Air / Posisi Flow Meter -->
						<tr>
							<td rowspan="3">Pemakaian Air / Posisi Flow Meter (M<sup>2</sup>)</td>
							<td>Awal: <input type="text" class="form-control" name="bo_awal_flowmeter" placeholder="Masukkan nilai"></td>
							<td rowspan="3"><input type="text" class="form-control" name="bo_total_flowmeter" readonly></td>
						</tr>
						<tr>
							<td>Akhir: <input type="text" class="form-control" name="bo_akhir_flowmeter" placeholder="Masukkan nilai"></td>
						</tr>
						<tr>
							<td>Jumlah: <input type="text" class="form-control" name="bo_jumlah_flowmeter" placeholder="Masukkan nilai"></td>
						</tr>

						<!-- Bahan Bakar / Steam -->
						<tr>
							<td>Bahan Bakar / Steam (kg/M<sup>2</sup>)</td>
							<td><input type="text" class="form-control" name="bo_steam" placeholder="Masukkan nilai"></td>
							<td><input type="text" class="form-control" name="bo_total_steam" readonly></td>
						</tr>

						<!-- Putaran Chain Grate -->
						<tr>
							<td>Putaran Chain Grate (rpm)</td>
							<td><input type="text" class="form-control" name="bo_chaingrate" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Tekanan -->
						<tr>
							<td rowspan="3">Tekanan (bar)</td>
							<td>Boiler: <input type="text" class="form-control" name="bo_tekananboiler" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Steam Header: <input type="text" class="form-control" name="bo_tekanansteam" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Autoclave: <input type="text" class="form-control" name="bo_tekananautoclave" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Suhu Feed Water -->
						<tr>
							<td rowspan="3">Suhu Feed Water (°C)</td>
							<td>Output: <input type="text" class="form-control" name="bo_suhuoutput" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Input: <input type="text" class="form-control" name="bo_suhuinput" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Selisih (∆T): <input type="text" class="form-control" name="bo_selisihsuhu" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Frekuensi -->
						<tr>
							<td rowspan="2">Frekuensi (Hz)</td>
							<td>FD (Forced Draft): <input type="text" class="form-control" name="bo_frekuensifd" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>ID (Induced Draft): <input type="text" class="form-control" name="bo_frekuensiid" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Setelan Boiler -->
						<tr>
							<td rowspan="2">Setelan Boiler</td>
							<td>Hidup (bar): <input type="text" class="form-control" name="bo_setelanhidup" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Mati (bar): <input type="text" class="form-control" name="bo_setelanmati" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Blowdown -->
						<tr>
							<td>Blowdown</td>
							<td>Kali (detik): <input type="text" class="form-control" name="bo_blowdown" placeholder="Masukkan nilai"></td>
							<td><input type="text" class="form-control" name="bo_totalblowdown" readonly></td>
						</tr>

						<!-- Boiler Berhenti -->
						<tr>
							<td>Boiler Berhenti (menit)</td>
							<td><input type="text" class="form-control" name="bo_boilerstop" placeholder="Masukkan nilai"></td>
							<td><input type="text" class="form-control" name="bo_totalboilerstop" readonly></td>
						</tr>

						<!-- Softener -->
						<tr>
							<td>Softener</td>
							<td>Hardness (ppm): <input type="text" class="form-control" name="bo_softener" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Air Boiler -->
						<tr>
							<td>Air Boiler</td>
							<td>pH: <input type="text" class="form-control" name="bo_airboiler" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Pemakaian -->
						<tr>
							<td rowspan="3">Pemakaian</td>
							<td>SCT (I): <input type="text" class="form-control" name="bo_pemakaianscti" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>BWT (II): <input type="text" class="form-control" name="bo_pemakaianbwtii" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Garam (kg): <input type="text" class="form-control" name="bo_pemakaiangaram" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>

						<!-- Persediaan -->
						<tr>
							<td rowspan="4">Persediaan</td>
							<td>SCT (I): <input type="text" class="form-control" name="bo_persediaanscti" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>BWT (II): <input type="text" class="form-control" name="bo_persediaanbwtii" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Garam (kg): <input type="text" class="form-control" name="bo_persediaangaram" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Bahan Bakar (ton): <input type="text" class="form-control" name="bo_persediaanbahanbakar" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<!-- Hour Meter -->
						<tr>
							<td rowspan= "2"> Hour Meter (jam)</td>
							<td>Awal: <input type="text" class="form-control" name="bo_hourmeterawal" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
						<tr>
							<td>Akhir: <input type="text" class="form-control" name="bo_hourmeterakhir" placeholder="Masukkan nilai"></td>
							<td></td>
						</tr>
					</tbody>
				</table>

			<div class="row mt-4">
				<div class="col-md-12">
					<div class="form-group">
						<label for="permasalahan">Permasalahan</label>
						<textarea class="form-control" id="bo_lapmasalah" name="bo_lapmasalah" rows="4" placeholder="Masukkan permasalahan yang terjadi"></textarea>
					</div>
				</div>
			</div>

			<div class="row mt-4">
				<div class="col-md-12">
					<button type="submit" class="btn btn-info text-asli" id="saveReportButton">Simpan Laporan</button>
				</div>
			</div>	
		</div>
	</div>
</div>

<div class="modal fade" id="riwayatModal" tabindex="-1" role="dialog" aria-labelledby="riwayatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-gray-800" id="riwayatModalLabel">Riwayat Operasional Mesin</h5>
            </div>
            <div class="modal-body">
                <form id="filterRiwayatForm" style="margin-top: -10px">
                    <div class="row mb-2 align-items-end">

                        <div class="col-md-3">
                            <label for="filterDateFrom">Dari</label>
                            <input type="date" class="form-control date-dari" id="filterDateFrom">
                        </div>

                        <div class="col-md-3">
                            <label for="filterDateTo">Ke</label>
                            <input type="date" class="form-control date-kealt" id="filterDateTo">
                        </div>

                        <div class="col-md-3">
                            <label for="filterJenisMesin">Pilih Jenis Mesin</label>
                            <select class="form-control filterJenisMesinOper" id="filterJenisMesin">
                                <option value="boiler">Boiler</option>
                                <option value="genset">Genset</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" id="btnPeriksa">
                                Periksa
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive" id="tableBoiler" style="display: none;">
					<table class="table table-bordered table-sm" id="riwayatBoilerTable" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th>No</th>
								<th>Nama Boiler</th>
								<th>Tanggal Operasi</th>
								<th>Shift1</th>
								<th>Shift2</th>
								<th>Shift3</th>
								<th></th>
								<th></th>
							</tr>
						</thead>
						<tbody>

						</tbody>
					</table>
				</div>

                <div class="table-responsive" id="tableGenset" style="display: none;">
                    <table class="table table-bordered table-sm" id="riwayatGensetTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Genset</th>
                                <th>Lokasi</th>
                                <th>Tanggal Operasi</th>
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
<!-- End of Main Content -->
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

<script src="<?= base_url() ?>TripilarJs/me_operasional_mesin_view.js"></script>

<script>
	function toggleClasses() {
		var iaElements = document.querySelectorAll('.UT');
		iaElements.forEach(function(element) {
			element.classList.toggle('active');
		});

		var isElements = document.querySelectorAll('.ME');
		isElements.forEach(function(element) {
			element.classList.toggle('show');
		});

		var iaElements = document.querySelectorAll('.MEPB');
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