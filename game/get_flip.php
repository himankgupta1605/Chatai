<?php
// get_flipped_cards.php

include('../db_connection.php');

$roomID = $_GET['roomID'];

// Retrieve the flipped cards from the database
$query = "SELECT flipped_cards FROM card_game WHERE room_id = '$roomID'";
$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $flippedCards = json_decode($row['flipped_cards'], true);
    $response = array('success' => true, 'flippedCards' => $flippedCards);
} else {
    $response = array('success' => false, 'message' => 'Failed to retrieve flipped cards');
}

echo json_encode($response);
?>
