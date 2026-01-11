<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

$pageTitle = 'Tournament Bracket';
$extraJs = ['bracket.js'];

$db = new Database();

// Get tournament ID from URL
$tournamentId = isset($_GET['tournament']) ? (int)$_GET['tournament'] : 0;

// Get tournament details
if ($tournamentId > 0) {
    $db->query('SELECT * FROM tournaments WHERE id = :id');
    $db->bind(':id', $tournamentId);
    $tournament = $db->single();
    
    if (!$tournament) {
        setMessage('error', 'Tournament not found');
        header('Location: tournaments.php');
        exit();
    }
} else {
    // Get latest active tournament
    $db->query('SELECT * FROM tournaments WHERE status IN ("in_progress", "registration_open", "upcoming") ORDER BY start_date DESC LIMIT 1');
    $tournament = $db->single();
    
    if (!$tournament) {
        // Get latest completed tournament
        $db->query('SELECT * FROM tournaments WHERE status = "completed" ORDER BY end_date DESC LIMIT 1');
        $tournament = $db->single();
    }
}

// Get matches for the tournament
$matches = [];
if ($tournament) {
    $db->query('
        SELECT m.*, 
               t1.name as team1_name, t1.tag as team1_tag, t1.logo as team1_logo,
               t2.name as team2_name, t2.tag as team2_tag, t2.logo as team2_logo,
               w.name as winner_name
        FROM matches m
        LEFT JOIN teams t1 ON m.team1_id = t1.id
        LEFT JOIN teams t2 ON m.team2_id = t2.id
        LEFT JOIN teams w ON m.winner_id = w.id
        WHERE m.tournament_id = :tournament_id
        ORDER BY m.round_number DESC, m.match_number ASC
    ');
    $db->bind(':tournament_id', $tournament['id']);
    $matches = $db->resultSet();
}

// Get registered teams for the tournament
$registeredTeams = [];
if ($tournament) {
    $db->query('
        SELECT t.*, tr.status as registration_status
        FROM teams t
        JOIN tournament_registrations tr ON t.id = tr.team_id
        WHERE tr.tournament_id = :tournament_id 
        AND tr.status = "confirmed"
        ORDER BY t.name ASC
    ');
    $db->bind(':tournament_id', $tournament['id']);
    $registeredTeams = $db->resultSet();
}

// Organize matches by round
$matchesByRound = [];
foreach ($matches as $match) {
    $round = $match['round_number'];
    if (!isset($matchesByRound[$round])) {
        $matchesByRound[$round] = [];
    }
    $matchesByRound[$round][] = $match;
}

// Determine bracket structure
$totalRounds = $tournament ? ceil(log(count($registeredTeams), 2)) : 0;
if ($totalRounds < 1) $totalRounds = 1;
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="section">
    <div class="container">
        <!-- Tournament Selection -->
        <div class="bracket-header">
            <div class="tournament-selector">
                <h2>Tournament Bracket</h2>
                <select id="tournament-select" class="filter-select">
                    <option value="">Select Tournament</option>
                    <?php 
                    // Get all tournaments for selection
                    $db->query('SELECT id, name, start_date FROM tournaments ORDER BY start_date DESC LIMIT 20');
                    $allTournaments = $db->resultSet();
                    
                    foreach ($allTournaments as $t): 
                        $selected = $tournament && $tournament['id'] == $t['id'] ? 'selected' : '';
                    ?>
                        <option value="<?php echo $t['id']; ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($t['name']); ?> 
                            (<?php echo formatDate($t['start_date'], 'M j, Y'); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <?php if ($tournament): ?>
            <div class="tournament-info">
                <h3><?php echo htmlspecialchars($tournament['name']); ?></h3>
                <div class="tournament-meta">
                    <span class="status-badge status-<?php echo $tournament['status']; ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $tournament['status'])); ?>
                    </span>
                    <span><i class="fas fa-calendar"></i> <?php echo formatDate($tournament['start_date'], 'F j, Y'); ?></span>
                    <span><i class="fas fa-trophy"></i> <?php echo formatPrize($tournament['prize_pool']); ?></span>
                    <span><i class="fas fa-users"></i> <?php echo count($registeredTeams); ?> teams</span>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Bracket Controls -->
        <div class="bracket-controls">
            <div class="control-group">
                <button class="btn btn-small" id="zoom-in">
                    <i class="fas fa-search-plus"></i> Zoom In
                </button>
                <button class="btn btn-small" id="zoom-out">
                    <i class="fas fa-search-minus"></i> Zoom Out
                </button>
                <button class="btn btn-small" id="reset-view">
                    <i class="fas fa-sync-alt"></i> Reset View
                </button>
            </div>
            
            <div class="control-group">
                <button class="btn btn-small" id="print-bracket">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn btn-small" id="share-bracket">
                    <i class="fas fa-share-alt"></i> Share
                </button>
                <button class="btn btn-small btn-primary" id="live-update">
                    <i class="fas fa-sync"></i> Live Updates
                </button>
            </div>
        </div>
        
        <!-- Bracket Container -->
        <div class="bracket-wrapper">
            <div class="bracket-container" id="bracket-container">
                <?php if ($tournament): ?>
                    <!-- Bracket will be generated by JavaScript -->
                    <div class="bracket-loading">
                        <div class="loading-spinner"></div>
                        <p>Generating bracket...</p>
                    </div>
                <?php else: ?>
                    <div class="empty-bracket">
                        <i class="fas fa-bracket-curly"></i>
                        <h3>No Tournament Selected</h3>
                        <p>Select a tournament from the dropdown above to view its bracket.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Bracket Legend -->
            <div class="bracket-legend">
                <div class="legend-title">Legend</div>
                <div class="legend-items">
                    <div class="legend-item">
                        <span class="legend-color winner"></span>
                        <span>Match Winner</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color live"></span>
                        <span>Live Match</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color upcoming"></span>
                        <span>Upcoming</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color completed"></span>
                        <span>Completed</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Match Details Sidebar -->
        <div class="match-sidebar" id="match-sidebar">
            <div class="sidebar-header">
                <h3>Match Details</h3>
                <button class="sidebar-close">&times;</button>
            </div>
            <div class="sidebar-body" id="match-details">
                <div class="no-match-selected">
                    <i class="fas fa-mouse-pointer"></i>
                    <p>Select a match to view details</p>
                </div>
            </div>
        </div>
        
        <!-- Registered Teams List -->
        <?php if ($registeredTeams): ?>
        <div class="teams-section">
            <h3>Registered Teams (<?php echo count($registeredTeams); ?>)</h3>
            <div class="teams-grid">
                <?php foreach ($registeredTeams as $team): ?>
                <div class="team-card" data-team-id="<?php echo $team['id']; ?>">
                    <div class="team-logo">
                        <?php if ($team['logo']): ?>
                            <img src="<?php echo SITE_URL; ?>assets/uploads/team-logos/<?php echo $team['logo']; ?>" 
                                 alt="<?php echo htmlspecialchars($team['name']); ?>">
                        <?php else: ?>
                            <i class="fas fa-users"></i>
                        <?php endif; ?>
                    </div>
                    <div class="team-info">
                        <h4><?php echo htmlspecialchars($team['name']); ?></h4>
                        <p class="team-tag">[<?php echo htmlspecialchars($team['tag']); ?>]</p>
                        <p class="team-region"><?php echo strtoupper($team['region']); ?></p>
                    </div>
                    <div class="team-actions">
                        <button class="btn btn-small view-team-btn" data-team-id="<?php echo $team['id']; ?>">
                            View
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Match Details Modal -->
<div class="modal hidden" id="match-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Match Details</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body" id="match-modal-content">
            <!-- Match details loaded via AJAX -->
        </div>
    </div>
</div>

<script>
// Pass data to JavaScript
const bracketData = {
    tournament: <?php echo json_encode($tournament); ?>,
    matches: <?php echo json_encode($matches); ?>,
    teams: <?php echo json_encode($registeredTeams); ?>,
    matchesByRound: <?php echo json_encode($matchesByRound); ?>,
    totalRounds: <?php echo $totalRounds; ?>,
    siteUrl: '<?php echo SITE_URL; ?>'
};
</script>

<?php require_once 'inc/footer.php'; ?>