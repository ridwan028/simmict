<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>User Simmict</title>
  <style>
    .atas {
      background-color: #25385C;
    }
    .putih {
      color: white;
    }
    .navbar {
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .text {
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: yellow;
      padding: 10px 20px;
      position: relative;
      flex-wrap: wrap;
    }
    
    /* Flex container untuk navbar */
    .nav-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      height: 50px;
    }
    
    /* Logo di ujung kiri */
    .logo-container {
      display: flex;
      align-items: center;
    }
    
    /* Menu navigasi di ujung kanan */
    .nav-menu {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    
    /* Dropdown menu styling */
    .dropdown {
      position: relative;
      display: inline-block;
    }
    
    .dropdown-content {
      display: none;
      position: absolute;
      right: 0;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
    }
    
    .dropdown-content a {
      color: black;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
    }
    
    .dropdown-content a:hover {
      background-color: #f1f1f1;
    }
    
    .dropdown:hover .dropdown-content {
      display: block;
    }
    
    /* Hamburger menu untuk mobile */
    .hamburger {
      display: none;
      cursor: pointer;
      flex-direction: column;
      justify-content: space-around;
      width: 30px;
      height: 25px;
      background: transparent;
      border: none;
      padding: 0;
      z-index: 100;
    }
    
    .hamburger span {
      width: 100%;
      height: 3px;
      background-color: white;
      border-radius: 5px;
      transition: all 0.3s linear;
      position: relative;
      transform-origin: 1px;
    }
    
    /* Mobile menu styling */
    .mobile-menu {
      display: none;
      flex-direction: column;
      background-color: #25385C;
      position: absolute;
      top: 50px;
      right: 0;
      width: 100%;
      padding: 20px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.2);
      position: sticky;
      z-index: 100;
    }
    
    .mobile-menu.active {
      display: flex;
    }
    
    .mobile-nav-link {
      color: white;
      padding: 12px 0;
      text-decoration: none;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .mobile-dropdown {
      margin: 10px 0;
    }
    
    .mobile-dropdown-btn {
      color: white;
      background: none;
      border: none;
      text-align: left;
      padding: 12px 0;
      width: 100%;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .mobile-dropdown-content {
      display: none;
      padding-left: 15px;
    }
    
    .mobile-dropdown-content.active {
      display: block;
    }
    
    .mobile-dropdown-link {
      color: white;
      padding: 10px 0;
      text-decoration: none;
      display: block;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    
    /* Responsive design */
    @media screen and (max-width: 768px) {
      .hamburger {
        display: flex;
        z-index: 100;
      }
      
      .hidden.sm\\:flex {
        display: none !important;
      }
    }
    .putih:hover {
      color: rgb(115, 115, 255);
    }
  </style>
</head>
<body>
  <nav class="navbar atas">
    <div class="nav-container">
      <!-- Logo di ujung kiri -->
      <div class="logo-container">
        <a href="#" class="logo-link">
          <!-- Logo placeholder - ganti dengan logo asli -->
          <div style="width: 40px; height: 40px; display: flex;">
            <a href="{{ route('user.beranda') }}">
              <x-navbar-logo class="block h-9 text-gray-800"/>
            </a>
          </div>
        </a>
      </div>

      <!-- Hamburger menu icon untuk mobile -->
      <button class="hamburger" id="hamburger-menu">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <!-- Menu navigasi di ujung kanan -->
      <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <x-nav-link class="putih" :href="route('user.beranda')" :active="request()->routeIs('user.beranda')">
              {{ __('Dashboard') }}
            </x-nav-link>
            <x-nav-link class="putih" :href="route('user.daftar_perangkat')" :active="request()->routeIs('user.daftar_perangkat')">
              {{ __('Daftar Perangkat') }}
            </x-nav-link>
            <x-nav-link class="putih" :href="route('user.laporan')" :active="request()->routeIs('user.laporan')">
              {{ __('Laporan') }}
            </x-nav-link>
          </div>
        </div>

        <!-- Settings Dropdown -->
        <div class="hidden sm:flex sm:items-center sm:ms-6">
          <x-dropdown align="right" width="48">
            <x-slot name="trigger">
              <button
                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150"
              >
                <div>{{ Auth::user()->name }}</div>

                <div class="ms-1">
                  <svg
                    class="fill-current h-4 w-4"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                      clip-rule="evenodd"
                    />
                  </svg>
                </div>
              </button>
            </x-slot>

            <x-slot name="content">
              <x-dropdown-link :href="route('profile.edit')">
                {{ __('Profile') }}
              </x-dropdown-link>

              <!-- Authentication -->
              <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-dropdown-link
                  :href="route('logout')"
                  onclick="event.preventDefault(); this.closest('form').submit();"
                >
                  {{ __('Log Out') }}
                </x-dropdown-link>
              </form>
            </x-slot>
          </x-dropdown>
        </div>
      
  </nav>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobile-menu">
    <a href="{{ route('user.beranda') }}" class="mobile-nav-link">{{ __('Dashboard') }}</a>
    <a href="{{ route('user.daftar_perangkat') }}" class="mobile-nav-link">{{ __('Daftar Perangkat') }}</a>
    <a href="{{ route('user.laporan') }}" class="mobile-nav-link">{{ __('Laporan') }}</a>
    
    <div class="mobile-dropdown">
      <button class="mobile-dropdown-btn" id="mobile-profile-btn">
        {{ Auth::user()->name }}
        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
      </button>
      <div class="mobile-dropdown-content" id="mobile-profile-content">
        <a href="{{ route('profile.edit') }}" class="mobile-dropdown-link">{{ __('Profile') }}</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <a href="{{ route('logout') }}" class="mobile-dropdown-link" onclick="event.preventDefault(); this.closest('form').submit();">
            {{ __('Log Out') }}
          </a>
        </form>
      </div>
    </div>
  </div>

  <script>
    // Toggle mobile menu
    const hamburgerMenu = document.getElementById('hamburger-menu');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileProfileBtn = document.getElementById('mobile-profile-btn');
    const mobileProfileContent = document.getElementById('mobile-profile-content');
    
    hamburgerMenu.addEventListener('click', function() {
      this.classList.toggle('active');
      mobileMenu.classList.toggle('active');
      
      // Animate hamburger icon
      const spans = this.querySelectorAll('span');
      if (this.classList.contains('active')) {
        spans[0].style.transform = 'rotate(45deg)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'rotate(-45deg)';
      } else {
        spans[0].style.transform = 'rotate(0)';
        spans[1].style.opacity = '1';
        spans[2].style.transform = 'rotate(0)';
      }
    });
    
    // Toggle profile dropdown in mobile menu
    mobileProfileBtn.addEventListener('click', function() {
      mobileProfileContent.classList.toggle('active');
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
      if (!hamburgerMenu.contains(event.target) && !mobileMenu.contains(event.target)) {
        hamburgerMenu.classList.remove('active');
        mobileMenu.classList.remove('active');
        
        // Reset hamburger icon
        const spans = hamburgerMenu.querySelectorAll('span');
        spans[0].style.transform = 'rotate(0)';
        spans[1].style.opacity = '1';
        spans[2].style.transform = 'rotate(0)';
      }
    });
  </script>
</body>
</html>