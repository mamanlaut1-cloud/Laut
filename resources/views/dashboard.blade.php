@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100" style="border-left:4px solid #1a237e;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width:52px;height:52px;background:#1a237e;font-size:22px;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:12px;">Total Users</div>
                    <div class="fw-bold fs-4">{{ $totalUsers }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100" style="border-left:4px solid #2e7d32;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width:52px;height:52px;background:#2e7d32;font-size:22px;">
                    <i class="bi bi-capsule-pill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:12px;">Total Medicines</div>
                    <div class="fw-bold fs-4">{{ $totalMedicines }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100" style="border-left:4px solid #e65100;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width:52px;height:52px;background:#e65100;font-size:22px;">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:12px;">My Medicines</div>
                    <div class="fw-bold fs-4">{{ $myMedicines }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100" style="border-left:4px solid #c62828;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width:52px;height:52px;background:#c62828;font-size:22px;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:12px;">Low Stock (&lt;10)</div>
                    <div class="fw-bold fs-4">{{ $lowStock }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card stat-card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Monthly Medicine Records ({{ date('Y') }})</h6>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card stat-card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill me-2 text-success"></i>By Category</h6>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Medicines Added',
            data: @json($months->values()),
            backgroundColor: 'rgba(26,35,126,0.7)',
            borderRadius: 6,
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

const catLabels = @json($categoryData->keys());
const catData   = @json($categoryData->values());
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: catLabels.length ? catLabels : ['No Data'],
        datasets: [{
            data: catData.length ? catData : [1],
            backgroundColor: ['#1a237e','#2e7d32','#e65100','#c62828','#6a1b9a','#00838f','#f57f17'],
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } }, cutout: '65%' }
});
</script>
@endpush
