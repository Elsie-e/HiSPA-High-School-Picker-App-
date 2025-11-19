<?php
session_start();

include("classes/connect.php");
include("classes/loginclass.php");
include("classes/updateclass.php");
include("classes/classthatloadsuserdata.php");
//include("classes/deleter.php");





// Check if user is logged in
if(isset($_SESSION['users_username'])) {
    $username = $_SESSION['users_username'];
    $login = new loginclass();

    $result = $login->checklogin($username);

    if($result) {
        // Retrieve user data
        $ctlud = new classthatloadsuserdata();
        $user_data = $ctlud->getdata($username);
        //$favorites = $ctlud->getFavorites($username); // Retrieve user favorites


        if(!$user_data) {
            header("Location: login.php");
            exit;
        }

    } else {
        header("Location: login.php");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}

/*$username = "";
$firstname = "";
$lastname = "";
$password = "";
$gender = "";
$county = "";*/

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $update = new updateclass();
    $result = $update->updateUser($_POST);

    if ($result) {
        echo "<script>alert('$result');  </script>";
        //header("Location: updateprofile.php");
        //die;
        //window.location.reload(); 


    } else {
        echo "<script>alert('Profile updated successfully!'); ; </script>"; 
        header("Location: updateprofile.php");
        die;
       
    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - HiSPA</title>
    <style>
        body {
            font-family: Garamond, sans-serif;
            background-color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0;
            padding: 17px;
        }
        header {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 1200px;
            margin-bottom: 9px;
        }
        .logo {
            font-family: Candara, sans-serif;
            font-size: 24px;
            font-weight: bold;
            color: #3C3633; /* Logo text color */
        }
        nav a {
            margin-left: 20px;
            text-decoration: none;
            color: #3C3633; /* Navigation links color */
            font-size: 16px;
        }
        .profile-container {
            width: 100%;
            max-width: 800px;
            margin: 20px 0;
        }
        .profile-section, .favorites-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .profile-section h2, .favorites-section h2 {
            margin-top: 0;
            color: #3C3633; /* Section title color */
        }
        .profile-form label {
            display: block;
            margin-bottom: 8px;
            color: #3C3633; /* Label text color */
        }
        .profile-form input, .profile-form select {
            width: 95%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: Garamond, sans-serif;
        }
        .profile-form button {
            background-color: #3C3633;
            color: #EEEDEB;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-family: Garamond, sans-serif;
            cursor: pointer;
        }
        .profile-form button:hover {
            background-color: #2C2A28;
        }
        .favorites-list {
            list-style-type: none;
            padding: 0;
        }
        .favorites-list li {
            background-color: #fff;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">HiSPA</div>
        <nav>
            <a href="homepage.php">Home</a>
            <!--<a href="deleter.php">Delete Profile</a>-->
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div style="font-weight: bold; font-size: 30px;">
            Welcome to your profile <?php echo htmlspecialchars($user_data['firstname'])?>!!!
        </div>

    <div class="profile-container">
        <div class="profile-section">
            <h2>Update Profile</h2>
        <form class="profile-form" method="POST" action="" id="profileForm">
            <label for="username">Username</label>
                <input style="color: grey;" type="text" id="username" name="username" value="<?php echo htmlspecialchars($user_data['username']); ?> (not editable)" required, readonly> 

                <label for="first-name">First Name</label>
                <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($user_data['firstname']); ?>" required>

                <label for="last-name">Last Name</label>
                <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($user_data['lastname']); ?>" required>

                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>

                <label for="county">County</label>
                <select id="county" name="county" required>
                    <option value="">Select County</option>
                    <option value="baringo">Baringo</option>
                    <option value="bomet">Bomet</option>
                    <option value="bungoma">Bungoma</option>
                    <option value="busia">Busia</option>
                    <option value="elgeyo-marakwet">Elgeyo-Marakwet</option>
                    <option value="embu">Embu</option>
                    <option value="garissa">Garissa</option>
                    <option value="homa-bay">Homa Bay</option>
                    <option value="isiolo">Isiolo</option>
                    <option value="kajiado">Kajiado</option>
                    <option value="kakamega">Kakamega</option>
                    <option value="kericho">Kericho</option>
                    <option value="kiambu">Kiambu</option>
                    <option value="kilifi">Kilifi</option>
                    <option value="kirinyaga">Kirinyaga</option>
                    <option value="kisii">Kisii</option>
                    <option value="kisumu">Kisumu</option>
                    <option value="kitui">Kitui</option>
                    <option value="kwale">Kwale</option>
                    <option value="laikipia">Laikipia</option>
                    <option value="lamu">Lamu</option>
                    <option value="machakos">Machakos</option>
                    <option value="makueni">Makueni</option>
                    <option value="mandera">Mandera</option>
                    <option value="marsabit">Marsabit</option>
                    <option value="meru">Meru</option>
                    <option value="migori">Migori</option>
                    <option value="mombasa">Mombasa</option>
                    <option value="muranga">Murang'a</option>
                    <option value="nairobi">Nairobi</option>
                    <option value="nakuru">Nakuru</option>
                    <option value="nandi">Nandi</option>
                    <option value="narok">Narok</option>
                    <option value="nyamira">Nyamira</option>
                    <option value="nyandarua">Nyandarua</option>
                    <option value="nyeri">Nyeri</option>
                    <option value="samburu">Samburu</option>
                    <option value="siaya">Siaya</option>
                    <option value="taita-taveta">Taita-Taveta</option>
                    <option value="tana-river">Tana River</option>
                    <option value="tharaka-nithi">Tharaka-Nithi</option>
                    <option value="trans-nzoia">Trans-Nzoia</option>
                    <option value="turkana">Turkana</option>
                    <option value="uasin-gishu">Uasin Gishu</option>
                    <option value="vihiga">Vihiga</option>
                    <option value="wajir">Wajir</option>
                    <option value="west-pokot">West Pokot</option>
                </select>

                <button type="submit" >Update Profile</button>
                <button type="button" onclick="discardChanges()">Discard Changes</button>
                <!--<button id="delete" type="button" onclick="deleteProfile()">Delete Profile</button>-->

            </form>
        </div>
       <!-- <div class="favorites-section">
            <h2>Favorites</h2>
            <ul class="favorites-list">
                <?php
                /*if (!empty($favorites)) {
                    foreach ($favorites as $favorite) {
                        echo "<li>" . htmlspecialchars($favorite) . "</li>";
                    }
                } else {
                    echo "<li>No favorites added yet.</li>";
                }*/
                ?>
            </ul>
        </div>-->
    </div>

    <script>
function discardChanges() {
    document.getElementById("profileForm").reset(); // Resets the form fields to their default values
    window.location.reload(); // Reloads the page to reset to the original data
}

/*function deleteProfile() {
    if (confirm("Are you sure you want to delete your profile? This action cannot be undone.")) {
        // Send an AJAX request to the deleteProfile.php script
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "deleter.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function() {
            if (xhr.status === 200) {
                alert("Profile deleted successfully.");
                window.location.href = "logout.php"; // Redirect to logout page or home page after deletion
            } else {
                alert("An error occurred while trying to delete your profile.");
            }
        };
        xhr.send("username=<?php //echo urlencode($user_data['username']); ?>");
    }
}*/
</script>


</body>
</html>
