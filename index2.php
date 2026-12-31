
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
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap');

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

/* KOI POND (hero background) */
.hero{overflow:hidden}
#koiCanvas{position:absolute;inset:0;width:100%;height:100%;z-index:1;display:block;cursor:crosshair}
.hero-content{text-shadow:0 2px 24px rgba(8,11,22,.9)}
.koi-hud{position:absolute;left:8%;right:8%;bottom:56px;z-index:3;display:flex;flex-wrap:wrap;align-items:center;gap:8px 22px;font-family:'JetBrains Mono',ui-monospace,monospace;font-size:11px;color:var(--muted);letter-spacing:.04em;pointer-events:none}
.koi-hud b{color:#e8b830;font-weight:400}
.koi-hud button{pointer-events:auto;background:rgba(8,11,22,.6);border:1px solid #ffffff22;color:var(--muted);border-radius:8px;padding:7px 12px;font-size:11px;cursor:pointer;transition:.3s}
.koi-hud button:hover,.koi-hud button.on{color:#e8b830;border-color:#e8b830}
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

    <canvas id="koiCanvas" aria-hidden="true"></canvas>

    <div class="koi-hud">
        <span>Click anywhere to feed the koi.</span>
        <span><b id="koiCnt">0</b> koi swimming</span>
        <button type="button" id="koiMus">♪ music: off</button>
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
(function(){

const cv=document.getElementById('koiCanvas'),hero=cv.parentElement,ctx=cv.getContext('2d');
const FONT='"JetBrains Mono","Fira Code",ui-monospace,Menlo,Consolas,monospace';
let W,H,dpr;
function rs(){dpr=Math.min(devicePixelRatio||1,2);W=hero.clientWidth;H=hero.clientHeight;cv.width=W*dpr;cv.height=H*dpr;ctx.setTransform(dpr,0,0,dpr,0,0);}
rs();new ResizeObserver(rs).observe(hero);
const R=Math.random,TAU=Math.PI*2;
const COL={w:'#f4f1e8',r:'#e8372b',k:'#5a5a68',g:'#f0b72f',o:'#f08a2a'};
const PAT={kohaku:'rrwwrrrwwrww',sanke:'wrrwkwrrwkww',showa:'kkrkwkrrkwrk',ogon:'gggggggggggg',bekko:'wwkwwwkkwwkw'};
const G=12,WC=[2,3,4,4,4,3,3,2,2,1,1,1],GL='.:+=/\\*-';
const COLB={w:[236,232,222],r:[214,32,58],k:[60,60,72],g:[230,183,48],o:[200,102,30]},COLS={};
for(const k in COLB){COLS[k]=[];for(let l=0;l<5;l++){const q=.72+.07*l;COLS[k].push('rgb('+COLB[k].map(v=>Math.min(255,Math.round(v*q))).join(',')+')');}}
function hh(a,b,c){const v=Math.sin(a*127.1+b*311.7+c*74.7)*43758.5453;return v-Math.floor(v);}
let grid=null;
function buildGrid(){grid=document.createElement('canvas');grid.width=W*dpr;grid.height=H*dpr;grid.w=W;grid.h=H;const g=grid.getContext('2d');g.scale(dpr,dpr);g.fillStyle='rgba(130,160,180,.09)';for(let x=0;x<W;x+=G)for(let y=0;y<H;y+=G)g.fillRect(x,y,1,1);}
const N=14;
const fish=[],food=[],ripples=[],parts=[],bubbles=[],motes=[];
const mouse={x:-999,y:-999,t:0};
const types=['kohaku','sanke','showa','ogon','bekko','kohaku','sanke','showa','ogon','kohaku','bekko','sanke','showa','ogon'];
function glyph(a){a=((a%Math.PI)+Math.PI)%Math.PI;return a<.39||a>2.75?'-':a<1.18?'\\':a<1.96?'|':'/';}
function mk(i,cnt){
  const depth=.55+R()*.55,size=.85+R()*.3,cell=G*size,ang=R()*TAU,x=R()*W,y=R()*H;
  const f={type:types[i%types.length],pat:PAT[types[i%types.length]],depth,cell,ang,x,y,speed:30,base:(26+R()*30)*depth,
    ph:R()*TAU,seed:R()*100,amp:.7+R()*.5,shy:R()<.6,group:i<5?0:-1,scatter:0,sa:0,size,ov:R()<.4,rip:R(),pts:[]};
  const sp=cell*.75;for(let k=0;k<N;k++)f.pts.push({x:x-Math.cos(ang)*sp*k,y:y-Math.sin(ang)*sp*k});
  return f;
}
function init(){fish.length=0;const n=W<700?9:14;for(let i=0;i<n;i++)fish.push(mk(i,n));
  document.getElementById('koiCnt').textContent=fish.length;
  bubbles.length=0;for(let i=0;i<20;i++)bubbles.push({x:R()*W,y:R()*H,s:8+R()*16,w:R()*TAU,c:R()<.5?'o':'.'});
  motes.length=0;for(let i=0;i<70;i++)motes.push({x:R()*W,y:R()*H,vx:(R()-.5)*6,vy:(R()-.5)*6,c:R()<.5?'.':',',a:.1+R()*.3});}
init();
function adiff(a,b){let d=b-a;while(d>Math.PI)d-=TAU;while(d<-Math.PI)d+=TAU;return d;}
function burst(x,y,n,ch){for(let i=0;i<n;i++){const a=R()*TAU,s=10+R()*30;parts.push({x,y,vx:Math.cos(a)*s,vy:Math.sin(a)*s,life:.8+R()*.8,max:1.6,ch:ch||'*',c:'#e8b830'});}}
function ripple(x,y,max,str){ripples.push({x,y,r:2,max:max||90,age:0,str:str||1});}
let batchId=0;
function feed(x,y){
  ripple(x,y,110,1);
  const bid=++batchId;
  for(let i=0;i<7;i++)food.push({x:x+(R()-.5)*40,y:y+(R()-.5)*30,vy:10+R()*10,life:12+R()*3,ch:'.,*:'[i%4],hover:R()*2.5+1.5,b:bid});
  // only the 2-3 nearest koi come for this food
  const near=fish.map(f=>({f,d:Math.hypot(f.x-x,f.y-y)})).sort((a,b)=>a.d-b.d).slice(0,2+Math.floor(R()*2));
  near.forEach(o=>{o.f.fb=bid;});
  fish.forEach(f=>{const d=Math.hypot(f.x-x,f.y-y);if(d<110){f.scatter=1.1;f.sa=Math.atan2(f.y-y,f.x-x);}});
}
hero.addEventListener('pointerdown',e=>{if(e.target.closest('a,button,input'))return;const r=hero.getBoundingClientRect();feed(e.clientX-r.left,e.clientY-r.top);});
hero.addEventListener('pointermove',e=>{const r=hero.getBoundingClientRect();mouse.x=e.clientX-r.left;mouse.y=e.clientY-r.top;const n=performance.now();if(n-mouse.t>260){mouse.t=n;ripple(mouse.x,mouse.y,40,.5);}});
hero.addEventListener('pointerleave',()=>{mouse.x=mouse.y=-999;});
function update(f,dt,t){
  let des=f.ang+(Math.sin(t*.4+f.seed)+Math.sin(t*.9+f.seed*2))*.5,tsp=f.base,eating=false;
  // group cohesion
  if(f.group===0){const l=fish[0];if(l!==f){const d=Math.hypot(l.x-f.x,l.y-f.y);if(d>110){des=Math.atan2(l.y-f.y,l.x-f.x);tsp=l.speed*(1+Math.min(d/400,.6));}}}
  // mouse
  const md=Math.hypot(mouse.x-f.x,mouse.y-f.y);
  if(md<130&&f.shy){des=Math.atan2(f.y-mouse.y,f.x-mouse.x);tsp=f.base*2;}
  else if(!f.shy&&md>50&&md<260&&!food.length){des=Math.atan2(mouse.y-f.y,mouse.x-f.x);tsp=f.base*1.3;}
  // food
  if(f.fb&&!food.some(o=>o.b===f.fb))f.fb=null;
  if(f.fb&&f.scatter<=0){let b=null,bd=1e9;for(const o of food){if(o.b!==f.fb)continue;const d=Math.hypot(o.x-f.x,o.y-f.y);if(d<bd){bd=d;b=o;}}
    if(b){des=Math.atan2(b.y-f.y,b.x-f.x);tsp=f.base*(bd>40?2.4:1);eating=true;
      if(bd<11){food.splice(food.indexOf(b),1);burst(b.x,b.y,6,'.');ripple(b.x,b.y,36,.6);}}}
  if(f.scatter>0){f.scatter-=dt;des=f.sa+Math.sin(t*6+f.seed)*.3;tsp=f.base*3.2;}
  // edges
  const m=70;let ex=0,ey=0;if(f.x<m)ex=1;if(f.x>W-m)ex=-1;if(f.y<m)ey=1;if(f.y>H-m)ey=-1;
  if(ex||ey){des=Math.atan2(ey||Math.sin(f.ang)*.3,ex||Math.cos(f.ang)*.3);}
  f.ang+=Math.max(-2.4*dt,Math.min(2.4*dt,adiff(f.ang,des)*3*dt));
  f.speed+=(tsp-f.speed)*Math.min(1,dt*2);
  // current
  const cx=Math.sin(f.y*.006+t*.3)*7,cy=Math.cos(f.x*.005+t*.25)*5;
  f.x+=(Math.cos(f.ang)*f.speed+cx)*dt;f.y+=(Math.sin(f.ang)*f.speed+cy)*dt;
  f.x=Math.max(-20,Math.min(W+20,f.x));f.y=Math.max(-20,Math.min(H+20,f.y));
  f.ph+=dt*(3+f.speed*.07);
  f.rip-=dt;if(f.rip<0){f.rip=.9+R()*.8;if(f.speed>f.base*.8)ripple(f.x,f.y,30+f.cell*2,.35*f.depth);}
  const p=f.pts,sp=f.cell*.75;p[0].x=f.x;p[0].y=f.y;
  for(let i=1;i<N;i++){let dx=p[i-1].x-p[i].x,dy=p[i-1].y-p[i].y,d=Math.hypot(dx,dy)||1;p[i].x=p[i-1].x-dx/d*sp;p[i].y=p[i-1].y-dy/d*sp;}
  if(f.speed>f.base*.7&&R()<dt*6)parts.push({x:p[N-1].x,y:p[N-1].y,vx:0,vy:0,life:1.3,max:1.3,ch:'.',c:'#6b7782'});
}
function cellAt(map,x,y,c,g,lv,kind){const gx=Math.round(x/G),gy=Math.round(y/G),key=gx*100003+gy;if(!map.has(key))map.set(key,{x:gx*G,y:gy*G,c,g,lv,kind});}
function hw(u){return (u<.14?.45+u/.14*.85:u<.34?1.3+(u-.14)/.2*.55:u<.75?1.85-(u-.34)/.41*1.15:.7-(u-.75)/.25*.25)*.8;}
function nz(f,a,b,o){return Math.sin(a*5+f.seed+o)+Math.sin(b*4-a*3+f.seed*1.7+o)+.7*Math.sin((a+b)*6+f.seed*.6+o);}
function colorAt(f,u,v){
  const n=nz(f,u,v,0),m=nz(f,u,v,9);
  switch(f.type){
    case'kohaku':return n>.45?'r':'w';
    case'sanke':return m>1.25?'k':n>.55?'r':'w';
    case'showa':return (m>.9&&u<.5)?'w':n>-.3?'r':'k';
    case'bekko':return m>.85?'k':'w';
    default:return f.ov?'o':'g';}
}
function sampleSp(dp,tg,u){const t=Math.min(u,.999)*(N-1),i=Math.floor(t),r=t-i,a=dp[i],b=dp[i+1],ta=tg[i],tb=tg[i+1];
  let tx=ta[0]+(tb[0]-ta[0])*r,ty=ta[1]+(tb[1]-ta[1])*r;const d=Math.hypot(tx,ty)||1;return{x:a.x+(b.x-a.x)*r,y:a.y+(b.y-a.y)*r,tx:tx/d,ty:ty/d};}
function drawFish(f){
  const cs=f.cell,p=f.pts,base=.5+.5*(f.depth-.55)/.55,dp=[],tg=[],map=new Map(),sz=f.size;
  for(let i=0;i<N;i++){const a=p[Math.max(i-1,0)],b=p[Math.min(i+1,N-1)];let tx=a.x-b.x,ty=a.y-b.y,d=Math.hypot(tx,ty)||1;tx/=d;ty/=d;
    const w=Math.sin(f.ph-i*.55)*f.amp*(i/N)*cs*(.5+f.speed*.02);tg.push([tx,ty]);dp.push({x:p[i].x-ty*w,y:p[i].y+tx*w});}
  const Lc=(N-1)*.75*sz;
  // body: dense fill of the koi silhouette in body-space, snapped to the grid
  for(let u=0;u<=1;u+=.45/Lc){const q=sampleSp(dp,tg,u),h=hw(u)*sz,px=-q.ty,py=q.tx;
    for(let v=-h;v<=h+.01;v+=.45){const vn=h?v/h:0,c=colorAt(f,u,vn);
      let lv=Math.floor(hh(Math.round(u*Lc),Math.round(v*2),f.seed)*3);if(f.type==='ogon')lv=Math.min(4,lv+Math.round((1-Math.abs(vn))*2));
      cellAt(map,q.x+px*v*G,q.y+py*v*G,c,GL[Math.floor(hh(Math.round(v*2),Math.round(u*Lc),f.seed+5)*GL.length)],lv,0);}}
  // pectoral + pelvic fins
  for(const [uu,len] of[[.24,3],[.6,2]]){const q=sampleSp(dp,tg,uu),h=hw(uu)*sz,px=-q.ty,py=q.tx;
    for(const s of[-1,1]){const fl=1+(Math.sin(f.ph*.5+s*1.3)*.5+.5)*.5;
      for(let j=1;j<=len;j++){const o=(h*G+j*G*.5*fl)*s;
        cellAt(map,q.x+px*o-q.tx*j*G*.75,q.y+py*o-q.ty*j*G*.75,'k',glyph(Math.atan2(-q.ty*.7+py*s*.6,-q.tx*.7+px*s*.6)),2,1);}}}
  // forked tail
  {const q=sampleSp(dp,tg,1),px=-q.ty,py=q.tx,rows=[[0],[-.7,.7],[-1.3,-.6,.6,1.3],[-1.9,-1.2,1.2,1.9]];
    for(let j=1;j<=4;j++){const sw=Math.sin(f.ph-(N+j)*.55)*cs*.6*j*f.amp*.5,bx=q.x-q.tx*G*.8*j+px*sw,by=q.y-q.ty*G*.8*j+py*sw;
      for(const e of rows[j-1])cellAt(map,bx+px*e*G*.8,by+py*e*G*.8,'k',glyph(Math.atan2(q.ty,q.tx)+e*.5),1,1);}}
  ctx.font=(G*.62)+'px '+FONT;
  for(const c of map.values()){
    ctx.globalAlpha=c.kind?base*.85:base;
    ctx.fillStyle=c.kind?'#6a6a76':COLS[c.c][c.lv];
    ctx.fillRect(c.x-G/2+1,c.y-G/2+1,G-2,G-2);
    ctx.fillStyle=(c.kind||c.c==='k')?'rgba(255,255,255,.5)':'rgba(0,0,0,.34)';
    ctx.fillText(c.g,c.x,c.y+.5);}
  // white eyes
  ctx.globalAlpha=Math.min(1,base+.2);ctx.fillStyle='#fff';
  {const q=sampleSp(dp,tg,.1),h=hw(.1)*sz,px=-q.ty,py=q.tx;for(const s of[-1,1]){ctx.beginPath();ctx.arc(q.x+px*s*h*G*.85,q.y+py*s*h*G*.85,G*.17,0,TAU);ctx.fill();}}
  ctx.globalAlpha=1;
}
function drawWorld(t,dt){
  ctx.clearRect(0,0,W,H);if(!grid||grid.w!==W||grid.h!==H)buildGrid();ctx.drawImage(grid,0,0,W,H);
  ctx.font='12px '+FONT;
  // caustic light
  for(let y=0;y<H;y+=22)for(let x=0;x<W;x+=22){
    const v=Math.sin(x*.013+t*.6)+Math.sin(y*.017-t*.5)+Math.sin((x+y)*.01+t*.3);
    if(v>1.6){ctx.globalAlpha=Math.min(.3,(v-1.6)*.1);ctx.fillStyle='#5fa3c4';ctx.fillText(v>2.3?':':'.',x,y);}}
  // motes
  ctx.fillStyle='#9cc7d8';
  for(const m of motes){m.x+=(m.vx+Math.sin(t*.3+m.y*.01)*4)*dt;m.y+=(m.vy+Math.cos(t*.3+m.x*.01)*3)*dt;
    if(m.x<0)m.x=W;if(m.x>W)m.x=0;if(m.y<0)m.y=H;if(m.y>H)m.y=0;ctx.globalAlpha=m.a;ctx.fillText(m.c,m.x,m.y);}
  // ripples
  ctx.fillStyle='#8fc4d8';
  for(let i=ripples.length-1;i>=0;i--){const r=ripples[i];r.age+=dt;r.r+=dt*(36+r.max*.25);
    if(r.r>r.max){ripples.splice(i,1);continue;}
    const a=(1-r.r/r.max)*.6*r.str,n=Math.max(8,Math.floor(r.r*TAU/11));ctx.globalAlpha=a;
    for(let k=0;k<n;k++){const an=k/n*TAU;ctx.fillText(r.r<r.max*.5?'o':'.',r.x+Math.cos(an)*r.r,r.y+Math.sin(an)*r.r*.8);}}
  // depth-sorted fish
  fish.sort((a,b)=>a.depth-b.depth);
  for(const f of fish)update(f,dt,t);
  for(const f of fish)drawFish(f);
  // food
  ctx.font='13px '+FONT;
  for(let i=food.length-1;i>=0;i--){const o=food[i];o.life-=dt;o.hover-=dt;if(o.hover>0)o.y+=o.vy*dt;o.x+=Math.sin(t*2+i)*4*dt;
    if(o.life<=0){burst(o.x,o.y,5,'.');food.splice(i,1);continue;}
    ctx.globalAlpha=Math.min(1,o.life);ctx.fillStyle='#e8b830';ctx.fillText(o.ch,o.x,o.y);}
  // bubbles
  ctx.font='11px '+FONT;ctx.fillStyle='#b9e0ee';
  for(const b of bubbles){b.y-=b.s*dt;b.x+=Math.sin(t+b.w)*10*dt;if(b.y<-10){b.y=H+10;b.x=R()*W;}ctx.globalAlpha=.35;ctx.fillText(b.c,b.x,b.y);}
  // particles
  for(let i=parts.length-1;i>=0;i--){const q=parts[i];q.life-=dt;if(q.life<=0){parts.splice(i,1);continue;}q.x+=q.vx*dt;q.y+=q.vy*dt;q.vx*=.96;q.vy*=.96;
    ctx.globalAlpha=q.life/q.max;ctx.fillStyle=q.c;ctx.fillText(q.ch,q.x,q.y);}
  ctx.globalAlpha=1;
}
ctx.textAlign='center';ctx.textBaseline='middle';
let vis=true;new IntersectionObserver(es=>{vis=es[0].isIntersecting;}).observe(hero);
let last=performance.now();
function loop(now){const dt=Math.min(.05,(now-last)/1000);last=now;ctx.textAlign='center';ctx.textBaseline='middle';if(vis&&W&&H)drawWorld(now/1000,dt);requestAnimationFrame(loop);}
requestAnimationFrame(loop);
// ambient music (generated)
let ac=null,mt=null;const SC=[293.66,329.63,369.99,440,493.88,587.33,659.25];
function note(){const t=ac.currentTime,o=ac.createOscillator(),g=ac.createGain(),low=R()<.25;
  o.type='sine';o.frequency.value=low?SC[Math.floor(R()*3)]/2:SC[Math.floor(R()*SC.length)];
  g.gain.setValueAtTime(0,t);g.gain.linearRampToValueAtTime(low?.06:.045,t+.08);g.gain.exponentialRampToValueAtTime(.0005,t+3.2);
  o.connect(g);g.connect(ac.destination);o.start(t);o.stop(t+3.3);}
const mb=document.getElementById('koiMus');
mb.addEventListener('click',()=>{
  try{
    if(mt){clearInterval(mt);mt=null;mb.textContent='♪ music: off';mb.classList.remove('on');return;}
    ac=ac||new (window.AudioContext||window.webkitAudioContext)();ac.resume();note();mt=setInterval(note,1700);
    mb.textContent='♪ music: on';mb.classList.add('on');
  }catch(e){}
});

})();
</script>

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
