<?php
require '../config.php';
if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit;
}
$pageTitle = "Admin Dashboard";
require '../inc/admin_header.php';

// Stats including all statuses
$totalBlocks = $pdo->query("SELECT COUNT(*) FROM tbl_blocks")->fetchColumn();
$stmt = $pdo->query("
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status='Confirmed' THEN 1 ELSE 0 END) AS confirmed,
        SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN status='Cancelled' THEN 1 ELSE 0 END) AS cancelled
    FROM tbl_bookings
");
$stats = $stmt->fetch();

// Recent bookings (limit 5)
$recentBookings = $pdo->query("
    SELECT b.*, c.fullname, blk.name AS block_name, blk.price
    FROM tbl_bookings b
    JOIN tbl_customers c ON b.customer_id = c.customer_id
    JOIN tbl_blocks blk ON b.block_id = blk.block_id
    ORDER BY b.created_at DESC
    LIMIT 5
")->fetchAll();
?>

<style>
.dashboard-container { max-width: 1200px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
.card-summary { display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap; }
.card-summary .card { flex: 1; padding: 20px; border-radius: 15px; color: #fff; font-weight: 600; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.card-blocks { background-color: #2563eb; }
.card-bookings { background-color: #16a34a; }
.card-pending { background-color: #f59e0b; }
.card-confirmed { background-color: #10b981; }
.card-completed { background-color: #6b21a8; }
.card-cancelled { background-color: #ef4444; }
.table-container { overflow-x: auto; margin-top: 20px; }
.badge { padding: 5px 10px; border-radius: 12px; color: #fff; font-weight: 600; }
.badge-pending { background-color: #f59e0b; }
.badge-confirmed { background-color: #10b981; }
.badge-completed { background-color: #6b21a8; }
.badge-cancelled { background-color: #ef4444; }
</style>

<div class="dashboard-container">
    <h2>Admin Dashboard</h2>

    <!-- Summary Cards -->
    <div class="card-summary">
        <div class="card card-blocks">
            <h5>Total Blocks</h5>
            <p class="display-6"><?=$totalBlocks?></p>
        </div>
        <div class="card card-bookings">
            <h5>Total Bookings</h5>
            <p class="display-6"><?=$stats['total']?></p>
        </div>
        <div class="card card-pending">
            <h5>Pending</h5>
            <p class="display-6"><?=$stats['pending']?></p>
        </div>
        <div class="card card-confirmed">
            <h5>Confirmed</h5>
            <p class="display-6"><?=$stats['confirmed']?></p>
        </div>
        <div class="card card-completed">
            <h5>Completed</h5>
            <p class="display-6"><?=$stats['completed']?></p>
        </div>
        <div class="card card-cancelled">
            <h5>Cancelled</h5>
            <p class="display-6"><?=$stats['cancelled']?></p>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="table-container">
        <h4>Recent Bookings</h4>
        <?php if($recentBookings): ?>
        <table class="table table-striped mt-2">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Block</th>
                    <th>Quantity</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Placed On</th>
                    <th>Total Fee (₦)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recentBookings as $bk): 
                    $totalFee = $bk['quantity'] * $bk['price'];
                    // Determine badge class
                    switch($bk['status']){
                        case 'Pending': $badgeClass='badge-pending'; break;
                        case 'Confirmed': $badgeClass='badge-confirmed'; break;
                        case 'Completed': $badgeClass='badge-completed'; break;
                        case 'Cancelled': $badgeClass='badge-cancelled'; break;
                        default: $badgeClass='badge-secondary';
                    }
                ?>
                <tr>
                    <td><?=htmlspecialchars($bk['fullname'])?></td>
                    <td><?=htmlspecialchars($bk['block_name'])?></td>
                    <td><?=$bk['quantity']?></td>
                    <td><?=htmlspecialchars($bk['booking_date'])?></td>
                    <td><span class="badge <?=$badgeClass?>"><?=htmlspecialchars($bk['status'])?></span></td>
                    <td><?=htmlspecialchars($bk['created_at'])?></td>
                    <td><?=number_format($totalFee,2)?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No recent bookings.</p>
        <?php endif; ?>
    </div>
</div>

<?php require '../inc/footer.php'; ?>
