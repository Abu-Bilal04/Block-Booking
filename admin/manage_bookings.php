<?php
require '../config.php';
if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit;
}
$pageTitle = "Manage Bookings";
require '../inc/admin_header.php';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = (int)$_POST['booking_id'];
    if ($action === 'confirm') {
        $stmt = $pdo->prepare("UPDATE tbl_bookings SET status='Confirmed' WHERE booking_id=?");
        $stmt->execute([$id]);
    } elseif ($action === 'cancel') {
        $stmt = $pdo->prepare("SELECT block_id, quantity FROM tbl_bookings WHERE booking_id=?");
        $stmt->execute([$id]);
        $bk = $stmt->fetch();
        if ($bk) {
            $pdo->prepare("UPDATE tbl_blocks SET available_qty = available_qty + ? WHERE block_id = ?")->execute([$bk['quantity'],$bk['block_id']]);
        }
        $pdo->prepare("UPDATE tbl_bookings SET status='Cancelled' WHERE booking_id=?")->execute([$id]);
    } elseif ($action === 'complete') {
        $pdo->prepare("UPDATE tbl_bookings SET status='Completed' WHERE booking_id=?")->execute([$id]);
    }
}

// Fetch all bookings
$bookings = $pdo->query("
    SELECT b.*, c.fullname, blk.name AS block_name
    FROM tbl_bookings b
    JOIN tbl_customers c ON b.customer_id=c.customer_id
    JOIN tbl_blocks blk ON b.block_id=blk.block_id
    ORDER BY b.created_at DESC
")->fetchAll();
?>

<style>
.status-pending { color: #f59e0b; font-weight: 600; }
.status-confirmed { color: #16a34a; font-weight: 600; }
.status-cancelled { color: #ef4444; font-weight: 600; }
.status-completed { color: #2563eb; font-weight: 600; }
.btn-sm { padding: 0.25rem 0.5rem; font-size: 0.8rem; border-radius: 0.35rem; }
.table-container { overflow-x: auto; margin-top: 20px; }
</style>

<div class="container mt-4">
    <h3>Manage Bookings</h3>
    <div class="table-container">
        <table class="table table-striped table-hover mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Block</th>
                    <th>Qty</th>
                    <th>Booking Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($bookings): foreach($bookings as $b): ?>
                <tr>
                    <td><?=$b['booking_id']?></td>
                    <td><?=htmlspecialchars($b['fullname'])?></td>
                    <td><?=htmlspecialchars($b['block_name'])?></td>
                    <td><?=$b['quantity']?></td>
                    <td><?=htmlspecialchars($b['booking_date'])?></td>
                    <td class="status-<?=strtolower($b['status'])?>"><?=htmlspecialchars($b['status'])?></td>
                    <td>
                        <?php if($b['status']=='Pending'): ?>
                            <form method="post" style="display:inline-block">
                                <input type="hidden" name="booking_id" value="<?=$b['booking_id']?>">
                                <button class="btn btn-sm btn-success" name="action" value="confirm">Confirm</button>
                            </form>
                            <form method="post" style="display:inline-block">
                                <input type="hidden" name="booking_id" value="<?=$b['booking_id']?>">
                                <button class="btn btn-sm btn-danger" name="action" value="cancel">Cancel</button>
                            </form>
                        <?php elseif($b['status']=='Confirmed'): ?>
                            <form method="post" style="display:inline-block">
                                <input type="hidden" name="booking_id" value="<?=$b['booking_id']?>">
                                <button class="btn btn-sm btn-primary" name="action" value="complete">Mark Completed</button>
                            </form>
                        <?php else: echo '-'; endif; ?>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="7" class="text-center">No bookings found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../inc/footer.php'; ?>
