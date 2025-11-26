<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Detail Laporan</title>
  <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
  />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    @media (max-width: 480px) {
      .card-grid {
        grid-template-columns: 1fr;
      }
      .filters {
        flex-direction: column;
      }
      .filter-btn {
        width: 100%;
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
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
      color: #333;
      line-height: 1.6;
      padding: 20px;
    }
    .detail-card {
      max-width: 100%;
      margin: 40px auto;
      background: #f4f4f4;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .detail-header {
      display: flex;
      gap: 20px;
      margin-bottom: 20px;
    }
    .img-placeholder,
    .detail-image {
      width: 400px;
      height: 300px;
      border-radius: 8px;
      background-color: #d3d3d3;
      object-fit: cover;
      flex-shrink: 0;
    }
    .detail-info {
      flex-grow: 1;
      font-size: 15px;
      color: #555;
    }
    .detail-info p {
      margin: 6px 0;
    }
    .label {
      font-weight: 600;
      width: 140px;
      height: 30px;
      display: inline-block;
      color: #333;
    }
    .section-separator {
      border-top: 1px solid #ccc;
      margin: 20px 0;
    }
    .label-deskripsi {
      font-weight: 600;
      font-size: 14px;
      margin-bottom: 8px;
      color: #333;
      display: block;
    }
    textarea#deskripsi-laporan {
      width: 100%;
      min-height: 120px;
      border-radius: 8px;
      border: 1px solid #ccc;
      padding: 10px;
      font-size: 14px;
      resize: vertical;
      background-color: #fff;
      color: #333;
    }
    button#btnTutup {
      margin-top: 15px;
      background-color: #2c3e70;
      color: white;
      padding: 8px 18px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    button#btnTutup:hover {
      background-color: #1a2a49;
    }
  </style>
</head>
<body>
  <x-admin-layout>
   <div class="detail-card" id="detailContent">
  <div class="detail-header">
    <img src="{{ $daftar_laporan->foto ? asset('uploads/' . $daftar_laporan->foto) : asset('img/placeholder.png') }}"
         alt="gambar laporan"
         class="detail-image img-placeholder"
         id="imgLaporan" />

    <div class="detail-info">
      <p><span class="label">Nama Perangkat</span>
         <span id="namaPerangkat">: {{ $daftar_laporan->manajemen->nama_barang }}</span>
      </p>
      <p><span class="label">Kategori Perangkat</span>
         <span id="kategoriPerangkat">: {{ $daftar_laporan->manajemen->kategori ?? '-' }}</span>
      </p>
      <p><span class="label">Kode Perangkat</span>
         <span id="kodePerangkat">: {{ $daftar_laporan->manajemen->kode_barang ?? '-' }}</span>
      </p>
    </div>
  </div>

  <hr class="section-separator" />

  <label for="deskripsi-laporan" class="label-deskripsi">Deskripsi Laporan</label>
  <textarea id="deskripsi-laporan" readonly>{{ $daftar_laporan->deskripsi ?? 'Data laporan tidak ditemukan.' }}</textarea>

  <button id="btnTutup" type="button">Tutup</button>
</div>

  </x-admin-layout>

  <script>
    // Ambil parameter ID dari URL
    const params = new URLSearchParams(window.location.search);
    const id = parseInt(params.get("id")); // id adalah angka timestamp
    document.getElementById("btnTutup").addEventListener("click", () => {
      // Jika ingin menutup halaman detail misalnya kembali ke halaman sebelumnya:
      window.history.back();
    });
  </script>
</body>
</html>
