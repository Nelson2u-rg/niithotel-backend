<?php require "header.php"; ?>
<div class="dashboard-content">
    <h1>Hotel Management Dashboard</h1>
    
    <div class="stats-grid">
    <?php
    // Get statistics directly from database
    $total_reservations = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `reservations`");
    $pending_reservations = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `reservations` WHERE `reservation_status`='hold'");
    $confirmed_reservations = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `reservations` WHERE `reservation_status`='confirmed'");
    $total_revenue = $_ADM->fetchValue("SELECT SUM(`total_amount`) as total FROM `reservations` WHERE `payment_status`='paid'") ?: 0;
    $pending_housekeeping = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `housekeeping_requests` WHERE `status`='pending'");
    $active_orders = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `room_service_orders` WHERE `status` IN ('pending', 'preparing', 'out_for_delivery')");
    $pending_spa = $_ADM->fetchValue("SELECT COUNT(*) as total FROM `spa_bookings` WHERE `status`='pending'");
    ?>
        <div class="stat-card">
            <h3>Total Reservations</h3>
            <div class="stat-value"><?= $total_reservations ?></div>
        </div>
        <div class="stat-card">
            <h3>Pending Reservations</h3>
            <div class="stat-value"><?= $pending_reservations ?></div>
        </div>
        <div class="stat-card">
            <h3>Confirmed Reservations</h3>
            <div class="stat-value"><?= $confirmed_reservations ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <div class="stat-value">₦<?= number_format($total_revenue, 2) ?></div>
        </div>
        <div class="stat-card">
            <h3>Pending Housekeeping</h3>
            <div class="stat-value"><?= $pending_housekeeping ?></div>
        </div>
        <div class="stat-card">
            <h3>Active Room Service</h3>
            <div class="stat-value"><?= $active_orders ?></div>
        </div>
        <div class="stat-card">
            <h3>Pending Spa Bookings</h3>
            <div class="stat-value"><?= $pending_spa ?></div>
        </div>
    </div>
    
    <div class="quick-links">
        <a href="reservations.php" class="quick-link-card">
            <h3>Reservations</h3>
            <p>Manage room reservations</p>
        </a>
        <a href="housekeeping.php" class="quick-link-card">
            <h3>Housekeeping</h3>
            <p>View housekeeping requests</p>
        </a>
        <a href="roomservice.php" class="quick-link-card">
            <h3>Room Service</h3>
            <p>Manage room service orders</p>
        </a>
        <a href="spa.php" class="quick-link-card">
            <h3>Spa Bookings</h3>
            <p>View spa session bookings</p>
        </a>
        <a href="users.php" class="quick-link-card">
            <h3>Users</h3>
            <p>Manage user accounts</p>
        </a>
    </div>
</div>

<style>
.dashboard-content {
    padding: 20px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stat-card h3 {
    margin: 0 0 10px 0;
    font-size: 14px;
    color: #666;
}

.stat-value {
    font-size: 32px;
    font-weight: bold;
    color: #333;
}

.quick-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.quick-link-card {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    text-decoration: none;
    color: #333;
    transition: transform 0.2s, box-shadow 0.2s;
}

.quick-link-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.quick-link-card h3 {
    margin: 0 0 10px 0;
    color: #007bff;
}

.quick-link-card p {
    margin: 0;
    color: #666;
    font-size: 14px;
}
</style>
<?php require "footer.php"; ?>
