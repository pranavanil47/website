<?php
$conn = new mysqli("db", "root", "employee_db_password", "employee_portal");
?>
<!DOCTYPE html>
<html>
<head><title>Company Board</title></head>
<body>
    <a href="dashboard.php">Back to Dashboard</a>
    <hr>
    <h2>Internal Message Board</h2>

    <form method="POST">
        Leave a message for the team:<br>
        <textarea name="message" rows="4" cols="50"></textarea><br>
        <input type="submit" value="Post Message">
    </form>
    <br>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['message'])) {
        $msg = $_POST['message'];
        $conn->query("INSERT INTO guestbook (message) VALUES ('$msg')");
    }

    $result = $conn->query("SELECT * FROM guestbook ORDER BY id DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            echo "<div style='border:1px solid #ccc; margin:10px; padding:10px; background-color:#f9f9f9;'>";
            echo $row['message'];
            echo "</div>";
        }
    }
    ?>
</body>
</html>
