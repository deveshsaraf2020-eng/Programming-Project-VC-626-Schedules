<?php
include("functions/databaseConnection.php");

// Get delivery ID from URL parameter
$delivery_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$delivery = null;

if ($delivery_id > 0) {
    // Fetch delivery details (use ETA uppercase to match friend's database)
    $query = "SELECT s.*, c.name as material_type, l.site_name, sup.name as supplier_name 
              FROM schedule s 
              LEFT JOIN categories c ON s.category_id = c.id 
              LEFT JOIN location l ON s.location_id = l.id 
              LEFT JOIN supplier sup ON s.supplier_id = sup.id 
              WHERE s.id = $delivery_id";
    
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        $delivery = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Driver Portal</title>
    <link rel="stylesheet" href="create-delivery.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <div class="calendar-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h1>Delivery Portal</h1>
                    <p>Manage deliveries</p>
                </div>
            </div>
        </header>

        <div class="driver-portal-content">
            <h2>Delivery Information</h2>

            <?php if ($delivery && $delivery_id > 0): ?>
                <div class="delivery-card">
                    <div class="delivery-header">
                        <div class="truck-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="delivery-details">
                            <div class="delivery-code">DEL-<?php echo str_pad($delivery_id, 3, '0', STR_PAD_LEFT); ?></div>
                            <div class="site-info">
                                <strong>Site: <?php echo $delivery['location_id']; ?></strong>
                                <div>Location: <?php echo htmlspecialchars($delivery['site_name']); ?></div>
                                <div>Site Manager Contact: <?php echo htmlspecialchars($delivery['site_manager_phone']); ?></div>
                            </div>
                        </div>
                        <div class="due-info">
                            <div class="due-label">DUE</div>
                            <div class="due-time">
                                <?php echo strtoupper($delivery['timeslot']); ?>
                            </div>
                        </div>
                    </div>

                    <div class="expected-load">
                        <h3>Expected Load:</h3>
                        <div class="material-info">
                            <div><strong>Material Category:</strong> <?php echo htmlspecialchars($delivery['material_type']); ?></div>
                            <div><strong>Quantity:</strong> <?php echo htmlspecialchars($delivery['quantity']); ?></div>
                        </div>
                    </div>

                    <div class="eta-section">
                        <form method="POST" action="update-eta.php">
                            <input type="hidden" name="delivery_id" value="<?php echo $delivery_id; ?>">
                            
                            <div style="text-align: center; padding: 30px;">
                                <label style="color: white; font-size: 18px; display: block; margin-bottom: 20px;">Enter ETA Time (Today):</label>
                                
                                <div style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 20px;">
                                    <select name="eta_hour" required style="padding: 15px; font-size: 16px; border: none; border-radius: 5px;">
                                        <option value="">Hour</option>
                                        <?php for($i = 0; $i < 24; $i++): ?>
                                            <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>">
                                                <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                    
                                    <span style="color: white; font-size: 24px; font-weight: bold;">:</span>
                                    
                                    <select name="eta_minute" required style="padding: 15px; font-size: 16px; border: none; border-radius: 5px;">
                                        <option value="">Min</option>
                                        <?php for($i = 0; $i < 60; $i++): ?>
                                            <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>">
                                                <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                
                                <div style="color: rgba(255,255,255,0.8); margin-bottom: 20px;">
                                    ETA Date: <?php echo date('d/m/Y'); ?>
                                </div>
                                
                                <button type="submit" style="background: white; color: #dc3545; border: 2px solid #dc3545; padding: 15px 30px; border-radius: 25px; font-size: 16px; font-weight: 600; cursor: pointer;">
                                    Confirm ETA
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            <?php else: ?>
                <div class="error-message">
                    <h3>Delivery Not Found</h3>
                    <p>The delivery could not be found or there was an error.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        .driver-portal-content {
            padding: 3% 4%;
            max-width: 800px;
            margin: 0 auto;
        }

        .driver-portal-content h2 {
            text-align: center;
            margin-bottom: 3%;
            color: #333;
            font-size: 1.8rem;
        }

        .delivery-card {
            background: white;
            border-radius: 1%;
            box-shadow: 0 0.2% 1% rgba(0,0,0,0.1);
            padding: 3%;
            margin-bottom: 3%;
            border: 0.1% solid #e9ecef;
        }

        .delivery-header {
            display: flex;
            align-items: center;
            gap: 2%;
            margin-bottom: 3%;
            padding-bottom: 2%;
            border-bottom: 0.1% solid #e9ecef;
        }

        .truck-icon {
            font-size: 3rem;
            color: #333;
            flex-shrink: 0;
        }

        .delivery-details {
            flex: 1;
        }

        .delivery-code {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1%;
        }

        .site-info div {
            margin-bottom: 0.5%;
            color: #666;
        }

        .due-info {
            text-align: center;
            background: #f8f9fa;
            padding: 2%;
            border-radius: 0.8%;
            min-width: 120px;
        }

        .due-label {
            font-size: 1rem;
            color: #666;
            margin-bottom: 0.5%;
        }

        .due-time {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }

        .expected-load {
            background: #f8f9fa;
            padding: 2%;
            border-radius: 0.8%;
            margin-bottom: 3%;
        }

        .expected-load h3 {
            margin-bottom: 1.5%;
            color: #333;
        }

        .material-info div {
            margin-bottom: 0.8%;
            color: #555;
        }

        .eta-section {
            background: #6c757d;
            color: white;
            padding: 3%;
            border-radius: 0.8%;
        }

        .error-message {
            text-align: center;
            padding: 5%;
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .delivery-header {
                flex-direction: column;
                text-align: center;
                gap: 2%;
            }
        }
    </style>
</body>
</html>