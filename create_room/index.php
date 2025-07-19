<!DOCTYPE html>
<html lang="en">
<head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XRMNE5HWER"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-XRMNE5HWER');
</script>

    <meta charset="UTF-8">
    <link rel="stylesheet" href="../styles.css">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8837703240067465"
     crossorigin="anonymous"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Room</title>
</head>
<body>

    <?php
    include '../db_connection.php';
    error_reporting(E_ALL);
ini_set('display_errors', 1);

    try {
        function generateRandomRoomID() {
    $digits = str_shuffle('1234567890');
    return substr($digits, 0, 7);
}

// Function to check if the room ID exists in the table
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



        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Generate a unique room ID
            $roomID = generateUniqueRoomID($pdo);

            // Set up the SQL query to create a room with a prepared statement
            $sqlCreateRoom = "INSERT INTO card_game (room_id, created_at) VALUES (:roomID, NOW())";
            $stmtCreateRoom = $pdo->prepare($sqlCreateRoom);
            $stmtCreateRoom->bindParam(':roomID', $roomID, PDO::PARAM_STR);

            if ($stmtCreateRoom->execute()) {
                // Redirect to the "Enter Room" page with success message
                header("Location: /enter_room/index.php?success=" . urlencode("Room created successfully. Room ID: " . $roomID));
                exit();
            } else {
                $errorMessage = "Error creating room: " . $stmtCreateRoom->errorInfo()[2];
            }

            $stmtCreateRoom->closeCursor();
        }
     }catch (PDOException $e) {
        $errorMessage = "Database error: " . $e->getMessage();
    } finally {
        // Close connection (if not done automatically by PDO)
        $pdo = null;
    }
    ?>

    <?php
    // Display success or error messages
    if (isset($errorMessage)) {
        echo '<p class="error">' . $errorMessage . '</p>';
    } elseif (isset($roomID)) {
        echo '<p class="success">Room ID: ' . $roomID . '</p>';
        // Add a button to copy the room ID to the clipboard
        echo '<button onclick="copyRoomIdToClipboard(\'' . $roomID . '\')">Copy Room ID</button>';
    }
    ?>

    <form method="post" action="create_room/index.php">
        <!-- No input fields for player names and passwords -->
        <br>
        <input type="submit" value="Create Room" name="createRoom">
    </form>

    <script>
        function copyRoomIdToClipboard(roomId) {
            // Create a temporary input element
            var tempInput = document.createElement('input');
            tempInput.value = roomId;

            // Append the input element to the body
            document.body.appendChild(tempInput);

            // Select the content of the input element
            tempInput.select();
            tempInput.setSelectionRange(0, 99999); // For mobile devices

            // Copy the selected text to the clipboard
            document.execCommand('copy');

            // Remove the temporary input element
            document.body.removeChild(tempInput);

            // Alert the user that the room ID has been copied
            alert('Room ID copied to clipboard: ' + roomId);
        }
    </script>

</body>
</html>
