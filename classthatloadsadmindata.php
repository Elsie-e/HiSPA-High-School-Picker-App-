<?php

class classthatloadsadmindata 
{
    //private $error = "";

    // Method to get user data
    public function getdata($username)
    {
        $query = "SELECT * FROM adminusers WHERE username = '$username' LIMIT 1";

        $DB = new connectclass();
        $result = $DB->read($query);

        if($result) {
            $row = $result[0];
            return $row;
        } else {
            return false;
        }
    }
}
?>
