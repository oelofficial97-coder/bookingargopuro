<x-app-layout title="Buat Booking — Argopuro Adventure">
    <section class="booking-page booking-experience">
        <div class="booking-heading booking-heading--premium">
            <div><span class="eyebrow">Rencanakan Pendakianmu</span><h1>Rencanakan<br><em>Pendakianmu.</em></h1><p>Lengkapi data perjalanan sebelum menuju Argopuro.</p></div>
            <a class="back-link" href="{{ route('user.booking.index') }}"><i class="fas fa-arrow-left"></i> Booking Saya</a>
        </div>

        <div class="booking-stepper" aria-label="Tahapan booking"><span class="is-active"><b>01</b> Pilih Jalur</span><i></i><span><b>02</b> Tanggal Pendakian</span><i></i><span><b>03</b> Data Pendaki</span><i></i><span><b>04</b> Konfirmasi</span></div>

        @if($errors->any())<div class="booking-alert"><strong>Periksa kembali data:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <form method="POST" action="{{ route('user.booking.store') }}" class="booking-form booking-form--premium">@csrf
            <div class="form-main booking-glass-panel">
                <div class="booking-section-heading"><span>01</span><div><small>PILIH JALUR</small><h2>Jalur pendakian Anda</h2><p>Pilih rute yang sesuai dengan ritme perjalanan Anda.</p></div></div>
                <div class="trail-grid">
                    @foreach($jalur as $item)
                        <label class="trail-option"><input type="radio" name="jalur_id" value="{{ $item->id }}" data-price="{{ (int) $item->harga }}" data-name="{{ $item->nama_jalur }}" @checked(old('jalur_id') == $item->id) required><span class="trail-card"><span class="trail-image">@if($item->foto)<img src="{{ Storage::url($item->foto) }}" alt="{{ $item->nama_jalur }}">@else<span><i class="fas fa-mountain"></i></span>@endif<span class="trail-image__shade"></span><em class="trail-select-label"><i class="fas fa-check"></i> Dipilih</em></span><span class="trail-body"><span class="trail-body__top"><b>{{ $item->nama_jalur }}</b><small><i class="fas fa-map-marker-alt"></i> {{ $item->lokasi }}</small></span><span class="trail-specs"><em><i class="far fa-clock"></i> {{ $item->estimasi_waktu }}</em><em><i class="fas fa-users"></i> Kuota {{ $item->kuota }}</em></span><strong>Rp {{ number_format($item->harga, 0, ',', '.') }} <small>/ orang</small></strong><span class="trail-action">Pilih Jalur <i class="fas fa-arrow-right"></i></span></span></span></label>
                    @endforeach
                </div>

                <div class="booking-section-heading booking-section-heading--detail"><span>02</span><div><small>DATA PENDAKIAN</small><h2>Atur jadwal perjalanan</h2><p>Pastikan tanggal dan jumlah pendaki telah sesuai.</p></div></div>
                <div class="booking-inputs booking-inputs--premium"><label><span><i class="far fa-calendar-alt"></i> Tanggal naik</span><input id="tanggalNaik" type="date" name="tanggal_naik" min="{{ now()->toDateString() }}" value="{{ old('tanggal_naik') }}" required></label><label><span><i class="far fa-calendar-check"></i> Tanggal turun</span><input id="tanggalTurun" type="date" name="tanggal_turun" min="{{ now()->toDateString() }}" value="{{ old('tanggal_turun') }}" required></label><label><span><i class="fas fa-users"></i> Jumlah pendaki</span><input id="jumlahPendaki" type="number" name="jumlah_pendaki" min="1" max="100" value="{{ old('jumlah_pendaki', 1) }}" required></label></div>

                <div class="requirements booking-requirements"><div class="booking-section-heading"><span>03</span><div><small>KONFIRMASI DATA</small><h2>Persetujuan pendakian</h2></div></div><ol>@foreach($syarat as $item)<li><b>{{ $item->judul }}</b><span>{{ $item->deskripsi }}</span></li>@endforeach</ol><label class="agreement"><input type="checkbox" name="persetujuan_syarat" value="1" @checked(old('persetujuan_syarat')) required><span><b>Saya menyetujui syarat pendakian</b><small>Saya telah membaca seluruh ketentuan perjalanan Argopuro Adventure.</small></span><i class="fas fa-check"></i></label></div>
            </div>

            <aside class="booking-summary booking-summary--premium"><span class="eyebrow">Ringkasan Booking</span><div class="summary-route-icon"><i class="fas fa-mountain"></i></div><h3 id="summaryTrail">Pilih jalur</h3><p class="summary-route-subtitle">Rincian perjalanan akan diperbarui otomatis.</p><dl><div><dt><i class="far fa-calendar-alt"></i> Tanggal naik</dt><dd id="summaryStart">—</dd></div><div><dt><i class="far fa-calendar-check"></i> Tanggal turun</dt><dd id="summaryEnd">—</dd></div><div><dt><i class="fas fa-users"></i> Jumlah pendaki</dt><dd id="summaryPeople">1 orang</dd></div><div><dt>Harga/orang</dt><dd id="summaryPrice">Rp 0</dd></div><div class="summary-total"><dt>Total estimasi</dt><dd id="summaryTotal">Rp 0</dd></div></dl><button class="button full" type="submit">Buat Booking <i class="fas fa-arrow-right"></i></button><small><i class="fas fa-shield-alt"></i> Kuota akan diperiksa kembali saat booking diproses.</small></aside>
        </form>
    </section>
    <script>const money=n=>'Rp '+new Intl.NumberFormat('id-ID').format(n),formatDate=value=>value?new Intl.DateTimeFormat('id-ID',{day:'2-digit',month:'short',year:'numeric'}).format(new Date(value+'T00:00:00')):'—',jumlahPendaki=document.getElementById('jumlahPendaki'),tanggalNaik=document.getElementById('tanggalNaik'),tanggalTurun=document.getElementById('tanggalTurun');function summary(){const t=document.querySelector('[name=jalur_id]:checked'),people=Number(jumlahPendaki.value||0),price=Number(t?.dataset.price||0);summaryTrail.textContent=t?.dataset.name||'Pilih jalur';summaryPrice.textContent=money(price);summaryPeople.textContent=people+' orang';summaryTotal.textContent=money(price*people);summaryStart.textContent=formatDate(tanggalNaik.value);summaryEnd.textContent=formatDate(tanggalTurun.value)}document.querySelectorAll('[name=jalur_id]').forEach(x=>x.addEventListener('change',summary));[jumlahPendaki,tanggalNaik,tanggalTurun].forEach(x=>x.addEventListener('input',summary));summary()</script>
</x-app-layout>
