<?php
// Include your database connection file
include '../db_connection.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Get the room ID from the request
$roomID = $_GET['roomID'];

// Fetch the updated deck based on the current state in the database
$getUpdatedDeckQuery = "SELECT cards, revealed FROM card_game WHERE room_id = ?";
$stmtGetUpdatedDeck = $pdo->prepare($getUpdatedDeckQuery);
$stmtGetUpdatedDeck->execute([$roomID]);
$updatedDeck = $stmtGetUpdatedDeck->fetch(PDO::FETCH_ASSOC);
$stmtGetUpdatedDeck->closeCursor();

// Output the updated deck HTML
if ($updatedDeck !== null && isset($updatedDeck['cards'])) {
    // Assuming the cards are stored as JSON in the 'cards' column
    $cardsArray = json_decode($updatedDeck['cards'], true);
    $revealedCardsArray = json_decode($updatedDeck['revealed'], true);

    // Generate HTML for the updated deck
    $updatedDeckHTML = '<div class="card-container" id="cardContainer">';
    foreach ($cardsArray as $index => $cardPath) {
        $updatedDeckHTML .= '<div class="card" onclick="revealCard(' . $index . ',' .$roomID. ')" >';
        
        // Check if the card is revealed
        if (in_array('/'.$cardPath, $revealedCardsArray)) {
            $updatedDeckHTML .= '<img id="cardImg' . $index . '" src="/' . $cardPath . '" alt="Card Image">';
        } else {
            // Assuming 'back.png' for selected cards, update this based on your actual file path
            $updatedDeckHTML .= '<img id="cardImg' . $index . '" src="back.png" alt="Card Image" >';
        }

        $updatedDeckHTML .= '</div>';
    }
    $updatedDeckHTML .= '</div>';

    echo $updatedDeckHTML;
} else {
    // Handle error if no deck is found
    echo 'Error: Deck not found';
}
?>
