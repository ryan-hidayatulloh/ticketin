
<?php
session_start();
include 'koneksi.php';
require_once 'includes/security.php';
auto_login_remember($conn);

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

/* LILY GARDEN BACKGROUND */
#lilyBg{position:fixed;inset:0;width:100%;height:100%;z-index:-1;pointer-events:none;display:block}
</style>
<link rel="stylesheet" href="assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
</head>

<body>

<canvas id="lilyBg" aria-hidden="true"></canvas>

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

<?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'ticket_manager'): ?>

    <a href="ticket_manager/index.php">Dashboard Ticket Manager</a>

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

<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
<script>
/* LILY GARDEN: ASCII flower background */
(()=>{
const cv=document.getElementById('lilyBg'),ctx=cv.getContext('2d');
const FF="'JetBrains Mono','Fira Code',ui-monospace,Menlo,Consolas,monospace";
const R=Math.random,PI=Math.PI,sin=Math.sin,cos=Math.cos;
const clamp=(v,a,b)=>v<a?a:v>b?b:v;
let W,H,DPR,CELL=7,bg;
const PAL=[
 {n:'Casablanca',dot:'#fff',base:[255,250,236],mid:[250,250,252],tip:[218,224,240],edge:[160,170,196]},
 {n:'Ivory',dot:'#f3e9c6',base:[255,243,205],mid:[250,241,218],tip:[232,222,190],edge:[184,170,132]},
 {n:'Moonlight',dot:'#b9c2d8',base:[236,240,252],mid:[206,214,230],tip:[158,170,198],edge:[110,122,152]},
 {n:'Lavender',dot:'#b99cf0',base:[246,236,255],mid:[214,194,248],tip:[166,136,224],edge:[124,100,182]}];
const rg=(c,k=1,a=1)=>`rgba(${c[0]*k|0},${c[1]*k|0},${c[2]*k|0},${a})`;
function glowSprite(r,g,b){const s=document.createElement('canvas');s.width=s.height=128;const x=s.getContext('2d');
 const gr=x.createRadialGradient(64,64,0,64,64,64);gr.addColorStop(0,`rgba(${r},${g},${b},1)`);gr.addColorStop(.35,`rgba(${r},${g},${b},.3)`);gr.addColorStop(1,`rgba(${r},${g},${b},0)`);
 x.fillStyle=gr;x.fillRect(0,0,128,128);return s}
const GW=glowSprite(255,250,238),GL=glowSprite(190,160,240);
const CH='.:+*#@';
let flowers=[],P=[],rings=[],sel=-1,wind=0;
const M={x:-999,y:-999,tx:-999,ty:-999,on:false};

function mk(){
 const z=.3+R()*.7,sc=clamp(Math.min(W,H)/850,.6,1.1);
 const hr=Math.round((6+z*14)*sc),SL=Math.round(hr*.2),ex=Math.ceil(hr*1.5);
 const cvs=document.createElement('canvas');cvs.width=ex*2;cvs.height=(Math.ceil(hr*1.45)+2)*2;
 const pm=[0,0,1,2,3,3][R()*6|0];
 return{z,hr,SL,bw:cvs.width,bh:cvs.height,cy:Math.ceil(hr*1.45)+2,g:cvs.getContext('2d',{willReadFrequently:true}),
  hx:R()*W,hy:R()*H,vx:(R()-.5)*26*z,vy:(R()-.5)*16-2,ph:R()*6.28,f1:.15+R()*.25,f2:.12+R()*.25,
  bend:(R()-.5)*80,pitch:.55+R()*.75,sd:R()<.5?1:-1,palMix:pm,pal:sel<0?pm:sel,
  bloom:R(),bt:R(),bTimer:R()*6,ox:0,oy:0,ovx:0,ovy:0,k:1.6,scatter:0,mode:R()<.5?1:-1,
  nearS:0,x:0,y:0,sp:0,rotS:0,
  leaves:[{u:.3+R()*.1,s:1,len:.9},{u:.52+R()*.1,s:-1,len:1.05},{u:.75+R()*.08,s:1,len:.8}]};
}
function buildBg(){
 bg=document.createElement('canvas');bg.width=W*DPR;bg.height=H*DPR;const b=bg.getContext('2d');b.scale(DPR,DPR);
 b.font=`${CELL}px ${FF}`;b.textAlign='center';b.textBaseline='middle';b.fillStyle='rgba(190,180,225,.1)';
 for(let y=CELL/2;y<H;y+=CELL)for(let x=CELL/2;x<W;x+=CELL)b.fillText('.',x,y);
}
let rt;
function resize(){
 DPR=Math.min(devicePixelRatio||1,2);W=innerWidth;H=innerHeight;CELL=W<600?6:7;
 cv.width=W*DPR;cv.height=H*DPR;ctx.setTransform(DPR,0,0,DPR,0,0);
 clearTimeout(rt);rt=setTimeout(()=>{buildBg();
  const n=clamp(Math.round(W*H/170000),4,8);
  while(flowers.length<n)flowers.push(mk());while(flowers.length>n)flowers.pop();
  flowers.sort((a,b)=>a.z-b.z)},120);
 if(!bg)buildBg();
}
addEventListener('resize',resize);

// ---- paint a lily to a tiny offscreen raster (1px = 1 character cell) ----
function proj(r,a,e,sP,cP){return[r*cos(e)*cos(a),r*cos(e)*sin(a)*sP-r*sin(e)*cP]}
function paint(f,t){
 const g=f.g,Pl=PAL[f.pal],b=f.bloom,hr=f.hr,SL=f.SL,wf=wind+sin(t*1.3+f.ph)*.15;
 g.setTransform(1,0,0,1,0,0);g.clearRect(0,0,f.bw,f.bh);
 g.translate(f.bw/2,f.cy);g.rotate(f.rotS);g.lineCap='round';
 const bd=f.bend*SL/150,cxs=bd+wf*SL*.14,cys=SL*.5,ex=bd*.4+wf*SL*.1,ey=SL;
 const Q=u=>{const m=1-u;return[2*m*u*cxs+u*u*ex,2*m*u*cys+u*u*ey]};
 let gr=g.createLinearGradient(0,0,0,SL);gr.addColorStop(0,'rgba(172,200,184,1)');gr.addColorStop(1,'rgba(110,140,126,.25)');
 
 for(const l of []){
  const[qx,qy]=Q(l.u),ll=hr*1.25*l.len,a=(l.s>0?-.75:-PI+.75)+wf*.3*l.s+sin(t*1.1+f.ph+l.u*5)*.08;
  const tx=qx+cos(a)*ll,ty=qy+sin(a)*ll+ll*.3,dx=tx-qx,dy=ty-qy,dl=Math.hypot(dx,dy)||1,nx=-dy/dl*ll*.2,ny=dx/dl*ll*.2;
  const cx=qx+dx*.42,cy=qy+dy*.42;
  const lg=g.createLinearGradient(qx,qy,tx,ty);lg.addColorStop(0,'rgb(118,150,136)');lg.addColorStop(1,'rgb(186,210,196)');
  g.fillStyle=lg;g.beginPath();g.moveTo(qx,qy);g.quadraticCurveTo(cx+nx*2,cy+ny*2,tx,ty);g.quadraticCurveTo(cx-nx*2,cy-ny*2,qx,qy);g.fill();
  g.strokeStyle='rgba(215,235,224,.5)';g.lineWidth=.6;g.beginPath();g.moveTo(qx,qy);g.lineTo(qx+dx*.85,qy+dy*.85);g.stroke()}
 const e0=(1-b)*1.25+.1,curl=.9*b,pitch=f.pitch+wf*.1+(1-b)*.3,sP=sin(pitch),cP=cos(pitch);
 const Lr=hr*(.55+.45*b),wid=hr*.2*(.6+.4*b),spin=f.ph+t*.04*f.sd;
 for(let pass=0;pass<2;pass++)for(let p=0;p<6;p++){
  const a=spin+p*PI/3+sin(t*1.5+p*1.1+f.ph)*.06*(1+Math.abs(wf)*2),sa=sin(a);
  if((sa<0)!==(pass===0))continue;
  const inn=p&1,len=Lr*(inn?.9:1),wd=wid*(inn?1.15:1),k=pass===0?.76:1;
  const[mx,my]=proj(len*.5,a,e0-curl*.5,sP,cP),[tx,ty]=proj(len,a,e0-curl,sP,cP);
  const wx=-sa*wd*2,wy=cos(a)*sP*wd*2;
  const pg=g.createLinearGradient(0,0,tx,ty);pg.addColorStop(0,rg(Pl.base,k));pg.addColorStop(.5,rg(Pl.mid,k));pg.addColorStop(1,rg(Pl.tip,k));
  g.fillStyle=pg;g.beginPath();g.moveTo(0,0);g.quadraticCurveTo(mx+wx,my+wy,tx,ty);g.quadraticCurveTo(mx-wx,my-wy,0,0);g.fill();
  g.strokeStyle=rg(Pl.edge,1,.55);g.lineWidth=.8;g.stroke();
  g.strokeStyle='rgba(255,255,255,.4)';g.lineWidth=.7;g.beginPath();g.moveTo(0,0);g.lineTo(tx*.8,ty*.8);g.stroke();
  if(pass===1&&b>.5){g.fillStyle=rg(Pl.edge,1,.75);g.fillRect(tx*.28+wx*.15,ty*.28+wy*.15,1,1);g.fillRect(tx*.4-wx*.2,ty*.4-wy*.2,1,1);g.fillRect(tx*.5+wx*.1,ty*.5+wy*.1,1,1)}
 }
 g.fillStyle='rgba(224,240,178,.9)';g.beginPath();g.arc(0,0,Math.max(1.2,hr*.13),0,7);g.fill();
 if(b>.3){for(let p=0;p<6;p++){const a=spin+p*PI/3+.5,[sx,sy]=proj(Lr*.6*(.8+.2*b),a,.35-.4*b,sP,cP);
  g.strokeStyle='rgba(252,242,214,.95)';g.lineWidth=.8;g.beginPath();g.moveTo(0,0);g.lineTo(sx,sy);g.stroke();
  g.fillStyle='rgb(255,224,166)';g.fillRect(sx-1,sy-.6,2.2,1.5)}
  const[px,py]=proj(Lr*.78,spin+.3,.5-.3*b,sP,cP);g.strokeStyle='#fff';g.lineWidth=1;g.beginPath();g.moveTo(0,0);g.lineTo(px,py);g.stroke();g.fillStyle='#fff';g.fillRect(px-1,py-1,2,2)}
}
// ---- colour buckets for fast batched fillText ----
const BK=new Array(4096),BC=new Array(4096),used=[];
function add(k,x,y,i){let a=BK[k];if(!a)a=BK[k]=[];if(!a.length)used.push(k);a.push(x,y,i)}
function flush(){for(const k of used){const a=BK[k];let c=BC[k];if(!c)c=BC[k]=`rgb(${(k>>8)*17},${((k>>4)&15)*17},${(k&15)*17})`;
 ctx.fillStyle=c;for(let i=0;i<a.length;i+=3)ctx.fillText(CH[a[i+2]],a[i],a[i+1]);a.length=0}used.length=0}
function raster(f,tick){
 const L0=Math.round(f.x/CELL-f.bw/2),T0=Math.round(f.y/CELL-f.cy);
 if((L0+f.bw)*CELL<0||L0*CELL>W||(T0+f.bh)*CELL<0||T0*CELL>H)return false;
 paint(f,tickT);
 const d=f.g.getImageData(0,0,f.bw,f.bh).data,bw=f.bw;
 for(let j=0;j<f.bh;j++){const row=j*bw*4;for(let i=0;i<bw;i++){const o=row+i*4,al=d[o+3];if(al<110)continue;
  const r=d[o],gg=d[o+1],bb=d[o+2],lum=(r*.3+gg*.59+bb*.11)/255;
  let ix=lum<.2?0:lum<.38?1:lum<.52?2:lum<.66?3:lum<.8?4:5;
  if(al<200&&ix>0)ix--;
  if(((i*7+j*13+tick*5)&15)===0)ix=clamp(ix+((i+j+tick)&1?1:-1),0,5);
  add((r>>4)<<8|(gg>>4)<<4|(bb>>4),(L0+i)*CELL+CELL/2,(T0+j)*CELL+CELL/2,ix)}}
 return true;
}
let tickT=0;
const snap=v=>Math.round(v/CELL)*CELL;
function spark(x,y,pal,v,life,ch){P.push({k:0,x,y,vx:(R()-.5)*v,vy:(R()-.5)*v-6,life,max:life,ph:R()*6.28,ch:ch||'.:+'[R()*3|0],pal})}
function petalP(x,y,vx,vy){if(P.length>380)return;P.push({k:1,x,y,vx:vx||0,vy:vy||20,g:22+R()*26,life:16,max:16,ph:R()*6.28,rot:R()*6.28,sp:(R()-.5)*3,pal:sel<0?[0,0,1,2,3][R()*5|0]:sel})}

let last=0,tAcc=0;
function frame(ts){
 requestAnimationFrame(frame);
 const dt=Math.min((ts-last)/1000,.05);last=ts;if(dt<=0)return;tAcc+=dt;const t=tAcc;tickT=t;const tick=Math.floor(t*4);
 wind=.55*sin(t*.5)+.35*sin(t*.23+2)+.25*Math.max(0,sin(t*.11))*sin(t*1.7);
 M.x+=(M.tx-M.x)*Math.min(1,dt*10);M.y+=(M.ty-M.y)*Math.min(1,dt*10);
 ctx.globalAlpha=1;ctx.globalCompositeOperation='source-over';ctx.clearRect(0,0,W,H);
 ctx.drawImage(bg,0,0,W,H);
 ctx.textAlign='center';ctx.textBaseline='middle';ctx.font=`700 ${CELL+1}px ${FF}`;
 // cursor lights up the grid
 if(M.on){const cx=Math.round(M.x/CELL),cy=Math.round(M.y/CELL),rr=9;ctx.fillStyle='#cdb8f0';
  for(let j=-rr;j<=rr;j++)for(let i=-rr;i<=rr;i++){const d=Math.hypot(i,j);if(d>rr)continue;
   ctx.globalAlpha=Math.pow(1-d/rr,2)*.6;ctx.fillText(d<2.2?'+':':',(cx+i)*CELL+CELL/2,(cy+j)*CELL+CELL/2)}
  ctx.globalAlpha=1}
 const Rm=200;
 for(const f of flowers){
  f.hx+=f.vx*dt;f.hy+=f.vy*dt;const mg=f.hr*2+f.SL;
  if(f.hx<-mg)f.hx=W+mg;if(f.hx>W+mg)f.hx=-mg;if(f.hy<-mg*CELL*.3)f.hy=H+mg*CELL*.3;if(f.hy>H+mg*CELL*.3)f.hy=-mg*CELL*.3;
  const px=f.hx+sin(t*f.f1+f.ph)*40*f.z,py=f.hy+cos(t*f.f2+f.ph*1.3)*24*f.z;
  const cx=px+f.ox,cy=py+f.oy;let near=0;
  if(M.on){const dx=cx-M.x,dy=cy-M.y,d=Math.hypot(dx,dy)||1,rr=Rm*(.7+f.z*.5);
   if(d<rr){near=1-d/rr;const ux=dx/d,uy=dy/d;let s=f.mode>0?-1:1;if(f.mode>0&&d<rr*.4)s=.8;
    const a=near*(f.mode>0?170:240)*s;f.ovx+=ux*a*dt;f.ovy+=uy*a*dt}}
  f.scatter-=dt;const kT=f.scatter>0?.1:1.6;f.k+=(kT-f.k)*Math.min(1,dt*2);
  f.ovx+=(-f.k*f.ox-2.4*f.ovx)*dt;f.ovy+=(-f.k*f.oy-2.4*f.ovy)*dt;
  f.ox=clamp(f.ox+f.ovx*dt,-600,600);f.oy=clamp(f.oy+f.ovy*dt,-600,600);
  const nx=px+f.ox,ny=py+f.oy,vxm=(nx-f.x)/dt;f.sp=Math.hypot(nx-f.x,ny-f.y)/dt;f.x=nx;f.y=ny;
  if(f.sp<4000){const rt_=clamp(vxm*.0035,-.35,.35)+wind*.07;f.rotS+=(rt_-f.rotS)*Math.min(1,dt*3)}
  f.nearS+=(near-f.nearS)*Math.min(1,dt*4);
  f.bTimer-=dt;if(near>.15)f.bt=1;else if(f.bTimer<=0){f.bt=R()<.45?.04+R()*.2:.8+R()*.2;f.bTimer=4+R()*8}
  f.bloom+=(f.bt-f.bloom)*Math.min(1,dt*.7);
  const al=clamp((.35+f.z*.65+f.nearS*.2)*.8,0,1);
  // soft glow at the heart of the flower
  const gs=f.hr*CELL*(2.2+f.bloom*.8+f.nearS*1.2);
  ctx.globalCompositeOperation='lighter';ctx.globalAlpha=clamp((.08+.07*sin(t*1.6+f.ph)+f.nearS*.3)*al,0,.6);
  ctx.drawImage(f.pal===3?GL:GW,f.x-gs/2,f.y-gs/2,gs,gs);ctx.globalCompositeOperation='source-over';
  ctx.globalAlpha=al;
  if(raster(f,tick)){flush();
   if(f.sp>25&&R()<dt*45)spark(snap(f.x+(R()-.5)*f.hr*CELL*.8),snap(f.y+(R()-.5)*f.hr*CELL*.8),f.pal,0,.9,'.');
   if(R()<dt*5*f.z)spark(f.x+(R()-.5)*f.hr*CELL*1.6,f.y+(R()-.5)*f.hr*CELL*1.6,f.pal,14,1.4+R(),'+');
   if(f.bloom>.7&&R()<dt*.16)petalP(f.x+(R()-.5)*f.hr*CELL,f.y,(R()-.5)*20,15)}
 }
 ctx.globalAlpha=1;
 if(R()<dt*1.3)petalP(R()*W*1.1-W*.05,-12);
 for(let i=P.length-1;i>=0;i--){const p=P[i];p.life-=dt;
  if(p.life<=0||(p.k===1&&p.y>H+20)){P[i]=P[P.length-1];P.pop();continue}
  const Pl=PAL[p.pal];
  if(p.k===1){p.vx+=((wind*36-p.vx)*.8+sin(t*2+p.ph)*28)*dt;p.vy+=(p.g-p.vy)*dt*.6;p.rot+=p.sp*dt;
   if(M.on){const dx=p.x-M.x,dy=p.y-M.y,d=Math.hypot(dx,dy);if(d<120&&d>1){p.vx+=dx/d*(1-d/120)*280*dt;p.vy+=dy/d*(1-d/120)*280*dt}}
   p.x+=p.vx*dt;p.y+=p.vy*dt;ctx.globalAlpha=.85;ctx.fillStyle=rg(Pl.mid);
   const ca=cos(p.rot)*CELL,sa=sin(p.rot)*CELL;
   ctx.fillText('#',snap(p.x),snap(p.y));ctx.fillText('+',snap(p.x+ca),snap(p.y+sa));ctx.fillText(':',snap(p.x-ca),snap(p.y-sa));
  }else{p.vx*=.985;p.vy*=.985;p.x+=(p.vx+wind*6)*dt;p.y+=p.vy*dt;
   ctx.globalAlpha=Math.min(1,p.life/p.max*1.6)*(.6+.4*sin(t*8+p.ph))*.9;ctx.fillStyle=rg(Pl.base);ctx.fillText(p.ch,snap(p.x),snap(p.y))}
 }
 ctx.fillStyle='#cdb8f0';
 for(let i=rings.length-1;i>=0;i--){const r=rings[i];r.t+=dt;if(r.t>1.1){rings.splice(i,1);continue}
  const rad=r.t*260,n=Math.round(rad/5)+16;ctx.globalAlpha=(1-r.t/1.1)*.85;
  for(let j=0;j<n;j++){const an=j/n*PI*2;ctx.fillText(j%2?'.':'+',snap(r.x+cos(an)*rad),snap(r.y+sin(an)*rad))}}
 ctx.globalAlpha=1;
}

// ---- input ----
function move(e){M.tx=e.clientX;M.ty=e.clientY;if(!M.on){M.x=M.tx;M.y=M.ty}M.on=true}
addEventListener('pointermove',move);
document.addEventListener('mouseleave',()=>{M.on=false});
addEventListener('pointerdown',e=>{
 if(e.target.closest&&e.target.closest('a,button,input,select,textarea,label'))return;
 move(e);const mx=e.clientX,my=e.clientY;rings.push({x:mx,y:my,t:0});
 for(const f of flowers){const dx=f.x-mx,dy=f.y-my,d=Math.hypot(dx,dy)||1;
  if(d<380){const k=1-d/380;f.ovx+=dx/d*640*k*(.6+f.z*.5);f.ovy+=dy/d*640*k*(.6+f.z*.5);f.scatter=3.4;f.bt=1;f.bTimer=6}}
 for(let i=0;i<30;i++){const a=R()*PI*2,v=40+R()*130;P.push({k:0,x:mx,y:my,vx:cos(a)*v,vy:sin(a)*v,life:1.2+R()*1.2,max:2.4,ph:R()*6.28,ch:'.:+*'[R()*4|0],pal:sel<0?R()*4|0:sel})}
 for(let i=0;i<14;i++){const a=R()*PI*2,v=40+R()*110;petalP(mx,my,cos(a)*v,sin(a)*v)}
});

resize();
(document.fonts&&document.fonts.load?document.fonts.load('700 8px "JetBrains Mono"').catch(()=>{}):Promise.resolve()).then(()=>{buildBg();requestAnimationFrame(frame)});
})();
</script>
<?php include __DIR__ . '/media/player.php'; ?>
<script src="assets/js/page-transition.js" defer></script>
</body>
</html>
