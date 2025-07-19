<?php
// Include the file with your database connection details
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$roomID = $_GET['roomID'];
$clickedCardPath = $_GET['clickedCardPath'];

$servername = "localhost"; // e.g., "localhost"
$username = "himankgu_games";
$password = "metujenahi";
$dbname = "himankgu_games";

// Create a PDO connection
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optionally, set character set to utf8
    $pdo->exec('SET NAMES utf8');
} catch (PDOException $e) {
    // Handle connection errors
    echo "Connection failed: " . $e->getMessage();
    die();
}

// Fetch the current revealed cards
$sql = "SELECT revealed FROM card_game WHERE room_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$roomID]);
$revealedCards = $stmt->fetchColumn();

// Decode JSON data or initialize an empty array if null
$revealedCardsArray = ($revealedCards !== null) ? json_decode($revealedCards, true) : [];

// Add the clicked card to the revealed cards array
$revealedCardsArray[] = $clickedCardPath;

// Encode the updated revealed cards array to JSON
$updatedRevealedCards = json_encode($revealedCardsArray);

// Update the revealed cards in the database
$updateRevealedCardsSql = "UPDATE card_game SET revealed = ? WHERE room_id = ?";
$stmt = $pdo->prepare($updateRevealedCardsSql);
$stmt->execute([$updatedRevealedCards, $roomID]);
$stmt->closeCursor();

// Return success response
header('Content-Type: application/json');
echo json_encode(['status' => 'success']);
?>
