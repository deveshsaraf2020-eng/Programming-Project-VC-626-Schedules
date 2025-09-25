<?php
// Quick debug to check table states and ID generation
include("functions/databaseConnection.php");

echo "<h2>Database ID Debug</h2>";

// Check current data in tables
echo "<h3>Current Supplier Table:</h3>";
$result = $conn->query("SELECT * FROM supplier ORDER BY id");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " - Name: " . $row['name'] . "<br>";
    }
} else {
    echo "Supplier table is empty<br>";
}

echo "<h3>Current Schedule Table:</h3>";
$result = $conn->query("SELECT id, site_manager, status FROM schedule ORDER BY id");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " - Manager: " . $row['site_manager'] . " - Status: " . $row['status'] . "<br>";
    }
} else {
    echo "Schedule table is empty<br>";
}

// Test ID generation
echo "<h3>Testing ID Generation:</h3>";

// Supplier ID test
$supplier_result = $conn->query("SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM supplier");
$supplier_row = $supplier_result->fetch_assoc();
echo "Next Supplier ID would be: " . $supplier_row['next_id'] . "<br>";

// Schedule ID test  
$schedule_result = $conn->query("SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM schedule");
$schedule_row = $schedule_result->fetch_assoc();
echo "Next Schedule ID would be: " . $schedule_row['next_id'] . "<br>";

// Test table structure
echo "<h3>Table Structure Check:</h3>";
$result = $conn->query("DESCRIBE supplier");
echo "Supplier table structure:<br>";
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . " - " . $row['Key'] . " - " . $row['Extra'] . "<br>";
}

echo "<br>";
$result = $conn->query("DESCRIBE schedule");
echo "Schedule table structure:<br>";
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . " - " . $row['Key'] . " - " . $row['Extra'] . "<br>";
}
?>