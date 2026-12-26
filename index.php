<?php require 'header.php'; ?>
<div class="card">
  <h1>Drive Your Next Adventure</h1>
  <p>Rent the perfect car, anytime, anywhere.</p>
  <img src="images/hero.jpg" alt="Red car at sunset">
  <?php if (($_SESSION['role'] ?? '') === 'admin'): ?><p><b>You are logged in as admin.</b></p><?php endif; ?>
</div>
<?php require 'footer.php'; ?>
