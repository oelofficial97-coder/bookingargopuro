<aside class="main-sidebar sidebar-dark-success elevation-4 admin-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand-link"><span class="brand-mark"><i class="fas fa-mountain"></i></span><span class="brand-text font-weight-bold">ARGOPURO <small>ADMIN</small></span></a>
    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex"><div class="image"><span class="avatar-circle">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span></div><div class="info"><a href="{{ route('admin.users.edit',auth()->id()) }}" class="d-block">{{ auth()->user()->name }}</a><small class="text-success"><i class="fas fa-circle"></i> Administrator</small></div></div>
        <nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
            <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard')?'active':'' }}"><i class="nav-icon fas fa-chart-pie"></i><p>Dashboard</p></a></li>
            <li class="nav-header">TRANSAKSI</li>
            <li class="nav-item"><a href="{{ route('admin.bookings.index',['booking_type'=>'online']) }}" class="nav-link {{ request('booking_type')==='online'?'active':'' }}"><i class="nav-icon fas fa-globe"></i><p>Booking Online</p></a></li>
            <li class="nav-item"><a href="{{ route('admin.bookings.offline.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.offline.*')?'active':'' }}"><i class="nav-icon fas fa-store"></i><p>Booking Offline</p></a></li>
            <li class="nav-item"><a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.*')&&!request()->routeIs('admin.bookings.offline.*')?'active':'' }}"><i class="nav-icon fas fa-list-alt"></i><p>Semua Booking</p></a></li>
            <li class="nav-item"><a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*')?'active':'' }}"><i class="nav-icon fas fa-money-check-alt"></i><p>Pembayaran</p></a></li>
            <li class="nav-item"><a href="{{ route('admin.tickets.index') }}" class="nav-link {{ request()->routeIs('admin.tickets.*')?'active':'' }}"><i class="nav-icon fas fa-ticket-alt"></i><p>Tiket Pendakian</p></a></li>
            <li class="nav-item"><a href="{{ route('admin.checkin.index') }}" class="nav-link {{ request()->routeIs('admin.checkin.*')?'active':'' }}"><i class="nav-icon fas fa-qrcode"></i><p>Check In Pendaki</p></a></li>
            <li class="nav-item"><a href="{{ route('admin.hiking.index') }}" class="nav-link {{ request()->routeIs('admin.hiking.index')?'active':'' }}"><i class="nav-icon fas fa-hiking"></i><p>Pendakian Aktif</p></a></li>
            <li class="nav-item"><a href="{{ route('admin.hiking.history') }}" class="nav-link {{ request()->routeIs('admin.hiking.history')?'active':'' }}"><i class="nav-icon fas fa-history"></i><p>Riwayat Pendakian</p></a></li>
            <li class="nav-header">LAPORAN</li>
            <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard')?'active':'' }}"><i class="nav-icon fas fa-chart-pie"></i><p>Dashboard Monitoring</p></a></li>
            <li class="nav-item"><a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*')?'active':'' }}"><i class="nav-icon fas fa-file-alt"></i><p>Laporan Pendakian</p></a></li>
            <li class="nav-header">MASTER DATA</li>
            @php($menus=[['users','users','fa-users','User'],['jalur','jalur.*','fa-route','Jalur Pendakian'],['berita','berita.*','fa-newspaper','Berita'],['galeri','galeri.*','fa-images','Galeri'],['pengumuman','pengumuman.*','fa-bullhorn','Pengumuman'],['syarat','syarat.*','fa-clipboard-check','Syarat Pendakian'],['denda','denda.*','fa-money-bill-wave','Denda'],['kontak','kontak.*','fa-envelope','Pesan Kontak']])
            @foreach($menus as [$route,$pattern,$icon,$label])<li class="nav-item"><a href="{{ route('admin.'.$route.'.index') }}" class="nav-link {{ request()->routeIs('admin.'.$pattern)?'active':'' }}"><i class="nav-icon fas {{ $icon }}"></i><p>{{ $label }}</p></a></li>@endforeach
            <li class="nav-header">SISTEM</li><li class="nav-item"><a href="{{ route('admin.settings.edit') }}" class="nav-link {{ request()->routeIs('admin.settings.*')?'active':'' }}"><i class="nav-icon fas fa-cogs"></i><p>Setting Sistem</p></a></li>
        </ul></nav>
    </div>
</aside>
