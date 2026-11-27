<?= $this->extend('layouts/login') ?>
<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('login_errors') ?? []; ?>
<main id="login" class="pos-login">

  <section class="pos-login-art">
    <a class="pos-brand p-0" href="<?= site_url('login') ?>"><span class="pos-logo"><i class="bi bi-shop"></i></span><span>Corner POS<small>Point of sale</small></span></a>
    <div class="my-5 my-lg-0">
      <h2>Sell faster. Keep stock honest.</h2>
      <ul class="art-more">
        <li><i class="bi bi-cart-plus"></i> Record a sale in a few taps</li>
        <li><i class="bi bi-box-seam"></i> Stock updates with every sale</li>
        <li><i class="bi bi-receipt"></i> Every transaction on record</li>
      </ul>
    </div>
    <small class="art-more" style="color:var(--navy-text)">&copy; <?= date('Y') ?> Corner POS</small>
  </section>
  <section class="pos-login-form">
    <div class="pos-login-box">
      <h1>Welcome back</h1>
      <p class="text-muted mb-4">Log in with your staff account to start selling.</p>
      <?= $this->include('partials/flash') ?>
      <form id="loginForm" method="post" action="<?= site_url('login') ?>" novalidate>
<?= csrf_field() ?>

        
        <div class="mb-3"><label class="form-label" for="u">Username</label>
          <div class="pos-field"><i class="bi bi-person"></i><input id="u" name="username" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" value="<?= esc((string) session()->getFlashdata('login_username'), 'attr') ?>" maxlength="50" required aria-describedby="username-error" aria-invalid="<?= isset($errors['username']) ? 'true' : 'false' ?>" autocomplete="username" placeholder="Enter your username">
          <?php if (isset($errors['username'])): ?><div id="username-error" class="invalid-feedback"><?= esc($errors['username']) ?></div><?php endif ?></div></div>
        <div class="mb-4"><label class="form-label" for="p">Password</label>
          <div class="pos-field"><i class="bi bi-lock"></i><input id="p" name="password" type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" required maxlength="72" aria-describedby="password-error" aria-invalid="<?= isset($errors['password']) ? 'true' : 'false' ?>" autocomplete="current-password" placeholder="Enter your password">
          <button type="button" class="toggle" id="pwToggle" aria-label="Show password" aria-pressed="false" aria-controls="p"><i class="bi bi-eye"></i><i class="bi bi-eye-slash d-none"></i></button>
          <?php if (isset($errors['password'])): ?><div id="password-error" class="invalid-feedback"><?= esc($errors['password']) ?></div><?php endif ?></div></div>
        <button type="submit" class="btn btn-primary btn-xl w-100">Log in</button>
      </form>

    </div>
  </section>

</main>
<?= $this->endSection() ?>
