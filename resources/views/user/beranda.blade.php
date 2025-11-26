<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard User</title>
  <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}">
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <style>
    /* ===== GLOBAL STYLES ===== */
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }

    /* ===== NAVBAR STYLES ===== */
    .navbar {
      background-color: #25385C;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .navbar h1 {
      margin: 0;
      font-size: 20px;
    }

    .nav-links {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .nav-links a {
      position: relative;
      font-weight: 500;
      color: #fff;
      text-decoration: none;
      padding: 8px 12px;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      display: inline-block;
    }

    /* Hover seperti awal */
    .nav-links a:hover {
      transform: translateY(-2px);
      color: #ffee00;
    }

    /* Profile link (satu anchor untuk icon+text) */
    .profile-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .profile-link .icon {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: #fff;
      color: #25385C;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      line-height: 1;
      transition: transform 0.3s ease;
    }

    .profile-link .text {
      display: none;
      color: #fff;
    }

    /* Hamburger */
    .hamburger {
      display: none;
      font-size: 22px;
      cursor: pointer;
      user-select: none;
    }

    /* ===== RESPONSIVE STYLES ===== */
    @media (max-width: 768px) {
      .nav-links {
        position: absolute;
        top: 60px;
        left: 0;
        background-color: #25385C;
        width: 100%;
        flex-direction: column;
        align-items: flex-start;
        padding: 10px 0;
        display: none;
      }

      .nav-links.show {
        display: flex;
      }

      .nav-links a {
        width: 100%;
        padding: 12px 20px;
        text-align: left;
      }

      .hamburger {
        display: block;
      }

      /* Mobile: icon hilang, text muncul */
      .profile-link .icon {
        display: none;
      }

      .profile-link .text {
        display: inline;
      }
    }

    /* ===== DASHBOARD CONTAINER ===== */
    .container { 
      padding: 30px; 
      max-width: 1200px;
      margin: 0 auto;
      z-index: 200;
    }
    
    .container h2 { 
      font-size: 24px; 
      margin-bottom: 20px; 
      color: #25385C;
      font-weight: 600;
    }

    /* ===== CARD STYLES ===== */
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 15px;
      margin-bottom: 30px;
    }

    .card {
      background: #ffffff;
      padding: 20px;
      border-radius: 10px;
      text-align: left;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .card h3 {
      font-size: 18px;
      margin-bottom: 10px;
      color: #555;
    }

    .card p {
      font-size: 30px;
      font-weight: bold;
      margin: 0;
    }

    /* ===== RINGKASAN LAPORAN ===== */
    .section-title {
      font-size: 16px;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .report-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 15px;
      margin-bottom: 30px;
    }

    /* ===== BUTTON STYLES ===== */
    .btn {
      background-color: #25385C;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #1c2b46;
    }
    .line {
      border: none;
      height: 2px;
      width: 70%;
      background-color: #e2e2e2; /* warna garis */
      margin: 20px auto; /* jarak */
    }

    /* Loading state */
    .loading {
      opacity: 0.6;
    }

    .error {
      color: #dc3545;
      font-size: 14px;
    }

  </style>
</head>

<body>
  <x-user-layout>
    <!-- ===== MAIN CONTENT ===== -->
    <div class="container">
      <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
      </x-slot>

      <!-- Statistik Aset -->
      <div class="card-grid">
        <div class="card" id="total-aset-card">
          <h3>Total Aset</h3>
          <p id="total-aset">0</p>
        </div>
        <div class="card" id="aset-aktif-card">
          <h3>Aset Aktif</h3>
          <p id="aset-aktif">0</p>
        </div>
        <div class="card" id="aset-rusak-card">
          <h3>Aset Rusak</h3>
          <p id="aset-rusak">0</p>
        </div>
        <div class="card" id="maintenance-card">
          <h3>Maintenance</h3>
          <p id="maintenance">0</p>
        </div>
      </div>

      <!-- Ringkasan Laporan -->
      <div class="section-title">Ringkasan Laporan</div>
      <div class="report-grid">
        <div class="card" id="laporan-pending-card">
          <h3>Pending</h3>
          <p id="laporan-pending">0</p>
        </div>
        <div class="card" id="laporan-diproses-card">
          <h3>Diproses</h3>
          <p id="laporan-diproses">0</p>
        </div>
        <div class="card" id="laporan-selesai-card">
          <h3>Selesai</h3>
          <p id="laporan-selesai">0</p>
        </div>
      </div>

      <!-- Tombol Aksi -->
      <button class="btn" onclick="window.location.href='{{ route('user.laporan') }}'">Buat Laporan Baru</button>
    </div>
    <hr class="line">
  </x-user-layout>

  <script>
    function toggleMenu() {
      document.getElementById("navLinks").classList.toggle("show");
    }

    // Fungsi untuk mengambil data dari API
    async function fetchDashboardData() {
      try {
        // Set loading state
        setLoadingState(true);

        // Fetch data statistik aset
        const manajemensResponse = await fetch('{{ route("user.dashboard.manajemens.data") }}');
        const manajemensData = await manajemensResponse.json();
        
        if (manajemensResponse.ok) {
          document.getElementById('total-aset').textContent = manajemensData.total_aset || 0;
          document.getElementById('aset-aktif').textContent = manajemensData.aset_aktif || 0;
          document.getElementById('aset-rusak').textContent = manajemensData.aset_rusak || 0;
          document.getElementById('maintenance').textContent = manajemensData.maintenance || 0;
        } else {
          throw new Error(manajemensData.error || 'Failed to fetch asset data');
        }

        // Fetch data laporan
        const laporanResponse = await fetch('{{ route("user.dashboard.laporan.data") }}');
        const laporanData = await laporanResponse.json();
        
        if (laporanResponse.ok) {
          // Reset semua nilai laporan
          document.getElementById('laporan-pending').textContent = 0;
          document.getElementById('laporan-diproses').textContent = 0;
          document.getElementById('laporan-selesai').textContent = 0;

          // Update berdasarkan data yang diterima
          laporanData.forEach(item => {
            switch(item.status) {
              case 'pending':
                document.getElementById('laporan-pending').textContent = item.total || 0;
                break;
              case 'diproses':
                document.getElementById('laporan-diproses').textContent = item.total || 0;
                break;
              case 'selesai':
                document.getElementById('laporan-selesai').textContent = item.total || 0;
                break;
            }
          });
        } else {
          throw new Error('Failed to fetch report data');
        }

      } catch (error) {
        console.error('Error fetching dashboard data:', error);
        showError('Gagal memuat data dashboard');
      } finally {
        setLoadingState(false);
      }
    }

    // Fungsi untuk set loading state
    function setLoadingState(loading) {
      const cards = document.querySelectorAll('.card');
      cards.forEach(card => {
        if (loading) {
          card.classList.add('loading');
        } else {
          card.classList.remove('loading');
        }
      });
    }

    // Fungsi untuk menampilkan error
    function showError(message) {
      // Anda bisa menambahkan notifikasi error di sini
      console.error(message);
    }

    // Load data ketika halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      fetchDashboardData();
      
      // Optional: Refresh data setiap 30 detik
      setInterval(fetchDashboardData, 30000);
    });
  </script>
</body>
</html>