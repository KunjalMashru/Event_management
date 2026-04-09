<?php
include("../db.php");

echo "<h2>Pricing Database Debug</h2>";

// Check if table exists
$table_check = $conn->query("SHOW TABLES LIKE 'pricing_content'");
if ($table_check && $table_check->num_rows > 0) {
    echo "✓ Table 'pricing_content' exists<br><br>";
    
    // Check table structure
    echo "<h3>Table Structure:</h3>";
    $structure = $conn->query("DESCRIBE pricing_content");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Default</th></tr>";
    while ($row = $structure->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['Field']}</td>";
        echo "<td>{$row['Type']}</td>";
        echo "<td>{$row['Null']}</td>";
        echo "<td>{$row['Default']}</td>";
        echo "</tr>";
    }
    echo "</table><br><br>";
    
    // Check records
    $count_result = $conn->query("SELECT COUNT(*) as count FROM pricing_content");
    $count = $count_result->fetch_assoc()['count'];
    echo "<h3>Total Records: {$count}</h3><br>";
    
    if ($count > 0) {
        echo "<h3>All Records:</h3>";
        $records = $conn->query("SELECT * FROM pricing_content ORDER BY display_order");
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Title</th><th>Content</th><th>Order</th><th>Active</th></tr>";
        while ($row = $records->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['title']}</td>";
            echo "<td>" . substr($row['content'], 0, 50) . "...</td>";
            echo "<td>{$row['display_order']}</td>";
            echo "<td>{$row['is_active']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red;'>⚠ No records found! Run the migration file to insert sample data.</p>";
        echo "<br><a href='migrate_pricing_data.php' style='display:inline-block; padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:5px;'>Run Migration Now</a>";
    }
    
} else {
    echo "<p style='color:red;'>✗ Table 'pricing_content' does NOT exist!</p>";
    echo "<br><a href='migrate_pricing_data.php' style='display:inline-block; padding:10px 20px; background:#dc3545; color:white; text-decoration:none; border-radius:5px;'>Create Table & Run Migration</a>";
}

echo "<br><br>";
echo "<a href='edit_pricing.php' style='display:inline-block; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;'>Go to Edit Pricing</a>";
echo " | ";
echo "<a href='../pricing.php' style='display:inline-block; padding:10px 20px; background:#6c757d; color:white; text-decoration:none; border-radius:5px;'>View Pricing Page</a>";

$conn->close();
?>
