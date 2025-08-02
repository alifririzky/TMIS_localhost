document.addEventListener("DOMContentLoaded", function() {
    fetch('/getUserSession')
        .then(response => response.json())
        .then(data => {
            if (data.isLoggedIn) {
                document.getElementById('userName').textContent = data.userName;
                document.getElementById('userRole').textContent = data.userRole;
            }
        })
        .catch(error => console.error('Error:', error));

        function updateProgressBar() {
            $.ajax({
                url: '/data-kendaraan',
                method: 'GET',
                dataType: 'json',
                cache: false,
                success: function (response) {
                    let totalKendaraan = response.data.length;
                    let kendaraanSelesai = response.data.filter(item => item.status_text === 'Selesai').length;
                    let progressPercentage = (kendaraanSelesai / totalKendaraan) * 100;

                    $('#progressBar').css('width', progressPercentage + '%');

                    $('#progressCount').text(`${kendaraanSelesai}/${totalKendaraan}`);
                    $('#progressPercentage').text(`${Math.round(progressPercentage)}%`);
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                    $('#progressCount').text('Error');
                    $('#progressPercentage').text('...');
                }
            });
        }
        
        $(document).ready(function () {
            updateProgressBar();
        });
        
        function loadTaskReminder() {
            $.ajax({
                url: '/get-data-history-pp',
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    var taskContainer = $('#taskReminderContainer');
                    taskContainer.empty();
        
                    var pendingTasks = response.data.filter(item => item.status_text === 'Belum');
        
                    if (pendingTasks.length === 0) {
                        taskContainer.html('<p class="text-success">Tidak ada pengajuan perbaikan alat yang perlu ditindaklanjuti.</p>');
                        return;
                    }
        
                    var taskList = '<ul class="list-group">';
                    pendingTasks.forEach(function (item) {
                        taskList += `
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${item.nama_alat}</strong> <br>
                                    <small class="text-muted">${item.lokasi} | ${item.waktu}</small>
                                </div>
                                <a href="/TA/mPerPer?id=${item.id}" class="tombol-back text-asli btn-sm btn-icon-split">
                                    <span class="icon">
                                        <i class="fas fa-arrow-alt-circle-right"></i>
                                    </span>
                                </a>
                            </li>
                        `;
                    });
                    taskList += '</ul>';
        
                    taskContainer.html(taskList);
                },
                error: function () {
                    $('#taskReminderContainer').html('<p class="text-danger">Gagal memuat data.</p>');
                }
            });
        }

        $(document).ready(function () {
            loadTaskReminder();
        });
        

        
        function loadChecklistReminder() {
            $.ajax({
                url: '/get-riwayat-ceklist',
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    var today = new Date().toISOString().split('T')[0];
        
                    var boilerReport = response.some(item => item.cekba_pilihanperangkat.toLowerCase() === 'boiler' && item.cekba_tanggalperiksa === today);
                    var autoclaveReport = response.some(item => item.cekba_pilihanperangkat.toLowerCase() === 'autoclave' && item.cekba_tanggalperiksa === today);
        
                    var checklistReminderContainer = $('#checklistReminderContainer');
                    checklistReminderContainer.empty();
        
                    if (!boilerReport && !autoclaveReport) {

                        checklistReminderContainer
                            .removeClass()
                            .addClass('checklist-status-danger')
                            .html(`
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-exclamation-triangle icon"></i>
                                        <strong class="text-dangerbro">Laporan checklist belum ada!</strong><br>
                                        <span class="text-danger1">Boiler belum memiliki laporan.</span><br>
                                        <span class="text-danger2">Autoclave belum memiliki laporan.</span>
                                    </div>
                                    <a href="/TA/mChePer" class="tombol-backredanger text-asli btn-sm">
                                        <span class="icon">
                                            <i class="fas fa-arrow-alt-circle-right"></i>
                                        </span>
                                    </a>
                                </div>
                            `);
                    } else if (!boilerReport || !autoclaveReport) {

                        var missingDevice = !boilerReport ? 'Boiler' : 'Autoclave';
                        checklistReminderContainer
                            .removeClass()
                            .addClass('checklist-status-warning')
                            .html(`
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-exclamation-circle icon"></i>
                                        <strong class="text-warningbro">Laporan checklist belum lengkap!</strong><br>
                                        <span class="text-warning">${missingDevice} belum memiliki laporan.</span>
                                    </div>
                                    <a href="/TA/mChePer" class="tombol-backred text-asli btn-sm">
                                        <span class="icon">
                                            <i class="fas fa-arrow-alt-circle-right"></i>
                                        </span>
                                    </a>
                                </div>
                            `);
                    } else {

                        checklistReminderContainer
                            .removeClass()
                            .addClass('checklist-status-success')
                            .html(`
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-check-circle icon"></i>
                                        <strong class="text-successbro">Laporan checklist hari ini sudah lengkap!</strong>
                                    </div>
                                </div>
                            `);
                    }
                },
                error: function () {
                    $('#checklistReminderContainer')
                        .removeClass()
                        .addClass('checklist-status-danger')
                        .html('<p class="text-danger">Gagal memuat data checklist.</p>');
                }
            });
        }

        $(document).ready(function () {
            loadChecklistReminder();
        });
                
        

        function loadReminderPemeriksaanMesin() {
            $.ajax({
                url: '/get-reminder-pemeriksaan-mesin',
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    let kompStatusHTML = generateStatusList(response.kompresor);
                    let pengeStatusHTML = generateStatusList(response.pengering);
        
                    $('#statusKompresor').html(kompStatusHTML);
                    $('#statusPengering').html(pengeStatusHTML);
        
                    let totalLokasi = Object.keys(response.kompresor).length + Object.keys(response.pengering).length;
                    let totalSelesai = Object.values(response.kompresor).filter(Boolean).length +
                                       Object.values(response.pengering).filter(Boolean).length;
        
                    let percentage = totalLokasi > 0 ? Math.round((totalSelesai / totalLokasi) * 100) : 0;
                    updateProgressRing(percentage);
        
                    let statusMessage = totalSelesai === totalLokasi 
                        ? "Laporan Hari Ini telah Selesai" 
                        : "";
                    $('#statusMessage').text(statusMessage).css('color', totalSelesai === totalLokasi ? 'green' : 'red');
                },
                error: function () {
                    $('#statusKompresor').html('<li class="text-danger">Gagal Memuat</li>');
                    $('#statusPengering').html('<li class="text-danger">Gagal Memuat</li>');
                }
            });
        }
        
        function generateStatusList(data) {
            let result = '';
            Object.keys(data).forEach(lokasi => {
                let color = data[lokasi] ? 'green' : 'red';
                result += `<li class="status-lokasi" style="color: ${color};">${lokasi}</li>`;
            });
            return result || '<li style="color: red;">Belum ada data</li>';
        }
        
        function updateProgressRing(percentage) {
            let circle = document.querySelector('.progress-ring-circle-progress');
            let text = document.querySelector('.progress-ring-text');
            let radius = circle.r.baseVal.value;
            let circumference = 2 * Math.PI * radius;
            let offset = circumference - (percentage / 100) * circumference;
        
            circle.style.strokeDasharray = `${circumference} ${circumference}`;
            circle.style.strokeDashoffset = offset;
            text.textContent = `${percentage}%`;
        }
        
        $(document).ready(function () {
            loadReminderPemeriksaanMesin();
            setInterval(loadReminderPemeriksaanMesin, 10000);
        });
        
        
});
