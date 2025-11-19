<?php
session_start();

// Include the correct path to the connect file
include("classes/connect.php");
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
    $update = new addschoolclass(); // Change to addschoolclass
    $result = $update->updateUser($_POST); // Call the updateUser method

    if ($result) {
        echo "<script>alert('$result');</script>"; // Show error message if any
    } else {
        echo "<script>alert('Profile updated successfully!');</script>"; // Success message
        header("Location: addschoolpage.php");
        exit;
    }


    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $update = new addschoolclass(); // Change to addschoolclass
        $result = $update->updateUser($_POST); // Call the updateUser method
    
        if ($result) {
            echo "<script>alert('$result');</script>"; // Show error message if any
        } else {
            echo "<script>alert('Profile updated successfully!');</script>"; // Success message
            header("Location: addschoolpage.php");
            exit;
        }
    
       /* // Handle user deletion
        if (isset($_POST['delete_user']) && $_POST['delete_user'] === '1') {
            $delete = new addschoolclass();
            $result = $delete->deleteUser($username);
    
            if ($result === "User deleted successfully.") {
                session_destroy();
                header("Location: adminlogin.php");
                exit;
            } else {
                echo "<script>alert('$result');</script>";
            }
        }*/
    }
    

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HiSPA || Add School Page</title>
    <style>
        body {
            font-family: Garamond, sans-serif;
            position: fixed;
            background-color: #EEEDEB;
            display: flex;
            flex-direction: column;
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
            font-size: 24px;
            font-weight: bold;
            font-family: Candara, sans-serif;
            color: #3C3633;
        }
        nav a {
            margin-left: 20px;
            text-decoration: none;
            color: #3C3633;
            font-size: 16px;
        }
        .main-container {
            display: flex;
            width: 1151PX;
            max-width: 2150px;
            background-color: #E0CCBE;
            padding: 12px;
            border-radius: 8px;
            height: 505px; /* Adjust height based on available viewport */
        }
       
        .school-profile {
            flex: 1;
            background-color: #FFF8F3;
            border-radius: 8px;
            margin-left: 20px;
            position: relative;
            overflow-y: auto; /* Enable vertical scrolling */
            height: auto; /* Adjust height based on available viewport */
        }

        .school-profile h2, ul, h3 {
            flex: 2;
            background-color: #FFF8F3;
            padding: 5px;
            border-radius: 8px;
            margin-left: 17px;
            margin-bottom: 2px;
            position: relative;
        }

        .school-profile .profile-header {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            margin-bottom: 20px;
        }
        .school-profile .profile-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            padding: 0;
        }
        .school-profile .profile-header input {
            position: absolute;
            bottom: 10px;
            left: 20px;
            color: white;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 4px;
        }
        .school-profile button {
            font-family: Garamond, sans-serif;
            padding: 10px 20px;
            margin: 10px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .school-profile .clubs, .sports {
            color: #3C3633; /* Button text color */
            padding: 7px 15px;
            border: 1px solid #3C3633; /* Button border color */
            border-radius: 21px;
            margin-left: 15px;
        }

        .school-profile .achievements, .requirements {
            color: #3C3633; /* Button text color */
            padding: 5px;
            padding-top: 0px;
            border: 0px solid #3C3633; /* Button border color */
            border-radius: 11px;
            margin-left: 15px;
            min-height: 40px;
            max-height: 200px;
            width: 95%;
        }
        .school-profile .images-row img {
            object-fit: cover;
            padding: 10px;
            margin-left: 5px;
            max-width: 200px;
            max-height: 200px;
            display: inline;
        }

        .school-profile label {
            display: block;
            margin-bottom: 8px;
            color: #3C3633; /* Label text color */
            margin-left: 21px;
        }

        .school-profile input, .school-profile select {
            width: 95%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: Garamond, sans-serif;
            margin-left: 21px;
        }

        .school-profile .save {
            background-color: #6D2932;
            color: #E8D8C4;
        }
        .school-profile .discard {
            background-color: #C7B7A3;
            color: #3C3633;
        }
        .school-profile .save:hover {
            background-color: #561C24;
        }
        .school-profile .discard:hover {
            background-color: #E8D8C4;
        }
        .school-profile ul {
            list-style-type: none;
            padding: 0;
        }
        .school-profile ul li {
            padding: 5px 0;
            color: #561C24;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0,0,0);
            background-color: rgba(0,0,0,0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">HiSPA</div>
        <nav>
            <a href="#">You are logged in as @<?php echo $user_data['username']?></a>
            <a href="#" id="contact-us-link">Contact Us</a>
            <a href="#" id="about-us-link">About Us</a>
            <a href="adminlogout.php">Log Out</a>
        </nav>
    </header>

    <div class="main-container" id="homepageview">
        <!-- School profile area -->
        <div class="school-profile" id="school-profile">
            <form id="school-profile" action="" method="post">
                <div class="profile-header">
                    <img src="male1.png" alt="School Image">
                    <input style="width: fit-content; color: white; " type="text" id="schoolname" name="schoolname" placeholder="add school name" value="<?php echo $user_data['schoolname']?>"> <br> 
                </div>
                <div>
                    <input type="text" id="descriptions" name="descriptions" style="width: 95%; min-height: 40px;" placeholder="Add description" value="<?php echo htmlspecialchars($user_data['descriptions'])?>"> 
                </div> 
                <h2>Extracurricular Activities</h2> <p style="padding: 0; border: 0;margin: 0; margin-left: 30px;"></p>
                <h3>Clubs and Societies </h3>
                <input type="text" class="clubs" id="clubs" name="clubs" placeholder="add activities here" value="<?php echo htmlspecialchars($user_data['clubs'])?>"> 
                <h3> Sports</h3>
                <input type="text" class="sports" id="sports" name="sports" placeholder="add sports done here" value="<?php echo htmlspecialchars($user_data['sports'])?>"> 
                <h2>Departments</h2> <p style="padding: 0; border: 0;margin: 0; margin-left: 30px;"></p>
                <input type="text" class="sports" id="departments" name="departments" placeholder="add departments available here" value="<?php echo htmlspecialchars($user_data['departments'])?>"> 
                <h2 style="margin-bottom: 0px;">Achievements</h2>
                <div class="achievements" style="margin-bottom: 0px; padding-left: 0px; height:100%;">
                    <input type="text" id="achievements" name="achievements" placeholder="add any achievements here" value="<?php echo $user_data['achievements']?>" style="width: 99%; min-height: 40px;"> 
                </div> 
                <h2 style="margin-bottom: 0px;">Requirements to join us</h2>
                <div class="requirements" style="margin-bottom: 0px; padding-left: 0px; height: 100%; width: 99%;">
                    <input type="text" id="requirements" name="requirements" placeholder="add requirements to join here" value="<?php echo $user_data['requirements']?>" style="width: 95%; min-height: 40px;">
                    <h2 style="margin-bottom: 0px;">Reach out to us today </h2>
                <div class="requirements" style="margin-bottom: 0px; padding-left: 0px; height: 100%; width: 99%;">
                    <input type="text" id="contacts" name="contacts" placeholder="add your contacts here" value="<?php echo $user_data['contacts']?>" style="width: 95%; min-height: 40px;">

                    <label for="gender">Gender</label>
                    <select type="gender" id="gender" name="gender" required>
                        <option value=""> The School Accepts the <?php echo htmlspecialchars($user_data['gender'])?> gender (change here) </option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="mixed">Mixed</option>
                    </select>
                    <label for="county">County</label>
                    <select type="county" id="county" name="county" required>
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
                    <button class="save" style="margin-left: 19px;">Save Changes</button>
                    <button class="discard" type="button" onclick="discardChanges()">Discard Changes</button>
                    <!-- Add a delete button -->
            <!--<button type="submit" name="delete_user" value="1" onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">Delete Account</button>
                -->
        </div>
            </form>
        </div>
    </div>

    <!-- Modal for About Us -->
    <div id="about-us-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>About Us</h2>
            <p>HiSPA is a comprehensive platform designed to manage and update school profiles easily. From adding extracurricular activities to updating school requirements, we aim to make school information accessible and up-to-date for everyone. Thank you for using our platform!</p>
        </div>
    </div>

    <!-- Modal for contact Us -->
    <div id="contact-us-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Contact our teams</h2>
            <p> 
                Contact out team today for any inquiries <br>
                Email thehispateams@gmail.com <br>
                Phone number +254 114 506 918 <br>
                             +254 759 453 245 <br>

            </p>
        </div>
    </div>

    <script>
        function showSchoolProfile(schoolName) {
            // Update the school profile content dynamically
            document.querySelector('.school-profile h1').textContent = schoolName;
            document.querySelector('.school-profile .profile-header img').src = `school${schoolName.replace(" ", "").toLowerCase()}.jpg`;
            document.querySelector('.school-profile .profile-header img').alt = `${schoolName} Image`;
            document.querySelector('.school-profile ul:nth-of-type(1)').innerHTML = `
                <li>${schoolName} Activity 1</li>
                <li>${schoolName} Activity 2</li>
                <li>${schoolName} Activity 3</li>
            `;
            document.querySelector('.school-profile ul:nth-of-type(2)').innerHTML = `
                <li>${schoolName} Subject 1</li>
                <li>${schoolName} Subject 2</li>
                <li>${schoolName} Subject 3</li>
            `;
        }

        function discardChanges() {
            document.querySelector("form#school-profile").reset(); // Correctly target the form by ID
            window.location.reload(); // Reloads the page to reset to the original data
        }

        // Modal JavaScript
        var modal = document.getElementById("about-us-modal");
        var btn = document.getElementById("about-us-link");
        var span = document.getElementsByClassName("close")[0];

        var modal = document.getElementById("contact-us-modal");
        var btn = document.getElementById("contact-us-link");
        var span = document.getElementsByClassName("close")[0];

        btn.onclick = function() {
            modal.style.display = "block";
        }

        span.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
    // About Us Modal
    var aboutUsModal = document.getElementById("about-us-modal");
    var aboutUsBtn = document.getElementById("about-us-link");
    var aboutUsSpan = aboutUsModal.getElementsByClassName("close")[0];

    aboutUsBtn.onclick = function() {
        aboutUsModal.style.display = "block";
    }

    aboutUsSpan.onclick = function() {
        aboutUsModal.style.display = "none";
    }

    // Contact Us Modal
    var contactUsModal = document.getElementById("contact-us-modal");
    var contactUsBtn = document.getElementById("contact-us-link");
    var contactUsSpan = contactUsModal.getElementsByClassName("close")[0];

    contactUsBtn.onclick = function() {
        contactUsModal.style.display = "block";
    }

    contactUsSpan.onclick = function() {
        contactUsModal.style.display = "none";
    }

    // Click outside of the modal to close it
    window.onclick = function(event) {
        if (event.target == aboutUsModal) {
            aboutUsModal.style.display = "none";
        } else if (event.target == contactUsModal) {
            contactUsModal.style.display = "none";
        }
    }
});

    </script>
</body>
</html>
