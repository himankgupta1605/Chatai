<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to shuffle and store cards
function shuffleAndStoreCards($roomID, $pdo) {
    // Check if cards are already shuffled for the given room ID
    $checkCardsQuery = "SELECT COUNT(*) FROM card_game WHERE room_id = ? AND cards IS NOT NULL AND cards <> ''";
$stmt = $pdo->prepare($checkCardsQuery);
$stmt->execute([$roomID]);
$hasDataInCards = $stmt->fetchColumn();
$stmt->closeCursor();

// Check if there is any data in the cards column
if ($hasDataInCards > 0) {
    // There is data in the cards column for the specified room_id
    return null;
} 


    // Create a deck of cards
    $suits = ['Hearts', 'Diamonds', 'Clubs', 'Spades'];
    $ranks = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];
    $cards = [];

    foreach ($suits as $suit) {
        foreach ($ranks as $rank) {
            $cards[] = strtolower($suit) . '/' . $rank  . '.png';
        }
    }

    shuffle($cards);

    // Encode the array of cards as JSON
    $shuffledCards = json_encode($cards);
    // Store the shuffled cards in the database
    $insertCardQuery = "UPDATE card_game SET cards = ? WHERE room_id = ?";
    $stmt = $pdo->prepare($insertCardQuery);
    $stmt->execute([$shuffledCards, $roomID]);

    return $cards;
}

function getAllCardImages($roomID, $pdo) {
    // Retrieve all card images for the given room ID
    $getCardsQuery = "SELECT cards FROM card_game WHERE room_id = ?";
    $stmtGetCards = $pdo->prepare($getCardsQuery);
    $stmtGetCards->execute([$roomID]);
    $cards = $stmtGetCards->fetchColumn();
    $stmtGetCards->closeCursor();

    return ($cards !== null) ? json_decode($cards, true) : [];
}


function getRoomIDFromURL() {
    $roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;
    return $roomID;
}

function getPlayerIDFromURL() {
    $url = $_SERVER['REQUEST_URI'];
    $urlParts = explode('/', $url);
    $playerID = isset($urlParts[count($urlParts) - 2]) ? $urlParts[count($urlParts) - 2] : null;
    return $playerID;
}

function getActualCardPath($roomID, $cardIndex, $pdo) {
    $getSelectedCardsQuery = "SELECT cards, revealed_cards FROM card_game WHERE room_id = ?";
    $stmtGetSelectedCards = $pdo->prepare($getSelectedCardsQuery);
    $stmtGetSelectedCards->execute([$roomID]);
    $selectedCards = $stmtGetSelectedCards->fetch(PDO::FETCH_ASSOC);
    $stmtGetSelectedCards->closeCursor();

    $selectedCardsArray = ($selectedCards !== null && isset($selectedCards['cards'])) ? json_decode($selectedCards['cards'], true) : null;
    $revealedCardsArray = ($selectedCards !== null && isset($selectedCards['revealed_cards'])) ? json_decode($selectedCards['revealed_cards'], true) : [];

    if ($selectedCardsArray !== null && isset($selectedCardsArray[$cardIndex]) ) {
        $cardPath = $selectedCardsArray[$cardIndex];

        if (in_array('../'.$cardPath, $revealedCardsArray) || $cardPath === 'blank.png' ) {
            return $cardPath;
        }

        
    }

    return 'back.png';
}
$roomID = getRoomIDFromURL();
$playerID = getPlayerIDFromURL();

$shuffledCards = shuffleAndStoreCards($roomID, $pdo);
$allCardImages = getAllCardImages($roomID, $pdo);

try {

    // Output the actual card image path for each card
    echo '<div class="card-container" id="cardContainer">';
    foreach ($allCardImages as $index => $cardImage) {
        $actualCardPath = getActualCardPath($roomID, $index, $pdo);
        echo '<div class="card" onclick="revealCard(' . $index . ',' .$roomID. ');">';
        echo '<img id="cardImg' . $index . '" src="' . $actualCardPath . '" alt="Card Image">';
        echo '</div>';
    }
    echo '</div>';
} catch (PDOException $e) {
    // Handle database connection or query errors
    echo '<p>Error: ' . $e->getMessage() . '</p>';
}

?>

    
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
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8837703240067465"
     crossorigin="anonymous"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <title>Card Game</title>

    <style>

 #yourTurnMessage {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background-color: #e74c3c;
      color: #fff;
      text-align: center;
      padding: 10px;
    }
        .overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: transparent;
  z-index: 9999; /* Adjust the z-index to make sure it covers everything */
  pointer-events: auto; /* Enable pointer events on the overlay */
}
       h1 {
        width:100%;
      text-align: center;
      bottom:0;
      position:fixed;
      padding: 20px;
      margin: 0; /* Remove default margin to avoid spacing issues */
      background-color: #333;
      color: #fff;
    }
@media screen and (min-width: 680px) {
      h1 {
        display: none;
      }
    }
    body {
        background: green;
      background-size: cover;
  padding: 0;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Ensure the body takes the full viewport height */
        }

        .card-container {
    text-align: center;
    padding: 20px;
    border-radius: 10px;
    background: green;
    color: #fff;
    display: grid;
    grid-template-columns: repeat(13, 1fr); /* 11 columns with equal width */
    gap: 10px; /* Adjust the gap between cards */
    max-width: 1000px; /* Optional: Set a maximum width for the container */
    margin: auto; /* Set position to relative */
    z-index: 1; /* Set a lower z-index than the removed card columns */
    overflow: visible;
}

/* Center the grid items (cards) */
.card-container > * {
    margin: auto;
}

.card-container2 {
    position: fixed;
    left:150;
    padding: 3px;
    text-align: center;
    border-radius: 10px;
    background: green;
    color: #fff;
    display: grid;
    grid-template-columns: repeat(12, 1fr); /* 11 columns with equal width */ /* Adjust the gap between cards */
    max-width: 1000px; /* Optional: Set a maximum width for the container */
    margin: auto; /* Set position to relative */
    z-index: 1; /* Set a lower z-index than the removed card columns */
    overflow-y: auto;
}

/* Center the grid items (cards) */
.card-container2 > * {
    margin: auto;
}

        /* Default styles for small screens */
.card {
    //border: 2px solid #ff0000;
    border-radius: 10px;
    width: 100%; /* Adjust the width as needed */
    height: 60%; /* Adjust the height as needed */
    text-align: center;
    line-height: 120px; /* Adjust line-height to center text vertically */
}

.card img {
    max-width: 100%;
    max-height: 60%;
}

/* Media query for larger screens (e.g., laptops) */
@media screen and (min-width: 768px) {
    .card {
        border-radius: 10px;
        width: 54px; /* Adjust the width for larger screens */
        height: 75px; /* Adjust the height for larger screens */
        line-height: 200px; /* Adjust line-height for larger screens */
    }
    body {
        
                display: block;
            }

    .card img {
        max-width: 55px; /* Adjust max-width for larger screens */
        max-height: 75px; /* Adjust max-height for larger screens */
    }
}
.helo {
    bottom: 0;
    right: 400;
    border-radius: 10px;
    position: fixed;
    background-color: black;
    color: #fff;
    padding: 10px;
    //border: 3px solid #ff0000;
    z-index: 2;  /* Add margin to create space between helo and helo2 */
}

.helo2 {
    bottom: 0;
    right: 200;
    border-radius: 10px;
    position: fixed;
    background-color: black;
    color: #fff;
    padding: 10px;
    //border: 3px solid #ff0000;
    z-index: 2; 
}


    .game-info {
    
    background: green;
    
    flex-grow: 1; /* Allow the game-info div to grow and fill available space */
    flex-shrink: 1; /* Allow the game-info div to shrink when needed */
}
.info {
postion:fixed;
width:100%;
}
        #scoreContainer {
            justify-content: space-around;
            
        }
        .turn {
            bottom:0;
            right:0;
        border-radius: 10px;
        position:fixed;
  background-color: black;
  color: #fff;
  padding: 10px;
  border: 3px solid #ff0000;
  z-index: 2; 
    }

    #playerScores {
        font-size: 16px;
        color: #555;
    }
    #currentPlayerInfo {
        z-index: 2; 
        top:0;
        border-radius: 10px;
        position:fixed;
  background-color: black;
  color: #fff;
  padding: 10px;
  //border: 3px solid #ff0000;
}
@keyframes matchedAnimation {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.2);
  }
  100% {
    transform: scale(1);
  }
}

/* Define the animation for the pop-out class */
@keyframes popOutAnimation {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(3.5);
  }
  100% {
    transform: scale(1);
  }
}

/* Apply the animations to elements with the matched and pop-out classes */
.matched {
  animation: matchedAnimation 1.5s ease-in-out;
}

.pop-out {
  animation: popOutAnimation 1.5s ease-in-out;
}
.card.clicked {
    /* Adjust the styles for a clicked card as needed */
    border: 2px solid #f39c12; /* Example border color for a clicked card */
    background-color: #f9ebae; /* Example background color for a clicked card */
    animation: clickAnimation 0.5s ease-in-out; /* Example animation for a clicked card */
}

/* Added styles for 'matched' class */
.card.matched {
    /* Adjust the styles for a matched card as needed */
    box-shadow: 0 0 10px rgba(0, 255, 0, 0.7); /* Example box shadow for a matched card */
    animation: matchAnimation 1s ease-in-out; /* Example animation for a matched card */
}

/* Keyframes for the click animation */
@keyframes clickAnimation {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1); /* Adjust scale factor for the click animation */
    }
    100% {
        transform: scale(1);
    }
}
.overlay-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8); /* Adjust the background color and opacity as needed */
    display: flex;
    align-items: center;
    justify-content: center;
}

.removed-image {
    /* Add any styles you want for the removed images */
    max-width: 100%;
    max-height: 100%;
}
    #gameOverMessage {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background-color: rgba(255, 0, 0, 0.8); /* You can customize the background color and opacity */
        color: #ffffff; /* You can customize the text color */
        padding: 10px;
        text-align: center;
        font-size: 200px; /* You can customize the font size */
        font-weight: bold;
        align-items: center;
        justify-content: center;
        z-index: 999; 
        }
        video {
    position: fixed;
    top: 50%;
    left: 50%;
    min-width: 100%;
    min-height: 100%;
    width: auto;
    height: auto;
    transform: translateX(-50%) translateY(-50%);
    z-index: -1; /* Place the video behind other elements */
}
#fullscreenButton {
    z-index: 2; 
    position:fixed;
    bottom: 0;
    left: 0;
    background-color: red; /* Green background color */
    color: white; /* White text color */
    padding: 10px 20px; /* Add some padding */
    font-size: 16px; /* Set the font size */
    border: none; /* Remove border */
    border-radius: 5px; /* Add border-radius for rounded corners */
    cursor: pointer; /* Add a pointer cursor on hover */
}

#fullscreenButton:hover {
    background-color: #45a049; /* Darker green color on hover */
}
.fullscreen {
            width: 100vw;
            height: 100vh;
        }

    .removed-cards {
        top:0;
        postion:fixed;
        display: flex;
        justify-content: space-around;
        margin-top: 20px;
    }

    .removed-cards-column1 {
    display: grid;
    grid-template-columns: repeat(1, 1fr);
    text-align: center;
    background: transparent;
    gap: 10px; /* Adjust the gap between cards */
    margin: auto;
    bottom: 100px;
    left:0;
    border-radius: 10px;
    position: fixed;
    background-color: black;
    color: #fff;
    padding: 10px;
    //border: 3px solid #ff0000;
    height: 200px; /* Adjust the height as needed */
    overflow-y: auto; /* Make the container scrollable vertically */
      /* Hide the horizontal scrollbar */
    z-index: 1; /* Set a lower z-index than the removed card columns */
}


    .removed-cards-column2 {
    display: grid;
    grid-template-columns: repeat(1, 1fr);
    text-align: center;
    background: transparent;
    gap: 10px; /* Adjust the gap between cards */
    margin: auto;
    top: 130px;
    right:0;
    border-radius: 10px;
    position: fixed;
    background-color: black;
    color: #fff;
    padding: 10px;
    //border: 3px solid #ff0000;
    height: 200px; /* Adjust the height as needed */
    overflow-y: auto; /* Make the container scrollable vertically */
    z-index: 1; /* Set a lower z-index than the removed card columns */
}


    .removed-cards img {
        top:0;
        postion:fixed;
        max-width: 60px; /* Adjust the max-width as needed */
        margin: 5px;
    }
    /* Styles for the removed-cards-column scrollbar */
.removed-cards-column::-webkit-scrollbar {
    width: 12px; /* Set the width of the scrollbar */
}

.removed-cards-column::-webkit-scrollbar-thumb {
    background-color: #ff0000; /* Set the color of the scrollbar thumb */
    border-radius: 6px; /* Set the border-radius of the scrollbar thumb */
}

/* Styles for the removed-cards-column2 scrollbar */
.removed-cards-column2::-webkit-scrollbar {
    width: 12px; /* Set the width of the scrollbar */
}

.removed-cards-column2::-webkit-scrollbar-thumb {
    background-color: #ff0000; /* Set the color of the scrollbar thumb */
    border-radius: 6px; /* Set the border-radius of the scrollbar thumb */
}


.removed-card {
  /* Your styles here */
  width: 50px;
  height: auto;
  //border: 2px solid red;
}

.revealed {
    border-radius: 10px;
  /* Your styles here */
  width: 70%;
  height: auto;
}
.image {
    border-radius: 4px;
}

.column-separator {
    width: 2px; /* Adjust the width of the separator as needed */
    background-color: #000; /* Set the color of the separator */
    height: 100%;
    margin: 0 10px; /* Adjust the margin as needed */
    display: inline-block;
}


    </style>

</head>
<body>

 <!--<video autoplay muted loop>
<source src="video.mp4" type="video/mp4">
 </video>-->

<!--<div class="removed-cards-column1"></div>
<div class="removed-cards-column2"></div>-->
<div class ="card-container2"></div>
<div class="helo"></div>
<div class="helo2"></div>
<div class="turn"></div>

<audio id="clickSound" src="click-sound.mp3"></audio>
 <!--<div class="overlay" id="clickBlocker"></div>-->
<div id="currentPlayerInfo"></div>
<div id="yourTurnMessage">It's not your turn!</div>
<button id="fullscreenButton">Fullscreen</button>

<div id="gameOverMessage"></div>
<h1>"please rotate the phone to experience the game"</h1>

<script>

document.addEventListener("DOMContentLoaded", function () {
    function requestFullScreen(element) {
        if (element.requestFullscreen) {
            element.requestFullscreen();
        } else if (element.mozRequestFullScreen) {
            element.mozRequestFullScreen();
        } else if (element.webkitRequestFullscreen) {
            element.webkitRequestFullscreen();
        } else if (element.msRequestFullscreen) {
            element.msRequestFullscreen();
        }
    }

    function exitFullScreen() {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.mozCancelFullScreen) {
            document.mozCancelFullScreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        }
    }

    var fullscreenButton = document.getElementById("fullscreenButton");

    fullscreenButton.addEventListener("click", function () {
        // Toggle fullscreen for the entire document
        if (document.fullscreenElement || document.webkitFullscreenElement ||
            document.mozFullScreenElement || document.msFullscreenElement) {
            exitFullScreen();
        } else {
            requestFullScreen(document.documentElement);
        }
    });

    // Handle fullscreen change event to toggle class
    document.addEventListener("fullscreenchange", handleFullscreenChange);
    document.addEventListener("webkitfullscreenchange", handleFullscreenChange);
    document.addEventListener("mozfullscreenchange", handleFullscreenChange);
    document.addEventListener("MSFullscreenChange", handleFullscreenChange);

    function handleFullscreenChange() {
        if (document.fullscreenElement || document.webkitFullscreenElement ||
            document.mozFullScreenElement || document.msFullscreenElement) {
            // Add the fullscreen class
            document.body.classList.add("fullscreen");
        } else {
            // Remove the fullscreen class
            document.body.classList.remove("fullscreen");
        }
    }
});





function nameby() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('name');
} 

var roomID = getRoomIDFromURL();



    document.getElementById('cardContainer').addEventListener('click', async function (event) {
    const cardElement = event.target.closest('.card');
    if (cardElement) {
                const index = cardElement.dataset.index;

                try {
                    
                    const currentTurn = await fetchCurrentTurn(roomID);

                    if (currentTurn === getPlayerIDFromURL() || a === 'computer') {
                        const clickedCardRank = await revealCard(index, roomID);
                        await new Promise(resolve => setTimeout(resolve, 3000));

                    } else {
                        console.log('Not the current player\'s turn.');
                        showYourTurnMessage();
                    }
                } catch (error) {
                    console.error("Error while revealing card:", error);
                }
            }
    });



function showYourTurnMessage() {
    var yourTurnMessage = document.getElementById("yourTurnMessage");
    yourTurnMessage.style.display = "block";
    setTimeout(function() {
      yourTurnMessage.style.display = "none";
    }, 2000); // Hide the message after 3 seconds (adjust as needed)
  }

function disableClickBlocker() {
  clickBlocker.style.display = 'none';
}

function enableClickBlocker() {
  clickBlocker.style.display = 'block';
}
//const clickBlocker = document.getElementById('clickBlocker');

async function fetchCurrentTurn(roomID) {
    try {
        const response = await fetch(`get_current_turn.php?roomID=${roomID}`);
        const data = await response.json();

        if (response.ok) {
            // Check if the current turn is false
            const currentTurn = data.currentTurn;

            if (currentTurn === false) {
                return 'player1'; // Set to "Player 1" if the current turn is false
            }

            // Return the actual current turn
            return currentTurn;
        } else {
            console.error('Failed to fetch current turn:', data.error);
            return 'player1'; // Return a default value in case of an error
        }
    } catch (error) {
        console.error('Error fetching current turn:', error.message);
        return 'player1'; // Return a default value in case of an error
    }
}


        
function getPlayerIDFromURL() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('playerID') || '';
}

function setCurrentPlayerFromURL() {
    const playername = nameby();
    const playerID = getPlayerIDFromURL();
    if (playername) {
        document.getElementById('currentPlayerInfo').textContent = `${playername}`;
        return playerID;
    }
    return null;
}
const currentPlayer = setCurrentPlayerFromURL();

function updateScores(roomId, currentTurn) {
    const formData = new FormData();
    formData.append('roomID', roomId);
    formData.append('currentTurn', currentTurn);

    return fetch('update_scores.php', {
        method: 'POST',
        body: formData,
    })
        .then(response => response.json())
        .then(data => {
            if (data && typeof data === 'object' && data.status === 'success') {
                console.log('Scores updated successfully');
                updateGameState(roomID);
            } else {
                throw new Error('Invalid JSON format or failed to update scores');
            }
        })
        .catch(error => {
            console.error('Error updating scores:', error);
            throw error;
        });
}

function fetch_scores(roomID) {
    fetch(`get_scores.php?roomID=${roomID}`)
        .then(response => response.json())
        .then(data => {
            const player1_score = data.player1score;
            const player2_score = data.player2score;

            const totalScore = player1_score + player2_score;

            if (totalScore === 26) {
                updateGameState(roomID);
                const message = document.getElementById('gameOverMessage');
                message.style.display = 'block';

                if (player1_score > player2_score) {
                    if (playerID === 'player1'){
                    message.textContent = 'win!';
                    }else{
                        message.textContent = 'loose!';
                    }
                } else if (player2_score > player1_score) {
                    if (playerID === 'player2'){
                    message.textContent = 'win!';
                    }else{
                        message.textContent = 'loose!';
                    }
                } else {
                    message.textContent = 'It\'s a draw!';
                }

            }
        })
        .catch(error => {
            console.error('Error fetching scores:', error);
            throw error;
        });
}


async function storeClickedCardIndex(roomId, clickedCardRank, index) {
    try {
        const formData = new FormData();
        formData.append('roomID', roomId);
        formData.append('cardRank', clickedCardRank);
        formData.append('cardIndex', index);

        const response = await fetch('stored_clicked_cards.php', {
            method: 'POST',
            body: formData,
        });

        if (!response.ok) {
            // Handle non-successful response
            const errorData = await response.json();
            console.error('Error updating card indices:', errorData.message);
            throw new Error('Failed to update card indices');
        }

        const responseData = await response.json();
        // Access the existing clicked cards from the response
        const existingClickedCards = responseData.message;
        console.log('existing : ', existingClickedCards);

        // Use existingClickedCards as needed

        return existingClickedCards;
    } catch (error) {
        console.error('Error:', error.message);
        throw error;
    }
}


async function revealCard(index, roomId) {
    console.log("revealed");
    const playerID = getPlayerIDFromURL();
    const cardImgElement = document.getElementById(`cardImg${index}`);
    const clickSound = document.getElementById('clickSound');


    try {
        const response = await fetch(`get_actual_card.php?roomID=${roomId}&index=${index}`);
        const actualCardPath = await response.text();
        cardImgElement.src = actualCardPath;
        updateGameState(roomID);
        const clickedCardRank = actualCardPath.split('/').pop().split('.').shift();

        if (clickedCardRank === 'blank') {
            return clickedCardRank;
        }
        clickSound.play();
        cardImgElement.classList.add('pop-out');
        await updateRevealedCards(index, roomId, actualCardPath);

        const [currentTurn, currentPlayerID] = await Promise.all([fetchCurrentTurn(roomId), Promise.resolve(playerID)]);

        if (currentTurn !== currentPlayerID && a !== 'computer') {
            console.log('Not the current player\'s turn.');
            showYourTurnMessage();
            return clickedCardRank;
        } else {
            checkAndUpdateSameRank(index, roomId, actualCardPath, clickedCardRank);
            console.log('Turn received.');
            return clickedCardRank;
        }

    } catch (error) {
        console.error('Error during card reveal:', error);
    }
}
async function checkAndUpdateSameRank(index, roomId, actualCardPath, clickedCardRank) {
    const cardImgElement = document.getElementById(`cardImg${index}`);

    try {
        const response = await fetch(`hello.php?roomID=${roomId}&cardPath=${encodeURIComponent(actualCardPath)}`);
        
        let responseText;
        
        try {
            responseText = await response.text();
        } catch (textError) {
            console.error('Error reading response text:', textError);
            return;
        }

        if (!response.ok) {
            console.error('Server returned an error. Status:', response.status);
            console.error('Error response:', responseText);
            // Handle the error condition here as needed
            return;
        }

        let data;
        
        try {
            data = JSON.parse(responseText);
        } catch (jsonError) {
            console.error('Error parsing JSON response:', jsonError);
            console.log('Raw response text:', responseText);
            return;
        }

console.log(data);

        if (data.status === 'success') {
            const updatedCards = data.updatedCards;
    
            //cardImgElement.classList.add('clicked');
            //cardImgElement.classList.add('matched', 'pop-out');

            const removedCardPath = updatedCards.removedCardPath;
            console.log('The actual index is ', removedCardPath);

            //const cardImgElement2 = document.getElementById(`cardImg${removedCardPath}`);
            //cardImgElement2.classList.add('clicked');
            //cardImgElement2.classList.add('matched', 'pop-out');

            const currentTurn = await fetchCurrentTurn(roomId);
            await updateScores(roomId, currentTurn);
            
        } else {
            const currentTurn = await fetchCurrentTurn(roomId);
            const newTurn = (currentTurn === 'player1') ? 'player2' : 'player1';
            await updateCurrentTurn(roomId, newTurn);

            storeClickedCardIndex(roomId, clickedCardRank, index);
            await updateRevealedCards(index, roomId, actualCardPath);
        }
    } catch (error) {
        console.error('Error checking and updating same rank:', error);
    }
}


function updateCardClass(key, newClass) {
    const cardImgElement = document.getElementById(`cardImg${key}`);

    if (cardImgElement) {
        // Check if the class 'popup' is already added
        if (!cardImgElement.classList.contains('popup')) {
            // Add the new class only once
            cardImgElement.classList.add(newClass);
        }
    }
}

function updateCurrentTurn(roomId, newTurn) {
    fetch(`update_current_turn.php?roomID=${roomId}&newTurn=${newTurn}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                console.log('Current turn updated successfully');
            } else {
                console.error('Error updating current turn:', data.error);
            }
        })
        .catch(error => {
            console.error('Error updating current turn:', error);
        });
}

async function updateRevealedCards(index, roomId, actualCardPath) {
    const cardImgElement = document.getElementById(`cardImg${index}`);

    if (!cardImgElement) {
        console.error(`CardImg${index} element not found.`);
        return;
    }

    try {
        const response = await fetch(`update_revealed_cards.php?roomID=${roomId}&clickedCardPath=${encodeURIComponent(actualCardPath)}`);

        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const responseData = await response.json();

        if (responseData.status === 'success') {
            
            if (responseData.message === 'Card already revealed') {
                console.log(`Card at index ${index} is already revealed.`);
                return;  // Terminate the function
            }

        } else {
            console.error('Error updating revealed cards and turn:', responseData.message);
        }
    } catch (error) {
        console.error('Error updating revealed cards and turn:', error);
    }

    // Additional logic here, if needed
}



var playerID = getPlayerIDFromURL();
function updateGameState(roomId) {
    // Fetch clicked card indices for the room
    fetch(`get_clicked_card.php?roomID=${roomId}`)
        .then(response => response.json())
        .then(data => {

            $.ajax({
        url: 'get_game_state.php',  // Update with the correct path to your PHP script
        type: 'GET',
        data: { roomID: getRoomIDFromURL() },
        dataType: 'json',
        success: function (data) {
            // Update the DOM elements dynamically
            $('.helo').text(data.player1_name + ' Score: ' + data.player1_score);
            $('.helo2').text(data.player2_name + ' Score: ' + data.player2_score);
            $('.turn').text('Turn: ' + (data.turn === 'player1' ? data.player1_name : data.player2_name));

            // Update card images
           const cardContainer = $('#cardContainer');
           cardContainer.empty();
           console.log(data.cards);
            $.each(data.cards, function(index, actualCardPath) {
                const cardHTML = `
                    <div class="card" data-index="${index}" onclick="revealCard("${index}","${roomId}");">
                        <img id="cardImg${index}" src="${actualCardPath}" alt="Card Image" class ="image">
                    </div>
                `;
                cardContainer.append(cardHTML);
            });



            revealed(data.revealed);
            // Update removed cards
            updateRemovedCards('1', data.player1_removed);
            updateRemovedCards('2', data.player2_removed);
        },
        error: function () {
            console.error('Failed to update game state');
        }
    });

        })
        .catch(error => console.error('Error fetching clicked card indices:', error));
}

function updateRemovedCards(player, removedCards) {
    var removedCardsContainer = $('.removed-cards-column' + player);
    removedCardsContainer.empty();

    if (removedCards !== null) {
        // Reverse the array to display cards in reverse order
        removedCards.reverse();

        removedCards.forEach(function (removedCard) {
            removedCardsContainer.append('<img src="..' + removedCard + '" alt="Removed Card" class="removed-card" >');
        });
    } else {
        // Handle the case when removedCards is null (optional)
        removedCardsContainer.append('<p>No removed cards</p>');
    }
}

function revealed(cards) {
    const cardContainer2 = $('.card-container2');
    cardContainer2.empty();

    if (cards !== null) {
        cards.reverse();
        cards.forEach(function (removedCard) {
            cardContainer2.append('<img src="' + removedCard + '" alt="revealed" class="revealed" >');
        });
    } else {
        cardContainer2.append('<p>No cards</p>');
    }
}


function getRoomIDFromURL() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('roomID');
}  


console.log("Room ID: " + roomID);

function getby() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('opponentType');
}  

async function getCardIndicesFromDatabase(roomID) {
    try {
        const response = await fetch(`get_card_indices.php?roomID=${roomID}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Error fetching card indices:', error.message);
        throw error;
    }
}


function isCardIndexInDatabase(index, cardIndices) {
    return Array.isArray(cardIndices) && cardIndices.includes(index);
}

const a = getby();
let b = true;
let c = true;

async function what() {
    try {

        const currentTurn = await fetchCurrentTurn(roomID);
        if (currentTurn !== playerID) {
            
            updateGameState(roomID);
            b = true;
            c = true;
        } else {
            
            b = false;
        }

        if (b === false && c === true) {
            updateGameState(roomID);
            c = false;
        }

        if (a === 'computer') {
            let randomNumber = Math.floor(Math.random() * 52);

            const cardIndices = await getCardIndicesFromDatabase(roomID);

            while (isCardIndexInDatabase(randomNumber, cardIndices)) {
                randomNumber = Math.floor(Math.random() * 52);
            }

            if (!isCardIndexInDatabase(randomNumber, cardIndices)) {
                if (currentTurn === 'player2') {
                    const cardElement = document.querySelector(`.card[data-index="${randomNumber}"]`);
                    if (cardElement) {
                        try {
                            await revealCard(randomNumber, roomID);
                            cardElement.classList.add('pop-out');
                            await new Promise(resolve => setTimeout(resolve, 500));
                        } catch (error) {
                            console.error("Error while revealing card:", error);
                        }
                    }
                }
            }
        }

        await fetch_scores(roomID);

        
    } catch (error) {
        console.log('Error:', error);
    }

    const score = document.querySelector(".helo");
    const score2 = document.querySelector(".helo2");

    makeDraggable(score);

    makeDraggable(score2);

    function makeDraggable(container) {
        let isDragging = false;
        let offsetX, offsetY;

        function startDragging(clientX, clientY) {
            isDragging = true;
            offsetX = clientX - container.getBoundingClientRect().left;
            offsetY = clientY - container.getBoundingClientRect().top;
        }

        container.addEventListener("mousedown", (e) => {
            e.preventDefault();
            startDragging(e.clientX, e.clientY);
        });

        container.addEventListener("touchstart", (e) => {
            e.preventDefault();
            const touch = e.touches[0];
            startDragging(touch.clientX, touch.clientY);
        });

        document.addEventListener("mousemove", (e) => {
            if (isDragging) {
                container.style.left = e.clientX - offsetX + "px";
                container.style.top = e.clientY - offsetY + "px";
            }
        });

        document.addEventListener("touchmove", (e) => {
            if (isDragging) {
                const touch = e.touches[0];
                container.style.left = touch.clientX - offsetX + "px";
                container.style.top = touch.clientY - offsetY + "px";
            }
        });

        function stopDragging() {
            isDragging = false;
        }

        document.addEventListener("mouseup", stopDragging);
        document.addEventListener("touchend", stopDragging);
        document.addEventListener("touchcancel", stopDragging);
    }


    // Recursive call
    what();
}

what();

</script>
</body>
</html>