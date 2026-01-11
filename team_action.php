<?php
require_once 'inc/config.php';
requireLogin();

$auth = new Auth();
$user = $auth->getCurrentUser();
$db = new Database();

$action = $_GET['action'] ?? '';
$teamId = $_GET['team'] ?? 0;
$targetUser = $_GET['user'] ?? 0;

// Verify current user is captain/co-captain
$db->query("SELECT role FROM team_members WHERE team_id = :team AND user_id = :user");
$db->bind(':team', $teamId);
$db->bind(':user', $user['id']);
$current = $db->single();
if (!$current || !in_array($current['role'], ['captain', 'co-captain'])) exit('Not allowed');

if ($action === 'remove') {
    $db->query("DELETE FROM team_members WHERE team_id = :team AND user_id = :user");
    $db->bind(':team', $teamId);
    $db->bind(':user', $targetUser);
    $db->execute();
    header("Location: team.php?id=$teamId");
    exit;
}
