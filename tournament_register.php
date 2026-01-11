<?php
require_once '../inc/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../tournaments.php');
}

if (!validateCSRFToken($_POST['csrf_token'])) {
    setMessage('error', 'Invalid CSRF token.');
    redirect('../tournaments.php');
}

$user_id = $_SESSION['user_id'];
$tournament_id = (int) $_POST['tournament_id'];
$team_id = (int) $_POST['team_id'];

$db = new Database();

/* Verify tournament */
$db->query("SELECT max_teams FROM tournaments WHERE id = :id AND status = 'registration_open'");
$db->bind(':id', $tournament_id);
$tournament = $db->single();

if (!$tournament) {
    setMessage('error', 'Tournament not open.');
    redirect('../tournaments.php');
}

/* Verify team ownership */
$db->query("
    SELECT id FROM team_members 
    WHERE team_id = :team_id 
    AND user_id = :user_id 
    AND role = 'owner'
");
$db->bind(':team_id', $team_id);
$db->bind(':user_id', $user_id);

if (!$db->single()) {
    setMessage('error', 'You do not own this team.');
    redirect('../tournaments.php');
}

/* Prevent duplicate registration */
$db->query("
    SELECT id FROM tournament_registrations 
    WHERE tournament_id = :tournament_id 
    AND team_id = :team_id
");
$db->bind(':tournament_id', $tournament_id);
$db->bind(':team_id', $team_id);

if ($db->single()) {
    setMessage('error', 'This team is already registered.');
    redirect('../tournaments.php');
}

/* Check capacity */
$db->query("
    SELECT COUNT(*) AS total 
    FROM tournament_registrations 
    WHERE tournament_id = :tournament_id 
    AND status IN ('pending','confirmed')
");
$db->bind(':tournament_id', $tournament_id);
$count = $db->single()['total'];

if ($count >= $tournament['max_teams']) {
    setMessage('error', 'Tournament is full.');
    redirect('../tournaments.php');
}

/* Register team */
$db->query("
    INSERT INTO tournament_registrations 
    (tournament_id, team_id, registered_by, status) 
    VALUES (:tournament_id, :team_id, :user_id, 'pending')
");

$db->bind(':tournament_id', $tournament_id);
$db->bind(':team_id', $team_id);
$db->bind(':user_id', $user_id);

$db->execute();

setMessage('success', 'Team registered successfully!');
redirect('../tournaments.php');
