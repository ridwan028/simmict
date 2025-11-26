<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}">
</head>
<style>
  input::placeholder {
  padding-left: 20px; /* geser isi placeholder ke kanan */
}
.modal-header {
  background-color: #2A3D66;
  color: white;
}

</style>
<body class="bg-gray-100 h-screen overflow-hidden">>
<x-admin-layout>
  <div class="flex flex-col min-h-screen">

    <!-- Header -->
    <header :class="open ? 'left-64' : 'left-20'" class="h-screen h-16 bg-white border-b flex items-center px-6 shadow-sm fixed top-0 left-64 right-0 z-10 transition-[left] duration-300 flex-1">
      <h1 class="text-xl font-semibold">Daftar Admin</h1>
      {{-- <div>
        <i class="fas fa-user-circle text-2xl text-gray-500"></i>
      </div> --}}
    </header>
    <!-- Content -->
    <main class="p-6 flex-1">

      <!-- Action Bar -->
      <div class="pt-6 flex items-center justify-between mb-6">
          <div class="flex items-center gap-3">
            <!-- Add Button -->
           <!-- Tombol bulat (buka modal) -->
<button type="button" class="w-10 h-10 bg-indigo-900 text-white rounded-full text-xl"
        data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
  <i class="relative -top-0.5">+</i>
</button>

<!-- Modal -->
        <div class="modal fade" id="modalTambahAdmin" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="labelTambahAdmin" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header bg-indigo-900 text-white">
                <h1 class="modal-title fs-5" id="labelTambahAdmin">Tambah Admin</h1>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.tambah_admin.store') }}" method="POST">
                @csrf
            <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Nama Pengguna</label>
                <input type="text" name="name" class="form-control" required
                    value="{{ old('name') }}" autocomplete="off"
                    placeholder="Masukkan nama pengguna">
            </div>
            <div class="mb-3">
                <label class="form-label">Email / Username</label>
                <input type="email" name="email" class="form-control" required
                    value="{{ old('email') }}" autocomplete="new-email"
                    placeholder="Masukkan email">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required
                    autocomplete="new-password" placeholder="Masukkan password">
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required
                    autocomplete="new-password" placeholder="Ulangi password">
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>
        </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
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
                                placeholder="Cari Pengguna...">
                        </div>
        </div>

        <!-- Filter Buttons -->

      </div>

      <!-- Table -->
<div class="overflow-x-auto bg-white shadow rounded-lg">
  <table class="w-full border-collapse text-sm text-left text-gray-700 table-fixed">
    <thead class="border-b text-gray-600 uppercase text-xs bg-gray-50">
      <tr>
        <th class="px-6 py-3 w-12">No</th>
        <th class="px-6 py-3 w-1/4">Nama Pengguna</th>
        <th class="px-6 py-3 w-1/4">Role pengguna</th>
        <th class="px-6 py-3 w-1/5">password</th>
        <th class="px-6 py-3 text-center w-1/4">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100"id="userTable" >
        @foreach ($users as $user)
        <tr>
            <td class="px-6 py-3">{{ $loop->iteration }}</td>
            <td class="px-6 py-3">{{ $user->name }}</td>
            <td class="px-6 py-3">{{ $user->role }}</td>
            <td class="px-6 py-3">*********</td>
            <td class="px-6 py-3">
        <div class="flex justify-center gap-2">
            <!-- Tombol Edit -->
            <button type="button"
                    class="w-8 h-8 flex items-center justify-center border border-yellow-400 rounded text-yellow-500 hover:bg-yellow-50"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEditAdmin{{ $user->id }}">
                <i class="fa-solid fa-pencil"></i>
            </button>

            <!-- Tombol Hapus -->
            <form action="{{ route('admin.tambah_admin.delete', $user->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-8 h-8 flex items-center justify-center border border-red-400 rounded text-red-500 hover:bg-red-50">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </form>
        </div>
    </td>
</tr>
        <!-- Modal Edit -->
        <div class="modal fade" id="modalEditAdmin{{ $user->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="labelEditAdmin{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header bg-indigo-900 text-white">
                <h1 class="modal-title fs-5" id="labelEditAdmin{{ $user->id }}">Edit Admin</h1>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.tambah_admin.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin ganti">
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                </div>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
            </div>
        </div>
        </div>
        @endforeach
    </tbody>
  </table>
</div>

    </main>
  </div>
</x-admin-layout>

<!-- Script -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>

  const maintenanceList = document.getElementById("maintenanceList");
 const searchInput = document.getElementById("searchInput");
const searchIcon = document.getElementById("searchIcon");
const userTable = document.getElementById("userTable");

searchInput.addEventListener("input", function () {
  const keyword = this.value.toLowerCase();

  // sembunyikan ikon ketika user ngetik
  searchIcon.style.opacity = keyword ? "0" : "1";

  const rows = userTable.getElementsByTagName("tr");
  for (let i = 0; i < rows.length; i++) {
    const rowText = rows[i].innerText.toLowerCase();
    rows[i].style.display = rowText.includes(keyword) ? "" : "none";
  }
});

  // Filter
  function filterMaintenances(status) {
    currentStatus = status;
    let filtered = maintenances;

    if (status !== "all") {
      filtered = filtered.filter(m => m.status === status);
    }

    const keyword = searchInput.value.toLowerCase();
    filtered = filtered.filter(m =>
      m.nama.toLowerCase().includes(keyword) ||
      m.role.toLowerCase().includes(keyword) ||
      m.status.toLowerCase().includes(keyword)
    );

    renderMaintenances(filtered);
  }

  // Event search
  // Event search
searchInput.addEventListener("input", () => {
  // sembunyikan / tampilkan ikon
  if (searchInput.value.trim() !== "") {
    searchIcon.style.opacity = "0";
  } else {
    searchIcon.style.opacity = "1";
  }

  filterMaintenances(currentStatus);
});


  // Event filter
//   statusButtons.forEach(btn => {
//     btn.addEventListener("click", (e) => {
//       statusButtons.forEach(b => b.classList.remove("bg-indigo-900","text-white","shadow"));
//       statusButtons.forEach(b => b.classList.add("bg-gray-200","text-gray-600"));

//       e.target.classList.remove("bg-gray-200","text-gray-600");
//       e.target.classList.add("bg-indigo-900","text-white","shadow");

//       filterMaintenances(e.target.dataset.status);
//     });
//   });

  // Render awal
//   renderMaintenances(maintenances);
</script>
</body>
</html>