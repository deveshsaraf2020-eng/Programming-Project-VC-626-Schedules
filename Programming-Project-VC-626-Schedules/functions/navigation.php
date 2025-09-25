<div class="header-left">
    <img src="https://i.imgur.com/b9rpR5b.png" alt="Calendar Icon" class="logo">
    <div class="title-group">
        <h1 class="title">Acciona Delivery Pro</h1>
        <p class="subtitle">Advanced Construction Logistics Platform</p>
    </div>
</div>

<nav class="navigation">
 
    <a href="tv-daily-view.php" id="daily-link" class="active">Daily Schedule</a>
    <a href="TVWeeklyDisplay.php" id="weekly-link">Weekly Schedule</a>
    <a href="create-delivery.php" id="create-link" class="<?php echo ($page == 'create-delivery') ? 'active' : ''; ?>">Create Delivery</a>
 
</nav>
 

<div class="header-right">
    <span class="welcome-message">Welcome, &lt;Public Display Name&gt;</span>
    <form action="functions/logout.php" method="post">
        <input type="submit" value="Logout" class="logout-btn">
        <!-- <button class="logout-btn">Logout</button> -->
    </form>
</div>