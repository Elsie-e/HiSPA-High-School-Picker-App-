<?php
session_start();

include("classes/connect.php");
include("classes/adminloginclass.php");
include("classes/classthatloadsadmindata.php");


$username = "";
$password = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = new loginclass();
    $result = $login->evaluate($_POST); 

    if ($result) {
        echo "<script>alert('$result');</script>";
    } else {
        // Assuming the loginclass's evaluate method sets the session on success
        header("Location: addschoolpage.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HiSPA - ADMIN LOG IN</title>
    <style>
        body {
            font-family: Candara, sans-serif;
            background-color: #E8D8C4; /* Light background color */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }
        .container {
            background-color: rgba(199, 183, 163, 0.8); /* Semi-transparent container */
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        h1, h2 {
            color: #561C24; /* Dark red color for headers */
            margin-bottom: 20px;
        }
        input[type="text"], input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #6D2932; /* Dark red border */
            border-radius: 4px;
            background-color: rgba(232, 216, 196, 0.7); /* Light semi-transparent background */
            color: #561C24; /* Dark red text color */
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #6D2932; /* Dark red button background */
            border: none;
            border-radius: 4px;
            color: #E8D8C4; /* Light text color */
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #561C24; /* Darker red on hover */
        }
        .signup-link {
            margin-top: 20px;
            display: block;
            text-align: right;
        }
        .signup-link a {
            color: #6D2932; /* Dark red link color */
            text-decoration: none;
        }
        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>HiSPA</h1>
        <h2>ADMIN LOG IN</h2>
        <form action="" method="post">
            <input type="text" name="username" placeholder="Admin Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Log In</button>
        </form>
        <div class="signup-link">
            <span>Do not have an account? </span><a href="adminsignup.php">Sign up</a>
        </div>
    </div>
</body>
</html>
