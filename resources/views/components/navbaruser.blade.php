<header
    class="fixed top-0 left-0 md:left-[320px] right-0 md:right-3 z-30
           bg-cream backdrop-blur-md
           rounded-b-3xl
           shadow-md border border-white/40
           flex items-center px-5 py-3
           transition-all duration-300"
    style="font-family: 'Inknut Antiqua', serif;"
>

    <!-- Hamburger -->
    <button id="btnSidebar"
        class="md:hidden flex items-center gap-2 px-3 py-2
               bg-white/60 hover:bg-white text-slate-700
               rounded-xl text-sm font-medium transition shadow-sm">
        <i class="fa-solid fa-bars text-sm"></i>
        <span>Menu</span>
    </button>

    <!-- Overlay -->
    <div id="overlay"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden z-20 md:hidden">
    </div>

    <!-- RIGHT -->
    <div class="flex items-center gap-3 ml-auto">

        <!-- NOTIFICATION -->
<div class="relative">
    <button id="notifBtn"
        class="relative w-11 h-11 rounded-2xl
               bg-white shadow-md hover:shadow-lg
               border border-slate-200
               flex items-center justify-center
               transition duration-200">

        <i class="fa-solid fa-bell text-slate-600 text-lg"></i>

        @if(isset($notif_terlambat) && $notif_terlambat->count() > 0)
        <span class="absolute -top-1 -right-1
                     bg-red-500 text-white text-xs
                     font-bold px-1.5 py-0.5
                     rounded-full shadow-md">
            {{ $notif_terlambat->count() }}
        </span>
        @endif
    </button>

    <!-- DROPDOWN -->
    <div id="notifDropdown"
        class="hidden absolute right-0 mt-3 w-96
               bg-white shadow-2xl rounded-2xl
               border border-slate-200
               overflow-hidden z-50">

        <!-- HEADER -->
        <div class="px-5 py-3 border-b bg-slate-50 flex justify-between items-center">
            <h3 class="font-semibold text-slate-700">
                <i class="fa-solid fa-bell mr-2 text-blue-500"></i>
                Notifikasi
            </h3>
        </div>

        <!-- CONTENT -->
        <div class="max-h-72 overflow-y-auto p-4 space-y-3">

            @if(isset($notif_terlambat) && $notif_terlambat->count() > 0)
                @foreach($notif_terlambat as $item)
                    <div class="flex items-start gap-3 p-3
                                bg-red-50 border border-red-100
                                rounded-xl hover:bg-red-100 transition">

                        <div class="text-red-500 text-lg">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>

                        <div class="text-sm text-slate-700">
                            <p>
                                Peminjaman
                                <span class="font-semibold">
                                    {{ $item->buku->judul_buku }} {{-- ✅ fix dari $item->alat->nama --}}
                                </span>
                                telah melewati batas pengembalian.
                            </p>
                            <p class="text-xs text-slate-400 mt-1">
                                Segera lakukan pengembalian.
                            </p>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="flex flex-col items-center justify-center py-8 text-slate-400">
                    <i class="fa-regular fa-bell-slash text-3xl mb-2"></i>
                    <p class="text-sm">Tidak ada notifikasi</p>
                </div>
            @endif

        </div>
    </div>
</div>

        <!-- PROFILE -->
        @auth
        @if(Auth::user()->role === 'user')
        <div class="flex items-center gap-3 bg-white/60 border border-white
                    px-2 pr-4 py-1.5 rounded-full
                    hover:bg-white transition cursor-pointer shadow-sm">

            <!-- Avatar -->
            <div class="w-8 h-8 rounded-full bg-[#84B179] text-white
                        flex items-center justify-center text-xs font-semibold shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>

            <!-- Info -->
            <div class="leading-tight">
                <p class="text-sm font-semibold text-slate-800 leading-none">
                    {{ Auth::user()->name }}
                </p>
            </div>
        </div>
        @endif
        @endauth

    </div>
</header>
<script>
const notifBtn = document.getElementById('notifBtn');
const notifDropdown = document.getElementById('notifDropdown');

notifBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    notifDropdown.classList.toggle('hidden');
});

document.addEventListener('click', function () {
    notifDropdown.classList.add('hidden');
});
</script>