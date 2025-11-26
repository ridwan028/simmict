<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Aset</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/logoo.png') }}">
</head>

<body class="bg-gray-100 h-screen"> <!-- Ubah dari h-screen overflow-hidden ke min-h-screen -->
    <style>
        .modal-header {
            background-color: #2A3D66;
            color: white;
        }

        .btn-close {
            background-color: white;
            color: white;
        }

        .btn-trash {
            background-color: #e74c3c;
            /* merah */
            justify-content: center;
            width: 13%;
            height: 12%;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            /* jarak antara icon & teks */
        }

        .btn-trash:hover {
            background-color: #c0392b;
            /* merah lebih gelap */
        }

        .btn-edit {
            background-color: #ffd500;
            /* biru */
            justify-content: center;
            color: white;
            border: none;
            width: 13%;
            height: 12%;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-edit:hover {
            background-color: #ffa200;
            /* biru lebih gelap */
        }

        .add i {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Tambahan styling untuk scroll */
        .content-wrapper {
            height: calc(100vh - 80px);
            /* Tinggi viewport dikurangi tinggi header */
            overflow-y: auto;
            margin-top: 80px;
            /* Sesuaikan dengan tinggi header */
        }
    </style>
    <x-admin-layout>
        <div class="flex flex-col min-h-screen">

            <!-- Header -->
            <header :class="open ? 'left-64' : 'left-20'"
                class="h-16 bg-white border-b flex items-center px-6 shadow-sm fixed top-0 left-64 right-0 z-10 transition-[left] duration-300">
                <h1 class="text-xl font-semibold">Manajemen Aset</h1>
                {{-- <div>
      </div> --}}
            </header>
            <br>

            <main class="p-6">

                <!-- Action Bar -->
                <div class="pt-6 flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <!-- Add Button -->
                        <button type="button"
                            class="w-10 h-10 bg-indigo-900 text-white rounded-full flex items-center justify-center text-xl"
                            onclick="openmanajemenModal('{{ route('admin.manajemen.store') }}')">
                            <i class="relative -top-0.5">+</i>
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="manajemenModal" data-bs-backdrop="static" data-bs-keyboard="false"
                            tabindex="-1" aria-labelledby="manajemenModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="manajemenModalLabel">Tambah Data Perangkat</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <form id="manajemenForm" method="POST" enctype="multipart/form-data"
                                        action="">
                                        @csrf
                                        <div id="methodField"></div>
                                        <!-- @method('PUT') ditambahkan via JS kalau edit -->

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="barang_id" class="form-label">Pilih Aset (Nama Barang)</label>
                                                <select id="barang_id" name="barang_id"
                                                    class="form-select @error('barang_id') is-invalid @enderror" required>
                                                    <option value="">-- Pilih aset dari daftar aset --</option>
                                                    @foreach($asets ?? [] as $aset)
                                                        <option value="{{ $aset->id }}"
                                                            {{ old('barang_id', $manajemensdetail->barang_id ?? '') == $aset->id ? 'selected' : '' }}>
                                                            {{ $aset->nama_barang }} ({{ $aset->kategori ?? '-' }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('barang_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="kode_barang" class="form-label">Kode Perangkat</label>
                                                <input type="text"
                                                    class="form-control @error('kode_barang') is-invalid @enderror"
                                                    id="kode_barang" name="kode_barang"
                                                    value="{{ old('kode_barang', $manajemensdetail->kode_barang ?? ($suggestedKode ?? '')) }}"
                                                    placeholder="Masukkan kode perangkat" required>
                                                @error('kode_barang')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- kategori now comes from selected aset (barang_id) -->

                                            <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status" required>
                                                    <option value="">Pilih status</option>
                                                    <option value="aktif"
                                                        {{ old('status', $manajemensdetail->status ?? '') == 'aktif' ? 'selected' : '' }}>
                                                        Aktif</option>
                                                    <option value="rusak"
                                                        {{ old('status', $manajemensdetail->status ?? '') == 'rusak' ? 'selected' : '' }}>
                                                        Rusak</option>
                                                    <option value="maintenance"
                                                        {{ old('status', $manajemensdetail->status ?? '') == 'maintenance' ? 'selected' : '' }}>
                                                        Maintenance</option>
                                                </select>
                                            </div>

                                            @if ($errors->any())
                                                <script>
                                                    document.addEventListener('DOMContentLoaded', function() {
                                                        var modalEl = document.getElementById('manajemenModal');
                                                        var modal = new bootstrap.Modal(modalEl);
                                                        modal.show();
                                                    });
                                                </script>
                                            @endif

                                            <div class="mb-3">
                                                <label for="foto" class="form-label">Foto Perangkat</label>
                                                <input type="file" class="form-control" id="foto" name="foto"
                                                    style="border-radius: 12px;" accept="image/*">
                                                <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
                                                <div class="mt-2">
                                                    <img id="previewFoto" src="" alt="Preview Foto"
                                                        style="display:none; max-height:150px; border-radius:8px;">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Tutup</button>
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
                                placeholder="Cari perangkat...">
                        </div>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="flex gap-3">
                        <button class="filter-btn px-4 py-2 rounded-full bg-indigo-900 text-white"
                            data-category="all">Semua</button>
                        <button class="filter-btn px-4 py-2 rounded-full bg-gray-200 text-gray-600"
                            data-category="Elektronik">Elektronik</button>
                        <button class="filter-btn px-4 py-2 rounded-full bg-gray-200 text-gray-600"
                            data-category="Alat">Alat</button>
                    </div>
                </div>

                <!-- Asset Cards -->
                <div id="assetGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 pb-6">
                    <!-- Tambah pb-6 untuk padding bawah -->

                    <!-- Card 1 -->
                    @foreach ($manajemens as $manajemen)
                        <div class="asset-card bg-white rounded-2xl shadow p-4 relative"
                            data-name="{{ strtolower($manajemen->aset->nama_barang) }}"
                            data-code="{{ strtolower($manajemen->kode_barang) }}"
                            data-category="{{ $manajemen->aset->kategori }}">

                            <div class="w-full h-40 rounded-xl mb-3 flex items-center justify-center">
                                <img src="{{ asset('uploads/' . $manajemen->foto) }}"
                                    alt="{{ $manajemen->aset->nama_barang }}" class="max-h-40 rounded-xl">
                            </div>
                            <p class="font-semibold">{{ $manajemen->aset->nama_barang }}</p>
                            <p class="text-sm text-gray-600">Kode: {{ $manajemen->kode_barang }}</p>
                            <p class="text-sm text-gray-600">Kategori: {{ $manajemen->aset->kategori }} </p>
                            <p class="text-sm text-gray-600">Status: {{ $manajemen->status }}</p>

                            <form action="{{ route('admin.manajemen.delete', $manajemen->id) }}" method="POST"
                                style="display:inline;" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn-trash absolute bottom-2 right-2 delete-btn">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>

                            <button type="button" class="btn-edit absolute bottom-2 right-12"
                                onclick="openmanajemenModalFromButton(this)"
                                data-action="{{ route('admin.manajemen.update', $manajemen->id) }}"
                                data-id="{{ $manajemen->id }}"
                                data-barang-id="{{ $manajemen->barang_id }}"
                                data-nama="{{ $manajemen->aset->nama_barang ?? '' }}"
                                data-kode="{{ $manajemen->kode_barang }}"
                                data-kategori="{{ $manajemen->aset->kategori ?? '' }}"
                                data-status="{{ $manajemen->status }}" data-foto="{{ $manajemen->foto }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </main>
        </div>
        </div>
    </x-admin-layout>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function openmanajemenModal(storeAction) {
            const form = document.getElementById('manajemenForm');
            form.action = storeAction;
            document.getElementById('methodField').innerHTML = ''; // no PUT
            document.getElementById('manajemenModalLabel').textContent = 'Tambah Data Perangkat';

            // clear fields
            document.getElementById('barang_id').value = '';
            document.getElementById('kode_barang').value = '';
            // kategori comes from selected barang, so don't clear kategori select separately
            document.getElementById('status').value = '';
            document.getElementById('foto').value = '';
            const preview = document.getElementById('previewFoto');
            preview.style.display = 'none';
            preview.src = '';

            new bootstrap.Modal(document.getElementById('manajemenModal')).show();
        }

        // Buka modal untuk Edit, ambil data dari button.dataset
        function openmanajemenModalFromButton(btn) {
            const form = document.getElementById('manajemenForm');
            const action = btn.dataset.action || '';
            const id = btn.dataset.id || '';
            const barangId = btn.dataset.barangId || '';
            const nama = btn.dataset.nama || '';
            const kode = btn.dataset.kode || '';
            const kategori = btn.dataset.kategori || '';
            const status = btn.dataset.status || '';
            const foto = btn.dataset.foto || '';

            form.action = action;
            document.getElementById('manajemenModalLabel').textContent = 'Edit Data Perangkat';

            // inject method=PUT
            document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';

            // isi fields (pastikan values match option values)
            // set selected barang
            document.getElementById('barang_id').value = barangId;
            document.getElementById('kode_barang').value = kode;

            // kategori is derived from selected aset (no separate input)

            // status case-insensitive
            const statusSelect = document.getElementById('status');
            for (let option of statusSelect.options) {
                if (option.value.toLowerCase() === status.toLowerCase()) {
                    statusSelect.value = option.value;
                    break;
                }
            }


            // clear file input (we won't pre-fill file input for security)
            document.getElementById('foto').value = '';

            // preview foto jika ada
            const preview = document.getElementById('previewFoto');
            if (foto) {
                preview.src = '/uploads/' + foto;
                preview.style.display = 'block';
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }

            new bootstrap.Modal(document.getElementById('manajemenModal')).show();
        }
    </script>

    <script>
        const searchInput = document.getElementById("searchInput");
        const searchIcon = document.getElementById("searchIcon");
        const filterButtons = document.querySelectorAll(".filter-btn");
        const assetCards = document.querySelectorAll(".asset-card");

        let currentCategory = "all";

        function filterAssets() {
            const searchValue = searchInput.value.toLowerCase();
            searchIcon.style.display = searchValue.length > 0 ? "none" : "block";

            assetCards.forEach(card => {
                const name = card.dataset.name.toLowerCase();
                const code = card.dataset.code.toLowerCase();
                const category = card.dataset.category;

                const matchSearch = name.includes(searchValue) || code.includes(searchValue);
                const matchCategory = (currentCategory === "all" || category === currentCategory);

                if (matchSearch && matchCategory) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        }

        searchInput.addEventListener("input", filterAssets);

        filterButtons.forEach(btn => {
            btn.addEventListener("click", () => {
                currentCategory = btn.dataset.category;

                filterButtons.forEach(b => {
                    b.classList.remove("bg-indigo-900", "text-white");
                    b.classList.add("bg-gray-200", "text-gray-600");
                });

                btn.classList.remove("bg-gray-200", "text-gray-600");
                btn.classList.add("bg-indigo-900", "text-white");

                filterAssets();
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');

                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data yang dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>
