<?php
session_start();

$response = array('success' => false, 'playerID' => '');

if (isset($_SESSION['playerID'])) {
    $response['success'] = true;
    $response['playerID'] = $_SESSION['playerID'];
} else {
    $response['success'] = false;
}

// Send the JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
