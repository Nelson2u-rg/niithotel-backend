<?php require "header.php"; ?>
<div class="dashboard-content">
    <h1>Users Management</h1>
    
    <?php
    // Get users directly from database (exclude admin user with ID 1)
    $users = $_ADM->fetchAll("SELECT `user_id`, `user_name`, `user_email` FROM `users` WHERE `user_id` != 1 ORDER BY `user_id` DESC");
    ?>
    
    <?php if (empty($users)): ?>
        <p style="padding: 20px; background: #f8f9fa; border-radius: 8px; margin-top: 20px;">
            No users found. All users will appear here.
        </p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['user_id']) ?></td>
                        <td><?= htmlspecialchars($u['user_name']) ?></td>
                        <td><?= htmlspecialchars($u['user_email']) ?></td>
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
</style>
<?php require "footer.php"; ?>
