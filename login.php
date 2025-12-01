<?php
require 'config.php';
$pageTitle = "Login - DYSA";
require 'inc/header.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT customer_id, password, fullname FROM tbl_customers WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['customer_id'] = $user['customer_id'];
        $_SESSION['customer_name'] = $user['fullname'];
        header("Location: user/index.php");
        exit;
    } else {
        $err = "Invalid credentials.";
    }
}
?>

<style>
body {
    background: #f3f4f6;
    font-family: 'Roboto', sans-serif;
}
.login-container {
    max-width: 400px;
    margin: 80px auto;
    padding: 40px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
.login-container h3 {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
    color: #1f2937;
}
.btn-login {
    background-color: #2563eb;
    color: #fff;
    width: 100%;
    padding: 12px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-login:hover {
    background-color: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
</style>

<div class="login-container">
    <h3>Customer Login</h3>
    <?php if($err): ?><div class="alert alert-danger"><?=$err?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Email</label>
            <input class="form-control" type="email" name="email" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input class="form-control" type="password" name="password" required>
        </div>
        <button class="btn btn-login">Login</button>
        <center>
            <a href="index.php" style="text-decoration:none;">Back to Home</a>
        </center>
    </form>
</div>

<?php require 'inc/footer.php'; ?>