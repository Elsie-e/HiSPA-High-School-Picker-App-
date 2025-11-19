<?php

class updateclass
{
    private $error = "";

    public function updateUser($data)
    {
        //$DB = new connectclass();

        foreach ($data as $key => $value) {
            if (empty($value)) {
                $this->error .= "$key is empty! ";
            }
        }

        // Validate firstname and lastname: no numbers allowed
        if (!preg_match('/^[a-zA-Z]+$/', $data['firstname'])) {
            $this->error .= "Firstname cannot contain numbers or special characters! ";
        }
        if (!preg_match('/^[a-zA-Z]+$/', $data['lastname'])) {
            $this->error .= "Lastname cannot contain numbers or special characters! ";
        }

        if ($this->error == "") {
            // No error
            $this->performUpdate($data);
            return false; // No error message
        } else {
            return $this->error;
        }
    }

    private function performUpdate($data)
    {
        $username = $_SESSION['users_username'];
        $firstname = $data['firstname'];
        $lastname = $data['lastname'];
        $gender = $data['gender'];
        $county = $data['county'];

        // Query to update user profile in the database
        $query = "UPDATE users SET firstname='$firstname', lastname='$lastname', gender='$gender', county='$county' WHERE username='$username'";
        //$query = "INSERT INTO users (username,firstname,lastname, gender,county) VALUES ('$username','$firstname','$lastname', '$gender','$county'')WHERE username='$username'";

        // Create an instance of connectclass to execute the query
        $DB = new connectclass();
        $DB->save($query);
    }



}




/*class updateclass 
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
        if (!preg_match('/^[a-zA-Z]+$/', $data['username'])) {
            $this->error .= "Username cannot contain numbers or special characters! ";
        }

        // Validate first name: no numbers allowed
        if (!preg_match('/^[a-zA-Z]+$/', $data['firstname'])) {
            $this->error .= "First name cannot contain numbers or special characters! ";
        }

        // Validate last name: no numbers allowed
        if (!preg_match('/^[a-zA-Z]+$/', $data['lastname'])) {
            $this->error .= "Last name cannot contain numbers or special characters! ";
        }

        // Check if username already exists
        $username = $data['username'];
        $query = "SELECT * FROM users WHERE username = '$username'";
        $result = $DB->read($query);

        if ($result) {
            $this->error .= "Username is already taken! ";
        }

        if ($this->error == "") {
            // No error
            $this->updateUser($data);
        } else {
            return $this->error;
        }
    }

    // Method to update profile
    public function updateUser($data)
    {
        $firstname = $data['firstname'];
        $lastname = $data['lastname'];
        $username = $data['username'];
        $password = $data['password'];
        $gender = $data['gender'];
        $county = $data['county'];

        // Query to update user profile in the database
        $query = "UPDATE users SET firstname='$firstname', lastname='$lastname', password='$password', gender='$gender', county='$county' WHERE username='$username'";

        // Create an instance of connectclass to execute the query
        $DB = new connectclass();
        $DB->save($query);
    }
}*/

?>
