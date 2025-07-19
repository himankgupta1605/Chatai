<?php
// get_turn.php

include('../db_connection.php');

$roomID = $_GET['roomID'];
$query = "SELECT current_turn FROM card_game WHERE room_id = '$roomID'";
$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $currentTurn = $row['current_turn'];
    $response = array('success' => true, 'currentTurn' => $currentTurn);
} else {
    $response = array('success' => false, 'message' => 'Failed to get turn');
}


header('Content-Type: application/json');
echo json_encode($response);
?>
