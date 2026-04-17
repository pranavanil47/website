<?php
session_start();
$conn = new mysqli("db", "root", "employee_db_password", "employee_portal");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = "SELECT * FROM employees WHERE username = '$user' AND password = '$pass'";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $_SESSION['loggedin'] = true;
        $_SESSION['user'] = $user;
        setcookie("session_token", base64_encode($user), time() + 3600, "/");
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;'>Invalid credentials.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Employee Portal - Login</title></head>
<body>
    <h2>Employee Login</h2>
    <form method="POST">
        Username: <input type="text" name="username"><br><br>
        Password: <input type="password" name="password"><br><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>
