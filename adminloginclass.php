<?php

class loginclass 
{
    public function evaluate($data) {
        // Assuming validate credentials method
        $username = $data['username'];
        $password = $data['password'];

        // Example check
        $query = "SELECT * FROM adminusers WHERE username = '$username' AND password = '$password' LIMIT 1";

        $DB = new connectclass();
        $result = $DB->read($query);

        if($result) {
            // Assuming successful login sets the session
            $_SESSION['adminusers_username'] = $username;
            return false; // No error
        } else {
            return "Invalid username or password!";
        }
    }

    public function checklogin($username) {
        // Example check for user session validity
        if(isset($_SESSION['adminusers_username']) && $_SESSION['adminusers_username'] == $username) {
            return true;
        } else {
            return false;
        }
    }


}


?>