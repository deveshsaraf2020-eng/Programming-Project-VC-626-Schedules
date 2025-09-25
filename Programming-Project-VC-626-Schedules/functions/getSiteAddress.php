<?php
$fileReference = "old";
include("databaseConnection.php");

//if there is a site_name, then assign it to the '$siteName' variable
if (isset($_GET['site_name'])) {
    $siteName = $_GET['site_name'];

    //sql query
    $addresssql = 'SELECT address
        FROM location
        WHERE site_name = ?
        ORDER BY id
        LIMIT 1';

    $stmt = $conn->prepare($addresssql);
    if (!$stmt) {
        echo json_encode(["error" => "SQL error: " . $conn->error]);
        exit;
    }

    //so that the query will fully work as the obtained site_name is what the query will use
    $stmt->bind_param("s", $siteName);
    $stmt->execute();

    //bind the results to $address variable
    $stmt->bind_result($address);
    $stmt->fetch();

    //if address exists, then echo, otherwise print echo error
    if ($address) {
        echo $address;
    } else {
        echo json_encode(["error" => "Site Name not found"]);
    }

    $stmt->close();
    exit;
} 

// Only runs if `siteName` is not set
echo json_encode(["error" => "No Supplier Name provided"]);
exit;