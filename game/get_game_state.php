<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to shuffle and store cards
function getAllGameData($roomID, $pdo) {
    // Retrieve all card paths, turn, and player scores for the given room ID
    $getGameDataQuery = "SELECT cards, revealed_cards, player_turn, player1_removed, player1_name, player2_removed, player2_name, player1score, player2score FROM card_game WHERE room_id = ?";
    $stmtGetGameData = $pdo->prepare($getGameDataQuery);
    $stmtGetGameData->execute([$roomID]);
    $gameData = $stmtGetGameData->fetch(PDO::FETCH_ASSOC);
    $stmtGetGameData->closeCursor();

    $selectedCardsArray = ($gameData !== null && isset($gameData['cards'])) ? json_decode($gameData['cards'], true) : null;
    $revealedCardsArray = ($gameData !== null && isset($gameData['revealed_cards'])) ? json_decode($gameData['revealed_cards'], true) : [];
    $turn = ($gameData !== null && isset($gameData['player_turn'])) ? $gameData['player_turn'] : null;
    $player1Score = ($gameData !== null && isset($gameData['player1score'])) ? $gameData['player1score'] : null;
    $player2Score = ($gameData !== null && isset($gameData['player2score'])) ? $gameData['player2score'] : null;
    $player2_removed = ($gameData !== null && isset($gameData['player2_removed'])) ? $gameData['player2_removed'] : '';
    $player1_removed = ($gameData !== null && isset($gameData['player1_removed'])) ? $gameData['player1_removed'] : '';
    $player1_name = ($gameData !== null && isset($gameData['player1_name'])) ? $gameData['player1_name'] : null;
    $player2_name = ($gameData !== null && isset($gameData['player2_name'])) ? $gameData['player2_name'] : null;


   
    $gameInfo = [
        'cards' => [],
        'turn' => $turn,
        'revealed' => $revealedCardsArray,
        'player1_score' => $player1Score,
        'player2_score' => $player2Score,
        'player1_removed' => $player1_removed,
        'player2_removed' => $player2_removed,
        'player1_name' => $player1_name,
        'player2_name' => $player2_name,
    ];

    if ($selectedCardsArray !== null) {
        foreach ($selectedCardsArray as $index => $cardPath) {

            $parts = explode('/', $cardPath);

            $suit = $parts[0];

            // Check if the card has been revealed
            if (in_array('../'.$cardPath, $revealedCardsArray) || $cardPath === 'blank.png') {
                $gameInfo['cards'][] = '../' . $cardPath;
            } else {
                $gameInfo['cards'][] = 'back.png';
            }
        }
    }

    return $gameInfo;
}

function getRoomIDFromURL() {
    $roomID = isset($_REQUEST['roomID']) ? $_REQUEST['roomID'] : null;
    return $roomID;
}

$roomID = getRoomIDFromURL();
$gameInfo = getAllGameData($roomID, $pdo);

try {
    
$responseData = [
        'revealed' => $gameInfo['revealed'],
        'player1_name' => $gameInfo['player1_name'],
        'player2_name' => $gameInfo['player2_name'],
        'player1_score' => $gameInfo['player1_score'],
        'player2_score' => $gameInfo['player2_score'],
        'turn' => $gameInfo['turn'],
        'cards' => $gameInfo['cards'],
        'player1_removed' => json_decode($gameInfo['player1_removed'], true),
        'player2_removed' => json_decode($gameInfo['player2_removed'], true),
    ];

    header('Content-Type: application/json');
    echo json_encode($responseData);
    exit();



} catch (PDOException $e) {
    // Handle database connection or query errors
    echo '<p>Error: ' . $e->getMessage() . '</p>';
}
?>
