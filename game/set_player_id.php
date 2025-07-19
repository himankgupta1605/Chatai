<?php
session_start();

$response = array('success' => false, 'message' => '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['playerID'])) {
        // Validate and sanitize the player ID
        $playerID = filter_var($_POST['playerID'], FILTER_SANITIZE_STRING);

        // Set the player ID in the session
        $_SESSION['playerID'] = $playerID;

        $response['success'] = true;
        $response['message'] = 'Player ID set successfully.';
    } else {
        $response['message'] = 'Player ID is missing in the request.';
    }
} else {
    $response['message'] = 'Invalid request method. Use POST.';
}

// Send the JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
