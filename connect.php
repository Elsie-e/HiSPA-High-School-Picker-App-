<?php

class connectclass
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $db = "signup";

    // Method to establish a database connection
    public function connect()
    {
        $connection = mysqli_connect($this->host, $this->username, $this->password, $this->db);
        
        // Check for connection error
        if (mysqli_connect_error()) {
            die("Connection failed: " . mysqli_connect_error());
        }
        
        return $connection;
    }

    // Method to read data from the database
    public function read($query)
    {
        $conn = $this->connect(); // Call the connect method
        $result = mysqli_query($conn, $query);

        // Check if the query execution was successful
        if (!$result) {
            return false;
        } else {
            $data = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
            mysqli_close($conn); // Close the connection
            return $data;
        }
    }

    // Method to save data to the database
    public function save($query)
    {
        $conn = $this->connect(); // Call the connect method
        $result = mysqli_query($conn, $query);

        // Check if the query execution was successful
        if (!$result) {
            return false;
        } else {
            mysqli_close($conn); // Close the connection
            return true;
        }
    }

 

}

// Example usage
$DB = new connectclass();


?>
