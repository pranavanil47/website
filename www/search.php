<?php
$conn = new mysqli("db", "root", "employee_db_password", "employee_portal");
?>
<!DOCTYPE html>
<html>
<head><title>Employee Directory Search</title></head>
<body>
    <a href="dashboard.php">Back to Dashboard</a>
    <hr>
    <h2>Search Employee Directory</h2>
    <form method="GET">
        Username: <input type="text" name="q">
        <input type="submit" value="Search">
    </form>

    <?php
    if (isset($_GET['q']) && !empty($_GET['q'])) {
        $query = $_GET['q'];
        
        echo "<h3>Search results for: " . htmlspecialchars($query) . "</h3>";
        
        $sql = "SELECT username FROM employees WHERE username = '$query'";
        
        if ($conn->multi_query($sql)) {
            do {
                
                if ($result = $conn->store_result()) {
                    echo "<ul>";
                    while ($row = $result->fetch_assoc()) {
                         // Print whatever columns the attacker asks for
                        echo "<li>Data: " . implode(" - ", $row) . "</li>";
                    }
                    echo "</ul>";
                    $result->free();
                } else {
                    
                    if ($conn->affected_rows > 0) {
                         echo "<p style='color:green;'>System action executed successfully.</p>";
                    }
                }
            } while ($conn->more_results() && $conn->next_result());
        } else {
             echo "<p>Error executing query.</p>";
        }
    }
    ?>
</body>
</html>