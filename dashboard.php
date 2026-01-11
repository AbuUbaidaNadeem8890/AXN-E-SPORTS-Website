<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

$pageTitle = 'Dashboard';
$extraCss = ['dashboard.css'];
$extraJs = ['dashboard.js'];

// Require login
requireLogin();

$auth = new Auth();
$user = $auth->getCurrentUser();

// Get user's teams
$db = new Database();
$db->query('
    SELECT t.*, tm.role 
    FROM teams t 
    JOIN team_members tm ON t.id = tm.team_id 
    WHERE tm.user_id = :user_id AND tm.is_active = 1 AND t.is_active = 1
');
$db->bind(':user_id', $user['id']);
$userTeams = $db->resultSet();

// Get user's tournament registrations
$db->query('
    SELECT tr.*, t.name as tournament_name, t.start_date, t.prize_pool, t.status as tournament_status
    FROM tournament_registrations tr
    JOIN tournaments t ON tr.tournament_id = t.id
    WHERE tr.registered_by = :user_id
    ORDER BY t.start_date DESC
    LIMIT 5
');
$db->bind(':user_id', $user['id']);
$registrations = $db->resultSet();

// Get upcoming tournaments
$db->query('
    SELECT * FROM tournaments 
    WHERE status IN ("upcoming", "registration_open") 
    AND start_date > NOW()
    ORDER BY start_date ASC
    LIMIT 3
');
$upcomingTournaments = $db->resultSet();
?>

<div class="dashboard">
    <div class="dashboard-container">
        <aside class="dashboard-sidebar">
            <div class="user-profile-card">
                <div class="user-avatar-large">
                    <?php if ($user['avatar']): ?>
                        <img src="<?php echo SITE_URL . 'assets/uploads/avatars/' . $user['avatar']; ?>" 
                             alt="<?php echo htmlspecialchars($user['username']); ?>">
                    <?php else: ?>
                        <i class="fas fa-user"></i>
                    <?php endif; ?>
                </div>
                <div class="user-info">
                    <h3><?php echo htmlspecialchars($user['username']); ?></h3>
                    <p class="user-email"><?php echo htmlspecialchars($user['email']); ?></p>
                    <p class="user-role">
                        <span class="role-badge <?php echo $user['role']; ?>">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </p>
                </div>
                <a href="profile.php" class="btn btn-small btn-block">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php" class="active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a></li>
                    <li><a href="my-teams.php">
                        <i class="fas fa-users"></i> My Teams
                        <?php if ($userTeams): ?>
                            <span class="badge"><?php echo count($userTeams); ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li><a href="my-tournaments.php">
                        <i class="fas fa-trophy"></i> My Tournaments
                        <?php if ($registrations): ?>
                            <span class="badge"><?php echo count($registrations); ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li><a href="my-matches.php">
                        <i class="fas fa-gamepad"></i> My Matches
                    </a></li>
                    <li><a href="settings.php">
                        <i class="fas fa-cog"></i> Settings
                    </a></li>
                    <?php if ($user['role'] === 'admin'): ?>
                        <li class="admin-section">
                            <span class="section-label">Admin</span>
                            <a href="admin/">
                                <i class="fas fa-shield-alt"></i> Admin Panel
                            </a>
                            <a href="admin/tournaments.php">
                                <i class="fas fa-trophy"></i> Manage Tournaments
                            </a>
                            <a href="admin/users.php">
                                <i class="fas fa-users"></i> Manage Users
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </aside>
        
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</h1>
                <p>Here's what's happening with your esports journey.</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Teams</h3>
                    <div class="value"><?php echo count($userTeams); ?></div>
                    <p>Active teams you're part of</p>
                </div>
                
                <div class="stat-card">
                    <h3>Tournaments</h3>
                    <div class="value"><?php echo count($registrations); ?></div>
                    <p>Registered tournaments</p>
                </div>
                
                <div class="stat-card">
                    <h3>Matches Played</h3>
                    <div class="value">0</div>
                    <p>Total matches completed</p>
                </div>
                
                <div class="stat-card">
                    <h3>Win Rate</h3>
                    <div class="value">0%</div>
                    <p>Current season win rate</p>
                </div>
            </div>
            
            <div class="dashboard-content">
                <div class="content-row">
                    <div class="content-col">
                        <div class="card">
                            <div class="card-header">
                                <h3>My Teams</h3>
                                <a href="create-team.php" class="btn btn-small btn-primary">
                                    <i class="fas fa-plus"></i> Create Team
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if ($userTeams): ?>
                                    <div class="teams-list">
                                        <?php foreach ($userTeams as $team): ?>
                                            <div class="team-item">
                                                <div class="team-logo">
                                                    <?php if ($team['logo']): ?>
                                                        <img src="<?php echo SITE_URL . 'assets/uploads/team-logos/' . $team['logo']; ?>" 
                                                             alt="<?php echo htmlspecialchars($team['name']); ?>">
                                                    <?php else: ?>
                                                        <i class="fas fa-users"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="team-info">
                                                    <h4><?php echo htmlspecialchars($team['name']); ?></h4>
                                                    <p>[<?php echo htmlspecialchars($team['tag']); ?>] • 
                                                       <span class="team-role <?php echo $team['role']; ?>">
                                                           <?php echo ucfirst($team['role']); ?>
                                                       </span>
                                                    </p>
                                                </div>
                                                <div class="team-actions">
                                                    <a href="team.php?id=<?php echo $team['id']; ?>" 
                                                       class="btn btn-small">
                                                        View
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="empty-state">
                                        <i class="fas fa-users"></i>
                                        <p>You haven't joined any teams yet.</p>
                                        <a href="create-team.php" class="btn btn-primary">
                                            Create Your First Team
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="content-col">
                        <div class="card">
                            <div class="card-header">
                                <h3>Upcoming Tournaments</h3>
                                <a href="tournaments.php" class="btn btn-small">View All</a>
                            </div>
                            <div class="card-body">
                                <?php if ($upcomingTournaments): ?>
                                    <div class="tournaments-list">
                                        <?php foreach ($upcomingTournaments as $tournament): ?>
                                            <div class="tournament-item">
                                                <div class="tournament-date">
                                                    <?php echo formatDate($tournament['start_date'], 'M j'); ?>
                                                </div>
                                                <div class="tournament-info">
                                                    <h4><?php echo htmlspecialchars($tournament['name']); ?></h4>
                                                    <p><?php echo formatPrize($tournament['prize_pool']); ?> • 
                                                       <?php echo ucfirst(str_replace('_', ' ', $tournament['status'])); ?></p>
                                                </div>
                                                <div class="tournament-actions">
                                                    <a href="tournament.php?id=<?php echo $tournament['id']; ?>" 
                                                       class="btn btn-small btn-primary">
                                                        Register
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="empty-state">
                                        <i class="fas fa-trophy"></i>
                                        <p>No upcoming tournaments at the moment.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="content-row">
                    <div class="content-col full-width">
                        <div class="card">
                            <div class="card-header">
                                <h3>Recent Activity</h3>
                            </div>
                            <div class="card-body">
                                <div class="activity-feed">
                                    <?php if ($registrations): ?>
                                        <?php foreach ($registrations as $registration): ?>
                                            <div class="activity-item">
                                                <div class="activity-icon">
                                                    <i class="fas fa-user-check"></i>
                                                </div>
                                                <div class="activity-content">
                                                    <p>
                                                        <strong>Registered for <?php echo htmlspecialchars($registration['tournament_name']); ?></strong>
                                                        <br>
                                                        <small>
                                                            Status: 
                                                            <span class="status-badge <?php echo $registration['status']; ?>">
                                                                <?php echo ucfirst($registration['status']); ?>
                                                            </span>
                                                            • <?php echo formatDate($registration['registered_at']); ?>
                                                        </small>
                                                    </p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="empty-state">
                                            <i class="fas fa-history"></i>
                                            <p>No recent activity to show.</p>
                                            <a href="tournaments.php" class="btn btn-primary">
                                                Browse Tournaments
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>