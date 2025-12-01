<?php
require '../config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['customer_id'])) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = "Dashboard - DYSA";
require '../inc/header.php';

// Fetch booking counts including cancelled
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN status='Confirmed' THEN 1 ELSE 0 END) AS confirmed,
        SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN status='Cancelled' THEN 1 ELSE 0 END) AS cancelled
    FROM tbl_bookings
    WHERE customer_id = ?
");
$stmt->execute([$_SESSION['customer_id']]);
$stats = $stmt->fetch();

// Fetch 3 most recent bookings
$stmt = $pdo->prepare("
    SELECT b.*, blk.name, blk.price 
    FROM tbl_bookings b
    JOIN tbl_blocks blk ON b.block_id = blk.block_id
    WHERE b.customer_id = ?
    ORDER BY b.created_at DESC
    LIMIT 3
");
$stmt->execute([$_SESSION['customer_id']]);
$recentBookings = $stmt->fetchAll();
?>

<style>
body { background: #f3f4f6; font-family: 'Roboto', sans-serif; }
.dashboard-container { max-width: 1000px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
.dashboard-container h2 { font-family: 'Montserrat', sans-serif; font-weight: 700; margin-bottom: 20px; color: #1f2937; }
.card-summary { display: flex; gap: 20px; margin-top: 20px; flex-wrap: wrap; }
.card-summary .card { flex: 1; padding: 20px; border-radius: 15px; color: #fff; font-weight: 600; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.card-total { background-color: #2563eb; }
.card-pending { background-color: #f59e0b; }
.card-confirmed { background-color: #16a34a; }
.card-completed { background-color: #6b21a8; }
.card-cancelled { background-color: #ef4444; }
.table-container { margin-top: 40px; overflow-x: auto; }
.status-pending { color: #f59e0b; font-weight: 600; }
.status-confirmed { color: #16a34a; font-weight: 600; }
.status-cancelled { color: #ef4444; font-weight: 600; }
.status-completed { color: #6b21a8; font-weight: 600; }
.btn-logout { background-color: #ef4444; color: #fff; padding: 10px 20px; border-radius: 50px; border: none; font-weight: 600; transition: all 0.3s ease; }
.btn-logout:hover { background-color: #dc2626; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
</style>

<div class="dashboard-container">
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h2>Welcome, <?=htmlspecialchars($_SESSION['customer_name'])?>!</h2>
        <a href="logout.php" class="btn btn-logout mt-2">Logout</a>
    </div>

    <?php if (isset($_GET['booking']) && $_GET['booking'] === 'success'): ?>
        <div class="alert alert-success text-center mt-3">
            Booking placed successfully and is pending confirmation.
        </div>
    <?php endif; ?>

    <!-- Summary Cards -->
    <div class="card-summary">
        <div class="card card-total">Total Bookings<br><?=$stats['total']?></div>
        <div class="card card-pending">Pending<br><?=$stats['pending']?></div>
        <div class="card card-confirmed">Confirmed<br><?=$stats['confirmed']?></div>
        <div class="card card-completed">Completed<br><?=$stats['completed']?></div>
        <div class="card card-cancelled">Cancelled<br><?=$stats['cancelled']?></div>
    </div>

    <!-- Recent Bookings -->
    <div class="table-container">
        <h4 class="mt-4">Recent Bookings</h4>
        <?php if($recentBookings): ?>
        <table class="table table-striped mt-2">
            <thead>
                <tr>
                    <th>s/no</th>
                    <th>Block</th>
                    <th>Qty</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Placed On</th>
                    <th>Total Fee (₦)</th>
                </tr>
            </thead>
            <tbody>
                <?php $sn=1; foreach($recentBookings as $bk): 
                    $totalFee = $bk['quantity'] * $bk['price'];
                ?>
                <tr>
                    <td><?= $sn++; ?></td>
                    <td><?=htmlspecialchars($bk['name'])?></td>
                    <td><?=$bk['quantity']?></td>
                    <td><?=htmlspecialchars($bk['booking_date'])?></td>
                    <td class="status-<?=strtolower($bk['status'])?>"><?=htmlspecialchars($bk['status'])?></td>
                    <td><?=htmlspecialchars($bk['created_at'])?></td>
                    <td><?=number_format($totalFee,2)?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No bookings yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php require '../inc/footer.php'; ?>
