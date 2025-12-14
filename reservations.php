<?php require "header.php"; ?>
<div class="dashboard-content">
    <h1>Reservations Management</h1>
    
    <?php
    // Get reservations directly from database
    $reservations = $_ADM->fetchAll("SELECT r.*, rm.room_number, rm.room_type, u.user_name, u.user_email 
                                     FROM `reservations` r 
                                     JOIN `rooms` rm ON r.room_id = rm.room_id 
                                     JOIN `users` u ON r.user_id = u.user_id 
                                     ORDER BY r.created_at DESC");
    ?>
    
    <?php if (empty($reservations)): ?>
        <p style="padding: 20px; background: #f8f9fa; border-radius: 8px; margin-top: 20px;">
            No reservations found. All reservations will appear here.
        </p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Payment</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['reservation_id']) ?></td>
                        <td>
                            <?= htmlspecialchars($r['user_name']) ?><br>
                            <small><?= htmlspecialchars($r['user_email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($r['room_number']) ?> - <?= htmlspecialchars($r['room_type']) ?></td>
                        <td><?= htmlspecialchars($r['check_in']) ?></td>
                        <td><?= htmlspecialchars($r['check_out']) ?></td>
                        <td>₦<?= number_format($r['total_amount'], 2) ?></td>
                        <td><span class="status-badge status-<?= htmlspecialchars($r['reservation_status']) ?>"><?= htmlspecialchars($r['reservation_status']) ?></span></td>
                        <td><span class="status-badge status-<?= htmlspecialchars($r['payment_status']) ?>"><?= htmlspecialchars($r['payment_status']) ?></span></td>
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
.status-hold { background: #cfe2ff; color: #084298; }
.status-completed { background: #d1e7dd; color: #0f5132; }
.status-cancelled { background: #f8d7da; color: #842029; }
</style>
<?php require "footer.php"; ?>
