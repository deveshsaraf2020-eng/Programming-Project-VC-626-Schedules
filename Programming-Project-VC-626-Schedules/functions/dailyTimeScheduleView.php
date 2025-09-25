<?php
$fileReference = "old";
include("databaseConnection.php");


//Set Variables to check against
$systemDate = date('Y-m-d'); //todays date based on system time
$morningTimeSlot = "morning";
$afternoonTimeSlot = "afternoon";
$eveningTimeSlot = "evening";

//Check for Today's Morning Schedules
$morningSql = "SELECT 
            schedule.id,
            schedule.timeslot, 
            location.site_name, 
            schedule.item, 
            supplier.name, 
            DATE_FORMAT(schedule.ETA, '%h:%i%p') AS formatted_ETA
        FROM schedule
        INNER JOIN supplier 
            ON schedule.supplier_id = supplier.id
        INNER JOIN location 
            ON schedule.location_id = location.id
        WHERE schedule.delivery_date = ?
            AND schedule.ETA IS NULL
            AND schedule.timeslot = ?
            AND schedule.status = 'SCHEDULED'
        ORDER BY schedule.ETA ASC, schedule.id ASC;"; //excludes ETAs that are set and sorts by earliest ETA


$stmt = $conn->prepare($morningSql);
$stmt->bind_param("ss", $systemDate, $morningTimeSlot); //bind parameter of set systemDate to compare
$stmt->execute(); //execute statement 
$result = $stmt->get_result(); //return result from complteted sql query

if ($result->num_rows > 0) {
    echo "<div class='morning-column'>
        <h2 class='time-title'>Morning</h2>"; //title
    echo "<div class='scrollable-menu-vertical'>"; //scroll

    while ($row = $result->fetch_assoc()) {

        echo "
            <button 
            class='TimeSchedule-card'
            data-id='$row[id]'
            >

            <div class='TimeSchedule-material'> $row[item] </div>
            <div class='TimeSchedule-sitename'> $row[site_name] </div>
            <div class='TimeSchedule-supplier'> $row[name] </div>
            </div>"; //close TimeSchedule-card
    }

    echo "</div>"; //close scrollable-menu-vertical
    echo "</div>"; //close morning-column
} else {
    echo "<div class='morning-column'>
        <h2 class='time-title'>Morning</h2>"; //title
    echo "No Morning deliveries scheduled found for today.";
    echo "</div>"; //close morning-column
}

$stmt->close();

//Check for Today's Afternoon Schedules
$afternoonSql = "SELECT 
            schedule.id,
            schedule.timeslot, 
            location.site_name, 
            schedule.item, 
            supplier.name, 
            DATE_FORMAT(schedule.ETA, '%h:%i%p') AS formatted_ETA
        FROM schedule
        INNER JOIN supplier 
            ON schedule.supplier_id = supplier.id
        INNER JOIN location 
            ON schedule.location_id = location.id
        WHERE schedule.delivery_date = ?
            AND schedule.ETA IS NULL
            AND schedule.timeslot = ?
            AND schedule.status = 'SCHEDULED'
        ORDER BY schedule.ETA ASC;"; //excludes ETAs that are set and sorts by earliest ETA


$stmt = $conn->prepare($afternoonSql);
$stmt->bind_param("ss", $systemDate, $afternoonTimeSlot); //bind parameter of set systemDate to compare
$stmt->execute(); //execute statement 
$result = $stmt->get_result(); //return result from complteted sql query

if ($result->num_rows > 0) {
    echo "<div class='afternoon-column'>
        <h2 class='time-title'>Afternoon</h2>"; //title
    echo "<div class='scrollable-menu-vertical'>"; //scroll

    while ($row = $result->fetch_assoc()) {
        echo "
            <button 
            class='TimeSchedule-card'
            data-id='$row[id]'
            >

            <div class='TimeSchedule-material'> $row[item] </div>
            <div class='TimeSchedule-sitename'> $row[site_name] </div>
            <div class='TimeSchedule-supplier'> $row[name] </div>
            </div>"; //close TimeSchedule-card
    }

    echo "</div>"; //close scrollable-menu-vertical
    echo "</div>"; //close afternoon-column
} else {
    echo "<div class='afternoon-column'>
        <h2 class='time-title'>Afternoon</h2>"; //title
    echo "No Afternoon deliveries scheduled found for today.";
    echo "</div>"; //close afternoon-column
}

$stmt->close();

//Check for Today's Evening Schedules
$eveningSql = "SELECT 
            schedule.id,
            schedule.timeslot, 
            location.site_name, 
            schedule.item, 
            supplier.name, 
            DATE_FORMAT(schedule.ETA, '%h:%i%p') AS formatted_ETA
        FROM schedule
        INNER JOIN supplier 
            ON schedule.supplier_id = supplier.id
        INNER JOIN location 
            ON schedule.location_id = location.id
        WHERE schedule.delivery_date = ?
            AND schedule.ETA IS NULL
            AND schedule.timeslot = ?
            AND schedule.status = 'SCHEDULED'
        ORDER BY schedule.ETA ASC;"; //excludes ETAs that are set and sorts by earliest ETA


$stmt = $conn->prepare($eveningSql);
$stmt->bind_param("ss", $systemDate, $eveningTimeSlot); //bind parameter of set systemDate to compare
$stmt->execute(); //execute statement 
$result = $stmt->get_result(); //return result from complteted sql query

if ($result->num_rows > 0) {
    echo "<div class='evening-column'>
        <h2 class='time-title'>Evening</h2>"; //title
    echo "<div class='scrollable-menu-vertical'>"; //scroll

    while ($row = $result->fetch_assoc()) {
       echo "
            <button 
            class='TimeSchedule-card'
            data-id='$row[id]'
            >

            <div class='TimeSchedule-material'> $row[item] </div>
            <div class='TimeSchedule-sitename'> $row[site_name] </div>
            <div class='TimeSchedule-supplier'> $row[name] </div>
            </div>"; //close TimeSchedule-card
    }

    echo "</div>"; //close scrollable-menu-vertical
    echo "</div>"; //close evening-column
} else {
    echo "<div class='evening-column'>
        <h2 class='time-title'>Evening</h2>"; //title
    echo "No Evening deliveries scheduled found for today.";
    echo "</div>"; //close evening-column
}

$stmt->close();
