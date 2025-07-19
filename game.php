<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start or resume the session
session_start();

// Check if the room ID and player ID are provided in the URL
if (isset($_GET['roomID']) && isset($_GET['playerID'])) {
    $roomID = $_GET['roomID'];
    $playerID = $_GET['playerID'];

    // Check if the cards exist in the database for the specified room and player
    $cardsExist = checkIfCardsExist($roomID, $playerID);

    if (!$cardsExist) {
        // Cards don't exist, generate, shuffle, and store them in the database
        generateAndStoreCards($roomID, $playerID);
    }

    // Fetch player's cards from the database
    $playerCards = getPlayerCards($roomID, $playerID);

    if ($playerID == 1) {
        $playerPaths = $playerCards['player1_paths'];
        $remainingPaths = $playerCards['player2_paths'];
    } else {
        $playerPaths = $playerCards['player2_paths'];
        $remainingPaths = $playerCards['player1_paths'];
    }
} else {
    // Redirect to the home page or display an error message
    header("Location: /");
    exit();
}

function checkIfCardsExist($roomID, $playerID) {
    global $conn;

    $sql = "SELECT COUNT(*) FROM card_game WHERE room_id = ? AND player_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $roomID, $playerID);
    $stmt->execute();
    $stmt->store_result();  // Store the result to avoid warnings
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    return $count > 0;
}

function generateAndStoreCards($roomID, $playerID) {
    global $conn;

    // Generate a deck of cards
    $deck = generateDeck();

    // Shuffle the deck
    shuffle($deck);

    // Initialize empty arrays for player 1 and player 2 paths
    $player1Paths = [];
    $player2Paths = [];

    foreach ($deck as $position => $card) {
        list($value, $suit) = explode(' ', $card);

        // Example path format: 'hearts/2.png'
        $path = strtolower($suit) . '/' . $value . '.png';

        // Add paths to respective arrays
        if ($playerID == 1) {
            $player1Paths[] = $path;
        } else {
            $player2Paths[] = $path;
        }
    }

    // Convert paths arrays to JSON and store in the database
    $player1PathsJson = json_encode($player1Paths);
    $player2PathsJson = json_encode($player2Paths);

    // Store the shuffled cards in the database for both players
    $sql = "INSERT INTO card_game (room_id, player_id, player1_paths, player2_paths) 
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siss", $roomID, $playerID, $player1PathsJson, $player2PathsJson);

    $stmt->execute();
    $stmt->close();
}

function generateDeck() {
    $suits = ['Hearts', 'Diamonds', 'Clubs', 'Spades'];
    $values = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];

    $deck = [];

    foreach ($suits as $suit) {
        foreach ($values as $value) {
            $deck[] = $value . ' ' . $suit;
        }
    }

    return $deck;
}

function getPlayerCards($roomID, $playerID) {
    global $conn;

    $sql = "SELECT player1_paths, player2_paths FROM card_game WHERE room_id = ? AND player_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $roomID, $playerID);
    $stmt->execute();
    
    // Bind the result variables
    $stmt->bind_result($player1PathsJson, $player2PathsJson);
    
    // Fetch the result into an associative array
    $stmt->fetch();

    $stmt->close();

    return [
        'player1_paths' => json_decode($player1PathsJson, true) ?? [],
        'player2_paths' => json_decode($player2PathsJson, true) ?? [],
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Room</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #00FF00; /* Green background */
        }

        .card-container {
            display: flex;
            justify-content: space-around;
            align-items: flex-end;
            height: 80vh;
        }

        .card {
            width: 80px; /* Adjust based on your card images */
            height: 120px; /* Adjust based on your card images */
            border: 1px solid #ccc;
            margin: 10px;
            background: #fff;
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body>
<div class="card-container">
    <!-- Player's cards -->
    <?php if (!empty($playerPaths)) : ?>
        <?php foreach ($playerPaths as $card): ?>
            <div class="card">
                <img src="/<?php echo $card; ?>" alt="<?php echo $card; ?>">
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p>No cards available for the player.</p>
    <?php endif; ?>
</div>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
