<?php

class loginclass 
{
    public function evaluate($data) {
        // Assuming validate credentials method
        $username = $data['username'];
        $password = $data['password'];

        // Example check
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";

        $DB = new connectclass();
        $result = $DB->read($query);

        if($result) {
            // Assuming successful login sets the session
            $_SESSION['users_username'] = $username;
            return false; // No error
        } else {
            return "Invalid username or password!";
        }
    }

    public function checklogin($username) {
        // Example check for user session validity
        if(isset($_SESSION['users_username']) && $_SESSION['users_username'] == $username) {
            return true;
        } else {
            return false;
        }
    }


}



//this code was not really working
/*<?php
/*class loginclass 
{
    private $error = "";

    // Method to evaluate 
    public function evaluate($data)
    {
        $username = addslashes($data['username']);
        $password = addslashes($data['password']); // addslashes secures my website 

        // Query to insert user data into the database
        $query = "select * from users where username = '$username' limit 1";
        
        // Create an instance of connectclass to execute the query
        $DB = new connectclass();
        $result =$DB->read($query);

        if($result){
            $row = $result[0];
            if($password == $row['password']){
                //create session data
                $_SESSION ['HiSPA_username']= $row['username'];

            }else{
                $this->error .= "Password is Incorrect <br>!!!";
            }

        }else{
            $this->error .= "No such username found <br>";
        }
            return $this->error;
        }

        public function checklogin($id){

        // Query 
        $query = "select username from users where username = '$id' limit 1"; // i was suppoased to use a user id but i did not (my primary key is the username)
        
        // Create an instance of connectclass to execute the query
        $DB = new connectclass();
        $result =$DB->read($query);

        if($result){
            return true; 

        }
        return false;

        } 


    }
?>*/

?>
