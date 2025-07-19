<?php
// check_cards_presence.php

include('../db_connection.php');

$roomID = $_GET['roomID'];

$query = "SELECT cards FROM card_game WHERE room_id = '$roomID'";
$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $cardsPresent = !empty($row['cards']);

    $response = array('success' => true, 'cardsPresent' => $cardsPresent);
} else {
    $response = array('success' => false, 'message' => 'Failed to check cards presence');
}

echo json_encode($response);
?>
