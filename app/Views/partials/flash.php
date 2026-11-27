<?php foreach (['message' => 'success', 'error' => 'danger', 'warning' => 'warning'] as $key => $type): ?>
<?php if ($message = session()->getFlashdata($key)): ?>
<div class="alert alert-<?= $type ?>" role="alert"><?= esc($message) ?></div>
<?php endif ?>
<?php endforeach ?>
