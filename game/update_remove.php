<?php
// Include the database connection
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

// Initialize mergedCards array
$mergedCards = [];

try {
    // Retrieve the updated cards from the POST request
    $updatedCards = json_decode($_GET['updatedCards'], true);

    // Get the current player's turn from the URL
    $currentPlayerTurn = isset($_GET['turn']) ? $_GET['turn'] : null;

    // Initialize the container ID based on the player's turn
    $containerID = ($currentPlayerTurn === 'player1') ? 'removed' : 'removed2';

    if (!empty($updatedCards) && $currentPlayerTurn) {
        $roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;

        if ($currentPlayerTurn === 'player1') {
            $getCurrentCardsSql = "SELECT player1_removed FROM card_game WHERE room_id = ?";
        } else {
            $getCurrentCardsSql = "SELECT player2_removed FROM card_game WHERE room_id = ?";
        }

        // Retrieve the current cards from the database for the current player's turn
        $stmt = $pdo->prepare($getCurrentCardsSql);
        $stmt->execute([$roomID]);
        $currentCardsJson = $stmt->fetchColumn();
        $stmt->closeCursor();

        // Decode the JSON, ensuring it's not null
        $currentCards = json_decode($currentCardsJson, true);

        // Check if $currentCards is null before merging
        if ($currentCards === null) {
            $currentCards = [];
        }

        // Append the updated cards to the current cards for the current player's turn
        $mergedCards = array_merge($currentCards, $updatedCards);

        // Convert the merged cards to JSON for storage
        $updatedRemovedCards = json_encode($mergedCards);

        if ($currentPlayerTurn === 'player1') {
            $updateCardsSql = "UPDATE card_game SET player1_removed = ? WHERE room_id = ?";
        } else {
            $updateCardsSql = "UPDATE card_game SET player2_removed = ? WHERE room_id = ?";
        }

        // Update the player's_removed column in the database based on the current player's turn
        $stmt = $pdo->prepare($updateCardsSql);
        $stmt->execute([$updatedRemovedCards, $roomID]);
    }

    $updatedDeckHTML = '';

    // Process the data and generate HTML for the response
    $updatedDeckHTML .= "<div class='$containerID' id='$containerID'>";

    foreach ($mergedCards as $cardPath) {
        $updatedDeckHTML .= '<div class="card">';
        $updatedDeckHTML .= "<img class='cardImg' src='$cardPath' alt='Card Image'>";
        $updatedDeckHTML .= '</div>';
    }

    $updatedDeckHTML .= '</div>';

    // Ensure no echo or HTML output before the JSON response
    ob_clean();

    // Send JSON response with the updated HTML
    echo json_encode(['updatedDeckHTML' => $updatedDeckHTML]);
} catch (Exception $e) {
    // Handle other exceptions
    error_log('Error: ' . $e->getMessage());

    // Set HTTP response status code to indicate an error
    http_response_code(500);

    // Send a JSON response with an error message
    echo json_encode(['error' => 'An error occurred.']);
}
?>
