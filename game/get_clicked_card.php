<?php
include '../db_connection.php';

$roomID = $_GET['roomID'];

// Retrieve clicked card indices for the given room ID
$getClickedCardsQuery = "SELECT card_indices FROM card_game WHERE room_id = ?";
$stmt = $pdo->prepare($getClickedCardsQuery);
$stmt->execute([$roomID]);
$clickedCardIndices = $stmt->fetch(PDO::FETCH_COLUMN);
$stmt->closeCursor();

// Send the clicked card indices as JSON
echo json_encode(['clickedCardIndices' => json_decode($clickedCardIndices)]);
?>
