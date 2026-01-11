<?php
require_once '../inc/config.php';

/**
 * Update leaderboard after match result
 */
function updateLeaderboard($teamId, $season, $result) {
    $db = new Database();

    // Ensure row exists
    $db->query("
        INSERT IGNORE INTO leaderboard (team_id, season)
        VALUES (:team, :season)
    ");
    $db->bind(':team', $teamId);
    $db->bind(':season', $season);
    $db->execute();

    // Update stats
    if ($result === 'win') {
        $db->query("
            UPDATE leaderboard 
            SET wins = wins + 1,
                points = points + 3,
                rating = rating + 25,
                streak = streak + 1
            WHERE team_id = :team AND season = :season
        ");
    } elseif ($result === 'loss') {
        $db->query("
            UPDATE leaderboard 
            SET losses = losses + 1,
                rating = rating - 15,
                streak = 0
            WHERE team_id = :team AND season = :season
        ");
    } else {
        $db->query("
            UPDATE leaderboard 
            SET draws = draws + 1,
                points = points + 1,
                rating = rating + 5,
                streak = 0
            WHERE team_id = :team AND season = :season
        ");
    }

    $db->bind(':team', $teamId);
    $db->bind(':season', $season);
    $db->execute();
}
