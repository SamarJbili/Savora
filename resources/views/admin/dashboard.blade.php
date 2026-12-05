@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<x-admin.page-header title="Dashboard" subtitle="Welcome back! Here is what is happening today.">
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-accent"><i class="fa-solid fa-calendar-check me-1"></i> Manage reservations</a>
</x-admin.page-header>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4"><x-admin.stat-card icon="fa-calendar-check" label="Total reservations" :value="$stats['reservations']" color="green" /></div>
    <div class="col-sm-6 col-xl-4"><x-admin.stat-card icon="fa-utensils" label="Total restaurants" :value="$stats['restaurants']" color="orange" /></div>
    <div class="col-sm-6 col-xl-4"><x-admin.stat-card icon="fa-users" label="Total customers" :value="$stats['customers']" color="blue" /></div>
    <div class="col-sm-6 col-xl-4"><x-admin.stat-card icon="fa-bowl-food" label="Total meals" :value="$stats['meals']" color="purple" /></div>
    <div class="col-sm-6 col-xl-4"><x-admin.stat-card icon="fa-hourglass-half" label="Pending reservations" :value="$stats['pending']" color="yellow" /></div>
    <div class="col-sm-6 col-xl-4"><x-admin.stat-card icon="fa-circle-check" label="Confirmed reservations" :value="$stats['confirmed']" color="teal" /></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="panel h-100">
            <div class="panel-head">
                <h5>Reservations statistics</h5>
                <div class="btn-group btn-group-toggle" id="chartToggle"><button class="btn active" data-mode="day">By day</button><button class="btn" data-mode="month">By month</button></div>
            </div>
            <div class="chart-box"><canvas id="reservationsChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel h-100"><div class="panel-head"><h5>Status breakdown</h5></div><div class="chart-box"><canvas id="statusChart"></canvas></div></div>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h5>Recent reservations</h5><a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-green btn-sm">View all</a></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Code</th><th>Customer</th><th>Restaurant</th><th>Date</th><th>Guests</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($recent as $r)
                    <tr>
                        <td class="fw-semibold">{{ $r['code'] }}</td>
                        <td>{{ $r['customer']['name'] }}</td>
                        <td>{{ $r['restaurant']['name'] }}</td>
                        <td>{{ date('d M Y', strtotime($r['date'])) }} · {{ $r['time'] }}</td>
                        <td>{{ $r['guests'] }}</td>
                        <td><x-admin.status-badge :status="$r['status']" /></td>
                        <td class="text-end"><a href="{{ route('admin.reservations.show', $r['id']) }}" class="action-btn" title="View"><i class="fa-regular fa-eye"></i></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const chartData = @json($chart);
    const green = '#1f3d2b', orange = '#e8832a';
    let mainChart = null;

    function drawMain(mode) {
        const month = mode === 'month';
        if (mainChart) mainChart.destroy();
        mainChart = new Chart(document.getElementById('reservationsChart'), {
            type: month ? 'line' : 'bar',
            data: {
                labels: month ? chartData.months : chartData.days,
                datasets: [{
                    label: 'Reservations',
                    data: month ? chartData.monthValues : chartData.dayValues,
                    backgroundColor: month ? 'rgba(232,131,42,.15)' : green,
                    borderColor: month ? orange : green,
                    borderWidth: month ? 3 : 0, fill: month, tension: .4, borderRadius: 8,
                    pointBackgroundColor: orange, pointRadius: month ? 4 : 0
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { color: '#f0e8d6' } }, x: { grid: { display: false } } } }
        });
    }
    drawMain('day');

    document.getElementById('chartToggle').addEventListener('click', (e) => {
        const b = e.target.closest('button'); if (!b) return;
        document.querySelectorAll('#chartToggle .btn').forEach((x) => x.classList.toggle('active', x === b));
        drawMain(b.dataset.mode);
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: { labels: ['Confirmed', 'Pending', 'Cancelled', 'Rejected'], datasets: [{ data: chartData.status, backgroundColor: [green, orange, '#d9534f', '#9aa39d'], borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush
