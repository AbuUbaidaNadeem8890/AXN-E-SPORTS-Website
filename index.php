<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

$pageTitle = 'AXN Esports - Home';
$auth = new Auth();
$user = $auth->getCurrentUser();
$db = new Database();

// Featured tournaments
$db->query("
    SELECT * FROM tournaments 
    WHERE is_featured = 1 AND status IN ('upcoming','registration_open') 
    AND start_date > NOW()
    ORDER BY start_date ASC
    LIMIT 5
");
$featuredTournaments = $db->resultSet();

// Latest news
$db->query("
    SELECT n.*, u.username as author_name 
    FROM news n 
    LEFT JOIN users u ON n.author_id = u.id
    WHERE is_published = 1
    ORDER BY published_at DESC
    LIMIT 5
");
$latestNews = $db->resultSet();

// Stats
$db->query("SELECT COUNT(*) as total_users FROM users WHERE is_active=1");
$totalUsers = $db->single()['total_users'];

$db->query("SELECT COUNT(*) as total_teams FROM teams WHERE is_active=1");
$totalTeams = $db->single()['total_teams'];

$db->query("SELECT COUNT(*) as total_tournaments FROM tournaments WHERE status IN ('upcoming','registration_open','in_progress')");
$totalTournaments = $db->single()['total_tournaments'];
?>
<link rel="stylesheet" href="assets/css/style.css">

<!-- Hero -->
<div class="home-hero">
    <h1>Welcome to AXN Esports</h1>
    <p>Compete, connect, and climb the ranks in the ultimate esports platform.</p>
    <div class="cta-buttons">
        <?php if (!$user): ?>
            <a href="login.php" class="btn-primary">Login</a>
            <a href="register.php" class="btn-secondary">Sign Up</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn-primary">Go to Dashboard</a>
        <?php endif; ?>
        <a href="tournaments.php" class="btn-secondary">Browse Tournaments</a>
    </div>
</div>

<!-- Stats -->
<div class="home-stats section">
    <h2>Platform Stats</h2>
    <div class="stats-grid">
        <div class="stat-card"><h3>Players</h3><div class="value"><?= $totalUsers ?></div></div>
        <div class="stat-card"><h3>Teams</h3><div class="value"><?= $totalTeams ?></div></div>
        <div class="stat-card"><h3>Tournaments</h3><div class="value"><?= $totalTournaments ?></div></div>
    </div>
</div>

<!-- Featured Tournaments Carousel -->
<div class="home-featured-tournaments section">
    <div class="container">
        <h2>Featured Tournaments</h2>
        <?php if($featuredTournaments): ?>
            <div class="countdown-timer">
    <h3>Next Event Starts In:</h3>
    <div class="countdown" data-deadline="2026-01-20T15:00:00">
        <div class="countdown-item">
            <span class="countdown-value days">00</span>
            <span class="countdown-label">Days</span>
        </div>
        <div class="countdown-item">
            <span class="countdown-value hours">00</span>
            <span class="countdown-label">Hours</span>
        </div>
        <div class="countdown-item">
            <span class="countdown-value minutes">00</span>
            <span class="countdown-label">Minutes</span>
        </div>
        <div class="countdown-item">
            <span class="countdown-value seconds">00</span>
            <span class="countdown-label">Seconds</span>
        </div>
    </div>
</div>

        <div class="carousel">
            <div class="carousel-track">
                <?php foreach($featuredTournaments as $t): ?>
                    <div class="carousel-item">
                        <h3><?= htmlspecialchars($t['name']) ?></h3>
                        <p><?= htmlspecialchars($t['game']) ?> • <?= $t['type'] ?> • <?= strtoupper($t['region']) ?></p>
                        <p>Prize: <?= formatPrize($t['prize_pool']) ?></p>
                        <p>Start: <?= formatDate($t['start_date'], 'M j, Y g:i A') ?> EST</p>
                        <div class="countdown" data-deadline="<?= $t['registration_deadline'] ?>">
                            <div class="countdown-item"><span class="days">0</span><small class="countdown-label">Days</small></div>
                            <div class="countdown-item"><span class="hours">0</span><small class="countdown-label">Hours</small></div>
                            <div class="countdown-item"><span class="minutes">0</span><small class="countdown-label">Minutes</small></div>
                            <div class="countdown-item"><span class="seconds">0</span><small class="countdown-label">Seconds</small></div>
                        </div>
                        <a href="tournament.php?id=<?= $t['id'] ?>" class="btn-primary">View Details</a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="carousel-controls">
                <button class="prev">&#10094;</button>
                <button class="next">&#10095;</button>
            </div>
        </div>
        <?php else: ?>
            <p>No featured tournaments currently.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Latest News -->
<div class="home-news section">
    <div class="container">
        <h2>Latest News</h2>
        <?php if($latestNews): ?>
        <div class="news-grid">
            <?php foreach($latestNews as $news): ?>
            <div class="news-card">
                <?php if($news['image_url']): ?><img src="<?= SITE_URL.'assets/uploads/'.$news['image_url']?>" alt="<?= htmlspecialchars($news['title']) ?>"><?php endif; ?>
                <h3><?= htmlspecialchars($news['title']) ?></h3>
                <p>By <?= htmlspecialchars($news['author_name']??'Admin') ?> • <?= formatDate($news['published_at'],'M j, Y') ?></p>
                <a href="news.php?id=<?= $news['id']?>" class="btn-secondary">Read More</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <p>No news yet. Stay tuned!</p>
        <?php endif; ?>
    </div>
</div>

<script>
// ===== Countdown Timer =====
function initCountdown() {
    const countdowns = document.querySelectorAll('.countdown');
    countdowns.forEach(cd => {
        const deadline = new Date(cd.dataset.deadline).getTime();
        function updateCountdown() {
            const now = new Date().getTime();
            const diff = deadline - now;
            if(diff<0){ cd.innerHTML = "<small>Registration Closed</small>"; return; }
            const days=Math.floor(diff/(1000*60*60*24));
            const hours=Math.floor((diff%(1000*60*60*24))/(1000*60*60));
            const minutes=Math.floor((diff%(1000*60*60))/(1000*60));
            const seconds=Math.floor((diff%(1000*60))/1000);
            cd.querySelector('.days').textContent=days;
            cd.querySelector('.hours').textContent=hours;
            cd.querySelector('.minutes').textContent=minutes;
            cd.querySelector('.seconds').textContent=seconds;
        }
        updateCountdown();
        setInterval(updateCountdown,1000);
    });
}

// ===== Carousel =====
function initCarousel() {
    const track = document.querySelector('.carousel-track');
    const items = document.querySelectorAll('.carousel-item');
    let index=0, startX=0, currentTranslate=0, isDragging=false;

    const prevBtn = document.querySelector('.carousel-controls .prev');
    const nextBtn = document.querySelector('.carousel-controls .next');

    function updateCarousel(){
        const width = items[0].offsetWidth + 20; // including gap
        track.style.transform = `translateX(-${index*width}px)`;
    }

    prevBtn.addEventListener('click',()=>{ index = (index-1+items.length)%items.length; updateCarousel(); });
    nextBtn.addEventListener('click',()=>{ index = (index+1)%items.length; updateCarousel(); });

    // ===== Touch/Swipe =====
    track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; isDragging=true; });
    track.addEventListener('touchmove', e => {
        if(!isDragging) return;
        const currentX = e.touches[0].clientX;
        const delta = currentX - startX;
        track.style.transform = `translateX(${-index*(items[0].offsetWidth+20)+delta}px)`;
    });
    track.addEventListener('touchend', e => {
        isDragging=false;
        const endX = e.changedTouches[0].clientX;
        const diff = endX - startX;
        if(diff>50){ index = (index-1+items.length)%items.length; }
        if(diff<-50){ index = (index+1)%items.length; }
        updateCarousel();
    });

    window.addEventListener('resize', updateCarousel);
    updateCarousel();
}

// Initialize
document.addEventListener('DOMContentLoaded', ()=>{
    initCountdown();
    initCarousel();
});
</script>

<?php require_once 'inc/footer.php'; ?>
