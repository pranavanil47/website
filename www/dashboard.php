<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    die("Access denied. Please <a href='login.php'>login</a>.");
}
?>
<!DOCTYPE html>
<html>
<head><title>EmployeeDashboard</title></head>
<body>
    <h1>Welcome to the Employee Dashboard, <?php echo $_SESSION['user']; ?></h1>
    <hr>
    <nav>
        <a href='?page=announcements.txt'>Read Announcements</a> |
        <a href='guestbook.php'>Company Board</a> |
        <a href='search.php'>Client Search</a> |
        <a href='tools.php'>IT Diagnostic Tools</a> |
        <a href='logout.php'>Logout</a>
    </nav>
    <hr>
    <div>
        <?php
        if (isset($_GET['page'])) {
            $file = $_GET['page'];
            echo "<h3>Viewing: " . htmlspecialchars($file) . "</h3>";
            echo "<pre>";
            include($file);
            echo "</pre>";
        }
        ?>
    </div>
</body>
</html>
