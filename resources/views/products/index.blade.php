<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Produk Scraping</title>

    <!-- Bootstrap CDN (CSS) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @php use Illuminate\Support\Str; @endphp

    <style>
        body { background-color: #f8fafc; font-family: 'Poppins', sans-serif; }
        .card { border-radius: 12px; border: none; box-shadow: 0 6px 20px rgba(16,24,40,0.06); }
        .summary-card { padding: 18px; }
        .summary-title { font-size: 0.85rem; color: #64748b; }
        .summary-value { font-size: 1.55rem; font-weight: 700; }
        .btn-toggle { border-radius: 50px; }
        .table th { background-color: #f1f5f9; }
        .rating-star { color: #fbbf24; font-weight: 700; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center fw-bold">📊 Dashboard Produk Scraping</h2>

    {{-- SUMMARY CARDS (4 kolom) --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card summary-card">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="summary-title">Total Terjual</div>
                        <div class="summary-value text-primary">
                            {{ number_format($totalTerjual ?? 0, 0, ',', '.') }} <small class="text-muted">Unit / Tahun</small>
                        </div>
                    </div>
                    <div class="ps-3">
                        <span style="font-size:28px;">📦</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card summary-card">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="summary-title">Rata-rata Harian</div>
                        <div class="summary-value text-primary">
                            {{ number_format($rataHarian ?? 0, 0, ',', '.') }} <small class="text-muted">Unit / Hari</small>
                        </div>
                    </div>
                    <div class="ps-3">
                        <span style="font-size:28px;">📅</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card summary-card">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="summary-title">Rata-rata Mingguan</div>
                        <div class="summary-value text-success">
                            {{ number_format($rataMingguan ?? 0, 0, ',', '.') }} <small class="text-muted">Unit / Minggu</small>
                        </div>
                    </div>
                    <div class="ps-3">
                        <span style="font-size:28px;">📈</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card summary-card">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="summary-title">Rata-rata Bulanan</div>
                        <div class="summary-value text-danger">
                            {{ number_format($rataBulanan ?? 0, 0, ',', '.') }} <small class="text-muted">Unit / Bulan</small>
                        </div>
                    </div>
                    <div class="ps-3">
                        <span style="font-size:28px;">🗓️</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-3">📋 Produk (daftar)</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Toko</th>
                            <th>Lokasi</th>
                            <th>Terjual</th>
                            <th>Rating</th>
                            <th>Ulasan</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $p)
                            <tr>
                                <td>
                                    <img src="{{ $p->gambar ?? 'https://via.placeholder.com/80x80?text=No+Image' }}"
                                         alt="{{ $p->nama }}" width="80" class="rounded shadow-sm">
                                </td>
                                <td class="text-start fw-semibold">{{ Str::limit($p->nama, 70) }}</td>
                                <td><span class="badge bg-primary">{{ $p->kategori ?? '-' }}</span></td>
                                <td class="fw-bold text-success">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td>{{ $p->toko }}</td>
                                <td><span class="badge bg-secondary">{{ $p->lokasi }}</span></td>
                                <td class="fw-bold">{{ number_format($p->terjual, 0, ',', '.') }}</td>
                                <td><span class="rating-star">⭐ {{ $p->rating }}</span></td>
                                <td>{{ $p->ulasan }}</td>
                                <td>
                                    @if($p->link)
                                        <a href="{{ $p->link }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            Kunjungi
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination (Bootstrap 5) --}}
            <div class="d-flex justify-content-end">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    {{-- CHART (3 bar: Harian / Mingguan / Bulanan) --}}
    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">📈 Grafik Rata-rata Penjualan (Estimasi)</h5>
            <canvas id="salesChart" height="120"></canvas>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');

    // Data dari controller (pastikan variabel tersedia)
    const labels = ['Harian', 'Mingguan', 'Bulanan'];
    const dataValues = [
        {{ $rataHarian ?? 0 }},
        {{ $rataMingguan ?? 0 }},
        {{ $rataBulanan ?? 0 }}
    ];

    // gradient
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(59,130,246,0.9)');
    gradient.addColorStop(1, 'rgba(147,197,253,0.3)');

    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Rata-rata Unit',
                data: dataValues,
                backgroundColor: gradient,
                borderColor: 'rgba(37,99,235,1)',
                borderWidth: 1,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.formattedValue} unit`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            // format number with thousand separator (simple)
                            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    },
                    title: { display: true, text: 'Unit Terjual' }
                }
            }
        }
    });
</script>
</body>
</html>
