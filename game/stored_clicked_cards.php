<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Retrieve data from the POST request
$roomID = isset($_POST['roomID']) ? $_POST['roomID'] : null;
$cardIndex = isset($_POST['cardIndex']) ? $_POST['cardIndex'] : null;
$cardRank = isset($_POST['cardRank']) ? $_POST['cardRank'] : null;

// Validate and sanitize input data if necessary

try {
    // Fetch the existing card ranks
    $stmt = $pdo->prepare("SELECT card_indices FROM card_game WHERE room_id = :roomID");
    $stmt->bindParam(':roomID', $roomID, PDO::PARAM_INT);
    $stmt->execute();
    $existingCardRanks = $stmt->fetchColumn();
    
    $existingCardRanksArray = ($existingCardRanks !== null) ? json_decode($existingCardRanks, true) : [];

    // Merge the new card rank into the existing array at the specified index
    $existingCardRanksArray[$cardIndex] = $cardRank;
    $newCardRanks = json_encode($existingCardRanksArray);

    // Update the card_ranks column
    $stmt = $pdo->prepare("UPDATE card_game SET card_indices = :newCardRanks WHERE room_id = :roomID");
    $stmt->bindParam(':roomID', $roomID, PDO::PARAM_INT);
    $stmt->bindParam(':newCardRanks', $newCardRanks, PDO::PARAM_STR);
    $stmt->execute();

    // Check if the query was successful
    if ($stmt->rowCount() > 0) {
        // Send a success response as JSON
        echo json_encode(['status' => 'success', 'message' => $existingCardRanksArray]);
    } else {
        // Send an error response as JSON
        echo json_encode(['status' => 'error', 'message' => 'Failed to update card ranks']);
    }
} catch (PDOException $e) {
    // Send an error response as JSON
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

// Close the PDO connection
$pdo = null;
?>
