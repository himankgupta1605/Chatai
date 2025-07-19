<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

function updateRevealedCards($roomID, $clickedCardPath, $pdo) {
    try {
        // Fetch the revealed cards for the specified room
        $getSelectedCardsQuery = "SELECT revealed_cards FROM card_game WHERE room_id = ?";
        $stmtGetSelectedCards = $pdo->prepare($getSelectedCardsQuery);
        $stmtGetSelectedCards->execute([$roomID]);
        $revealedCards = $stmtGetSelectedCards->fetchColumn();
        $stmtGetSelectedCards->closeCursor();

        // Decode the JSON array
        $revealedCardsArray = ($revealedCards !== null) ? json_decode($revealedCards, true) : [];

        if (!is_array($revealedCardsArray)) {
    $revealedCardsArray = [];
}
       
        // Check if the clicked card is already revealed
        if (in_array($clickedCardPath, $revealedCardsArray)) {
            // The clicked card has already been revealed, return its path
            $response = [
                'status' => 'success',
                'message' => 'Card already revealed',
                'clickedCardPath' => $clickedCardPath,
            ];
            echo json_encode($response);
            return;
        }

        // Update the revealed cards array
        $revealedCardsArray[] = $clickedCardPath;

        // Update the "revealed" column in the database
        $updatedRevealedJSON = json_encode($revealedCardsArray);
        $updateRevealedQuery = "UPDATE card_game SET revealed_cards = ? WHERE room_id = ?";
        $stmtUpdateRevealed = $pdo->prepare($updateRevealedQuery);
        $stmtUpdateRevealed->execute([$updatedRevealedJSON, $roomID]);

        // Return a success response
        $response = [
            'status' => 'success',
            'message' => 'Revealed cards updated successfully',
        ];
        echo json_encode($response);
    } catch (PDOException $e) {
        // Return an error response
        $response = [
            'status' => 'error',
            'message' => 'Error updating revealed cards',
        ];
        echo json_encode($response);
    }
}
// Get parameters from the request (adjust based on your actual parameter names)
$roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;
$clickedCardPath = isset($_GET['clickedCardPath']) ? $_GET['clickedCardPath'] : null;

// Update revealed cards
updateRevealedCards($roomID, $clickedCardPath, $pdo);
?>
