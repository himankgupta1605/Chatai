<?php
include '../db_connection.php';

// Get room ID and new turn from the URL
$roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;
$newTurn = isset($_GET['newTurn']) ? $_GET['newTurn'] : null;

if ($roomID !== null && $newTurn !== null) {
    // Update the current turn in the database
    $updateTurnQuery = "UPDATE card_game SET player_turn = ? WHERE room_id = ?";
    $stmtUpdateTurn = $pdo->prepare($updateTurnQuery);
    $stmtUpdateTurn->execute([$newTurn, $roomID]);

    // Return success as JSON
    echo json_encode(['status' => 'success']);
} else {
    // Invalid room ID or new turn
    echo json_encode(['error' => 'Invalid room ID or new turn']);
}
?>
