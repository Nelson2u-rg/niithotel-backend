<?php require "header.php"; ?>
<div class="dashboard-content">
    <h1>Spa Bookings</h1>
    
    <?php
    // Get spa bookings directly from database
    $bookings = $_ADM->fetchAll("SELECT s.*, u.user_name, u.user_email 
                                  FROM `spa_bookings` s 
                                  JOIN `users` u ON s.user_id = u.user_id 
                                  ORDER BY s.booking_date DESC, s.booking_time DESC");
    ?>
    
    <?php if (empty($bookings)): ?>
        <p style="padding: 20px; background: #f8f9fa; border-radius: 8px; margin-top: 20px;">
            No spa bookings found. All bookings will appear here.
        </p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guest</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['booking_id']) ?></td>
                        <td>
                            <?= htmlspecialchars($r['user_name']) ?><br>
                            <small><?= htmlspecialchars($r['user_email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($r['service_type']) ?></td>
                        <td><?= htmlspecialchars($r['booking_date']) ?></td>
                        <td><?= htmlspecialchars($r['booking_time']) ?></td>
                        <td>₦<?= number_format($r['total_amount'], 2) ?></td>
                        <td><span class="status-badge status-<?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<style>
.dashboard-content {
    padding: 20px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.data-table th,
.data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.data-table th {
    background: #f8f9fa;
    font-weight: 600;
}

.data-table tr:hover {
    background: #f8f9fa;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-confirmed { background: #d4edda; color: #155724; }
.status-completed { background: #d1e7dd; color: #0f5132; }
.status-cancelled { background: #f8d7da; color: #842029; }
</style>
<?php require "footer.php"; ?>
