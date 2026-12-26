<?php
require 'init.php';
$st = $pdo->prepare('SELECT * FROM cars WHERE id = ? AND available = 1');
$st->execute([(int)($_GET['id'] ?? 0)]);
$car = $st->fetch();
if (!$car) go('cars.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    need_login();
    check_token();
    $start = DateTime::createFromFormat('!Y-m-d', $_POST['start'] ?? '');
    $end   = DateTime::createFromFormat('!Y-m-d', $_POST['end'] ?? '');

    if (!$start || !$end || $start < new DateTime('today') || $end <= $start) {
        $error = 'Choose valid dates.';
    } else {
        $s = $start->format('Y-m-d');
        $f = $end->format('Y-m-d');
        $st = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE car_id = ?
            AND status IN ('pending','approved') AND start_date < ? AND end_date > ?");
        $st->execute([$car['id'], $f, $s]);
        if ($st->fetchColumn() > 0) {
            $error = 'This car is already booked on these dates.';
        } else {
            $total = $start->diff($end)->days * $car['price_per_day'];
            $st = $pdo->prepare('INSERT INTO bookings (user_id, car_id, start_date, end_date, total_price) VALUES (?, ?, ?, ?, ?)');
            $st->execute([$_SESSION['user_id'], $car['id'], $s, $f, $total]);
            go('bookings.php');
        }
    }
}
require 'header.php';
?>
<form id="bookingForm" class="card" method="post" data-price="<?= e($car['price_per_day']) ?>">
  <img src="<?= e($car['image']) ?>" alt="<?= e($car['model']) ?>">
  <h1><?= e($car['brand'].' '.$car['model']) ?></h1>
  <span><?= e($car['year']) ?> · <?= e($car['transmission']) ?> · <?= e($car['seats']) ?> seats · <?= e($car['fuel']) ?></span>
  <b>$<?= e($car['price_per_day']) ?> / day</b>
  <p class="error"><?= e($error) ?></p>
  <?= token_field() ?>
  <label>Start date <input type="date" name="start" min="<?= date('Y-m-d') ?>"></label>
  <label>End date <input type="date" name="end" min="<?= date('Y-m-d') ?>"></label>
  <b id="total"></b>
  <button>Confirm booking</button>
</form>
<?php require 'footer.php'; ?>
