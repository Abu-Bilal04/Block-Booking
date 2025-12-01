<?php
require '../config.php';
if (is_admin_logged_in()) {
    header("Location: dashboard.php");
    exit;
}
$pageTitle = "Admin Login";
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];
    $stmt = $pdo->prepare("SELECT admin_id, password, fullname FROM tbl_admin WHERE username = ?");
    $stmt->execute([$user]);
    $adm = $stmt->fetch();
    if ($adm && password_verify($pass, $adm['password'])) {
        $_SESSION['admin_id'] = $adm['admin_id'];
        $_SESSION['admin_name'] = $adm['fullname'];
        header("Location: dashboard.php");
        exit;
    } else $err = "Invalid credentials.";
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=$pageTitle?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f3f4f6;
    font-family: 'Roboto', sans-serif;
}
.login-card {
    max-width: 400px;
    margin: 100px auto;
    padding: 40px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
.login-card h3 {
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
</head>
<body>

<div class="login-card">
    <h3>Admin Login</h3>
    <?php if($err): ?>
        <div class="alert alert-danger"><?=$err?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3"><label>Username</label><input class="form-control" name="username" required></div>
        <div class="mb-3"><label>Password</label><input class="form-control" type="password" name="password" required></div>
        <button class="btn btn-login">Login</button>
        <center>
            <a href="../index.php" style="text-decoration:none;">Back to Home</a>
        </center>
    </form>
</div>

</body>
</html>
