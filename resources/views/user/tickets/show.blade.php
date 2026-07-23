<x-app-layout title="{{ $ticket->nomor_tiket }} — Argopuro Adventure">
    @php($ticketState = $ticket->status_checkout ? 'completed' : ($ticket->status_checkin ? 'hiking' : 'active'))
    <section class="booking-page ticket-page ticket-detail-page">
        <div class="booking-heading ticket-heading">
            <div>
                <span class="eyebrow">Digital Hiking Pass</span>
                <h1>Tiket Pendakian Anda</h1>
                <p>Pastikan QR ini siap ditunjukkan kepada petugas saat check-in.</p>
            </div>
            <a class="ticket-download-button" href="{{ route('user.tickets.pdf', $ticket) }}"><i class="fas fa-download"></i>Download PDF</a>
        </div>

        <article class="digital-ticket-pass">
            <div class="digital-ticket-pass__hero">
                <div class="ticket-branding ticket-branding--light">
                    <span class="ticket-branding__mark"><i class="fas fa-mountain"></i></span>
                    <span>ARGOPURO <small>ADVENTURE</small></span>
                </div>
                <span class="ticket-state ticket-state--{{ $ticketState }}">{{ $ticket->status_label }}</span>
                <span class="ticket-label">DIGITAL HIKING PASS &middot; NOMOR TIKET</span>
                <h2>{{ $ticket->nomor_tiket }}</h2>
                <p><i class="fas fa-map-marker-alt"></i>{{ $ticket->booking->jalur->nama_jalur }}</p>
            </div>

            <div class="digital-ticket-pass__scan">
                <div class="ticket-qr-wrap">
                    <img src="{{ Storage::url($ticket->qr_code) }}" alt="QR Code {{ $ticket->nomor_tiket }}" class="ticket-qr">
                </div>
                <h3>Siap untuk divalidasi</h3>
                <p>Scan QR ini saat check-in di pos pendakian.</p>
                <div class="ticket-barcode-wrap">
                    <img src="{{ Storage::url($ticket->barcode) }}" alt="Barcode {{ $ticket->nomor_tiket }}" class="ticket-barcode">
                </div>
            </div>

            <div class="digital-ticket-pass__details">
                <section class="ticket-detail-section">
                    <div class="ticket-detail-section__title"><i class="fas fa-user"></i><span>Data Pendaki</span></div>
                    <dl>
                        <div><dt>Nama Ketua</dt><dd>{{ $ticket->booking->user->name }}</dd></div>
                        <div><dt>NIK Ketua</dt><dd>{{ $ticket->booking->user->nik ?: '—' }}</dd></div>
                        <div><dt>Jumlah Pendaki</dt><dd>{{ $ticket->booking->jumlah_pendaki }} orang</dd></div>
                    </dl>
                </section>
                <section class="ticket-detail-section">
                    <div class="ticket-detail-section__title"><i class="fas fa-mountain"></i><span>Rencana Pendakian</span></div>
                    <dl>
                        <div><dt>Jalur</dt><dd>{{ $ticket->booking->jalur->nama_jalur }}</dd></div>
                        <div><dt>Tanggal Naik</dt><dd>{{ $ticket->booking->tanggal_naik->translatedFormat('d F Y') }}</dd></div>
                        <div><dt>Tanggal Turun</dt><dd>{{ $ticket->booking->tanggal_turun->translatedFormat('d F Y') }}</dd></div>
                    </dl>
                </section>
            </div>

            <div class="digital-ticket-pass__bottom">
                <span><i class="fas fa-shield-alt"></i>Tiket resmi Argopuro Adventure</span>
                <a href="{{ route('user.tickets.index') }}"><i class="fas fa-arrow-left"></i>Kembali ke Tiket Saya</a>
            </div>
        </article>
    </section>
</x-app-layout>
