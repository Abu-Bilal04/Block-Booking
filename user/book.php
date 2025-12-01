<?php
require '../config.php';

// Ensure customer is logged in
if (!is_customer_logged_in()) {
    header("Location: login.php");
    exit;
}

$pageTitle = "Book Block";
require '../inc/header.php';

$errors = [];
$success = '';

// Handle POST booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $block_id = (int)($_POST['block_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    $booking_date = $_POST['booking_date'] ?? date('Y-m-d');
    $notes = substr(trim($_POST['notes'] ?? ''), 0, 255);

    // Check availability
    $stmt = $pdo->prepare("SELECT available_qty, name FROM tbl_blocks WHERE block_id = ?");
    $stmt->execute([$block_id]);
    $block = $stmt->fetch();

    if (!$block) {
        $errors[] = "Invalid block.";
    } elseif ($quantity > $block['available_qty']) {
        $errors[] = "Requested quantity exceeds available stock ({$block['available_qty']} available).";
    }

    if (empty($errors)) {
        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO tbl_bookings (customer_id, block_id, quantity, booking_date, notes) VALUES (?,?,?,?,?)");
        $stmt->execute([$_SESSION['customer_id'], $block_id, $quantity, $booking_date, $notes]);

        // Reduce stock
        $stmt = $pdo->prepare("UPDATE tbl_blocks SET available_qty = available_qty - ? WHERE block_id = ?");
        $stmt->execute([$quantity, $block_id]);

        // Redirect to same page to refresh available blocks
        header("Location: book.php?booking=success");
        exit;
    }
}

// Get single block if block_id passed via GET
$block_id = isset($_GET['block_id']) ? (int)$_GET['block_id'] : 0;
if ($block_id) {
    $stmt = $pdo->prepare("SELECT * FROM tbl_blocks WHERE block_id = ?");
    $stmt->execute([$block_id]);
    $block = $stmt->fetch();
}

// Otherwise fetch all available blocks (dynamic, always up-to-date)
$stmt = $pdo->query("SELECT * FROM tbl_blocks WHERE available_qty > 0 ORDER BY name ASC");
$blocks = $stmt->fetchAll();
?>

<style>
body { background: #f3f4f6; font-family: 'Roboto', sans-serif; }
.booking-container { max-width: 600px; margin: 60px auto; padding: 40px; background: #fff; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
.booking-container h3 { font-family: 'Montserrat', sans-serif; font-weight: 700; margin-bottom: 30px; color: #1f2937; text-align: center; }
.btn-success { background-color: #16a34a; border-radius: 50px; padding: 10px 20px; font-weight: 600; transition: all 0.3s ease; }
.btn-success:hover { background-color: #15803d; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
</style>

<div class="booking-container">
    <h3>Book Block</h3>

    <?php if(!empty($_GET['booking']) && $_GET['booking'] === 'success'): ?>
        <div class="alert alert-success">Booking placed successfully and stock updated!</div>
    <?php endif; ?>

    <?php if($errors) foreach($errors as $e): ?>
        <div class="alert alert-danger"><?=htmlspecialchars($e)?></div>
    <?php endforeach; ?>

    <form method="post">
        <?php if(isset($block) && $block_id): ?>
            <div class="mb-3"><label>Block</label><input class="form-control" value="<?=htmlspecialchars($block['name'])?> (<?= $block['available_qty'] ?> available)" disabled></div>
            <input type="hidden" name="block_id" value="<?=$block['block_id']?>">
        <?php else: ?>
            <div class="mb-3">
                <label>Select Block</label>
                <select class="form-select" name="block_id" required>
                    <?php foreach($blocks as $bl): ?>
                        <option value="<?=$bl['block_id']?>"><?=htmlspecialchars($bl['name'])?> - ₦<?=number_format($bl['price'],2)?> (<?=$bl['available_qty']?> available)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="mb-3"><label>Quantity</label><input class="form-control" type="number" name="quantity" value="1" min="1" required></div>
        <div class="mb-3"><label>Preferred Booking Date</label><input class="form-control" type="date" name="booking_date" value="<?=date('Y-m-d')?>"></div>
        <div class="mb-3"><label>Notes</label><textarea class="form-control" name="notes" rows="2"></textarea></div>
        <button class="btn btn-success">Place Booking</button>
    </form>
</div>

<?php require '../inc/footer.php'; ?>
