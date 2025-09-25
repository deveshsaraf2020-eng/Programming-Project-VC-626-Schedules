<?php
$fileReference = "old";
include("databaseConnection.php");
// include userRoleVerification if needed


// Get the week offset from the URL
$weekOffset = isset($_GET['week']) ? (int)$_GET['week'] : 0;

// Calculate start and end dates
$startOfWeek = new DateTime();
$startOfWeek->modify('Monday this week');
$startOfWeek->modify("{$weekOffset} week");
$startDate = $startOfWeek->format('Y-m-d');

$endOfWeek = clone $startOfWeek;
$endOfWeek->modify('+6 days');
$endDate = $endOfWeek->format('Y-m-d');




//Monday SQL Query
$sql = "SELECT s.*, 
               l.site_name AS location_name, 
               sup.name
        FROM schedule s
        JOIN location l ON s.location_id = l.id
        JOIN supplier sup ON s.supplier_id = sup.id
        WHERE s.delivery_date BETWEEN ? AND ?
          AND DAYOFWEEK(s.delivery_date) = 2 -- 2 represents Monday, assuming Sunday = 1
          AND s.ETA IS NULL
          AND s.status = 'SCHEDULED'
        ORDER BY FIELD(s.timeslot, 'morning', 'afternoon', 'evening'), s.delivery_date ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();


echo "<div class='day-column'>";
echo "<div class='day-title'>Mon</div>";

echo "<div class='deliveries'>";

if ($result->num_rows > 0) {
    // Track which timeslot headings have already been printed
    $printedTimeslots = [];



    while ($row = $result->fetch_assoc()) {
        $timeslot = strtolower($row['timeslot']); // Normalize the case (optional)

        // If we haven't printed the heading for this timeslot yet
        if (!in_array($timeslot, $printedTimeslots)) {
            echo "<div class='timeslot-heading'>" . ucfirst($timeslot) . "</div>";
            $printedTimeslots[] = $timeslot; // Mark this timeslot as printed
        }

        //Output Schedule Card
        echo "<button class='weekly-card' data-id='$row[id]'>";
        echo "<div class='weekly-card-material'>" . $row['item'] . "</div>";
        echo "<div class='weekly-card-location'>Site: " . $row['location_name'] . "</div>";
        echo "<div class='weekly-card-supplier'>Supplier: " . $row['name'] . "</div>";
        echo "</button>"; //close weekly-card 
    }
} else {
    echo "<p>No Schedules found for this day.</p>";
}
echo "</div>"; // Close deliveries
echo "</div>"; // Close day-column



//Tuesday SQL Query
$sql = "SELECT s.*, 
               l.site_name AS location_name, 
               sup.name
        FROM schedule s
        JOIN location l ON s.location_id = l.id
        JOIN supplier sup ON s.supplier_id = sup.id
        WHERE s.delivery_date BETWEEN ? AND ?
          AND DAYOFWEEK(s.delivery_date) = 3 -- 3 represents Tuesday, assuming Sunday = 1
          AND s.ETA IS NULL
          AND s.status = 'SCHEDULED'
        ORDER BY FIELD(s.timeslot, 'morning', 'afternoon', 'evening'), s.delivery_date ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

echo "<div class='day-column'>";
echo "<div class='day-title'>Tue</div>";

echo "<div class='deliveries'>";

if ($result->num_rows > 0) {
    // Track which timeslot headings have already been printed
    $printedTimeslots = [];



    while ($row = $result->fetch_assoc()) {
        $timeslot = strtolower($row['timeslot']); // Normalize the case (optional)

        // If we haven't printed the heading for this timeslot yet
        if (!in_array($timeslot, $printedTimeslots)) {
            echo "<div class='timeslot-heading'>" . ucfirst($timeslot) . "</div>";
            $printedTimeslots[] = $timeslot; // Mark this timeslot as printed
        }

        //Output Schedule Card
        echo "<button class='weekly-card' data-id='$row[id]'>";
        echo "<div class='weekly-card-material'>" . $row['item'] . "</div>";
        echo "<div class='weekly-card-location'>Site: " . $row['location_name'] . "</div>";
        echo "<div class='weekly-card-supplier'>Supplier: " . $row['name'] . "</div>";
        echo "</button>"; //close weekly-card 
    }

} else {
    echo "<p>No Schedules found for this day.</p>";
}
echo "</div>"; // Close deliveries
echo "</div>"; // Close day-column
$stmt->close();



//Wednesday SQL Query
$sql = "SELECT s.*, 
               l.site_name AS location_name, 
               sup.name
        FROM schedule s
        JOIN location l ON s.location_id = l.id
        JOIN supplier sup ON s.supplier_id = sup.id
        WHERE s.delivery_date BETWEEN ? AND ?
          AND DAYOFWEEK(s.delivery_date) = 4 -- 4 represents Wednesday, assuming Sunday = 1
          AND s.ETA IS NULL
          AND s.status = 'SCHEDULED'
        ORDER BY FIELD(s.timeslot, 'morning', 'afternoon', 'evening'), s.delivery_date ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

echo "<div class='day-column'>";
echo "<div class='day-title'>Wen</div>";

echo "<div class='deliveries'>";

if ($result->num_rows > 0) {
    // Track which timeslot headings have already been printed
    $printedTimeslots = [];



    while ($row = $result->fetch_assoc()) {
        $timeslot = strtolower($row['timeslot']); // Normalize the case (optional)

        // If we haven't printed the heading for this timeslot yet
        if (!in_array($timeslot, $printedTimeslots)) {
            echo "<div class='timeslot-heading'>" . ucfirst($timeslot) . "</div>";
            $printedTimeslots[] = $timeslot; // Mark this timeslot as printed
        }

        //Output Schedule Card
        echo "<button class='weekly-card' data-id='$row[id]'>";
        echo "<div class='weekly-card-material'>" . $row['item'] . "</div>";
        echo "<div class='weekly-card-location'>Site: " . $row['location_name'] . "</div>";
        echo "<div class='weekly-card-supplier'>Supplier: " . $row['name'] . "</div>";
        echo "</button>"; //close weekly-card 
    }
} else {
    echo "<p>No Schedules found for this day.</p>";
}
echo "</div>"; // Close deliveries
echo "</div>"; // Close day-column
$stmt->close();



//Thursday SQL Query
$sql = "SELECT s.*, 
               l.site_name AS location_name, 
               sup.name
        FROM schedule s
        JOIN location l ON s.location_id = l.id
        JOIN supplier sup ON s.supplier_id = sup.id
        WHERE s.delivery_date BETWEEN ? AND ?
          AND DAYOFWEEK(s.delivery_date) = 5 -- 5 represents Thursday, assuming Sunday = 1
          AND s.ETA IS NULL
          AND s.status = 'SCHEDULED'
        ORDER BY FIELD(s.timeslot, 'morning', 'afternoon', 'evening'), s.delivery_date ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

echo "<div class='day-column'>";
echo "<div class='day-title'>Thur</div>";

echo "<div class='deliveries'>";

if ($result->num_rows > 0) {
    // Track which timeslot headings have already been printed
    $printedTimeslots = [];



    while ($row = $result->fetch_assoc()) {
        $timeslot = strtolower($row['timeslot']); // Normalize the case (optional)

        // If we haven't printed the heading for this timeslot yet
        if (!in_array($timeslot, $printedTimeslots)) {
            echo "<div class='timeslot-heading'>" . ucfirst($timeslot) . "</div>";
            $printedTimeslots[] = $timeslot; // Mark this timeslot as printed
        }

        //Output Schedule Card
        echo "<button class='weekly-card' data-id='$row[id]'>";
        echo "<div class='weekly-card-material'>" . $row['item'] . "</div>";
        echo "<div class='weekly-card-location'>Site: " . $row['location_name'] . "</div>";
        echo "<div class='weekly-card-supplier'>Supplier: " . $row['name'] . "</div>";
        echo "</button>"; //close weekly-card 
    }
} else {
    echo "<p>No Schedules found for this day.</p>";
}
echo "</div>"; // Close deliveries
echo "</div>"; // Close day-column
$stmt->close();



//Friday SQL Query
$sql = "SELECT s.*, 
               l.site_name AS location_name, 
               sup.name
        FROM schedule s
        JOIN location l ON s.location_id = l.id
        JOIN supplier sup ON s.supplier_id = sup.id
        WHERE s.delivery_date BETWEEN ? AND ?
          AND DAYOFWEEK(s.delivery_date) = 6 -- 6 represents Friday, assuming Sunday = 1
          AND s.ETA IS NULL
          AND s.status = 'SCHEDULED'
        ORDER BY FIELD(s.timeslot, 'morning', 'afternoon', 'evening'), s.delivery_date ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

echo "<div class='day-column'>";
echo "<div class='day-title'>Fri</div>";

echo "<div class='deliveries'>";

if ($result->num_rows > 0) {
    // Track which timeslot headings have already been printed
    $printedTimeslots = [];



    while ($row = $result->fetch_assoc()) {
        $timeslot = strtolower($row['timeslot']); // Normalize the case (optional)

        // If we haven't printed the heading for this timeslot yet
        if (!in_array($timeslot, $printedTimeslots)) {
            echo "<div class='timeslot-heading'>" . ucfirst($timeslot) . "</div>";
            $printedTimeslots[] = $timeslot; // Mark this timeslot as printed
        }

        //Output Schedule Card
        echo "<button class='weekly-card' data-id='$row[id]'>";
        echo "<div class='weekly-card-material'>" . $row['item'] . "</div>";
        echo "<div class='weekly-card-location'>Site: " . $row['location_name'] . "</div>";
        echo "<div class='weekly-card-supplier'>Supplier: " . $row['name'] . "</div>";
        echo "</button>"; //close weekly-card 
    }
} else {
    echo "<p>No Schedules found for this day.</p>";
}
echo "</div>"; // Close deliveries
echo "</div>"; // Close day-column
$stmt->close();



//Satudary SQL Query
$sql = "SELECT s.*, 
               l.site_name AS location_name, 
               sup.name
        FROM schedule s
        JOIN location l ON s.location_id = l.id
        JOIN supplier sup ON s.supplier_id = sup.id
        WHERE s.delivery_date BETWEEN ? AND ?
          AND DAYOFWEEK(s.delivery_date) = 7 -- 7 represents Saturday, assuming Sunday = 1
          AND s.ETA IS NULL
          AND s.status = 'SCHEDULED'
        ORDER BY FIELD(s.timeslot, 'morning', 'afternoon', 'evening'), s.delivery_date ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

echo "<div class='day-column'>";
echo "<div class='day-title'>Sat</div>";

echo "<div class='deliveries'>";

if ($result->num_rows > 0) {
    // Track which timeslot headings have already been printed
    $printedTimeslots = [];



    while ($row = $result->fetch_assoc()) {
        $timeslot = strtolower($row['timeslot']); // Normalize the case (optional)

        // If we haven't printed the heading for this timeslot yet
        if (!in_array($timeslot, $printedTimeslots)) {
            echo "<div class='timeslot-heading'>" . ucfirst($timeslot) . "</div>";
            $printedTimeslots[] = $timeslot; // Mark this timeslot as printed
        }

        //Output Schedule Card
        echo "<button class='weekly-card' data-id='$row[id]'>";
        echo "<div class='weekly-card-material'>" . $row['item'] . "</div>";
        echo "<div class='weekly-card-location'>Site: " . $row['location_name'] . "</div>";
        echo "<div class='weekly-card-supplier'>Supplier: " . $row['name'] . "</div>";
        echo "</button>"; //close weekly-card 
    }
} else {
    echo "<p>No Schedules found for this day.</p>";
}
echo "</div>"; // Close deliveries
echo "</div>"; // Close day-column
$stmt->close();



//Sunday SQL Query
$sql = "SELECT s.*, 
               l.site_name AS location_name, 
               sup.name
        FROM schedule s
        JOIN location l ON s.location_id = l.id
        JOIN supplier sup ON s.supplier_id = sup.id
        WHERE s.delivery_date BETWEEN ? AND ?
          AND DAYOFWEEK(s.delivery_date) = 1 -- 1 represents Sunday, assuming Sunday = 1
          AND s.ETA IS NULL
          AND s.status = 'SCHEDULED'
        ORDER BY FIELD(s.timeslot, 'morning', 'afternoon', 'evening'), s.delivery_date ASC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

echo "<div class='day-column'>";
echo "<div class='day-title'>Sun</div>";

echo "<div class='deliveries'>";

if ($result->num_rows > 0) {
    // Track which timeslot headings have already been printed
    $printedTimeslots = [];



    while ($row = $result->fetch_assoc()) {
        $timeslot = strtolower($row['timeslot']); // Normalize the case (optional)

        // If we haven't printed the heading for this timeslot yet
        if (!in_array($timeslot, $printedTimeslots)) {
            echo "<div class='timeslot-heading'>" . ucfirst($timeslot) . "</div>";
            $printedTimeslots[] = $timeslot; // Mark this timeslot as printed
        }

        //Output Schedule Card
        echo "<button class='weekly-card' data-id='$row[id]'>";
        echo "<div class='weekly-card-material'>" . $row['item'] . "</div>";
        echo "<div class='weekly-card-location'>Site: " . $row['location_name'] . "</div>";
        echo "<div class='weekly-card-supplier'>Supplier: " . $row['name'] . "</div>";
        echo "</button>"; //close weekly-card 
    }
} else {
    echo "<p>No Schedules found for this day.</p>";
}
echo "</div>"; // Close deliveries
echo "</div>"; // Close day-column
$stmt->close();

mysqli_close($conn);
