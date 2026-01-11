<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

$pageTitle = 'Create Team';
requireLogin();

$auth = new Auth();
$user = $auth->getCurrentUser();
$db = new Database();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $tag = sanitize($_POST['tag']);
    $region = sanitize($_POST['region']);
    $logo = $_FILES['logo'] ?? null;

    // Validate
    if (!$name || !$tag || !$region) $errors[] = 'All fields are required';

    // Check uniqueness
    $db->query("SELECT id FROM teams WHERE name = :name OR tag = :tag");
    $db->bind(':name', $name);
    $db->bind(':tag', $tag);
    $existing = $db->single();
    if ($existing) $errors[] = 'Team name or tag already exists';

    // Upload logo
    $logoPath = null;
    if ($logo && $logo['tmp_name']) {
        $ext = pathinfo($logo['name'], PATHINFO_EXTENSION);
        $logoPath = 'team-logos/' . uniqid() . '.' . $ext;
        move_uploaded_file($logo['tmp_name'], 'assets/uploads/' . $logoPath);
    }

    if (!$errors) {
        // Insert team
        $db->query("
            INSERT INTO teams (name, tag, logo, captain_id, region)
            VALUES (:name, :tag, :logo, :captain, :region)
        ");
        $db->bindMultiple([
            ':name' => $name,
            ':tag' => $tag,
            ':logo' => $logoPath,
            ':captain' => $user['id'],
            ':region' => $region
        ]);
        $db->execute();

        $teamId = $db->lastInsertId();

        // Add captain to team_members
        $db->query("
            INSERT INTO team_members (team_id, user_id, role) 
            VALUES (:team, :user, 'captain')
        ");
        $db->bind(':team', $teamId);
        $db->bind(':user', $user['id']);
        $db->execute();

        header('Location: team.php?id=' . $teamId);
        exit;
    }
}
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="section">
    <div class="container">
        <h2>Create a New Team</h2>
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
            </div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Team Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Tag *</label>
                <input type="text" name="tag" maxlength="10" required>
            </div>
            <div class="form-group">
                <label>Region *</label>
                <select name="region" required>
                    <option value="na">North America</option>
                    <option value="eu">Europe</option>
                    <option value="asia">Asia</option>
                    <option value="oce">Oceania</option>
                    <option value="sa">South America</option>
                </select>
            </div>
            <div class="form-group">
                <label>Logo</label>
                <input type="file" name="logo" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Create Team</button>
        </form>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
