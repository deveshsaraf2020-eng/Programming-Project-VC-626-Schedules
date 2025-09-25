<?php
$fileReference = "old";
include("databaseConnection.php");

//sql query
$locationsql = "SELECT site_name
    FROM location
    ORDER BY id
";

$stmt = $conn->prepare($locationsql);
$stmt->execute();
$result = $stmt->get_result();

//echo the options 
while ($row = $result->fetch_assoc()) {
    echo '
        <option value="' . $row['site_name'] . '">' . $row['site_name'] . '</option>
        ';
}
