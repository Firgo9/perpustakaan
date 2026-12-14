<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital — Sistem Peminjaman &amp; Membership</title>
    <style>
        :root {
            --bg-page: #f4f6f8;
            --bg-surface: #ffffff;
            --bg-soft: #eef2f5;
            --bg-dark: #253848;
            --text-main: #1b2631;
            --text-muted: #5c6b79;
            --accent-blue: #1e638e;
            --accent-blue-hover: #164c6e;
            --accent-green: #1e8e5a;
            --border-light: #e3e8ee;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --container: 1100px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
        }

        .container {
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Navbar */
        header {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-light);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .nav-wrap {
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 700;
            font-size: 1.05rem;
        }

        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--accent-blue);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.92rem;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: var(--text-main);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .btn-primary {
            background: var(--accent-blue);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--accent-blue-hover);
        }

        .btn-secondary {
            background: var(--bg-surface);
            color: var(--text-main);
            border-color: var(--border-light);
        }

        .btn-secondary:hover {
            background: var(--bg-soft);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-main);
        }

        .btn-ghost:hover {
            background: var(--bg-soft);
        }

        /* Hero */
        .hero {
            padding: 56px 0 64px;
            background: linear-gradient(180deg, #eef3f7 0%, #f6f8fa 100%);
            border-bottom: 1px solid var(--border-light);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.95fr;
            gap: 40px;
            align-items: center;
        }

        .eyebrow {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--accent-blue);
            margin-bottom: 10px;
        }

        .hero h1 {
            font-size: clamp(2rem, 4vw, 2.85rem);
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 16px;
        }

        .hero p.lead {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 24px;
            max-width: 520px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .hero-checks {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .hero-visual-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: 0 12px 30px rgba(27, 38, 49, 0.06);
        }

        .visual-banner {
            background: linear-gradient(115deg, #273c4e 0%, #37556e 65%, var(--accent-green) 65%, var(--accent-green) 100%);
            border-radius: var(--radius-md);
            padding: 24px;
            color: #fff;
            min-height: 195px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .visual-tag {
            display: inline-block;
            background: rgba(255, 255, 255, 0.16);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            width: fit-content;
        }

        .visual-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-top: 12px;
            max-width: 240px;
        }

        .visual-box {
            background: #fff;
            color: var(--text-main);
            border-radius: var(--radius-sm);
            padding: 12px 14px;
            font-size: 0.88rem;
            font-weight: 600;
            margin-top: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Sections */
        section.block {
            padding: 72px 0;
        }

        section.block.alt-bg {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-light);
            border-bottom: 1px solid var(--border-light);
        }

        .section-head {
            text-align: center;
            max-width: 620px;
            margin: 0 auto 44px;
        }

        .section-head h2 {
            font-size: clamp(1.55rem, 2.8vw, 2.1rem);
            line-height: 1.25;
            margin-bottom: 10px;
        }

        .section-head p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* 3-Column Cards */
        .cards-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            padding: 24px;
        }

        .icon-box {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: var(--bg-soft);
            color: var(--accent-blue);
            display: grid;
            place-items: center;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .card h3 {
            font-size: 1.02rem;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* 3 Steps */
        .steps-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--accent-green);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.85rem;
            display: grid;
            place-items: center;
            margin-bottom: 12px;
        }

        .step h3 {
            font-size: 1rem;
            margin-bottom: 6px;
        }

        .step p {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* Split Section + Quote */
        .split-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 32px;
            align-items: start;
        }

        .split-left h2 {
            font-size: clamp(1.5rem, 2.6vw, 2rem);
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .split-left > p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .feature-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .feature-row {
            background: var(--bg-surface);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-sm);
            padding: 13px 16px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .quote-card {
            background: var(--bg-dark);
            color: #fff;
            border-radius: var(--radius-md);
            padding: 28px;
            border-left: 5px solid var(--accent-green);
        }

        .quote-label {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #4ade80;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .quote-card blockquote {
            font-size: 0.98rem;
            line-height: 1.65;
            margin-bottom: 14px;
            color: #eef2f5;
        }

        .quote-author {
            font-size: 0.85rem;
            color: #b8c7d4;
        }

        /* Footer */
        footer {
            background: var(--bg-surface);
            border-top: 1px solid var(--border-light);
            padding: 24px 0;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .footer-wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        @media (max-width: 860px) {
            .hero-grid,
            .cards-3,
            .steps-3,
            .split-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container nav-wrap">
        <a href="#" class="brand">
            <span class="brand-badge">PD</span>
            <span>Perpustakaan Digital</span>
        </a>

        <nav>
            <ul class="nav-links">
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#cara-kerja">Cara pinjam</a></li>
                <li><a href="#membership">Membership</a></li>
            </ul>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('books.index') }}" class="btn btn-ghost">Data Buku</a>
            <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
        </div>
    </div>
</header>

<main>
    <!-- Hero -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">Perpustakaan Sekolah • Peminjaman Online</div>
                <h1>Pinjam buku terasa lebih mudah dan pasti.</h1>
                <p class="lead">
                    Cek ketersediaan stok buku, ajukan peminjaman langsung dari akun siswa, dan nikmati akses koleksi eksklusif melalui fitur membership.
                </p>
                <div class="hero-buttons">
                    <a href="{{ route('login') }}" class="btn btn-primary">Mulai Pinjam Buku</a>
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">Lihat Data Buku</a>
                </div>
                <div class="hero-checks">
                    <span>✓ Stok buku terpantau</span>
                    <span>✓ Riwayat peminjaman jelas</span>
                    <span>✓ Gratis 1 bulan membership</span>
                </div>
            </div>

            <div class="hero-visual-card">
                <div class="visual-banner">
                    <div>
                        <span class="visual-tag">Katalog &amp; Sirkulasi</span>
                        <div class="visual-title">Akses Buku Reguler &amp; Koleksi Membership</div>
                    </div>
                    <div class="visual-box">
                        <span>Status Peminjaman</span>
                        <span>● Terdata Otomatis</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3-Column Services -->
    <section id="layanan" class="block">
        <div class="container">
            <div class="section-head">
                <div class="eyebrow">Layanan Perpustakaan</div>
                <h2>Yang bisa Anda lakukan sebelum ke perpustakaan.</h2>
                <p>
                    Informasi koleksi dan status peminjaman dibuat ringkas supaya siswa, petugas, dan admin bekerja dari data yang sama.
                </p>
            </div>

            <div class="cards-3">
                <article class="card">
                    <div class="icon-box">01</div>
                    <h3>Katalog &amp; Stok Buku</h3>
                    <p>Lihat daftar judul buku, penulis, kategori, serta jumlah eksemplar yang sedang tersedia untuk dipinjam.</p>
                </article>

                <article class="card">
                    <div class="icon-box">02</div>
                    <h3>Peminjaman Mandiri</h3>
                    <p>Siswa dapat mengajukan peminjaman secara online tanpa perlu antre lama di meja layanan.</p>
                </article>

                <article class="card">
                    <div class="icon-box">03</div>
                    <h3>Membership Siswa</h3>
                    <p>Aktifkan bulan pertama gratis atau perpanjang Rp20.000/bulan untuk membuka akses buku khusus membership.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- 3 Steps -->
    <section id="cara-kerja" class="block alt-bg">
        <div class="container">
            <div class="section-head">
                <div class="eyebrow">Cara Pinjam</div>
                <h2>Tiga langkah menuju peminjaman yang tercatat.</h2>
            </div>

            <div class="steps-3">
                <div class="step">
                    <div class="step-num">1</div>
                    <h3>Masuk dengan akun siswa</h3>
                    <p>Gunakan akun yang sudah terdaftar untuk melihat katalog buku dan status membership Anda.</p>
                </div>

                <div class="step">
                    <div class="step-num">2</div>
                    <h3>Pilih buku yang tersedia</h3>
                    <p>Ajukan peminjaman pada buku dengan stok tersedia (atau buku khusus bila membership aktif).</p>
                </div>

                <div class="step">
                    <div class="step-num">3</div>
                    <h3>Pantau status pengembalian</h3>
                    <p>Petugas memverifikasi transaksi dan memperbarui status saat buku sudah dikembalikan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Split Info + Testimonial -->
    <section id="membership" class="block">
        <div class="container split-grid">
            <div class="split-left">
                <div class="eyebrow">Transparansi Data Perpustakaan</div>
                <h2>Sirkulasi buku berdasarkan catatan, bukan tebakan.</h2>
                <p>
                    Setiap transaksi peminjaman, pengembalian, stok buku, dan konfirmasi pembayaran membership tersimpan rapi dalam satu sistem terpadu.
                </p>

                <div class="feature-stack">
                    <div class="feature-row">Stok buku berkurang dan bertambah otomatis saat dipinjam atau dikembalikan</div>
                    <div class="feature-row">Buku berlabel membership terlindungi khusus untuk anggota aktif</div>
                    <div class="feature-row">Riwayat pembayaran membership terverifikasi langsung oleh admin</div>
                </div>
            </div>

            <aside class="quote-card">
                <div class="quote-label">Pengalaman Siswa</div>
                <blockquote>
                    “Sekarang sebelum ke perpustakaan saya bisa cek dulu bukunya masih ada atau tidak, dan masa aktif membership juga langsung terlihat di dashboard.”
                </blockquote>
                <div class="quote-author">— Nadia, Siswa Anggota Perpustakaan</div>
            </aside>
        </div>
    </section>
</main>

<footer>
    <div class="container footer-wrap">
        <span>Perpustakaan Digital — Sistem Informasi Peminjaman &amp; Membership</span>
        <span>Jam layanan: Senin–Sabtu, 07.30–16.00 WIB</span>
    </div>
</footer>

</body>
</html>