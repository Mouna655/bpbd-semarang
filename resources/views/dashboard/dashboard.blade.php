@extends('layout')
@section('content')
@php
    $incidentCount = App\Models\Incident::count();
    $victimCount   = App\Models\Victim::count();
    $logisticCount = App\Models\Logistic::count();
@endphp

{{-- Leaflet CSS — harus di <head>, tapi blade bisa taruh di sini --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="min-h-screen bg-gray-900 text-white p-6">

    {{-- ─── STAT CARDS ─────────────────────────────────────────── --}}
    <div class="grid grid-cols-4 gap-6 mb-8">
        <div class="bg-gray-800 p-6 rounded-xl shadow hover:bg-gray-700 transition-colors duration-200">
            <h3 class="text-sm text-gray-400">Total Kejadian</h3>
            <p class="text-3xl font-bold">{{ $incidentCount }}</p>
            <p class="text-xs text-gray-400 mt-2">Insiden Terdaftar</p>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow hover:bg-gray-700 transition-colors duration-200">
            <h3 class="text-sm text-gray-400">Total Korban</h3>
            <p class="text-3xl font-bold">{{ $victimCount }}</p>
            <p class="text-xs text-gray-400 mt-2">Korban Terdampak</p>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow hover:bg-gray-700 transition-colors duration-200">
            <h3 class="text-sm text-gray-400">Stok Logistik</h3>
            <p class="text-3xl font-bold">{{ $logisticCount }}</p>
            <p class="text-xs text-gray-400 mt-2">Stok Tersedia</p>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow hover:bg-gray-700 transition-colors duration-200">
            <h3 class="text-sm text-gray-400">Relawan Aktif</h3>
            <p class="text-3xl font-bold">0</p>
            <p class="text-xs text-gray-400 mt-2">Personel Siap</p>
        </div>
    </div>

    {{-- ─── MAP ─────────────────────────────────────────────────── --}}
    <div class="bg-gray-800 p-6 rounded-xl mb-8">
        <h2 class="text-lg font-semibold mb-4 text-white">Peta Sebaran Kejadian</h2>
        <div id="map" class="rounded-lg" style="height: 400px; z-index: 0;"></div>
    </div>

    {{-- ─── CHART ───────────────────────────────────────────────── --}}
<div class="bg-gray-800 p-6 rounded-xl mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-white">Total Kejadian per Jenis Bencana</h2>
        <span id="chart-total-badge"
              class="text-xs bg-red-500/20 text-red-400 border border-red-500/30 px-3 py-1 rounded-full">
            Memuat...
        </span>
    </div>

    {{-- Filter bulan --}}
    <div class="flex flex-wrap gap-2 mb-5">
        <button onclick="filterChart('all')"
                class="chart-filter-btn active-filter px-3 py-1 rounded-lg text-xs font-medium transition-all duration-200"
                data-value="all">
            Semua
        </button>
        @foreach(range(1, 12) as $m)
            <button onclick="filterChart('{{ $m }}')"
                    class="chart-filter-btn px-3 py-1 rounded-lg text-xs font-medium transition-all duration-200"
                    data-value="{{ $m }}">
                {{ DateTime::createFromFormat('!m', $m)->format('M') }}
            </button>
        @endforeach
    </div>

    <div class="relative" style="height: 360px;">
        <canvas id="chart"></canvas>
    </div>
</div>

<style>
    .chart-filter-btn {
        background: rgba(255,255,255,0.05);
        color: #9ca3af;
        border: 1px solid rgba(255,255,255,0.08);
    }
    .chart-filter-btn:hover {
        background: rgba(239,68,68,0.15);
        color: #fca5a5;
        border-color: rgba(239,68,68,0.3);
    }
    .active-filter {
        background: rgba(239,68,68,0.2) !important;
        color: #ef4444 !important;
        border-color: rgba(239,68,68,0.5) !important;
        font-weight: 700;
    }
</style>

</div>

{{-- ═══ SCRIPTS ════════════════════════════════════════════════════ --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
/* ══════════════════════════════════════════════════
   MAP
══════════════════════════════════════════════════ */
const map = L.map('map').setView([-6.9667, 110.4167], 12);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/">OpenStreetMap</a>',
    maxZoom: 19,
}).addTo(map);

const dangerIcon = L.icon({
    iconUrl:    'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
    shadowUrl:  'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    iconSize:   [25, 41],
    iconAnchor: [12, 41],
    popupAnchor:[1, -34],
    shadowSize: [41, 41],
});

fetch('/api/map')
    .then(res => res.json())
    .then(incidents => {
        const heatPoints = [];

        incidents.forEach(item => {
            const lat = parseFloat(item.latitude);
            const lng = parseFloat(item.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            const popupContent = `
                <div style="min-width:200px;font-family:sans-serif;">
                    <p style="font-weight:700;font-size:14px;margin:0 0 6px;">
                        ${item.judul ?? '-'}
                    </p>
                    <table style="font-size:12px;border-collapse:collapse;width:100%;">
                        <tr>
                            <td style="color:#666;padding:2px 6px 2px 0;">📅 Tanggal</td>
                            <td><b>${item.tanggal ?? '-'}</b></td>
                        </tr>
                        <tr>
                            <td style="color:#666;padding:2px 6px 2px 0;">🚦 Status</td>
                            <td><b>${item.status ?? '-'}</b></td>
                        </tr>
                        <tr>
                            <td style="color:#666;padding:2px 6px 2px 0;">📝 Keterangan</td>
                            <td>${item.deskripsi ?? '-'}</td>
                        </tr>
                    </table>
                </div>`;

            const marker = L.marker([lat, lng], { icon: dangerIcon })
                .addTo(map)
                .bindPopup(popupContent, { maxWidth: 260 });

            marker.on('mouseover', function () { this.openPopup(); });
            marker.on('mouseout',  function () { this.closePopup(); });
            marker.on('click',     function () { this.openPopup(); });

            heatPoints.push([lat, lng, 0.6]);
        });

        if (heatPoints.length) {
            L.heatLayer(heatPoints, {
                radius:   30,
                blur:     20,
                maxZoom:  17,
                gradient: { 0.2: 'blue', 0.5: 'yellow', 0.8: 'orange', 1.0: 'red' },
            }).addTo(map);
        }
    })
    .catch(err => console.error('Gagal memuat data peta:', err));


/* ══════════════════════════════════════════════════
   CHART — total per jenis bencana
   API mengembalikan: [{ "label": "Banjir", "total": 24 }, ...]
══════════════════════════════════════════════════ */
fetch('/api/chart')
    .then(res => res.json())
    .then(data => {
        const COLORS = [
            '#ef4444', '#f97316', '#eab308', '#22c55e',
            '#3b82f6', '#a855f7', '#ec4899', '#14b8a6',
        ];

        // ✅ Gunakan 'label' dan 'total' — sesuai respons API
        const labels       = data.map(d => d.label);
        const totals       = data.map(d => d.total);
        const grandTotal   = totals.reduce((a, b) => a + b, 0);
        const bgColors     = labels.map((_, i) => COLORS[i % COLORS.length] + '33');
        const borderColors = labels.map((_, i) => COLORS[i % COLORS.length]);

        // Badge total
        const badge = document.getElementById('chart-total-badge');
        if (badge) badge.textContent = `Total: ${grandTotal} Kejadian`;

        const ctx = document.getElementById('chart').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label:           'Jumlah Kejadian',
                    data:            totals,
                    backgroundColor: bgColors,
                    borderColor:     borderColors,
                    borderWidth:     2,
                    borderRadius:    6,
                    borderSkipped:   false,
                }]
            },
            options: {
                responsive:          true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            // ✅ Tampilkan jumlah + persentase
                            label: ctx => {
                                const pct = grandTotal
                                    ? ((ctx.parsed.y / grandTotal) * 100).toFixed(1)
                                    : 0;
                                return ` ${ctx.parsed.y} kejadian (${pct}%)`;
                            },
                        },
                        backgroundColor: 'rgba(17,24,39,0.95)',
                        titleColor:      '#f9fafb',
                        bodyColor:       '#d1d5db',
                        borderColor:     'rgba(255,255,255,0.1)',
                        borderWidth:     1,
                        padding:         10,
                    },
                },
                scales: {
                    x: {
                        ticks: { color: '#9ca3af', font: { size: 12 } },
                        grid:  { display: false },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color:    '#9ca3af',
                            stepSize: 1,
                            callback: val => Number.isInteger(val) ? val : null,
                        },
                        grid: { color: 'rgba(255,255,255,0.05)' },
                    },
                },
            },
        });
    })
    .catch(err => {
        console.error('Gagal memuat data chart:', err);
        const badge = document.getElementById('chart-total-badge');
        if (badge) badge.textContent = 'Gagal memuat';
    });
</script>
@endsection