<aside
    id="sidebar"
    class="fixed left-0 top-0 w-[300px] h-full
           bg-gradient-to-b from-[#84B179] to-[#A2CB8B]
           shadow-2xl
           border-r border-white/20
           transition-transform duration-300
           z-40
           -translate-x-full md:translate-x-0"
    style="font-family: 'Inknut Antiqua', serif;"
>

    <div class="h-full flex flex-col justify-between">

        <!-- ATAS -->
        <div>

            <!-- LOGO -->
            <div class="flex items-center gap-3 px-6 py-6">
                <div class="w-11 h-11 rounded-2xl bg-white text-[#84B179]
                            flex items-center justify-center font-bold text-lg shadow-md">
                    T
                </div>
                <span class="text-xl font-bold text-white tracking-wide">
                    TemanBaca
                </span>
            </div>

            <!-- PROFILE -->
            <div class="px-5 mb-6">
                <div class="bg-white/30 backdrop-blur-lg rounded-2xl p-4 shadow-md border border-white/40">
                    <p class="font-semibold text-white text-base">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-sm text-white/80 truncate">
                        {{ Auth::user()->email }}
                    </p>
                </div>
            </div>

            <!-- MENU -->
            <nav class="px-4 text-sm space-y-2">

                @php
                    $menuClass = "group flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-200 font-medium";
                    $active = "bg-white text-[#84B179] shadow-md scale-[1.02]";
                    $nonActive = "text-white/90 hover:bg-white/20 hover:text-white hover:translate-x-1";
                @endphp

                <!-- DASHBOARD -->
                <a href="{{ route('user.dashboard') }}"
                    class="{{ $menuClass }} {{ request()->routeIs('user.dashboard') ? $active : $nonActive }}">
                    <i class="fa-solid fa-chart-line group-hover:scale-110 transition"></i>
                    Dashboard
                </a>

                <!-- Peminjaman -->
                <a href="{{ route('user.peminjaman') }}"
                    class="{{ $menuClass }} {{ request()->routeIs('user.peminjaman*') ? $active : $nonActive }}">
                    <i class="fa-solid fa-users group-hover:scale-110 transition"></i>
                    Peminjaman
                </a>

                <!-- Pengembalian -->
                <a href="{{ route('user.riwayat') }}"
                    class="{{ $menuClass }} {{ request()->routeIs('user.riwayat.*') ? $active : $nonActive }}">
                    <i class="fa-solid fa-layer-group group-hover:scale-110 transition"></i>
                    Riwayat Pinjam
                </a>

            </nav>

        </div>

        <!-- LOGOUT -->
        <div class="p-5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-3 px-4 py-3 rounded-xl
                           bg-white text-red-500 font-semibold
                           hover:bg-red-500 hover:text-white
                           transition-all duration-200 shadow-md hover:scale-[1.02]">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </button>
            </form>
        </div>

    </div>
</aside>