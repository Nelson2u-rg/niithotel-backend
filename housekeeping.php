<?php require "header.php"; ?>
<div class="dashboard-content">
    <h1>Housekeeping Requests</h1>
    
    <?php
    // Get housekeeping requests directly from database
    $requests = $_ADM->fetchAll("SELECT h.*, u.user_name, u.user_email 
                                  FROM `housekeeping_requests` h 
                                  JOIN `users` u ON h.user_id = u.user_id 
                                  ORDER BY h.requested_at DESC");
    ?>
    
    <?php if (empty($requests)): ?>
        <p style="padding: 20px; background: #f8f9fa; border-radius: 8px; margin-top: 20px;">
            No housekeeping requests found. All requests will appear here.
        </p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Type</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Requested</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['request_id']) ?></td>
                        <td>
                            <?= htmlspecialchars($r['user_name']) ?><br>
                            <small><?= htmlspecialchars($r['user_email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($r['room_number']) ?></td>
                        <td><?= htmlspecialchars($r['request_type']) ?></td>
                        <td><?= htmlspecialchars($r['priority']) ?></td>
                        <td><span class="status-badge status-<?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                        <td><?= htmlspecialchars($r['requested_at']) ?></td>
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
.status-in_progress { background: #cfe2ff; color: #084298; }
.status-completed { background: #d4edda; color: #155724; }
.status-cancelled { background: #f8d7da; color: #842029; }
</style>
<?php require "footer.php"; ?>
