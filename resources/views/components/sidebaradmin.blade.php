<aside
    id="sidebar"
    class="fixed left-0 top-0 w-[300px] h-full
           bg-gradient-to-b from-primaryDark via-primary to-primaryDark
           shadow-2xl
           border-r border-white/10
           transition-transform duration-300
           z-40
           -translate-x-full md:translate-x-0
           font-inknut">

    <div class="h-full flex flex-col">

        <!-- LOGO -->
        <div class="flex items-center gap-4 px-8 py-8 border-b border-white/10">
            <div class="w-12 h-12 rounded-2xl bg-white text-primaryDark
                        flex items-center justify-center font-bold text-lg shadow-lg">
                T
            </div>
            <span class="text-xl font-semibold text-white tracking-wide">
                TemanBaca
            </span>
        </div>

        <!-- MENU -->
        <nav class="px-5 py-6 text-sm space-y-2 flex-1">

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
                class="group flex items-center gap-4 px-5 py-3 rounded-2xl transition-all duration-300 font-medium
                {{ request()->routeIs('admin.dashboard') 
                    ? 'bg-white/90 text-primaryDark shadow-lg scale-[1.02]' 
                    : 'text-white/80 hover:bg-white/20 hover:text-white hover:translate-x-1' }}">
                <i class="fa-solid fa-chart-line text-base transition group-hover:scale-110"></i>
                Dashboard
            </a>

            <!-- USERS -->
            <a href="{{ route('admin.users.index') }}"
                class="group flex items-center gap-4 px-5 py-3 rounded-2xl transition-all duration-300 font-medium
                {{ request()->routeIs('admin.users.*') 
                    ? 'bg-white/90 text-primaryDark shadow-lg scale-[1.02]' 
                    : 'text-white/80 hover:bg-white/20 hover:text-white hover:translate-x-1' }}">
                <i class="fa-solid fa-users text-base transition group-hover:scale-110"></i>
                Data Pengguna
            </a>

            <!-- KATEGORI -->
            <a href="{{ route('admin.kategori.index') }}"
                class="group flex items-center gap-4 px-5 py-3 rounded-2xl transition-all duration-300 font-medium
                {{ request()->routeIs('admin.kategori.*') 
                    ? 'bg-white/90 text-primaryDark shadow-lg scale-[1.02]' 
                    : 'text-white/80 hover:bg-white/20 hover:text-white hover:translate-x-1' }}">
                <i class="fa-solid fa-tags text-base transition group-hover:scale-110"></i>
                Data Kategori
            </a>
            
            <!-- BUKU -->
            <a href="{{ route('admin.buku.index') }}"
                class="group flex items-center gap-4 px-5 py-3 rounded-2xl transition-all duration-300 font-medium
                {{ request()->routeIs('admin.buku.*') 
                    ? 'bg-white/90 text-primaryDark shadow-lg scale-[1.02]' 
                    : 'text-white/80 hover:bg-white/20 hover:text-white hover:translate-x-1' }}">
                <i class="fa-solid fa-book text-base transition group-hover:scale-110"></i>
                Data Buku
            </a>

            <!-- LOG -->
            <a href="{{ route('admin.peminjaman.index') }}"
                class="group flex items-center gap-4 px-5 py-3 rounded-2xl transition-all duration-300 font-medium
                {{ request()->routeIs('admin.peminjaman.*') 
                    ? 'bg-white/90 text-primaryDark shadow-lg scale-[1.02]' 
                    : 'text-white/80 hover:bg-white/20 hover:text-white hover:translate-x-1' }}">
                <i class="fa-solid fa-clock-rotate-left text-base transition group-hover:scale-110"></i>
                Riwayat Peminjaman
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="p-6 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-3 px-5 py-3 rounded-2xl
                           bg-white/90 text-red-500 font-semibold
                           hover:bg-red-500 hover:text-white
                           transition-all duration-300 shadow-md hover:scale-[1.02]">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </button>
            </form>
        </div>

    </div>
</aside>