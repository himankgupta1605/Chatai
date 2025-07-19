<?php
include '../db_connection.php';

$roomID = $_GET['roomID'] ?? null;

if ($roomID === null) {
    echo json_encode(['status' => 'error', 'message' => 'Room ID not provided']);
    exit;
}


try {

    // Fetch the current cards from the database
    $getCardsQuery = "SELECT cards FROM card_game WHERE room_id = ?";
    $stmt = $pdo->prepare($getCardsQuery);
    $stmt->execute([$roomID]);
    $cards = $stmt->fetchColumn();

    if ($cards === null) {
        echo json_encode(['status' => 'error', 'message' => 'No cards found for the provided room ID']);
        exit;
    }

    // Decode the JSON string to an array
    $cardsArray = json_decode($cards, true);

    // Shuffle the cards
    shuffle($cardsArray);

    // Encode the shuffled cards back to JSON
    $shuffledCards = json_encode($cardsArray);

    // Update the database with shuffled cards
    $updateCardsQuery = "UPDATE card_game SET cards = ? WHERE room_id = ?";
    $stmt = $pdo->prepare($updateCardsQuery);
    $stmt->execute([$shuffledCards, $roomID]);

    echo json_encode(['status' => 'success', 'message' => 'Cards shuffled successfully']);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
}
?>
