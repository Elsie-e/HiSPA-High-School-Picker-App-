<?php
session_start();

// Include the correct path to the connect file
include("classes/connectclass.php");
include("classes/addschoolclass.php");
include("classes/adminloginclass.php");
include("classes/classthatloadsadmindata.php");

// Check if user is logged in
if (isset($_SESSION['adminusers_username'])) {
    $username = $_SESSION['adminusers_username'];
    
    // Retrieve user data
    $ctlud = new classthatloadsadmindata();
    $user_data = $ctlud->getdata($username);

    if (!$user_data) {
        header("Location: adminlogin.php");
        exit;
    }
} else {
    header("Location: adminlogin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle file upload
    if (isset($_FILES['school_image']) && $_FILES['school_image']['error'] == 0) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["school_image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if the file is an actual image
        $check = getimagesize($_FILES["school_image"]["tmp_name"]);
        if ($check !== false) {
            // Check file size (limit to 5MB)
            if ($_FILES["school_image"]["size"] <= 5000000) {
                // Allow certain file formats
                if (in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
                    // Move the uploaded file to the target directory
                    if (move_uploaded_file($_FILES["school_image"]["tmp_name"], $target_file)) {
                        // Update user data with the new image path
                        $update = new addschoolclass();
                        $_POST['images'] = $target_file; // Add the image path to the POST data
                        $result = $update->updateUser($_POST); // Call the updateUser method
                        
                        if ($result) {
                            echo "<script>alert('$result');</script>"; // Show error message if any
                        } else {
                            echo "<script>alert('Profile updated successfully!');</script>"; // Success message
                            header("Location: addschoolpage.php");
                            exit;
                        }
                    } else {
                        echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
                    }
                } else {
                    echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.');</script>";
                }
            } else {
                echo "<script>alert('Sorry, your file is too large.');</script>";
            }
        } else {
            echo "<script>alert('File is not an image.');</script>";
        }
    } else {
        // Handle form submission without file upload
        $update = new addschoolclass();
        $result = $update->updateUser($_POST); // Call the updateUser method

        if ($result) {
            echo "<script>alert('$result');</script>"; // Show error message if any
        } else {
            echo "<script>alert('Profile updated successfully!');</script>"; // Success message
            header("Location: addschoolpage.php");
            exit;
        }
    }
}
?>
