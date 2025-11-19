<?php

class updateclass
{

//update admin

    public function updateUser($data)
    {
        //$DB = new connectclass();

        foreach ($data as $key => $value) {
            if (empty($value)) {
                $this->error .= "$key is empty! ";
            }
        }

        // Validate firstname and description: no numbers allowed
        if (!preg_match('/^[a-zA-Z]+$/', $data['schoolname'])) {
            $this->error .= "Schoolname cannot contain numbers or special characters! ";
        }

        if ($this->error == "") {
            // No error
            $this->performadminUpdate($data);
            return false; // No error message
        } else {
            return $this->error;
        }
    }

    private function performadminUpdate($data)
    {
        $username = $_SESSION['adminusers_username'];
        $schoolname = $data['schoolname'];
        $description = $data['description'];
        $achievements = $data['achievements'];
        $requirements = $data['requierements'];
        $gender = $data['gender'];
        $county = $data['county'];

        // Query to update user profile in the database
        $query = "UPDATE adminusers SET schoolname='$schoolname', description='$description', achievements='$achievements', gender='$gender', requirements='$requirements', county='$county',  WHERE username='$username'";

        // Create an instance of connectclass to execute the query
        $DB = new connectclass();
        $DB->save($query);
    }

}


?>
