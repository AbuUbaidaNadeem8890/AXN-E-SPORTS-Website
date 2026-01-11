<?php
require_once 'inc/config.php';
requireLogin();

if (!isset($_GET['id'])) {
    redirect('tournaments.php');
}

$tournament_id = (int) $_GET['id'];
$db = new Database();

// Fetch tournament
$db->query("SELECT * FROM tournaments WHERE id = :id AND status = 'registration_open'");
$db->bind(':id', $tournament_id);
$tournament = $db->single();

if (!$tournament) {
    setMessage('error', 'Tournament not available for registration.');
    redirect('tournaments.php');
}

// Fetch user's teams
$db->query("
    SELECT t.id, t.name 
    FROM teams t
    JOIN team_members tm ON tm.team_id = t.id
    WHERE tm.user_id = :user_id AND tm.role = 'owner'
");
$db->bind(':user_id', $_SESSION['user_id']);
$teams = $db->resultSet();

require_once 'inc/header.php';
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="container">
    <h2>Register for <?= htmlspecialchars($tournament['name']) ?></h2>

    <?php if (empty($teams)): ?>
        <div class="alert alert-warning">
            You must create a team before registering.
        </div>
        <a href="teams.php" class="btn btn-primary">Create Team</a>
    <?php else: ?>
        <form method="POST" action="api/tournament_register.php">
            <input type="hidden" name="tournament_id" value="<?= $tournament_id ?>">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken(); ?>">

            <div class="form-group">
                <label>Select Team</label>
                <select name="team_id" class="form-control" required>
                    <option value="">Choose team</option>
                    <?php foreach ($teams as $team): ?>
                        <option value="<?= $team['id'] ?>">
                            <?= htmlspecialchars($team['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="btn btn-success mt-3">
                Register Team
            </button>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'inc/footer.php'; ?>
