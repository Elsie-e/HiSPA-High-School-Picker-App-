<?php
// Include necessary classes and functions


// Check user login
$login = new Login();
$user_data = $login->check_login($_SESSION['adminusers_schoolname']);

// Initialize search results variable
$results = [];

// Check if 'find' is set in the GET parameters
if (isset($_GET['find'])) {
    $find = addslashes($_GET['find']);
    
    // Construct the SQL query
    $sql = "SELECT * FROM adminusers WHERE schoolname LIKE '%$find%' OR county LIKE '%$find%'";

    // Connect to the database and execute the query
    $DB = new connectclass();
    $results = $DB->read($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Schools</title>
    <style>
        /* Add your CSS styling here */
    </style>
</head>
<body>
    <!-- Search form -->
    <form method="get" action="search.php">
        <input type="text" name="find" id="searchbox" placeholder="Search schools" value="<?php echo isset($_GET['find']) ? htmlspecialchars($_GET['find']) : ''; ?>">
        <button type="submit">Search</button>
    </form>

    <!-- Display search results -->
    <?php if (!empty($results)): ?>
        <h2>Search Results</h2>
        <ul>
            <?php foreach ($results as $result): ?>
                <li><?php echo htmlspecialchars($result['schoolname']) . ' - ' . htmlspecialchars($result['county']); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php elseif (isset($_GET['find'])): ?>
        <p>No results found for "<?php echo htmlspecialchars($_GET['find']); ?>"</p>
    <?php endif; ?>
</body>
</html>
