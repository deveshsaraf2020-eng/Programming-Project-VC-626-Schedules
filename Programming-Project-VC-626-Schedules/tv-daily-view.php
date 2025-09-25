<?php
// include("functions/databaseConnection.php");
//include userRoleVerification
session_start();

include("functions\databaseConnection.php");

$page = "scheduler";
include("functions\accountVerification.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acciona Delivery Pro - Daily Schedule</title>
    <!-- <link rel="stylesheet" href="tv-daily-view7.css"> -->
    <link id="dynamic-style" rel="stylesheet">
    <script>
        (function() {
            const isMobile = /Mobi|Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
            const stylesheet = document.getElementById('dynamic-style');
            stylesheet.href = isMobile ? "tv-daily-view-mobile.css" : "tv-daily-view10.css";
        })();
    </script>
    <script src="functions/tv-daily-view10.js" defer></script>

</head>

<body>

    <div class="app-container">

        <header class="header">

            <?php include("functions/navigation.php"); ?>

        </header>

        <div class="sub-header">
            <div class="time-display">&lt;Time&gt;</div>
            <div class="date-display">&lt;Date&gt;</div>
        </div>

        <main class="main-content">
            <aside class="eta-queue-container">
                <h2 class="eta-title">Confirmed ETA Queue</h2>
                <div class="scrollable-menu-vertical">

                    <!-- ETA Container linked to tv-daily-view.js to auto refresh every 20 seconds -->
                    <div id="ETA-data-container">Loading...</div>



                </div>
            </aside>

            <!-- Time Schedule Columns, linked to tv-daily-view.js to auto refresh every 20 seconds -->
            <section class="schedule-columns"></section>


        </main>


        <!-- Modal Overlay -->

        <div class="eventModal">
            <div class="eventModal-content">
                <button class="closeEventDetails">Go Back</button>

                <h2>Edit Delivery</h2>

                <form id="eventEditForm">
                    <label>Material:</label>
                    <input type="text" name="materialName" id="materialName"><br>

                    <label>Quantity:</label>
                    <input type="text" name="quantity" id="quantity"><br>

                    <label>Delivery Date:</label>
                    <input type="date" id="deliveryDate" name="deliveryDate"><br>

                    <label>Time Slot:</label>
                    <select name="timeslot" id="timeslot">
                        <option value="Morning">Morning</option>
                        <option value="Afternoon">Afternoon</option>
                        <option value="Evening">Evening</option>
                    </select><br>

                    <label>Status:</label>
                    <select name="status" id="status">
                        <option value="SCHEDULED">Scheduled</option>
                        <option value="BEING DELIVERED">Being Delivered</option>
                        <option value="OVERDUE">Overdue</option>
                    </select><br>


                    <div id="etaContainer">
                        <label>ETA:</label><br>
                        <input type="time" name="eta" id="eta">
                    </div><br>

                    <!-- Drop Off Site Dropdown -->
                    <label>Drop Off Site:</label>
                    <select name="site" id="site">
                        <!-- Options will be automatically grabbed from database via javascript & php -->
                    </select><br>

                    <!-- Site Address (Auto-filled) -->
                    <label>Site Address:</label>
                    <span id="siteAddress" name="siteAddress"></span><br>



                    <label>Supplier Name:</label>
                    <select name="supplier" id="supplier">
                        <!-- Options will be automatically grabbed from database via javascript & php -->
                    </select><br>



                    <label>Supplier Phone:</label>
                    <span name="supplierPhone" id="supplierPhone"></span><br>


                    <label>Supplier Email:</label>
                    <span name="supplierEmail" id="supplierEmail"></span><br>



                    <label>Assigned Site Manager:</label>
                    <input type="text" name="siteManager" id="siteManager"><br>

                    <label>Site Contact:</label>
                    <input type="text" name="siteManagerPhone" id="siteManagerPhone"><br>

                    <label>Initial Creator:</label>
                    <span id="initialCreatorName" name="initialCreatorName"></span><br>

                    <label>Initial Creator Contact:</label>
                    <span id="initialCreatorEmail" name="initialCreatorEmail"></span><br>

                    <div class="modal-buttons">
                        <button type="submit" class="confirm-changes">Confirm Changes</button>
                        <button type="submit" class="mark-complete">Mark As Complete</button>

                    </div>
                </form>
            </div>
        </div>
</body>


</html>