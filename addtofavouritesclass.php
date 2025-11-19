<?php
session_start();
include("classes/connect.php");
include("classes/classthatloadsuserdata.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (isset($data['username'])) {
        $username = $data['username'];
        
        // Perform database operation to add to favorites
        // Assuming you have a method in classthatloadsuserdata to handle this
        $ctlud = new classthatloadsuserdata();
        $result = $ctlud->addToFavorites($username);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Added to favorites successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add to favorites.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request data.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
