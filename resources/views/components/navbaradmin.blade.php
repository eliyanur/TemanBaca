<!-- NAVBAR -->
<header
    class="fixed top-0 left-0 md:left-[300px] right-0 h-20
           bg-white/70 backdrop-blur-xl
           border-b border-slate-200/60
           shadow-sm
           flex items-center justify-between
           px-4 md:px-8 z-30 font-inknut">

    <!-- LEFT (HAMBURGER + TITLE OPTIONAL) -->
    <div class="flex items-center gap-3">

        <!-- BUTTON SIDEBAR -->
        <button id="btnSidebar"
            class="md:hidden p-2.5 rounded-xl
                   bg-gradient-to-r from-primary to-primaryDark
                   text-white shadow-md
                   hover:scale-105 active:scale-95 transition">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <!-- OVERLAY MOBILE -->
    <div
        id="overlay"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm
               hidden z-20 md:hidden">
    </div>

    <!-- RIGHT -->
    <div class="flex items-center gap-4">

        @auth
        @if(Auth::user()->role === 'admin')

        <div
            class="flex items-center gap-3
                   bg-white/80 backdrop-blur-md
                   px-4 py-2 rounded-2xl
                   shadow border border-slate-200
                   hover:shadow-md hover:scale-[1.02]
                   transition-all duration-200">

            <!-- ICON USER -->
            <div class="w-9 h-9 rounded-xl
                        bg-gradient-to-r from-primary to-primaryDark
                        text-white flex items-center justify-center
                        text-sm font-bold shadow">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <!-- INFO -->
            <div class="leading-tight">
                <p class="text-sm font-semibold text-slate-800">
                    {{ Auth::user()->name }}
                </p>
            </div>

        </div>

        @endif
        @endauth

    </div>
</header>