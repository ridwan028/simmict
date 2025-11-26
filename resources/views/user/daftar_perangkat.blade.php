<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Perangkat</title>
  <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
      color: #333;
      line-height: 1.6;
    }

    /* Navbar */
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
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar h1 {
      margin: 0;
      font-size: 20px;
      font-weight: 600;
    }

    .nav-links {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .nav-links a {
      font-weight: 500;
      color: #fff;
      text-decoration: none;
      padding: 8px 12px;
      letter-spacing: 0.5px;
      transition: all 0.2s ease;
      border-radius: 4px;
    }

    .nav-links a:hover {
      color: #ffee00;
      background-color: rgba(255, 255, 255, 0.1);
    }

    .profile-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background-color: rgba(255, 255, 255, 0.15);
      padding: 8px 15px;
      border-radius: 20px;
      transition: all 0.3s ease;
    }

    .profile-link:hover {
      background-color: rgba(255, 255, 255, 0.25);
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
    }

    .profile-link .text {
      display: none;
      font-size: 14px;
    }

    /* Hamburger */
    .hamburger {
      display: none;
      font-size: 24px;
      cursor: pointer;
      background: none;
      border: none;
      color: white;
      padding: 5px;
    }

    /* Container */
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

    /* Search + Filter */
    .search-filter {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 30px;
      flex-wrap: wrap;
      gap: 15px;
      padding: 20px;
      border-radius: 10px;
      z-index: 10;
    }

    .search-box {
      position: relative;
      flex: 1;
      max-width: 400px;
      min-width: 200px;
    }

    .search-box input {
      width: 100%;
      padding: 12px 15px 12px 45px;
      border: 1px solid #ddd;
      border-radius: 30px;
      font-size: 14px;
      outline: none;
      transition: all 0.2s ease-in-out;
    }

    .search-box input:focus {
      border-color: #25385C;
      box-shadow: 0 0 0 2px rgba(37,56,92,0.2);
    }

    .search-box svg {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      width: 20px;
      height: 20px;
      stroke: #888;
    }

    .filters {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .filter-btn {
      padding: 10px 18px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
      background: #e9e9e9;
      color: #333;
      transition: all 0.2s ease;
    }

    .filter-btn:hover {
      background: #d4d4d4;
    }

    .filter-btn.active {
      background: #25385C;
      color: white;
    }

    /* Cards */
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 24px;
      justify-content: center;
      padding: 10px;
    }

    .card {
      background: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .card .image {
      background: #e5e5e5;
      width: 100%;
      height: 160px;
      border-radius: 0;
      margin-bottom: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #888;
      font-size: 14px;
    }

    .card-content {
      padding: 20px;
    }

    .card h3 {
      font-size: 16px;
      margin-bottom: 12px;
      color: #25385C;
    }

    .card p {
      margin: 6px 0;
      font-size: 14px;
      color: #555;
    }

    .card .status {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
      margin-top: 10px;
    }

    .status-aktif {
      background-color: #e6f7ee;
      color: #0c9770;
    }

    .status-rusak {
      background-color: #feeaea;
      color: #e03a3a;
    }

    .status-maintenance {
      background-color: #fef6e7;
      color: #e99a05;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar {
        padding: 12px 20px;
      }

      .nav-links {
        position: fixed;
        top: 60px;
        left: -100%;
        background-color: #25385C;
        width: 80%;
        height: calc(100vh - 60px);
        flex-direction: column;
        align-items: flex-start;
        padding: 30px 20px;
        transition: left 0.3s ease;
        z-index: 1000;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
      }

      .nav-links.show {
        left: 0;
      }

      .nav-links a {
        width: 100%;
        padding: 15px 20px;
        text-align: left;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      }

      .hamburger {
        display: block;
      }

      .profile-link .icon {
        display: none;
      }

      .profile-link .text {
        display: inline;
      }

      /* Search + Filter: tumpuk */
      .search-filter {
        flex-direction: column;
        align-items: stretch;
        padding: 15px;
      }

      .search-box {
        max-width: 100%;
      }

      .filters {
        justify-content: center;
      }

      .container {
        padding: 20px;
      }

      .card-grid {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
      }
    }

    @media (max-width: 480px) {
      .card-grid {
        grid-template-columns: 1fr;
      }

      .filters {
        flex-direction: grid;
        justify-content: center;
        display: flex;
      }

      .filter-btn {
        width: 30%;
        text-align: center;
      }
    }

    /* Overlay untuk mobile menu */
    .overlay {
      display: none;
      position: fixed;
      top: 60px;
      left: 0;
      width: 100%;
      height: calc(100vh - 60px);
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 999;
    }

    .overlay.show {
      display: block;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  {{-- <div class="navbar">
    <h1>User Dashboard</h1>
    <button class="hamburger" id="hamburger-btn">☰</button>
    <div class="nav-links" id="navLinks">
      <a href="{{ route('dashboard') }}">Dashboard</a>
      <a href="{{ route('daftar_perangkat') }}">Daftar Perangkat</a>
      <a href="{{ route('laporan') }}">Laporan</a>
      <a href="{{ route('profil') }}" class="profile-link">
        <span class="icon">👤</span>
        <span class="text">Profile</span>
      </a>
    </div>
    <div class="overlay" id="overlay"></div>
  </div> --}}
<x-user-layout>
  <!-- Content -->
  <div class="container">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Daftar Perangkat') }}</h2>
    </x-slot>

    <!-- Search + Filter -->
    <div class="search-filter">
      <div class="search-box">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
        </svg>
        <input type="text" id="searchInput" placeholder="Cari perangkat...">
      </div>
      <div class="filters">
        <button class="filter-btn active" onclick="filterCategory('all')">Semua</button>
        <button class="filter-btn" onclick="filterCategory('elektronik')">Elektronik</button>
        <button class="filter-btn" onclick="filterCategory('alat')">Alat</button>
      </div>
    </div>

    <!-- Card Grid -->
 <!-- Card Grid -->
<div class="card-grid" id="deviceGrid">
  @foreach ($manajemens as $index => $manajemen)
      <div class="card" data-category="{{ strtolower($manajemen->kategori) }}">
          <div class="image">
              <img src="{{ asset('uploads/' . $manajemen->foto) }}"
                   alt="{{ $manajemen->nama_barang }}"
                   style="width:100%; height:100%; object-fit:cover;">
          </div>
          <div class="card-content">
              <h3>{{ $manajemen->nama_barang }}</h3>
              <p><strong>Kode:</strong> {{ $manajemen->kode_barang }}</p>
              <p><strong>Kategori:</strong> {{ $manajemen->kategori }}</p>
              <span class="status status-{{ strtolower($manajemen->status) }}">
                  {{ ucfirst($manajemen->status) }}
              </span>
          </div>
      </div>
  @endforeach
</div>


</x-user-layout>

  <script>
    // Toggle menu hamburger
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const navLinks = document.getElementById('navLinks');
    const overlay = document.getElementById('overlay');

    hamburgerBtn.addEventListener('click', function() {
      navLinks.classList.toggle('show');
      overlay.classList.toggle('show');
      document.body.style.overflow = navLinks.classList.contains('show') ? 'hidden' : '';
    });

    overlay.addEventListener('click', function() {
      navLinks.classList.remove('show');
      overlay.classList.remove('show');
      document.body.style.overflow = '';
    });

    // Filter kategori
    function filterCategory(category) {
      const cards = document.querySelectorAll('.card');
      const buttons = document.querySelectorAll('.filter-btn');

      buttons.forEach(btn => btn.classList.remove('active'));
      event.target.classList.add('active');

      cards.forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // Pencarian
    document.getElementById("searchInput").addEventListener("keyup", function() {
      const filter = this.value.toLowerCase();
      const cards = document.querySelectorAll('.card');

      cards.forEach(card => {
        const text = card.innerText.toLowerCase();
        card.style.display = text.includes(filter) ? "flex" : "none";
      });
    });

    // Tutup menu jika di-resize ke layar besar
    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        navLinks.classList.remove('show');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
      }
    });
  </script>

</body>
</html>
