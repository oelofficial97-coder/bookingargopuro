<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $ticket->nomor_tiket }}</title>
    <style>
        @page { margin: 24px 30px 34px; }
        * { box-sizing: border-box; }
        body { color: #26342a; font-family: DejaVu Sans, sans-serif; font-size: 10px; line-height: 1.45; }
        .pass-header { background: #627254; color: #fff; padding: 15px 17px; }
        .brand-table, .detail-table, .code-table, .member-table { border-collapse: collapse; width: 100%; }
        .logo { width: 42px; height: 42px; margin-right: 10px; object-fit: contain; vertical-align: middle; }
        .logo-fallback { background: #fff; color: #627254; display: inline-block; font-size: 20px; height: 36px; margin-right: 10px; padding-top: 3px; text-align: center; vertical-align: middle; width: 36px; }
        .brand-name { color: #fff; font-size: 16px; font-weight: bold; letter-spacing: .5px; }
        .brand-subtitle { color: #e7eedf; font-size: 7px; letter-spacing: 1.8px; }
        .ticket-type { color: #e7eedf; font-size: 8px; letter-spacing: 1.5px; text-align: right; }
        .ticket-number { color: #fff; font-size: 15px; font-weight: bold; text-align: right; }
        .route-strip { background: #76885b; color: #fff; padding: 8px 17px; }
        .route-strip td { color: #fff; }
        .route-label { color: #dce8d3; font-size: 7px; letter-spacing: 1.3px; }
        .route-name { font-size: 13px; font-weight: bold; }
        .ticket-status { background: #e3efcf; color: #40602f; font-weight: bold; padding: 4px 8px; text-align: center; }
        .code-table { background: #f7f9f5; border: 1px solid #d9e1d5; margin: 13px 0 16px; }
        .code-table td { padding: 10px; text-align: center; vertical-align: middle; }
        .code-table td:first-child { border-right: 1px dashed #c7d1c1; width: 38%; }
        .qr { height: 132px; width: 132px; }
        .barcode { height: 72px; max-width: 300px; width: 100%; }
        .code-caption { color: #617064; font-size: 8px; letter-spacing: .8px; margin-top: 4px; }
        .section-title { border-bottom: 1px solid #cad6c4; color: #627254; font-size: 10px; font-weight: bold; letter-spacing: 1px; margin: 14px 0 6px; padding-bottom: 4px; }
        .detail-table { border: 1px solid #e2e8de; }
        .detail-table td { border-bottom: 1px solid #e6ece3; padding: 6px 7px; vertical-align: top; }
        .detail-table tr:last-child td { border-bottom: 0; }
        .detail-table td:nth-child(odd) { color: #667368; font-size: 8px; font-weight: bold; width: 18%; }
        .detail-table td:nth-child(even) { width: 32%; }
        .member-table th { background: #627254; color: #fff; font-size: 8px; padding: 6px; text-align: left; }
        .member-table td { border: 1px solid #dce4d8; padding: 5px 6px; }
        .member-table tr:nth-child(even) td { background: #f8faf6; }
        .note { background: #f4f7f1; border-left: 3px solid #76885b; padding: 7px 8px; }
        .footer { bottom: 0; color: #627254; font-size: 8px; font-weight: bold; left: 0; position: fixed; right: 0; text-align: center; }
    </style>
</head>
<body>
    <div class="pass-header">
        <table class="brand-table">
            <tr>
                <td>
                    @if ($logoData)
                        <img class="logo" src="{{ $logoData }}" alt="Argopuro Adventure">
                    @else
                        <span class="logo-fallback">▲</span>
                    @endif
                    <span class="brand-name">ARGOPURO ADVENTURE</span><br>
                    <span class="brand-subtitle">TIKET PENDAKIAN RESMI</span>
                </td>
                <td>
                    <div class="ticket-type">DIGITAL MOUNTAIN PASS</div>
                    <div class="ticket-number">{{ $ticket->nomor_tiket }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="route-strip">
        <table class="brand-table">
            <tr>
                <td><div class="route-label">JALUR PENDAKIAN</div><div class="route-name">{{ $ticket->booking->jalur->nama_jalur }}</div></td>
                <td style="text-align:right;"><span class="ticket-status">{{ $ticket->status_label }}</span></td>
            </tr>
        </table>
    </div>

    <table class="code-table">
        <tr>
            <td>
                <img class="qr" src="{{ $qrData }}" alt="QR Code">
                <div class="code-caption">SCAN UNTUK VALIDASI</div>
            </td>
            <td>
                <img class="barcode" src="{{ $barcodeData }}" alt="Barcode">
                <div class="code-caption">{{ $ticket->nomor_tiket }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">INFORMASI BOOKING</div>
    <table class="detail-table">
        <tr><td>Nomor Tiket</td><td>{{ $ticket->nomor_tiket }}</td><td>Kode Booking</td><td>{{ $ticket->booking->kode_booking }}</td></tr>
        <tr><td>Ketua Pendaki</td><td>{{ $ticket->booking->user->name }}</td><td>NIK Ketua</td><td>{{ $ticket->booking->user->nik ?: '—' }}</td></tr>
        <tr><td>Jalur Pendakian</td><td>{{ $ticket->booking->jalur->nama_jalur }}</td><td>Jumlah Pendaki</td><td>{{ $ticket->booking->jumlah_pendaki }} orang</td></tr>
        <tr><td>Tanggal Booking</td><td>{{ $ticket->booking->tanggal_booking->format('d/m/Y') }}</td><td>Tanggal Naik</td><td>{{ $ticket->booking->tanggal_naik->format('d/m/Y') }}</td></tr>
        <tr><td>Tanggal Turun</td><td>{{ $ticket->booking->tanggal_turun->format('d/m/Y') }}</td><td>Status Tiket</td><td>{{ $ticket->status_label }}</td></tr>
        <tr><td>Status Booking</td><td>{{ str($ticket->booking->status_booking->value)->replace('_', ' ')->title() }}</td><td>Status Pembayaran</td><td>{{ $ticket->booking->pembayaran?->status_pembayaran ? str($ticket->booking->pembayaran->status_pembayaran)->title() : ($ticket->booking->booking_type === 'offline' ? 'Lunas (Offline)' : '—') }}</td></tr>
    </table>

    <div class="section-title">DAFTAR SELURUH ANGGOTA</div>
    <table class="member-table">
        <thead><tr><th style="width:5%">No</th><th>Nama</th><th>NIK</th><th>Telepon</th><th>Kontak Darurat</th></tr></thead>
        <tbody>
            <tr><td>1</td><td>{{ $ticket->booking->user->name }} (Ketua)</td><td>{{ $ticket->booking->user->nik ?: '—' }}</td><td>{{ $ticket->booking->user->phone ?: '—' }}</td><td>—</td></tr>
            @foreach ($ticket->booking->anggota as $member)
                @if (! ($member->nik && $member->nik === $ticket->booking->user->nik))
                    <tr><td>{{ $loop->iteration + 1 }}</td><td>{{ $member->nama }}</td><td>{{ $member->nik }}</td><td>{{ $member->nomor_hp }}</td><td>{{ $member->kontak_darurat }}</td></tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="section-title">CATATAN & KONTAK</div>
    <table class="detail-table">
        <tr><td>Catatan Admin</td><td colspan="3"><div class="note">{{ $ticket->booking->admin_note ?: 'Tidak ada catatan.' }}</div></td></tr>
        <tr><td>Kontak Darurat Pos</td><td colspan="3"><strong>{{ $emergencyContact }}</strong></td></tr>
    </table>

    <div class="footer">Wajib menunjukkan tiket ini kepada petugas saat check-in pendakian.</div>
</body>
</html>
