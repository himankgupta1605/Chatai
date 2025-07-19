<?php
include '../db_connection.php';

function updateScores($roomID, $currentTurn, $pdo) {
    try {
        // Fetch current scores
        $getScoresQuery = "SELECT player1score, player2score FROM card_game WHERE room_id = ?";
        $stmtGetScores = $pdo->prepare($getScoresQuery);
        $stmtGetScores->execute([$roomID]);
        $scores = $stmtGetScores->fetch(PDO::FETCH_ASSOC);
        $stmtGetScores->closeCursor();

        // Increment the score of the current turn player
        if ($currentTurn === 'player1') {
            $player1Score = $scores['player1score'] + 1;
            $player2Score = $scores['player2score'];
        } else {
            $player1Score = $scores['player1score'];
            $player2Score = $scores['player2score'] + 1;
        }

        // Update scores in the database
        $updateScoresQuery = "UPDATE card_game SET player1score = ?, player2score = ? WHERE room_id = ?";
        $stmtUpdateScores = $pdo->prepare($updateScoresQuery);
        $stmtUpdateScores->execute([$player1Score, $player2Score, $roomID]);

        return ['status' => 'success'];
    } catch (PDOException $e) {
        return ['status' => 'error', 'message' => 'Error updating scores'];
    }
}

$roomID = isset($_POST['roomID']) ? $_POST['roomID'] : null;
$currentTurn = isset($_POST['currentTurn']) ? $_POST['currentTurn'] : null;

if ($roomID !== null && $currentTurn !== null) {

    // Create a PDO instance
    try {


        $result = updateScores($roomID, $currentTurn, $pdo);
        echo json_encode($result);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database connection error']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid parameters']);
}
?>
