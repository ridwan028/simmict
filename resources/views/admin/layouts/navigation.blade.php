<div x-data="{ open: true }" class="min-h-screen flex">
    <!-- Sidebar -->
    <aside
        :class="open ? 'w-64' : 'w-20'"
        class="fixed top-0 left-0 h-screen text-white flex flex-col text-white z-40 justify-between transition-[width] duration-300"
        style="background-color: #2A3D66;"
    >
        <div>
            <!-- Header -->
<div class="h-16 flex items-center border-b border-white cursor-pointer px-4 transition-all duration-300"
     @click="open = !open"
     :class="open ? 'justify-center' : 'justify-center'">

    <div class="flex items-center transition-all duration-300"
         :class="open ? 'gap-2' : ''">
        <!-- Logo -->
        <img src="{{ asset('img/logoo.png') }}" alt="Logo"
             class="w-8 h-8" />

        <!-- Text -->
        <h1 class="text-xl font-bold text-white transition-all duration-300 overflow-hidden whitespace-nowrap"
            :class="open ? 'opacity-100 w-auto' : 'opacity-0 w-0'">
            Admin
        </h1>
    </div>
</div>


            <!-- Menu -->
            <nav class="mt-6 space-y-2 z-50">
                <a href="{{ route('admin.index') }}" class="flex items-center px-7 py-4 hover:bg-gray-800 rounded transition text-[20px]">
                    <i class="fa-solid fa-chart-line"></i>
                    <span class="ml-3 transition-all duration-300 overflow-hidden whitespace-nowrap"
                          :class="open ? 'w-40 opacity-100' : 'w-0 opacity-0'">
                        Dashboard
                    </span>
                </a>

                <a href="{{ route('admin.manajemen') }}" class="flex items-center px-7 py-4 hover:bg-gray-800 rounded transition text-[20px]">
                    <i class="fa-solid fa-box"></i>
                    <span class="ml-3 transition-all duration-300 overflow-hidden whitespace-nowrap"
                          :class="open ? 'w-40 opacity-100' : 'w-0 opacity-0'">
                        Manajemen Aset
                    </span>
                </a>

                <a href="{{ route('admin.pemeliharaan') }}" class="flex items-center px-7 py-4 hover:bg-gray-800 rounded transition text-[20px]">
                    <i class="fa-solid fa-tools"></i>
                    <span class="ml-3 transition-all duration-300 overflow-hidden whitespace-nowrap"
                          :class="open ? 'w-40 opacity-100' : 'w-0 opacity-0'">
                        Pemeliharaan
                    </span>
                </a>

                <a href="{{ route('admin.daftar_laporan') }}" class="flex items-center px-7 py-4 hover:bg-gray-800 rounded transition text-[20px]">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span class="ml-3 transition-all duration-300 overflow-hidden whitespace-nowrap"
                          :class="open ? 'w-40 opacity-100' : 'w-0 opacity-0'">
                        Daftar Laporan
                    </span>
                </a>

                <a href="{{ route('admin.tambah_admin') }}" class="flex items-center px-7 py-4 hover:bg-gray-800 rounded transition text-[20px]">
                    <i class="fa-solid fa-user-plus"></i>
                    <span class="ml-3 transition-all duration-300 overflow-hidden whitespace-nowrap"
                          :class="open ? 'w-40 opacity-100' : 'w-0 opacity-0'">
                        Daftar Admin
                    </span>
                </a>
            </nav>
        </div>

        <!-- Footer -->
        <div class="mt-6 space-y-2 border-t border-white-800 border-opacity-20">
    <!-- Profil -->
    <a href="{{ route('profile.edit') }}"
       class="flex items-center px-7 py-4 hover:bg-gray-800 rounded transition text-[20px]">
        <i class="fa-solid fa-user"></i>
        <span class="ml-6 transition-all duration-300 overflow-hidden whitespace-nowrap"
              :class="open ? 'w-40 opacity-100' : 'w-0 opacity-0'">
            Profil
        </span>
    </a>

    <!-- Keluar Akun -->
    <form method="POST" action="{{ route('logout') }}" class="w-full">
    @csrf
    <button type="submit"
            class="flex items-center w-full px-7 py-4 hover:bg-gray-800 transition text-[20px] text-left">
        <i class="fa-solid fa-arrow-right-from-bracket"></i>
        <span class="ml-5 transition-all duration-300 overflow-hidden whitespace-nowrap"
              :class="open ? 'w-40 opacity-100' : 'w-0 opacity-0'">
            Keluar Akun
        </span>
    </button>
</form>

</div>

    </aside>

    <!-- Konten -->
    <div :class="open ? 'pl-64' : 'pl-20'"
         class="flex-1 bg-gray-100 min-h-screen flex flex-col transition-all duration-300">
        <main class="flex-1 p-6 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>
</div>
