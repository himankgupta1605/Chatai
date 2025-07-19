<?php
// shuffle_and_distribute.php

include('../db_connection.php');

$roomID = $_POST['roomID'];

// Generate a standard deck of playing cards
$suits = array('hearts', 'diamonds', 'clubs', 'spades');
$ranks = array('2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A');
$deck = array();

foreach ($suits as $suit) {
    foreach ($ranks as $rank) {
        $deck[] = $suit . '/' . $rank . '.png';
    }
}

// Shuffle the deck
shuffle($deck);

// Update the 'cards' column in the database with the shuffled deck
$shuffledDeckJSON = json_encode($deck);
$updateQuery = "UPDATE card_game SET cards = '$shuffledDeckJSON' WHERE room_id = '$roomID'";
$updateResult = mysqli_query($conn, $updateQuery);

if ($updateResult) {
    $response = array('success' => true, 'message' => 'Deck shuffled and stored successfully');
} else {
    $response = array('success' => false, 'message' => 'Failed to update cards');
}

echo json_encode($response);
?>
