<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemeliharaan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}">
</head>
<style>
  input::placeholder {
    padding-left: 20px; /* geser isi placeholder ke kanan */
  }
</style>
<body class="bg-gray-100 h-screen overflow-hidden">
<x-admin-layout>
  <div class="flex flex-col min-h-screen">

    <!-- Header -->
    <header :class="open ? 'left-64' : 'left-20'" class="h-screen h-16 bg-white border-b flex items-center px-6 shadow-sm fixed top-0 left-64 right-0 z-10 transition-[left] duration-300 flex-1">
      <h1 class="text-xl font-semibold">Pemeliharaan</h1>
    </header>
    <br>

    <!-- Content -->
    <main class="p-6 flex-1">

      <!-- Action Bar -->
      <div class="pt-6 flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
          <!-- Add Button -->
          <button type="button" class="w-10 h-10 bg-indigo-900 text-white rounded-full text-xl relative"  data-bs-toggle="modal"  data-bs-target="#staticBackdrop">
            <i class="relative -top-0.5">+</i>
          </button>

          <!-- Modal -->
          <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Barang</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form id="pemeliharaanForm" method="POST" action="{{ route('admin.pemeliharaan.store') }}">
                    @csrf
                    <div class="mb-3">
                      <label for="manajemen_id" class="form-label">Pilih Perangkat</label>
                      <select class="form-select" id="manajemen_id" name="manajemen_id" required>
                        <option value="">Pilih perangkat</option>
                        @foreach($manajemens as $manajemen)
                          <option value="{{ $manajemen->id }}">{{ $manajemen->nama_barang }}</option>
                        @endforeach
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="tanggal_jadwal" class="form-label">Tanggal Jadwal</label>
                      <input type="date" class="form-control" id="tanggal_jadwal" name="tanggal_jadwal" required>
                    </div>

                    <div class="mb-3">
                      <label for="status" class="form-label">Status</label>
                      <select class="form-select" id="status" name="status" required>
                        <option value="">Pilih status</option>
                        <option value="dijadwalkan">Dijadwalkan</option>
                        <option value="sedang dikerjakan">Sedang Dikerjakan</option>
                        <option value="selesai">Selesai</option>
                      </select>
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                      <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <!-- Search -->
          <div
                            class="relative flex items-center w-[300px] md:w-[500px]
                            border rounded-full bg-white
                            focus-within:ring-2 focus-within:ring-indigo-500 overflow-hidden">

                            <!-- Icon Search -->
                            <svg id="searchIcon" xmlns="http://www.w3.org/2000/svg"
                                class="ml-3 h-5 w-5 text-gray-400 pointer-events-none flex-shrink-0" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>

                            <!-- Input Search -->
                            <input id="searchInput" type="text"
                                class="flex-1 py-2 px-3 bg-transparent
                                focus:outline-none focus:ring-0 border-0 shadow-none"
                                placeholder="Cari perangkat...">
                        </div>
        </div>

        <!-- Filter Buttons -->
        <div class="flex gap-3 flex-wrap">
          <button class="status-btn px-4 py-2 rounded-full bg-indigo-900 text-white shadow" data-status="all">Semua</button>
          <button class="status-btn px-4 py-2 rounded-full bg-gray-200 text-gray-600 hover:bg-gray-300" data-status="sedang dikerjakan">Sedang Dikerjakan</button>
          <button class="status-btn px-4 py-2 rounded-full bg-gray-200 text-gray-600 hover:bg-gray-300" data-status="selesai">Selesai</button>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full border-collapse text-sm text-left text-gray-700 table-fixed">
          <thead class="border-b text-gray-600 uppercase text-xs bg-gray-50">
            <tr>
              <th class="px-6 py-3 w-12">No</th>
              <th class="px-6 py-3 w-1/4">Nama Aset</th>
              <th class="px-6 py-3 w-1/4">Tanggal Jadwal</th>
              <th class="px-6 py-3 w-1/5">Status</th>
              <th class="px-6 py-3 text-center w-1/4">Aksi</th>
            </tr>
          </thead>
         <tbody class="divide-y">
  @forelse ($pemeliharaans as $pemeliharaan)
    <tr class="hover:bg-gray-50 transition">
      <td class="px-6 py-3">{{ $loop->iteration }}</td>
      <td class="px-6 py-3 truncate">{{ $pemeliharaan->manajemen->nama_barang }}</td>
      <td class="px-6 py-3">{{ $pemeliharaan->tanggal_jadwal ?? '-' }}</td>
      <td class="px-6 py-3 capitalize">{{ $pemeliharaan->status }}</td>

      <!-- Kolom Aksi -->
      <td class="px-6 py-3 flex justify-center gap-2">
        @if(strtolower($pemeliharaan->status) != "selesai")
          <!-- Tombol Edit (buka modal) -->
          <button type="button"
              class="w-8 h-8 flex items-center justify-center border border-yellow-400 rounded text-yellow-500 hover:bg-yellow-50"
              data-bs-toggle="modal" data-bs-target="#modalEditStatus-{{ $pemeliharaan->id }}"
              title="Edit Status">
              <i class="fa-solid fa-pencil"></i>
          </button>
        @else
          <!-- Tombol Delete -->
          <form action="{{ route('admin.pemeliharaan.delete',$pemeliharaan->id) }}" method="POST"
              onsubmit="return confirm('Yakin hapus data ini?')">
              @csrf
              @method('DELETE')
              <button type="submit"
                  class="w-8 h-8 flex items-center justify-center border border-red-400 rounded text-red-500 hover:bg-red-50"
                  title="Hapus">
                  <i class="fa-solid fa-trash"></i>
              </button>
          </form>
        @endif
      </td>
    </tr>

    <!-- Modal Edit Status -->
    <div class="modal fade" id="modalEditStatus-{{ $pemeliharaan->id }}" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalEditStatusLabel-{{ $pemeliharaan->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalEditStatusLabel-{{ $pemeliharaan->id }}">Edit Status Pemeliharaan</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.pemeliharaan.update',$pemeliharaan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="status-{{ $pemeliharaan->id }}" class="form-label">Status</label>
                            <select name="status" id="status-{{ $pemeliharaan->id }}" class="form-select" required>
                                <option value="dijadwalkan" {{ strtolower($pemeliharaan->status) == 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                                <option value="sedang dikerjakan" {{ strtolower($pemeliharaan->status) == 'sedang dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                                <option value="selesai" {{ strtolower($pemeliharaan->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
  @empty
    <tr>
      <td colspan="5" class="text-center text-gray-500 py-4">Tidak ada data</td>
    </tr>
  @endforelse
</tbody>
        </table>
      </div>

    </main>
  </div>
</x-admin-layout>

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const searchInput = document.getElementById("searchInput");
const searchIcon = document.getElementById("searchIcon");
const statusButtons = document.querySelectorAll(".status-btn");
let currentStatus = "all";

function filterMaintenances(status) {
  const rows = document.querySelectorAll("tbody tr");
  currentStatus = status;

  rows.forEach(row => {
    const statusText = row.querySelector("td:nth-child(4)")?.innerText.trim().toLowerCase();
    const nameText = row.querySelector("td:nth-child(2)")?.innerText.trim().toLowerCase();
    const searchVal = searchInput.value.trim().toLowerCase();

    let matchStatus = (status === "all") || (statusText === status.toLowerCase());
    let matchSearch = !searchVal || nameText.includes(searchVal);

    row.style.display = (matchStatus && matchSearch) ? "" : "none";
  });
}

// Event search
searchInput.addEventListener("input", () => {
  searchIcon.style.opacity = searchInput.value.trim() ? "0" : "1";
  filterMaintenances(currentStatus);
});

// Event filter buttons
statusButtons.forEach(btn => {
  btn.addEventListener("click", (e) => {
    e.preventDefault();
    statusButtons.forEach(b => b.classList.remove("bg-indigo-900","text-white","shadow"));
    statusButtons.forEach(b => b.classList.add("bg-gray-200","text-gray-600"));

    btn.classList.remove("bg-gray-200","text-gray-600");
    btn.classList.add("bg-indigo-900","text-white","shadow");

    filterMaintenances(btn.dataset.status);
  });
});

// Render awal
filterMaintenances("all");
</script>
</body>
</html>
