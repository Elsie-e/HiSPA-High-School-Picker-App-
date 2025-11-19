<?php

include("classes/connect.php");
include("classes/adminsignupclass.php");

$username = "";
$gender = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $signup = new signupclass();
    $result = $signup->evaluate($_POST);

    if ($result) {
        echo "<script>alert('$result');</script>";
    } else {

         //session variables after successful signup
         session_start();
         $_SESSION['adminusers_username'] = $_POST['username']; // Assuming you have a username field in the signup form
         
        //echo "<script>alert('Sign up successful!');</script>";
        header("Location: addschoolpage.php");
        die;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HiSPA - ADMIN SIGN UP PAGE</title>
    <style>
        body {
            font-family: 'Coffee', Arial, sans-serif;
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
        select, option , input[type="text"], input[type="password"] {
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
        <h2 style="font-size: 18px">SCHOOL ADMINISTRATOR SIGN UP PAGE</h2>
        <form action="" method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="repassword" placeholder="Reenter password" required>
            <select name="gender">
                <option value=""> Gender the school accepts </option>
                <option value="female"> Female </option>
                <option value="male"> Male </option>
                <option value="other">Mixed </option>
            </select>
            <button type="submit">Sign Up</button>
        </form>
        <div class="signup-link">
            <span>Log in to an existing account </span><a href="adminlogin.php">Here!!!</a>
        </div>
    </div>
</body>

<script>
        document.getElementById('signup-form').addEventListener('submit', function(event) {
            var password = document.querySelector('input[name="password"]').value;
            var repassword = document.querySelector('input[name="repassword"]').value;

            if (password !== repassword) {
                alert('Passwords do not match!');
                event.preventDefault(); // Prevent the form from submitting
            }
        });
    </script>
</html>
