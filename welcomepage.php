<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HiSPA - Welcome</title>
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
            font-size: 24px;
            font-family: Candara, sans-serif;
            font-weight: bold;
            color: #3C3633; /* Logo text color */
        }
        nav {
            display: flex;
            align-items: center;
            position: relative;
        }
        nav > div, nav > a {
            position: relative;
            margin-left: 20px;
        }
        nav a {
            text-decoration: none;
            color: #3C3633; /* Navigation links color */
            font-size: 16px;
        }
        nav .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #fff;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
            border-radius: 5px;
            overflow: hidden;
            width: 150px;
        }
        nav .dropdown a {
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            color: #3C3633;
        }
        nav .dropdown a:hover {
            background-color: #f1f1f1;
        }
        nav .dropdown-trigger:hover .dropdown {
            display: block;
        }
        .hero {
            text-align: center;
            font-family: Times, sans-serif;
            margin-bottom: 15px;
            color: #3C3633; /* Hero section text color */
        }
        .hero h1 {
            font-size: 31px;
        }
        .hero p {
            font-size: 18px;
            color: #747264; /* Hero section subtext color */
        }
        .services {
            display: flex;
            justify-content: space-around;
            width: 95%;
            max-width: 1200px;
        }
        .service {
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 0px rgba(0, 0, 0, 0.1); /*the shadow incase i want it back */
            width: 25%;
        }
        .service img {
            width: 100%;
            height: 200px; /* Fixed height */
            object-fit: cover; /* Maintain aspect ratio, cover the assigned space */
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .service h3 {
            font-size: 24px;
            color: #3C3633; /* Service title color */
            margin-bottom: 10px;
        }
        .service p {
            font-size: 16px;
            color: #747264; /* Service description color */
            margin-bottom: 20px;
        }
        .service a {
            text-decoration: none;
            color: #3C3633; /* Button text color */
            font-weight: bold;
            padding: 10px 15px;
            border: 2px solid #3C3633; /* Button border color */
            border-radius: 7px;
        }
        .service a:hover {
            background-color: #3C3633; /* Button hover background color */
            color: #EEEDEB; /* Button hover text color */
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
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
            <div class="dropdown-trigger">
                <a href="#">New User</a>
                <div class="dropdown">
                    <a href="signuppage.php">Student Sign Up</a>
                    <a href="adminsignup.php">Admin Sign Up</a>
                </div>
            </div>
            <a href="#" id="contact-us-link">Contact Us</a>
            <a href="#" id="about-us-link">About Us</a>
        </nav>
    </header>
    <div class="hero">
        <h1>Unlock Your Future with HiSPA! Pick the School That Fits You Best!</h1>
        <p> Your dream High school is one click away with HiSPA as 
            we offer you a platform to peruse over many highschools and pick the one that fits you most!
        </p>
    </div>
    <div class="services">
        <div class="service">
            <img src="studentsimg.png" alt="School 1">
            <h3>High School Search</h3>
            <p>Find the best high schools in Kenya with detailed information.</p>
            <a href="login.php">Student Login</a>
        </div>
        <div class="service">
            <img src="exploreimg.png" alt="School 2">
            <h3>Explore</h3>
            <p>First time with us? Explore the app by creating an account. </p>
            <a href="signuppage.php">Start Your Search</a>
        </div>
        <div class="service">
            <img src="schoolsimg4.png" alt="School 3">
            <h3>Add your institution</h3>
            <p>Add your institution on HiSPA to make it more discoverable.</p>
            <a href="adminlogin.php">School Admin Login</a>
        </div>
    </div>

    <!-- Modal for About Us -->
    <div id="about-us-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>About Us</h2>
            <p>HiSPA is a comprehensive platform designed to manage and update school profiles easily. 
                From adding extracurricular activities to updating school requirements, we aim to make school 
                information accessible and up-to-date for everyone. Thank you for using our platform!</p>
        </div>
    </div>

    <!-- Modal for Contact Us -->
    <div id="contact-us-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Contact our teams</h2>
            <p> 
                Contact our team today for any inquiries <br>
                Email: thehispateam@gmail.com <br>
                Phone number: +254 114 506 918 <br>
                              +254 759 453 245 <br>
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // About Us Modal
            var aboutUsModal = document.getElementById("about-us-modal");
            var aboutUsBtn = document.getElementById("about-us-link");
            var aboutUsClose = aboutUsModal.getElementsByClassName("close")[0];

            aboutUsBtn.onclick = function() {
                aboutUsModal.style.display = "block";
            }

            aboutUsClose.onclick = function() {
                aboutUsModal.style.display = "none";
            }

            // Contact Us Modal
            var contactUsModal = document.getElementById("contact-us-modal");
            var contactUsBtn = document.getElementById("contact-us-link");
            var contactUsClose = contactUsModal.getElementsByClassName("close")[0];

            contactUsBtn.onclick = function() {
                contactUsModal.style.display = "block";
            }

            contactUsClose.onclick = function() {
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
