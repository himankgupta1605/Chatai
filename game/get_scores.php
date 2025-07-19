<?php
include '../db_connection.php';

function getScores($roomID, $pdo) {
    try {
        $getScoresQuery = "SELECT player1score, player2score FROM card_game WHERE room_id = ?";
        $stmtGetScores = $pdo->prepare($getScoresQuery);
        $stmtGetScores->execute([$roomID]);
        $scores = $stmtGetScores->fetch(PDO::FETCH_ASSOC);
        $stmtGetScores->closeCursor();

        return $scores;
    } catch (PDOException $e) {
        return ['error' => 'Error fetching scores'];
    }
}

$roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;

if ($roomID !== null) {

    // Create a PDO instance
    try {

        $scores = getScores($roomID, $pdo);
        echo json_encode($scores);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Database connection error']);
    }
} else {
    echo json_encode(['error' => 'Invalid roomID']);
}
?>
