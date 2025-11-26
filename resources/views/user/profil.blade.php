<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f6f7;
      margin: 0;
      padding: 0;
    }
    .navbar {
      background-color: #25385C;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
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
      color: rgb(255, 255, 255);
      text-decoration: none;
      padding: 8px 12px;
      letter-spacing: 0.5px;
      transition: transform 0.2s ease;
      display: inline-block;
    }
    .nav-links a:hover {
      color: #ffee00;
      transform: translateY(-2px);
    }

    .profile-icon {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #25385C;
      font-weight: bold;
      cursor: pointer;
    }

    /* Hamburger button */
    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
    }
    .hamburger span {
      width: 25px;
      height: 3px;
      background: white;
    }

    /* Mobile menu */
    .mobile-menu {
      display: none;
      flex-direction: column;
      background-color: #25385C;
      padding: 15px;
    }
    .mobile-menu a {
      text-align: left;
      padding: 10px 0;
      font-size: 16px;
      color: white;
      text-decoration: none;
    }
    .mobile-menu a:hover {
      color: #ffee00;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .nav-links {
        display: none;
      }
      .hamburger {
        display: flex;
      }
      .mobile-menu.active {
        display: flex;
      }
      /* profile text khusus di hamburger */
      .profile-text {
        display: block;
      }
    }
    @media (min-width: 769px) {
      .profile-text {
        display: none;
      }
    }

    .container-pro {
      max-width: 100%;
      margin: 0 auto;
      padding: 20px;
    }
    .container {
      padding: 30px;
    }
    .container h2 {
      font-size: 22px;
      margin-bottom: 20px;
    }
    .card {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .profile-pic {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 20px;
    }
    .profile-pic img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #ddd;
    }
    .file-input input {
      display: none;
    }
    .file-input label {
      background: #e0e7ff;
      color: #3730a3;
      padding: 8px 20px;
      border-radius: 999px;
      cursor: pointer;
      font-size: 14px;
      display: inline-block;
      transition: background 0.2s ease;
    }
    .file-input label:hover {
      background: #c7d2fe;
    }
    .form-group {
      margin-bottom: 15px;
    }
    label {
      display: block;
      margin-bottom: 5px;
      font-size: 14px;
    }
    input[type="text"], input[type="email"], input[type="password"] {
      width: 98%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    button {
      background: #111827;
      color: #fff;
      border: none;
      padding: 10px 20px;
      font-size: 14px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s ease;
    }
    button:hover {
      background: #374151;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <div class="navbar">
    <h1>User</h1>
    <div class="nav-links">
      <a href="{{ route('beranda') }}">Dashboard</a>
      <a href="{{ route('perangkat') }}">Daftar Perangkat</a>
      <a href="{{ route('laporan') }}">Laporan</a>
      <div class="profile-icon">
        <a href="{{ route('profil') }}">👤</a>
      </div>
    </div>

    <!-- Hamburger -->
    <div class="hamburger" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="{{ route('beranda') }}">Dashboard</a>
    <a href="{{ route('perangkat') }}">Daftar Perangkat</a>
    <a href="{{ route('laporan') }}">Laporan</a>
    <a href="{{ route('profil') }}" class="profile-text">Profile</a>
  </div>

  <!-- Content -->
  <div class="container">
    <h2>Profil</h2>
    <div class="container-pro">
      <!-- Informasi Profil -->
      <div class="card">
        <h2>Informasi Profil</h2>
        <div class="profile-pic">
          <img id="preview" src="https://via.placeholder.com/70" alt="Foto Profil">
          <div class="file-input">
            <input type="file" id="fileUpload" accept="image/*">
            <label for="fileUpload">Choose File</label>
          </div>
        </div>

        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" id="name" value="ZeNn ID">
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" value="usgaleris@gmail.com">
        </div>

        <button onclick="saveProfile()">SAVE</button>
      </div>

      <!-- Ubah Password -->
      <div class="card">
        <h2>Ubah Password</h2>
        <div class="form-group">
          <label for="password">Password Baru</label>
          <input type="password" id="password">
        </div>
        <div class="form-group">
          <label for="confirmPassword">Konfirmasi Password</label>
          <input type="password" id="confirmPassword">
        </div>
        <button onclick="updatePassword()">Update</button>
      </div>
    </div>
  </div>

  <script>
    function toggleMenu() {
      document.getElementById("mobileMenu").classList.toggle("active");
    }

    const fileUpload = document.getElementById('fileUpload');
    const preview = document.getElementById('preview');

    fileUpload.addEventListener('change', function() {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(file);
      }
    });

    function saveProfile() {
      const name = document.getElementById("name").value;
      const email = document.getElementById("email").value;
      alert("Profil disimpan!\nNama: " + name + "\nEmail: " + email);
    }

    function updatePassword() {
      const pass = document.getElementById("password").value;
      const confirmPass = document.getElementById("confirmPassword").value;

      if (pass !== confirmPass) {
        alert("Password tidak cocok!");
        return;
      }
      if (pass.length < 6) {
        alert("Password minimal 6 karakter!");
        return;
      }
      alert("Password berhasil diubah!");
    }
  </script>
</body>
</html>
