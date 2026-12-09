@extends('layouts.app')

@section('konten')
<div class="liquid-dashboard" id="liquidDashboard">
    <div class="liquid-bg" aria-hidden="true">
        <span class="blob blob-a"></span>
        <span class="blob blob-b"></span>
        <span class="blob blob-c"></span>
        <span class="grid-noise"></span>
    </div>

    <div class="container-fluid position-relative">
        <div class="glass-hero mb-4 reveal">
            <div class="d-sm-flex align-items-center justify-content-between gap-3">
                <div>
                    <div class="hero-eyebrow"><span class="pulse-dot"></span>Live Operations</div>
                    <h1 class="h3 mb-1 text-gray-800 fw-bold">Operational Command Center</h1>
                    <p class="mb-0 text-muted small">Pantau produksi, stok, dan kualitas secara real-time.</p>
                </div>
                <div class="d-none d-sm-inline-block">
                    <div class="clock-glass">
                        <i class="fas fa-clock me-2 text-orange"></i>
                        <span id="realtime-clock">--:--:-- WIB</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            @php
                $cards = [
                    ['label' => 'Bahan Baku', 'val' => $total_bahan, 'icon' => 'fa-egg', 'color' => '#fd7e14', 'glow' => 'rgba(253,126,20,.35)'],
                    ['label' => 'Produk Jadi', 'val' => $total_produk, 'icon' => 'fa-box', 'color' => '#198754', 'glow' => 'rgba(25,135,84,.30)'],
                    ['label' => 'Total Produksi', 'val' => $total_produksi, 'icon' => 'fa-industry', 'color' => '#0dcaf0', 'glow' => 'rgba(13,202,240,.30)'],
                    ['label' => 'Total Pengguna', 'val' => $total_user, 'icon' => 'fa-users', 'color' => '#7c5cff', 'glow' => 'rgba(124,92,255,.30)']
                ];
            @endphp
            @foreach($cards as $i => $c)
            <div class="col-xl-3 col-md-6 mb-4 reveal" style="--delay: {{ $i * 0.08 }}s">
                <div class="card h-100 border-0 glass-card stat-card liquid-tilt" style="--accent: {{ $c['color'] }}; --glow: {{ $c['glow'] }};">
                    <div class="glass-shine"></div>
                    <div class="card-body position-relative">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1 stat-label" style="color: {{ $c['color'] }};">{{ $c['label'] }}</div>
                                <div class="h4 mb-0 fw-bold text-gray-800 stat-value" data-count="{{ (int) $c['val'] }}">{{ $c['val'] }}</div>
                                <div class="stat-bar mt-3"><span style="background: {{ $c['color'] }}"></span></div>
                            </div>
                            <div class="col-auto">
                                <div class="stat-icon-wrap" style="--accent: {{ $c['color'] }};">
                                    <i class="fas {{ $c['icon'] }}"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-xl-8 col-lg-7 mb-4 reveal" style="--delay: .12s">
                <div class="card border-0 h-100 glass-card" style="border-radius: 20px;">
                    <div class="glass-shine"></div>
                    <div class="card-header bg-transparent border-0 py-3 d-flex align-items-center justify-content-between position-relative">
                        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-chart-line text-orange me-2"></i> Grafik Produksi Mingguan</h6>
                        <span class="badge rounded-pill soft-badge">7 hari</span>
                    </div>
                    <div class="card-body position-relative">
                        <div class="chart-area" style="height: 320px;">
                            <canvas id="produksiChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5 mb-4 reveal" style="--delay: .18s">
                <div class="card border-0 h-100 glass-card" style="border-radius: 20px;">
                    <div class="glass-shine"></div>
                    <div class="card-header bg-transparent border-0 py-3 position-relative">
                        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-microscope text-orange me-2"></i> Quality Control Summary</h6>
                    </div>
                    <div class="card-body position-relative">
                        <div class="chart-pie pt-4 pb-2" style="height: 250px;">
                            <canvas id="qcPieChart"></canvas>
                        </div>
                        <div class="mt-4 text-center small">
                            <span class="me-3"><span class="legend-dot" style="background:#198754"></span> Lulus ({{ $qc_lulus }})</span>
                            <span><span class="legend-dot" style="background:#dc3545"></span> Gagal ({{ $qc_gagal }})</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 mb-4 reveal" style="--delay: .24s">
                <div class="card border-0 glass-card" style="border-radius: 20px;">
                    <div class="glass-shine"></div>
                    <div class="card-header bg-transparent border-0 py-3 position-relative">
                        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-warehouse text-orange me-2"></i> Monitoring Okupansi Gudang</h6>
                    </div>
                    <div class="card-body position-relative">
                        <div class="row">
                            @foreach($gudangs as $g)
                            @php $persen = ($g->kapasitas > 0) ? ($g->terpakai / $g->kapasitas) * 100 : 0; @endphp
                            <div class="col-md-4 mb-3">
                                <div class="warehouse-item">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="small fw-bold text-dark">{{ $g->nama_gudang }}</div>
                                        <span class="small fw-bold {{ $persen > 85 ? 'text-danger' : 'text-warning' }}">{{ round($persen) }}%</span>
                                    </div>
                                    <div class="progress liquid-progress">
                                        <div class="progress-bar {{ $persen > 85 ? 'bg-danger' : 'bg-warning' }}" style="width: 0%" data-width="{{ $persen }}%">
                                            <span class="progress-gloss"></span>
                                        </div>
                                    </div>
                                    <div class="mt-2 text-muted small">{{ $g->terpakai }} / {{ $g->kapasitas }} Unit</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Line Chart Produksi
    const ctxLine = document.getElementById('produksiChart').getContext('2d');
    const lineGradient = ctxLine.createLinearGradient(0, 0, 0, 320);
    lineGradient.addColorStop(0, 'rgba(253, 126, 20, 0.28)');
    lineGradient.addColorStop(1, 'rgba(253, 126, 20, 0.01)');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: {!! json_encode($label_grafik) !!},
            datasets: [{
                label: 'Produksi',
                data: {!! json_encode($data_grafik) !!},
                borderColor: '#fd7e14',
                backgroundColor: lineGradient,
                borderWidth: 3,
                tension: 0.42,
                fill: true,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#fd7e14',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            maintainAspectRatio: false,
            animation: { duration: 1400, easing: 'easeOutQuart' },
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#7a8596' } },
                y: { grid: { color: 'rgba(120,130,150,0.10)' }, ticks: { color: '#7a8596' } }
            }
        }
    });

    // 2. Pie Chart QC
    const ctxPie = document.getElementById('qcPieChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: ['Lulus', 'Gagal'],
            datasets: [{
                data: [{{ $qc_lulus }}, {{ $qc_gagal }}],
                backgroundColor: ['#28a86b', '#e0525d'],
                hoverBackgroundColor: ['#1f8e59', '#cc4651'],
                borderColor: 'rgba(255,255,255,0.75)',
                borderWidth: 4,
                hoverOffset: 8
            }],
        },
        options: {
            maintainAspectRatio: false,
            animation: { animateRotate: true, animateScale: true, duration: 1200 },
            plugins: { legend: { display: false } },
            cutout: '72%'
        }
    });
</script>

<style>
    .text-orange { color: #fd7e14; }

    .liquid-dashboard {
        position: relative;
        overflow: hidden;
        margin: -10px -10px 0;
        padding: 10px 10px 0;
        isolation: isolate;
    }
    .liquid-bg {
        position: absolute;
        inset: -40px -20px auto -20px;
        height: 520px;
        z-index: 0;
        pointer-events: none;
        filter: saturate(120%);
    }
    .liquid-bg .blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(28px);
        opacity: 0.55;
        mix-blend-mode: multiply;
        transform: translate3d(0,0,0);
        animation: blobFloat 14s ease-in-out infinite;
    }
    .blob-a {
        width: 320px; height: 320px; left: -40px; top: 10px;
        background: radial-gradient(circle at 30% 30%, #ffd3a8, #fd7e14 65%, rgba(253,126,20,0));
        animation-duration: 16s;
    }
    .blob-b {
        width: 360px; height: 360px; right: 8%; top: 20px;
        background: radial-gradient(circle at 30% 30%, #c8fff0, #44d6b5 55%, rgba(68,214,181,0));
        animation-delay: -4s;
        animation-duration: 18s;
    }
    .blob-c {
        width: 260px; height: 260px; left: 38%; top: 120px;
        background: radial-gradient(circle at 30% 30%, #d8d1ff, #8b7cff 60%, rgba(139,124,255,0));
        animation-delay: -8s;
        animation-duration: 15s;
    }
    .grid-noise {
        position: absolute; inset: 0;
        background-image: linear-gradient(rgba(255,255,255,.25) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.25) 1px, transparent 1px);
        background-size: 28px 28px;
        mask-image: linear-gradient(to bottom, rgba(0,0,0,.35), transparent 85%);
        opacity: .35;
    }
    @keyframes blobFloat {
        0%,100% { transform: translate(0,0) scale(1); }
        25% { transform: translate(30px,-18px) scale(1.05); }
        50% { transform: translate(-10px,22px) scale(.96); }
        75% { transform: translate(18px,10px) scale(1.03); }
    }

    .glass-card, .glass-hero {
        position: relative;
        background: linear-gradient(135deg, rgba(255,255,255,0.72), rgba(255,255,255,0.42));
        backdrop-filter: blur(14px) saturate(140%);
        -webkit-backdrop-filter: blur(14px) saturate(140%);
        border: 1px solid rgba(255,255,255,0.65);
        box-shadow: 0 10px 30px rgba(31, 45, 61, 0.08), inset 0 1px 0 rgba(255,255,255,0.85);
        overflow: hidden;
    }
    .glass-hero {
        border-radius: 22px;
        padding: 20px 24px;
    }
    .glass-card { border-radius: 18px; }
    .glass-shine {
        position: absolute;
        inset: -40% auto auto -20%;
        width: 65%; height: 180%;
        background: linear-gradient(115deg, rgba(255,255,255,0) 20%, rgba(255,255,255,.55) 45%, rgba(255,255,255,0) 70%);
        transform: translateX(-120%) rotate(8deg);
        transition: transform .8s ease;
        pointer-events: none;
    }
    .glass-card:hover .glass-shine, .glass-hero:hover .glass-shine { transform: translateX(220%) rotate(8deg); }

    .hero-eyebrow {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 6px 12px; border-radius: 999px;
        background: rgba(253,126,20,.10); color: #cc5e00;
        font-size: .75rem; font-weight: 700; letter-spacing: .4px; margin-bottom: 10px;
        border: 1px solid rgba(253,126,20,.12);
    }
    .pulse-dot {
        width: 8px; height: 8px; border-radius: 50%; background: #22c55e;
        box-shadow: 0 0 0 rgba(34,197,94,.7); animation: pulse 1.8s infinite;
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(34,197,94,.7); }
        70% { box-shadow: 0 0 0 10px rgba(34,197,94,0); }
        100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); }
    }
    .clock-glass {
        display: inline-flex; align-items: center;
        padding: 10px 16px; border-radius: 14px;
        background: rgba(255,255,255,.55);
        border: 1px solid rgba(255,255,255,.8);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9);
        font-weight: 700; color: #2f3b4a; letter-spacing: .6px;
    }

    .stat-card {
        transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s ease, border-color .35s ease;
        transform-style: preserve-3d;
    }
    .stat-card:hover {
        transform: translateY(-8px) scale(1.01);
        box-shadow: 0 18px 35px rgba(31,45,61,.12), 0 0 0 1px rgba(255,255,255,.7), 0 10px 30px var(--glow);
    }
    .stat-icon-wrap {
        width: 54px; height: 54px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        color: var(--accent);
        background: linear-gradient(145deg, rgba(255,255,255,.9), rgba(255,255,255,.35));
        border: 1px solid rgba(255,255,255,.8);
        box-shadow: 0 8px 18px rgba(0,0,0,.05), inset 0 1px 0 rgba(255,255,255,1);
        font-size: 1.25rem;
    }
    .stat-label { letter-spacing: .8px; font-size: .68rem; }
    .stat-value { letter-spacing: .2px; }
    .stat-bar {
        height: 4px; border-radius: 999px; background: rgba(0,0,0,.06); overflow: hidden;
    }
    .stat-bar span {
        display: block; width: 45%; height: 100%; border-radius: 999px;
        animation: barFlow 2.6s ease-in-out infinite;
        transform-origin: left;
    }
    @keyframes barFlow {
        0% { transform: translateX(-20%) scaleX(.7); opacity: .6; }
        50% { transform: translateX(25%) scaleX(1); opacity: 1; }
        100% { transform: translateX(-20%) scaleX(.7); opacity: .6; }
    }

    .soft-badge {
        background: rgba(253,126,20,.1); color: #c85d00; border: 1px solid rgba(253,126,20,.15);
        font-weight: 600; padding: 8px 12px;
    }
    .legend-dot { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:6px; vertical-align:middle; }

    .warehouse-item {
        padding: 14px 14px 12px;
        border-radius: 14px;
        background: rgba(255,255,255,.45);
        border: 1px solid rgba(255,255,255,.75);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9);
    }
    .liquid-progress {
        height: 12px; border-radius: 999px; background: rgba(20,30,50,.08); overflow: hidden;
        box-shadow: inset 0 1px 3px rgba(0,0,0,.08);
    }
    .liquid-progress .progress-bar {
        position: relative; border-radius: 999px; transition: width 1.2s cubic-bezier(.22,1,.36,1);
        overflow: hidden;
    }
    .progress-gloss {
        position: absolute; inset: 0;
        background: linear-gradient(180deg, rgba(255,255,255,.45), rgba(255,255,255,0) 55%),
                    linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,.35) 50%, rgba(255,255,255,0) 100%);
        background-size: 100% 100%, 60% 100%;
        background-repeat: no-repeat;
        animation: glossMove 2.2s linear infinite;
    }
    @keyframes glossMove {
        from { background-position: 0 0, -80% 0; }
        to { background-position: 0 0, 180% 0; }
    }

    .reveal {
        opacity: 0;
        transform: translateY(18px) scale(.985);
        transition: opacity .7s ease, transform .7s cubic-bezier(.2,.8,.2,1);
        transition-delay: var(--delay, 0s);
    }
    .reveal.show { opacity: 1; transform: translateY(0) scale(1); }

    @media (max-width: 768px) {
        .liquid-dashboard { margin: -6px -6px 0; padding: 6px 6px 0; }
        .glass-hero { padding: 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .blob, .pulse-dot, .stat-bar span, .progress-gloss { animation: none !important; }
        .reveal { opacity: 1; transform: none; transition: none; }
        .stat-card, .glass-shine, .liquid-progress .progress-bar { transition: none !important; }
    }
</style>

<script>
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });
        const clockElement = document.getElementById('realtime-clock');
        if (clockElement) {
            clockElement.textContent = timeString.replace(/\./g, ':') + ' WIB';
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Reveal animation on load
    window.addEventListener('load', function () {
        document.querySelectorAll('.reveal').forEach(function (el) {
            requestAnimationFrame(function () { el.classList.add('show'); });
        });
        document.querySelectorAll('.progress-bar[data-width]').forEach(function (bar, i) {
            setTimeout(function () { bar.style.width = bar.getAttribute('data-width'); }, 250 + (i * 120));
        });
    });

    // Liquid-like pointer highlight for stat cards
    (function () {
        const cards = document.querySelectorAll('.liquid-tilt');
        cards.forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rx = ((y / rect.height) - 0.5) * -6;
                const ry = ((x / rect.width) - 0.5) * 6;
                card.style.transform = 'perspective(900px) rotateX(' + rx + 'deg) rotateY(' + ry + 'deg) translateY(-6px)';
                card.style.background = 'radial-gradient(220px circle at ' + x + 'px ' + y + 'px, rgba(255,255,255,0.85), rgba(255,255,255,0.45) 45%, rgba(255,255,255,0.35) 100%)';
            });
            card.addEventListener('mouseleave', function () {
                card.style.transform = '';
                card.style.background = '';
            });
        });
    })();

    // Soft count-up for stat values
    (function () {
        const items = document.querySelectorAll('.stat-value[data-count]');
        items.forEach(function (el) {
            const target = parseInt(el.getAttribute('data-count') || '0', 10);
            if (!target || target > 9999) return; // keep large/exact values simple
            let current = 0;
            const steps = 30;
            const inc = Math.max(1, Math.ceil(target / steps));
            const timer = setInterval(function () {
                current += inc;
                if (current >= target) { current = target; clearInterval(timer); }
                el.textContent = current;
            }, 28);
        });
    })();
</script>

@endsection
