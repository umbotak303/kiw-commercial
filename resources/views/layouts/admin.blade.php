<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — KIW Commercial</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/logo kiw.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400;1,600&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', Georgia, Cambria, serif; }
    </style>
</head>
<body class="bg-[#f5f7fb] text-slate-800 antialiased min-h-screen flex" 
      x-data="{ 
          sidebarOpen: window.innerWidth >= 1024 
              ? (localStorage.getItem('admin_sidebar_open') !== null ? localStorage.getItem('admin_sidebar_open') === 'true' : true)
              : false,
          toggleSidebar() {
              this.sidebarOpen = !this.sidebarOpen;
              if (window.innerWidth >= 1024) {
                  localStorage.setItem('admin_sidebar_open', this.sidebarOpen);
              }
          }
      }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 lg:hidden"
         style="display: none;"></div>

    <!-- SIDEBAR (Fixed / Sticky on Desktop) -->
    <aside :class="sidebarOpen ? 'translate-x-0 w-72 lg:w-[296px]' : '-translate-x-full lg:translate-x-0 w-72 lg:w-[74px]'"
           class="fixed inset-y-0 left-0 z-50 bg-white border-r border-slate-200/85 flex flex-col justify-between transition-all duration-300 ease-in-out lg:sticky lg:top-0 lg:h-screen shadow-xl lg:shadow-none overflow-x-hidden shrink-0 select-none">
        
        <div class="w-full h-full flex flex-col justify-between overflow-y-auto overflow-x-hidden">
            <div>
                <!-- Sidebar Header -->
                <div class="h-16 flex items-center border-b border-slate-100 shrink-0 transition-all duration-300"
                     :class="sidebarOpen ? 'px-5 justify-between' : 'px-2 justify-center'">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                        <div class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 flex items-center justify-center shrink-0 shadow-2xs group-hover:border-blue-200 transition-all p-1">
                            <img src="{{ asset('assets/logo kiw.png') }}" alt="KIW" class="w-full h-full object-contain">
                        </div>
                        <div x-show="sidebarOpen" x-transition.opacity.duration.200ms class="overflow-hidden whitespace-nowrap">
                            <div class="font-display font-bold text-[13px] tracking-wider text-slate-900 leading-tight">KIW COMMERCIAL</div>
                            <div class="text-[10px] text-[#1d55cf] font-bold tracking-widest uppercase">Admin Console</div>
                        </div>
                    </a>
                    <button x-show="sidebarOpen" 
                            @click="sidebarOpen = false" 
                            type="button"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-[#1d55cf] hover:bg-blue-50 transition-colors cursor-pointer lg:hidden"
                            title="Tutup Menu"
                            aria-label="Tutup Menu">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Navigation Section -->
                <div class="py-4 transition-all duration-300" :class="sidebarOpen ? 'px-4' : 'px-2.5'">
                    <div x-show="sidebarOpen" x-transition.opacity class="px-3.5 pt-1 pb-2 text-[10px] font-bold text-slate-400 tracking-widest uppercase whitespace-nowrap">
                        Menu Utama
                    </div>
                    <div x-show="!sidebarOpen" class="w-8 h-px bg-slate-200 mx-auto mb-3"></div>

                    <nav class="space-y-1.5">
                        <a href="{{ route('admin.dashboard') }}"
                           title="Dashboard"
                           :class="sidebarOpen ? 'px-4 py-2.5 justify-start' : 'h-11 w-11 mx-auto justify-center p-0'"
                           class="flex items-center gap-3.5 rounded-xl text-[13px] font-semibold transition-all group relative {{ request()->routeIs('admin.dashboard') ? 'kiw-nav-active text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-[#1d55cf]' }}">
                            <i data-lucide="gauge" class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-[#1d55cf]' }}"></i>
                            <span x-show="sidebarOpen" x-transition.opacity.duration.200ms class="truncate whitespace-nowrap">Dashboard</span>
                        </a>

                        <a href="{{ route('admin.slides.index') }}"
                           title="Kelola & Atur Kartu (Cards)"
                           :class="sidebarOpen ? 'px-4 py-2.5 justify-start' : 'h-11 w-11 mx-auto justify-center p-0'"
                           class="flex items-center gap-3.5 rounded-xl text-[13px] font-semibold transition-all group relative {{ request()->routeIs('admin.slides.*') || request()->routeIs('admin.items.*') ? 'kiw-nav-active text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-[#1d55cf]' }}">
                            <i data-lucide="layers" class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.slides.*') || request()->routeIs('admin.items.*') ? 'text-white' : 'text-slate-400 group-hover:text-[#1d55cf]' }}"></i>
                            <span x-show="sidebarOpen" x-transition.opacity.duration.200ms class="truncate whitespace-nowrap">Atur Kartu (Cards)</span>
                        </a>

                        <a href="{{ route('admin.settings.index') }}"
                           title="Atur Tema & Skema Warna"
                           :class="sidebarOpen ? 'px-4 py-2.5 justify-start' : 'h-11 w-11 mx-auto justify-center p-0'"
                           class="flex items-center gap-3.5 rounded-xl text-[13px] font-semibold transition-all group relative {{ request()->routeIs('admin.settings.*') ? 'kiw-nav-active text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-[#1d55cf]' }}">
                            <i data-lucide="palette" class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.settings.*') ? 'text-white' : 'text-slate-400 group-hover:text-[#1d55cf]' }}"></i>
                            <span x-show="sidebarOpen" x-transition.opacity.duration.200ms class="truncate whitespace-nowrap">Atur Tema & Warna</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Sidebar Footer -->
            <div class="py-4 border-t border-slate-100 space-y-1.5 shrink-0 transition-all duration-300"
                 :class="sidebarOpen ? 'px-4' : 'px-2.5'">
                <a href="{{ route('home') }}" target="_blank"
                   title="Lihat Halaman Live"
                   :class="sidebarOpen ? 'px-4 py-2.5 justify-between' : 'h-11 w-11 mx-auto justify-center p-0'"
                   class="flex items-center rounded-xl bg-blue-50/80 hover:bg-blue-100/80 text-[#1d55cf] text-[13px] font-semibold transition-colors group border border-blue-100/80">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="external-link" class="w-[17px] h-[17px] text-[#1d55cf] shrink-0"></i>
                        <span x-show="sidebarOpen" x-transition.opacity.duration.200ms class="whitespace-nowrap">Lihat Halaman Live</span>
                    </span>
                    <i data-lucide="arrow-up-right" x-show="sidebarOpen" class="w-4 h-4 text-blue-400 shrink-0"></i>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            title="Keluar Akun"
                            :class="sidebarOpen ? 'px-4 py-2.5 justify-start' : 'h-11 w-11 mx-auto justify-center p-0'"
                            class="w-full flex items-center gap-2.5 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 text-[13px] font-semibold transition-colors cursor-pointer">
                        <i data-lucide="log-out" class="w-[17px] h-[17px] shrink-0"></i>
                        <span x-show="sidebarOpen" x-transition.opacity.duration.200ms class="whitespace-nowrap">Keluar Akun</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 transition-all duration-300">
        <!-- Top Navbar -->
        <header class="h-16 bg-white border-b border-slate-200/85 px-4 sm:px-6 flex items-center justify-between shrink-0 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button @click="toggleSidebar()" 
                        type="button"
                        class="p-2 rounded-lg text-slate-500 hover:text-[#1d55cf] hover:bg-slate-100 transition-colors cursor-pointer flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                        title="Buka / Tutup Sidebar"
                        aria-label="Buka / Tutup Sidebar">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="hidden sm:block h-4 w-px bg-slate-200"></div>
                <div class="font-display font-bold text-sm sm:text-[15px] text-slate-800">
                    @yield('header_title', 'Dashboard')
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 text-xs">
                <div class="hidden md:flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200/80 text-slate-500">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#1d55cf]"></i>
                    <span class="font-medium">{{ date('d M Y') }}</span>
                </div>

                <a href="{{ route('home') }}" target="_blank"
                   class="p-2 rounded-lg text-slate-400 hover:text-[#1d55cf] hover:bg-slate-100 transition-colors hidden sm:flex items-center justify-center"
                   title="Buka Portal Live">
                    <i data-lucide="globe" class="w-4 h-4"></i>
                </a>

                <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200/80">
                    <div class="text-right hidden sm:block leading-tight">
                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-800">{{ Auth::user()->name ?? 'ADMIN COMMERCIAL' }}</div>
                        <div class="text-[10px] text-slate-400 font-medium">{{ Auth::user()->email ?? 'admin@kiw.co.id' }}</div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-[#1d55cf] text-white font-bold flex items-center justify-center text-xs shadow-sm shadow-blue-600/25">
                        {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 p-4 sm:p-5 lg:p-6 w-full">
            @if(session('success'))
                <div x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-2"
                     class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-800 p-1 rounded-lg transition-colors cursor-pointer" title="Tutup">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            @endif

            @if(session('error') || (isset($errors) && $errors->any()))
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm flex items-center gap-3 shadow-xs">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                    <span class="font-medium">{{ session('error') ?? ($errors->first() ?? '') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
