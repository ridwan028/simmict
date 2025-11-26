<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}">
</head>

<body class="bg-gray-100 h-screen">
    <br>
    <x-admin-layout>
        <!-- Header -->
        <header :class="open ? 'left-64' : 'left-20'"
            class="h-screen h-16 bg-white border-b flex items-center px-6 shadow-sm fixed top-0 left-64 right-0 z-10 transition-[left] duration-300 flex-1">
            <h1 class="text-xl font-semibold">Dashboard</h1>
        </header>
        <br>
        <!-- Konten -->
        <div class="pt-6 px-6">

            <!-- Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded shadow">
                    <p class="text-gray-500">Total Aset</p>
                    <h2 class="text-2xl font-bold mt-2" id="total-aset">{{ $total_aset ?? 0 }}</h2>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <p class="text-gray-500">Aset Aktif</p>
                    <h2 class="text-2xl font-bold mt-2" id="aset-aktif">{{ $aset_aktif ?? 0 }}</h2>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <p class="text-gray-500">Aset Rusak</p>
                    <h2 class="text-2xl font-bold mt-2" id="aset-rusak">{{ $aset_rusak ?? 0 }}</h2>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <p class="text-gray-500">Maintenance</p>
                    <h2 class="text-2xl font-bold mt-2" id="maintenance">{{ $maintenance ?? 0 }}</h2>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="mb-2 font-semibold">Statistik Perangkat</h3>
                    <div class="w-full h-[300px]">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="mb-2 font-semibold">Statistik Laporan</h3>
                    <div class="w-full h-[250px] flex justify-center">
                        <canvas id="donutChart"></canvas>
                    </div>
                    <div class="mt-6 flex gap-4 text-sm" id="donut-legend">
                        <!-- Legend akan diisi oleh JavaScript -->
                    </div>
                </div>
            </div>
            <br>
            <!-- Tabel Aset -->
            <div class="bg-white p-4 rounded shadow">
                <button type="button"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors mb-4 no-print"
                    onclick="openTambahAsetModal()">
                    +
                </button>

                {{-- modal tambah aset --}}

                <div class="modal fade" id="modalTambahAset" data-bs-backdrop="static" data-bs-keyboard="false"
                    tabindex="-1" aria-labelledby="modalTambahAsetLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header text-white" style="background-color: #2A3D66;">
                                <h5 class="modal-title" id="modalTambahAsetLabel">Tambah Aset Baru</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <form action="{{ route('dashboard.aset.store') }}" method="POST">
                                @csrf
                                <div class="modal-body">

                                    <!-- nama Barang -->
                                    <div class="mb-3">
                                        <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
                                        <input type="text" name="nama_barang" id="nama_barang" class="form-control"
                                            placeholder="Masukkan nama barang" required>
                                        @error('nama_barang')
                                            <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Kategori -->
                                    <div class="mb-3">
                                        <label for="kategori" class="form-label fw-semibold">Kategori</label>
                                        <select name="kategori" id="kategori" class="form-control" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            <option value="elektronik">Elektronik</option>
                                            <option value="perkakas">Perkakas</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                        @error('kategori')
                                            <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Asal Aset -->
                                    <div class="mb-3">
                                        <label for="asal_aset" class="form-label fw-semibold">Asal Aset</label>
                                        <input type="text" name="asal_aset" id="asal_aset" class="form-control"
                                            placeholder="Contoh: Hibah, Pembelian, Bantuan" required>
                                        @error('asal_aset')
                                            <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Jumlah Aktif,Rusak,Maintenance -->
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="aktif" class="form-label fw-semibold">Jumlah Aktif</label>
                                            <input type="number" name="aktif" id="aktif" class="form-control"
                                                min="0" placeholder="0" required>
                                            @error('aktif')
                                                <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="rusak" class="form-label fw-semibold">Jumlah Rusak</label>
                                            <input type="number" name="rusak" id="rusak" class="form-control"
                                                min="0" placeholder="0" required>
                                            @error('rusak')
                                                <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="maintenance" class="form-label fw-semibold">Jumlah
                                                Maintenance</label>
                                            <input type="number" name="maintenance" id="maintenance"
                                                class="form-control" min="0" placeholder="0" required>
                                            @error('maintenance')
                                                <div class="text-danger mt-1 text-sm">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Aset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- Modal Edit Aset --}}
                <div class="modal fade" id="modalEditAset" tabindex="-1" aria-labelledby="modalEditAsetLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header text-white" style="background-color: #2A3D66;">
                                <h5 class="modal-title" id="modalEditAsetLabel">Edit Data Aset</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>

                            <form id="formEditAset" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="edit_asal_aset" class="form-label fw-semibold">Asal Aset</label>
                                        <input type="text" name="asal_aset" id="edit_asal_aset"
                                            class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="edit_kategori" class="form-label fw-semibold">Kategori</label>
                                        <select name="kategori" id="edit_kategori" class="form-control" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            <option value="elektronik">Elektronik</option>
                                            <option value="perkakas">perkakas</option>
                                            <option value="lainnya">lainnya</option>
                                        </select>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="edit_aktif" class="form-label fw-semibold">Jumlah Aktif</label>
                                            <input type="number" name="aktif" id="edit_aktif" class="form-control" min="0" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="edit_rusak" class="form-label fw-semibold">Jumlah Rusak</label>
                                            <input type="number" name="rusak" id="edit_rusak" class="form-control" min="0" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="edit_maintenance" class="form-label fw-semibold">Jumlah Maintenance</label>
                                            <input type="number" name="maintenance" id="edit_maintenance" class="form-control" min="0" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <div class="flex border-b mb-4">
                    <button class="px-4 py-2 font-medium border-b-2 border-blue-500 text-blue-500">aset</button>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto">
                        <thead>
                            <tr class="bg-gray-50">
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Aset</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Kategori</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Asal Barang</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aktif</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Rusak</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Maintenance</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($assets as $index => $aset)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $aset->nama_barang }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $aset->kategori }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $aset->asal_aset }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $aset->aktif }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $aset->rusak }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $aset->maintenance }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $aset->total }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap d-flex gap-1">
                                        <button type="button"
                                            class="btn btn-sm editBtn w-8 h-8 flex items-center justify-center border border-yellow-400 rounded text-yellow-500 hover:bg-yellow-50 no-print"
                                            data-id="{{ $aset->id }}" data-asal_aset="{{ $aset->asal_aset }}"
                                            data-aktif="{{ $aset->aktif }}" data-rusak="{{ $aset->rusak }}" data-maintenance="{{ $aset->maintenance }}"
                                            data-bs-toggle="modal" data-bs-target="#modalEditAset">
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>
                                        <form action="{{ route('dashboard.aset.destroy', $aset->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 flex items-center justify-center border border-red-400 rounded text-red-500 hover:bg-red-50 no-print">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <br>
            <button id="exportPdf"
                class=" hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors no-print"
                style="background-color: #2A3D66;">
                Export ke PDF
            </button>
        </div>
    </x-admin-layout>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tambahkan library untuk export PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        function openTambahAsetModal() {
            const modal = new bootstrap.Modal(document.getElementById('modalTambahAset'));
            modal.show();
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.editBtn');
            const formEdit = document.getElementById('formEditAset');

            editButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const asal_aset = this.dataset.asal_aset;
                    const aktif = this.dataset.aktif;
                    const rusak = this.dataset.rusak;
                    const maintenance = this.dataset.maintenance;

                    // Isi form
                    formEdit.action = `/admin/dashboard/${id}`; // sesuaikan route update-mu
                    document.getElementById('edit_asal_aset').value = asal_aset;
                    document.getElementById('edit_aktif').value = aktif;
                    document.getElementById('edit_rusak').value = rusak;
                    document.getElementById('edit_maintenance').value = this.dataset.maintenance;
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* export mode: hide interactive UI when generating PDF */
        body.exporting .no-print { display: none !important; }
        body.exporting .pt-6 { background: #ffffff !important; }
    </style>

    <script>
        // Improved PDF export: high-res html2canvas capture + multi-page A4 PDF
        document.getElementById('exportPdf').addEventListener('click', async function () {
            const { jsPDF } = window.jspdf || {};
            if (!window.html2canvas || !jsPDF) {
                console.error('html2canvas or jsPDF not loaded');
                alert('Export PDF gagal: library tidak tersedia.');
                return;
            }

            try {
                // Turn on export mode to hide .no-print elements and ensure white background
                document.body.classList.add('exporting');

                // Wait one tick so CSS changes apply
                await new Promise(r => setTimeout(r, 120));

                const element = document.querySelector('.pt-6');
                if (!element) {
                    alert('Konten tidak ditemukan untuk diekspor.');
                    document.body.classList.remove('exporting');
                    return;
                }

                // Use scale for better resolution. Adjust dpi by scale (2 or 3).
                const canvas = await html2canvas(element, {
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: '#ffffff'
                });

                const imgData = canvas.toDataURL('image/png', 1.0);

                // Create jsPDF instance A4 portrait in mm
                const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = pdf.internal.pageSize.getHeight();

                // Calculate scaled image height in PDF units
                const imgProps = { width: canvas.width, height: canvas.height };
                const imgWidth = pdfWidth; // fill width
                const imgHeight = (imgProps.height * imgWidth) / imgProps.width;

                let heightLeft = imgHeight;
                let positionY = 0;

                // Add first page
                pdf.addImage(imgData, 'PNG', 0, positionY, imgWidth, imgHeight);
                heightLeft -= pdfHeight;

                // Add remaining pages (shift image up with negative position)
                while (heightLeft > -1) {
                    positionY = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 0, positionY, imgWidth, imgHeight);
                    heightLeft -= pdfHeight;
                }

                pdf.save('statistik-data.pdf');
            } catch (err) {
                console.error('Export error', err);
                alert('Terjadi kesalahan saat mengekspor PDF. Periksa console untuk detail.');
            } finally {
                // restore
                document.body.classList.remove('exporting');
            }
        });
    </script>

    <script>
        //  Fungsi untuk memformat bulan
        function getMonthName(monthNumber) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return months[monthNumber - 1];
        }

        // Fungsi untuk mengisi data chart
        async function loadDashboardData() {
            try {
                // Ambil semua data kartu dari database manajemens
                const cardsResponse = await fetch('{{ route('dashboard.manajemens.data') }}');
                const cardsData = await cardsResponse.json();

                // KARTU ASET: dihapus update JS supaya nilai Blade tetap menjadi sumber utama.

                // Ambil data statistik perangkat dari database manajemens
                const perangkatResponse = await fetch('{{ route('dashboard.perangkat.data') }}');
                const perangkatData = await perangkatResponse.json();

                // Siapkan data untuk line chart berdasarkan kategori barang
                const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                    'Des'
                ];

                // Data untuk Elektronik
                const elektronikData = Array(12).fill(0);
                // Data untuk Alat/Tipe Perkakas
                const alatData = Array(12).fill(0);
                // Data untuk Lainnya
                const lainnyaData = Array(12).fill(0);

                // Proses data dari database - gunakan safe access dan cast ke number
                const elektronikItems = Array.isArray(perangkatData.elektronik) ? perangkatData.elektronik : [];
                const alatItems = Array.isArray(perangkatData.alat) ? perangkatData.alat : [];
                const lainnyaItems = Array.isArray(perangkatData.lainnya) ? perangkatData.lainnya : [];

                elektronikItems.forEach(item => {
                    const bulan = Number(item.bulan);
                    const total = Number(item.total) || 0;
                    if (bulan >= 1 && bulan <= 12) elektronikData[bulan - 1] += total;
                });

                alatItems.forEach(item => {
                    const bulan = Number(item.bulan);
                    const total = Number(item.total) || 0;
                    if (bulan >= 1 && bulan <= 12) alatData[bulan - 1] += total;
                });

                // support kategori lainnya (jika ada)
                lainnyaItems.forEach(item => {
                    const bulan = Number(item.bulan);
                    const total = Number(item.total) || 0;
                    if (bulan >= 1 && bulan <= 12) lainnyaData[bulan - 1] += total;
                });

                // Debug: show returned perangkatData
                console.log('perangkatData', perangkatData);

                // compute y-axis suggested max based on data so small counts are visible
                const combinedMax = Math.max(
                    ...elektronikData,
                    ...alatData,
                    ...lainnyaData
                );

                // Buat line chart dengan dataset Elektronik, Alat, Lainnya
                const ctxLine = document.getElementById('lineChart');
                new Chart(ctxLine, {
                    type: 'line',
                    data: {
                        labels: bulanLabels,
                        datasets: [{
                                label: 'Elektronik',
                                data: elektronikData,
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                fill: true,
                                tension: 0.3
                            },
                            {
                                label: 'Alat',
                                data: alatData,
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                fill: true,
                                tension: 0.3
                            },
                            {
                                label: 'Lainnya',
                                data: lainnyaData,
                                borderColor: '#f97316',
                                backgroundColor: 'rgba(249, 115, 22, 0.08)',
                                fill: true,
                                tension: 0.3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                suggestedMax: combinedMax > 0 ? combinedMax + Math.ceil(combinedMax * 0.2) : 1,
                                ticks: {
                                    // let Chart.js pick good stepSize when range is larger
                                }
                            }
                        }
                    }
                });

                // Ambil data donut chart dari database daftar_laporan
                const donutResponse = await fetch('{{ route('dashboard.laporan.data') }}');
                const donutData = await donutResponse.json();

                // Debug: show returned laporan data
                console.log('donutData', donutData);

                // Siapkan data untuk donut chart
                const statusLabels = [];
                const statusData = [];
                const statusColors = {
                    'selesai': '#22c55e',
                    'diproses': '#3b82f6',
                    'pending': '#facc15',
                    'ditolak': '#ef4444'
                };

                // Proses data dari database: safe handling and normalization
                if (Array.isArray(donutData) && donutData.length > 0) {
                    donutData.forEach(item => {
                        // ensure we have strings and numbers
                        const rawStatus = item.status ? item.status.toString().trim() : 'unknown';
                        const normalized = rawStatus.toLowerCase();
                        const label = normalized.charAt(0).toUpperCase() + normalized.slice(1);
                        const total = Number(item.total) || 0;

                        statusLabels.push(label);
                        statusData.push(total);
                    });
                } else {
                    // fallback: no data - show empty placeholder slice so chart renders acceptably
                    statusLabels.push('No Data');
                    statusData.push(1);
                    statusColors['no data'] = '#e5e7eb';
                }

                // Buat donut chart
                const ctxDonut = document.getElementById('donutChart');
                new Chart(ctxDonut, {
                    type: 'doughnut',
                    data: {
                        labels: statusLabels,
                        datasets: [{
                            data: statusData,
                            backgroundColor: statusLabels.map(label => statusColors[label.toLowerCase()] || '#999999')
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });

                // Update legend
                const legendHtml = statusLabels.map((label, index) =>
                    `<span class="flex items-center gap-1">
                <span class="w-3 h-3 rounded-full" style="background-color: ${statusColors[label.toLowerCase()] || '#999999'}"></span>
                ${label} (${statusData[index]})
            </span>`
                ).join('');

                document.getElementById('donut-legend').innerHTML = legendHtml;

            } catch (error) {
                console.error('Error loading dashboard data:', error);

                // Fallback ke data statis jika terjadi error
                loadStaticData();
            }
        }

        // Fungsi fallback dengan data statis
        function loadStaticData() {
            // Data statis untuk kartu dihapus supaya Blade menampilkan nilai server-side

            // Data statis untuk line chart
            const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const elektronikData = [3, 5, 8, 6, 10, 12, 15, 14, 18, 20, 17, 22];
            const alatData = [2, 3, 4, 4, 5, 6, 7, 6, 7, 10, 11, 10];
            const lainnyaData = [1, 0, 2, 1, 0, 3, 2, 1, 2, 0, 1, 1];

            const ctxLine = document.getElementById('lineChart');
            new Chart(ctxLine, {
                type: 'line',
                data: {
                    labels: bulanLabels,
                    datasets: [{
                            label: 'Elektronik',
                            data: elektronikData,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Alat',
                            data: alatData,
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Lainnya',
                            data: lainnyaData,
                            borderColor: '#f97316',
                            backgroundColor: 'rgba(249, 115, 22, 0.08)',
                            fill: true,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 2
                            }
                        }
                    }
                }
            });

            // Data statis untuk donut chart
            const statusLabels = ['Selesai', 'Diproses', 'Pending'];
            const statusData = [45, 30, 25];
            const statusColors = {
                'selesai': '#22c55e',
                'diproses': '#3b82f6',
                'pending': '#facc15'
            };

            const ctxDonut = document.getElementById('donutChart');
            new Chart(ctxDonut, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: [
                            statusColors['selesai'],
                            statusColors['diproses'],
                            statusColors['pending']
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            const legendHtml = statusLabels.map((label, index) =>
                `<span class="flex items-center gap-1">
            <span class="w-3 h-3 rounded-full" style="background-color: ${statusColors[label.toLowerCase()]}"></span>
            ${label} (${statusData[index]})
        </span>`
            ).join('');

            document.getElementById('donut-legend').innerHTML = legendHtml;
        }

        // Load data saat halaman siap
        document.addEventListener('DOMContentLoaded', loadDashboardData);
    </script>
</body>

</html>
