<?php
//session_start();

//include("classes/connect.php"); // Include database connection

// Check if user is logged in
if (!isset($_SESSION['users_username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['users_username'];

// Ensure username is provided
if (isset($_POST['username'])) {
    $username = $_POST['username'];

    // Prepare and execute the deletion query
    $query = "DELETE FROM users WHERE username = ?";
    $stmt = $pdo->prepare($query);
    
    if ($stmt->execute([$username])) {
        // Optionally, clear the session and log the user out
        session_destroy();
        header("Location: login.php"); // Redirect to login page after deletion
    } else {
        http_response_code(500); // Internal server error
    }
} else {
    http_response_code(400); // Bad request
}
?>
