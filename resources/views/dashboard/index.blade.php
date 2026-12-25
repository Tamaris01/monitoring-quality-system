@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="page-heading"><div><h1>Dashboard</h1><p>Ringkasan performa produksi dan kualitas.</p></div>
<form method="GET" class="d-flex gap-2"><input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control"><input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control"><button class="btn btn-primary"><i class="bi bi-filter"></i> Filter</button></form></div>
<div class="row g-3 mb-4">
@foreach([
 ['Target Produksi',$targetProduction ?? 0,'bi-bullseye'],
 ['Actual Produksi',$actualProduction ?? 0,'bi-box-seam'],
 ['Efisiensi Produksi',number_format($productionEfficiency ?? 0,1).'%', 'bi-speedometer2'],
 ['Total Defect LQC',$totalLqcDefect ?? 0,'bi-exclamation-triangle'],
 ['LQC DPPM',number_format($lqcDppm ?? 0),'bi-graph-down'],
 ['Lot Rejected QCA',$totalLotRejected ?? 0,'bi-shield-x']
] as [$label,$value,$icon])
<div class="col-6 col-xl-4"><div class="card stat-card h-100"><div><div class="stat-label">{{ $label }}</div><div class="stat-value">{{ $value }}</div></div><div class="stat-icon"><i class="bi {{ $icon }}"></i></div></div></div>
@endforeach
</div>
<div class="row g-3 mb-3">
<div class="col-xl-8"><div class="card h-100"><div class="card-header">Production Efficiency Trend</div><div class="card-body"><canvas id="productionChart" height="105"></canvas></div></div></div>
<div class="col-xl-4"><div class="card h-100"><div class="card-header">Defect Category LQC</div><div class="card-body"><canvas id="categoryChart" height="210"></canvas></div></div></div>
</div>
<div class="row g-3">
<div class="col-xl-6"><div class="card"><div class="card-header">LQC Defect Trend (DPPM)</div><div class="card-body"><canvas id="lqcChart" height="130"></canvas></div></div></div>
<div class="col-xl-6"><div class="card"><div class="card-header">QCA Lot Rejected Trend</div><div class="card-body"><canvas id="qcaChart" height="130"></canvas></div></div></div>
<div class="col-12"><div class="card"><div class="card-header">Top 10 Defect</div><div class="table-responsive"><table class="table table-hover"><thead><tr><th>No</th><th>NG Description</th><th>Category</th><th>Total Defect</th></tr></thead><tbody>
@forelse($topDefects ?? [] as $i=>$item)<tr><td>{{ $i+1 }}</td><td class="fw-semibold">{{ $item->name }}</td><td>{{ $item->category ?? '-' }}</td><td>{{ number_format($item->total) }}</td></tr>@empty<tr><td colspan="4" class="text-center muted py-4">Belum ada data defect.</td></tr>@endforelse
</tbody></table></div></div></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels=@json($trendLabels ?? []);
const orange='#f58220';
function lineChart(id,label,data){new Chart(document.getElementById(id),{type:'line',data:{labels,datasets:[{label,data,borderColor:orange,backgroundColor:'rgba(245,130,32,.12)',fill:true,tension:.35,pointRadius:3}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'#edf0f3'}},x:{grid:{display:false}}}}})}
lineChart('productionChart','Efficiency',@json($productionTrend ?? []));
lineChart('lqcChart','DPPM',@json($lqcTrend ?? []));
lineChart('qcaChart','Rejected',@json($qcaTrend ?? []));
new Chart(document.getElementById('categoryChart'),{type:'doughnut',data:{labels:@json($categoryLabels ?? ['Cosmetic','Function']),datasets:[{data:@json($categoryValues ?? [0,0]),backgroundColor:[orange,'#ffc58f'],borderWidth:0}]},options:{plugins:{legend:{position:'bottom'}}}});
</script>
@endpush
