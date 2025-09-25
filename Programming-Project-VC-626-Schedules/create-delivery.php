<?php
include("functions/databaseConnection.php");
session_start();

// Get categories and locations for dropdowns
$categories_query = "SELECT * FROM categories";
$categories_result = $conn->query($categories_query);

$locations_query = "SELECT * FROM location";
$locations_result = $conn->query($locations_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Delivery - Acciona Delivery Pro</title>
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
                <a href="#" class="active">New Delivery</a>
                <a href="#">Daily Scheduling</a>
                <a href="#">Weekly Schedule</a>
            </nav>
            <button class="logout-btn">Logout</button>
        </header>

        <!-- Progress Tabs -->
        <div class="progress-tabs">
            <div class="tab active" id="tab1">Delivery Details</div>
            <div class="tab" id="tab2">Supplier Information</div>
            <div class="tab" id="tab3">Advanced Options</div>
        </div>

        <!-- Form Container -->
        <form id="deliveryForm" method="POST" action="process-delivery.php">
            
            <!-- Step 1: Delivery Details -->
            <div class="form-step active" id="step1">
                <div class="form-section">
                    <h2>📦 Material Details</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="material_type">Material Type*</label>
                            <select id="material_type" name="category_id" required>
                                <option value="">Select material type</option>
                                <?php while($category = $categories_result->fetch_assoc()): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="quantity">Manifest</label>
                            <input type="text" id="quantity" name="quantity" 
                                   placeholder="e.g., 10 cubic yards, 5 tons">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2>📅 Scheduling & Location Details</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="delivery_date">Delivery Date*</label>
                            <input type="date" id="delivery_date" name="delivery_date" 
                                   value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="timeslot">Time*</label>
                            <select id="timeslot" name="timeslot" required>
                                <option value="">Select time slot</option>
                                <option value="morning">Morning</option>
                                <option value="afternoon">Afternoon</option>
                                <option value="evening">Evening</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="location_id">Drop-Off Site*</label>
                        <select id="location_id" name="location_id" required>
                            <option value="">Select drop-off zone</option>
                            <?php 
                            $locations_result->data_seek(0); // Reset result pointer
                            while($location = $locations_result->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $location['id']; ?>">
                                    <?php echo htmlspecialchars($location['site_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="site_manager">Site Manager*</label>
                        <input type="text" id="site_manager" name="site_manager" 
                               value="Autofill with logged in site manager, but is still editable." 
                               placeholder="Site Manager Name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="site_manager_phone">Site Manager Phone*</label>
                        <input type="tel" id="site_manager_phone" name="site_manager_phone" 
                               placeholder="Enter phone number" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-next" onclick="nextStep()">Schedule Delivery</button>
                </div>
            </div>

            <!-- Step 2: Supplier Information -->
            <div class="form-step" id="step2">
                <div class="form-section">
                    <h2>📦 Supplier Information</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="company_name">Company Name*</label>
                            <input type="text" id="company_name" name="company_name" 
                                   placeholder="Enter Company name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="company_phone">Company Phone*</label>
                            <input type="tel" id="company_phone" name="company_phone" 
                                   placeholder="Enter phone number" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="company_email">Email Address</label>
                        <input type="email" id="company_email" name="company_email" 
                               placeholder="Enter email address">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-back" onclick="prevStep()">Back</button>
                    <button type="button" class="btn-next" onclick="nextStep()">Next</button>
                </div>
            </div>

            <!-- Step 3: Advanced Options -->
            <div class="form-step" id="step3">
                <div class="form-section">
                    <h2>⚙️ Advanced Options</h2>
                    
                    <div class="form-group">
                        <label for="special_instructions">Additional Notes</label>
                        <textarea id="special_instructions" name="special_instructions" 
                                  rows="4" placeholder="Any additional notes or special requirements..."></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-back" onclick="prevStep()">Back</button>
                    <button type="submit" class="btn-submit" onclick="console.log('Submit clicked')">Create Delivery</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3;

        function nextStep() {
            if (currentStep < totalSteps) {
                // Hide current step
                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.getElementById(`tab${currentStep}`).classList.remove('active');
                
                // Show next step
                currentStep++;
                document.getElementById(`step${currentStep}`).classList.add('active');
                document.getElementById(`tab${currentStep}`).classList.add('active');
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                // Hide current step
                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.getElementById(`tab${currentStep}`).classList.remove('active');
                
                // Show previous step
                currentStep--;
                document.getElementById(`step${currentStep}`).classList.add('active');
                document.getElementById(`tab${currentStep}`).classList.add('active');
            }
        }

        // Material type dropdown with search functionality
        document.getElementById('material_type').addEventListener('click', function() {
            // You can add AJAX call here to load materials dynamically
        });

        // Restrict phone fields to numbers only
        function restrictToNumbers(inputId) {
            document.getElementById(inputId).addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            
            document.getElementById(inputId).addEventListener('keypress', function(e) {
                if (!/[0-9]/.test(e.key) && e.key !== 'Backspace' && e.key !== 'Delete' && e.key !== 'Tab') {
                    e.preventDefault();
                }
            });
        }

        // Apply number restriction to phone fields
        restrictToNumbers('site_manager_phone');
        restrictToNumbers('company_phone');
    </script>
</body>
</html>