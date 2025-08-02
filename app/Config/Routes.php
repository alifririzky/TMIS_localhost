<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'TripilarController::index');
$routes->get('/TA/(:any)', 'TripilarController::tripilar/$1');

//Login
$routes->post('/login-user', 'TripilarController::login');
$routes->get('/logout-user', 'TripilarController::logout');

// Dashboard
$routes->get('/get-data-logbook', 'TripilarController::getDataLogbook');
$routes->get('/get-data-logbook', 'TripilarController::getDataLogSidebar');
$routes->get('/getUserSession', 'TripilarController::getUserSession');
$routes->get('get-reminder-pemeriksaan-mesin', 'TripilarController::getReminderPemeriksaanMesin');


// Oto Kendaraan
$routes->get('/data-kendaraan', 'TripilarController::getDataTableKendaraan');
$routes->post('/tambah-ceklis-kendaraan', 'TripilarController::tambahCeklisKendaraan');
$routes->get('/export-data-history-today', 'TripilarController::exportDataHistoryToday');

// History data
$routes->get('/get-data-history-all', 'TripilarController::getDataHistoryAll');
$routes->post('/cek-data-history', 'TripilarController::cekDataHistory');
$routes->post('/cek-data-history-id', 'TripilarController::cekDataHistoryIdKendaraan');
$routes->get('/get-detail-ceklis', 'TripilarController::getDetailCeklis');
$routes->post('/data-detail-ceklis-view', 'TripilarController::detailCeklisView');

// Peralatan Mesin
$routes->get('/data-peralatan', 'TripilarController::getDataTablePeralatan');
$routes->post('/tambah-peralatan', 'TripilarController::tambahPeralatan');
$routes->post('/edit-peralatan', 'TripilarController::editPeralatan');
$routes->post('/delete-peralatan', 'TripilarController::deletePeralatan');

// Pengajuan Perbaikan Alat
$routes->post('/data-alat-mesin', 'TripilarController::getDataAlatMesin');
$routes->post('/data-jenis-mesin', 'TripilarController::getDataJenisMesin');
$routes->post('/cek-data-pengajuan', 'TripilarController::cekDataPengajuan');
$routes->post('/tambah-pengajuan-perbaikan', 'TripilarController::tambahDataPengajuan');

// Perbaikan Alat
$routes->post('/cek-data-perbaikan', 'TripilarController::cekDataPerbaikan');
$routes->post('/data-pengajuan-pertanggal', 'TripilarController::getDataPengajuanPertanggal');
$routes->post('/data-history-perid', 'TripilarController::getDataPengajuanPerId');
$routes->post('/tambah-perbaikan', 'TripilarController::tambahDataPerbaikan');

// Pemeliharaan Alat
$routes->get('/data-alat-by-lokasi', 'TripilarController::getDataAlatByLokasi');
$routes->post('/cek-laporan-pemeliharaan', 'TripilarController::cekLaporanPemeiharaan');
$routes->post('/tambah-pemeiliharaan-peralatan', 'TripilarController::tambahPemeiharaanPeralatan');
$routes->get('/get-alat-belum-dipelihara', 'TripilarController::getAlatBelumDipelihara');

// History PP
$routes->get('/get-data-history-pp', 'TripilarController::getDataHistoryPP');
$routes->post('/cek-data-historypp-date', 'TripilarController::cekDataHistoryPPDate');
$routes->post('/cek-data-historypp-id-alat', 'TripilarController::cekDataHistoryPPAlat');

$routes->get('/get-detail-perbaikan', 'TripilarController::getDataDetailPerbaikan');
$routes->post('/data-history-pengajuan-perbaikan', 'TripilarController::getDataPengajuanPerbaikan');

// Laporan Operasional Mesin
$routes->post('/tambah-laporan-operasional-boiler', 'TripilarController::tambahLaporanOperasionalBoiler');
$routes->post('/tambah-laporan-operasional-genset', 'TripilarController::tambahLaporanOperasionalGenset');
$routes->get('/get-riwayat-boiler', 'TripilarController::getRiwayatBoiler');
$routes->get('/get-riwayat-genset', 'TripilarController::getRiwayatGenset');
$routes->get('get-detail-boiler/(:num)/(:segment)', 'TripilarController::getDetailBoiler/$1/$2');
$routes->get('/detail_genset', 'TripilarController::detailGenset');
//$routes->get('/get-riwayat-operasional', 'TripilarController::getRiwayatOperasional');

// Laporan Pemeriksaan Mesin
$routes->post('/tambah-laporan-pemeriksaan-kompresor', 'TripilarController::tambahLaporanPemeriksaanKompresor');
$routes->post('/tambah-laporan-pemeriksaan-pengering', 'TripilarController::tambahLaporanPemeriksaanPengering');
$routes->get('/detail_pemermesin', 'TripilarController::detailPemermesinView');
$routes->get('/get-detail-pemermesin', 'TripilarController::getDetailPemermesin');
$routes->get('/get-riwayat-pemeriksaan-mesin', 'TripilarController::getRiwayatPemeriksaanMesin');

// Laporan Ceklist Perangkat
$routes->post('/tambah-laporan-ceklist-boilclave', 'TripilarController::tambahLaporanCeklistBoilcave');
$routes->get('/get-items-boilclave', 'TripilarController::getItems');
$routes->get('/get-riwayat-ceklist', 'TripilarController::getRiwayatCeklist');
$routes->get('/detail-riwayat', 'TripilarController::detailRiwayatView');
$routes->get('/get-detail-riwayat', 'TripilarController::getDetailRiwayat');

//Debug Koneksi DB
$routes->get('test/cobaDB', 'TestCtrl::cobaDB');
$routes->get('test/helloTest', 'TestCtrl::HelloTest');

