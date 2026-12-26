<?php
require 'init.php';
$type = $_GET['type'] ?? '';
$max  = $_GET['max'] ?? '';
$sql = 'SELECT * FROM cars WHERE available = 1';
$params = [];
if ($type !== '') { $sql .= ' AND type = ?'; $params[] = $type; }
if (is_numeric($max)) { $sql .= ' AND price_per_day <= ?'; $params[] = $max; }
$st = $pdo->prepare($sql);
$st->execute($params);
$cars = $st->fetchAll();
require 'header.php';
?>
<h1>Our Cars</h1>
<form class="row">
  <label>Type
    <select name="type">
      <option value="">All</option>
      <?php foreach (['Sedan','SUV','Sports','Luxury'] as $t): ?>
        <option <?= $t === $type ? 'selected' : '' ?>><?= $t ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Max price per day <input type="number" name="max" min="0" value="<?= e($max) ?>"></label>
  <button>Filter</button>
</form>
<div class="grid">
  <?php foreach ($cars as $c): ?>
    <div class="card">
      <img src="<?= e($c['image']) ?>" alt="<?= e($c['brand'].' '.$c['model']) ?>">
      <b><?= e($c['brand'].' '.$c['model']) ?></b>
      <span>$<?= e($c['price_per_day']) ?> / day</span>
      <a class="btn" href="car.php?id=<?= $c['id'] ?>">Book Now</a>
    </div>
  <?php endforeach; ?>
</div>
<?php if (!$cars): ?><p>No cars match your filter.</p><?php endif; ?>
<?php require 'footer.php'; ?>
