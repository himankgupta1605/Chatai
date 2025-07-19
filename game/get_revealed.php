<?php
include '../db_connection.php';

$roomID = $_GET['roomID'];

$sql = "SELECT revealed_cards FROM card_game WHERE room_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$roomID]);
$revealedCards = $stmt->fetchColumn();
$stmt->closeCursor();

// Return the revealed cards as JSON
header('Content-Type: application/json');
echo json_encode(['revealedCards' => json_decode($revealedCards)]);
?>
