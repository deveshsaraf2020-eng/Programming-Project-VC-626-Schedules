<?php
include("functions/databaseConnection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $delivery_id = intval($_POST['delivery_id']);
    $eta_hour = $_POST['eta_hour'] ?? '';
    $eta_minute = $_POST['eta_minute'] ?? '';
    
    if ($delivery_id > 0 && !empty($eta_hour) && !empty($eta_minute)) {
        try {
            // Create time value (HH:MM:SS format for TIME column)
            $eta_time = $eta_hour . ':' . $eta_minute . ':00';
            
            // Update the delivery with ETA (uppercase column name)
            $update_query = "UPDATE schedule 
                           SET ETA = '$eta_time'
                           WHERE id = $delivery_id";
            
            if ($conn->query($update_query)) {
                header("Location: delivery-driver-portal.php?id=" . $delivery_id . "&eta_updated=1");
            } else {
                header("Location: delivery-driver-portal.php?id=" . $delivery_id . "&error=1");
            }
        } catch (Exception $e) {
            header("Location: delivery-driver-portal.php?id=" . $delivery_id . "&error=1");
        }
    } else {
        header("Location: delivery-driver-portal.php?id=" . $delivery_id . "&error=1");
    }
} else {
    header("Location: index.php");
}

$conn->close();
?>