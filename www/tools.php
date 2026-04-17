<!DOCTYPE html>
<html>
<head><title>IT Diagnostic Tools</title></head>
<body>
    <a href="dashboard.php">Back to Dashboard</a>
    <hr>
    <h2>Network Diagnostic Tool</h2>
    <p>Use this tool to verify connectivity to client infrastructure.</p>
    
    <form method="POST">
        Ping Target IP: <input type="text" name="target" value="127.0.0.1" style="width: 300px;">
        <input type="submit" value="Run Ping">
    </form>
    
    <h3>Results:</h3>
    <div style="background-color: #111; color: #0f0; padding: 15px; font-family: monospace; min-height: 100px;">
<?php
if (isset($_POST['target']) && !empty($_POST['target'])) {
    $target = $_POST['target'];
    
    $cmd = "ping -c 3 " . $target . " 2>&1";
    
    $output = shell_exec($cmd);
    
    echo "<pre style='color: #0f0; margin: 0;'>" . htmlspecialchars($output) . "</pre>";
}
?>
    </div>
</body>
</html>