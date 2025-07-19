<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

function getRoomIDFromURL() {
    $roomID = isset($_REQUEST['roomID']) ? $_REQUEST['roomID'] : null;
    return $roomID;
}

$roomID = getRoomIDFromURL();


$getGameDataQuery = "SELECT player1_removed, player2_removed, player_turn FROM card_game WHERE room_id = ?";
    $stmtGetGameData = $pdo->prepare($getGameDataQuery);
    $stmtGetGameData->execute([$roomID]);
    $gameData = $stmtGetGameData->fetch(PDO::FETCH_ASSOC);
    $stmtGetGameData->closeCursor();
$turn = ($gameData !== null && isset($gameData['player_turn'])) ? $gameData['player_turn'] : null;
    
    $player2_removed = ($gameData !== null && isset($gameData['player2_removed'])) ? $gameData['player2_removed'] : '';
    $player1_removed = ($gameData !== null && isset($gameData['player1_removed'])) ? $gameData['player1_removed'] : '';
   

   $gameInfo = [
    'turn' => $turn,
        'player1_removed' => $player1_removed,
        'player2_removed' => $player2_removed,
    ];


    $playerRemovedColumn = ($gameInfo['turn'] === 'player1') ? 'player1_removed' : 'player2_removed';
        $removedCards = json_decode($gameInfo[$playerRemovedColumn], true) ?? [];
   
    $response = [
    'turn' => $gameInfo['turn'],
    'player_removed2' => $gameInfo[$playerRemovedColumn],
    'player_removed' => $removedCards,
];

// Set the content type to JSON
header('Content-Type: application/json');

// Echo the JSON-encoded response
echo json_encode($response, JSON_PRETTY_PRINT);
?>

    