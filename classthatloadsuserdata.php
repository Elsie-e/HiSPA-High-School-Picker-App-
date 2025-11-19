<?php

class classthatloadsuserdata 
{
    //private $error = "";

    // Method to get user data
    public function getdata($username,)
    {
        $query = "SELECT * FROM users WHERE username = '$username' LIMIT 1";

        $DB = new connectclass();
        $result = $DB->read($query);

        if($result) {
            $row = $result[0];
            return $row;
        } else {
            return false;
        }
    }
        // add to favourites method
    
        public function addToFavorites($username) {
            $db = new connectclass();
            $conn = $db->connect();
    
            // Replace 'favorites' with your actual favorites table and adjust columns as needed
            $query = "INSERT INTO favorites (username) VALUES ('$username')";
    
            if ($conn->query($query) === TRUE) {
                return true;
            } else {
                return false;
            }
        }

            // get favourites
        
            public function getFavorites($username) {
                $db = new connectclass();
                $conn = $db->connect();
        
                $query = "SELECT schoolname FROM favorites WHERE username = '$username'";
                $result = $conn->query($query);
        
                $favorites = [];
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $favorites[] = $row['schoolname'];
                    }
                }
                return $favorites;
            }
        
    }
    
?>
