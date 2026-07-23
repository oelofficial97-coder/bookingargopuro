@extends('admin.layouts.app')

@section('title', 'Detail Tiket')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.tickets.index') }}">Tiket</a></li>
    <li class="breadcrumb-item active">{{ $ticket->nomor_tiket }}</li>
@endsection

@section('content')
    @php($ticketState = $ticket->status_checkout ? 'completed' : ($ticket->status_checkin ? 'hiking' : 'active'))
    <div class="admin-ticket-page">
        <div class="admin-ticket-page__intro">
            <span class="admin-page-kicker">ARGOPURO DIGITAL PASS</span>
            <h1>Detail Tiket Pendakian</h1>
            <p>Informasi validasi, perjalanan, dan status pendaki dalam satu tampilan.</p>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <article class="card admin-ticket-pass">
                    <div class="admin-ticket-pass__hero">
                        <div class="admin-ticket-brand"><i class="fas fa-mountain"></i><span>ARGOPURO <small>ADVENTURE</small></span></div>
                        <span class="admin-ticket-state admin-ticket-state--{{ $ticketState }}">{{ $ticket->status_label }}</span>
                        <span>TIKET PENDAKIAN RESMI</span>
                        <h2>{{ $ticket->nomor_tiket }}</h2>
                        <p><i class="fas fa-route"></i>{{ $ticket->booking->jalur->nama_jalur }}</p>
                    </div>

                    <div class="card-body admin-ticket-pass__body">
                        <div class="admin-ticket-codes">
                            <div class="admin-ticket-qr">
                                <img src="{{ Storage::url($ticket->qr_code) }}" alt="QR {{ $ticket->nomor_tiket }}">
                                <span>SCAN UNTUK VALIDASI</span>
                            </div>
                            <div class="admin-ticket-barcode">
                                <img src="{{ Storage::url($ticket->barcode) }}" alt="Barcode {{ $ticket->nomor_tiket }}">
                                <span>{{ $ticket->nomor_tiket }}</span>
                            </div>
                        </div>

                        <div class="admin-ticket-info-grid">
                            <section>
                                <h3><i class="fas fa-user"></i>Data Pendaki</h3>
                                <dl>
                                    <div><dt>Ketua</dt><dd>{{ $ticket->booking->user->name }}</dd></div>
                                    <div><dt>NIK</dt><dd>{{ $ticket->booking->user->nik ?: '—' }}</dd></div>
                                    <div><dt>Jumlah</dt><dd>{{ $ticket->booking->jumlah_pendaki }} orang</dd></div>
                                </dl>
                            </section>
                            <section>
                                <h3><i class="fas fa-mountain"></i>Pendakian</h3>
                                <dl>
                                    <div><dt>Jalur</dt><dd>{{ $ticket->booking->jalur->nama_jalur }}</dd></div>
                                    <div><dt>Tanggal naik</dt><dd>{{ $ticket->booking->tanggal_naik->format('d/m/Y') }}</dd></div>
                                    <div><dt>Tanggal turun</dt><dd>{{ $ticket->booking->tanggal_turun->format('d/m/Y') }}</dd></div>
                                </dl>
                            </section>
                        </div>
                    </div>
                    <div class="card-footer admin-ticket-pass__footer">
                        <a class="btn btn-light" href="{{ route('admin.tickets.index') }}"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
                        <a class="btn btn-danger" href="{{ route('admin.tickets.pdf', $ticket) }}"><i class="fas fa-download mr-1"></i>Download PDF</a>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <aside class="card admin-ticket-summary">
                    <div class="card-body">
                        <span class="admin-page-kicker">RINGKASAN VALIDASI</span>
                        <h3>Informasi Tiket</h3>
                        <dl>
                            <div><dt>Kode Booking</dt><dd>{{ $ticket->booking->kode_booking }}</dd></div>
                            <div><dt>Status Booking</dt><dd>{{ str($ticket->booking->status_booking->value)->replace('_', ' ')->title() }}</dd></div>
                            <div><dt>Status Pembayaran</dt><dd>{{ $ticket->booking->pembayaran?->status_pembayaran ? str($ticket->booking->pembayaran->status_pembayaran)->title() : ($ticket->booking->booking_type === 'offline' ? 'Lunas (Offline)' : '—') }}</dd></div>
                            <div><dt>Status Pendakian</dt><dd>{{ $ticket->status_label }}</dd></div>
                            <div><dt>Dibuat</dt><dd>{{ $ticket->created_at->format('d/m/Y H:i') }}</dd></div>
                        </dl>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
