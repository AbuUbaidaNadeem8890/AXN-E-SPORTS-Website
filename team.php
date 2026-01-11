<?php
require_once 'inc/config.php';
require_once 'inc/header.php';
requireLogin();

$auth = new Auth();
$user = $auth->getCurrentUser();
$db = new Database();

$teamId = $_GET['id'] ?? 0;
$db->query("SELECT * FROM teams WHERE id = :id AND is_active = 1");
$db->bind(':id', $teamId);
$team = $db->single();
if (!$team) {
    echo "<p>Team not found</p>"; 
    exit;
}

// Get members
$db->query("
    SELECT tm.*, u.username, u.avatar
    FROM team_members tm
    JOIN users u ON tm.user_id = u.id
    WHERE tm.team_id = :team
");
$db->bind(':team', $teamId);
$members = $db->resultSet();

// Check if current user is captain or co-captain
$canManage = false;
foreach ($members as $m) {
    if ($m['user_id'] == $user['id'] && in_array($m['role'], ['captain', 'co-captain'])) {
        $canManage = true;
        break;
    }
}

// Handle invitations
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['invite_user'])) {
    $inviteUsername = sanitize($_POST['invite_user']);
    $db->query("SELECT id FROM users WHERE username = :username");
    $db->bind(':username', $inviteUsername);
    $invitee = $db->single();
    if ($invitee) {
        // Check if already member
        $db->query("SELECT id FROM team_members WHERE team_id = :team AND user_id = :user");
        $db->bind(':team', $teamId);
        $db->bind(':user', $invitee['id']);
        if (!$db->single()) {
            // Add as pending
            $db->query("
                INSERT INTO team_members (team_id, user_id, role, is_active) 
                VALUES (:team, :user, 'player', 0)
            ");
            $db->bind(':team', $teamId);
            $db->bind(':user', $invitee['id']);
            $db->execute();
            $message = "Invitation sent to $inviteUsername";
        }
    }
}
?>

<div class="section">
    <div class="container">
        <h2><?= htmlspecialchars($team['name']) ?> [<?= htmlspecialchars($team['tag']) ?>]</h2>
        <p>Region: <?= strtoupper($team['region']) ?></p>

        <h3>Team Members</h3>
        <ul class="team-members">
            <?php foreach ($members as $m): ?>
                <li>
                    <?php if ($m['avatar']): ?>
                        <img src="assets/uploads/avatars/<?= $m['avatar'] ?>" alt="">
                    <?php else: ?>
                        <i class="fas fa-user"></i>
                    <?php endif; ?>
                    <?= htmlspecialchars($m['username']) ?> 
                    (<?= $m['role'] ?>)
                    <?php if ($canManage && $m['user_id'] != $user['id']): ?>
                        <a href="team-action.php?action=remove&team=<?= $teamId ?>&user=<?= $m['user_id'] ?>" class="btn btn-small btn-danger">Remove</a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if ($canManage): ?>
            <h4>Invite Player</h4>
            <form method="POST">
                <input type="text" name="invite_user" placeholder="Username" required>
                <button type="submit" class="btn btn-primary">Invite</button>
            </form>
            <?php if (isset($message)) echo "<p>$message</p>"; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
