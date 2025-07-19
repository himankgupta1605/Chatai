<?php
include '../db_connection.php';

$roomID = $_GET['roomID'];

$sql = "SELECT card_indices FROM card_game WHERE room_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$roomID]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);
$stmt->closeCursor();

if ($result['card_indices'] !== null) {
    $cardIndices = json_decode($result['card_indices'], true);
    $keys = array_keys($cardIndices);
} else {
    // Handle the case when card_indices is null
    $keys = []; // or any other default value or action you want
}

// Return the JSON response
header('Content-Type: application/json');
echo json_encode($keys);
?>
