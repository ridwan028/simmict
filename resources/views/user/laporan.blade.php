<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Barang</title>
  <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
      color: #333;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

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

    .container {
      max-width: 90%;
      margin: 4px auto;
      padding: 20px;
    }

    .forms {
      background: white;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    @media (max-width: 768px) {
      .container {
        max-width: 100%;
        margin: 4px auto;
        padding: 20px;

    }

    }
    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
    }

    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 14px;
    }

    .button {
      background-color: #25385C;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    #laporanOutput {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 25px;
    }

    .laporan-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      position: relative;
      aspect-ratio: 1/1.2;
    }

    .laporan-card img {
      width: 100%;
      height: 55%;
      object-fit: cover;
    }

    .laporan-card .info {
      padding: 15px;
      flex: 1;
    }

    .laporan-card h4 {
      margin: 5px 0 8px 0;
      color: #25385C;
      font-size: 18px;
    }

    .laporan-card p {
      margin: 4px 0;
      font-size: 14px;
      color: #444;
    }

    .deskripsi {
      max-height: 40px;
      overflow: hidden;
      text-overflow: ellipsis;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
    }

    .selengkapnya {
      display: inline-block;
      margin-top: 5px;
      font-size: 13px;
      font-weight: 600;
      color: #25385C;
      text-decoration: none;
    }

    .selengkapnya:hover {
      text-decoration: underline;
    }

    .status {
      position: absolute;
      top: 10px;
      right: 10px;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 600;
      opacity: 0.85;
    }

    .status.pending {
      background: rgba(255, 243, 205, 0.9);
      color: #856404;
      border: 1px solid rgba(255, 238, 186, 0.9);
    }
    .status.diproses {
      background: rgba(59, 130, 246, 0.08);
      color: #1e3a8a;
      border: 1px solid rgba(59, 130, 246, 0.12);
    }
    .status.selesai {
      background: rgba(34, 197, 94, 0.08);
      color: #14532d;
      border: 1px solid rgba(34, 197, 94, 0.12);
    }
    .status.ditolak {
      background: rgba(239, 68, 68, 0.08);
      color: #7f1d1d;
      border: 1px solid rgba(239, 68, 68, 0.12);
    }

    .card-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      padding: 12px 15px;
      border-top: 1px solid #eee;
      background: #fafafa;
    }

    .btn-edit {
      background-color: #f0ad4e;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
    }

    .btn-delete {
      background-color: #d9534f;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
    }
    .line {
      border: none;
      height: 1px;
      width: 100%;
      background-color: #e2e2e2; /* warna garis */
      margin: 20px auto; /* jarak */
    }
  </style>
</head>
<body>
  <x-user-layout>
      <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Laporan') }}</h2>
    </x-slot>

  <div class="container">
    @if(session('success'))
      <div class="forms" style="border-left:4px solid #1f9d3a; padding:12px; margin-bottom:12px;">
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div class="forms" style="border-left:4px solid #ef4444; padding:12px; margin-bottom:12px; color:#7f1d1d;">
        <strong>Terjadi kesalahan:</strong>
        <ul style="margin-top:6px">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form id="laporanForm" action="{{ route('user.laporan.store') }}" class="forms" method="POST" enctype="multipart/form-data">
        @csrf
       <label for="namaBarang">Nama Barang:</label>
      <select name="manajemen_id" id="namaBarang" required>
        <option value="">-- Pilih Nama Barang --</option>
        @foreach ($manajemens as $nama_barang)
            <option value="{{ $nama_barang->id }}">{{ $nama_barang->nama_barang }}</option>
        @endforeach
      </select>

      <label for="deskripsi">Deskripsi Laporan:</label>
      <textarea id="deskripsi" name="deskripsi" rows="3" required></textarea>

      <label for="jenisBarang">Jenis Barang:</label>
      <select name="jenis_barang" id="jenisBarang">
        <option value=""> Pilih Jenis </option>
             @foreach ($kategori as $k)
               <option value="{{ $k }}">{{ $k }}</option>
             @endforeach
      </select>

     <div class="mb-3">
        <label for="tanggal_jadwal" class="form-label">Tanggal Jadwal</label>
        <input type="date" class="form-control" id="tanggal_jadwal" name="tanggal_laporan" required>
     </div>

      <label for="gambar">Upload Gambar Barang:</label>
      <input type="file" name='foto' id="gambar" accept="image/*" required>
      <br>
      <br>
      <button class="button" type="submit">Kirim Laporan</button>
    </form>

    <h2>Hasil Laporan</h2>
    <hr class="line">
    <div id="laporanOutput">

        @foreach ($daftar_laporans as $laporan)
        <div class="laporan-card">
          {{-- status badge: class name follows status value for styling --}}
          <span class="status {{ strtolower($laporan->status) }}">{{ ucfirst($laporan->status) }}</span>
            <img src="{{ url('uploads/' . $laporan->foto) }}" alt="{{ $laporan->manajemen->nama_barang }}">
            <div class="info">
              <h4>{{ $laporan->manajemen->nama_barang }}</h4>
              <p><strong>Jenis:</strong> {{ $laporan->jenis_barang ?? optional(optional($laporan->manajemen)->aset)->kategori ?? '—' }}</p>
                <p class="deskripsi">{{ $laporan->deskripsi }}</p>
              <p><strong>Tanggal:</strong> {{ $laporan->tanggal_laporan }}</p>
                <a href="{{ route('user.laporan.detail', $laporan->slug) }}" class="selengkapnya">Selengkapnya</a>
            </div>
    </div>
    @endforeach
  </div>
</x-user-layout>
    <script>
      // Image preview for the upload input — client-side enhancement only (server still handles upload)
      document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('gambar');
        if (!input) return;
        const previewWrapper = document.createElement('div');
        previewWrapper.style.marginTop = '8px';
        input.parentNode.insertBefore(previewWrapper, input.nextSibling);

        input.addEventListener('change', function () {
          previewWrapper.innerHTML = '';
          const file = input.files && input.files[0];
          if (!file) return;
          if (!file.type.startsWith('image/')) {
            previewWrapper.textContent = 'File bukan gambar.';
            return;
          }
          const img = document.createElement('img');
          img.style.maxWidth = '220px';
          img.style.borderRadius = '6px';
          img.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
          const reader = new FileReader();
          reader.onload = function (e) { img.src = e.target.result; };
          reader.readAsDataURL(file);
          previewWrapper.appendChild(img);
        });
      });
    </script>
</body>
</html>
