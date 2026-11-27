<aside id="side" class="pos-sidebar offcanvas-lg offcanvas-start" tabindex="-1" aria-label="Main navigation">
    <a class="pos-brand" href="<?= site_url('dashboard') ?>"><span class="pos-logo"><i class="bi bi-shop"></i></span><span>Corner POS<small>Point of sale</small></span></a>
    <ul class="pos-nav">
      <li><a class="<?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
      <li class="nav-group">Sales</li>
      <li><a class="<?= ($activeNav ?? '') === 'sales/new' ? 'active' : '' ?>" href="<?= site_url('sales/new') ?>"><i class="bi bi-cart-plus"></i> Record sale</a></li>
      <li><a class="<?= ($activeNav ?? '') === 'sales' ? 'active' : '' ?>" href="<?= site_url('sales') ?>"><i class="bi bi-receipt"></i> Sales history</a></li>
      <li class="nav-group">Manage</li>
      <li><a class="<?= ($activeNav ?? '') === 'products' ? 'active' : '' ?>" href="<?= site_url('products') ?>"><i class="bi bi-box-seam"></i> Products</a></li>
      <li><a class="<?= ($activeNav ?? '') === 'customers' ? 'active' : '' ?>" href="<?= site_url('customers') ?>"><i class="bi bi-people"></i> Customers</a></li>
      <li><a class="<?= ($activeNav ?? '') === 'staff' ? 'active' : '' ?>" href="<?= site_url('staff') ?>"><i class="bi bi-person-badge"></i> Staff</a></li>
    </ul>
    <div class="pos-side-foot"><span class="pos-avatar"><?= esc($staffInitials) ?></span><div><b><?= esc($staffName) ?></b><small>@<?= esc($staffUsername) ?></small></div></div>
  </aside>