<?php
// update_turn.php

// Include your database connection
include('../db_connection.php');

$roomID = $_POST['roomID'];
$newTurn = $_POST['newTurn'];

// Update the turn in the database
$updateQuery = "UPDATE card_game SET current_turn = '$newTurn' WHERE room_id = '$roomID'";
$updateResult = mysqli_query($conn, $updateQuery);

// Respond with success or failure
if ($updateResult) {
    $response = array('success' => true, 'message' => 'Turn updated successfully');
} else {
    $response = array('success' => false, 'message' => 'Failed to update turn');
}


// Send the response back to the JavaScript
header('Content-Type: application/json');
echo json_encode($response);
?>
