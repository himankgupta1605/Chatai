<?php
// get_cards.php

include('../db_connection.php');

$roomID = $_GET['roomID'];

$query = "SELECT cards FROM card_game WHERE room_id = '$roomID'";
$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $cards = json_decode($row['cards'], true);

    $response = array('success' => true, 'cards' => $cards);
} else {
    $response = array('success' => false, 'message' => 'Failed to retrieve cards');
}

echo json_encode($response);
?>
