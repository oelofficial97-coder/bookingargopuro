<x-app-layout title="Tiket Saya — Argopuro Adventure">
    <section class="booking-page ticket-page ticket-list-page">
        <div class="booking-heading ticket-heading">
            <div>
                <span class="eyebrow">Argopuro Digital Pass</span>
                <h1>Tiket Pendakian</h1>
                <p>Simpan pass digital Anda dan tunjukkan QR saat tiba di pos pendakian.</p>
            </div>
        </div>

        <div class="ticket-card-grid">
            @forelse ($tickets as $ticket)
                @php($ticketState = $ticket->status_checkout ? 'completed' : ($ticket->status_checkin ? 'hiking' : 'active'))
                <article class="digital-ticket-card">
                    <div class="digital-ticket-card__top">
                        <div class="ticket-branding">
                            <span class="ticket-branding__mark"><i class="fas fa-mountain"></i></span>
                            <span>ARGOPURO <small>ADVENTURE</small></span>
                        </div>
                        <span class="ticket-state ticket-state--{{ $ticketState }}">{{ $ticket->status_label }}</span>
                    </div>

                    <div class="digital-ticket-card__body">
                        <span class="ticket-label">NOMOR TIKET</span>
                        <h2>{{ $ticket->nomor_tiket }}</h2>
                        <p class="ticket-route"><i class="fas fa-route"></i>{{ $ticket->booking->jalur->nama_jalur }}</p>
                    </div>

                    <div class="digital-ticket-card__trip">
                        <div>
                            <span>NAIK</span>
                            <strong>{{ $ticket->booking->tanggal_naik->translatedFormat('d M Y') }}</strong>
                        </div>
                        <i class="fas fa-arrow-right"></i>
                        <div>
                            <span>TURUN</span>
                            <strong>{{ $ticket->booking->tanggal_turun->translatedFormat('d M Y') }}</strong>
                        </div>
                    </div>

                    <div class="digital-ticket-card__footer">
                        <span><small>BOOKING</small>{{ $ticket->booking->kode_booking }}</span>
                        <span><small>PENDAKI</small>{{ $ticket->booking->jumlah_pendaki }} orang</span>
                    </div>

                    <div class="ticket-actions">
                        <a class="ticket-action ticket-action--primary" href="{{ route('user.tickets.show', $ticket) }}"><i class="fas fa-qrcode"></i>Lihat Tiket</a>
                        <a class="ticket-action ticket-action--secondary" href="{{ route('user.tickets.pdf', $ticket) }}"><i class="fas fa-download"></i>Download PDF</a>
                    </div>
                </article>
            @empty
                <div class="ticket-empty-state">
                    <span class="ticket-empty-state__icon"><i class="fas fa-ticket-alt"></i></span>
                    <h2>Belum ada tiket aktif</h2>
                    <p>Tiket digital akan tersedia setelah pembayaran Anda diverifikasi dan tiket dibuat.</p>
                </div>
            @endforelse
        </div>

        {{ $tickets->links() }}
    </section>
</x-app-layout>
