<?php
include("../db.php");

echo "<h2>Bookings Table Structure Check</h2>";

// Check if bookings table exists
$table_check = $conn->query("SHOW TABLES LIKE 'bookings'");
if ($table_check && $table_check->num_rows > 0) {
    echo "<h3 style='color: green;'>✓ Bookings table exists</h3>";
    
    // Show all columns
    echo "<h3>Columns in bookings table:</h3>";
    $columns = $conn->query("SHOW COLUMNS FROM bookings");
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    
    $required_columns = ['email', 'name', 'phone', 'status', 'payment_status', 'payment_amount', 'created_at'];
    $found_columns = [];
    
    while ($col = $columns->fetch_assoc()) {
        $found_columns[] = $col['Field'];
        $highlight = in_array($col['Field'], $required_columns) ? "style='background: #d4edda;'" : "";
        echo "<tr $highlight>";
        echo "<td>{$col['Field']}</td>";
        echo "<td>{$col['Type']}</td>";
        echo "<td>{$col['Null']}</td>";
        echo "<td>{$col['Key']}</td>";
        echo "<td>{$col['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><h3>Required Columns Check:</h3>";
    $missing = [];
    foreach ($required_columns as $req_col) {
        if (in_array($req_col, $found_columns)) {
            echo "<p style='color: green;'>✓ $req_col - EXISTS</p>";
        } else {
            echo "<p style='color: red;'>✗ $req_col - MISSING</p>";
            $missing[] = $req_col;
        }
    }
    
    if (count($missing) > 0) {
        echo "<br><h3 style='color: red;'>Missing Columns:</h3>";
        echo "<p>The following columns are missing: " . implode(', ', $missing) . "</p>";
        echo "<p><strong>This is why manage_users.php is showing errors!</strong></p>";
    } else {
        echo "<br><h3 style='color: green;'>✓ All required columns exist!</h3>";
    }
    
} else {
    echo "<h3 style='color: red;'>✗ Bookings table does NOT exist</h3>";
    echo "<p>Please run: <a href='../database.php'>database.php</a> to create the table</p>";
}

$conn->close();
?>
