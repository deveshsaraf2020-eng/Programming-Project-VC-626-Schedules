<?php
include("functions/databaseConnection.php");

// Get delivery ID from URL
$delivery_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($delivery_id > 0) {
    // Fetch delivery details with better error handling
    $query = "SELECT s.*, c.name as material_type, l.site_name, sup.name as supplier_name 
              FROM schedule s 
              LEFT JOIN categories c ON s.category_id = c.id 
              LEFT JOIN location l ON s.location_id = l.id 
              LEFT JOIN supplier sup ON s.supplier_id = sup.id 
              WHERE s.id = ?";
    
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("i", $delivery_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $delivery = $result->fetch_assoc();
    } else {
        $delivery = false;
        echo "<!-- SQL Error: " . $conn->error . " -->";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Scheduled - Acciona Delivery Pro</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="create-delivery.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="logo">
                <div class="calendar-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h1>Acciona Delivery Pro</h1>
                    <p>Advanced Construction Logistics Platform</p>
                </div>
            </div>
            <nav class="nav-tabs">
                <a href="create-delivery.php" class="active">New Delivery</a>
                <a href="#">Daily Scheduling</a>
                <a href="#">Weekly Schedule</a>
            </nav>
            <button class="logout-btn">Logout</button>
        </header>

        <div class="success-container">
            <?php if ($delivery && $delivery_id > 0): ?>
                <div class="success-message">
                    <h2>✅ Delivery Successfully Scheduled!</h2>
                    <p>Your delivery has been created with ID: <strong>#<?php echo $delivery_id; ?></strong></p>
                </div>

                <div class="delivery-summary">
                    <h3>Delivery Summary</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <strong>Material Type:</strong>
                            <span><?php echo htmlspecialchars($delivery['material_type'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Quantity:</strong>
                            <span><?php echo htmlspecialchars($delivery['quantity'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Delivery Date:</strong>
                            <span><?php echo date('d/m/Y', strtotime($delivery['delivery_date'])); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Time Slot:</strong>
                            <span><?php echo ucfirst($delivery['timeslot']); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Drop-off Site:</strong>
                            <span><?php echo htmlspecialchars($delivery['site_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Site Manager:</strong>
                            <span><?php echo htmlspecialchars($delivery['site_manager'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Site Manager Phone:</strong>
                            <span><?php echo htmlspecialchars($delivery['site_manager_phone'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Supplier:</strong>
                            <span><?php echo htmlspecialchars($delivery['supplier_name'] ?? 'N/A'); ?></span>
                        </div>
                        <div class="summary-item">
                            <strong>Status:</strong>
                            <span class="status-badge"><?php echo ucfirst($delivery['status']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <a href="create-delivery.php" class="btn-next">Schedule Another Delivery</a>
                    <a href="index.php" class="btn-back">Back to Dashboard</a>
                </div>

            <?php else: ?>
                <div class="error-message">
                    <h2>❌ Delivery Not Found</h2>
                    <p>The delivery could not be found or there was an error.</p>
                </div>
                
                <div class="actions">
                    <a href="create-delivery.php" class="btn-next">Create New Delivery</a>
                    <a href="index.php" class="btn-back">Back to Dashboard</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        .success-container {
            padding: 4%;
            text-align: center;
        }

        .delivery-summary {
            background: #f8f9fa;
            padding: 3%;
            border-radius: 1%;
            margin: 3% 0;
            text-align: left;
        }

        .delivery-summary h3 {
            margin-bottom: 2%;
            color: #333;
            font-size: 1.5rem;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5%;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 1% 0;
            border-bottom: 0.1% solid #e0e0e0;
        }

        .summary-item strong {
            color: #666;
        }

        .status-badge {
            background: #28a745;
            color: white;
            padding: 0.5% 1%;
            border-radius: 0.5%;
            font-size: 0.9rem;
        }

        .actions {
            display: flex;
            gap: 2%;
            justify-content: center;
            margin-top: 3%;
        }

        .actions a {
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
            
            .actions {
                flex-direction: column;
                gap: 1%;
            }
            
            .actions a {
                width: 100%;
            }
        }
    </style>
</body>
</html>