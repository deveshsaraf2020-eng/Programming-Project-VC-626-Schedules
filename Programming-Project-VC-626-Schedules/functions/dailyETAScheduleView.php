<?php
$fileReference = "old";
include("databaseConnection.php");



$systemDate = date('Y-m-d'); //todays date based on system time

$sql = "SELECT 
        schedule.id,
        schedule.timeslot, 
        location.site_name, 
        schedule.item, 
        supplier.name AS supplier_name, 
        DATE_FORMAT(schedule.ETA, '%h:%i%p') AS formatted_ETA
    FROM schedule
    INNER JOIN supplier ON schedule.supplier_id = supplier.id
    INNER JOIN location ON schedule.location_id = location.id
    WHERE schedule.delivery_date = ?
        AND schedule.ETA IS NOT NULL 
        AND schedule.status = 'BEING DELIVERED'
    ORDER BY schedule.ETA ASC, schedule.id ASC;
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $systemDate);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Output the card with data attributes
        echo "
            <button 
                class='ETAschedule-card'
                data-id='$row[id]'
            >
                <div class='ETAschedule-card-left'>
                    <div class='ETAschedule-timeslot'>$row[timeslot]</div>
                    <div class='ETAschedule-ETA'>ETA: $row[formatted_ETA]</div>
                </div>

                <div class='ETAschedule-card-right'>
                    <div class='ETAschedule-material'>$row[item]</div>
                    <div class='ETAschedule-sitename'>$row[site_name]</div>
                    <div class='ETAschedule-suppliername'>Supplier: $row[supplier_name]</div>
                </div>
            </button>
        ";
    }
} else {
    echo "<p>No Confirmed ETA schedules found with delivery date matching system date.</p>";
}

$stmt->close();
$conn->close();
?>