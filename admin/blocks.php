<?php
require '../config.php';
if (!is_admin_logged_in()) {
    header("Location: login.php");
    exit;
}
$pageTitle = "Manage Blocks";
require '../inc/admin_header.php';

$err = $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $name = trim($_POST['name']);
        $desc = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $qty = (int)$_POST['available_qty'];
        $stmt = $pdo->prepare("INSERT INTO tbl_blocks (name,description,price,available_qty) VALUES (?,?,?,?)");
        $stmt->execute([$name,$desc,$price,$qty]);
        $msg = "Block added successfully.";
    } elseif (isset($_POST['update'])) {
        $id = (int)$_POST['block_id'];
        $name = trim($_POST['name']);
        $desc = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $qty = (int)$_POST['available_qty'];
        $stmt = $pdo->prepare("UPDATE tbl_blocks SET name=?, description=?, price=?, available_qty=? WHERE block_id=?");
        $stmt->execute([$name,$desc,$price,$qty,$id]);
        $msg = "Block updated successfully.";
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['block_id'];
        $stmt = $pdo->prepare("DELETE FROM tbl_blocks WHERE block_id=?");
        $stmt->execute([$id]);
        $msg = "Block deleted successfully.";
    }
}

$blocks = $pdo->query("SELECT * FROM tbl_blocks ORDER BY created_at DESC")->fetchAll();
?>

<style>
.block-form input { margin-bottom: 10px; }
.block-table .collapse { margin-top: 10px; }
</style>

<div class="container mt-4">
    <h3>Manage Blocks</h3>

    <?php if($msg): ?>
        <div class="alert alert-success"><?=$msg?></div>
    <?php endif; ?>

    <!-- Add Block Form -->
    <form method="post" class="row g-2 block-form mb-4">
        <div class="col-md-3"><input class="form-control" name="name" placeholder="Block name" required></div>
        <div class="col-md-3"><input class="form-control" name="description" placeholder="Description"></div>
        <div class="col-md-2"><input class="form-control" name="price" placeholder="Price" required></div>
        <div class="col-md-2"><input class="form-control" name="available_qty" placeholder="Qty" required></div>
        <div class="col-md-2"><button class="btn btn-success w-100" name="add">Add Block</button></div>
    </form>

    <!-- Blocks Table -->
    <div class="table-responsive block-table">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($blocks as $bl): ?>
                <tr>
                    <td><?=$bl['block_id']?></td>
                    <td><?=htmlspecialchars($bl['name'])?></td>
                    <td>₦<?=number_format($bl['price'],2)?></td>
                    <td><?=$bl['available_qty']?></td>
                    <td>
                        <form method="post" style="display:inline-block">
                            <input type="hidden" name="block_id" value="<?=$bl['block_id']?>">
                            <button class="btn btn-sm btn-danger" name="delete" onclick="return confirm('Are you sure to delete this block?')">Delete</button>
                        </form>
                        <button class="btn btn-sm btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#edit<?=$bl['block_id']?>">Edit</button>
                        <div class="collapse mt-2" id="edit<?=$bl['block_id']?>">
                            <form method="post" class="d-flex gap-2 flex-wrap">
                                <input type="hidden" name="block_id" value="<?=$bl['block_id']?>">
                                <input class="form-control form-control-sm" name="name" value="<?=htmlspecialchars($bl['name'])?>" placeholder="Name">
                                <input class="form-control form-control-sm" name="description" value="<?=htmlspecialchars($bl['description'])?>" placeholder="Description">
                                <input class="form-control form-control-sm" name="price" value="<?=$bl['price']?>" placeholder="Price">
                                <input class="form-control form-control-sm" name="available_qty" value="<?=$bl['available_qty']?>" placeholder="Qty">
                                <button class="btn btn-sm btn-primary" name="update">Save</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; if(empty($blocks)): ?>
                <tr><td colspan="5" class="text-center">No blocks available.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../inc/footer.php'; ?>
