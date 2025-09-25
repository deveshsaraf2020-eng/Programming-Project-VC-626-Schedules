<?php
$fileReference = "old";
include("databaseConnection.php");

//if there is a supplier name, then assign it to the '$supplierName' variable
if (isset($_GET['name'])) {
    $supplierName = $_GET['name'];

    //sql
    $suppliersql = 'SELECT phone_integer, email
                    FROM supplier
                    WHERE name = ?
                    ORDER BY id
                    LIMIT 1';

    $stmt = $conn->prepare($suppliersql);
    if (!$stmt) {
        echo json_encode(["error" => "SQL error: " . $conn->error]);
        exit;
    }

    //so that the query will fully work as the obtained site_name is what the query will use
    $stmt->bind_param("s", $supplierName);
    $stmt->execute();

    //bind result of phone and email
    $stmt->bind_result($phone, $email);
    $stmt->fetch();

    //if there is either result in phone or email, json encode the result row
    if ($phone || $email) {
        echo json_encode([
            "phone" => $phone,
            "email" => $email
        ]);
    } else {
        echo json_encode(["error" => "Supplier not found"]);
    }

    $stmt->close();
    exit;
}

// Only runs if `name` is not set
echo json_encode(["error" => "No Supplier Name provided"]);
exit;
