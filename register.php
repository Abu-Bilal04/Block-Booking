<?php
require 'config.php';
$pageTitle = "Register - DYSA";
require 'inc/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($fullname === '' || $email === '' || $password === '') {
        $errors[] = "Please fill required fields.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT customer_id FROM tbl_customers WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO tbl_customers (fullname,email,phone,password) VALUES (?,?,?,?)");
            $stmt->execute([$fullname,$email,$phone,$hash]);
            // Redirect to login page after successful registration
            header("Location: login.php?register=success");
            exit;
        }
    }
}
?>

<style>
body {
    background: #f3f4f6;
    font-family: 'Roboto', sans-serif;
}
.register-container {
    max-width: 500px;
    margin: 60px auto;
    padding: 40px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
.register-container h3 {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
    color: #1f2937;
}
.btn-register {
    background-color: #2563eb;
    color: #fff;
    width: 100%;
    padding: 12px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-register:hover {
    background-color: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
</style>

<div class="register-container">
    <h3>Register</h3>
    <?php if($errors): foreach($errors as $e): ?>
        <div class="alert alert-danger"><?=htmlspecialchars($e)?></div>
    <?php endforeach; endif; ?>
    <form method="post" novalidate>
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input class="form-control" name="fullname" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input class="form-control" name="phone">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input class="form-control" type="password" name="confirm" required>
        </div>
        <button class="btn btn-register">Register</button>
    </form>
</div>

<?php require 'inc/footer.php'; ?>