<?php
// update_flipped_cards.php

include('../db_connection.php');

$roomID = $_POST['roomID'];
$cardIndex = $_POST['cardIndex'];

// Retrieve the current flipped cards from the database
$query = "SELECT flipped_cards FROM card_game WHERE room_id = '$roomID'";
$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $flippedCards = json_decode($row['flipped_cards'], true);

    // Update the flipped cards array
    $flippedCards[] = $cardIndex;

    // Update the flipped cards in the database
    $updatedFlippedCards = json_encode($flippedCards);
    $updateQuery = "UPDATE card_game SET flipped_cards = '$updatedFlippedCards' WHERE room_id = '$roomID'";
    $updateResult = mysqli_query($conn, $updateQuery);

    if ($updateResult) {
        $response = array('success' => true, 'message' => 'Flipped cards updated successfully');
    } else {
        $response = array('success' => false, 'message' => 'Failed to update flipped cards');
    }
} else {
    $response = array('success' => false, 'message' => 'Failed to retrieve flipped cards');
}

echo json_encode($response);
?>
