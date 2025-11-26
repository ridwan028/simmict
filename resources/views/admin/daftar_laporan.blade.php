<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Laporan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}">
</head>
<style>
  input::placeholder {
    padding-left: 20px;
  }
  .edit {
      color: rgb(255, 208, 0);
  }
  .detail {
      color: rgb(0, 140, 255);
  }
  .delete {
      color: rgb(255, 0, 0);
  }

    /* .status.pending {
      background: rgba(255, 243, 205, 0.9);
      color: #856404;
      border: 1px solid rgba(255, 238, 186, 0.9);
    } */
</style>
<body class="bg-gray-100 h-screen overflow-hidden">
<x-admin-layout>
  <div class="flex flex-col min-h-screen">

    <!-- Header -->
    <header :class="open ? 'left-64' : 'left-20'" class="h-screen h-16 bg-white border-b flex items-center px-6 shadow-sm fixed top-0 left-64 right-0 z-10 transition-[left] duration-300 flex-1">
      <h1 class="text-xl font-semibold">Daftar Laporan</h1>
      {{-- <div>
        <i class="fas fa-user-circle text-2xl text-gray-500"></i>
      </div> --}}
    </header>
    <br>
    <!-- Content -->
    <main class="p-6 flex-1">

      <!-- Action Bar -->
      <div class="pt-6 flex items-center justify-between mb-6 flex-wrap gap-4">
        <div class="flex items-center gap-3 flex-wrap">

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
                                placeholder="Cari Laporan...">
                        </div>
        </div>

        <!-- Filter Buttons -->
        <div class="flex gap-3 flex-wrap">
          <button class="status-btn px-4 py-2 rounded-full bg-indigo-900 text-white shadow" data-status="all">Semua</button>
          <button class="status-btn px-4 py-2 rounded-full bg-gray-200 text-gray-600 hover:bg-gray-300" data-status="Pending">Pending</button>
          <button class="status-btn px-4 py-2 rounded-full bg-gray-200 text-gray-600 hover:bg-gray-300" data-status="Diproses">Diproses</button>
          <button class="status-btn px-4 py-2 rounded-full bg-gray-200 text-gray-600 hover:bg-gray-300" data-status="Selesai">Selesai</button>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full border-collapse text-sm text-left text-gray-700 table-fixed">
          <thead class="border-b text-gray-600 uppercase text-xs bg-gray-50">
            <tr>
              <th class="px-6 py-3 w-12">No</th>
              <th class="px-6 py-3 w-1/4">Nama Pelapor</th>
              <th class="px-6 py-3 w-1/4">Tanggal</th>
              <th class="px-6 py-3 w-1/5">Status</th>
              <th class="px-6 py-3 text-center w-1/4">Aksi</th>
            </tr>
          </thead>
         <tbody id="laporanList" class="divide-y">
  @forelse($daftar_laporans as $i => $laporan)
    <tr class="hover:bg-gray-50 transition">
      <td class="px-6 py-3">{{ $i+1 }}</td>
      <td class="px-6 py-3 truncate">{{ $laporan->user->name ?? '-' }}</td>
      <td class="px-6 py-3">{{ $laporan->tanggal_laporan }}</td>
      <td class="px-6 py-3 status pending">{{ ucfirst($laporan->status) }}</td>
      <td class="px-6 py-3">
        <div class="flex justify-center gap-2">

          <!-- Detail -->
          <button onclick="window.location.href='{{ route('admin.laporan.show', $laporan->slug) }}'"
                  class="w-8 h-8 flex items-center justify-center border border-blue-400 rounded hover:bg-blue-50 detail"
                  title="Detail">
            <i class="fa-solid fa-newspaper"></i>
          </button>

          @if($laporan->status != 'selesai')
            <!-- Edit -->
             <button type="button"
                onclick="document.getElementById('modalEditStatus-{{ $laporan->id }}').classList.remove('hidden')"
                class="w-8 h-8 flex items-center justify-center border border-yellow-400 rounded hover:bg-yellow-50 edit"
                title="Edit Status">
              <i class="fa-solid fa-pencil"></i>
            </button>
          @else
            <!-- Delete -->
            <button onclick="if(confirm('Yakin hapus laporan ini?')) {
                        document.getElementById('delete-form-{{ $laporan->id }}').submit();
                      }"
                    class="w-8 h-8 flex items-center justify-center border border-red-400 rounded hover:bg-red-50 delete"
                    title="Delete">
              <i class="fa-solid fa-xmark"></i>
            </button>

            <form id="delete-form-{{ $laporan->id }}"
                  action="{{ route('admin.laporan.delete', $laporan->id) }}"
                  method="POST" style="display: none;">
              @csrf
              @method('DELETE')
            </form>
          @endif
        </div>
      </td>
    </tr>
        {{-- modal --}}
        <div id="modalEditStatus-{{ $laporan->id }}"
            class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-96">
            <h2 class="text-lg font-semibold mb-4">Edit Status Laporan</h2>

            <form action="{{ route('admin.laporan.update', $laporan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="status-{{ $laporan->id }}" class="block mb-2">Status:</label>
            <select name="status" id="status-{{ $laporan->id }}" class="w-full border p-2 rounded mb-4">
                <option value="pending" {{ $laporan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="diproses" {{ $laporan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ $laporan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <div class="flex justify-end gap-2">
                <button type="button"
                        onclick="document.getElementById('modalEditStatus-{{ $laporan->id }}').classList.add('hidden')"
                        class="bg-gray-400 text-white px-3 py-1 rounded">
                Batal
                </button>
                <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded">
                Simpan
                </button>
            </div>
            </form>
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
<script>
  // Data contoh

document.addEventListener("DOMContentLoaded", () => {
  const laporanList = document.getElementById("laporanList");
  const searchInput = document.getElementById("searchInput");
  const searchIcon = document.getElementById("searchIcon");
  const statusButtons = document.querySelectorAll(".status-btn");
  let currentStatus = "all";

  function filterTable(status) {
    currentStatus = status.toLowerCase();
    const keyword = searchInput.value.toLowerCase();

    laporanList.querySelectorAll("tr").forEach(row => {
      const nama   = row.querySelector("td:nth-child(2)")?.innerText.toLowerCase() || "";
      const tanggal= row.querySelector("td:nth-child(3)")?.innerText.toLowerCase() || "";
      const stat   = row.querySelector("td:nth-child(4)")?.innerText.toLowerCase() || "";

      const matchStatus = (currentStatus === "all" || stat === currentStatus);
      const matchKeyword = (
        nama.includes(keyword) ||
        tanggal.includes(keyword) ||
        stat.includes(keyword)
      );

      if (matchStatus && matchKeyword) {
        row.style.display = "";
      } else {
        row.style.display = "none";
      }
    });
  }

  // Event filter button
  statusButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      statusButtons.forEach(b => b.classList.remove("bg-indigo-900","text-white","shadow"));
      statusButtons.forEach(b => b.classList.add("bg-gray-200","text-gray-600"));

      btn.classList.remove("bg-gray-200","text-gray-600");
      btn.classList.add("bg-indigo-900","text-white","shadow");

      filterTable(btn.dataset.status);
    });
  });

  // Event search
  searchInput.addEventListener("input", () => {
    searchIcon.style.opacity = searchInput.value.trim() !== "" ? "0" : "1";
    filterTable(currentStatus);
  });
});

  // Event filter
  statusButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      statusButtons.forEach(b => b.classList.remove("bg-indigo-900","text-white","shadow"));
      statusButtons.forEach(b => b.classList.add("bg-gray-200","text-gray-600"));

      btn.classList.remove("bg-gray-200","text-gray-600");
      btn.classList.add("bg-indigo-900","text-white","shadow");

      filterLaporans(btn.dataset.status);
    });
  });

  // Render awal
  renderLaporans(laporans);
</script>
</body>
</html>
