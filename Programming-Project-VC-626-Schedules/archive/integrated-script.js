// Wait for the document to fully load before running the script
document.addEventListener('DOMContentLoaded', function() {

    // --- Get DOM Elements ---
    // Navigation links
    const dailyLink = document.getElementById('daily-link');
    const weeklyLink = document.getElementById('weekly-link');

    // View containers
    const dailyView = document.getElementById('daily-view');
    const weeklyView = document.getElementById('weekly-view');

    // --- Event Listeners ---
    
    // Add a click event listener to the "Daily Scheduling" link
    dailyLink.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the link from navigating

        // Show the daily view and hide the weekly view
        dailyView.classList.remove('hidden');
        weeklyView.classList.add('hidden');

        // Update the active class for the navigation links
        dailyLink.classList.add('active');
        weeklyLink.classList.remove('active');
    });

    // Add a click event listener to the "Weekly Schedule" link
    weeklyLink.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the link from navigating

        // Show the weekly view and hide the daily view
        weeklyView.classList.remove('hidden');
        dailyView.classList.add('hidden');
        
        // Update the active class for the navigation links
        weeklyLink.classList.add('active');
        dailyLink.classList.remove('active');
    });
});