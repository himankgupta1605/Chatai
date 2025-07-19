<?php
include '../db_connection.php';

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the room ID, current player, and card value from the POST data
    $roomID = $_POST['roomID'] ?? null;
    $currentPlayer = $_POST['player'] ?? null;
    $card = $_POST['card'] ?? null;

    if ($roomID && $currentPlayer && $card) {
        try {
            // Connect to the database
            $pdo = new PDO("mysql:host=localhost;dbname=himankgu_games", "himankgu_games", "metujenahi");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Prepare SQL query based on the current player
            $sql = "UPDATE card_game2 SET ";
            if ($currentPlayer == 'player1') {
                $sql .= "REPLACE(player1_cards, ?, ?)";
            } else {
                $sql .= "REPLACE(player2_cards, ?, ?)";
            }
            $sql .= " WHERE room_id = ?";

            // Execute the SQL query
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$card, $card + '_cut', $card, $card.'_cut', $roomID]);

            // Respond with a success message
            echo "Card replaced successfully for $currentPlayer.";
        } catch (PDOException $e) {
            // Respond with an error message
            echo "Error: " . $e->getMessage();
        }
    } else {
        // Respond with an error message if any required data is missing
        echo "Error: Incomplete data.";
    }
} else {
    // Respond with an error message if the request method is not POST
    echo "Error: Invalid request method.";
}
?>
