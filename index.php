<?php
require_once __DIR__ . '/includes/db.php';
$announcements = $conn->query('SELECT title, message, created_at FROM announcements ORDER BY created_at DESC LIMIT 3');
$publicTrains = $conn->query('SELECT t.id, t.name, t.from_station, t.to_station, t.departure_time, t.seats, GROUP_CONCAT(CONCAT(c.class_name, ": BDT ", FORMAT(c.fare, 0)) ORDER BY c.fare SEPARATOR ", ") AS classes FROM trains t LEFT JOIN train_classes c ON c.train_id = t.id GROUP BY t.id, t.name, t.from_station, t.to_station, t.departure_time, t.seats ORDER BY t.from_station, t.to_station, t.name');


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="TrackTicket" - Your journey, simplified. Book and manage train tickets online.">
<title>TrackTicket | Your Journey Starts Here</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
:root {
    --navy:#102b57;
    --deep:#06152e;
    --teal:#3478f6;
    --text:#142b4e;
    --muted:#61738e;
    --bg:#eef3fc;
    --line:#dce6f5
}
* {
    box-sizing:border-box
}
html {
    scroll-behavior:smooth
}
body {
    margin:0;
    font-family:'DM Sans',sans-serif;
    color:var(--text);
    background:var(--bg)
}
a {
    text-decoration:none;
    color:inherit
}
button,a {
    transition:.2s ease
}
 .container {
    width:min(1160px,calc(100% - 40px));
    margin:auto
}
header {
    background:white;
    position:sticky;
    top:0;
    z-index:20;
    border-bottom:1px solid #edf0f4
}
.nav {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    min-height:78px
}
.logo {
    font-family:Manrope,sans-serif;
    font-size:24px;
    font-weight:800;
    color:var(--navy);
    letter-spacing:-1px;
    white-space:nowrap
}
.logo i {
    color:var(--teal);
    margin-right:8px
}
.logo small {
    font-size:10px;
    color:#718096;
    letter-spacing:2px;
    display:block;
    margin-left:37px;
    margin-top:-5px
}
.navlinks {
    display:flex;
    align-items:center;
    gap:27px;
    font-weight:600;
    font-size:14px
}
.navlinks a:hover {
    color:#3478f6
}
.nav-actions {
    display:flex;
    gap:10px;
    align-items:center
}
.btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:9px;
    padding:13px 22px;
    border-radius:9px;
    font-size:14px;
    font-weight:700;
    border:1px solid transparent;
    cursor:pointer
}
.btn-outline {
    border-color:#d9e2eb;
    color:var(--navy);
    background:white
}
.btn-outline:hover {
    border-color:var(--teal);
    color:#205bd0
}
.btn-teal {
    background:var(--teal);
    color:#ffffff
}
.btn-teal:hover {
    background:#205bd0;
    transform:translateY(-2px)
}
.btn-light {
    background:#fff;
    color:var(--navy)
}
.btn-light:hover {
    background:#e8f0ff
}
.mobile-nav {
    display:none
}
.hero {
    position:relative;
    min-height:570px;
    display:flex;
    align-items:center;
    color:white;
    overflow:hidden;
    background:linear-gradient(90deg,rgba(3,13,35,.97) 0%,rgba(9,33,79,.90) 48%,rgba(13,48,105,.38) 100%),url('https://images.unsplash.com/photo-1474487548417-781cb71495f3?auto=format&fit=crop&w=2000&q=85') center/cover no-repeat
}
.hero:after {
    content:'';
    position:absolute;
    bottom:0;
    left:0;
    right:0;
    height:100px;
    background:linear-gradient(transparent,rgba(3,13,35,.40));
    pointer-events:none
}
.hero-inner {
    position:relative;
    z-index:1;
    padding:105px 0 115px
}
.eyebrow {
    display:inline-flex;
    align-items:center;
    gap:9px;
    color:#9dc3ff;
    font-size:12px;
    font-weight:800;
    letter-spacing:2.5px;
    text-transform:uppercase
}
.eyebrow:before {
    content:'';
    width:25px;
    height:2px;
    background:var(--teal)
}
h1,h2,h3 {
    font-family:Manrope,sans-serif
}
h1 {
    font-size:clamp(42px,5.4vw,72px);
    line-height:1.12;
    letter-spacing:-2.5px;
    max-width:730px;
    margin:23px 0
}
h1 span {
    color:#59dfd0
}
.hero p {
    font-size:17px;
    line-height:1.8;
    color:#d7e4ef;
    max-width:510px;
    margin:0 0 30px
}
.hero-buttons {
    display:flex;
    gap:13px;
    flex-wrap:wrap
}
.hero-note {
    display:flex;
    gap:23px;
    margin-top:40px;
    color:#d6e4ec;
    font-size:13px;
    flex-wrap:wrap
}
.hero-note i {
    color:#8bb8ff;
    margin-right:8px
}
.booking-bar {
    position:relative;
    z-index:2;
    margin-top:-55px
}
.booking-panel {
    background:#fff;
    box-shadow:0 18px 50px rgba(14,38,62,.12);
    border:1px solid #eaf0f4;
    border-radius:16px;
    padding:27px 30px
}
.panel-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:18px
}
.panel-top h3 {
    margin:0;
    font-size:18px;
    color:var(--navy)
}
.panel-top span {
    font-size:12px;
    color:var(--muted)
}
.search-grid {
    display:grid;
    grid-template-columns:1fr 1fr 1fr auto;
    gap:13px
}
.field {
    border:1px solid var(--line);
    border-radius:10px;
    padding:13px 15px;
    min-width:0
}
.field label {
    display:block;
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:1px;
    font-weight:800;
    color:#77879b;
    margin-bottom:8px
}
.field input {
    width:100%;
    border:0;
    outline:0;
    color:var(--navy);
    font-size:15px;
    font-family:inherit;
    background:transparent
}
.search-grid button {
    min-height:75px;
    white-space:nowrap
}
.search-help {
    font-size:12px;
    color:#7b899a;
    margin:13px 0 0
}
.search-help i {
    color:var(--teal)
}
.section {
    padding:94px 0
}
.section-head {
    text-align:center;
    margin-bottom:43px
}
.section-head .kicker {
    font-size:12px;
    color:#3478f6;
    font-weight:800;
    letter-spacing:2px;
    text-transform:uppercase
}
.section-head h2 {
    font-size:clamp(29px,3vw,40px);
    letter-spacing:-1.2px;
    margin:13px 0;
    color:var(--navy)
}
.section-head p {
    color:var(--muted);
    max-width:580px;
    margin:auto;
    line-height:1.7
}
.features {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:23px
}
.feature {
    padding:34px 29px;
    border:1px solid var(--line);
    border-radius:16px;
    background:white;
    transition:.25s
}
.feature:hover {
    transform:translateY(-6px);
    box-shadow:0 18px 35px rgba(16,38,63,.08)
}
.feature-icon {
    display:grid;
    place-items:center;
    width:58px;
    height:58px;
    background:#e7efff;
    color:#079d8c;
    border-radius:13px;
    font-size:23px;
    margin-bottom:25px
}
.feature h3 {
    color:var(--navy);
    font-size:19px;
    margin:0 0 10px
}
.feature p {
    color:var(--muted);
    font-size:14px;
    line-height:1.8;
    margin:0
}
.steps {
    background:#ecf3f8
}
.steps-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:24px
}
.step {
    text-align:center;
    padding:10px 20px
}
.number {
    display:grid;
    place-items:center;
    margin:0 auto 18px;
    width:54px;
    height:54px;
    border-radius:50%;
    background:var(--navy);
    color:#fff;
    font-weight:800
}
.step h3 {
    color:var(--navy);
    font-size:18px
}
.step p {
    font-size:14px;
    line-height:1.7;
    color:var(--muted)
}
.announcements {
    background:#fff
}
.notice-list {
    max-width:850px;
    margin:auto;
    display:grid;
    gap:13px
}
.notice {
    display:flex;
    gap:15px;
    background:#f6fafc;
    border:1px solid var(--line);
    border-radius:12px;
    padding:20px
}
.notice>i {
    color:#3478f6;
    margin-top:3px
}
.notice strong {
    color:var(--navy)
}
.notice p {
    margin:7px 0;
    color:var(--muted);
    line-height:1.6;
    white-space:pre-wrap
}
.notice time {
    font-size:12px;
    color:#8190a0
}
.empty {
    text-align:center;
    color:var(--muted);
    padding:22px
}
.cta {
    background:var(--navy);
    color:white;
    text-align:center;
    padding:70px 20px
}
.cta h2 {
    font-size:clamp(27px,3vw,39px);
    margin:0 0 12px
}
.cta p {
    color:#bdcedc;
    margin:0 0 25px
}
footer {
    background:var(--deep);
    color:#d7e2ed;
    padding:35px 0
}
.footer-inner {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:18px;
    flex-wrap:wrap
}
.footer-inner small {
    color:#91a2b4
}
.footer-links {
    display:flex;
    gap:19px;
    font-size:13px
}
.footer-links a:hover {
    color:#65e0d4
}
@media(max-width:950px) {
    .navlinks {
    display:none
}
.search-grid {
    grid-template-columns:1fr 1fr
}
.search-grid button {
    min-height:55px
}
.hero {
    min-height:530px
}
.features {
    gap:14px
}
}
@media(max-width:650px) {
    .container {
    width:min(100% - 28px,1160px)
}
.nav {
    min-height:69px
}
.logo {
    font-size:21px
}
.logo small {
    font-size:8px
}
.nav-actions .btn {
    padding:10px 11px;
    font-size:12px
}
.nav-actions .btn-outline {
    display:none
}
.hero {
    min-height:540px;
    background-position:60% center
}
.hero-inner {
    padding:75px 0 90px
}
h1 {
    letter-spacing:-1.4px
}
.hero p {
    font-size:15px
}
.hero-note {
    gap:13px
}
.booking-panel {
    padding:20px
}
.panel-top {
    align-items:start;
    flex-direction:column
}
.search-grid {
    grid-template-columns:1fr
}
.features,.steps-grid {
    grid-template-columns:1fr
}
.section {
    padding:67px 0
}
.footer-inner {
    flex-direction:column;
    text-align:center
}
}

/* Public route directory */
.routes-section{background:#f7faff}.routes-toolbar{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:25px}.route-filter{width:min(390px,100%);border:1px solid var(--line);border-radius:11px;padding:14px 17px;font:inherit;background:#fff}.routes-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}.route-card{background:#fff;border:1px solid #dde7f4;border-radius:18px;padding:24px;box-shadow:0 8px 26px rgba(16,43,87,.04);display:flex;flex-direction:column;gap:15px}.route-card h3{font-size:19px;margin:0;color:var(--navy)}.route-path{font-size:15px;font-weight:700;color:#244a7c}.route-path i{color:var(--teal);padding:0 5px}.route-meta{display:flex;gap:12px;flex-wrap:wrap;font-size:13px;color:#627590}.route-classes{font-size:13px;line-height:1.7;color:#51647d;background:#f3f7fc;padding:12px;border-radius:10px;flex:1}.route-card .btn{width:100%}.route-empty{text-align:center;color:var(--muted);padding:28px}.public-note{font-size:13px;color:var(--muted);line-height:1.6}@media(max-width:950px){.routes-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:650px){.routes-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<header><div class="container nav">
<a class="logo" href="index.php"><i class="fa-solid fa-train-subway"></i>OTTMS<small>RAILWAY BOOKING</small></a>
<nav class="navlinks" aria-label="Main navigation"><a href="#home">Home</a><a href="#routes">Train Routes</a><a href="#features">Why OTTMS</a><a href="#how-it-works">How It Works</a><a href="#announcements">Updates</a></nav>
<div class="nav-actions"><a class="btn btn-outline" href="admin/login.php">Admin Login</a><a class="btn btn-teal" href="users/login.php"><i class="fa-regular fa-user"></i> User Login</a></div>
</div></header>
<main>
<section class="hero" id="home"><div class="container hero-inner">
<div class="eyebrow">Travel made simple</div>
<h1>Your next journey <br>starts <span>right here.</span></h1>
<p>Discover a smoother way to travel. Explore train routes, manage bookings and keep your journey details in one place.</p>
<div class="hero-buttons"><a href="users/register.php" class="btn btn-teal"><i class="fa-solid fa-ticket"></i> Get Started <i class="fa-solid fa-arrow-right"></i></a><a href="users/login.php" class="btn btn-light">Already a member? Login</a></div>
<div class="hero-note"><span><i class="fa-solid fa-check-circle"></i> Easy booking</span><span><i class="fa-solid fa-check-circle"></i> Digital tickets</span><span><i class="fa-solid fa-check-circle"></i> Simple management</span></div>
</div></section>
<section class="section routes-section" id="routes"><div class="container">
<div class="section-head"><div class="kicker">Explore the network</div><h2>Trains & routes</h2><p>Browse the train routes and travel classes currently listed in OTTMS. Login or register to book tickets.</p></div>
<div class="routes-toolbar"><input id="routeFilter" class="route-filter" type="search" placeholder="Search train, departure or destination" aria-label="Filter train routes"><span class="public-note">Route details are project data, not a live railway timetable.</span></div>
<div class="routes-grid" id="routesGrid">
<?php if ($publicTrains && $publicTrains->num_rows > 0): ?>
<?php while ($train = $publicTrains->fetch_assoc()): ?>
<article class="route-card" data-route="<?= htmlspecialchars(strtolower($train['name'].' '.$train['from_station'].' '.$train['to_station']), ENT_QUOTES, 'UTF-8') ?>">
<h3><i class="fa-solid fa-train" style="color:#3478f6;margin-right:9px"></i><?= htmlspecialchars($train['name'], ENT_QUOTES, 'UTF-8') ?></h3>
<div class="route-path"><?= htmlspecialchars($train['from_station'], ENT_QUOTES, 'UTF-8') ?> <i class="fa-solid fa-arrow-right"></i> <?= htmlspecialchars($train['to_station'], ENT_QUOTES, 'UTF-8') ?></div>
<div class="route-meta"><span><i class="fa-regular fa-clock"></i> <?= htmlspecialchars(substr($train['departure_time'],0,5), ENT_QUOTES, 'UTF-8') ?></span><span><i class="fa-solid fa-chair"></i> <?= (int)$train['seats'] ?> listed seats</span></div>
<div class="route-classes"><strong>Classes & demo fares</strong><div><?= htmlspecialchars($train['classes'] ?: 'Classes not added yet', ENT_QUOTES, 'UTF-8') ?></div></div>
<a class="btn btn-teal" href="users/login.php">Login to book <i class="fa-solid fa-arrow-right"></i></a>
</article>
<?php endwhile; ?>
<?php else: ?><p class="route-empty">No trains have been added yet. An admin can add trains from the dashboard.</p><?php endif; ?>
</div><p class="route-empty" id="filterEmpty" hidden>No routes match your search.</p>
</div></section>
<script>document.getElementById('routeFilter').addEventListener('input',function(){const q=this.value.trim().toLowerCase();let visible=0;document.querySelectorAll('.route-card').forEach(card=>{const match=card.dataset.route.includes(q);card.hidden=!match;if(match)visible++});document.getElementById('filterEmpty').hidden=visible>0||!document.querySelector('.route-card');});</script>
<section class="section" id="features"><div class="container"><div class="section-head"><div class="kicker">Why travel with us</div><h2>Everything you need for a better journey</h2><p>Simple tools to make train ticket booking and journey management more convenient.</p></div>
<div class="features"><article class="feature"><div class="feature-icon"><i class="fa-regular fa-calendar-check"></i></div><h3>Easy Ticket Booking</h3><p>Find train options and manage your ticket booking process in a few simple steps.</p></article><article class="feature"><div class="feature-icon"><i class="fa-solid fa-route"></i></div><h3>Routes & Classes</h3><p>Explore available routes and travel classes to choose an option that suits your journey.</p></article><article class="feature"><div class="feature-icon"><i class="fa-solid fa-file-pdf"></i></div><h3>Digital Tickets</h3><p>Access downloadable tickets with convenient digital booking information.</p></article></div>
</div></section>
<section class="section steps" id="how-it-works"><div class="container"><div class="section-head"><div class="kicker">Three easy steps</div><h2>How OTTMS works</h2><p>Get ready for your journey with a straightforward booking experience.</p></div><div class="steps-grid"><div class="step"><div class="number">01</div><h3>Create your account</h3><p>Register or log in to access train booking features.</p></div><div class="step"><div class="number">02</div><h3>Find your train</h3><p>Browse available trains, routes and travel classes.</p></div><div class="step"><div class="number">03</div><h3>Manage your ticket</h3><p>Complete the demo booking flow and access your ticket.</p></div></div></div></section>
<section class="section announcements" id="announcements"><div class="container"><div class="section-head"><div class="kicker">Stay informed</div><h2>Latest announcements</h2><p>News and updates from the OTTMS administration.</p></div><div class="notice-list">
<?php if ($announcements && $announcements->num_rows > 0): ?>
<?php while ($a = $announcements->fetch_assoc()): ?>
<article class="notice"><i class="fa-solid fa-bullhorn"></i><div><strong><?= htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8') ?></strong><p><?= htmlspecialchars($a['message'], ENT_QUOTES, 'UTF-8') ?></p><time><?= htmlspecialchars(date('M j, Y', strtotime($a['created_at'])), ENT_QUOTES, 'UTF-8') ?></time></div></article>
<?php endwhile; ?>
<?php else: ?><p class="empty">No announcements at the moment. Check back soon.</p><?php endif; ?>
</div></div></section>
<section class="cta"><h2>Ready for your next adventure?</h2><p>Create an account and get started with OTTMS today.</p><a class="btn btn-teal" href="users/register.php">Create a free account <i class="fa-solid fa-arrow-right"></i></a></section>
</main>
<footer><div class="container footer-inner"><div><strong><i class="fa-solid fa-train-subway" style="color:#7db0ff"></i> OTTMS</strong><br><small>Online Train Ticket Management System · Academic project</small></div><div class="footer-links"><a href="#home">Home</a><a href="users/login.php">User Login</a><a href="admin/login.php">Admin Login</a></div><small>© <?= date('Y') ?> OTTMS</small></div></footer>

</body>
</html>
