<?php
require '../config.php';
if (!is_customer_logged_in()) {
    header("Location: ../login.php");
    exit;
}
$pageTitle = "My Bookings";
require '../inc/header.php';

// Fetch bookings
$stmt = $pdo->prepare("SELECT b.*, blk.name, blk.price FROM tbl_bookings b JOIN tbl_blocks blk ON b.block_id = blk.block_id WHERE b.customer_id = ? ORDER BY b.created_at DESC");
$stmt->execute([$_SESSION['customer_id']]);
$bookings = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h3>My Bookings</h3>

    <?php if (isset($_GET['booking']) && $_GET['booking'] === 'success'): ?>
        <div class="alert alert-success text-center">Booking placed successfully and is pending confirmation.</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Block</th>
                    <th>Qty</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Placed</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($bookings as $bk): ?>
                    <tr>
                        <td><?=$bk['booking_id']?></td>
                        <td><?=htmlspecialchars($bk['name'])?></td>
                        <td><?=$bk['quantity']?></td>
                        <td><?=htmlspecialchars($bk['booking_date'])?></td>
                        <td><?=$bk['status']?></td>
                        <td><?=htmlspecialchars($bk['created_at'])?></td>
                    </tr>
                <?php endforeach; if(empty($bookings)): ?>
                    <tr><td colspan="6" class="text-center">No bookings yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../inc/footer.php'; ?>