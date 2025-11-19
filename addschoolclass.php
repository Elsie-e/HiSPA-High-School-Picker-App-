<?php

class addschoolclass
{
    private $error = "";

    public function updateUser($data)
    {
        foreach ($data as $key => $value) {
            if (empty($value) && !in_array($key, ['descriptions', 'achievements', 'clubs','sports','departmets'])) {
                $this->error .= "$key is empty! ";
            }
        }

        // Validate schoolname: no numbers allowed (if required)
        if (!preg_match('/^[a-zA-Z\s]+$/', $data['schoolname'])) {
            $this->error .= "Schoolname cannot contain numbers or special characters (except spaces)! ";
        }

        // Check if required keys are present in $data
        if (!isset($data['requirements'])) {
            $this->error .= "Requirements is missing! ";
        }
        if (!isset($data['gender'])) {
            $this->error .= "Gender is missing! ";
        }
        if (!isset($data['county'])) {
            $this->error .= "County is missing! ";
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
    $descriptions = isset($data['descriptions']) ? $data['descriptions'] : '';
    $achievements = isset($data['achievements']) ? $data['achievements'] : '';
    $requirements = isset($data['requirements']) ? $data['requirements'] : '';
    $gender = isset($data['gender']) ? $data['gender'] : '';
    $county = isset($data['county']) ? $data['county'] : '';
    $clubs = isset($data['clubs']) ? $data['clubs'] : '';
    $sports = isset($data['sports']) ? $data['sports'] : '';
    $departments = isset($data['departments']) ? $data['departments'] : '';
    $contacts = isset($data['contacts']) ? $data['contacts'] : '';


    // Prepare SQL query
    $query = "UPDATE adminusers SET 
        schoolname = ?, 
        descriptions = ?, 
        achievements = ?, 
        gender = ?, 
        requirements = ?, 
        county = ?, 
        clubs = ?, 
        sports = ?, 
        departments = ?,
        contacts = ?
        WHERE username = ?";

    // Create an instance of connectclass to execute the query
    $DB = new connectclass();
    $conn = $DB->connect();
    $stmt = $conn->prepare($query);

    if ($stmt) {
        // Bind parameters
        $stmt->bind_param(
            'sssssssssss',
            $schoolname,
            $descriptions,
            $achievements,
            $gender,
            $requirements,
            $county,
            $clubs,
            $sports,
            $departments,
            $contacts,
            $username
           
        );

        // Execute the statement
        if (!$stmt->execute()) {
            $this->error .= "Failed to update record: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $this->error .= "Failed to prepare statement: " . $conn->error;
    }

    $conn->close();
}

/*/ Method to delete a user by username
public function deleteUser($username) {
    $DB = new connectclass();
    $conn = $DB->connect();

    if ($conn->connect_error) {
        return "Connection failed: " . $conn->connect_error;
    }

    $query = "DELETE FROM adminusers WHERE username = ?";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param('s', $username);
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            return "User deleted successfully.";
        } else {
            $error = "Error deleting user: " . $stmt->error;
            $stmt->close();
            $conn->close();
            return $error;
        }
    } else {
        $error = "Failed to prepare statement: " . $conn->error;
        $conn->close();
        return $error;
    }
}*/

}


?>
