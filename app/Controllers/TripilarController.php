<?php

namespace App\Controllers;

use App\Models\CeklisModel;
use App\Models\HistoryUnitModel;
use App\Models\LogAksiModel;
use App\Models\LogFiturModel;
use App\Models\LokasiModel;
use App\Models\MeHistorylpModel;
use App\Models\MeHistorypmbDetailModel;
use App\Models\MeHistorypmbModel;
use App\Models\MeHistoryppModel;
use App\Models\MeJenisAlatModel;
use App\Models\MeJenisKerusakanModel;
use App\Models\MeLokasiModel;
use App\Models\MePeralatanModel;
use App\Models\MePilihanPerbaikanModel;
use App\Models\MeHistoryBoilModel;
use App\Models\MeBoilerModel;
use App\Models\MeHistoryGenModel;
use App\Models\MeHistoryKompModel;
use App\Models\MeHistoryPengeModel;
use App\Models\MeHistoryCekbaModel;
use App\Models\MeBoilclaveModel;
use App\Models\MeShiftModel;
use App\Models\UserLogbookModel;
use App\Models\UserModel;
use App\Models\OtoKendaraanModel;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TripilarController extends BaseController
{

    public function index()
    {
        return view('auth/login');
    }

    public function checkAccess($segment, $userRole)
    {
        $userRole = strtolower($userRole);

        // Menu yang dapat diakses berdasarkan role
        $accessControl = [
            'admin' => ['dash', 'oKed', 'mPer', 'mPerPer', 'mPemAla', 'mPemMes', 'mChePer', 'mOpeMes', 'logbook'],
            'otomotif' => ['dash', 'oKed'],
            'mekanik' => ['dash', 'mPer', 'mPerPer', 'mPemAla'],
            'utilitas' => ['dash', 'mPemMes', 'mChePer', 'mOpeMes']
        ];

        if (!isset($accessControl[$userRole])) {
            return view('errors/forbidden');
        }

        if (!in_array($segment, $accessControl[$userRole])) {
            return view('errors/forbidden');
        }

        switch ($segment) {
            case 'dash':
                return view('dashboard');
            case 'oKed':
                return $this->getDataCeklis();
            case 'mPer':
                return $this->getDataLokasi();
            case 'mPerPer':
                return $this->getLokasiAlat();
            case 'mPemAla':
                return $this->getLokasiPemeliharaan();
            case 'mPemMes':
                return $this->getPemeriksaanMesin();
            case 'mChePer':
                return $this->getCeklisPerangkat();
            case 'mOpeMes':
                return $this->getOperasionalMesin();
            case 'logbook':
                return $this->getDataLogbook();
            default:
                return view('errors/404');
        }
    }

    public function Tripilar()
    {
        $segment = $this->request->uri->getSegment(2);
        $userRole = session('userRole');

        return $this->checkAccess($segment, $userRole);
    }

    /**
     * PostgreSQL Login
     */
    public function login()
    {
        if ($this->request->isAJAX()) {
            $jsonData = $this->request->getJSON();
            $email = $jsonData->email;
            $password = md5($jsonData->password);
            $model = new UserModel();
            $user = $model->where('email', $email)->first();

            if ($user && $password === $user['password']) {
                session()->set([
                    'isLoggedIn' => true,
                    'userID' => $user['id'],
                    'userRole' => strtolower($user['role']),
                    'userName' => $user['user_name'],
                    'userEmail' => $user['email'],
                    'userPassword' => $user['password'],
                ]);

                $response = [
                    'status' => 'success',
                    'message' => 'Login berhasil',
                    'redirect' => '/TA/dash'
                ];
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Email dan password salah'
                ];
            }
            return $this->response->setJSON($response);
        }
    }

    // Log Out
    public function logout()
    {
        session()->destroy();
        return view('auth/login');
    }

    // Dashboard
    public function getUserSession()
    {
        if (session()->has('isLoggedIn') && session('isLoggedIn')) {
            return $this->response->setJSON([
                'isLoggedIn' => true,
                'userName' => session('userName'),
                'userRole' => ucfirst(session('userRole'))
            ]);
        }
        return $this->response->setJSON(['isLoggedIn' => false]);
    }


    public function getDataLogbook()
    {
        $modelLogbook = new UserLogbookModel();
        $modelUser = new UserModel();
        $modelFitur = new LogFiturModel();
        $modelAksi = new LogAksiModel();
        $dataLogbook = $modelLogbook->findAll();

        $data = [];

        $dataLogbook = array_reverse($dataLogbook);
        foreach ($dataLogbook as $value) {
            $dataUser = $modelUser->where('id', $value['user_id'])->first();
            $dataFitur = $modelFitur->where('fitur_key', $value['fitur_key'])->first();
            $dataAksi = $modelAksi->where('aksi_key', $value['aksi_key'])->first();

            $data[] = [
                'id' => $value['id'],
                'user_name' => $dataUser['user_name'] ?? null,
                'role' => $dataUser['role'] ?? null,
                'fitur_name' => $dataFitur['fitur_name'] ?? null,
                'aksi_name' => $dataAksi['aksi_name'] ?? null
            ];
        }

        return $this->response->setJSON(['data' => $data]);
    }


    // [OTOMOTIF]
    // Data Table Kendaraan 
    public function getDataCeklis()
    {
        $kendaraanModel = new OtoKendaraanModel();
        $modalCeklis = new CeklisModel();

        $data['daftar_ceklis'] = $modalCeklis->findAll();
        $data['kendaraan'] = $kendaraanModel->findAll();

        $data['jumlah'] = ceil(count($data['daftar_ceklis']) / 3);

        return view('oto_kendaraan', $data);
    }

    public function getDataTableKendaraan()
    {
        $modelKendaraan = new OtoKendaraanModel();
        $historyModel = new HistoryUnitModel();
        $dataKendaraan = $modelKendaraan->findAll();

        $today = date('Y-m-d');

        $data = [];

        $dataKendaraan = array_reverse($dataKendaraan);
        foreach ($dataKendaraan as $value) {
            $statusColor = 'red';
            $statusText = 'Kosong';
            $idHu = '';
            $latestCeklis = $historyModel->where('id_kendaraan', $value['id_kendaraan'])
                ->where('DATE(hu_tanggal)', $today)
                ->first();

            if ($latestCeklis) {
                $statusColor = 'green';
                $statusText = 'Selesai';
                $idHu = $latestCeklis['id'];
            }

            $data[] = [
                'id_kendaraan' => $value['id_kendaraan'],
                'nama_kendaraan' => $value['nama_kendaraan'],
                'kapasitas_kendaraan' => $value['kapasitas_kendaraan'],
                'status_color' => $statusColor,
                'status_text' => $statusText,
                'id_hu' => $idHu
            ];
        }

        return $this->response->setJSON(['data' => $data]);
    }

    public function tambahCeklisKendaraan()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modalHistoryUnit = new HistoryUnitModel();
        $modelLogbook = new UserLogbookModel();
        $request = $this->request->getJSON();
        $today = date('Y-m-d');
        $year = date('y');
        $month = date('m');

        $checkDuplicate = $modalHistoryUnit->where('id_kendaraan', $request->id_kendaraan)
            ->where('DATE(hu_tanggal)', $today)
            ->first();

        if ($checkDuplicate) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data untuk kendaraan ini sudah ada hari ini']);
        }

        $lastIdNumber = $modalHistoryUnit->countAllResults() + 1;
        $id_hu = 'HU' . str_pad($lastIdNumber, 3, '0', STR_PAD_LEFT);

        $hc_detail = json_encode($request->hc_detail);

        $data = [
            'id' => $id_hu,
            'id_kendaraan' => $request->id_kendaraan,
            'hu_detail' => $hc_detail,
            'hu_totaljam' => $request->hc_totaljam,
            'hu_jamhari' => $request->hc_jamhari,
            'hu_tanggal' => date('Y-m-d H:i:s'),
        ];

        // User Logbook
        $existingLogs = $modelLogbook->like('id', "LOG/$year/$month/", 'after')->findAll();

        $maxNumber = 0;
        if ($existingLogs) {
            foreach ($existingLogs as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }

        $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
        $newId = "LOG/$year/$month/$newNumber";

        $data2 = [
            'id' => $newId,
            'user_id' => session('userID'),
            'fitur_key' => 1,
            'aksi_key' => 1
        ];

        $add = $modalHistoryUnit->insert($data);
        $add2 = $modelLogbook->insert($data2);

        if (!$add && !$add2) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }

    public function getDataHistoryAll()
    {
        $kendaraanModel = new OtoKendaraanModel();
        $historyModel = new HistoryUnitModel();

        $historyData = $historyModel->findAll();

        $combinedData = [];

        $historyData = array_reverse($historyData);
        foreach ($historyData as $history) {
            $kendaraanData = $kendaraanModel->where('id_kendaraan', $history['id_kendaraan'])->first();
            if ($kendaraanData) {
                $combinedData[] = [
                    'id_kendaraan' => $history['id_kendaraan'],
                    'nama_kendaraan' => $kendaraanData['nama_kendaraan'],
                    'id_ceklis' => $history['id'],
                    'hu_tanggal' => $history['hu_tanggal']
                ];
            }
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function cekDataHistory()
    {
        $request = $this->request->getJSON();
        $kendaraanModel = new OtoKendaraanModel();
        $historyModel = new HistoryUnitModel();

        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        $historyData = $historyModel->where("DATE(hu_tanggal) BETWEEN '$dateFrom' AND '$dateTo'")
            ->findAll();


        $combinedData = [];

        foreach ($historyData as $history) {
            $kendaraanData = $kendaraanModel->where('id_kendaraan', $history['id_kendaraan'])->first();
            if ($kendaraanData) {
                $combinedData[] = [
                    'id_kendaraan' => $history['id_kendaraan'],
                    'nama_kendaraan' => $kendaraanData['nama_kendaraan'],
                    'id_ceklis' => $history['id'],
                    'hu_tanggal' => $history['hu_tanggal']
                ];
            }
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function cekDataHistoryIdKendaraan()
    {
        $request = $this->request->getJSON();
        $kendaraanModel = new OtoKendaraanModel();
        $historyModel = new HistoryUnitModel();

        $idKendaraan = $request->id_kendaraan;

        $historyData = $historyModel->where('id_kendaraan', $idKendaraan)->findAll();

        $combinedData = [];

        foreach ($historyData as $history) {
            $kendaraanData = $kendaraanModel->where('id_kendaraan', $history['id_kendaraan'])->first();
            if ($kendaraanData) {
                $combinedData[] = [
                    'id_kendaraan' => $history['id_kendaraan'],
                    'nama_kendaraan' => $kendaraanData['nama_kendaraan'],
                    'id_ceklis' => $history['id'],
                    'hu_tanggal' => $history['hu_tanggal']
                ];
            }
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function getDetailCeklis()
    {
        $id_hu = $this->request->getGet('dataId');
        $daftarCeklis = new CeklisModel();
        $historyModel = new HistoryUnitModel();
        $kendaraanModel = new OtoKendaraanModel();

        $dataId = $historyModel->where('id', $id_hu)->first();

        $data['id_hu'] = $id_hu;
        $data['detail_kendaraan'] = $kendaraanModel->where('id_kendaraan', $dataId['id_kendaraan'])->first();
        $data['waktu'] = $dataId['hu_tanggal'];
        $data['daftar_ceklis'] = $daftarCeklis->findAll();
        $data['jumlah'] = ceil(count($data['daftar_ceklis']) / 3);

        return view('detail_ceklis', $data);
    }

    public function detailCeklisView()
    {
        $request = $this->request->getJSON();
        $id_hu = $request->id_hu;
        $historyModel = new HistoryUnitModel();

        $dataHistory = $historyModel->where('id', $id_hu)->first();

        $data = [
            'ceklis' => $dataHistory['hu_detail'],
            'total_jam' => $dataHistory['hu_totaljam'],
            'jam_hari' => $dataHistory['hu_jamhari']
        ];

        return $this->response->setJSON(['data' => $data]);
    }

    public function exportDataHistoryToday()
    {
        $status = $this->request->getGet('status');
        $dateExport = $this->request->getGet('dateExport');
        $ceklisModel = new CeklisModel();
        $kendaraanModel = new OtoKendaraanModel();
        $historyModel = new HistoryUnitModel();
        date_default_timezone_set('Asia/Jakarta');

        $today = date('Y-m-d');

        $spreadsheet = new Spreadsheet();
        $activeWorksheet = $spreadsheet->getActiveSheet();

        // Headerrr
        $activeWorksheet->setCellValue('B4', 'No Dok.');
        $activeWorksheet->setCellValue('E4', 'Hari/Tanggal');

        if ($status == 1) {
            $activeWorksheet->setCellValue('I4', $dateExport);
        } else {
            $activeWorksheet->setCellValue('I4', $today);
        }

        $activeWorksheet->mergeCells('E4:H4');
        $activeWorksheet->mergeCells('I4:L4');

        $activeWorksheet->setCellValue('B6', 'NO');
        $activeWorksheet->mergeCells('B6:B7');

        $activeWorksheet->setCellValue('C6', 'Unit');
        $activeWorksheet->mergeCells('C6:D6');

        $activeWorksheet->setCellValue('E6', 'Cek (Normal atau Kurang)');

        $activeWorksheet->setCellValue('C7', 'Nama Kendaraan');
        $activeWorksheet->setCellValue('D7', 'Kapasitas(ton)');

        $row = 7;
        $col = 'E';
        $lastColumn = '';
        $dataCeklis = $ceklisModel->findAll();
        foreach ($dataCeklis as $index => $data) {
            $activeWorksheet->setCellValue($col . $row, $data['cek_nama']);
            $lastColumn = $col;
            $col++;
        }
        $activeWorksheet->mergeCells('E6:' . $lastColumn . '6');

        $activeWorksheet->setCellValue($col . '6', 'Hour Meter (Jam)');
        $activeWorksheet->setCellValue($col . '7', 'Total Jam');
        $jamToColumn = $col;
        $col++;
        $activeWorksheet->setCellValue($col . '7', 'Jam/Hari');
        $jamHaColumn = $col;
        $activeWorksheet->mergeCells($jamToColumn . '6:' . $jamHaColumn . '6');

        for ($column = 'B'; $column <= $col; $column++) {
            $activeWorksheet->getStyle($column . '6:' . $column . '7')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        for ($column = 'D'; $column <= $lastColumn; $column++) {
            $activeWorksheet->getStyle($column . '7')->getAlignment()->setTextRotation(90);
            $activeWorksheet->getStyle($column . '7')->getAlignment()->setVertical(Alignment::VERTICAL_BOTTOM)->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }
        $activeWorksheet->getStyle($col . '7')->getAlignment()->setTextRotation(90);


        // Isi
        $No = 1;
        $line = 8;
        $endLine = '';
        $dataKendaraan = $kendaraanModel->findAll();
        foreach ($dataKendaraan as $key => $value) {
            // Detail kendaraan
            if ($status == 1) {
                $namaFile = "Formulir_Laporan_CekUnit_Tanggal_" . $dateExport;
                $dataHistory = $historyModel->where('id_kendaraan', $value['id_kendaraan'])->where('DATE(hu_tanggal)', $dateExport)->first();
            } else {
                $namaFile = "Formulir_Laporan_CekUnit_Tanggal_" . $today;
                $dataHistory = $historyModel->where('id_kendaraan', $value['id_kendaraan'])->where('DATE(hu_tanggal)', $today)->first();
            }

            $activeWorksheet->setCellValue('B' . $line, $No);
            $activeWorksheet->setCellValue('C' . $line, $value['nama_kendaraan']);
            $activeWorksheet->setCellValue('D' . $line, $value['kapasitas_kendaraan']);

            // Isi ceklis
            if ($dataHistory) {
                $details = explode(',', $dataHistory['hu_detail']);
                $colIndex = 'E';
                foreach ($details as $detail) {
                    if (!empty($detail)) {
                        $keyValue = explode(':', $detail);
                        if (count($keyValue) == 2) {
                            list($key, $val) = $keyValue;
                            $valueToWrite = $val == '1' ? '✔' : '';
                            $activeWorksheet->setCellValue($colIndex . $line, $valueToWrite);
                            $colIndex++;
                        }
                    }
                }

                $activeWorksheet->setCellValue($jamToColumn . $line, $dataHistory['hu_totaljam']);
                $activeWorksheet->setCellValue($jamHaColumn . $line, $dataHistory['hu_jamhari']);
            }

            $endLine = $line;
            $No++;
            $line++;
        }

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];

        $activeWorksheet->getStyle('B6:' . $col . $endLine)->applyFromArray($styleArray);

        for ($column = 'B'; $column <= $col; $column++) {
            $activeWorksheet->getColumnDimension($column)->setAutoSize(true);
        }

        $filename = $namaFile . ".xlsx";
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachnebt;filename=' . $filename);
        header('cache-Control: max-age=0');
        $writer->save('php://output');
        exit();
    }


    // [MEKANIK]
    // Peralatan Mesin
    public function getDataLokasi()
    {
        $modalLokasi = new LokasiModel();

        $data['daftar_lokasi'] = $modalLokasi->findAll();

        return view('daftar_peralatan_mesin', $data);
    }

    public function getDataTablePeralatan()
    {
        $modelPeralatan = new MePeralatanModel();
        $modelLokasi = new MeLokasiModel();

        $dataPeralatan = $modelPeralatan->orderBy('id', 'DESC')->findAll();

        $data = [];

        foreach ($dataPeralatan as $value) {
            $idLokasi = $modelLokasi->where('nama_lokasi', $value['lokasi_alat'])->first();
            $data[] = [
                'id' => $value['id'],
                'nama_alat' => $value['nama_alat'],
                'spesifikasi_alat' => $value['spesifikasi_alat'],
                'spare_alat' => $value['spare_alat'],
                'terpasang_alat' => $value['terpasang_alat'],
                'lokasi_alat' => $value['lokasi_alat'],
                'tanggal' => $value['tanggal'],
                'merk_alat' => $value['merk_alat'],
                'id_lokasi' => $idLokasi['id'] ?? null
            ];
        }

        return $this->response->setJSON(['data' => $data]);
    }

    public function tambahPeralatan()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelPeralatan = new MePeralatanModel();
        $modelLogbook = new UserLogbookModel();
        $request = $this->request->getJSON();
        $year = date('y');
        $month = date('m');

        // User Logbook
        $existingLogs = $modelLogbook->like('id', "LOG/$year/$month/", 'after')->findAll();

        $maxNumber = 0;
        if ($existingLogs) {
            foreach ($existingLogs as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }

        $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
        $newId = "LOG/$year/$month/$newNumber";

        $data = [
            'nama_alat' => $request->nama_alat,
            'merk_alat' => $request->merk_alat,
            'terpasang_alat' => $request->terpasang_alat,
            'spare_alat' => $request->spare_alat,
            'spesifikasi_alat' => $request->spesifikasi_alat,
            'lokasi_alat' => $request->lokasi
        ];

        $data2 = [
            'id' => $newId,
            'user_id' => session('userID'),
            'fitur_key' => 3,
            'aksi_key' => 1
        ];

        $add = $modelPeralatan->insert($data);
        $add2 = $modelLogbook->insert($data2);

        if (!$add && !$add2) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }

    public function editPeralatan()
    {
        $request = $this->request->getJSON();
        $modelPeralatan = new MePeralatanModel();
        $modelLogbook = new UserLogbookModel();
        date_default_timezone_set('Asia/Jakarta');
        $year = date('y');
        $month = date('m');

        // User Logbook
        $existingLogs = $modelLogbook->like('id', "LOG/$year/$month/", 'after')->findAll();

        $maxNumber = 0;
        if ($existingLogs) {
            foreach ($existingLogs as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }

        $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
        $newId = "LOG/$year/$month/$newNumber";

        $data = [
            'id' => $request->id,
            'nama_alat' => $request->nama_alat,
            'merk_alat' => $request->merk_alat,
            'terpasang_alat' => $request->terpasang_alat,
            'spare_alat' => $request->spare_alat,
            'spesifikasi_alat' => $request->spesifikasi_alat,
            'lokasi_alat' => $request->lokasi_alat
        ];

        $data2 = [
            'id' => $newId,
            'user_id' => session('userID'),
            'fitur_key' => 3,
            'aksi_key' => 2
        ];

        $updated = $modelPeralatan->update($request->id, $data);
        $add = $modelLogbook->insert($data2);

        if ($updated && !$add) {
            return $this->response->setJSON(['success' => true, 'message' => 'Data berhasil diubah']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Pengubahan data gagal']);
        }
    }

    public function deletePeralatan()
    {
        $request = $this->request->getJSON();
        $modelPeralatan = new MePeralatanModel();
        $modelLogbook = new UserLogbookModel();
        date_default_timezone_set('Asia/Jakarta');
        $year = date('y');
        $month = date('m');

        // User Logbook
        $existingLogs = $modelLogbook->like('id', "LOG/$year/$month/", 'after')->findAll();

        $maxNumber = 0;
        if ($existingLogs) {
            foreach ($existingLogs as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }

        $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
        $newId = "LOG/$year/$month/$newNumber";

        $data = [
            'id' => $newId,
            'user_id' => session('userID'),
            'fitur_key' => 3,
            'aksi_key' => 3
        ];

        $deleted = $modelPeralatan->delete($request->id_item);
        $add = $modelLogbook->insert($data);

        if ($deleted && !$add) {
            return $this->response->setJSON(['success' => true, 'message' => 'Alat berhasil dihapus']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Alat gagal dihapus']);
        }
    }

    // Pengajuan Perbaikan Alat Mesin
    public function getLokasiAlat()
    {
        $modelalatMesin = new MePeralatanModel();
        $modelLokasi = new LokasiModel();
        $modelJenisKerusakan = new MeJenisKerusakanModel();
        $modelPilihanPerbaikan = new MePilihanPerbaikanModel();

        $data['daftar_lokasi'] = $modelLokasi->findAll();
        $data['jenis_kerusakan'] = $modelJenisKerusakan->findAll();
        $data['pilihan_perbaikan'] = $modelPilihanPerbaikan->findAll();
        $data['daftar_alat'] = $modelalatMesin->findAll();

        return view('me_permintaan_perbaikan', $data);
    }

    public function getDataAlatMesin()
    {
        $request = $this->request->getJSON();
        $alatModel = new MePeralatanModel();

        $lokasiAlat = $request->lokasi_alat;

        $alatData = $alatModel->where('lokasi_alat', $lokasiAlat)->findAll();

        $combinedData = [];

        foreach ($alatData as $alat) {
            $combinedData[] = [
                'id' => $alat['id'],
                'nama_alat' => $alat['nama_alat']
            ];
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function getDataJenisMesin() 
    {
        $request = $this->request->getJSON();
        $jenisAlatModel = new MeJenisAlatModel();
        $alatModel = new MePeralatanModel();

        $idAlat = $request->id_alat;

        $alatData = $jenisAlatModel->findAll();
        $dataAlat = $alatModel->where('id', $idAlat)->first();

        $combinedData = [];

        foreach ($alatData as $alat) {
            $combinedData[] = [
                'id' => $alat['id'],
                'nama_jenisalat' => $alat['nama_jenisalat'],
                'id_alat' => $dataAlat['id'],
                'model' => $dataAlat['spesifikasi_alat'],
                'merk' => $dataAlat['merk_alat']
            ];
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function cekDataPengajuan()
    {
        $historyppModel = new MeHistoryppModel();
        $historylpModel = new MeHistorylpModel();
        $request = $this->request->getJSON();

        $cekData = $historyppModel->where('id_alatmesin', $request->id_alat)->findAll();

        if (!$cekData) {
            return $this->response->setJSON(['success' => true]);
        }

        $historyppIds = array_column($cekData, 'id');

        $foundIds = $historylpModel->whereIn('id_historypp', $historyppIds)->findColumn('id_historypp');

        if (is_array($foundIds) && count($foundIds) === count($historyppIds)) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Alat yang diajukan belum ditindaklanjuti']);
        }
    }

    public function tambahDataPengajuan()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelHistorypp = new MeHistoryppModel();
        $request = $this->request->getJSON();
        $year = date('y');
        $month = date('m');

        // User Logbook
        $existingLogs = $modelHistorypp->like('id', "PR/$year/$month/", 'after')->findAll();

        $maxNumber = 0;
        if ($existingLogs) {
            foreach ($existingLogs as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }

        $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
        $newId = "PR/$year/$month/$newNumber";

        $data = [
            'id' => $newId,
            'id_user' => session('userID'),
            'id_lokasi' => $request->id_lokasi,
            'id_alatmesin' => $request->id_alatmesin,
            'id_jenisalat' => $request->id_jenisalat,
            'pp_unitaplikasi' => $request->pp_unitaplikasi,
            'pp_area' => $request->pp_area,
            'pp_jenisrusak' => $request->pp_jenisrusak,
            'pp_perbaiki' => $request->pp_perbaiki,
            'pp_targetwaktu' => $request->pp_targetwaktu,
            'pp_pilihperbaikan' => $request->pp_pilihperbaikan
        ];

        $add = $modelHistorypp->insert($data);

        if (!$add) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }


    // Perbaikan Alat
    public function getDataPengajuanPertanggal()
    {
        $request = $this->request->getJSON();
        $historyppModel = new MeHistoryppModel();
        $alatModel = new MePeralatanModel();
        $modelHistorylp = new MeHistorylpModel();

        $lokasiAlat = $request->id_lokasi;

        $dataPengajuan = $historyppModel->where('id_lokasi', $lokasiAlat)->findAll();

        $combinedData = [];

        foreach ($dataPengajuan as $pengajuan) {
            $historyLPData = $modelHistorylp->where('id_historypp', $pengajuan['id'])->first();
            if ($historyLPData) {
                continue;
            }

            // pengecekan alat yg diriject
            $skip = false;
            $jenisPerbaikan = explode(',', $pengajuan['pp_pilihperbaikan']);
            foreach ($jenisPerbaikan as $pilih) {
                $pilihParts = explode(':', $pilih);
                if (count($pilihParts) === 2) {
                    list($id, $checked) = $pilihParts;
                    if (($id == '11' && $checked == '1') || ($id == '33' && $checked == '1')) {
                        $skip = true;
                        break;
                    }
                }
            }
            if ($skip) {
                continue;
            }

            $dataAlat = $alatModel->where('id', $pengajuan['id_alatmesin'])->first();
            $combinedData[] = [
                'id' => $pengajuan['id'],
                'nama_alat' => $dataAlat['nama_alat']
            ];
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function getDataPengajuanPerId()
    {
        $request = $this->request->getJSON();
        $historyppModel = new MeHistoryppModel();
        $userModel = new UserModel();
        $lokasiModel = new MeLokasiModel();
        $alatModel = new MePeralatanModel();
        $jenisModel = new MeJenisAlatModel();


        $idHistory = $request->id_history;

        $dataPengajuan = $historyppModel->where('id', $idHistory)->first();
        $dataUser = $userModel->where('id', $dataPengajuan['id_user'])->first();
        $dataLokasi = $lokasiModel->where('id', $dataPengajuan['id_lokasi'])->first();
        $dataJenis = $jenisModel->where('id', $dataPengajuan['id_jenisalat'])->first();
        $dataAlat = $alatModel->where('id', $dataPengajuan['id_alatmesin'])->first();

        $combinedData = [
            'id' => $dataPengajuan['id'],
            'user_name' => $dataUser['user_name'],
            'lokasi' => $dataLokasi['nama_lokasi'],
            'alatmesin' => $dataAlat['nama_alat'],
            'jenisalat' => $dataJenis['nama_jenisalat'],
            'model' => $dataAlat['spesifikasi_alat'],
            'merk' => $dataAlat['merk_alat'],
            'pp_unitaplikasi' => $dataPengajuan['pp_unitaplikasi'],
            'pp_area' => $dataPengajuan['pp_area'],
            'pp_jenisrusak' => $dataPengajuan['pp_jenisrusak'],
            'pp_perbaiki' => $dataPengajuan['pp_perbaiki'],
            'pp_targetwaktu' => $dataPengajuan['pp_targetwaktu'],
            'pp_pilihperbaikan' => $dataPengajuan['pp_pilihperbaikan'],
            'pp_tanggal' => $dataPengajuan['pp_tanggal']
        ];

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function cekDataPerbaikan()
    {
        $historylpModel = new MeHistorylpModel();
        $request = $this->request->getJSON();

        $cekData = $historylpModel->where('id_historypp', $request->id_historypp)->first();

        if (!$cekData) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Pengajuan alat sudah diperbaiki']);
        }
    }

    public function tambahDataPerbaikan()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelHistorylp = new MeHistorylpModel();
        $request = $this->request->getJSON();
        $year = date('y');
        $month = date('m');

        $cekData = $modelHistorylp->where('id_historypp', $request->id_historypp)->first();
        if ($cekData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Alat sudah diperbaiki']);
        }

        // User Logbook
        $existingLogs = $modelHistorylp->like('id', "SP/$year/$month/", 'after')->findAll();

        $maxNumber = 0;
        if ($existingLogs) {
            foreach ($existingLogs as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }

        $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
        $newId = "SP/$year/$month/$newNumber";

        $data = [
            'id' => $newId,
            'id_historypp' => $request->id_historypp,
            'lp_tipeperbaikan' => $request->lp_tipeperbaikan,
            'lp_penggantiankomponen' => $request->lp_penggantiankomponen,
            'lp_ampere' => $request->lp_ampere,
            'lp_suara' => $request->lp_suara,
            'lp_bautpengikat' => $request->lp_bautpengikat,
            'lp_target' => $request->lp_target,
            'lp_mulai' => $request->lp_mulai,
            'lp_jeda' => $request->lp_jeda,
            'lp_selesai' => $request->lp_selesai,
            'lp_penyebabjeda' => $request->lp_penyebabjeda
        ];

        $add = $modelHistorylp->insert($data);

        if (!$add) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }

    public function getDataHistoryPP()
    {
        $lokasiAlatModel = new LokasiModel();
        $historyPPModel = new MeHistoryppModel();
        $hsitoryLPModel = new MeHistorylpModel();
        $alatMesinModel = new MePeralatanModel();
        $jenisRusakModel = new MeJenisKerusakanModel();

        $historyData = $historyPPModel->findAll();
        $historyData = array_reverse($historyData);

        $combinedData = [];

        foreach ($historyData as $history) {
            $statusColor = 'red';
            $statusText = 'Belum';
            $historyLPData = $hsitoryLPModel->where('id_historypp', $history['id'])->first();

            $jenisPerbaikan = explode(',', $history['pp_pilihperbaikan']);
            foreach ($jenisPerbaikan as $pilih) {
                $pilihParts = explode(':', $pilih);
                if (count($pilihParts) === 2) {
                    list($id, $checked) = $pilihParts;
                    if ($id == '11' && $checked == '1') {
                        $statusColor = 'orange';
                        $statusText = 'Reject';
                    } elseif ($id == '33' && $checked == '1') {
                        $statusColor = 'blue';
                        $statusText = 'Eksternal';
                    }
                }
            }

            if ($historyLPData) {
                $statusColor = 'green';
                $statusText = 'Selesai';
            }

            $jenisRusakIds = [];
            $jenisRusakArray = explode(',', $history['pp_jenisrusak']);

            foreach ($jenisRusakArray as $rusak) {
                $jenisRusakIds[] = $rusak;
            }

            $jenisRusakNames = [];
            if (!empty($jenisRusakIds)) {
                $jenisRusakData = $jenisRusakModel->whereIn('id', $jenisRusakIds)->findAll();
                foreach ($jenisRusakData as $jenisRusak) {
                    $jenisRusakNames[] = $jenisRusak['nama_jenisrusak'];
                }
            }

            $combinedJenisRusak = implode(', ', $jenisRusakNames);

            $alatData = $alatMesinModel->where('id', $history['id_alatmesin'])->first();
            $lokasiData = $lokasiAlatModel->where('id', $history['id_lokasi'])->first();
            $combinedData[] = [
                'id' => $history['id'],
                'nama_alat' => $alatData['nama_alat'],
                'lokasi' => $lokasiData['nama_lokasi'],
                'waktu' => $history['pp_tanggal'],
                'jenis_kerusakan' => $combinedJenisRusak,
                'status_color' => $statusColor,
                'status_text' => $statusText
            ];
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function cekDataHistoryPPDate()
    {
        $historyPPModel = new MeHistoryppModel();
        $hsitoryLPModel = new MeHistorylpModel();
        $alatMesinModel = new MePeralatanModel();
        $jenisRusakModel = new MeJenisKerusakanModel();
        $lokasiAlatModel = new LokasiModel();
        $request = $this->request->getJSON();

        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        $historyData = $historyPPModel->where("DATE(pp_tanggal) BETWEEN '$dateFrom' AND '$dateTo'")
            ->findAll();

        $combinedData = [];

        $historyData = array_reverse($historyData);
        foreach ($historyData as $history) {
            $statusColor = 'red';
            $statusText = 'Belum';
            $historyLPData = $hsitoryLPModel->where('id_historypp', $history['id'])->first();

            if ($historyLPData) {
                $statusColor = 'green';
                $statusText = 'Selesai';
            }

            $jenisRusakIds = [];
            $jenisRusakArray = explode(',', $history['pp_jenisrusak']);

            foreach ($jenisRusakArray as $rusak) {
                $rusakParts = explode(':', $rusak);
                if (count($rusakParts) === 2) {
                    list($id, $checked) = $rusakParts;
                    if ($checked == '1') {
                        $jenisRusakIds[] = $id;
                    }
                }
            }

            $jenisRusakNames = [];
            if (!empty($jenisRusakIds)) {
                $jenisRusakData = $jenisRusakModel->whereIn('id', $jenisRusakIds)->findAll();
                foreach ($jenisRusakData as $jenisRusak) {
                    $jenisRusakNames[] = $jenisRusak['nama_jenisrusak'];
                }
            }

            $combinedJenisRusak = implode(', ', $jenisRusakNames);

            $alatData = $alatMesinModel->where('id', $history['id_alatmesin'])->first();
            $lokasiData = $lokasiAlatModel->where('id', $history['id_lokasi'])->first();
            $combinedData[] = [
                'id' => $history['id'],
                'nama_alat' => $alatData['nama_alat'],
                'lokasi' => $lokasiData['nama_lokasi'],
                'waktu' => $history['pp_tanggal'],
                'jenis_kerusakan' => $combinedJenisRusak,
                'status_color' => $statusColor,
                'status_text' => $statusText
            ];
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function cekDataHistoryPPAlat()
    {
        $historyPPModel = new MeHistoryppModel();
        $hsitoryLPModel = new MeHistorylpModel();
        $alatMesinModel = new MePeralatanModel();
        $jenisRusakModel = new MeJenisKerusakanModel();
        $lokasiAlatModel = new LokasiModel();
        $request = $this->request->getJSON();

        $historyData = $historyPPModel->where('id_alatmesin', $request->id_alatmesin)->findAll();

        $combinedData = [];

        $historyData = array_reverse($historyData);
        foreach ($historyData as $history) {
            $statusColor = 'red';
            $statusText = 'Belum';
            $historyLPData = $hsitoryLPModel->where('id_historypp', $history['id'])->first();

            if ($historyLPData) {
                $statusColor = 'green';
                $statusText = 'Selesai';
            }

            $jenisRusakIds = [];
            $jenisRusakArray = explode(',', $history['pp_jenisrusak']);

            foreach ($jenisRusakArray as $rusak) {
                $rusakParts = explode(':', $rusak);
                if (count($rusakParts) === 2) {
                    list($id, $checked) = $rusakParts;
                    if ($checked == '1') {
                        $jenisRusakIds[] = $id;
                    }
                }
            }

            $jenisRusakNames = [];
            if (!empty($jenisRusakIds)) {
                $jenisRusakData = $jenisRusakModel->whereIn('id', $jenisRusakIds)->findAll();
                foreach ($jenisRusakData as $jenisRusak) {
                    $jenisRusakNames[] = $jenisRusak['nama_jenisrusak'];
                }
            }

            $combinedJenisRusak = implode(', ', $jenisRusakNames);

            $alatData = $alatMesinModel->where('id', $history['id_alatmesin'])->first();
            $lokasiData = $lokasiAlatModel->where('id', $history['id_lokasi'])->first();
            $combinedData[] = [
                'id' => $history['id'],
                'nama_alat' => $alatData['nama_alat'],
                'lokasi' => $lokasiData['nama_lokasi'],
                'waktu' => $history['pp_tanggal'],
                'jenis_kerusakan' => $combinedJenisRusak,
                'status_color' => $statusColor,
                'status_text' => $statusText
            ];
        }

        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }

    public function getDataDetailPerbaikan()
    {
        $id_pp = $this->request->getGet('dataId');
        $historylpModel = new MeHistorylpModel();
        $historyppModel = new MeHistoryppModel();
        $peralatanModel = new MePeralatanModel();
        $modelJenisKerusakan = new MeJenisKerusakanModel();
        $modelPilihanPerbaikan = new MePilihanPerbaikanModel();

        $dataLp = $historylpModel->where('id_historypp', $id_pp)->first();
        $dataPp = $historyppModel->where('id', $id_pp)->first();
        $dataAlat = $peralatanModel->where('id', $dataPp['id_alatmesin'])->first();

        $data['id_pp'] = $id_pp;
        $data['data_pengajuan'] = $dataLp;
        $data['data_perbaikan'] = $dataPp;
        $data['data_alat'] = $dataAlat;
        $data['jenis_kerusakan'] = $modelJenisKerusakan->findAll();
        $data['pilihan_perbaikan'] = $modelPilihanPerbaikan->findAll();

        return view('detail_perbaikan', $data);
    }

    public function getDataPengajuanPerbaikan()
    {
        $request = $this->request->getJSON();
        $historyppModel = new MeHistoryppModel();
        $historylpModel = new MeHistorylpModel();
        $userModel = new UserModel();
        $lokasiModel = new MeLokasiModel();
        $alatModel = new MePeralatanModel();
        $jenisModel = new MeJenisAlatModel();

        $idHistory = $request->id_history;

        $dataPengajuan = $historyppModel->where('id', $idHistory)->first();
        $dataPerbaikan = $historylpModel->where('id_historypp', $idHistory)->first();
        $dataUser = $userModel->where('id', $dataPengajuan['id_user'])->first();
        $dataLokasi = $lokasiModel->where('id', $dataPengajuan['id_lokasi'])->first();
        $dataJenis = $jenisModel->where('id', $dataPengajuan['id_jenisalat'])->first();
        $dataAlat = $alatModel->where('id', $dataPengajuan['id_alatmesin'])->first();

        if ($dataPerbaikan) {
            $combinedData = [
                'id' => $dataPengajuan['id'],
                'id_historylp' => $dataPerbaikan['id'],
                'user_name' => $dataUser['user_name'],
                'lokasi' => $dataLokasi['nama_lokasi'],
                'alatmesin' => $dataAlat['nama_alat'],
                'jenisalat' => $dataJenis['nama_jenisalat'],
                'model' => $dataAlat['spesifikasi_alat'],
                'merk' => $dataAlat['merk_alat'],
                'pp_unitaplikasi' => $dataPengajuan['pp_unitaplikasi'],
                'pp_area' => $dataPengajuan['pp_area'],
                'pp_jenisrusak' => $dataPengajuan['pp_jenisrusak'],
                'pp_perbaiki' => $dataPengajuan['pp_perbaiki'],
                'pp_targetwaktu' => $dataPengajuan['pp_targetwaktu'],
                'pp_pilihperbaikan' => $dataPengajuan['pp_pilihperbaikan'],
                'pp_tanggal' => $dataPengajuan['pp_tanggal'],
                'lp_tipeperbaikan' => $dataPerbaikan['lp_tipeperbaikan'],
                'lp_penggantiankomponen' => $dataPerbaikan['lp_penggantiankomponen'],
                'lp_ampere' => $dataPerbaikan['lp_ampere'],
                'lp_suara' => $dataPerbaikan['lp_suara'],
                'lp_bautpengikat' => $dataPerbaikan['lp_bautpengikat'],
                'lp_target' => $dataPerbaikan['lp_target'],
                'lp_mulai' => $dataPerbaikan['lp_mulai'],
                'lp_jeda' => $dataPerbaikan['lp_jeda'],
                'lp_selesai' => $dataPerbaikan['lp_selesai'],
                'lp_penyebabjeda' => $dataPerbaikan['lp_penyebabjeda'],
                'lp_tanggal' => $dataPerbaikan['lp_tanggal']
            ];
        } else {
            $combinedData = [
                'id' => $dataPengajuan['id'],
                'user_name' => $dataUser['user_name'],
                'lokasi' => $dataLokasi['nama_lokasi'],
                'alatmesin' => $dataAlat['nama_alat'],
                'jenisalat' => $dataJenis['nama_jenisalat'],
                'model' => $dataAlat['spesifikasi_alat'],
                'merk' => $dataAlat['merk_alat'],
                'pp_unitaplikasi' => $dataPengajuan['pp_unitaplikasi'],
                'pp_area' => $dataPengajuan['pp_area'],
                'pp_jenisrusak' => $dataPengajuan['pp_jenisrusak'],
                'pp_perbaiki' => $dataPengajuan['pp_perbaiki'],
                'pp_targetwaktu' => $dataPengajuan['pp_targetwaktu'],
                'pp_pilihperbaikan' => $dataPengajuan['pp_pilihperbaikan'],
                'pp_tanggal' => $dataPengajuan['pp_tanggal']
            ];
        }


        return $this->response->setJSON(['success' => true, 'data' => $combinedData]);
    }


    // Pemeliharaan Peralatan Mesin
    public function getLokasiPemeliharaan()
    {
        $modelLokasi = new LokasiModel();

        $data['daftar_lokasi'] = $modelLokasi->findAll();

        return view('me_pemeliharaan_peralatan', $data);
    }

    public function getDataAlatByLokasi()
    {
        $idLokasi = $this->request->getGet('id_lokasi');
        $modelLokasi = new LokasiModel();
        $alatModel = new MePeralatanModel();

        $dataLokasi = $modelLokasi->where('id', $idLokasi)->first();

        if (!$dataLokasi) {
            return $this->response->setJSON(['success' => false, 'message' => 'Lokasi tidak ditemukan']);
        }
        $dataAlat = $alatModel->where('lokasi_alat', $dataLokasi['nama_lokasi'])->findAll();

        $dataRes = [];

        foreach ($dataAlat as $alat) {
            $dataRes[] = [
                'id' => $alat['id'],
                'id_lokasi' => $idLokasi,
                'nama_alat' => $alat['nama_alat'],
            ];
        }

        return $this->response->setJSON(['success' => true, 'data' => $dataRes]);
    }

    public function getAlatBelumDipelihara()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelLokasi = new LokasiModel();
        $alatModel = new MePeralatanModel();
        $modelHistorypmb = new MeHistorypmbModel();
        $modelHistorypmbDetail = new MeHistorypmbDetailModel();

        $idLokasi = $this->request->getGet('id_lokasi');
        $currentMonth = date('m');
        $currentYear = date('y');

        $dataLokasi = $modelLokasi->where('id', $idLokasi)->first();
        if (!$dataLokasi) {
            return $this->response->setJSON(['success' => false, 'message' => 'Lokasi tidak ditemukan']);
        }

        $allAlat = $alatModel->where('lokasi_alat', $dataLokasi['nama_lokasi'])->findAll();

        $pmbThisMonth = $modelHistorypmb
            ->like('pmb_id', "PMB/$currentYear/$currentMonth/", 'after')
            ->where('pmb_lokasi', $idLokasi)
            ->first();

        $maintainedAlat = [];
        if ($pmbThisMonth) {
            $maintainedAlat = $modelHistorypmbDetail
                ->where('pmb_id', $pmbThisMonth['pmb_id'])
                ->findAll();
            $maintainedAlat = array_column($maintainedAlat, 'alat_id');
        }

        $alatBelumDipelihara = array_filter($allAlat, function($alat) use ($maintainedAlat) {
            return !in_array($alat['id'], $maintainedAlat);
        });

        $dataRes = [];
        foreach ($alatBelumDipelihara as $alat) {
            $dataRes[] = [
                'id' => $alat['id'],
                'id_lokasi' => $idLokasi,
                'nama_alat' => $alat['nama_alat'],
            ];
        }

        return $this->response->setJSON(['success' => true, 'data' => $dataRes]);
    }

    public function tambahPemeiharaanPeralatan()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelLogbook = new UserLogbookModel();
        $modelHistorypmb = new MeHistorypmbModel();
        $modelHistorypmbDetail = new MeHistorypmbDetailModel();
        $request = $this->request->getJSON();
        $year = date('y');
        $month = date('m');
    
        $idLokasi = $request->id_lokasi;
        $idAlat = $request->id_alatmesin;

        $existingPmb = $modelHistorypmb
            ->where('pmb_lokasi', $idLokasi)
            ->like('pmb_id', "PMB/$year/$month/", 'after')
            ->first();
    
        if (!$existingPmb) {
            $existingLogs = $modelHistorypmb->like('pmb_id', "PMB/$year/$month/", 'after')->findAll();
    
            $maxNumber = 0;
            if ($existingLogs) {
                foreach ($existingLogs as $log) {
                    $idParts = explode('/', $log['pmb_id']);
                    $number = (int) end($idParts);
                    if ($number > $maxNumber) {
                        $maxNumber = $number;
                    }
                }
            }
    
            $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
            $pmbId = "PMB/$year/$month/$newNumber";
    
            $dataToInsert = [
                'pmb_id' => $pmbId,
                'pmb_lokasi' => $idLokasi,
                'pmb_user' => session('userID'),
                'pmb_tanggal' => date('Y-m-d H:i:s')
            ];
    
            $modelHistorypmb->insert($dataToInsert);
        } else {
            $pmbId = $existingPmb['pmb_id'];
        }

        $existingDetail = $modelHistorypmbDetail
            ->where('pmb_id', $pmbId)
            ->where('alat_id', $idAlat)
            ->first();
    
        if ($existingDetail) {
            return $this->response->setJSON(['success' => false, 'message' => 'Alat ini sudah dilakukan pemeliharaan bulan ini']);
        }

        $pmbDetailArray = [];
        $flatDetailArray = $request->pmb_detail;
    
        for ($i = 0; $i < 2; $i++) {
            $pmbDetailArray[$i] = array_slice($flatDetailArray, $i * 7, 7);
        }
    
        $pmbDetailJson = json_encode($pmbDetailArray, JSON_NUMERIC_CHECK);
    
        $dataToInsert2 = [
            'pmb_id' => $pmbId,
            'alat_id' => $idAlat,
            'pmb_detail' => $pmbDetailJson,
        ];
    
        if ($modelHistorypmbDetail->insert($dataToInsert2)) {
            // User Logbook
            $existingLogs2 = $modelLogbook->like('id', "LOG/$year/$month/", 'after')->findAll();
    
            $maxNumber2 = 0;
            if ($existingLogs2) {
                foreach ($existingLogs2 as $log) {
                    $idParts = explode('/', $log['id']);
                    $number = (int) end($idParts);
                    if ($number > $maxNumber2) {
                        $maxNumber2 = $number;
                    }
                }
            }
    
            $newNumber2 = str_pad($maxNumber2 + 1, 4, '0', STR_PAD_LEFT);
            $newId2 = "LOG/$year/$month/$newNumber2";
    
            $data2 = [
                'id' => $newId2,
                'user_id' => session('userID'),
                'fitur_key' => 4,
                'aksi_key' => 1
            ];
    
            $modelLogbook->insert($data2);
    
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        }
    
        return $this->response->setJSON(['success' => true, 'message' => 'Laporan pemeliharaan alat berhasil ditambahkan']);
    }

    public function cekLaporanPemeiharaan()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelHistorypmb = new MeHistorypmbModel();
        $modelHistorypmbDetail = new MeHistorypmbDetailModel();
        $alatModel = new MePeralatanModel();
        $lokasiModel = new LokasiModel();
        
        $request = $this->request->getJSON();
        $idLokasi = $request->id_lokasi;
        $currentMonth = date('m');
        $currentYear = date('y');

        $cekData = $modelHistorypmb
            ->where('pmb_lokasi', $idLokasi)
            ->like('pmb_id', "PMB/$currentYear/$currentMonth/", 'after')
            ->first();

        if ($cekData) {
            $dataLokasi = $lokasiModel->where('id', $idLokasi)->first();
            $allAlat = $alatModel->where('lokasi_alat', $dataLokasi['nama_lokasi'])->findAll();

            $maintainedCount = $modelHistorypmbDetail
                ->where('pmb_id', $cekData['pmb_id'])
                ->countAllResults();

            if (count($allAlat) === $maintainedCount) {
                return $this->response->setJSON(['success' => false, 'message' => 'Pemeliharaan bulan ini sudah dilaksanakan']);
            }
        }
        return $this->response->setJSON(['success' => true, 'message' => 'Aman']);
    }

    // [UTILITAS]
    // Operasional Mesin Genset Boiler
    public function getOperasionalMesin()
    {
        $modelBoiler = new MeBoilerModel();
        $modelShift = new MeShiftModel();
        $modelLokasi = new LokasiModel();

        $dataBoiler = $modelBoiler->findAll();
        $data['data_boiler'] = $dataBoiler;

        $dataShift = $modelShift->findAll();
        $data['data_shift'] = $dataShift;

        $data['lokasi'] = $modelLokasi->findAll();

        return view('me_operasional_mesin', $data);
    }

    public function tambahLaporanOperasionalGenset()
    {
        date_default_timezone_set('Asia/Jakarta'); 
        $modelLogbook = new UserLogbookModel();
        $modelMeHistoryGen = new MeHistoryGenModel();
        $modelMeLokasi = new MeLokasiModel();
        $request = $this->request->getJSON();

        $year = date('Y');
        $month = date('m');
        $day = date('d');

        $lokasi = $modelMeLokasi->find($request->id_lokasi);
        if (!$lokasi) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID lokasi tidak ditemukan!',
                'alertType' => 'danger'
            ]);
        }

        $lokasiId = str_pad($lokasi['nama_lokasi'], 2, '0', STR_PAD_LEFT);

        $existingReport = $modelMeHistoryGen
            ->where('gen_tanggaloperasi', $request->gen_tanggaloperasi)
            ->where('id_lokasi', $request->id_lokasi)
            ->countAllResults();

        if ($existingReport > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Laporan untuk $lokasiId pada $day-$month-$year sudah ada!",
                'alertType' => 'warning'
            ]);
        }

        $newId = "GE/$year/$month/$day/$lokasiId-1";

        // User Logbook
        $yearMod = $year % 100;
        $existingLogs2 = $modelLogbook->like('id', "LOG/$yearMod/$month/", 'after')->findAll();

        $maxNumber2 = 0;
        if ($existingLogs2) {
            foreach ($existingLogs2 as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber2) {
                    $maxNumber2 = $number;
                }
            }
        }

        $newNumber2 = str_pad($maxNumber2 + 1, 4, '0', STR_PAD_LEFT);
        $newId2 = "LOG/$yearMod/$month/$newNumber2";

        $data2 = [
            'id' => $newId2,
            'user_id' => session('userID'),
            'fitur_key' => 6,
            'aksi_key' => 1
        ];

        $data = [
            'id' => $newId,
            'id_user' => session()->get('userID'),
            'id_lokasi' => $request->id_lokasi,
            'gen_operasi' => $request->gen_operasi,
            'gen_tanggaloperasi' => $request->gen_tanggaloperasi,
            'gen_jam' => $request->gen_jam,
            'gen_pengukurwaktu' => json_encode($request->gen_pengukurwaktu),
            'gen_rpm' => $request->gen_rpm,
            'gen_frekuensi' => $request->gen_frekuensi,
            'gen_tengangan' => json_encode($request->gen_tengangan),
            'gen_tanggal' => $request->gen_tanggal,
        ];

        $add = $modelMeHistoryGen->insert($data);
        $add2 = $modelLogbook->insert($data2);

        if (!$add && !$add2) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }

    public function tambahLaporanOperasionalBoiler()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelLogbook = new UserLogbookModel();
        $modelMeHistoryBoil = new MeHistoryBoilModel();
        $modelMeBoiler = new MeBoilerModel();
        $request = $this->request->getJSON();

        $year = date('Y');
        $month = date('m');
        $day = date('d');

        $boiler = $modelMeBoiler->find($request->id_boiler);
        if (!$boiler) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID boiler tidak ditemukan!',
                'alertType' => 'danger'
            ]);
        }

        $boilerId = str_pad($boiler['id_boiler'], 3, '0', STR_PAD_LEFT);

        $shiftMapping = [
            511 => 1,
            512 => 2,
            513 => 3
        ];

        $shift = $shiftMapping[$request->id_shift] ?? null;

        if ($shift === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Shift tidak valid!',
                'alertType' => 'danger'
            ]);
        }

        $existingReport = $modelMeHistoryBoil
            ->where('bo_tanggaloperasi', $request->bo_tanggaloperasi)
            ->where('id_boiler', $request->id_boiler)
            ->where('id_shift', $request->id_shift)
            ->countAllResults();

        if ($existingReport > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Laporan untuk $boilerId pada shift $shift di tanggal $day-$month-$year sudah ada!",
                'alertType' => 'warning'
            ]);
        }

        $newId = "BO/$year/$month/$day/$boilerId$shift";

        // User Logbook
        $yearMod = $year % 100;
        $existingLogs2 = $modelLogbook->like('id', "LOG/$yearMod/$month/", 'after')->findAll();

        $maxNumber2 = 0;
        if ($existingLogs2) {
            foreach ($existingLogs2 as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber2) {
                    $maxNumber2 = $number;
                }
            }
        }

        $newNumber2 = str_pad($maxNumber2 + 1, 4, '0', STR_PAD_LEFT);
        $newId2 = "LOG/$yearMod/$month/$newNumber2";

        $data2 = [
            'id' => $newId2,
            'user_id' => session('userID'),
            'fitur_key' => 5,
            'aksi_key' => 1
        ];

        $data = [
            'id' => $newId,
            'id_user' => session()->get('userID'),
            'id_boiler' => $request->id_boiler,
            'id_shift' => $request->id_shift,
            'bo_tanggaloperasi' => $request->bo_tanggaloperasi,
            'bo_bahanbakar' => $request->bo_bahanbakar,
            'bo_bottomash' => $request->bo_bottomash,
            'bo_bottomashpercent' => $request->bo_bottomashpercent,
            'bo_flowmeter' => json_encode($request->bo_flowmeter),
            'bo_steam' => $request->bo_steam,
            'bo_chaingrate' => $request->bo_chaingrate,
            'bo_tekanan' => json_encode($request->bo_tekanan),
            'bo_feedwater' => json_encode($request->bo_feedwater),
            'bo_frekuensi' => json_encode($request->bo_frekuensi),
            'bo_setelanboiler' => json_encode($request->bo_setelanboiler),
            'bo_blowdown' => $request->bo_blowdown,
            'bo_boilerstop' => $request->bo_boilerstop,
            'bo_softener' => $request->bo_softener,
            'bo_airboiler' => $request->bo_airboiler,
            'bo_pemakaian' => json_encode($request->bo_pemakaian),
            'bo_persediaan' => json_encode($request->bo_persediaan),
            'bo_hourmeter' => $request->bo_hourmeter,
            'bo_lapmasalah' => $request->bo_lapmasalah,
        ];

        $add = $modelMeHistoryBoil->insert($data);
        $add2 = $modelLogbook->insert($data2);

        if (!$add && !$add2) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }

    public function getRiwayatBoiler()
    {
        $dateFrom = $this->request->getGet('dateFrom');
        $dateTo = $this->request->getGet('dateTo');

        $modelBoiler = new MeHistoryBoilModel();
        $builder = $modelBoiler->select('id, id_boiler, bo_tanggaloperasi as tanggal_operasi, id_shift');

        if ($dateFrom && $dateTo) {
            $builder->where('bo_tanggaloperasi >=', $dateFrom)
                ->where('bo_tanggaloperasi <=', $dateTo);
        }

        $riwayatBoiler = $builder->orderBy('bo_tanggaloperasi', 'DESC')
            ->findAll();

        $response = [];
        $groupedData = [];

        foreach ($riwayatBoiler as $data) {
            $key = $data['id_boiler'] . '-' . $data['tanggal_operasi'];
            if (!isset($groupedData[$key])) {
                $groupedData[$key] = [
                    'id_boiler' => $data['id_boiler'],
                    'tanggal_operasi' => $data['tanggal_operasi'],
                    'shifts' => []
                ];
            }
            $groupedData[$key]['shifts'][$data['id_shift']] = $data;
        }

        foreach ($groupedData as $key => $group) {
            $shifts = $group['shifts'];
            $status = (count($shifts) === 3) ? 'Sudah' : 'Belum';

            $response[] = [
                'id_boiler' => $group['id_boiler'],
                'nama_boiler' => 'Boiler ' . $group['id_boiler'],
                'tanggal_operasi' => $group['tanggal_operasi'],
                'shift_1' => isset($shifts[511]) ? '✓' : '✗',
                'shift_2' => isset($shifts[512]) ? '✓' : '✗',
                'shift_3' => isset($shifts[513]) ? '✓' : '✗',
                'status' => $status
            ];
        }

        return $this->response->setJSON($response);
    }

    public function getRiwayatGenset()
    {
        $dateFrom = $this->request->getGet('dateFrom');
        $dateTo = $this->request->getGet('dateTo');

        $modelGenset = new MeHistoryGenModel();
        $builder = $modelGenset->select('id, id_lokasi, gen_tanggaloperasi as tanggal_operasi');

        if ($dateFrom && $dateTo) {
            $builder->where('gen_tanggaloperasi >=', $dateFrom)
                ->where('gen_tanggaloperasi <=', $dateTo);
        }

        $riwayatGenset = $builder->orderBy('gen_tanggaloperasi', 'DESC')
            ->findAll();

        $response = [];
        if ($riwayatGenset) {
            foreach ($riwayatGenset as $data) {
                $response[] = [
                    'id' => $data['id'],
                    'genset' => 'Genset ' . $data['id'],
                    'lokasi' => $this->getLokasiName($data['id_lokasi']),
                    'tanggal_operasi' => $data['tanggal_operasi']
                ];
            }
        }

        return $this->response->setJSON($response);
    }

    private function getStatusBoiler($idBoiler, $tanggalOperasi)
    {
        $modelBoiler = new MeHistoryBoilModel();
        $shifts = $modelBoiler->where('id_boiler', $idBoiler)
            ->where('bo_tanggaloperasi', $tanggalOperasi)
            ->findAll();

        return count($shifts) === 3 ? 'Hijau' : 'Merah';
    }

    private function getLokasiName($idLokasi)
    {
        $modelLokasi = new MeLokasiModel();
        $lokasi = $modelLokasi->find($idLokasi);
        return $lokasi ? $lokasi['nama_lokasi'] : 'Lokasi Tidak Ditemukan';
    }


    public function getDetailBoiler($id_boiler, $tanggal_operasi)
    {
        $modelBoiler = new MeHistoryBoilModel();

        $shift1 = $modelBoiler->where('id_boiler', $id_boiler)
            ->where('bo_tanggaloperasi', $tanggal_operasi)
            ->where('id_shift', 511)
            ->first();
        $shift2 = $modelBoiler->where('id_boiler', $id_boiler)
            ->where('bo_tanggaloperasi', $tanggal_operasi)
            ->where('id_shift', 512)
            ->first();
        $shift3 = $modelBoiler->where('id_boiler', $id_boiler)
            ->where('bo_tanggaloperasi', $tanggal_operasi)
            ->where('id_shift', 513)
            ->first();

        if (!$shift1 || !$shift2 || !$shift3) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data belum lengkap untuk 3 shift.'
            ]);
        }

        function decodeJsonField($data, $field)
        {
            if (!isset($data[$field]) || empty($data[$field]))
                return [];

            $cleanJson = trim($data[$field], '"');
            $cleanJson = stripslashes($cleanJson);

            $decoded = json_decode($cleanJson, true);

            return $decoded !== null ? $decoded : ['error' => 'Invalid JSON', 'raw' => $data[$field]];
        }

        function decodeJsonValue($data, $field, $key)
        {
            if (!isset($data[$field]) || empty($data[$field]))
                return 0;

            if (is_array($data[$field])) {
                return floatval($data[$field][$key] ?? 0);
            }

            $decoded = json_decode($data[$field], true);
            return isset($decoded[$key]) ? floatval($decoded[$key]) : 0;
        }

        $shift1['bo_flowmeter'] = decodeJsonField($shift1, 'bo_flowmeter');
        $shift2['bo_flowmeter'] = decodeJsonField($shift2, 'bo_flowmeter');
        $shift3['bo_flowmeter'] = decodeJsonField($shift3, 'bo_flowmeter');

        $shift1['bo_tekanan'] = decodeJsonField($shift1, 'bo_tekanan');
        $shift2['bo_tekanan'] = decodeJsonField($shift2, 'bo_tekanan');
        $shift3['bo_tekanan'] = decodeJsonField($shift3, 'bo_tekanan');

        $shift1['bo_feedwater'] = decodeJsonField($shift1, 'bo_feedwater');
        $shift2['bo_feedwater'] = decodeJsonField($shift2, 'bo_feedwater');
        $shift3['bo_feedwater'] = decodeJsonField($shift3, 'bo_feedwater');

        $shift1['bo_frekuensi'] = decodeJsonField($shift1, 'bo_frekuensi');
        $shift2['bo_frekuensi'] = decodeJsonField($shift2, 'bo_frekuensi');
        $shift3['bo_frekuensi'] = decodeJsonField($shift3, 'bo_frekuensi');

        $shift1['bo_setelanboiler'] = decodeJsonField($shift1, 'bo_setelanboiler');
        $shift2['bo_setelanboiler'] = decodeJsonField($shift2, 'bo_setelanboiler');
        $shift3['bo_setelanboiler'] = decodeJsonField($shift3, 'bo_setelanboiler');

        $shift1['bo_pemakaian'] = decodeJsonField($shift1, 'bo_pemakaian');
        $shift2['bo_pemakaian'] = decodeJsonField($shift2, 'bo_pemakaian');
        $shift3['bo_pemakaian'] = decodeJsonField($shift3, 'bo_pemakaian');

        $shift1['bo_persediaan'] = decodeJsonField($shift1, 'bo_persediaan');
        $shift2['bo_persediaan'] = decodeJsonField($shift2, 'bo_persediaan');
        $shift3['bo_persediaan'] = decodeJsonField($shift3, 'bo_persediaan');

        $shift1['bo_hourmeter'] = decodeJsonField($shift1, 'bo_hourmeter');
        $shift2['bo_hourmeter'] = decodeJsonField($shift2, 'bo_hourmeter');
        $shift3['bo_hourmeter'] = decodeJsonField($shift3, 'bo_hourmeter');

        $total_bahanbakar = floatval($shift1['bo_bahanbakar'] ?? 0)
            + floatval($shift2['bo_bahanbakar'] ?? 0)
            + floatval($shift3['bo_bahanbakar'] ?? 0);

        $total_bottomash = floatval($shift1['bo_bottomash'] ?? 0)
            + floatval($shift2['bo_bottomash'] ?? 0)
            + floatval($shift3['bo_bottomash'] ?? 0);

        $total_bottomashpercent = floatval($shift1['bo_bottomashpercent'] ?? 0)
            + floatval($shift2['bo_bottomashpercent'] ?? 0)
            + floatval($shift3['bo_bottomashpercent'] ?? 0);

        $total_flowmeter = decodeJsonValue($shift1, 'bo_flowmeter', 'jumlah')
            + decodeJsonValue($shift2, 'bo_flowmeter', 'jumlah')
            + decodeJsonValue($shift3, 'bo_flowmeter', 'jumlah');

        $total_steam = floatval($shift1['bo_steam'] ?? 0)
            + floatval($shift2['bo_steam'] ?? 0)
            + floatval($shift3['bo_steam'] ?? 0);

        $total_blowdown = floatval($shift1['bo_blowdown'] ?? 0)
            + floatval($shift2['bo_blowdown'] ?? 0)
            + floatval($shift3['bo_blowdown'] ?? 0);

        $total_boilerstop = floatval($shift1['bo_boilerstop'] ?? 0)
            + floatval($shift2['bo_boilerstop'] ?? 0)
            + floatval($shift3['bo_boilerstop'] ?? 0);

        $total_hourmeter_awal = decodeJsonValue($shift1, 'bo_hourmeter', 'awal')
            + decodeJsonValue($shift2, 'bo_hourmeter', 'awal')
            + decodeJsonValue($shift3, 'bo_hourmeter', 'awal');

        $total_hourmeter_akhir = decodeJsonValue($shift1, 'bo_hourmeter', 'akhir')
            + decodeJsonValue($shift2, 'bo_hourmeter', 'akhir')
            + decodeJsonValue($shift3, 'bo_hourmeter', 'akhir');

        return view('detail_boiler', [
            'id_boiler' => $id_boiler,
            'tanggal_operasi' => $tanggal_operasi,
            'data' => [
                'shift_1' => $shift1,
                'shift_2' => $shift2,
                'shift_3' => $shift3
            ],
            'total_bahanbakar' => $total_bahanbakar,
            'total_bottomash' => $total_bottomash,
            'total_bottomashpercent' => $total_bottomashpercent,
            'total_flowmeter' => $total_flowmeter,
            'total_steam' => $total_steam,
            'total_blowdown' => $total_blowdown,
            'total_boilerstop' => $total_boilerstop,
            'total_hourmeter_awal' => $total_hourmeter_awal,
            'total_hourmeter_akhir' => $total_hourmeter_akhir
        ]);
    }

    public function detailGenset()
    {
        $id = $this->request->getGet('id');
        if (!$id) {
            return redirect()->to('/')->with('error', 'ID tidak ditemukan.');
        }

        $modelMeHistoryGen = new MeHistoryGenModel();
        $modelMeLokasi = new MeLokasiModel();
        $modelUser = new UserModel();

        $data = $modelMeHistoryGen->find($id);

        if (!$data) {
            return redirect()->to('/')->with('error', 'Data genset tidak ditemukan.');
        }

        $lokasi = $modelMeLokasi->find($data['id_lokasi']);
        $nama_lokasi = $lokasi ? $lokasi['nama_lokasi'] : 'N/A';

        $pemeriksa = $modelUser->find($data['id_user']);
        $nama_pemeriksa = $pemeriksa ? $pemeriksa['user_name'] : 'N/A';

        $pengukurWaktu = $this->decodeJsonField($data, 'gen_pengukurwaktu');
        $tegangan = $this->decodeJsonField($data, 'gen_tengangan');

        $formattedData = [
            'id_genset' => $data['id'],
            'tanggal_operasi' => $data['gen_tanggaloperasi'],
            'nama_lokasi' => $nama_lokasi,
            'nama_pemeriksa' => $nama_pemeriksa,
            'operasi' => $data['gen_operasi'],
            'jam' => $data['gen_jam'],
            'pengukur_waktu' => $pengukurWaktu,
            'rpm' => $data['gen_rpm'],
            'frekuensi' => $data['gen_frekuensi'],
            'tegangan' => $tegangan,
        ];

        return view('detail_genset', $formattedData);
    }

    private function decodeJsonField($data, $field)
    {
        if (!isset($data[$field]) || empty($data[$field]))
            return [];

        $cleanJson = trim($data[$field], '"');
        $cleanJson = stripslashes($cleanJson);

        $decoded = json_decode($cleanJson, true);

        return $decoded !== null ? $decoded : [];
    }

    private function decodeJsonValue($data, $field, $key)
    {
        if (!isset($data[$field]) || empty($data[$field]))
            return 0;

        if (is_array($data[$field])) {
            return floatval($data[$field][$key] ?? 0);
        }

        $decoded = json_decode($data[$field], true);
        return isset($decoded[$key]) ? floatval($decoded[$key]) : 0;
    }

    // Pemeriksaan Mesin
    public function getPemeriksaanMesin()
    {
        $modelLokasi = new LokasiModel();

        $data['lokasi'] = $modelLokasi->findAll();

        return view('me_pemeriksaan_mesin', $data);
    }

    public function tambahLaporanPemeriksaanKompresor()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelLogbook = new UserLogbookModel();
        $modelMeHistoryKomp = new MeHistoryKompModel();
        $modelMeLokasi = new MeLokasiModel();
        $request = $this->request->getJSON();

        $year = date('Y');
        $month = date('m');
        $day = date('d');

        $lokasi = $modelMeLokasi->find($request->id_lokasi);
        if (!$lokasi) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID lokasi tidak ditemukan!',
                'alertType' => 'danger'
            ]);
        }

        $lokasiId = str_pad($lokasi['nama_lokasi'], 2, '0', STR_PAD_LEFT);

        $existingReport = $modelMeHistoryKomp
            ->where('komp_tanggalpemeriksaan', $request->komp_tanggalpemeriksaan)
            ->where('id_lokasi', $request->id_lokasi)
            ->countAllResults();

        if ($existingReport > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Laporan untuk $lokasiId pada tanggal $day-$month-$year sudah ada!",
                'alertType' => 'warning'
            ]);
        }

        $newId = "KO/$year/$month/$day/$lokasiId-1";

        // User Logbook
        $yearMod = $year % 100;
        $existingLogs2 = $modelLogbook->like('id', "LOG/$yearMod/$month/", 'after')->findAll();

        $maxNumber2 = 0;
        if ($existingLogs2) {
            foreach ($existingLogs2 as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber2) {
                    $maxNumber2 = $number;
                }
            }
        }

        $newNumber2 = str_pad($maxNumber2 + 1, 4, '0', STR_PAD_LEFT);
        $newId2 = "LOG/$yearMod/$month/$newNumber2";

        $data2 = [
            'id' => $newId2,
            'user_id' => session('userID'),
            'fitur_key' => 7,
            'aksi_key' => 1
        ];

        $data = [
            'id' => $newId,
            'id_user' => session()->get('userID'),
            'id_lokasi' => $request->id_lokasi,
            'komp_tanggalpemeriksaan' => $request->komp_tanggalpemeriksaan,
            'komp_pengukurwaktu' => $request->komp_pengukurwaktu,
            'komp_bersihkan' => json_encode($request->komp_bersihkan),
            'komp_tambah' => json_encode($request->komp_tambah),
            'komp_ukur' => $request->komp_ukur,
            'komp_cek' => json_encode($request->komp_cek),
            'komp_ganti' => json_encode($request->komp_ganti),
        ];

        $add = $modelMeHistoryKomp->insert($data);
        $add2 = $modelLogbook->insert($data2);

        if (!$add && !$add2) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }

    public function tambahLaporanPemeriksaanPengering()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelLogbook = new UserLogbookModel();
        $modelMeHistoryPenge = new MeHistoryPengeModel();
        $modelMeLokasi = new MeLokasiModel();
        $request = $this->request->getJSON();

        $year = date('Y');
        $month = date('m');
        $day = date('d');

        $lokasi = $modelMeLokasi->find($request->id_lokasi);
        if (!$lokasi) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID lokasi tidak ditemukan!',
                'alertType' => 'danger'
            ]);
        }

        $lokasiId = str_pad($lokasi['nama_lokasi'], 2, '0', STR_PAD_LEFT);

        $existingReport = $modelMeHistoryPenge
            ->where('penge_tanggalpemeriksaan', $request->penge_tanggalpemeriksaan)
            ->where('id_lokasi', $request->id_lokasi)
            ->countAllResults();

        if ($existingReport > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Laporan untuk $lokasiId pada tanggal $day-$month-$year sudah ada!",
                'alertType' => 'warning'
            ]);
        }

        $newId = "PE/$year/$month/$day/$lokasiId-1";

        // User Logbook
        $yearMod = $year % 100;
        $existingLogs2 = $modelLogbook->like('id', "LOG/$yearMod/$month/", 'after')->findAll();

        $maxNumber2 = 0;
        if ($existingLogs2) {
            foreach ($existingLogs2 as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber2) {
                    $maxNumber2 = $number;
                }
            }
        }

        $newNumber2 = str_pad($maxNumber2 + 1, 4, '0', STR_PAD_LEFT);
        $newId2 = "LOG/$yearMod/$month/$newNumber2";

        $data2 = [
            'id' => $newId2,
            'user_id' => session('userID'),
            'fitur_key' => 8,
            'aksi_key' => 1
        ];

        $data = [
            'id' => $newId,
            'id_user' => session()->get('userID'),
            'id_lokasi' => $request->id_lokasi,
            'penge_tanggalpemeriksaan' => $request->penge_tanggalpemeriksaan,
            'penge_bersihkan' => json_encode($request->penge_bersihkan),
            'penge_cek' => json_encode($request->penge_cek),
            'penge_ukur' => json_encode($request->penge_ukur),
            'penge_freon' => $request->penge_freon,
            'penge_ganticp' => $request->penge_ganticp,

        ];

        $add = $modelMeHistoryPenge->insert($data);
        $add2 = $modelLogbook->insert($data2);

        if (!$add && !$add2) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }

    public function getRiwayatPemeriksaanMesin()
    {
        $jenisMesin = $this->request->getGet('jenisMesin') ?? 'semua';
        $dateFrom = $this->request->getGet('dateFrom');
        $dateTo = $this->request->getGet('dateTo');

        $response = [];

        $modelLokasi = new LokasiModel();
        $lokasiList = $modelLokasi->findAll();
        $lokasiMapping = [];
        foreach ($lokasiList as $lokasi) {
            $lokasiMapping[$lokasi['id']] = $lokasi['nama_lokasi'];
        }

        if ($jenisMesin === 'semua' || $jenisMesin === 'kompresor') {
            $modelKompresor = new MeHistoryKompModel();
            $builder = $modelKompresor->select('id, id_lokasi, komp_tanggalpemeriksaan');

            if ($dateFrom && $dateTo) {
                $builder->where('komp_tanggalpemeriksaan >=', $dateFrom)
                    ->where('komp_tanggalpemeriksaan <=', $dateTo);
            }

            $riwayatKompresor = $builder->orderBy('komp_tanggalpemeriksaan', 'DESC')->findAll();

            foreach ($riwayatKompresor as $data) {
                $response[] = [
                    'id' => $data['id'],
                    'nama_mesin' => 'Kompresor',
                    'lokasi' => $lokasiMapping[$data['id_lokasi']] ?? 'Lokasi Tidak Ditemukan',
                    'tanggal_pemeriksaan' => $data['komp_tanggalpemeriksaan']
                ];
            }
        }

        if ($jenisMesin === 'semua' || $jenisMesin === 'pengering') {
            $modelPengering = new MeHistoryPengeModel();
            $builder = $modelPengering->select('id, id_lokasi, penge_tanggalpemeriksaan');

            if ($dateFrom && $dateTo) {
                $builder->where('penge_tanggalpemeriksaan >=', $dateFrom)
                    ->where('penge_tanggalpemeriksaan <=', $dateTo);
            }

            $riwayatPengering = $builder->orderBy('penge_tanggalpemeriksaan', 'DESC')->findAll();

            foreach ($riwayatPengering as $data) {
                $response[] = [
                    'id' => $data['id'],
                    'nama_mesin' => 'Pengering',
                    'lokasi' => $lokasiMapping[$data['id_lokasi']] ?? 'Lokasi Tidak Ditemukan',
                    'tanggal_pemeriksaan' => $data['penge_tanggalpemeriksaan']
                ];
            }
        }

        return $this->response->setJSON($response);
    }

    public function getReminderPemeriksaanMesin()
    {
        $today = date('Y-m-d');
        $response = ['kompresor' => [], 'pengering' => []];

        $modelLokasi = new LokasiModel();
        $lokasiList = $modelLokasi->findAll();
        foreach ($lokasiList as $lokasi) {
            $response['kompresor'][$lokasi['nama_lokasi']] = false;
            $response['pengering'][$lokasi['nama_lokasi']] = false;
        }

        $modelKompresor = new MeHistoryKompModel();
        $riwayatKompresor = $modelKompresor->where('komp_tanggalpemeriksaan', $today)->findAll();
        foreach ($riwayatKompresor as $data) {
            $lokasiNama = $lokasiList[array_search($data['id_lokasi'], array_column($lokasiList, 'id'))]['nama_lokasi'] ?? null;
            if ($lokasiNama) {
                $response['kompresor'][$lokasiNama] = true;
            }
        }

        $modelPengering = new MeHistoryPengeModel();
        $riwayatPengering = $modelPengering->where('penge_tanggalpemeriksaan', $today)->findAll();
        foreach ($riwayatPengering as $data) {
            $lokasiNama = $lokasiList[array_search($data['id_lokasi'], array_column($lokasiList, 'id'))]['nama_lokasi'] ?? null;
            if ($lokasiNama) {
                $response['pengering'][$lokasiNama] = true;
            }
        }

        return $this->response->setJSON($response);
    }

    public function detailPemermesinView()
    {
        return view('detail_pemermesin');
    }

    public function getDetailPemermesin()
    {
        $id = $this->request->getGet('id');
        $jenis = $this->request->getGet('jenis');

        if (!in_array($jenis, ['kompresor', 'pengering'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Jenis mesin tidak valid']);
        }

        if ($jenis === 'kompresor') {
            $model = new MeHistoryKompModel();
        } else {
            $model = new MeHistoryPengeModel();
        }

        $data = $model->find($id);
        if (!$data) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        $modelLokasi = new LokasiModel();
        $lokasi = $modelLokasi->find($data['id_lokasi']);
        $data['nama_lokasi'] = $lokasi ? $lokasi['nama_lokasi'] : 'Lokasi Tidak Ditemukan';

        $modelUser = new UserModel();
        $user = $modelUser->find($data['id_user']);
        if ($user && isset($user['user_name'])) {
            $data['nama_user'] = $user['user_name'];
        } else {
            $data['nama_user'] = 'Pemeriksa Tidak Ditemukan';
        }

        return $this->response->setJSON(['success' => true, 'data' => $data]);
    }

    // Ceklis Perangkat
    public function getCeklisPerangkat()
    {
        return view('me_ceklis_perangkat');
    }

    public function getItems()
    {
        $MeboilclaveModel = new MeBoilclaveModel();
        $items = $MeboilclaveModel->select('id_boilclave, nama_boilclave')->findAll();

        return $this->response->setJSON($items);
    }

    public function tambahLaporanCeklistBoilcave()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelLogbook = new UserLogbookModel();
        $modelMeHistoryCekba = new MeHistoryCekbaModel();
        $request = $this->request->getJSON();

        $year = date('Y');
        $month = date('m');
        $day = date('d');

        $perangkatMapping = [
            'boiler' => 'BOI',
            'autoclave' => 'AUT'
        ];

        if (!isset($perangkatMapping[$request->pilihanPerangkat])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Perangkat tidak valid!',
                'alertType' => 'danger'
            ]);
        }

        $kodePerangkat = $perangkatMapping[$request->pilihanPerangkat];

        $existingReport = $modelMeHistoryCekba
            ->where('cekba_pilihanperangkat', $request->pilihanPerangkat)
            ->where('cekba_tanggalperiksa', $request->tanggalPeriksa)
            ->countAllResults();

        if ($existingReport > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Laporan untuk perangkat $request->pilihanPerangkat pada $day-$month-$year sudah ada!",
                'alertType' => 'warning'
            ]);
        }

        $newId = "BOAC/$year/$month/$day/$kodePerangkat-1";

        // User Logbook
        $yearMod = $year % 100;
        $existingLogs2 = $modelLogbook->like('id', "LOG/$yearMod/$month/", 'after')->findAll();

        $maxNumber2 = 0;
        if ($existingLogs2) {
            foreach ($existingLogs2 as $log) {
                $idParts = explode('/', $log['id']);
                $number = (int) end($idParts);
                if ($number > $maxNumber2) {
                    $maxNumber2 = $number;
                }
            }
        }

        $newNumber2 = str_pad($maxNumber2 + 1, 4, '0', STR_PAD_LEFT);
        $newId2 = "LOG/$yearMod/$month/$newNumber2";

        $data2 = [
            'id' => $newId2,
            'user_id' => session('userID'),
            'fitur_key' => 9,
            'aksi_key' => 1
        ];


        $items = $request->items;
        $conditions = $request->conditions;

        $data = [
            'id' => $newId,
            'id_user' => session()->get('userID'),
            'cekba_pilihanperangkat' => $request->pilihanPerangkat,
            'cekba_tanggalperiksa' => $request->tanggalPeriksa,
            'cekba_item' => json_encode($items),
            'cekba_kondisi' => json_encode($conditions),
            'cekba_checker' => $request->checker,
            'cekba_koordinator' => $request->koordinator,
            'cekba_keterangan' => $request->keterangan,
        ];

        $add = $modelMeHistoryCekba->insert($data);
        $add2 = $modelLogbook->insert($data2);

        if (!$add && !$add2) {
            return $this->response->setJSON(['success' => true, 'message' => 'Laporan berhasil ditambahkan']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Laporan gagal ditambahkan']);
        }
    }

    public function getRiwayatCeklist()
    {
        $modelMeHistoryCekba = new MeHistoryCekbaModel();
        $data = $modelMeHistoryCekba->select('id, cekba_pilihanperangkat, cekba_checker, cekba_tanggalperiksa')
            ->orderBy('cekba_tanggalperiksa', 'DESC')
            ->findAll();

        return $this->response->setJSON($data);
    }

    public function detailRiwayatView()
    {
        return view('detail_cekba');
    }

    public function getDetailRiwayat()
    {
        $id = $this->request->getGet('id');
        $modelMeHistoryCekba = new MeHistoryCekbaModel();
        $data = $modelMeHistoryCekba->find($id);

        if ($data) {

            $modelMeBoilclave = new MeBoilclaveModel();
            $items = json_decode($data['cekba_item'], true);
            $conditions = json_decode($data['cekba_kondisi'], true);

            $detailItems = [];
            foreach ($items as $index => $itemId) {
                $itemData = $modelMeBoilclave->find($itemId);
                $detailItems[] = [
                    'namaItem' => $itemData ? $itemData['nama_boilclave'] : 'Item Tidak Ditemukan',
                    'kondisiB' => $conditions[$index]['B'],
                    'kondisiC' => $conditions[$index]['C'],
                    'kondisiK' => $conditions[$index]['K'],
                ];
            }

            $response = [
                'success' => true,
                'data' => [
                    'cekba_item' => $detailItems,
                    'cekba_checker' => $data['cekba_checker'],
                    'cekba_koordinator' => $data['cekba_koordinator'],
                    'cekba_keterangan' => $data['cekba_keterangan'],
                    'cekba_pilihanperangkat' => $data['cekba_pilihanperangkat'],
                    'id' => $data['id']
                ],
            ];
        } else {
            $response = ['success' => false, 'message' => 'Data tidak ditemukan'];
        }

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
