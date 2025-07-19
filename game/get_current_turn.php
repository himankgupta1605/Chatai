<?php
include '../db_connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get room ID from the URL
$roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;

if ($roomID !== null) {
    // Retrieve current turn from the database
    $getCurrentTurnQuery = "SELECT player_turn FROM card_game WHERE room_id = ?";
    $stmtGetCurrentTurn = $pdo->prepare($getCurrentTurnQuery);
    $stmtGetCurrentTurn->execute([$roomID]);
    $currentTurn = $stmtGetCurrentTurn->fetchColumn();
    $stmtGetCurrentTurn->closeCursor();
    $currentTurn = (string) $currentTurn;
 
    header('Content-Type: application/json');
$response = ['currentTurn' => $currentTurn];
echo json_encode($response);
} else {
    // Invalid room ID
    echo json_encode(['error' => 'Invalid room ID']);
}
?>
