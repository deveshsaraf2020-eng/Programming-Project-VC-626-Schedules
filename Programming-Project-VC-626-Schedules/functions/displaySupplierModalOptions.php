<?php
$fileReference = "old";
include("databaseConnection.php");

//sql query
$suppliersql = "
    SELECT name
    FROM supplier
    ORDER BY id
";

$stmt = $conn->prepare($suppliersql);
$stmt->execute();
$result = $stmt->get_result();

//echo the options 
while ($row = $result->fetch_assoc()) {
    echo '
        <option value="' . $row['name'] . '">' . $row['name'] . '</option>';
}
