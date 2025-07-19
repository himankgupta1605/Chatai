<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Bingo</title>
    <style>
        .num {
            width: 50px;
            height: 50px;
            display: inline-block;
            margin: 5px;
            cursor: pointer;
        }
        .num img {
            width: 100%;
            height: 100%;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-gap: 10px;
        }
    </style>
</head>
<body>
<div class="grid" id = "playerCardsContainer">

<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

function shuffleAndStoreNumbers($roomID, $pdo) {
    $checkNumbersQuery = "SELECT COUNT(*) FROM card_game2 WHERE room_id = ? AND player1_cards IS NOT NULL AND player1_cards <> ''";
    $stmt = $pdo->prepare($checkNumbersQuery);
    $stmt->execute([$roomID]);
    if ($stmt->fetchColumn() > 0) return null;

    $numbers = range(1, 25);
    shuffle($numbers);

    $player1Numbers = array_map('strval', $numbers); // Convert each number to a string
    shuffle($numbers);
    $player2Numbers = array_map('strval', $numbers); // Convert each number to a string

    $stmt = $pdo->prepare("UPDATE card_game2 SET player1_cards = ?, player2_cards = ? WHERE room_id = ?");
    $stmt->execute([json_encode($player1Numbers), json_encode($player2Numbers), $roomID]);
    return $numbers;
}


function getRoomIDFromURL() {
    $roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;
    return $roomID;
}

function getPlayerIDFromURL() {
    $playerID = isset($_GET['playerID']) ? (string)$_GET['playerID'] : null;
    return $playerID;
}


function displayPlayerCards($roomID, $pdo, $currentPlayer) {
    $stmt = $pdo->prepare("SELECT player1_cards, player2_cards FROM card_game2 WHERE room_id = ?");
    $stmt->execute([$roomID]);
    $playerCards = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if player cards are fetched successfully
    if (!$playerCards) {
        echo '<p>No cards available for the current player.</p>';
        return;
    }

    // Determine current player's cards
    $currentPlayerCards = ($currentPlayer === 'player1') ? json_decode($playerCards['player1_cards']) : json_decode($playerCards['player2_cards']);

    // Check if current player's cards exist
    if (!$currentPlayerCards) {
        echo '<p>No cards available for the current player.</p>';
        return;
    }

    // Display player's cards
    echo '<div class="grid">';
    foreach ($currentPlayerCards as $card) {
        echo '<div class="num" data-room="' . $roomID . '" data-player="' . $currentPlayer . '" data-card="' . $card . '" onclick="removeCard(this)"><img src="' . $card . '.png" alt="' . $card . '"></div>';
    }
    echo '</div>';
}


try {
    $pdo = new PDO("mysql:host=localhost;dbname=himankgu_games", "himankgu_games", "metujenahi", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $roomID = getRoomIDFromURL();
    $currentPlayer = getPlayerIDFromURL();
    shuffleAndStoreNumbers($roomID, $pdo);
    displayPlayerCards($roomID, $pdo, $currentPlayer);

} catch (PDOException $e) {
    echo "<p>Error: {$e->getMessage()}</p>";
}
?>

<script>
function getPlayerIDFromURL() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('playerID') || '';
}
const playerID = getPlayerIDFromURL();

function getRoomIDFromURL() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('roomID');
} 

const roomID = getRoomIDFromURL();

    function removeCard(element) {
        var roomID = element.dataset.room;
        var currentPlayer = element.dataset.player;
        var card = element.dataset.card;
        element.querySelector('img').src = card + '_cut.png';

        // AJAX to update the database
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    console.log('Card removed successfully from the database.');
                } else {
                    console.error('Error removing card from the database.');
                }
            }
        };

        xhr.open('POST', 'remove_card.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send('roomID=' + roomID + '&player=' + currentPlayer + '&card=' + card);
    }
    
    function updatePlayerCards(roomID, playerID) {
    // Construct the URL with roomID and playerID as query parameters
    const url = `get_player_card.php?roomID=${roomID}&playerID=${playerID}`;

    fetch(url)
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.text();
    })
    .then(data => {
        // Assuming 'playerCardsContainer' is the ID of the container where you want to display the player cards
        document.getElementById('playerCardsContainer').innerHTML = data;
    })
    .catch(error => {
        console.error('There was a problem with the fetch operation:', error);
    });
}



// Call updatePlayerCards every 2 seconds
setInterval(function() {
    updatePlayerCards(roomID, playerID);
}, 2000);


</script>

</body>
</html>
