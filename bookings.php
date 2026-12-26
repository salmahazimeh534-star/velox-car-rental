<?php
require 'init.php';
need_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $st = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
    $st->execute([(int)$_POST['id'], $_SESSION['user_id']]);
    go('bookings.php');
}
$st = $pdo->prepare('SELECT b.*, c.brand, c.model FROM bookings b JOIN cars c ON c.id = b.car_id WHERE b.user_id = ? ORDER BY b.id DESC');
$st->execute([$_SESSION['user_id']]);
require 'header.php';
?>
<h1>My Bookings</h1>
<div class="scroll"><table>
  <tr><th>Car</th><th>From</th><th>To</th><th>Total</th><th>Status</th><th></th></tr>
  <?php foreach ($st as $b): ?>
  <tr>
    <td><?= e($b['brand'].' '.$b['model']) ?></td><td><?= e($b['start_date']) ?></td><td><?= e($b['end_date']) ?></td>
    <td>$<?= e($b['total_price']) ?></td><td><?= e($b['status']) ?></td>
    <td><?php if ($b['status'] === 'pending'): ?>
      <form method="post"><?= token_field() ?><button name="id" value="<?= $b['id'] ?>">Cancel</button></form>
    <?php endif; ?></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php require 'footer.php'; ?>
