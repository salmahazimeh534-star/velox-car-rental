<?php
require 'init.php';
need_admin();
$types = ['Sedan','SUV','Sports','Luxury'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM cars WHERE id = ?')->execute([$id]);
        go('admin.php');
    }
    if ($action === 'approved' || $action === 'rejected') {
        $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ? AND status = 'pending'")->execute([$action, $id]);
        go('admin.php');
    }
    if ($action === 'save') {
        $data = [trim($_POST['brand']), trim($_POST['model']), (int)$_POST['year'], $_POST['type'],
                 (float)$_POST['price'], trim($_POST['image'])];
        if ($data[0] === '' || $data[1] === '' || $data[2] < 1990 || !in_array($data[3], $types) || $data[4] <= 0) {
            $error = 'Fill all fields with valid values.';
        } else {
            if ($id) {
                $data[] = $id;
                $sql = 'UPDATE cars SET brand=?, model=?, year=?, type=?, price_per_day=?, image=? WHERE id=?';
            } else {
                $sql = 'INSERT INTO cars (brand, model, year, type, price_per_day, image) VALUES (?, ?, ?, ?, ?, ?)';
            }
            $pdo->prepare($sql)->execute($data);
            go('admin.php');
        }
    }
}

$st = $pdo->prepare('SELECT * FROM cars WHERE id = ?');
$st->execute([(int)($_GET['edit'] ?? 0)]);
$car = $st->fetch() ?: ['id'=>0,'brand'=>'','model'=>'','year'=>2026,'type'=>'Sedan','price_per_day'=>'','image'=>'images/c1.jpg'];
require 'header.php';
?>
<h1>Admin Dashboard</h1>
<form id="carForm" class="card" method="post">
  <h2><?= $car['id'] ? 'Edit car' : 'Add car' ?></h2>
  <p class="error"><?= e($error) ?></p>
  <?= token_field() ?>
  <input type="hidden" name="id" value="<?= $car['id'] ?>">
  <label>Brand <input name="brand" value="<?= e($car['brand']) ?>"></label>
  <label>Model <input name="model" value="<?= e($car['model']) ?>"></label>
  <label>Year <input type="number" name="year" value="<?= e($car['year']) ?>"></label>
  <label>Type <select name="type"><?php foreach ($types as $t): ?><option <?= $t === $car['type'] ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select></label>
  <label>Price per day <input type="number" step="0.01" name="price" value="<?= e($car['price_per_day']) ?>"></label>
  <label>Image path <input name="image" value="<?= e($car['image']) ?>"></label>
  <button name="action" value="save">Save</button>
</form>

<h2>Cars</h2>
<div class="scroll"><table>
  <?php foreach ($pdo->query('SELECT * FROM cars') as $c): ?>
  <tr>
    <td><?= e($c['brand'].' '.$c['model']) ?></td><td>$<?= e($c['price_per_day']) ?></td>
    <td><a href="admin.php?edit=<?= $c['id'] ?>">Edit</a></td>
    <td><form method="post" class="delete"><?= token_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>"><button name="action" value="delete">Delete</button></form></td>
  </tr>
  <?php endforeach; ?>
</table></div>

<h2>Bookings</h2>
<div class="scroll"><table>
  <tr><th>Customer</th><th>Car</th><th>Dates</th><th>Status</th><th></th></tr>
  <?php foreach ($pdo->query('SELECT b.*, u.name, c.brand, c.model FROM bookings b JOIN users u ON u.id=b.user_id JOIN cars c ON c.id=b.car_id ORDER BY b.id DESC') as $b): ?>
  <tr>
    <td><?= e($b['name']) ?></td><td><?= e($b['brand'].' '.$b['model']) ?></td>
    <td><?= e($b['start_date']) ?> → <?= e($b['end_date']) ?></td><td><?= e($b['status']) ?></td>
    <td><?php if ($b['status'] === 'pending'): ?>
      <form method="post"><?= token_field() ?><input type="hidden" name="id" value="<?= $b['id'] ?>">
        <button name="action" value="approved">Approve</button> <button name="action" value="rejected">Reject</button></form>
    <?php endif; ?></td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php require 'footer.php'; ?>
