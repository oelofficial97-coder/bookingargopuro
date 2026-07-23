@extends('admin.layouts.app')

@section('title', 'Dashboard Monitoring')

@section('content')
    <section class="admin-command-center">
        <div class="admin-command-center__hero">
            <div>
                <span class="admin-page-kicker">ARGOPURO OPERATIONS</span>
                <h1>Selamat datang kembali,<br>Administrator Argopuro</h1>
                <p>Pantau seluruh aktivitas pendakian hari ini.</p>
            </div>
            <div class="admin-command-center__date"><i class="far fa-calendar-alt"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
        </div>

        <span class="sr-only">Jumlah User</span>
        <div class="admin-stat-grid">
            @foreach ([
                ['users', 'Total User', 'users', false], ['bookings', 'Total Booking', 'calendar-check', false],
                ['bookings_today', 'Booking Hari Ini', 'calendar-day', false], ['pending', 'Booking Pending', 'clock', false],
                ['approved', 'Approved', 'check-circle', false], ['active_hiking', 'Sedang Mendaki', 'hiking', false],
                ['completed_hiking', 'Selesai', 'flag-checkered', false], ['revenue_total', 'Total Pendapatan', 'wallet', true],
                ['revenue_month', 'Pendapatan Bulan Ini', 'money-bill-wave', true],
            ] as [$key, $label, $icon, $currency])
                <article class="admin-stat-card">
                    <span class="admin-stat-card__icon"><i class="fas fa-{{ $icon }}"></i></span>
                    <div><span class="admin-stat-card__label">{{ $label }}</span><strong>{{ $currency ? 'Rp '.number_format($stats[$key], 0, ',', '.') : number_format($stats[$key]) }}</strong></div>
                </article>
            @endforeach
        </div>

        <div class="row admin-chart-row">
            <div class="col-lg-8"><article class="card admin-chart-card"><div class="card-body"><div class="admin-panel-title"><div><span>ANALITIK RESERVASI</span><h3>Booking Bulanan {{ now()->year }}</h3></div><i class="fas fa-chart-line"></i></div><canvas id="bookingChart" height="105"></canvas></div></article></div>
            <div class="col-lg-4"><article class="card admin-chart-card"><div class="card-body"><div class="admin-panel-title"><div><span>SEBARAN STATUS</span><h3>Status Booking</h3></div><i class="fas fa-chart-pie"></i></div><canvas id="statusChart" height="215"></canvas></div></article></div>
            <div class="col-12"><article class="card admin-chart-card"><div class="card-body"><div class="admin-panel-title"><div><span>RINGKASAN KEUANGAN</span><h3>Pendapatan</h3></div><i class="fas fa-chart-bar"></i></div><canvas id="revenueChart" height="70"></canvas></div></article></div>
        </div>

        <article class="card admin-monitoring-panel">
            <div class="card-header"><div class="admin-panel-title"><div><span>LIVE MONITORING</span><h3><i class="fas fa-mountain mr-2"></i>Pendaki Sedang Di Gunung</h3></div></div><a class="btn btn-outline-success btn-sm" href="{{ route('admin.hiking.index') }}">Lihat Semua<i class="fas fa-arrow-right ml-2"></i></a></div>
            <div class="card-body table-responsive p-0"><table class="table table-hover"><thead><tr><th>Kode Tiket</th><th>Nama Ketua</th><th>Jalur</th><th>Tanggal Naik</th><th>Jam Check In</th><th>Estimasi Turun</th><th>Status</th></tr></thead><tbody>@forelse ($activeHiking as $ticket)<tr><td data-label="Kode Tiket"><strong>{{ $ticket->nomor_tiket }}</strong></td><td data-label="Nama Ketua">{{ $ticket->booking->user->name }}</td><td data-label="Jalur">{{ $ticket->booking->jalur->nama_jalur }}</td><td data-label="Tanggal Naik">{{ $ticket->booking->tanggal_naik->format('d/m/Y') }}</td><td data-label="Check In">{{ $ticket->checkin_at?->format('d/m/Y H:i') }}</td><td data-label="Estimasi Turun">{{ $ticket->booking->tanggal_turun->format('d/m/Y') }}</td><td data-label="Status"><span class="badge badge-warning">Sedang Mendaki</span></td></tr>@empty<tr><td colspan="7" class="text-center text-muted py-5">Belum ada pendaki aktif di gunung.</td></tr>@endforelse</tbody></table></div>
        </article>
    </section>
@endsection

@push('scripts')
<script>
const months=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const base={responsive:true,maintainAspectRatio:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}},x:{grid:{display:false}}}};
new Chart(document.getElementById('bookingChart'),{type:'line',data:{labels:months,datasets:[{label:'Booking',data:@json($bookingChart['months']),borderColor:'#627254',backgroundColor:'rgba(98,114,84,.13)',fill:true,tension:.35,borderWidth:3,pointBackgroundColor:'#76885B'}]},options:base});
new Chart(document.getElementById('statusChart'),{type:'doughnut',data:{labels:@json($bookingChart['status_labels']),datasets:[{data:@json($bookingChart['status_values']),backgroundColor:['#e7ad32','#5d85a0','#627254','#9a7aaf','#d28f43','#747f75','#c46b66'],borderWidth:0}]},options:{responsive:true,plugins:{legend:{position:'bottom',labels:{boxWidth:10,padding:13}}},cutout:'65%'}});
new Chart(document.getElementById('revenueChart'),{type:'bar',data:{labels:@json($revenueChart['labels']),datasets:[{data:@json($revenueChart['values']),backgroundColor:['#8ba67a','#c9ad6b','#627254'],borderRadius:8,borderSkipped:false}]},options:{...base,scales:{y:{beginAtZero:true,ticks:{callback:value=>'Rp '+Number(value).toLocaleString('id-ID')}},x:{grid:{display:false}}}}});
</script>
@endpush
