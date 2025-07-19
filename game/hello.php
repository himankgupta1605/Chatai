<?php
include '../db_connection.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

function findValueKey($array, $valueToFind) {
    return array_keys($array, $valueToFind);
}

function removeElementFromArray($array, $elementToRemove) {
    $keys = array_keys($array, $elementToRemove);
    foreach ($keys as $key) {
        unset($array[$key]);
    }
    return $array;
}

function replaceValueWithNull($array, $clickedCardRank) {
    $keyToReplace = array_search($clickedCardRank, $array);

    if ($keyToReplace !== false) {
        $array[$keyToReplace] = null;
    }

    return $array;
}

function checkAndUpdateSameRank($roomID, $clickedCardPath, $pdo) {
    try {
        $getSelectedCardsQuery = "SELECT cards, revealed_cards, card_indices, player_turn, player1_removed, player2_removed FROM card_game WHERE room_id = ?";
        $stmtGetSelectedCards = $pdo->prepare($getSelectedCardsQuery);
        $stmtGetSelectedCards->execute([$roomID]);
        $selectedCards = $stmtGetSelectedCards->fetch(PDO::FETCH_ASSOC);
        $stmtGetSelectedCards->closeCursor();

        $selectedCardsArray = ($selectedCards !== null && isset($selectedCards['cards'])) ? json_decode($selectedCards['cards'], true) : null;
        $revealedCardsArray = ($selectedCards !== null && isset($selectedCards['card_indices'])) ? json_decode($selectedCards['card_indices'], true) : [];

        if ($selectedCardsArray !== null && $revealedCardsArray !== null) {
            $pathParts = explode('/', $clickedCardPath);
            $fileNameParts = explode('.', end($pathParts));
            $clickedCardRank = reset($fileNameParts);

            $revealedCardValues = array_values($revealedCardsArray);     
            if (in_array($clickedCardRank, $revealedCardValues)) {
                $keysToRemove = findValueKey($revealedCardsArray, $clickedCardRank);

                foreach ($keysToRemove as $key) {
                    $a = $selectedCardsArray[$key]; 
                    $selectedCardsArray[$key] = 'blank.png';
                }


                $prefix = '../';
                if (strpos($clickedCardPath, $prefix) === 0) {
                    $remove = substr($clickedCardPath, strlen($prefix));
                } else {
                    $remove = $clickedCardPath;}


                $index = array_search($remove, $selectedCardsArray);

                if ($index !== false) {
                    $b = $selectedCardsArray[$index];
                    $selectedCardsArray[$index] = 'blank.png';
                }
                else{
                    echo json_encode(['status' => 'error', 'message' => 'b not found']);
                    return;
                }

                $resultArray = replaceValueWithNull($revealedCardsArray, $clickedCardRank);

                $updatedSelectedCardsJSON = json_encode(array_values($selectedCardsArray));
                $updatedRevealedCardsJSON = json_encode($resultArray);


                 $updateCardsQuery = "UPDATE card_game SET cards = ? WHERE room_id = ?";
                $stmtUpdateCards = $pdo->prepare($updateCardsQuery);
                $stmtUpdateCards->execute([$updatedSelectedCardsJSON, $roomID]);

                $updateRevealedCardsQuery = "UPDATE card_game SET card_indices = ? WHERE room_id = ?";
                $stmtUpdateRevealedCards = $pdo->prepare($updateRevealedCardsQuery);
                $stmtUpdateRevealedCards->execute([$updatedRevealedCardsJSON, $roomID]);
                
                
                $currentTurn = $selectedCards['player_turn'];

                // Check the current turn and update the corresponding player_removed column
                if ($currentTurn === 'player1') {
                    $playerRemovedColumn = 'player1_removed';
                } elseif ($currentTurn === 'player2') {
                    $playerRemovedColumn = 'player2_removed';
                } else {
                    // Handle the case where the current turn is neither player1 nor player2
                    echo json_encode(['status' => 'error', 'message' => 'Invalid current turn']);
                    return;
                }

                $existingRemovedCardsJSON = $selectedCards[$playerRemovedColumn];
if ($existingRemovedCardsJSON === null) {
    $existingRemovedCards = [];
} else {
    $existingRemovedCards = json_decode($existingRemovedCardsJSON, true);
}
                $stringRepresentation = implode(", ", $keysToRemove);
                // Add the current removed card information to the array
                $existingRemovedCards[] =  '/'.$a;
                try {
                     $existingRemovedCards[] = '/' . $b;
                   } catch (Exception $e) {
                     // Log or handle the exception as needed
                    return;
                   }


                // Update the player_removed column
                $updatedRemovedCardsJSON = json_encode($existingRemovedCards);
                $updateRemovedCardsQuery = "UPDATE card_game SET $playerRemovedColumn = ? WHERE room_id = ?";
                $stmtUpdateRemovedCards = $pdo->prepare($updateRemovedCardsQuery);
                $stmtUpdateRemovedCards->execute([$updatedRemovedCardsJSON, $roomID]);

                // Continue with the rest of your code

                $updatedRecentlyRemovedCards = [
                    'removedCardPath' => $keysToRemove,
                    'clickedCardPath' => $clickedCardPath,
                ];

                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'updatedCards' => $updatedRecentlyRemovedCards]);
                return;
            }
        }
        header('Content-Type: application/json'); 
        echo json_encode(['status' => 'error', 'message' => 'No matching card found']);
    } catch (Exception $e) {
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Internal Server Error']);
    }
}

$roomID = isset($_GET['roomID']) ? $_GET['roomID'] : null;
$clickedCardPath = isset($_GET['cardPath']) ? $_GET['cardPath'] : null;

checkAndUpdateSameRank($roomID, $clickedCardPath, $pdo);
?>
