<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

$pageTitle = 'About Us';
?>

<div class="section about-hero">
    <div class="container text-center">
        <h2 class="section-title" data-subtitle="WHO WE ARE">ABOUT AXN ESPORTS</h2>
        <p class="section-subtitle">Your ultimate destination for competitive esports tournaments and community engagement.</p>
        <img src="assets/images/esports-hero.png" alt="AXN Esports" class="hero-image">
    </div>
</div>

<div class="section about-mission">
    <div class="container">
        <div class="mission-wrapper">
            <div class="mission-item">
                <i class="fas fa-bullseye"></i>
                <h3>Our Mission</h3>
                <p>To provide a fair, fun, and competitive platform for esports enthusiasts around the globe.</p>
            </div>
            <div class="mission-item">
                <i class="fas fa-eye"></i>
                <h3>Our Vision</h3>
                <p>To become the leading esports hub where gamers can compete, connect, and grow together.</p>
            </div>
            <div class="mission-item">
                <i class="fas fa-heart"></i>
                <h3>Our Values</h3>
                <p>Community, integrity, inclusivity, and passion drive everything we do in esports.</p>
            </div>
        </div>
    </div>
</div>

<div class="section about-team">
    <div class="container">
        <h2 class="section-title" data-subtitle="MEET THE TEAM">OUR TEAM</h2>
        <p class="section-subtitle">Passionate gamers, organizers, and developers who make AXN Esports possible.</p>
        <div class="team-wrapper">
            <!-- Example team members -->
            <div class="team-member">
                <img src="assets/images/team1.jpg" alt="John Doe">
                <h4>John Doe</h4>
                <p>Founder & CEO</p>
            </div>
            <div class="team-member">
                <img src="assets/images/team2.jpg" alt="Jane Smith">
                <h4>Jane Smith</h4>
                <p>Head of Operations</p>
            </div>
            <div class="team-member">
                <img src="assets/images/team3.jpg" alt="Alex Johnson">
                <h4>Alex Johnson</h4>
                <p>Lead Developer</p>
            </div>
            <div class="team-member">
                <img src="assets/images/team4.jpg" alt="Emily Lee">
                <h4>Emily Lee</h4>
                <p>Community Manager</p>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== About Page Styles ===== */
.about-hero {
    padding: 80px 0;
    background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
    color: #fff;
}
.about-hero .hero-image {
    max-width: 400px;
    width: 100%;
    margin-top: 30px;
}

.about-mission {
    padding: 60px 0;
    background: var(--card-bg);
}
.mission-wrapper {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-around;
    gap: 30px;
}
.mission-item {
    flex: 1 1 250px;
    text-align: center;
    padding: 25px 20px;
    background: var(--card-bg);
    border-radius: 10px;
    box-shadow: 0 8px 20px var(--card-shadow);
    transition: transform 0.3s;
}
.mission-item:hover { transform: translateY(-5px); }
.mission-item i {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 15px;
}

.about-team {
    padding: 60px 0;
}
.team-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    margin-top: 30px;
}
.team-member {
    flex: 1 1 200px;
    text-align: center;
    padding: 15px;
    border-radius: 10px;
    background: var(--card-bg);
    box-shadow: 0 8px 20px var(--card-shadow);
    transition: transform 0.3s;
}
.team-member:hover { transform: translateY(-5px); }
.team-member img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 15px;
}

/* Responsive */
@media (max-width: 992px) {
    .mission-wrapper, .team-wrapper { flex-direction: column; align-items: center; }
}
</style>

<?php require_once 'inc/footer.php'; ?>
