<?php
include '../db_connection.php';

session_start();

$successMessage = $_GET['success'] ?? null;
$game = ($successMessage && preg_match('/Game:\s*(\w+)/', $successMessage, $matches)) ? $matches[1] : null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roomID = $_POST['roomID'];
    $opponentType = $_POST['opponentType'];
    $name = $_POST['name'];
    $selectedGame = $_POST['game'];

    $sql = "SELECT COUNT(*) FROM " . ($selectedGame === 'chatai' ? 'card_game' : 'card_game2') . " WHERE room_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$roomID]);
    $roomCount = $stmt->fetchColumn();

    if ($roomCount > 0) {
        $checkCardsSql = "SELECT " . ($selectedGame === 'chatai' ? 'cards' : 'player1_cards') . " FROM " . ($selectedGame === 'chatai' ? 'card_game' : 'card_game2') . " WHERE room_id = ?";
        $stmt = $pdo->prepare($checkCardsSql);
        $stmt->execute([$roomID]);
        $cards = $stmt->fetchColumn();

        $playerID = ($cards === null) ? 'player1' : 'player2';

        $updateNameSql = "UPDATE " . ($selectedGame === 'chatai' ? 'card_game' : 'card_game2') . " SET " . $playerID . "_name = ? WHERE room_id = ?";
        $stmt = $pdo->prepare($updateNameSql);
        $stmt->execute([$name, $roomID]);

        header("Location: /cards/game" . ($selectedGame === 'chatai' ? '/?roomID=' : '2/?roomID=') . $roomID . "&playerID=$playerID&opponentType=$opponentType&name=$name&game=$selectedGame");
        exit();
    } else {
        $errorMessage = "Invalid room ID.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta charset="UTF-8">
    <title>Enter Room</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        h2 {
            background-color: #fff;
            color: #333;
            padding: 10px;
            margin: 0;
        }

        form {
            max-width: 400px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #3498db;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        .success {
            background-color: #fff;
            color: green;
            margin-top: 10px;
        }

        .error {
            background-color: #3498db;
            color: red;
            margin-top: 10px;
        }

    </style>
</head>
<body>
    <h2>Enter Room</h2>

    <?php
    $roomIDToCopy = '';
    if ($successMessage) {
        echo '<p class="success">' . $successMessage . '</p>';
        preg_match('/Room ID: (\w+)/', $successMessage, $matches);
        $roomIDToCopy = $matches[1] ?? null;
        if ($roomIDToCopy) {
            echo '<button onclick="copyRoomIdToClipboard(\'' . $roomIDToCopy . '\')">Copy Room ID</button>';
        }
    }
    if (isset($errorMessage)) {
        echo '<p class="error">' . $errorMessage . '</p>';
    }
    ?>

    <form method="post" action="../enter_room/index.php">
        <label for="roomID">Room ID:</label>
        <input type="text" id="roomID" name="roomID" required value="<?php echo htmlspecialchars($roomIDToCopy); ?>">

        <label for="name">Your Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="opponentType">Select Opponent:</label>
        <select id="opponentType" name="opponentType" required>
            <option value="human">Human</option>
            <option value="computer">Computer</option>
        </select>

        
        <input type="hidden" name="game" value="<?php echo htmlspecialchars($game); ?>">

        <div class="game-dropdown">
            <label for="game">Choose Game:</label>
            <select id="game" name="game">
                <option value="chatai">Chatai</option>
                <option value="bingo">Bingo</option>
            </select>
        </div>

        <br>

        <input type="submit" value="Enter Room">
    </form>

    <script>
        function copyRoomIdToClipboard(roomId) {
            var tempInput = document.createElement('input');
            tempInput.value = roomId;
            document.body.appendChild(tempInput);
            tempInput.select();
            tempInput.setSelectionRange(0, 99999);
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            alert('Room ID copied to clipboard: ' + roomId);
        }
    </script>
</body>
</html>
