
<?php
session_start();
include 'koneksi.php';

// Mengambil seluruh event dan jenis tiketnya
$sql = "SELECT
            e.id_event,
            e.nama_event,
            e.tanggal_event,
            t.id_tiket,
            t.nama_tiket,
            t.harga,
            t.kuota
        FROM `event` e
        LEFT JOIN tiket t ON e.id_event = t.id_event
        ORDER BY e.tanggal_event ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

$events = [];

while ($row = mysqli_fetch_assoc($result)) {
    $id = $row['id_event'];

    if (!isset($events[$id])) {
        $events[$id] = [
            'id' => $id,
            'nama' => $row['nama_event'],
            'tanggal' => $row['tanggal_event'],
            'tiket' => []
        ];
    }

    if ($row['id_tiket'] !== null) {
        $events[$id]['tiket'][] = [
            'nama' => $row['nama_tiket'],
            'harga' => $row['harga'],
            'kuota' => $row['kuota']
        ];
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function rupiah($value) {
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}

$totalEvent = count($events);
$totalTiket = 0;

foreach ($events as $event) {
    $totalTiket += count($event['tiket']);
}

$eventJson = json_encode(
    array_values($events),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TICKETIN | Discover Your Next Experience</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap');

:root {
    --bg: #080b16;
    --surface: #111729;
    --surface2: #171f35;
    --purple: #a78bfa;
    --blue: #648cff;
    --white: #f8f9ff;
    --muted: #969db4;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    background: var(--bg);
    color: var(--white);
    font-family: 'DM Sans', sans-serif;
    overflow-x: hidden;
}

button, input {
    font: inherit;
}

a {
    text-decoration: none;
    color: inherit;
}

::selection {
    background: #8064d8;
    color: white;
}

/* BACKGROUND */

.background-glow {
    position: fixed;
    width: 450px;
    height: 450px;
    border-radius: 50%;
    filter: blur(120px);
    opacity: .13;
    pointer-events: none;
    z-index: -1;
}

.glow-one {
    background: #8055ff;
    top: -150px;
    right: -100px;
}

.glow-two {
    background: #2779ff;
    top: 650px;
    left: -250px;
}

/* NAVBAR */

.navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 100;
    padding: 20px 8%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: .3s ease;
}

.navbar.scrolled {
    background: rgba(8,11,22,.9);
    backdrop-filter: blur(18px);
    border-bottom: 1px solid rgba(255,255,255,.08);
    padding-top: 14px;
    padding-bottom: 14px;
}

.logo {
    font-family: 'Outfit', sans-serif;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: 2px;
}

.logo span {
    color: var(--purple);
}

.nav-links {
    display: flex;
    gap: 35px;
    align-items: center;
}

.nav-links a {
    color: #c1c6d8;
    font-size: 14px;
    transition: .3s;
}

.nav-links a:hover {
    color: white;
}

.nav-button {
    padding: 12px 22px;
    background: linear-gradient(110deg,#8064e9,#4778ed);
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    box-shadow: 0 5px 25px #7455d833;
}

.menu-toggle {
    display: none;
    background: none;
    border: 0;
    color: white;
    font-size: 26px;
    cursor: pointer;
}

/* HERO */

.hero {
    min-height: 720px;
    padding: 180px 8% 110px;
    position: relative;
    display: flex;
    align-items: center;
}

.hero-content {
    max-width: 730px;
    position: relative;
    z-index: 2;
}

.hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    border: 1px solid #a78bfa55;
    background: #a78bfa12;
    color: #c4b5fd;
    padding: 10px 17px;
    border-radius: 30px;
    font-size: 12px;
    letter-spacing: 1.5px;
    margin-bottom: 28px;
}

.live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #9b87ff;
    box-shadow: 0 0 12px #9b87ff;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    50% { opacity: .3; transform: scale(.7); }
}

.hero h1 {
    font-family: 'Outfit', sans-serif;
    font-size: clamp(48px, 7vw, 82px);
    line-height: 1.08;
    letter-spacing: -3px;
    margin-bottom: 25px;
}

.gradient-text {
    background: linear-gradient(100deg,#c4b5fd,#779eff,#8dd5ff);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.hero-desc {
    color: var(--muted);
    line-height: 1.8;
    max-width: 520px;
    font-size: 15px;
    margin-bottom: 35px;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.btn-primary {
    background: linear-gradient(110deg,#8b70ef,#4778ed);
    color: white;
    border: none;
    border-radius: 11px;
    padding: 16px 25px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.btn-primary:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 35px #8064e955;
}

.btn-outline {
    padding: 15px 24px;
    border: 1px solid #ffffff30;
    border-radius: 11px;
    color: white;
    font-size: 14px;
    transition: .3s;
}

.btn-outline:hover {
    background: #ffffff12;
    border-color: #a78bfa;
}

.hero-visual {
    position: absolute;
    right: 8%;
    top: 175px;
    width: 350px;
    height: 350px;
    display: grid;
    place-items: center;
}

.orbit {
    position: absolute;
    width: 310px;
    height: 310px;
    border: 1px solid #a78bfa35;
    border-radius: 50%;
    animation: rotate 22s linear infinite;
}

.orbit::before,
.orbit::after {
    content: "";
    position: absolute;
    border-radius: 50%;
}

.orbit::before {
    width: 12px;
    height: 12px;
    background: #a78bfa;
    top: 20px;
    left: 65px;
    box-shadow: 0 0 20px #a78bfa;
}

.orbit::after {
    width: 8px;
    height: 8px;
    background: #64a6ff;
    bottom: 35px;
    right: 40px;
}

.orbit-two {
    width: 230px;
    height: 230px;
    border-color: #628eff35;
    animation-direction: reverse;
}

@keyframes rotate {
    to { transform: rotate(360deg); }
}

.ticket-art {
    width: 205px;
    height: 255px;
    border-radius: 18px;
    background: linear-gradient(145deg,#25204b,#172d59);
    border: 1px solid #a78bfa70;
    box-shadow: 0 0 80px #7855dc35;
    transform: rotate(-8deg);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 24px;
    animation: float 4s ease-in-out infinite;
}

@keyframes float {
    0%,100% { transform: translateY(0) rotate(-8deg); }
    50% { transform: translateY(-18px) rotate(-5deg); }
}

.ticket-art small {
    color: #c4b5fd;
    letter-spacing: 3px;
    font-size: 10px;
}

.ticket-art h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 34px;
    line-height: 1.05;
}

.ticket-art p {
    font-size: 10px;
    color: #aab5d8;
    letter-spacing: 2px;
}

.ticket-line {
    border-top: 1px dashed #ffffff55;
    padding-top: 13px;
    font-size: 10px;
    color: #c4b5fd;
}

@media (max-width: 1000px) {
    .hero-visual {
        opacity: .35;
        right: -100px;
    }

    .hero-content {
        z-index: 3;
    }
}

/* STATS */

.stats {
    margin: -35px 8% 0;
    position: relative;
    z-index: 5;
    display: grid;
    grid-template-columns: repeat(3,1fr);
    background: #131a2c;
    border: 1px solid #ffffff12;
    border-radius: 18px;
    padding: 28px;
}

.stat {
    text-align: center;
    border-right: 1px solid #ffffff18;
}

.stat:last-child {
    border: none;
}

.stat h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 30px;
    color: #c4b5fd;
}

.stat p {
    color: var(--muted);
    font-size: 12px;
    margin-top: 6px;
}

/* EVENTS */

.events-section {
    padding: 110px 8%;
}

.section-label {
    color: #a78bfa;
    font-size: 12px;
    letter-spacing: 3px;
    font-weight: 700;
    margin-bottom: 15px;
}

.section-title {
    font-family: 'Outfit', sans-serif;
    font-size: clamp(30px,4vw,45px);
    margin-bottom: 12px;
}

.section-desc {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.events-header {
    display: flex;
    justify-content: space-between;
    align-items: end;
    flex-wrap: wrap;
    gap: 25px;
    margin-bottom: 35px;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #141b2d;
    border: 1px solid #ffffff1c;
    border-radius: 10px;
    padding: 13px 16px;
    width: 270px;
    transition: .3s;
}

.search-box:focus-within {
    border-color: #a78bfa;
    box-shadow: 0 0 20px #a78bfa20;
}

.search-box span {
    color: #a78bfa;
}

.search-box input {
    width: 100%;
    border: none;
    outline: none;
    color: white;
    background: transparent;
    font-size: 13px;
}

.search-box input::placeholder {
    color: #858ca2;
}

.event-grid {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 23px;
}

.event-card {
    background: linear-gradient(145deg,#161f34,#101626);
    border: 1px solid #ffffff12;
    border-radius: 17px;
    padding: 25px;
    transition: .35s ease;
    position: relative;
    overflow: hidden;
}

.event-card::before {
    content: "";
    position: absolute;
    top: -100px;
    right: -100px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: #8b70ef;
    filter: blur(90px);
    opacity: 0;
    transition: .4s;
}

.event-card:hover {
    transform: translateY(-9px);
    border-color: #a78bfa75;
    box-shadow: 0 20px 50px #00000035;
}

.event-card:hover::before {
    opacity: .4;
}

.event-icon {
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    font-size: 25px;
    background: linear-gradient(135deg,#8064e944,#4778ed30);
    border: 1px solid #a78bfa40;
    border-radius: 14px;
    margin-bottom: 24px;
}

.event-date {
    color: #a78bfa;
    font-size: 11px;
    letter-spacing: 1px;
    margin-bottom: 12px;
    font-weight: 700;
}

.event-card h3 {
    font-family: 'Outfit', sans-serif;
    font-size: 21px;
    margin-bottom: 18px;
    min-height: 52px;
    position: relative;
}

.event-bottom {
    border-top: 1px solid #ffffff14;
    padding-top: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.event-price small {
    display: block;
    color: var(--muted);
    font-size: 10px;
    margin-bottom: 5px;
}

.event-price strong {
    color: white;
    font-size: 14px;
}

.detail-btn {
    background: #ffffff10;
    border: 1px solid #ffffff20;
    border-radius: 9px;
    padding: 10px 13px;
    color: #c4b5fd;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: .3s;
}

.detail-btn:hover {
    background: #8064e9;
    color: white;
}

.no-event {
    grid-column: 1/-1;
    text-align: center;
    color: var(--muted);
    padding: 55px 15px;
    border: 1px dashed #ffffff30;
    border-radius: 15px;
}

/* ABOUT */

.about-section {
    padding: 65px 8% 110px;
}

.about-box {
    border: 1px solid #ffffff16;
    background: linear-gradient(120deg,#191d3b,#111c35,#14213d);
    border-radius: 25px;
    padding: 65px;
    position: relative;
    overflow: hidden;
}

.about-box::after {
    content: "";
    width: 300px;
    height: 300px;
    position: absolute;
    right: -80px;
    top: -120px;
    background: #8971ee;
    filter: blur(130px);
    opacity: .2;
}

.about-box h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 36px;
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
}

.about-box p {
    max-width: 550px;
    color: #b1b8ce;
    line-height: 1.9;
    font-size: 14px;
    position: relative;
    z-index: 2;
}

/* FOOTER */

footer {
    border-top: 1px solid #ffffff12;
    padding: 35px 8%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}

footer p {
    font-size: 12px;
    color: var(--muted);
}

/* MODAL */

.modal {
    position: fixed;
    inset: 0;
    z-index: 200;
    display: none;
    place-items: center;
    padding: 20px;
    background: rgba(0,0,0,.78);
    backdrop-filter: blur(10px);
}

.modal.active {
    display: grid;
    animation: fadeIn .25s ease;
}

.modal-box {
    width: 100%;
    max-width: 480px;
    max-height: 85vh;
    overflow-y: auto;
    background: #141c30;
    border: 1px solid #ffffff20;
    border-radius: 20px;
    padding: 30px;
    animation: modalUp .3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes modalUp {
    from { transform: translateY(25px) scale(.97); }
    to { transform: translateY(0) scale(1); }
}

.modal-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.modal-head h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 24px;
}

.close-modal {
    border: none;
    background: #ffffff15;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 9px;
    cursor: pointer;
    font-size: 20px;
}

.modal-event-date {
    color: #a78bfa;
    font-size: 12px;
    margin-bottom: 20px;
}

.ticket-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 18px 0;
    border-top: 1px solid #ffffff17;
}

.ticket-option h4 {
    font-size: 14px;
    margin-bottom: 6px;
}

.ticket-option p {
    font-size: 11px;
    color: var(--muted);
}

.ticket-option strong {
    color: #c4b5fd;
    font-size: 14px;
    white-space: nowrap;
}

.modal-note {
    color: var(--muted);
    font-size: 11px;
    line-height: 1.7;
    margin-top: 20px;
}

/* ANIMATION REVEAL */

.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity .7s ease, transform .7s ease;
}

.reveal.show {
    opacity: 1;
    transform: translateY(0);
}

/* RESPONSIVE */

@media(max-width: 850px) {
    .event-grid {
        grid-template-columns: repeat(2,1fr);
    }

    .hero-visual {
        right: -150px;
    }
}

@media(max-width: 600px) {
    .navbar {
        padding: 18px 6%;
    }

    .menu-toggle {
        display: block;
    }

    .nav-links {
        display: none;
        position: absolute;
        top: 70px;
        left: 5%;
        width: 90%;
        background: #151c30;
        border: 1px solid #ffffff20;
        border-radius: 14px;
        padding: 22px;
        flex-direction: column;
        align-items: stretch;
        gap: 22px;
    }

    .nav-links.active {
        display: flex;
    }

    .nav-button {
        display: inline-block;
        text-align: center;
    }

    .hero {
        padding: 150px 6% 90px;
        min-height: 650px;
    }

    .hero h1 {
        letter-spacing: -2px;
    }

    .hero-visual {
        opacity: .16;
        right: -180px;
        top: 220px;
    }

    .stats {
        margin: -20px 6% 0;
        padding: 20px 8px;
    }

    .stat h2 {
        font-size: 23px;
    }

    .stat p {
        font-size: 10px;
    }

    .events-section, .about-section {
        padding: 75px 6%;
    }

    .event-grid {
        grid-template-columns: 1fr;
    }

    .search-box {
        width: 100%;
    }

    .events-header {
        align-items: stretch;
    }

    .about-box {
        padding: 35px 25px;
    }

    .about-box h2 {
        font-size: 29px;
    }

    footer {
        padding: 30px 6%;
    }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }

    .reveal {
        opacity: 1;
        transform: none;
    }

    
}
.btn-booking {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 17px 24px;
    border-radius: 12px;
    background: linear-gradient(135deg, #a78bfa, #648cff);
    color: #ffffff;
    text-decoration: none;
    font-weight: 700;
    font-size: 15px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(100, 140, 255, 0.2);
}

.btn-booking:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(100, 140, 255, 0.35);
}
</style>
</head>

<body>

<div class="background-glow glow-one"></div>
<div class="background-glow glow-two"></div>

<!-- NAVBAR -->

<header class="navbar" id="navbar">
    <a href="#" class="logo">TICKET<span>IN.</span></a>

    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
        ☰
    </button>

    <nav class="nav-links" id="navLinks">
        <a href="#">Beranda</a>
        <a href="#events">Jelajahi Event</a>
        <a href="#about">Tentang Kami</a>
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>

    <a href="admin/index.php">Dashboard Admin</a>

<?php endif; ?>        <a href="pemesanan/riwayat.php">Riwayat Pemesanan</a>
        <a href="pemesanan/tambah.php">Pesan Tiket</a>
        <?php if (isset($_SESSION['id_pengguna'])): ?>

    <a href="logout.php">Logout</a>

<?php else: ?>

    <a href="login.php">Login</a>
    <a href="register.php">Daftar</a>

<?php endif; ?>
        <a href="#events" class="nav-button">Temukan Tiket ↗</a>
    </nav>
</header>

<!-- HERO -->

<section class="hero">

    <div class="hero-content reveal">

        <div class="hero-tag">
            <span class="live-dot"></span>
            YOUR NEXT EXPERIENCE STARTS HERE
        </div>

        <h1>
            More Than<br>
            Just An <span class="gradient-text">Event.</span>
        </h1>

        <p class="hero-desc">
            Temukan pengalaman yang tidak terlupakan.
            Jelajahi berbagai event menarik dan dapatkan tiketnya
            dengan mudah hanya melalui TICKETIN.
        </p>

        <div class="hero-actions">
            <a href="#events" class="btn-primary">
                Explore Events &nbsp; ↗
            </a>

            <a href="#about" class="btn-outline">
                Discover More
            </a>
            <a href="pemesanan/tambah.php" class="btn-booking">
    Pesan Tiket Sekarang ↗
</a>
        </div>

    </div>

    <div class="hero-visual">
        <div class="orbit"></div>
        <div class="orbit orbit-two"></div>

        <div class="ticket-art">
            <small>TICKETIN EXPERIENCE</small>
            <h2>MAKE<br>IT<br>MEMORABLE.</h2>
            <p>YOUR MOMENT STARTS HERE</p>
            <div class="ticket-line">ADMIT ONE &nbsp; ✦ &nbsp; 2026</div>
        </div>
    </div>

</section>

<!-- STATISTICS -->

<section class="stats reveal">

    <div class="stat">
        <h2><?= $totalEvent ?></h2>
        <p>Available Events</p>
    </div>

    <div class="stat">
        <h2><?= $totalTiket ?></h2>
        <p>Ticket Categories</p>
    </div>

    <div class="stat">
        <h2>24/7</h2>
        <p>Easy Access</p>
    </div>

</section>

<!-- EVENT SECTION -->

<section class="events-section" id="events">

    <div class="events-header reveal">

        <div>
            <div class="section-label">DISCOVER EXPERIENCES</div>
            <h2 class="section-title">Explore Our Events.</h2>
            <p class="section-desc">
                Temukan event favoritmu dan jadikan setiap momen
                lebih berkesan.
            </p>
        </div>

        <div class="search-box">
            <span>⌕</span>
            <input
                type="text"
                id="searchEvent"
                placeholder="Cari event favoritmu..."
                autocomplete="off"
            >
        </div>

    </div>

    <div class="event-grid" id="eventGrid">

        <?php if (empty($events)): ?>

            <div class="no-event">
                <h3>Belum Ada Event</h3>
                <p>Event terbaru akan segera hadir di sini.</p>
            </div>

        <?php else: ?>

            <?php foreach ($events as $index => $event): ?>

                <?php
                    $prices = array_column($event['tiket'], 'harga');
                    $startingPrice = !empty($prices)
                        ? min($prices)
                        : null;

                    $date = strtotime($event['tanggal']);
                    $dateText = $date
                        ? date('d M Y', $date)
                        : $event['tanggal'];

                    $icons = ['✦', '♫', '✧', '◈', '✺', '◎'];
                    $icon = $icons[$index % count($icons)];

                    $searchText = strtolower(
                        $event['nama'] . ' ' . $dateText
                    );
                ?>

                <article
                    class="event-card reveal"
                    data-search="<?= h($searchText) ?>"
                >

                    <div class="event-icon">
                        <?= $icon ?>
                    </div>

                    <div class="event-date">
                        ◷ &nbsp; <?= h($dateText) ?>
                    </div>

                    <h3><?= h($event['nama']) ?></h3>

                    <div class="event-bottom">

                        <div class="event-price">
                            <small>Starting from</small>

                            <strong>
                                <?= $startingPrice !== null
                                    ? rupiah($startingPrice)
                                    : 'Belum tersedia'
                                ?>
                            </strong>
                        </div>

                        <button
                            class="detail-btn"
                            onclick="openModal(<?= (int)$event['id'] ?>)"
                        >
                            Details ↗
                        </button>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

        <div class="no-event" id="noResults" style="display:none">
            <h3>Event Tidak Ditemukan</h3>
            <p>Coba gunakan kata kunci lainnya.</p>
        </div>

    </div>

</section>

<!-- ABOUT -->

<section class="about-section reveal" id="about">

    <div class="about-box">
        <div class="section-label">ABOUT TICKETIN</div>

        <h2>Every Ticket Holds<br>A New Story.</h2>

        <p>
            TICKETIN merupakan sistem informasi ticketing online
            yang dirancang untuk memudahkan pengguna dalam menemukan
            acara, memilih jenis tiket, melakukan pemesanan, dan
            mendapatkan informasi pembayaran dalam satu platform.
        </p>
    </div>

</section>

<!-- FOOTER -->

<footer>
    <a href="#" class="logo">TICKET<span>IN.</span></a>

    <p>© 2026 TICKETIN. All rights reserved.</p>

    <p>Discover. Book. Experience.</p>
</footer>

<!-- EVENT MODAL -->

<div class="modal" id="eventModal" onclick="outsideClose(event)">

    <div class="modal-box">

        <div class="modal-head">
            <h2 id="modalTitle">Event Details</h2>

            <button class="close-modal" onclick="closeModal()">
                ×
            </button>
        </div>

        <p class="modal-event-date" id="modalDate"></p>

        <h3 style="font-size:14px;margin-bottom:15px;">
            Available Tickets
        </h3>

        <div id="ticketList"></div>

        <p class="modal-note">
            Informasi tiket diambil langsung dari database TICKETIN.
            Pemesanan online akan tersedia pada tahap pengembangan
            fitur berikutnya.
        </p>

    </div>

</div>

<script>

// Data event dari database PHP
const events = <?= $eventJson ?: '[]' ?>;

// NAVBAR SCROLL
const navbar = document.getElementById('navbar');

window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
});

// MOBILE MENU
document.getElementById('menuToggle').addEventListener('click', () => {
    document.getElementById('navLinks').classList.toggle('active');
});

document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        document.getElementById('navLinks').classList.remove('active');
    });
});

// SEARCH EVENT
const searchInput = document.getElementById('searchEvent');
const eventCards = document.querySelectorAll('.event-card');
const noResults = document.getElementById('noResults');

searchInput.addEventListener('input', function() {
    const keyword = this.value.toLowerCase().trim();
    let visible = 0;

    eventCards.forEach(card => {
        const match = card.dataset.search.includes(keyword);

        card.style.display = match ? '' : 'none';

        if (match) visible++;
    });

    noResults.style.display = visible === 0 ? 'block' : 'none';
});

// EVENT MODAL
function openModal(id) {

    const event = events.find(item => Number(item.id) === Number(id));

    if (!event) return;

    document.getElementById('modalTitle').textContent = event.nama;

    const date = new Date(event.tanggal + 'T00:00:00');

    document.getElementById('modalDate').textContent =
        '◷  ' + date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

    const ticketList = document.getElementById('ticketList');

    ticketList.innerHTML = '';

    if (!event.tiket.length) {
        ticketList.innerHTML =
            '<p style="color:#969db4;font-size:13px;padding:20px 0;">Belum ada jenis tiket tersedia.</p>';
    } else {

        event.tiket.forEach(ticket => {

            const item = document.createElement('div');
            item.className = 'ticket-option';

            const left = document.createElement('div');

            const title = document.createElement('h4');
            title.textContent = ticket.nama;

            const quota = document.createElement('p');
            quota.textContent = 'Kuota: ' + ticket.kuota + ' tiket';

            const price = document.createElement('strong');
            price.textContent = 'Rp ' +
                Number(ticket.harga).toLocaleString('id-ID');

            left.appendChild(title);
            left.appendChild(quota);

            item.appendChild(left);
            item.appendChild(price);

            ticketList.appendChild(item);
        });
    }

    document.getElementById('eventModal').classList.add('active');

    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('eventModal').classList.remove('active');
    document.body.style.overflow = '';
}

function outsideClose(event) {
    if (event.target.id === 'eventModal') {
        closeModal();
    }
}

// ESCAPE CLOSE MODAL
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeModal();
});

// SCROLL REVEAL
const observer = new IntersectionObserver(entries => {

    entries.forEach(entry => {

        if (entry.isIntersecting) {
            entry.target.classList.add('show');
            observer.unobserve(entry.target);
        }

    });

}, {
    threshold: 0.12
});

document.querySelectorAll('.reveal').forEach(element => {
    observer.observe(element);
});

</script>

</body>
</html>
