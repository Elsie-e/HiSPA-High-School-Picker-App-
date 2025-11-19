<?php

//working school profile page

// Include necessary classes
include("reviews.php");

// Check if a schoolname is set in the GET parameters
$selected_school_data = null;
$selected_username = null;

if (isset($_GET['schoolname'])) {
    $selected_schoolname = $_GET['schoolname'];

    // Fetch the school data from the database
    $DB = new connectclass();
    $query = "SELECT * FROM adminusers WHERE schoolname = '$selected_schoolname'";
    $result = $DB->read($query);

    if ($result) {
        $selected_school_data = $result[0];
        $selected_username = $selected_school_data['username'];
    }
}

// Fetch reviews from the database
$DB = new connectclass();
$query = "SELECT userreviews FROM reviews";
$reviews = $DB->read($query);

if (!$reviews) {
    echo "Error fetching schools.";
    exit;
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $review = new addreviewclass();
    $result = $review->evaluate($_POST);

    if (is_array($result)) {
        // Successfully added review, refresh reviews
        $reviews = $result;
    } else {
        echo "<script>alert('$result');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HiSPA || School Profile in Home Page</title>
    <style>
        body {
            font-family: Garamond, sans-serif;
            position: fixed;
            background-color: #EEEDEB;
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 20px;
        }
        .main-container {
            display: flex;
            width: 1150px;
            max-width: 1150px;
            background-color: #E0CCBE;
            padding: 12px;
            border-radius: 8px;
            height: 505px;
        }
        .school-profile {
            flex: 2.5;
            background-color: #FFF8F3;
            border-radius: 8px;
            margin-left: 20px;
            position: relative;
            overflow-y: auto; /* Enable vertical scrolling */
            padding-right: 15px; /* Optional: to accommodate scrollbar */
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
        .school-profile .profile-header h1 {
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
            margin-left: 17px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .school-profile .clubs {
            color: #3C3633; /* Button text color */
            padding: 7px 15px;
            border: 1px solid #3C3633; /* Button border color */
            border-radius: 21px;
            margin-left: 15px;
            height: fit-content;
        }
        .school-profile .achievements, .requirements {
            color: #3C3633; /* Button text color */
            padding: 5px;
            padding-top: 0px;
            border: 1px solid #3C3633; /* Button border color */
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
        .school-profile .favorite-button {
            background-color: #6D2932;
            color: #E8D8C4;
        }
        .school-profile .contact-button, .website-button {
            background-color: #C7B7A3;
            color: #3C3633;
        }
        .school-profile .website-button:hover, .contact-button:hover {
            background-color: #E8D8C4;
        }
        .school-profile .favorite-button:hover {
            background-color: #561C24;
        }
        .school-profile ul {
            list-style-type: none;
            padding: 0;
        }
        .school-profile ul li {
            padding: 5px 0;
            color: #561C24;
        }
        /* Modal container */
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
            justify-content: center;
            align-items: center;
        }
        /* Modal content */
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }
        /* Close button */
        .close-button {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close-button:hover,
        .close-button:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }



</style>
</head>
<body>
<div class="school-profile" id="school-profile">
    <div class="profile-header">
        <?php 
        // Determine the image based on the gender of the school
        $gender = isset($selected_school_data['gender']) ? $selected_school_data['gender'] : 'mixed';
        $imageSrc = 'defaultimage.jpg'; // Default image

        switch ($gender) {
            case 'male':
                $imageSrc = 'boy.jpeg';
                break;
            case 'female':
                $imageSrc = 'girl.jpeg';
                break;
            case 'mixed':
                $imageSrc = 'boys.jpeg';
                break;
        }
        ?>
        <img src="<?php echo $imageSrc; ?>" alt="School Image" id="school-image">
        <h1 id="school-name"><?php echo $selected_school_data ? htmlspecialchars($selected_school_data['schoolname']) : 'School Name'; ?></h1>
    </div>
    <div class="description" id="school-description" style="margin-bottom: 0px; padding: 20px;">
        <p>
            <?php 
            if (isset($selected_schoolname)) {
                echo isset($selected_school_data['descriptions']) ? htmlspecialchars($selected_school_data['descriptions']) : 'Description not available.';
            } else {
                echo 'This is the description part.';
            }
            ?>
        </p>
    </div>
    <!--I WAS ADDING THE VIEWING PART-->
    <h2 style="margin-bottom: 0px;">Departments</h2>
    <div id="departments" class="clubs">
        <p><?php echo $selected_school_data ? htmlspecialchars($selected_school_data['departments']) : 'Departments'; ?></p>
    </div>

    <div> <h2>Extracurricular Activities</h2> <p style="padding: 0; border: 0;margin: 0; margin-left: 30px;font-size: 40px;"></p>
    </div>
    <h2 style="margin-bottom: 0px;">Clubs</h2>
    <div id="clubs" class="clubs">
        <p><?php echo $selected_school_data ? htmlspecialchars($selected_school_data['clubs']) : 'Clubs'; ?></p>
    </div>
    <h2 style="margin-bottom: 0px;">Sports</h2>
    <div id="sports" class="clubs">
        <p><?php echo $selected_school_data ? htmlspecialchars($selected_school_data['sports']) : 'Sports'; ?></p>
    </div>
    <h2 style="margin-bottom: 0px;">Achievements</h2>
    <div id="school-achievements" class="achievements">
        <p><?php echo $selected_school_data ? htmlspecialchars($selected_school_data['achievements']) : 'These are the achievements this school has been able to make happen since it was started in the 1900s. Something something about last year being so cool.'; ?></p>
    </div>
    <h2 style="margin-bottom: 0px;">Requirements to join us</h2>
    <div id="school-requirements" class="requirements">
        <p><?php echo $selected_school_data ? htmlspecialchars($selected_school_data['requirements']) : 'These are the requirements to join us... has been able to make happen since it was started in the 1900s. Something something about last year being so cool.'; ?></p>
    </div>


    <div class="contactus" aria-placeholder="no contacts available" id="contactus" style="margin-bottom: 0px; padding: 20px;">
        <p> Reach out to us today 
            <?php 
            if (isset($selected_schoolname)) {
                echo isset($selected_school_data['contacts']) ? htmlspecialchars($selected_school_data['contacts']) : '.';
            } else {
                echo 'This is the description part.';
            }
            ?>
        </p>
    </div>

   <!-- Like Button Section -->
<!--<div id="like-section" style="margin-left: 17px;">
    <button class="like-button" id="like-button">Like</button>
    <span id="like-count"><?php echo $selected_school_data ? $selected_school_data['likes'] : '0'; ?> Likes</span>
</div>-->

    <!--<button class="contact-button">Contact School</button>
    <button class="website-button">View School website</button>-->
    <!--<button id="see-reviews-button">See Reviews</button>-->

    <!--<div id="add-review">
    <h3>Add Your Review</h3>
    <form id="review-form">
        <label for="username">Your Name:</label>
        <input type="text" id="username" name="username" placeholder="Your Name" required>
        <label for="review-text">Your Review:</label>
        <textarea id="review-text" name="review" placeholder="Add a review of the school" style="margin-left: 0; width: 100%; min-height: 40px;" required></textarea>
        <input type="" name="schoolname-text" value="<?php //echo htmlspecialchars($selected_username); ?>">
        <button type="submit">Submit Review</button>
        <button type="button" id="discard-review">Discard</button>
    </form>
</div>-->


<!-- The Modal -->
<div id="reviews-modal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <h2>Reviews</h2>
        <div id="reviews-container">
            <!-- Reviews will be loaded here -->
            <?php if ($reviews): ?>
                <ul>
                    <?php foreach ($reviews as $review): ?>
                        <li><?php echo htmlspecialchars($review['userreviews']); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No reviews available.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('reviews-modal');
    var btn = document.getElementById('see-reviews-button');
    var span = document.getElementsByClassName('close-button')[0];
    var form = document.getElementById('review-form');
    var reviewsContainer = document.getElementById('reviews-container');
    var discardButton = document.getElementById('discard-review');

    // When the user clicks on the button, open the modal
    btn.onclick = function() {
        modal.style.display = 'flex';
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = 'none';
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }

    // Handle form submission
    form.onsubmit = function(event) {
        event.preventDefault(); // Prevent the default form submission

        var username = document.getElementById('username').value;
        var reviewText = document.getElementById('review-text').value;
        var schoolname = '<?php echo htmlspecialchars($selected_username); ?>'; // Pass the selected schoolname

        // Send data to the server
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status === 200) {
                // Clear form fields
                form.reset();

                // Update reviews container
                reviewsContainer.innerHTML = xhr.responseText;
            } else {
                alert('Failed to add review. Please try again.');
            }
        };
        xhr.send('username=' + encodeURIComponent(username) + '&review=' + encodeURIComponent(reviewText) + '&schoolname=' + encodeURIComponent(schoolname));
    };

    // Handle discard action
    discardButton.onclick = function() {
        form.reset();
    };

    // Like button functionality
    var likeButton = document.getElementById('like-button');
    var likeCountSpan = document.getElementById('like-count');
    var schoolname = '<?php echo htmlspecialchars($selected_schoolname); ?>'; // Set the school name dynamically

    likeButton.addEventListener('click', function() {
        var action = likeButton.classList.contains('liked') ? 'unlike' : 'like';

        // Send like/unlike request to the server
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'like.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status === 200) {
                var newLikes = xhr.responseText;
                likeCountSpan.textContent = newLikes + ' Likes';

                if (action === 'like') {
                    likeButton.classList.add('liked');
                    likeButton.textContent = 'Unlike';
                } else {
                    likeButton.classList.remove('liked');
                    likeButton.textContent = 'Like';
                }
            } else {
                alert('Failed to update likes. Please try again.');
            }
        };
        xhr.send('schoolname=' + encodeURIComponent(schoolname) + '&action=' + encodeURIComponent(action));
    });
});
</script>


</body>
</html>
