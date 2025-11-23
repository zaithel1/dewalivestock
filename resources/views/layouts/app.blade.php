<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('logocamel.png') }}" type="image/x-icon">
  <title>
    {{ config('app.name') }}
    @if(auth()->check())
    @if(auth()->user()->role === 'admin')
    Admin Dashboard
    @elseif(auth()->user()->role === 'host')
    Host Dashboard
    @else
    User Dashboard
    @endif
    @endif
  </title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'airbnb-pink': '#FF385C',
            'airbnb-dark': '#000000',
            'airbnb-light': '#FFFFFF',
            'airbnb-gray': '#717171',
            'airbnb-light-gray': '#F7F7F7',
            'airbnb-blue': '#2A5C8D',
          }
        }
      }
    }
  </script>
</head>

<body class="bg-gray-100 text-[0.8rem] flex h-screen overflow-hidden">

  <!-- Mobile Overlay -->
  <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden"></div>

  <!-- Mobile Header -->
  <div class="md:hidden fixed top-0 left-0 right-0 bg-white shadow-lg z-30 h-16 flex items-center justify-between px-4">
    <div class="flex items-center">
      <a href="{{ url('/') }}" target="_blank" class="text-airbnb-pink text-xl font-bold hover:underline">
        {{ config('app.name') }}
      </a>
    </div>

    <button id="mobileMenuToggle" class="text-gray-500 p-2">
      <i class="fas fa-bars text-xl"></i>
    </button>
  </div>

  <!-- Sidebar -->
  <aside id="sidebar"
    class="fixed md:relative top-0 left-0 h-full w-64 md:w-64 bg-white shadow-lg transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-50 md:z-auto flex flex-col">

    <!-- Desktop Header -->
    <div class="hidden md:flex items-center justify-between border-b p-5">
      <span class="text-airbnb-pink text-2xl font-bold">{{ config('app.name') }}</span>
      <button id="toggleSidebar" class="text-gray-500">
        <i class="fas fa-bars"></i>
      </button>
    </div>

    <!-- Mobile Header inside Sidebar -->
    <div class="md:hidden flex items-center justify-between border-b p-5">
      <span class="text-airbnb-pink text-2xl font-bold">{{ config('app.name') }}</span>
      <button id="closeMobileMenu" class="text-gray-500">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>

    <!-- Navigation -->
    <nav class="p-4 flex-1 overflow-y-auto">
      <div class="mb-6">
        <h3 class="text-xs uppercase text-gray-500 mb-3">Main</h3>
        <ul class="space-y-2">
          <!-- Dashboard -->
          <li>
            <a href="{{ route('dashboard') }}"
              class="flex items-center p-3 rounded-lg {{ request()->routeIs('dashboard') ? 'text-orange-600 bg-orange-100' : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
              <i class="fas fa-home w-5 min-w-[20px]"></i>
              <span class="ml-3">Dashboard</span>
            </a>
          </li>

          @if(auth()->user() && auth()->user()->role->name === 'admin')
          <!-- Animal Type -->
          <li>
            <a href="{{ route('admin.categories.index') }}"
              class="flex items-center p-3 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'text-orange-600 bg-orange-100' : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
              <i class="fas fa-paw w-5 min-w-[20px]"></i>
              <span class="ml-3">Animal Type</span>
            </a>
          </li>

          <!-- Breeds -->
          <li>
            <a href="{{ route('admin.breeds.index') }}"
              class="flex items-center p-3 rounded-lg {{ request()->routeIs('admin.breeds.*') ? 'text-orange-600 bg-orange-100' : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
              <i class="fas fa-venus-mars w-5 min-w-[20px]"></i>
              <span class="ml-3">Manage Breeds</span>
            </a>
          </li>

          @endif

          @if(auth()->user() && in_array(auth()->user()->role->name, ['admin', 'seller']))
          <!-- Livestock -->
          <li>
            <a href="{{ route('admin.livestocks.index') }}"
              class="flex items-center p-3 rounded-lg 
              {{ request()->routeIs('admin.livestocks.*') 
                  ? 'text-orange-600 bg-orange-100' 
                  : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
              <i class="fas fa-paw w-5 min-w-[20px]"></i>
              <span class="ml-3">Manage Livestock</span>
            </a>
          </li>
          @endif


          <div class="mb-6">
            <h3 class="text-xs uppercase text-gray-500 mb-3">Management</h3>
            <ul class="space-y-2">

              @if(auth()->user() && auth()->user()->role->name === 'admin')
              <li>
                <a href="{{ route('admin.users.index') }}"
                  class="flex items-center p-3 rounded-lg 
              {{ request()->routeIs('admin.users.*') ? 'text-orange-600 bg-orange-100' : 'text-gray-700 hover:bg-gray-100' }} 
              mobile-menu-item">
                  <i class="fas fa-users w-5 min-w-[20px]"></i>
                  <span class="ml-3">Users</span>
                </a>
              </li>
              @endif

              @if(auth()->user())
              <li>
                <a href="{{ route('admin.payments.index') }}"
                  class="flex items-center p-3 rounded-lg 
       {{ request()->routeIs('admin.payments.*') 
           ? 'text-orange-600 bg-orange-100' 
           : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
                  <i class="fas fa-money-bill-wave w-5 min-w-[20px]"></i>
                  <span class="ml-3">Payments</span>
                </a>
              </li>
              @endif


              @if(auth()->user() && in_array(auth()->user()->role->name, ['admin', 'seller']))
              <li>
                <a href="{{ route('admin.interests.index') }}"
                  class="flex items-center p-3 rounded-lg 
              {{ request()->routeIs('admin.interests.*') 
                  ? 'text-orange-600 bg-orange-100' 
                  : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
                  <i class="fas fa-shopping-cart w-5 min-w-[20px]"></i>
                  <span class="ml-3">Orders (Want To Visit)</span>
                </a>
              </li>
              @endif


              @if(auth()->user() && in_array(auth()->user()->role->name, ['admin', 'transporter']))
              <li>
                <a href="{{ route('transporter.requests') }}"
                  class="flex items-center p-3 rounded-lg 
       {{ request()->routeIs('transporter.requests') 
           ? 'text-orange-600 bg-orange-100' 
           : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
                  <i class="fas fa-truck w-5 min-w-[20px]"></i>
                  <span class="ml-3">My Transport Requests</span>
                </a>
              </li>
              @endif


              @if(auth()->user() && auth()->user()->role->name === 'admin')
              <li>
                <a href="{{ route('admin.safetytips.index') }}"
                  class="flex items-center p-3 rounded-lg 
                {{ request()->routeIs('admin.safetytips.*') 
                    ? 'text-orange-600 bg-orange-100' 
                    : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
                  <i class="fas fa-shield-alt w-5 min-w-[20px]"></i>
                  <span class="ml-3">Safety Tips</span>
                </a>
              </li>

              @endif

              <!-- Profile -->
              <li>
                <a href="{{ route('profile.edit') }}"
                  class="flex items-center p-3 rounded-lg {{ request()->routeIs('profile.*') ? 'text-orange-600 bg-orange-100' : 'text-gray-700 hover:bg-gray-100' }} mobile-menu-item">
                  <i class="fas fa-user w-5 min-w-[20px]"></i>
                  <span class="ml-3">My Profile</span>
                </a>
              </li>

              <!-- Logout -->
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit"
                    class="w-full flex items-center p-3 rounded-lg text-gray-700 bg-green-500 hover:bg-orange-300 mobile-menu-item">
                    <i class="fas fa-sign-out-alt w-5 min-w-[20px]"></i>
                    <span class="ml-3">Logout</span>
                  </button>
                </form>
              </li>

            </ul>
          </div>
    </nav>


  </aside>

  <!-- Main Content -->
  <main id="mainContent" class="flex-1 overflow-y-auto pt-16 md:pt-0 transition-all duration-300">
    @yield('content')
  </main>

  <script>
    const sidebar = document.getElementById('sidebar');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const closeMobileMenu = document.getElementById('closeMobileMenu');
    const mobileMenuItems = document.querySelectorAll('.mobile-menu-item');

    // Open mobile menu
    function openMobileMenu() {
      sidebar.classList.remove('-translate-x-full');
      mobileOverlay.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    // Close mobile menu
    function closeMobileMenuFunc() {
      sidebar.classList.add('-translate-x-full');
      mobileOverlay.classList.add('hidden');
      document.body.style.overflow = 'auto';
    }

    if (mobileMenuToggle) mobileMenuToggle.addEventListener('click', openMobileMenu);
    if (closeMobileMenu) closeMobileMenu.addEventListener('click', closeMobileMenuFunc);
    if (mobileOverlay) mobileOverlay.addEventListener('click', closeMobileMenuFunc);

    // Close menu on item click (mobile only)
    mobileMenuItems.forEach(item => {
      item.addEventListener('click', () => {
        if (window.innerWidth < 768) closeMobileMenuFunc();
      });
    });

    // Escape key closes menu
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && window.innerWidth < 768) closeMobileMenuFunc();
    });
  </script>

  <!-- Alpine.js CDN -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  @stack('scripts')
  @yield('scripts') <!-- <-- Make sure this exists -->
</body>

</html>