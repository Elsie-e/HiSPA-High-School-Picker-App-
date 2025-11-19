<?php

class signupclass 
{
    private $error = "";

    // Method to evaluate the sign-up data
    public function evaluate($data)
    {
        $DB = new connectclass();

        foreach ($data as $key => $value) {
            if (empty($value)) {
                $this->error .= "$key is empty! ";
            }
        }

        // Validate username: no numbers allowed
        if (!preg_match('/^[a-zA-Z]+$/', $data['username']) || strstr($value, " ")){ // an alternative[did not really work] (is_numeric($value)){ 
            $this->error .= "Username cannot contain numbers, special characters or spaces! ";
        }

        if (!preg_match('/^[0-9]+$/', $data['password'])){ // since i used INT on my DB [password must be numbers]
            $this->error .= "Password should only contain numbers";
        }

        // Validate password confirmation
        if ($data['password'] !== $data['repassword']) {
            $this->error .= "Passwords do not match! ";
        }


        // Check if username already exists
        $username = $data['username'];
        $query = "SELECT * FROM adminusers WHERE username = '$username'";
        $result = $DB->read($query);

        if ($result) {
            $this->error .= "Username is already taken! ";
        }

        if ($this->error == "") {
            // No error
            $this->createUser($data);
        } else {
            return $this->error;
        }


    }


    // Method to create a new user
    private function createUser($data)
    {
        $username = $data['username'];
        $password = $data['password'];
        $gender = $data['gender'];

        // Query to insert user data into the database
        $query = "INSERT INTO adminusers (username, password, gender) VALUES ('$username', '$password', '$gender')";
        
        // Create an instance of connectclass to execute the query
        $DB = new connectclass();
        $DB->save($query);
    }
    
}


?>
