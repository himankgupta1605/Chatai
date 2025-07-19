<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    
    <meta charset="UTF-8">
    <meta name="description" content="This is a game of Chatai. Chatai is a Card game which is a two player game.">
    <meta name="keywords" content="Chatai, Cardgame, 2 player game">
    <meta name="author" content="Himank Gupta">

    <!-- Open Graph metadata for social sharing -->
    <meta property="og:title" content="Card game of Chatai">
    <meta property="og:description" content="This is a game of Chaitai. Chatai is a Card game which is a two player game.">
    <meta property="og:image" content="https://himankgupta.in/favicon.ico">

    <!-- Twitter Card metadata -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Card game of Chatai">
    <meta name="twitter:description" content="This is a game of Chaitai. Chatai is a Card game which is a two player game.">
    <meta name="twitter:image" content="https://himankgupta.in/favicon.ico">

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XRMNE5HWER"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-XRMNE5HWER');
    </script>

    <title>Himank Gupta.in</title>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: black;
            background: url('/game/pic.png') no-repeat center center fixed;
            background-size: cover;
        }

        .container {
            text-align: center;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #3498db;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 18px;
            margin: 10px;
            text-decoration: none;
            color: #fff;
            background-color: #3498db;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #2980b9;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Welcome to Chatai and Bingo</h1>
        
        <?php
        include 'db_connection.php';
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        try {
            function generateRandomRoomID() {
                $digits = str_shuffle('1234567890');
                return substr($digits, 0, 7);
            }

            function isRoomIDExists($connection, $roomId) {
                $checkDuplicateRoom = $connection->prepare("SELECT room_id FROM card_game WHERE room_id = :roomId");
                $checkDuplicateRoom->bindParam(':roomId', $roomId, PDO::PARAM_STR);
                $checkDuplicateRoom->execute();
                $roomExists = $checkDuplicateRoom->rowCount() > 0;
                $checkDuplicateRoom->closeCursor();
                return $roomExists;
            }

            function generateUniqueRoomID($connection) {
                do {
                    $roomID = generateRandomRoomID();
                    $roomExists = isRoomIDExists($connection, $roomID);
                } while ($roomExists);
                return $roomID;
            }

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $selectedGame = $_POST['game'] ?? null;
                if ($selectedGame === 'chatai') {
                    $tableName = 'card_game';
                } elseif ($selectedGame === 'bingo') {
                    $tableName = 'card_game2';
                } else {
                    throw new Exception("Invalid game selection.");
                }

                $roomID = generateUniqueRoomID($pdo);
                $sqlCreateRoom = "INSERT INTO $tableName (room_id, created_at) VALUES (:roomID, NOW())";
                $stmtCreateRoom = $pdo->prepare($sqlCreateRoom);
                $stmtCreateRoom->bindParam(':roomID', $roomID, PDO::PARAM_STR);

                if ($stmtCreateRoom->execute()) {
                    $redirectUrl = "enter_room/index.php?success=" . urlencode("Room created successfully. Room ID: " . $roomID . ". Game: " . ucfirst($selectedGame));
                    header("Location: $redirectUrl");
                    exit();
                } else {
                    $errorMessage = "Error creating room: " . $stmtCreateRoom->errorInfo()[2];
                }
                $stmtCreateRoom->closeCursor();
            }
        } catch (PDOException $e) {
            $errorMessage = "Database error: " . $e->getMessage();
        } catch (Exception $e) {
            $errorMessage = "Error: " . $e->getMessage();
        } finally {
            $pdo = null;
        }
        ?>

        <?php
        if (isset($errorMessage)) {
            echo '<p class="error">' . $errorMessage . '</p>';
        } elseif (isset($roomID)) {
            echo '<p class="success">Room ID: ' . $roomID . '</p>';
            echo '<button onclick="copyRoomIdToClipboard(\'' . $roomID . '\')">Copy Room ID</button>';
        }
        ?>

        <form method="post" action="index.php">
            <p>Choose a game:</p>
            <input type="radio" id="chatai" name="game" value="chatai" checked>
            <label for="chatai">Chatai</label><br>
            <input type="radio" id="bingo" name="game" value="bingo">
            <label for="bingo">Bingo</label><br><br>
            <input type="submit" value="Create Room" class="button" name="createRoom">
        </form>

        <a href="enter_room" class="button">Enter Room</a>
    </div>
</body>
</html>
