<x-app-layout title="Argopuro Adventure — Explore Nature Responsibly">
    <section class="landing-hero">
        <div class="landing-hero__image" aria-hidden="true"></div>
        <div class="landing-hero__overlay" aria-hidden="true"></div>
        <div class="landing-hero__mountains" aria-hidden="true"></div>

        <div class="landing-hero__content">
            <span class="landing-kicker"><i></i> The Argopuro Traverse</span>
            <h1>Temukan ritme<br>alam yang <em>sesungguhnya.</em></h1>
            <p>Rencanakan pendakian Argopuro dengan informasi jalur, kuota, dan tiket digital yang tertata dalam satu perjalanan yang tenang.</p>
            <div class="landing-hero__actions">
                <a class="landing-button landing-button--primary" href="{{ route('register') }}">Booking Sekarang <span>→</span></a>
                <a class="landing-button landing-button--ghost" href="#jalur">Lihat Jalur</a>
            </div>
            <div class="landing-trust"><span><b>3.088</b> MDPL</span><span><b>4–6</b> hari perjalanan</span><span><b>100%</b> tiket digital</span></div>
        </div>

        <aside class="landing-hero__insight">
            <div class="landing-insight__head"><span>ARGOPURO</span><i>01</i></div>
            <div class="landing-insight__line"></div>
            <dl>
                <div><dt>Lintasan ikonik</dt><dd>Baderan — Bremi</dd></div>
                <div><dt>Karakter medan</dt><dd>Hutan, savana, punggungan</dd></div>
                <div><dt>Waktu terbaik</dt><dd>Mei — Oktober</dd></div>
            </dl>
            <a href="#tentang">Rencanakan perjalanan <span>↘</span></a>
        </aside>

        <a class="landing-scroll" href="#tentang"><span>Scroll to explore</span><i></i></a>
    </section>

    <section class="landing-intro" id="tentang">
        <div class="landing-section-label">01 <span>Tentang perjalanan</span></div>
        <div>
            <p class="landing-overline">A mountain worth moving slowly through</p>
            <h2>Bukan sekadar sampai puncak.<br><em>Ini tentang cara Anda menjalaninya.</em></h2>
        </div>
        <p class="landing-intro__copy">Argopuro adalah perjalanan panjang yang meminta persiapan matang. Kami menyederhanakan proses booking agar Anda bisa memberi lebih banyak perhatian pada alam, tim, dan keselamatan.</p>
    </section>

    <section class="landing-routes" id="jalur">
        <div class="landing-routes__heading"><div><p class="landing-overline">Choose your passage</p><h2>Jalur yang dirancang<br>untuk perjalanan bermakna.</h2></div><a class="landing-text-link" href="{{ route('register') }}">Mulai booking <span>→</span></a></div>
        <div class="landing-route-grid">
            <article class="landing-route landing-route--baderan"><div class="landing-route__shade"></div><div class="landing-route__top"><span>WEST GATE</span><span>01</span></div><div class="landing-route__bottom"><h3>Baderan</h3><p>Jejak barat dengan ritme hutan dan savana yang luas.</p><span>Eksplorasi jalur <b>→</b></span></div></article>
            <article class="landing-route landing-route--bremi"><div class="landing-route__shade"></div><div class="landing-route__top"><span>EAST GATE</span><span>02</span></div><div class="landing-route__bottom"><h3>Bremi</h3><p>Perjalanan timur yang tenang, hijau, dan berlapis kontur.</p><span>Eksplorasi jalur <b>→</b></span></div></article>
        </div>
    </section>

    <section class="landing-benefits">
        <div class="landing-benefits__title"><p class="landing-overline">Everything in order</p><h2>Ruang untuk fokus<br>pada perjalanan.</h2></div>
        <div class="landing-benefits__list"><article><span>01</span><div><h3>Informasi yang jernih</h3><p>Jalur, kuota, dan jadwal pendakian selalu tersedia dalam satu tampilan.</p></div></article><article><span>02</span><div><h3>Booking yang terarah</h3><p>Alur data pendaki dan pembayaran dibuat ringkas tanpa menghilangkan detail penting.</p></div></article><article><span>03</span><div><h3>Tiket untuk perjalanan</h3><p>QR ticket dan status pendakian membantu proses check-in di basecamp tetap nyaman.</p></div></article></div>
    </section>

    <section class="landing-guide" id="syarat"><div class="landing-guide__art" aria-hidden="true"><span></span><span></span><span></span></div><div class="landing-guide__content"><p class="landing-overline">Before you go</p><h2>Mulai perjalanan dengan<br>persiapan yang baik.</h2><p>Daftarkan akun Anda, pilih jalur, dan siapkan identitas setiap anggota. Sisanya kami bantu tetap rapi dari booking sampai check-in.</p><a class="landing-button landing-button--primary" href="{{ route('register') }}">Buat akun pendaki <span>→</span></a></div></section>

    <footer class="landing-footer"><div class="landing-footer__brand"><span>ARGOPURO</span><small>ADVENTURE</small><p>Perjalanan terarah untuk pendakian yang lebih tenang dan bertanggung jawab.</p></div><div><b>Navigasi</b><a href="#tentang">Tentang</a><a href="#jalur">Jalur</a><a href="#syarat">Persiapan</a></div><div><b>Kontak</b><span>Basecamp Argopuro</span><a href="tel:081234567890">0812 3456 7890</a><a href="mailto:info@argopuro.com">info@argopuro.com</a></div><div><b>Terhubung</b><span class="landing-footer__social"><a href="#">Ig</a><a href="#">Fb</a><a href="#">Yt</a></span><small>© {{ date('Y') }} Argopuro Adventure</small></div></footer>
</x-app-layout>
