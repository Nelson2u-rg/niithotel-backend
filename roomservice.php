<?php require "header.php"; ?>
<div class="dashboard-content">
    <h1>Room Service Orders</h1>
    
    <?php
    // Get room service orders directly from database
    $orders = $_ADM->fetchAll("SELECT rs.*, u.user_name, u.user_email 
                                FROM `room_service_orders` rs 
                                JOIN `users` u ON rs.user_id = u.user_id 
                                ORDER BY rs.created_at DESC");
    ?>
    
    <?php if (empty($orders)): ?>
        <p style="padding: 20px; background: #f8f9fa; border-radius: 8px; margin-top: 20px;">
            No room service orders found. All orders will appear here.
        </p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Items</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['order_id']) ?></td>
                        <td>
                            <?= htmlspecialchars($r['user_name']) ?><br>
                            <small><?= htmlspecialchars($r['user_email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($r['room_number']) ?></td>
                        <td><?= htmlspecialchars($r['items']) ?></td>
                        <td>₦<?= number_format($r['total_amount'], 2) ?></td>
                        <td><span class="status-badge status-<?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                        <td><?= htmlspecialchars($r['created_at']) ?></td>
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
.status-preparing { background: #cfe2ff; color: #084298; }
.status-out_for_delivery { background: #fff3cd; color: #856404; }
.status-delivered { background: #d4edda; color: #155724; }
.status-cancelled { background: #f8d7da; color: #842029; }
</style>
<?php require "footer.php"; ?>
