// Wait for the document to fully load before running the script
document.addEventListener('DOMContentLoaded', function() {

    // Get the navigation links
    const dailyLink = document.getElementById('daily-link');
    const weeklyLink = document.getElementById('weekly-link');

    // Add a click event listener to the "Daily Scheduling" link
    dailyLink.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the link from navigating
        
        // Add your logic here to switch to the daily view
        // For now, we'll just log a message to the console
        console.log("Switching to Daily View");

        // Update the active class for the navigation links
        dailyLink.classList.add('active');
        weeklyLink.classList.remove('active');
    });

    // Add a click event listener to the "Weekly Schedule" link
    weeklyLink.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the link from navigating

        // Add your logic here to switch to the weekly view
        console.log("Switching to Weekly View");

        // Update the active class for the navigation links
        weeklyLink.classList.add('active');
        dailyLink.classList.remove('active');
    });

});