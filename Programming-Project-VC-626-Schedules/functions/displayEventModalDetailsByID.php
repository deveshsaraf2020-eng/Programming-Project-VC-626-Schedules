<?php
$fileReference = "old";
include("databaseConnection.php");

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing delivery ID']);
    exit;
}

$id = intval($_GET['id']);
//get information based on schedule id
$sql = "
    SELECT 
        schedule.timeslot,
        location.site_name,
        schedule.item,
        schedule.quantity,
        schedule.status,
        schedule.delivery_date,
        schedule.site_manager,
        schedule.site_contact,
        supplier.name AS supplier_name,
        supplier.phone_integer,
        supplier.email,
        users.name AS initial_creator_name,
        users.email AS initial_creator_email,
        DATE_FORMAT(schedule.ETA, '%H:%i') AS formatted_ETA
    FROM schedule
    INNER JOIN supplier ON schedule.supplier_id = supplier.id
    INNER JOIN location ON schedule.location_id = location.id
    INNER JOIN users ON schedule.initial_creator_id = users.id
    WHERE schedule.id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $row['exists'] = true;
    echo json_encode($row);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Delivery not found']);
}

$stmt->close();
$conn->close();
