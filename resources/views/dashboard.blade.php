<x-app-layout title="Dashboard — Argopuro Adventure">
    @php
        $user = auth()->user();
        $ticket = \App\Models\Tiket::query()->whereHas('booking', fn ($query) => $query->where('user_id', $user->id))->with('booking.jalur')->latest()->first();
        $ticketBooking = $ticket?->booking;
        $bookingStatus = $latestBooking?->status_booking?->value;
        $paymentStatus = $latestPayment?->status_pembayaran;
    @endphp

    <section class="user-dashboard">
        <div class="dashboard-hero">
            <div class="dashboard-hero__copy">
                <span class="dashboard-kicker"><i></i> Area Pendaki</span>
                <h1>Selamat datang, <em>{{ str($user->name)->before(' ') }}.</em></h1>
                <p>Siap menjelajah Argopuro? Kelola perjalanan, pembayaran, dan tiket digital Anda dari satu tempat.</p>
            </div>
            <div class="dashboard-identity">
                <span class="dashboard-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                <span><b>{{ $user->name }}</b><small><i></i> Akun {{ $user->isActive() ? 'aktif' : 'terdaftar' }}</small></span>
            </div>
            @if($latestBooking)
                <div class="dashboard-hero__trip"><i class="fas fa-mountain"></i><span><small>PERJALANAN TERAKHIR</small><b>{{ $latestBooking->jalur->nama_jalur }}</b><em>{{ $latestBooking->tanggal_naik->translatedFormat('d M Y') }}</em></span></div>
            @endif
        </div>

        <div class="dashboard-layout">
            <aside class="dashboard-profile glass-card">
                <div class="dashboard-profile__head"><span class="dashboard-avatar dashboard-avatar--large"><i class="far fa-user"></i></span><span><small>PROFIL PENDAKI</small><h2>{{ $user->name }}</h2></span></div>
                <dl>
                    <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                    <div><dt>Nomor telepon</dt><dd>{{ $user->phone ?: 'Belum ditambahkan' }}</dd></div>
                    <div><dt>Member sejak</dt><dd>{{ $user->created_at?->translatedFormat('M Y') ?: 'Argopuro Adventure' }}</dd></div>
                    <div><dt>Status akun</dt><dd><span class="status-pill status-pill--active">{{ $user->isActive() ? 'Aktif' : 'Terdaftar' }}</span></dd></div>
                </dl>
                <a class="dashboard-text-action" href="{{ route('dashboard') }}"><i class="far fa-user"></i> Lihat Profil <span>→</span></a>
            </aside>

            <div class="dashboard-main">
                @if($latestBooking)
                    <article class="dashboard-trip-card glass-card">
                        <div class="dashboard-card-top"><span class="dashboard-card-label">PERJALANAN TERBARU</span><span class="status-pill status-pill--{{ $bookingStatus }}">{{ str($bookingStatus)->replace('_', ' ')->title() }}</span></div>
                        <div class="dashboard-trip-card__title"><span class="trip-compass"><i class="fas fa-mountain"></i></span><div><h2>{{ $latestBooking->jalur->nama_jalur }}</h2><p>{{ $latestBooking->kode_booking }}</p></div></div>
                        <div class="trip-details"><span><i class="far fa-calendar-alt"></i><small>Tanggal naik</small><b>{{ $latestBooking->tanggal_naik->translatedFormat('d M Y') }}</b></span><span><i class="far fa-calendar-check"></i><small>Tanggal turun</small><b>{{ $latestBooking->tanggal_turun->translatedFormat('d M Y') }}</b></span><span><i class="fas fa-users"></i><small>Pendaki</small><b>{{ $latestBooking->jumlah_pendaki }} orang</b></span></div>
                        <div class="dashboard-trip-card__foot"><span><i class="fas fa-circle"></i> {{ $ticket && !$ticket->status_checkout ? 'Tiket aktif tersedia' : 'Status perjalanan diperbarui' }}</span><a class="booking-detail-button" href="{{ route('user.booking.show', $latestBooking) }}">Detail Booking <i class="fas fa-arrow-right"></i></a></div>
                    </article>

                    <div class="dashboard-secondary-grid">
                        <article class="dashboard-payment-card glass-card">
                            <div class="dashboard-card-top"><span class="dashboard-card-label">PEMBAYARAN</span><i class="far fa-credit-card"></i></div>
                            @if($latestPayment)
                                <strong>Rp{{ number_format($latestPayment->nominal, 0, ',', '.') }}</strong>
                                <p>{{ str($latestPayment->metode_pembayaran ?? 'Pembayaran')->replace('_', ' ')->title() }}</p>
                                <span class="status-pill status-pill--payment-{{ $paymentStatus }}">{{ str($paymentStatus)->replace('_', ' ')->title() }}</span>
                            @else
                                <strong>Belum ada pembayaran</strong><p>Lengkapi pembayaran booking Anda untuk melanjutkan.</p>
                            @endif
                            <a class="dashboard-inline-link" href="{{ $latestBooking->status_booking->value === 'approved' ? route('user.payment.create', ['booking' => $latestBooking]) : route('user.payment.index') }}">{{ $latestBooking->status_booking->value === 'approved' ? 'Bayar Sekarang' : 'Lihat Pembayaran' }} <span>→</span></a>
                        </article>

                        <article class="dashboard-ticket-card glass-card">
                            <div class="dashboard-card-top"><span class="dashboard-card-label">TIKET DIGITAL</span><i class="fas fa-ticket-alt"></i></div>
                            @if($ticket)
                                <div class="ticket-preview"><div class="ticket-preview__qr">@if($ticket->qr_code)<img src="{{ Storage::url($ticket->qr_code) }}" alt="QR {{ $ticket->nomor_tiket }}">@else<i class="fas fa-qrcode"></i>@endif</div><div><small>NOMOR TIKET</small><b>{{ $ticket->nomor_tiket }}</b><span>{{ $ticketBooking->kode_booking }}</span><em class="status-pill status-pill--active">{{ $ticket->status_label }}</em></div></div>
                                <div class="ticket-preview__meta">{{ $ticketBooking->jalur->nama_jalur }} · {{ $ticketBooking->tanggal_naik->translatedFormat('d M Y') }}</div>
                                <div class="ticket-preview__actions"><a href="{{ route('user.tickets.show', $ticket) }}">Lihat Tiket</a><a href="{{ route('user.tickets.pdf', $ticket) }}" aria-label="Unduh PDF tiket"><i class="fas fa-download"></i></a></div>
                            @else
                                <div class="ticket-empty"><i class="fas fa-ticket-alt"></i><p>Tiket tersedia setelah pembayaran terverifikasi.</p></div><a class="dashboard-inline-link" href="{{ route('user.tickets.index') }}">Tiket Saya <span>→</span></a>
                            @endif
                        </article>
                    </div>

                    @if($ticket && $ticket->status_checkin)
                        <article class="dashboard-hiking-card {{ $ticket->status_checkout ? 'is-complete' : '' }}">
                            <span class="hiking-indicator"></span><div><small>{{ $ticket->status_checkout ? 'PENDAKIAN SELESAI' : 'SEDANG MENDAKI' }}</small><h3>{{ $ticketBooking->jalur->nama_jalur }}</h3><p>{{ $ticket->status_checkout ? 'Check-out ' . $ticket->checkout_at?->translatedFormat('d M Y, H:i') : 'Check-in ' . $ticket->checkin_at?->translatedFormat('d M Y, H:i') . ' · Estimasi turun ' . $ticketBooking->tanggal_turun->translatedFormat('d M Y') }}</p></div><a class="hiking-detail-link" href="{{ route('user.tickets.show', $ticket) }}">Detail <i class="fas fa-arrow-right"></i></a><i class="fas {{ $ticket->status_checkout ? 'fa-flag-checkered' : 'fa-hiking' }}"></i>
                        </article>
                    @else
                        <article class="dashboard-hiking-empty glass-card"><span class="hiking-empty__icon"><i class="fas fa-hiking"></i></span><div><small>STATUS PENDAKIAN</small><h3>Belum check-in pendakian</h3><p>{{ $ticket ? 'Tiket aktif Anda sudah siap. Tunjukkan saat check-in di pos pendakian.' : 'Aktivitas pendakian akan tampil di sini setelah tiket dibuat dan check-in oleh petugas.' }}</p></div>@if($ticket)<a class="hiking-empty__ticket" href="{{ route('user.tickets.show', $ticket) }}">Lihat Tiket <i class="fas fa-arrow-right"></i></a>@endif<span class="hiking-empty__trail"><i></i><i></i><i></i></span></article>
                    @endif
                @else
                    <article class="dashboard-empty glass-card"><div class="dashboard-empty__art"><i class="fas fa-mountain"></i><span></span><span></span></div><div><span class="dashboard-card-label">PERJALANAN ANDA</span><h2>Belum ada perjalanan</h2><p>Mulai rencanakan pendakian Argopuro dan nikmati pengalaman booking yang lebih terarah.</p><a class="button" href="{{ route('user.booking.create') }}">Mulai Booking <i class="fas fa-arrow-right"></i></a></div></article>
                @endif

                <section class="dashboard-quick-actions"><div class="dashboard-section-heading"><span class="dashboard-card-label">AKSES CEPAT</span><h2>Siapkan perjalanan Anda</h2></div><div class="quick-action-grid"><a href="{{ route('user.booking.create') }}"><i class="fas fa-plus"></i><span><b>Booking Baru</b><small>Rencanakan pendakian</small></span><em>→</em></a><a href="{{ route('user.booking.index') }}"><i class="fas fa-clipboard-list"></i><span><b>Booking Saya</b><small>Lihat perjalanan Anda</small></span><em>→</em></a><a href="{{ route('user.tickets.index') }}"><i class="fas fa-ticket-alt"></i><span><b>Tiket Saya</b><small>Akses tiket digital</small></span><em>→</em></a><a href="{{ route('user.payment.index') }}"><i class="far fa-credit-card"></i><span><b>Pembayaran</b><small>Periksa transaksi</small></span><em>→</em></a></div></section>
            </div>
        </div>
    </section>
</x-app-layout>
