<?php
require 'init.php';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $st = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([$email]);
    $user = $st->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];
        header('Location: index.php');
        exit;
    }
    $error = 'Wrong email or password.';
}
require 'header.php';
?>
<form id="loginForm" class="card" method="post" novalidate>
  <h1>Login</h1>
  <?php if (isset($_GET['registered'])): ?><p>Account created. You can log in now.</p><?php endif; ?>
  <p class="error"><?= e($error) ?></p>
  <label>Email <input type="email" name="email" value="<?= e($email) ?>"></label>
  <label>Password <input type="password" name="password"></label>
  <button>Login</button>
</form>
<?php require 'footer.php'; ?>
