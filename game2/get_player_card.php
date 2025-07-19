<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$roomID = $_GET['roomID'];
$currentPlayer = $_GET['playerID'];


function displayPlayerCards($roomID, $pdo, $currentPlayer) {
    $stmt = $pdo->prepare("SELECT player1_cards, player2_cards FROM card_game2 WHERE room_id = ?");
    $stmt->execute([$roomID]);
    $playerCards = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if player cards are fetched successfully
    if (!$playerCards) {
        echo '<p>No cards available for the current player.</p>';
        return;
    }

    // Determine current player's cards
    $currentPlayerCards = ($currentPlayer === 'player1') ? json_decode($playerCards['player1_cards']) : json_decode($playerCards['player2_cards']);

    // Check if current player's cards exist
    if (!$currentPlayerCards) {
        echo '<p>No cards available for the current player.</p>';
        return;
    }

    // Display player's cards
    echo '<div class="grid">';
    foreach ($currentPlayerCards as $card) {
        echo '<div class="num" data-room="' . $roomID . '" data-player="' . $currentPlayer . '" data-card="' . $card . '" onclick="removeCard(this)"><img src="' . $card . '.png" alt="' . $card . '"></div>';
    }
    echo '</div>';
}

echo displayPlayerCards($roomID, $pdo, $currentPlayer);
?>
