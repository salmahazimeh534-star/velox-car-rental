<?php
require 'init.php';
$errors = [];
$name = $email = $phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($name) < 3) $errors[] = 'Name must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
    if (!preg_match('/^[0-9+ ]{8,20}$/', $phone)) $errors[] = 'Invalid phone number.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';

    if (!$errors) {
        $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $errors[] = 'This email is already registered.';
        } else {
            $st = $pdo->prepare('INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)');
            $st->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
require 'header.php';
?>
<form id="registerForm" class="card" method="post" novalidate>
  <h1>Create account</h1>
  <p class="error"><?= e(implode(' ', $errors)) ?></p>
  <label>Full name <input name="name" value="<?= e($name) ?>"></label>
  <label>Email <input type="email" name="email" value="<?= e($email) ?>"></label>
  <label>Phone <input type="tel" name="phone" value="<?= e($phone) ?>"></label>
  <label>Password <input type="password" name="password"></label>
  <label>Confirm password <input type="password" name="confirm"></label>
  <button>Register</button>
</form>
<?php require 'footer.php'; ?>
