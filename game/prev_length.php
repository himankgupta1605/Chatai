<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$roomID = $_GET['roomID']; // Get room ID from the client-side

// Retrieve the previous length and player_removed columns from the database
$getGameDataQuery = "SELECT player1_removed, player2_removed, player_turn, previous_length, prev_length_2 FROM card_game WHERE room_id = ?";
$stmtGetGameData = $pdo->prepare($getGameDataQuery);
$stmtGetGameData->execute([$roomID]);
$gameData = $stmtGetGameData->fetch(PDO::FETCH_ASSOC);
$stmtGetGameData->closeCursor();

$currentTurn = $gameData !== null ? $gameData['player_turn'] : null;

$previousLengthColumn = ($currentTurn === 'player1') ? 'previous_length' : 'prev_length_2';
$previousPlayerRemovedLength = $gameData !== null ? (int)$gameData[$previousLengthColumn] : 0;

// Determine the current player's turn

// Choose the appropriate player_removed column based on the current turn
$currentPlayerRemovedColumn = ($currentTurn === 'player1') ? 'player1_removed' : 'player2_removed';

$currentPlayerRemoved = $gameData[$currentPlayerRemovedColumn];

// Check if $currentPlayerRemoved is null and provide a default empty array
if ($currentPlayerRemoved !== null) {
    $currentPlayerRemoved = json_decode($currentPlayerRemoved, true);
} else {
    $currentPlayerRemoved = [];
}


// Update the database with the current length and player_removed columns
$currentLength = count($currentPlayerRemoved);
$updateGameDataQuery = "UPDATE card_game SET $previousLengthColumn = ?, $currentPlayerRemovedColumn = ? WHERE room_id = ?";
$stmtUpdateGameData = $pdo->prepare($updateGameDataQuery);
$stmtUpdateGameData->execute([$currentLength, json_encode($currentPlayerRemoved), $roomID]);
$stmtUpdateGameData->closeCursor();

header('Content-Type: application/json');
// Return both the previous length and current player_removed to the client-side
echo json_encode(['previousPlayerRemovedLength' => $previousPlayerRemovedLength, 'currentLength' => $currentLength]);
?>
