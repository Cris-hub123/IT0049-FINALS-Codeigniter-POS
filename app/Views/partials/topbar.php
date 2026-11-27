<header class="pos-topbar">
      <button class="btn btn-outline-secondary btn-icon d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#side" aria-label="Open menu" style="border:1px solid #cfd8e1"><i class="bi bi-list"></i></button>
      <span class="pos-date ms-2 d-none d-sm-inline"><i class="bi bi-calendar3"></i> <span id="today"><?= esc(date('l, F j, Y')) ?></span></span>
      <div class="dropdown ms-auto">
        <button class="btn btn-outline-secondary d-flex align-items-center gap-2 py-1 pe-2" data-bs-toggle="dropdown" aria-expanded="false"><span class="pos-avatar sm"><?= esc($staffInitials) ?></span><span class="d-none d-sm-inline"><?= esc($staffName) ?></span><i class="bi bi-chevron-down small"></i></button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><div class="px-3 py-2"><strong class="d-block"><?= esc($staffName) ?></strong><span class="text-muted small">@<?= esc($staffUsername) ?></span></div></li>
          <li><hr class="dropdown-divider"></li>
          <li><form method="post" action="<?= site_url('logout') ?>" class="logout-form">
            <?= csrf_field() ?>
            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
          </form></li>
        </ul>
      </div>
    </header>