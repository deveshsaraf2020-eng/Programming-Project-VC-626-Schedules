<?php
include("functions/databaseConnection.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get all form data
        $category_id = intval($_POST['category_id']);
        $quantity = $_POST['quantity'] ?? ''; // Keep the original text
        $delivery_date = $_POST['delivery_date'];
        $timeslot = $_POST['timeslot'];
        $location_id = intval($_POST['location_id']);
        $site_manager = $_POST['site_manager'];
        $site_manager_phone = $_POST['site_manager_phone'];
        
        $company_name = $_POST['company_name'];
        $company_phone = $_POST['company_phone'];
        $company_email = $_POST['company_email'];
        
        $special_instructions = $_POST['special_instructions'] ?? '';
        
        // If quantity is empty, set default
        if (empty(trim($quantity))) {
            $quantity = "1 unit";
        }
        
        $user_id = 1;
        $status = 'scheduled';
        $created_at = date('Y-m-d H:i:s');
        
        // Start transaction
        $conn->begin_transaction();
        
        // Handle supplier
        $phone_number = intval(preg_replace('/[^0-9]/', '', $company_phone));
        if ($phone_number == 0) $phone_number = 123456789;
        
        // Check if supplier exists
        $supplier_check = "SELECT id FROM supplier WHERE name = '$company_name' AND phone_integer = $phone_number";
        $result = $conn->query($supplier_check);
        
        if ($result->num_rows > 0) {
            $supplier_row = $result->fetch_assoc();
            $supplier_id = $supplier_row['id'];
        } else {
            // Get next supplier ID
            $max_supplier_result = $conn->query("SELECT MAX(id) as max_id FROM supplier");
            $max_supplier_row = $max_supplier_result->fetch_assoc();
            $next_supplier_id = ($max_supplier_row['max_id'] ?? 0) + 1;
            
            // Insert new supplier
            $supplier_insert = "INSERT INTO supplier (id, name, phone_integer, email, created_at) 
                               VALUES ($next_supplier_id, '$company_name', $phone_number, '$company_email', '$created_at')";
            
            if (!$conn->query($supplier_insert)) {
                throw new Exception("Failed to insert supplier: " . $conn->error);
            }
            $supplier_id = $next_supplier_id;
        }
        
        // Handle delivery datetime
        $time_mapping = [
            'morning' => '09:00:00',
            'afternoon' => '13:00:00', 
            'evening' => '17:00:00'
        ];
        $delivery_time = $time_mapping[$timeslot] ?? '09:00:00';
        $delivery_datetime = $delivery_date . ' ' . $delivery_time;
        
        // Get next schedule ID
        $max_schedule_result = $conn->query("SELECT MAX(id) as max_id FROM schedule");
        $max_schedule_row = $max_schedule_result->fetch_assoc();
        $next_schedule_id = ($max_schedule_row['max_id'] ?? 0) + 1;
        
        $item_description = !empty($special_instructions) ? $special_instructions : 'Construction materials';
        $site_manager_phone_int = intval(preg_replace('/[^0-9]/', '', $site_manager_phone));
        if ($site_manager_phone_int == 0) $site_manager_phone_int = 123456789;
        
        // Insert schedule using direct SQL (no prepared statements to avoid binding issues)
        $schedule_insert = "INSERT INTO schedule (
            id, category_id, delivery_date, timeslot, location_id, 
            site_manager, site_manager_phone, item, quantity, 
            supplier_id, user_id, status, created_at
        ) VALUES (
            $next_schedule_id,
            $category_id,
            '$delivery_datetime',
            '$timeslot',
            $location_id,
            '$site_manager',
            $site_manager_phone_int,
            '$item_description',
            '$quantity',
            $supplier_id,
            $user_id,
            '$status',
            '$created_at'
        )";
        
        if (!$conn->query($schedule_insert)) {
            throw new Exception("Failed to create delivery: " . $conn->error);
        }
        
        // Commit transaction
        $conn->commit();
        
        // Redirect to success page
        header("Location: delivery-success.php?id=" . $next_schedule_id);
        exit();
        
    } catch (Exception $e) {
        if (isset($conn)) {
            $conn->rollback();
        }
        
        error_log("Delivery creation error: " . $e->getMessage());
        
        $error_msg = "Database error: " . $e->getMessage();
        header("Location: create-delivery.php?error=" . urlencode($error_msg));
        exit();
    }
} else {
    header("Location: create-delivery.php?error=" . urlencode("Invalid request method"));
    exit();
}

$conn->close();
?>