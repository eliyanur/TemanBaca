@extends('layout_admin.admin')

@section('content')

<!-- PAGE TITLE -->
<div class="mb-8 font-inknut">
    <h1 class="text-2xl md:text-3xl font-bold text-slate-800">
        Dashboard Admin
    </h1>
    <p class="text-slate-500 text-sm mt-1">
        Ringkasan aktivitas peminjaman alat
    </p>
</div>

<!-- STATISTIC CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10 font-inknut">

    @php
        $cards = [
            ['title' => 'Total Peminjaman', 'value' => $total ?? 0, 'icon' => 'fa-file-lines'],
            ['title' => 'Menunggu', 'value' => $menunggu ?? 0, 'icon' => 'fa-hourglass-half'],
            ['title' => 'Disetujui', 'value' => $disetujui ?? 0, 'icon' => 'fa-circle-check'],
            ['title' => 'Dikembalikan', 'value' => $selesai ?? 0, 'icon' => 'fa-box-archive'],
        ];
    @endphp

    @foreach($cards as $card)
    <div class="p-6 rounded-3xl 
                bg-gradient-to-br from-primary to-primaryDark
                text-white shadow-lg
                hover:shadow-xl hover:scale-[1.02]
                transition-all duration-300">

        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm opacity-80">{{ $card['title'] }}</p>
                <h2 class="text-3xl font-bold mt-1">{{ $card['value'] }}</h2>
            </div>

            <div class="w-12 h-12 flex items-center justify-center
                        rounded-xl bg-white/20 backdrop-blur">
                <i class="fa-solid {{ $card['icon'] }} text-xl"></i>
            </div>
        </div>

    </div>
    @endforeach

</div>

<!-- CONTENT GRID -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 font-inknut">

    <!-- CHART -->
    <div class="xl:col-span-2
                bg-white/80 backdrop-blur-xl
                rounded-3xl p-6
                shadow border border-primary/20">

        <div class="flex justify-between items-center mb-6">
            <h3 class="font-semibold text-slate-700">
                Statistik Peminjaman
            </h3>
            <span class="text-xs text-primary bg-primary/10 px-3 py-1 rounded-full">
                Bulanan
            </span>
        </div>

        <div class="h-72 bg-gradient-to-br from-primary/10 via-primary/20 to-primaryDark/20
                    rounded-2xl p-6 relative overflow-hidden">

            <!-- pattern -->
            <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#84B179_1px,transparent_1px)] [background-size:20px_20px]"></div>

            <div class="h-72 relative overflow-hidden">

    <!-- pattern background (boleh tetap) -->
    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#84B179_1px,transparent_1px)] [background-size:20px_20px]"></div>

    <!-- CANVAS CHART -->
    <div class="absolute inset-0 flex items-center justify-center p-6">
        <canvas id="peminjamanChart"></canvas>
    </div>

</div>

            <!-- X Labels -->
            <div class="absolute bottom-2 left-10 right-6 flex justify-between text-xs text-slate-500">
                <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span>
                <span>Mei</span><span>Jun</span><span>Jul</span><span>Agu</span>
            </div>

        </div>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="bg-white/80 backdrop-blur-xl
                rounded-3xl p-6
                shadow border border-primary/20">

        <h3 class="font-semibold text-slate-700 mb-6">
            Peminjaman Terbaru
        </h3>

        <ul class="space-y-3 text-sm">

            @forelse ($latest ?? [] as $item)
            <li class="flex justify-between items-center p-3 rounded-xl
                        hover:bg-primary/5 transition">

                <div class="flex items-center gap-3 min-w-0">

                    <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary
                                flex items-center justify-center text-xs font-bold">
                        {{ strtoupper(substr($item->user->name ?? 'U', 0, 1)) }}
                    </div>

                    <span class="font-medium text-slate-700 truncate">
                        {{ $item->user->name ?? '-' }}
                    </span>
                </div>

                @if($item->status == 'pending')
                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-600 text-xs">
                        Menunggu
                    </span>
                @elseif($item->status == 'disetujui')
                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-600 text-xs">
                        Disetujui
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-600 text-xs">
                        Dikembalikan
                    </span>
                @endif

            </li>
            @empty
            <li class="text-slate-400 text-xs text-center py-4">
                Belum ada data
            </li>
            @endforelse

        </ul>

    </div>

</div>

@endsection

<script>
const ctx = document.getElementById('peminjamanChart');

const data = @json($monthly ?? []);

const labels = [
    'Jan','Feb','Mar','Apr','Mei','Jun',
    'Jul','Agu','Sep','Okt','Nov','Des'
];

let values = Array(12).fill(0);

// isi data dari database
for (let i = 1; i <= 12; i++) {
    values[i - 1] = data[i] ?? 0;
}

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Peminjaman',
            data: values,
            backgroundColor: '#84B179',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>