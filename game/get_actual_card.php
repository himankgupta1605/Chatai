<?php
// Include the necessary files and establish a database connection
include '../db_connection.php';

// Function to get the actual card image path based on the card index
function getActualCardPath($roomID, $cardIndex, $pdo) {
    $getSelectedCardsQuery = "SELECT cards FROM card_game WHERE room_id = ?";
    $stmtGetSelectedCards = $pdo->prepare($getSelectedCardsQuery);
    $stmtGetSelectedCards->execute([$roomID]);
    $selectedCards = $stmtGetSelectedCards->fetchColumn();
    $stmtGetSelectedCards->closeCursor();

    $selectedCardsArray = ($selectedCards !== null) ? json_decode($selectedCards, true) : null;

    if ($selectedCardsArray !== null && isset($selectedCardsArray[$cardIndex])) {
        // Include a leading "/" in the card path
        return '../'.$selectedCardsArray[$cardIndex];
    }

    return 'blank.png';
}

// Get the room ID and card index from the request
$roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;
$cardIndex = isset($_GET['index']) ? $_GET['index'] : null;

if ($roomID !== null && $cardIndex !== null) {
    try {
        // Call the function to get the actual card image path
        $actualCardPath = getActualCardPath($roomID, $cardIndex, $pdo);

        // Output the actual card image path
        echo $actualCardPath;
    } catch (PDOException $e) {
        // Handle database connection or query errors
        echo '/path/to/default_card.png';
    }
} else {
    // Handle missing parameters
    echo '/path/to/default_card.png';
}
?>
