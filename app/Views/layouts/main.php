<?php
$staffName = (string) session('full_name');
$staffUsername = (string) session('username');
$parts = preg_split('/\s+/u', trim($staffName), -1, PREG_SPLIT_NO_EMPTY);
$staffInitials = mb_strtoupper(implode('', array_map(static fn ($part) => mb_substr($part, 0, 1), array_slice($parts, 0, 2))));
$this->setData(compact('staffName', 'staffUsername', 'staffInitials'));
?>
<!DOCTYPE html>
<html lang="en"><head><?= $this->include('partials/head') ?></head><body>
<div class="pos-shell">
<?= $this->include('partials/sidebar') ?>
<div class="pos-content">
<?= $this->include('partials/topbar') ?>
<main class="pos-main">
<?= $this->include('partials/phase_notice') ?>
<?= $this->include('partials/flash') ?>
<?= $this->include('partials/page_header') ?>
<?= $this->renderSection('content') ?>
</main>
<?= $this->include('partials/footer') ?>
</div></div>
<?= $this->include('partials/delete_modal') ?>
<?= $this->include('partials/scripts') ?>
</body></html>
